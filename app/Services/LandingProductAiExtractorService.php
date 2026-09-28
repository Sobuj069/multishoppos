<?php

namespace App\Services;

use App\Models\BusinessSetting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class LandingProductAiExtractorService
{
    // The working primary API key provided by user
    const PRIMARY_API_KEY = 'AQ.Ab8RN6JEed1n4-zE16YW0LmFbtDsCOfHgDTeds2iAOBsfL6ClA';

    protected array $apiKeys = [];
    protected array $models = [
        'gemini-3.8-flash',
        'gemini-flash-latest',
        'gemini-2.5-flash-lite',
        'gemini-2.0-flash',
        'gemini-1.5-flash',
        'gemini-3.5-flash',
        'gemini-3.1-flash-lite',
    ];

    public function __construct(?string $apiKey = null)
    {
        $keys = [];
        if (!empty($apiKey)) {
            $keys[] = $apiKey;
        }

        // 1. User provided primary active key
        $keys[] = self::PRIMARY_API_KEY;

        // 2. DB setting key if exists
        try {
            $dbKey = DB::table('business_settings')->where('type', 'gemini_api_key')->value('value');
            if (!empty($dbKey) && !in_array($dbKey, $keys)) {
                $keys[] = $dbKey;
            }
        } catch (\Throwable $e) {
            // ignore DB issue
        }

        // 3. Env keys
        $envKey = env('GEMINI_API_KEY');
        if (!empty($envKey) && !in_array($envKey, $keys)) {
            $keys[] = $envKey;
        }

        $this->apiKeys = array_values(array_filter($keys));
    }

    /**
     * Extract product information and high quality image from a URL or raw text.
     */
    public function extract(string $input): array
    {
        $input = trim($input);
        $isUrl = filter_var($input, FILTER_VALIDATE_URL) !== false;

        $pageData = [
            'url' => $isUrl ? $input : null,
            'title' => null,
            'meta' => [],
            'json_ld' => [],
            'images' => [],
            'sample_text' => null,
            'slug_keywords' => $isUrl ? $this->extractSlugKeywords($input) : null,
        ];

        if ($isUrl) {
            $scraped = $this->scrapePage($input);
            $pageData = array_merge($pageData, $scraped);
        } else {
            $pageData['sample_text'] = $input;
        }

        // Call Gemini to extract structured product data
        $extracted = $this->callGeminiForProduct($pageData, $input);

        if (!$extracted || empty($extracted['name_bn'])) {
            throw new \Exception('AI Could not extract product information. Please check the URL or try pasting product details.');
        }

        // Attempt to download and process high-res product photo
        $downloadedImagePath = null;
        $imageUrl = $extracted['image_url'] ?? null;

        if (empty($imageUrl) && !empty($pageData['images'])) {
            $imageUrl = $pageData['images'][0];
        }

        if (!empty($imageUrl)) {
            $downloadedImagePath = $this->downloadAndProcessImage($imageUrl, $extracted['category_bn'] ?? '');
        }

        // Fallback to library default image if image download was blocked or unavailable
        if (empty($downloadedImagePath)) {
            $downloadedImagePath = $this->getMatchingDefaultImage($extracted['category_bn'] ?? '', $extracted['name_en'] ?? '');
        }

        $extracted['image_path'] = $downloadedImagePath;
        $extracted['image_preview_url'] = asset($downloadedImagePath);
        $extracted['source_url'] = $isUrl ? $input : null;

        return $extracted;
    }

    /**
     * Extract human-readable keywords from a URL slug.
     */
    protected function extractSlugKeywords(string $url): string
    {
        $path = parse_url($url, PHP_URL_PATH);
        if (!$path) return '';

        $segments = array_filter(explode('/', $path));
        $last = end($segments);
        if (!$last) return '';

        $last = preg_replace('/\.(html|php|asp|htm|jsp)$/i', '', $last);
        return trim(str_replace(['-', '_', '+'], ' ', $last));
    }

    /**
     * Scrapes page title, meta tags, schema.org JSON-LD, and image links.
     */
    protected function scrapePage(string $url): array
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_MAXREDIRS, 5);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8',
            'Accept-Language: en-US,en;q=0.9,bn;q=0.8',
            'Cache-Control: no-cache',
            'Upgrade-Insecure-Requests: 1'
        ]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);

        $html = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $data = [
            'url' => $url,
            'title' => null,
            'meta' => [],
            'json_ld' => [],
            'images' => [],
            'sample_text' => null,
        ];

        if ($html && strlen($html) > 100) {
            // 1. Extract <title>
            if (preg_match('/<title[^>]*>(.*?)<\/title>/is', $html, $m)) {
                $titleCandidate = trim(html_entity_decode(strip_tags($m[1])));
                if (!str_contains(strtolower($titleCandidate), 'just a moment') && !str_contains(strtolower($titleCandidate), 'access denied')) {
                    $data['title'] = $titleCandidate;
                }
            }

            // 2. Extract OpenGraph & Twitter Meta tags
            if (preg_match('/<meta[^>]*property=["\']og:title["\'][^>]*content=["\'](.*?)["\']/is', $html, $m)) {
                $data['meta']['og_title'] = html_entity_decode($m[1]);
            }
            if (preg_match('/<meta[^>]*property=["\']og:description["\'][^>]*content=["\'](.*?)["\']/is', $html, $m)) {
                $data['meta']['og_description'] = html_entity_decode($m[1]);
            }
            if (preg_match('/<meta[^>]*property=["\']og:image["\'][^>]*content=["\'](.*?)["\']/is', $html, $m)) {
                $data['meta']['og_image'] = html_entity_decode($m[1]);
                $data['images'][] = $data['meta']['og_image'];
            }
            if (preg_match('/<meta[^>]*name=["\']twitter:image["\'][^>]*content=["\'](.*?)["\']/is', $html, $m)) {
                $tImg = html_entity_decode($m[1]);
                $data['meta']['twitter_image'] = $tImg;
                $data['images'][] = $tImg;
            }
            if (preg_match('/<meta[^>]*name=["\']description["\'][^>]*content=["\'](.*?)["\']/is', $html, $m)) {
                $data['meta']['description'] = html_entity_decode($m[1]);
            }

            // 3. Extract JSON-LD schema
            preg_match_all('/<script[^>]*type=["\']application\/ld\+json["\'][^>]*>(.*?)<\/script>/is', $html, $ldMatches);
            if (!empty($ldMatches[1])) {
                foreach ($ldMatches[1] as $ldStr) {
                    $json = json_decode(trim($ldStr), true);
                    if ($json) {
                        $data['json_ld'][] = $json;
                        if (!empty($json['image'])) {
                            if (is_string($json['image'])) $data['images'][] = $json['image'];
                            elseif (is_array($json['image'])) {
                                foreach ($json['image'] as $imgItem) {
                                    if (is_string($imgItem)) $data['images'][] = $imgItem;
                                    elseif (isset($imgItem['url'])) $data['images'][] = $imgItem['url'];
                                }
                            }
                        }
                    }
                }
            }

            // 4. Extract image URLs
            if (preg_match('/data-a-dynamic-image=["\']({.*?})["\']/is', $html, $m)) {
                $dynImgs = json_decode(html_entity_decode($m[1]), true);
                if (is_array($dynImgs)) {
                    foreach (array_keys($dynImgs) as $dynUrl) {
                        $data['images'][] = $dynUrl;
                    }
                }
            }

            if (preg_match('/data-old-hires=["\'](https?:\/\/[^"\']+)["\']/is', $html, $m)) {
                $data['images'][] = $m[1];
            }

            preg_match_all('/<img[^>]+(?:class|id)=["\'][^"\']*(?:product|gallery|main|zoom|detail)[^"\']*["\'][^>]+src=["\'](https?:\/\/[^"\']+)["\']/is', $html, $mImgs);
            if (!empty($mImgs[1])) {
                foreach ($mImgs[1] as $imgUrl) {
                    $data['images'][] = $imgUrl;
                }
            }

            // Clean visible body text snippet
            $cleanText = preg_replace('/<(script|style|svg|nav|footer|header|iframe|noscript)[^>]*>.*?<\/\\1>/is', '', $html);
            $cleanText = strip_tags($cleanText);
            $cleanText = preg_replace('/\s+/', ' ', $cleanText);
            $data['sample_text'] = substr($cleanText, 0, 5000);

            $data['images'] = array_values(array_unique(array_filter($data['images'])));
        }

        return $data;
    }

    /**
     * Call Gemini API to extract and structure product details with multiple keys & model failover.
     */
    protected function callGeminiForProduct(array $pageData, string $rawInput): ?array
    {
        $prompt = "You are an expert e-commerce product catalog extractor for a POS hardware and software SaaS system in Bangladesh.
Your task is to analyze the provided product details (URL, title, keywords, metadata, JSON-LD schema, page text, or search query) and generate high-converting, accurate, comprehensive product data.

CRITICAL REQUIREMENTS:
1. 'name_bn': Create a clean, compelling, professional Bengali product title (e.g. '৮০মিমি হাই-স্পিড থার্মাল পিওএস রিসিট প্রিন্টার' or 'এইচপি এম২২এফ ২১.৫ ইঞ্চি আইপিএস মনিটর').
2. 'name_en': Accurate, professional English product title (e.g. 'HP M22f 21.5-inch IPS FHD Monitor' or '80mm High-Speed Thermal POS Receipt Printer').
3. 'price': Numeric price in BDT (Bangladeshi Taka). Extract actual selling price or realistic market price in Bangladesh. (e.g. 14500). Must be integer/float number.
4. 'regular_price': Numeric regular / MRP / cross-out strike price in BDT. If not specified, calculate 15% to 25% higher than price (e.g. 17500).
5. 'category_bn': Concise Bengali category badge. Choose or format appropriately from:
   - 'থার্মাল প্রিন্টার'
   - 'বারকোড স্ক্যানার'
   - 'ক্যাশ ড্রয়ার'
   - 'পিওএস টার্মিনাল'
   - 'ডিজিটাল ওয়েট স্কেল'
   - 'লেবেল ও স্টিকার প্রিন্টার'
   - 'থার্মাল পেপার রোল'
   - 'পিওএস মনিটর ও ডিসপ্লে'
   - 'পিওএস এক্সেসরিজ'
6. 'badge_left': Eye-catching promotional badge in Bengali (e.g. 'বেস্ট সেলার', 'হট ডিল -২০%', 'অফিসিয়াল পণ্য', 'টপ রেটেড', 'জনপ্রিয়').
7. 'badge_right': Stock badge ('ইন স্টক' or 'প্রি-অর্ডার'). Default: 'ইন স্টক'.
8. 'specs_bn': Short key feature highlights in Bengali separated by bullet ' • ' (e.g. '২১.৫ ইঞ্চি আইপিএস ডিসপ্লে • ফুল এইচডি রেজোলিউশন • স্লিম ও স্টাইলিশ ডিজাইন'). Max 100 characters.
9. 'image_url': The most direct, highest-resolution clean product image URL found in metadata/images list or empty string.

INPUT DATA:
- Raw Input/URL: " . $rawInput . "
- Extracted Slug Keywords: " . ($pageData['slug_keywords'] ?? 'N/A') . "
- Page Title: " . ($pageData['title'] ?? 'N/A') . "
- Meta Info: " . json_encode($pageData['meta'] ?? [], JSON_UNESCAPED_UNICODE) . "
- JSON-LD Data: " . json_encode(array_slice($pageData['json_ld'] ?? [], 0, 3), JSON_UNESCAPED_UNICODE) . "
- Candidate Image URLs: " . json_encode(array_slice($pageData['images'] ?? [], 0, 8), JSON_UNESCAPED_UNICODE) . "
- Webpage Text Snippet: " . ($pageData['sample_text'] ?? 'N/A') . "

OUTPUT FORMAT:
Return ONLY valid JSON matching this schema:
{
  \"name_bn\": string,
  \"name_en\": string,
  \"price\": number,
  \"regular_price\": number,
  \"category_bn\": string,
  \"badge_left\": string,
  \"badge_right\": string,
  \"specs_bn\": string,
  \"image_url\": string
}";

        $payload = [
            'contents' => [
                ['parts' => [['text' => $prompt]]]
            ],
            'generationConfig' => [
                'responseMimeType' => 'application/json',
                'temperature' => 0.2,
            ]
        ];

        $lastError = 'No response';

        foreach ($this->apiKeys as $apiKey) {
            foreach ($this->models as $model) {
                $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . $model . ':generateContent?key=' . urlencode($apiKey);

                $ch = curl_init($url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_TIMEOUT, 30);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload, JSON_INVALID_UTF8_SUBSTITUTE));

                $response = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $curlErr = curl_error($ch);
                curl_close($ch);

                if ($httpCode === 200 && !empty($response)) {
                    $data = json_decode($response, true);
                    $rawText = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
                    if (!empty($rawText)) {
                        $cleanJson = preg_replace('/^```(?:json)?\s*/i', '', trim($rawText));
                        $cleanJson = preg_replace('/\s*```$/', '', $cleanJson);
                        
                        // Extract JSON substring if wrapped with text
                        if (preg_match('/\{[\s\S]*\}/', $cleanJson, $matches)) {
                            $cleanJson = $matches[0];
                        }

                        $parsed = json_decode(trim($cleanJson), true);
                        if (is_array($parsed) && !empty($parsed['name_bn'])) {
                            return $parsed;
                        }
                    }
                }

                if (!empty($curlErr)) {
                    $lastError = "cURL error: " . $curlErr;
                } elseif ($httpCode !== 200) {
                    $lastError = "HTTP $httpCode - " . substr($response, 0, 200);
                }

                if ($httpCode === 404) {
                    continue; // try next candidate model
                }
            }
        }

        Log::error("GeminiProductExtractor failed: " . $lastError);
        throw new \Exception("AI Extraction: " . $lastError);
    }

    /**
     * Downloads an image from URL and centers it on an 800x800 solid white canvas.
     */
    public function downloadAndProcessImage(string $imageUrl, string $category = ''): ?string
    {
        $imageUrl = trim($imageUrl);
        if (empty($imageUrl) || !filter_var($imageUrl, FILTER_VALIDATE_URL)) {
            return null;
        }

        $ch = curl_init($imageUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_MAXREDIRS, 4);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: image/avif,image/webp,image/apng,image/svg+xml,image/*,*/*;q=0.8',
            'Referer: ' . parse_url($imageUrl, PHP_URL_SCHEME) . '://' . parse_url($imageUrl, PHP_URL_HOST)
        ]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);

        $imgData = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200 && strlen($imgData) > 1000) {
            $srcImg = @imagecreatefromstring($imgData);
            if ($srcImg !== false) {
                $origW = imagesx($srcImg);
                $origH = imagesy($srcImg);

                $targetSize = 800;
                $canvas = imagecreatetruecolor($targetSize, $targetSize);
                $white = imagecolorallocate($canvas, 255, 255, 255);
                imagefill($canvas, 0, 0, $white);

                $maxFit = $targetSize - 80;
                $scale = min($maxFit / $origW, $maxFit / $origH);
                $newW = max(1, (int)($origW * $scale));
                $newH = max(1, (int)($origH * $scale));
                $dstX = (int)(($targetSize - $newW) / 2);
                $dstY = (int)(($targetSize - $newH) / 2);

                imagecopyresampled($canvas, $srcImg, $dstX, $dstY, 0, 0, $newW, $newH, $origW, $origH);

                $dir = public_path('backend/images/hardware');
                if (!is_dir($dir)) {
                    @mkdir($dir, 0777, true);
                }

                $filename = 'pos_hw_ai_' . time() . '_' . Str::random(6) . '.jpg';
                $savePath = $dir . DIRECTORY_SEPARATOR . $filename;

                imagejpeg($canvas, $savePath, 92);
                imagedestroy($srcImg);
                imagedestroy($canvas);

                return 'backend/images/hardware/' . $filename;
            }
        }

        return null;
    }

    /**
     * Fallback to the closest studio white background photo from existing library.
     */
    protected function getMatchingDefaultImage(string $category, string $name): string
    {
        $text = mb_strtolower($category . ' ' . $name);

        if (str_contains($text, 'scanner') || str_contains($text, 'স্ক্যানার') || str_contains($text, 'barcode') || str_contains($text, 'বারকোড')) {
            if (str_contains($text, 'omni') || str_contains($text, 'desktop') || str_contains($text, 'supermarket') || str_contains($text, 'টেবিল')) {
                return 'backend/images/hardware/pos_omni_scanner.jpg';
            }
            return 'backend/images/hardware/pos_handheld_scanner.jpg';
        }

        if (str_contains($text, 'drawer') || str_contains($text, 'ড্রয়ার') || str_contains($text, 'ক্যাশ') || str_contains($text, 'cash')) {
            return 'backend/images/hardware/pos_cash_drawer.jpg';
        }

        if (str_contains($text, 'scale') || str_contains($text, 'ওয়েট') || str_contains($text, 'স্কেল') || str_contains($text, 'ওজন') || str_contains($text, 'weight')) {
            return 'backend/images/hardware/pos_weight_scale.jpg';
        }

        if (str_contains($text, 'label') || str_contains($text, 'লেবেল') || str_contains($text, 'স্টিকার') || str_contains($text, 'sticker')) {
            return 'backend/images/hardware/pos_label_printer.jpg';
        }

        if (str_contains($text, 'monitor') || str_contains($text, 'মনিটর') || str_contains($text, 'display') || str_contains($text, 'ডিসপ্লে') || str_contains($text, 'screen')) {
            return 'backend/images/hardware/pos_touch_terminal.jpg';
        }

        if (str_contains($text, 'terminal') || str_contains($text, 'টার্মিনাল') || str_contains($text, 'touch') || str_contains($text, 'টাচ') || str_contains($text, 'dual screen')) {
            return 'backend/images/hardware/pos_touch_terminal.jpg';
        }

        if (str_contains($text, 'paper') || str_contains($text, 'রোল') || str_contains($text, 'roll') || str_contains($text, 'পেপার')) {
            return 'backend/images/hardware/pos_thermal_paper.jpg';
        }

        return 'backend/images/hardware/pos_thermal_printer.jpg';
    }
}

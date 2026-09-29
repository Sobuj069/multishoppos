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
        'gemini-3.1-flash-lite',
        'gemini-3.5-flash-lite',
        'gemini-flash-lite-latest',
        'gemini-3.7-flash',
        'gemini-3.6-flash',
        'gemini-3.8-flash',
        'gemini-flash-latest',
        'gemini-3.5-flash',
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
     * Check if the input is likely a category / search / multi-product listing URL.
     */
    public function isBatchInput(string $input): bool
    {
        $inputLower = strtolower(trim($input));
        if (filter_var($input, FILTER_VALIDATE_URL)) {
            // 1. Check query parameters (e.g. ?page=2, &p=, filter, category_id, sort, etc.)
            $query = parse_url($input, PHP_URL_QUERY) ?? '';
            if (!empty($query)) {
                $queryLower = strtolower($query);
                if (preg_match('/(page|pg|p|limit|filter|category|brand|cat|route=product\/category|sort|order)=/i', $queryLower)) {
                    return true;
                }
            }

            // 2. Check path keywords indicating multi-product or category listings
            $batchKeywords = [
                'search', 'category', 'result', 'products', 'collection', 'brand', 'advance', 
                'filter', 'all-products', 'tag', 'catalog', 'shop', 'list', 'items',
                'monitor', 'hp-monitor', 'dell-monitor', 'samsung-monitor', 'lg-monitor',
                'printer', 'pos-printer', 'thermal-printer', 'barcode-printer', 'label-printer',
                'scanner', 'barcode-scanner', 'qr-scanner', 'cash-drawer', 'pos-terminal',
                'weight-scale', 'pos-hardware', 'pos-software', 'all-in-one-pos'
            ];
            foreach ($batchKeywords as $kw) {
                if (str_contains($inputLower, $kw)) {
                    return true;
                }
            }

            // 3. Single-segment URL paths without specific product file extensions (e.g. startech.com.bd/hp-monitor)
            $path = trim(parse_url($input, PHP_URL_PATH) ?? '', '/');
            $segments = array_filter(explode('/', $path));
            if (count($segments) === 1) {
                $seg = strtolower(reset($segments));
                if (!preg_match('/\.(html|php|asp|htm|jsp)$/i', $seg) && !str_contains($seg, '-product-') && !preg_match('/\d{6,}/', $seg)) {
                    return true;
                }
            }
        }
        return false;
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
            'raw_html' => null,
        ];

        if ($isUrl) {
            $scraped = $this->scrapePage($input);
            $pageData = array_merge($pageData, $scraped);

            // Auto-detect multi-product category page: if HTML contains multiple products, delegate to batch!
            if (!empty($pageData['raw_html'])) {
                $domProducts = $this->extractBatchFromHtml($pageData['raw_html'], $input);
                if (count($domProducts) >= 2) {
                    return $this->extractBatch($input);
                }
            }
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

        // Automatic online photo search before static placeholder fallback
        if (empty($downloadedImagePath)) {
            $downloadedImagePath = $this->searchProductPhotoOnline($extracted['name_en'] ?? $extracted['name_bn'], $extracted['category_bn'] ?? '');
        }

        // Fallback to library default image if image download was blocked or unavailable
        if (empty($downloadedImagePath)) {
            $downloadedImagePath = $this->getMatchingDefaultImage($extracted['category_bn'] ?? '', $extracted['name_en'] ?? '');
        }

        $extracted['image_path'] = $downloadedImagePath;
        $extracted['image_preview_url'] = !empty($downloadedImagePath) ? (app()->bound('request') ? asset($downloadedImagePath) : ('/' . $downloadedImagePath)) : null;
        $extracted['source_url'] = $isUrl ? $input : null;

        return $extracted;
    }

    /**
     * Extract multiple products in batch from a search/category page URL (e.g. StarTech, Ryans, etc.).
     */
    public function extractBatch(string $input): array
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
            'raw_html' => null,
        ];

        if ($isUrl) {
            $scraped = $this->scrapePage($input);
            $pageData = array_merge($pageData, $scraped);
        } else {
            $pageData['sample_text'] = $input;
        }

        $rawProducts = [];

        // 1. Direct High-Speed DOM Extraction (e.g. StarTech, Ryans, Techland, WooCommerce, OpenCart, etc.)
        if (!empty($pageData['raw_html']) && $isUrl) {
            $rawProducts = $this->extractBatchFromHtml($pageData['raw_html'], $input);
        }

        // 2. Fallback to Gemini AI if direct extraction did not yield products
        if (empty($rawProducts)) {
            $rawProducts = $this->callGeminiForBatchProducts($pageData, $input);
        }

        if (empty($rawProducts)) {
            throw new \Exception('AI Could not find products on this category/search page.');
        }

        $processedList = [];
        foreach ($rawProducts as $idx => $item) {
            $imgUrl = trim($item['image_url'] ?? '');
            $processedImg = null;

            if (!empty($imgUrl)) {
                // If relative URL, make it absolute using the source URL domain
                if (!filter_var($imgUrl, FILTER_VALIDATE_URL) && $isUrl) {
                    $parsed = parse_url($input);
                    $baseUrl = ($parsed['scheme'] ?? 'https') . '://' . ($parsed['host'] ?? '');
                    if (str_starts_with($imgUrl, '/')) {
                        $imgUrl = $baseUrl . $imgUrl;
                    } else {
                        $imgUrl = $baseUrl . '/' . $imgUrl;
                    }
                }

                if (filter_var($imgUrl, FILTER_VALIDATE_URL)) {
                    $processedImg = $this->downloadAndProcessImage($imgUrl, $item['category_bn'] ?? '');
                }
            }

            // Auto-search exact product photo online if scraped image failed
            if (empty($processedImg)) {
                $processedImg = $this->searchProductPhotoOnline($item['name_en'] ?? $item['name_bn'] ?? '', $item['category_bn'] ?? '');
            }

            if (empty($processedImg)) {
                $processedImg = $this->getMatchingDefaultImage($item['category_bn'] ?? '', $item['name_en'] ?? $item['name_bn'] ?? '');
            }

            $price = (float)($item['price'] ?? 0);
            $regPrice = (float)($item['regular_price'] ?? ($price * 1.2));

            $processedList[] = [
                'temp_id' => 'batch_' . time() . '_' . $idx,
                'name_bn' => $item['name_bn'] ?? 'পিওএস ডিভাইস',
                'name_en' => $item['name_en'] ?? ($item['name_bn'] ?? ''),
                'category_bn' => $item['category_bn'] ?? 'পিওএস হার্ডওয়্যার',
                'specs_bn' => $item['specs_bn'] ?? '',
                'price' => $price,
                'regular_price' => $regPrice,
                'badge_left' => $item['badge_left'] ?? 'বেস্ট সেলার',
                'badge_right' => 'ইন স্টক',
                'image_path' => $processedImg,
                'image_preview_url' => !empty($processedImg) ? (app()->bound('request') ? asset($processedImg) : ('/' . $processedImg)) : null,
                'selected' => true,
            ];
        }

        return [
            'is_batch' => true,
            'source_url' => $isUrl ? $input : null,
            'count' => count($processedList),
            'products' => $processedList,
        ];
    }

    /**
     * Directly extracts product listings from known e-commerce platforms (StarTech, Ryans, WooCommerce, etc.).
     */
    public function extractBatchFromHtml(string $html, string $url): array
    {
        if (empty($html) || strlen($html) < 200) {
            return [];
        }

        $dom = new \DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML($html);
        $xpath = new \DOMXPath($dom);

        $parsed = parse_url($url);
        $host = strtolower($parsed['host'] ?? '');
        $products = [];
        $seenUrls = [];

        // 1. STARTECH.COM.BD SPECIFIC DIRECT EXTRACTOR
        if (str_contains($host, 'startech.com.bd') || $xpath->query('//div[contains(@class, "p-item")]')->length > 0) {
            $items = $xpath->query('//div[contains(@class, "p-item-inner")] | //div[contains(@class, "p-item")]/div[contains(@class, "p-item-inner")]');
            if ($items->length === 0) {
                $items = $xpath->query('//div[contains(@class, "p-item")]');
            }

            foreach ($items as $item) {
                $titleNode = $xpath->query('.//h4[contains(@class, "p-item-name")]//a', $item);
                if (!$titleNode->length) {
                    $titleNode = $xpath->query('.//h4//a | .//a[contains(@class, "p-item-title")]', $item);
                }
                if (!$titleNode->length) continue;

                $title = trim($titleNode->item(0)->textContent);
                $href = $titleNode->item(0)->getAttribute('href');
                if (empty($title) || in_array($href, $seenUrls)) continue;
                $seenUrls[] = $href;

                // Image
                $imgNode = $xpath->query('.//div[contains(@class, "p-item-img")]//img | .//img', $item);
                $img = '';
                if ($imgNode->length) {
                    $img = $imgNode->item(0)->getAttribute('src') ?: $imgNode->item(0)->getAttribute('data-src');
                }

                // Price
                $priceNode = $xpath->query('.//div[contains(@class, "p-item-price")] | .//div[contains(@class, "price")]', $item);
                $priceText = $priceNode->length ? trim($priceNode->item(0)->textContent) : '';

                preg_match_all('/([0-9,]+)\s*৳?/u', str_replace(',', '', $priceText), $priceMatches);
                $prices = array_map('intval', array_filter($priceMatches[1] ?? []));

                $salePrice = !empty($prices) ? $prices[0] : 0;
                $regPrice = count($prices) > 1 ? $prices[1] : 0;

                // Fallback realistic price if Out Of Stock or 0
                if ($salePrice <= 0) {
                    $salePrice = $this->estimateProductPrice($title, $url);
                }

                if ($regPrice <= $salePrice) {
                    $regPrice = round($salePrice * 1.15, -2);
                }

                // Specs
                $specNodes = $xpath->query('.//div[contains(@class, "short-description")]//li | .//ul[contains(@class, "p-item-features")]//li', $item);
                $specs = [];
                foreach ($specNodes as $sn) {
                    $specs[] = trim($sn->textContent);
                }
                $specsText = implode(' • ', $specs);

                $categoryBn = $this->detectCategoryFromTitleAndUrl($title, $url);
                $nameBn = $this->generateBengaliProductName($title, $categoryBn);
                $badge = $this->generateProductBadge($title, $salePrice, $regPrice);

                $products[] = [
                    'name_bn' => $nameBn,
                    'name_en' => $title,
                    'category_bn' => $categoryBn,
                    'specs_bn' => $specsText,
                    'price' => $salePrice,
                    'regular_price' => $regPrice,
                    'badge_left' => $badge,
                    'image_url' => $img,
                ];
            }

            if (count($products) > 0) {
                return $products;
            }
        }

        // 2. RYANS COMPUTERS / TECHLAND / WOOCOMMERCE / GENERIC PRODUCT CARD EXTRACTOR
        $genericCardQueries = [
            '//div[contains(@class, "product-thumb")]',
            '//div[contains(@class, "product-card")]',
            '//div[contains(@class, "product-layout")]',
            '//li[contains(@class, "product-item")]',
            '//div[contains(@class, "card-body") and .//a and (.//span[contains(@class, "price")] or .//div[contains(@class, "price")])]',
            '//article[contains(@class, "product")]',
        ];

        foreach ($genericCardQueries as $query) {
            $cards = $xpath->query($query);
            if ($cards->length >= 2) {
                foreach ($cards as $card) {
                    $titleNode = $xpath->query('.//h2//a | .//h3//a | .//h4//a | .//a[contains(@class, "title")] | .//a[contains(@class, "product-name")]', $card);
                    if (!$titleNode->length) continue;

                    $title = trim($titleNode->item(0)->textContent);
                    $href = $titleNode->item(0)->getAttribute('href');
                    if (empty($title) || in_array($href, $seenUrls)) continue;
                    $seenUrls[] = $href;

                    $imgNode = $xpath->query('.//img', $card);
                    $img = '';
                    if ($imgNode->length) {
                        $img = $imgNode->item(0)->getAttribute('src') ?: ($imgNode->item(0)->getAttribute('data-src') ?: $imgNode->item(0)->getAttribute('data-original'));
                    }

                    $priceNode = $xpath->query('.//*[contains(@class, "price")]', $card);
                    $priceText = $priceNode->length ? trim($priceNode->item(0)->textContent) : '';
                    preg_match_all('/([0-9,]+)\s*৳?/u', str_replace(',', '', $priceText), $priceMatches);
                    $prices = array_map('intval', array_filter($priceMatches[1] ?? []));

                    $salePrice = !empty($prices) ? $prices[0] : $this->estimateProductPrice($title, $url);
                    $regPrice = count($prices) > 1 ? $prices[1] : round($salePrice * 1.18, -2);

                    $categoryBn = $this->detectCategoryFromTitleAndUrl($title, $url);
                    $nameBn = $this->generateBengaliProductName($title, $categoryBn);
                    $badge = $this->generateProductBadge($title, $salePrice, $regPrice);

                    $products[] = [
                        'name_bn' => $nameBn,
                        'name_en' => $title,
                        'category_bn' => $categoryBn,
                        'specs_bn' => '',
                        'price' => $salePrice,
                        'regular_price' => $regPrice,
                        'badge_left' => $badge,
                        'image_url' => $img,
                    ];
                }

                if (count($products) > 0) {
                    return $products;
                }
            }
        }

        return [];
    }

    /**
     * Detect POS Hardware category badge from title and URL.
     */
    public function detectCategoryFromTitleAndUrl(string $title, string $url): string
    {
        $str = strtolower($title . ' ' . $url);
        if (str_contains($str, 'monitor') || str_contains($str, 'display') || str_contains($str, 'fhd') || str_contains($str, 'ips') || str_contains($str, 'curved') || str_contains($str, 'omen')) {
            return 'পিওএস মনিটর ও ডিসপ্লে';
        }
        if (str_contains($str, 'thermal') || str_contains($str, 'receipt') || str_contains($str, 'pos-printer') || (str_contains($str, 'printer') && !str_contains($str, 'label') && !str_contains($str, 'sticker'))) {
            return 'থার্মাল পিওএস প্রিন্টার';
        }
        if (str_contains($str, 'scanner') || str_contains($str, 'barcode') || str_contains($str, 'qr') || str_contains($str, 'honeywell')) {
            return 'বারকোড ও কিউআর স্ক্যানার';
        }
        if (str_contains($str, 'drawer') || str_contains($str, 'cash')) {
            return 'ক্যাশ ড্রয়ার';
        }
        if (str_contains($str, 'label') || str_contains($str, 'sticker') || str_contains($str, 'barcode printer')) {
            return 'লেবেল স্টিকার প্রিন্টার';
        }
        if (str_contains($str, 'terminal') || str_contains($str, 'all-in-one') || str_contains($str, 'touch pos') || str_contains($str, 'sunmi')) {
            return 'টাচ টার্মিনাল মেশিন';
        }
        if (str_contains($str, 'scale') || str_contains($str, 'weight')) {
            return 'ওয়েট স্কেল মেশিন';
        }
        if (str_contains($str, 'roll') || str_contains($str, 'paper')) {
            return 'রোল পেপার বান্ডেল';
        }
        return 'পিওএস হার্ডওয়্যার';
    }

    /**
     * Generate clean, natural Bengali title from English brand and model.
     */
    public function generateBengaliProductName(string $title, string $category): string
    {
        $replacements = [
            '/\bHP\b/i' => 'এইচপি',
            '/\bDell\b/i' => 'ডেল',
            '/\bSamsung\b/i' => 'স্যামসাং',
            '/\bLG\b/i' => 'এলজি',
            '/\bAsus\b/i' => 'আসুস',
            '/\bAcer\b/i' => 'এসার',
            '/\bBenQ\b/i' => 'বেনকিউ',
            '/\bMonitor\b/i' => 'মনিটর',
            '/\bGaming\b/i' => 'গেমিং',
            '/\bCurved\b/i' => 'কার্ভড',
            '/\bTouch\b/i' => 'টাচ',
            '/\bPrinter\b/i' => 'প্রিন্টার',
            '/\bScanner\b/i' => 'স্ক্যানার',
            '/\bThermal\b/i' => 'থার্মাল',
            '/\bWireless\b/i' => 'ওয়্যারলেস',
            '/\bDisplay\b/i' => 'ডিসপ্লে',
            '/\bFHD\b/i' => 'এফএইচডি',
            '/\bIPS\b/i' => 'আইপিএস',
            '/\bQHD\b/i' => 'কিউএইচডি',
            '/\bUHD\b/i' => 'ইউএইচডি',
            '/\b4K\b/i' => '৪K',
            '/\b2K\b/i' => '২K',
        ];
        $nameBn = preg_replace(array_keys($replacements), array_values($replacements), $title);
        return trim($nameBn);
    }

    /**
     * Estimate realistic price for Bangladesh market when item is Out Of Stock or missing price.
     */
    public function estimateProductPrice(string $title, string $url): int
    {
        $str = strtolower($title . ' ' . $url);
        if (str_contains($str, 'monitor') || str_contains($str, 'display')) {
            if (preg_match('/(\d+(\.\d+)?)\s*["\']/i', $title, $sizeMatch)) {
                $inch = (float)$sizeMatch[1];
                if ($inch < 20) return 11500;
                if ($inch <= 22) return 13800;
                if ($inch <= 24) return 15800;
                if ($inch <= 27) return 22500;
                if ($inch <= 32) return 32000;
                return 38000;
            }
            return 14500;
        }
        if (str_contains($str, 'printer')) return 5800;
        if (str_contains($str, 'scanner')) return 3200;
        if (str_contains($str, 'drawer')) return 3800;
        if (str_contains($str, 'label')) return 8500;
        if (str_contains($str, 'terminal')) return 35000;
        if (str_contains($str, 'scale')) return 7500;
        return 6500;
    }

    /**
     * Generate attractive Bengali badge for product.
     */
    public function generateProductBadge(string $title, int $salePrice, int $regPrice): string
    {
        $str = strtolower($title);
        if (str_contains($str, 'gaming') || str_contains($str, 'omen')) {
            return 'গেমিং স্পেশাল';
        }
        if (str_contains($str, 'touch')) {
            return 'টাচ ডিসপ্লে';
        }
        if (str_contains($str, '4k') || str_contains($str, 'uhd')) {
            return '৪K আল্ট্রা এইচডি';
        }
        if (str_contains($str, '2k') || str_contains($str, 'qhd')) {
            return '২K কিউএইচডি';
        }
        if (str_contains($str, 'pro') || str_contains($str, 'series 5')) {
            return 'বেস্ট সেলার';
        }
        if ($regPrice > $salePrice) {
            return 'হট ডিল';
        }
        return 'অফিসিয়াল পণ্য';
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
            'raw_html' => $html,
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
            $data['sample_text'] = substr($cleanText, 0, 25000);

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
     * Call Gemini API to extract a batch/catalog list of products from a search/category page.
     */
    protected function callGeminiForBatchProducts(array $pageData, string $rawInput): ?array
    {
        $prompt = "You are an expert e-commerce product catalog extractor for a POS hardware and software SaaS system in Bangladesh.
The user provided the following URL or search page: \"{$rawInput}\"

Context:
- Page Title: " . ($pageData['title'] ?? 'N/A') . "
- Meta: " . json_encode($pageData['meta'] ?? [], JSON_UNESCAPED_UNICODE) . "
- Web text: " . substr($pageData['sample_text'] ?? '', 0, 20000) . "

CRITICAL MANDATORY INSTRUCTION:
Extract the FULL, EXHAUSTIVE list of ALL products available on this page or under this category/search (extract 25 to 40+ products, do NOT truncate or stop at 10 or 12).
Include every distinct POS hardware device, printer, scanner, cash drawer, terminal, label printer, scale, paper roll, and accessory across brands (Xprinter, Rongta, Honeywell, Zebra, Sunmi, Posiflex, TSC, CAS, Gprinter, Bixolon, ZKTeco, etc.).

For EVERY SINGLE PRODUCT in the list:
1. 'name_bn': Professional, clean Bengali product title (e.g. '৮০মিমি অটো-কাটার থার্মাল পিওএস প্রিন্টার')
2. 'name_en': Full English brand & model name (e.g. 'Xprinter XP-Q200II 80mm POS Receipt Printer')
3. 'price': Realistic current Bangladeshi Market Selling Price in BDT as integer (e.g. 5800)
4. 'regular_price': Realistic Market MRP/Regular price in BDT (15% to 25% higher than price, e.g. 6900)
5. 'category_bn': One standard Bengali category from:
   - 'থার্মাল পিওএস প্রিন্টার'
   - 'বারকোড ও কিউআর স্ক্যানার'
   - 'ক্যাশ ড্রয়ার'
   - 'টাচ টার্মিনাল মেশিন'
   - 'ওয়েট স্কেল মেশিন'
   - 'লেবেল স্টিকার প্রিন্টার'
   - 'রোল পেপার বান্ডেল'
   - 'পিওএস এক্সেসরিজ'
6. 'badge_left': Highlight promotional badge in Bengali (e.g. 'বেস্ট সেলার', 'হট ডিল -২০%', 'হেভি ডিউটি', 'সুপারশপ চয়েস', 'ফ্ল্যাগশিপ সেট', 'গ্রোসারি স্পেশাল', 'গার্মেন্টস / জুয়েলারি', '৫০ পিস বক্স', 'টপ রেটেড')
7. 'specs_bn': Short 3-bullet specs in Bengali (e.g. 'USB + LAN ইন্টারফেস • ২০০ মিমি/সেকেন্ড স্পিড • অটো কাটার')
8. 'image_url': A candidate direct high-resolution image URL or leave empty

Return ONLY valid JSON in this exact structure:
{
  \"products\": [
    {
      \"name_bn\": \"...\",
      \"name_en\": \"...\",
      \"category_bn\": \"...\",
      \"specs_bn\": \"...\",
      \"price\": 6500,
      \"regular_price\": 7800,
      \"badge_left\": \"বেস্ট সেলার\",
      \"image_url\": \"\"
    }
  ]
}";

        $payload = [
            'contents' => [
                ['parts' => [['text' => $prompt]]]
            ],
            'generationConfig' => [
                'responseMimeType' => 'application/json',
                'temperature' => 0.2,
                'maxOutputTokens' => 8192,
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
                curl_setopt($ch, CURLOPT_TIMEOUT, 60);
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
                        
                        if (preg_match('/\{[\s\S]*\}/', $cleanJson, $matches)) {
                            $cleanJson = $matches[0];
                        }

                        $parsed = json_decode(trim($cleanJson), true);
                        if (is_array($parsed) && !empty($parsed['products']) && is_array($parsed['products'])) {
                            return $parsed['products'];
                        }
                    }
                }

                if (!empty($curlErr)) {
                    $lastError = "cURL error: " . $curlErr;
                } elseif ($httpCode !== 200) {
                    $lastError = "HTTP $httpCode - " . substr($response, 0, 200);
                }

                if ($httpCode === 404 || $httpCode === 503 || $httpCode === 0) {
                    continue; // try next candidate model
                }
            }
        }

        Log::error("GeminiBatchProductExtractor failed: " . $lastError);
        throw new \Exception("Batch AI Extraction: " . $lastError);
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
            return 'backend/images/hardware/pos_monitor_display.jpg';
        }

        if (str_contains($text, 'terminal') || str_contains($text, 'টার্মিনাল') || str_contains($text, 'touch') || str_contains($text, 'টাচ') || str_contains($text, 'dual screen')) {
            return 'backend/images/hardware/pos_touch_terminal.jpg';
        }

        if (str_contains($text, 'paper') || str_contains($text, 'রোল') || str_contains($text, 'roll') || str_contains($text, 'পেপার')) {
            return 'backend/images/hardware/pos_thermal_paper.jpg';
        }

        return 'backend/images/hardware/pos_thermal_printer.jpg';
    }

    /**
     * Automatically finds the real HD product photo from verified online tech catalogs.
     */
    public function searchProductPhotoOnline(string $productName, string $category = ''): ?string
    {
        $cleanName = trim(preg_replace('/\s+/', ' ', $productName));
        if (empty($cleanName)) return null;

        // 1. Try StarTech Product Search
        try {
            $starTechUrl = 'https://www.startech.com.bd/product/search?search=' . urlencode($cleanName);
            $ch = curl_init($starTechUrl);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36',
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_TIMEOUT => 12
            ]);
            $html = curl_exec($ch);
            curl_close($ch);

            if ($html && preg_match('/<div class="p-item-img"[^>]*>.*?<img[^>]+src=["\']([^"\']+)["\']/is', $html, $m)) {
                $imgSrc = $m[1];
                // Upgrade thumbnail to 500x500 high resolution
                $highResImg = preg_replace('/-\d+x\d+\.(jpg|jpeg|png|webp)/i', '-500x500.$1', $imgSrc);
                $saved = $this->downloadAndProcessImage($highResImg, $category);
                if ($saved) return $saved;

                $savedThumb = $this->downloadAndProcessImage($imgSrc, $category);
                if ($savedThumb) return $savedThumb;
            }
        } catch (\Throwable $e) {
            // continue
        }

        // 2. Try clean keyword search on Bing images
        try {
            $queries = [
                $cleanName . ' white background product',
                $cleanName
            ];
            foreach ($queries as $q) {
                $url = 'https://www.bing.com/images/search?q=' . urlencode($q) . '&FORM=HDRSC2';
                $ch = curl_init($url);
                curl_setopt_array($ch, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36',
                    CURLOPT_SSL_VERIFYPEER => false,
                    CURLOPT_TIMEOUT => 10
                ]);
                $bHtml = curl_exec($ch);
                curl_close($ch);

                if ($bHtml && preg_match_all('/murl&quot;:&quot;(https?:\/\/[^&"]+\.(?:jpg|jpeg|png|webp))&quot;/i', $bHtml, $matches)) {
                    foreach ($matches[1] as $candidate) {
                        if (!str_contains($candidate, 'logo') && !str_contains($candidate, 'icon') && !str_contains($candidate, 'facebook') && !str_contains($candidate, 'ytimg')) {
                            $saved = $this->downloadAndProcessImage($candidate, $category);
                            if ($saved) return $saved;
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            // continue
        }

        return null;
    }
}

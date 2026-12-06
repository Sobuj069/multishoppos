<?php

namespace App\Models;

use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class WebVisit extends Model
{
    use HasFactory;

    protected $table = 'web_visits';

    protected $guarded = [];

    protected $casts = [
        'is_bot'          => 'boolean',
        'is_unique_today' => 'boolean',
        'visited_date'    => 'date',
    ];

    public static function ensureTableExists(): void
    {
        try {
            if (!Schema::hasTable('web_visits')) {
                Schema::create('web_visits', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('tenant_id')->nullable()->index();
                    $table->string('session_id', 100)->nullable()->index();
                    $table->string('ip_address', 45)->nullable()->index();
                    $table->string('country', 80)->nullable();
                    $table->string('device_type', 30)->default('Desktop');
                    $table->string('browser', 50)->default('Other');
                    $table->string('os', 50)->default('Other');
                    $table->boolean('is_bot')->default(false)->index();
                    $table->string('bot_name', 60)->nullable();
                    $table->string('source_channel', 40)->default('Direct')->index();
                    $table->string('source_name', 80)->default('Direct');
                    $table->text('referrer_url')->nullable();
                    $table->string('referrer_domain', 150)->nullable();
                    $table->string('landing_path', 255)->default('/');
                    $table->string('search_keyword', 255)->nullable();
                    $table->string('utm_source', 100)->nullable();
                    $table->string('utm_medium', 100)->nullable();
                    $table->string('utm_campaign', 120)->nullable();
                    $table->text('user_agent')->nullable();
                    $table->boolean('is_unique_today')->default(true)->index();
                    $table->date('visited_date')->index();
                    $table->timestamps();
                });
            }
        } catch (\Throwable $e) {
            // Safe fallback
        }
    }

    /**
     * Record a live website visit and attribute SEO / Social / Referral / Direct source.
     */
    public static function recordVisit(Request $request, ?int $tenantId = null, ?string $customPath = null): ?self
    {
        try {
            self::ensureTableExists();

            $ua = (string) ($request->userAgent() ?: '');
            $ip = (string) ($request->ip() ?: '0.0.0.0');
            $sessionId = $request->hasSession() ? (string) $request->session()->getId() : md5($ip . $ua);
            $today = Carbon::today()->toDateString();
            $path = $customPath ?: ('/' . ltrim((string) $request->path(), '/'));

            // Parse Bot vs Human
            [$isBot, $botName] = self::detectBot($ua);
            $deviceType = $isBot ? 'Bot' : self::detectDevice($ua);
            $browser    = $isBot ? ($botName ?: 'Bot') : self::detectBrowser($ua);
            $os         = $isBot ? 'Crawler' : self::detectOs($ua);

            // Detect Country from proxy/CDN headers (Cloudflare/Vercel/Nginx GeoIP) with safe fallback
            $country = $request->header('CF-IPCountry')
                ?: $request->header('X-Country-Code')
                ?: ($ip === '127.0.0.1' || $ip === '::1' ? 'Localhost (BD)' : 'Unknown');

            // Parse Referrer & UTM Attribution
            $referrerUrl = (string) $request->headers->get('referer', '');
            $currentHost = strtolower((string) $request->getHost());
            $refDomain = '';
            if ($referrerUrl !== '') {
                $parsedHost = strtolower((string) parse_url($referrerUrl, PHP_URL_HOST));
                if ($parsedHost !== '' && $parsedHost !== $currentHost) {
                    $refDomain = preg_replace('/^www\./', '', $parsedHost);
                } else {
                    // Internal navigation reload — keep original session attribution if available
                    $referrerUrl = '';
                }
            }

            $utmSource   = trim((string) $request->query('utm_source', ''));
            $utmMedium   = trim((string) $request->query('utm_medium', ''));
            $utmCampaign = trim((string) $request->query('utm_campaign', ''));
            $gclid       = trim((string) $request->query('gclid', ''));
            $fbclid      = trim((string) $request->query('fbclid', ''));

            [$sourceChannel, $sourceName, $keyword] = self::classifySource(
                $refDomain,
                $referrerUrl,
                $utmSource,
                $utmMedium,
                $gclid,
                $fbclid
            );

            // Preserve first-touch attribution in session so reloads or form submits stay attributed!
            if ($request->hasSession()) {
                if ($sourceChannel !== 'Direct') {
                    $request->session()->put('web_visit_attribution', [
                        'source_channel'  => $sourceChannel,
                        'source_name'     => $sourceName,
                        'referrer_domain' => $refDomain ?: $sourceName,
                        'utm_source'      => $utmSource,
                    ]);
                } elseif ($request->session()->has('web_visit_attribution') && $referrerUrl === '' && !$isBot) {
                    // Keep Direct on subsequent visit unless submitting enquiry
                }
            }

            // Avoid duplicate rapid hits within 15 seconds for same session + path
            $recentHit = self::where('session_id', $sessionId)
                ->where('landing_path', $path)
                ->where('visited_date', $today)
                ->where('created_at', '>=', now()->subSeconds(15))
                ->exists();

            if ($recentHit) {
                return null;
            }

            $alreadyVisitedToday = self::where('visited_date', $today)
                ->where(function ($q) use ($sessionId, $ip) {
                    $q->where('session_id', $sessionId)
                      ->orWhere('ip_address', $ip);
                })
                ->exists();

            return self::create([
                'tenant_id'       => $tenantId,
                'session_id'      => substr($sessionId, 0, 100),
                'ip_address'      => substr($ip, 0, 45),
                'country'         => substr((string) $country, 0, 80),
                'device_type'     => $deviceType,
                'browser'         => $browser,
                'os'              => $os,
                'is_bot'          => $isBot,
                'bot_name'        => $botName,
                'source_channel'  => $isBot ? 'Search Bot' : $sourceChannel,
                'source_name'     => $isBot ? ($botName ?: 'Bot') : $sourceName,
                'referrer_url'    => $referrerUrl ?: null,
                'referrer_domain' => $refDomain ?: null,
                'landing_path'    => substr($path, 0, 255),
                'search_keyword'  => $keyword ? substr($keyword, 0, 255) : null,
                'utm_source'      => $utmSource ? substr($utmSource, 0, 100) : null,
                'utm_medium'      => $utmMedium ? substr($utmMedium, 0, 100) : null,
                'utm_campaign'    => $utmCampaign ? substr($utmCampaign, 0, 120) : null,
                'user_agent'      => $ua ? substr($ua, 0, 1000) : null,
                'is_unique_today' => !$alreadyVisitedToday,
                'visited_date'    => $today,
            ]);
        } catch (\Throwable $e) {
            return null;
        }
    }

    private static function detectBot(string $ua): array
    {
        $bots = [
            'Googlebot'          => 'googlebot',
            'Google-Inspection'  => 'google-inspectiontool',
            'Bingbot'            => 'bingbot',
            'Yahoo Slurp'        => 'slurp',
            'DuckDuckBot'        => 'duckduckbot',
            'YandexBot'          => 'yandex',
            'Baiduspider'        => 'baiduspider',
            'Facebook Bot'       => 'facebookexternalhit',
            'WhatsApp Preview'   => 'whatsapp',
            'LinkedIn Bot'       => 'linkedinbot',
            'Twitter Bot'        => 'twitterbot',
            'Applebot'           => 'applebot',
            'AhrefsBot'          => 'ahrefsbot',
            'SemrushBot'         => 'semrushbot',
        ];
        $lower = strtolower($ua);
        foreach ($bots as $label => $needle) {
            if (str_contains($lower, $needle)) {
                return [true, $label];
            }
        }
        if ($lower === '' || preg_match('/bot|crawl|spider|slurp|mediapartners/i', $ua)) {
            return [true, 'Web Crawler'];
        }
        return [false, null];
    }

    private static function detectDevice(string $ua): string
    {
        if (preg_match('/ipad|tablet|playbook|silk/i', $ua)) {
            return 'Tablet';
        }
        if (preg_match('/mobile|android|iphone|ipod|blackberry|opera mini|iemobile/i', $ua)) {
            return 'Mobile';
        }
        return 'Desktop';
    }

    private static function detectBrowser(string $ua): string
    {
        if (str_contains($ua, 'Edg/')) return 'Edge';
        if (str_contains($ua, 'OPR/') || str_contains($ua, 'Opera')) return 'Opera';
        if (str_contains($ua, 'Chrome/') && !str_contains($ua, 'Chromium')) return 'Chrome';
        if (str_contains($ua, 'Firefox/')) return 'Firefox';
        if (str_contains($ua, 'Safari/') && !str_contains($ua, 'Chrome/')) return 'Safari';
        return 'Other';
    }

    private static function detectOs(string $ua): string
    {
        if (stripos($ua, 'Windows') !== false) return 'Windows';
        if (stripos($ua, 'Android') !== false) return 'Android';
        if (stripos($ua, 'iPhone') !== false || stripos($ua, 'iPad') !== false) return 'iOS';
        if (stripos($ua, 'Mac OS') !== false || stripos($ua, 'Macintosh') !== false) return 'macOS';
        if (stripos($ua, 'Linux') !== false) return 'Linux';
        return 'Other';
    }

    private static function classifySource(string $refDomain, string $refUrl, string $utmSource, string $utmMedium, string $gclid, string $fbclid): array
    {
        $keyword = null;
        if ($refUrl !== '') {
            parse_str((string) parse_url($refUrl, PHP_URL_QUERY), $qParams);
            if (!empty($qParams['q'])) {
                $keyword = trim((string) $qParams['q']);
            } elseif (!empty($qParams['p'])) {
                $keyword = trim((string) $qParams['p']);
            }
        }

        // Paid / Campaign Check
        $mediumLower = strtolower($utmMedium);
        if ($gclid !== '' || in_array($mediumLower, ['cpc', 'ppc', 'paid', 'ads', 'paid_social'])) {
            $name = $utmSource !== '' ? ucfirst($utmSource) : ($gclid !== '' ? 'Google Ads' : 'Paid Campaign');
            return ['Paid / UTM', $name, $keyword];
        }

        if ($utmSource !== '') {
            $us = strtolower($utmSource);
            if (in_array($us, ['google', 'bing', 'yahoo', 'duckduckgo']) && $mediumLower === 'organic') {
                return ['Organic SEO', ucfirst($us), $keyword];
            }
            if (in_array($us, ['facebook', 'fb', 'instagram', 'linkedin', 'whatsapp', 'youtube', 'tiktok', 'twitter'])) {
                return ['Social', ucfirst($us === 'fb' ? 'Facebook' : $us), $keyword];
            }
            return ['Paid / UTM', ucfirst($utmSource), $keyword];
        }

        // Search Engines (Organic SEO)
        $searchEngines = [
            'google.'     => 'Google',
            'bing.com'    => 'Bing',
            'yahoo.com'   => 'Yahoo',
            'duckduckgo.' => 'DuckDuckGo',
            'yandex.'     => 'Yandex',
            'baidu.com'   => 'Baidu',
            'ecosia.org'  => 'Ecosia',
        ];
        foreach ($searchEngines as $needle => $label) {
            if ($refDomain !== '' && str_contains($refDomain, $needle)) {
                return ['Organic SEO', $label, $keyword];
            }
        }

        // Social Platforms
        if ($fbclid !== '') {
            return ['Social', 'Facebook', $keyword];
        }
        $socials = [
            'facebook.com'  => 'Facebook',
            'l.facebook.'   => 'Facebook',
            'm.facebook.'   => 'Facebook',
            'fb.com'        => 'Facebook',
            'instagram.com' => 'Instagram',
            'linkedin.com'  => 'LinkedIn',
            'lnkd.in'       => 'LinkedIn',
            't.co'          => 'X / Twitter',
            'twitter.com'   => 'X / Twitter',
            'x.com'         => 'X / Twitter',
            'youtube.com'   => 'YouTube',
            'youtu.be'      => 'YouTube',
            'whatsapp.com'  => 'WhatsApp',
            'wa.me'         => 'WhatsApp',
            'tiktok.com'    => 'TikTok',
        ];
        foreach ($socials as $needle => $label) {
            if ($refDomain !== '' && str_contains($refDomain, $needle)) {
                return ['Social', $label, $keyword];
            }
        }

        if ($refDomain !== '') {
            return ['Referral', $refDomain, $keyword];
        }

        return ['Direct', 'Direct', null];
    }

    /**
     * Build complete analytics summary + SEO attribution data for Admin Dashboard.
     */
    public static function getDashboardMetrics(
        ?int $tenantId = null,
        int $days = 30,
        ?string $startDate = null,
        ?string $endDate = null
    ): array {
        self::ensureTableExists();
        WebEnquiry::ensureTableExists();

        $today = Carbon::today()->toDateString();
        $isCustomRange = false;

        if (!empty($startDate) && !empty($endDate)) {
            try {
                $rangeStart = Carbon::parse($startDate)->startOfDay();
                $rangeEnd   = Carbon::parse($endDate)->startOfDay();
                if ($rangeStart->gt($rangeEnd)) {
                    [$rangeStart, $rangeEnd] = [$rangeEnd, $rangeStart];
                }
                $isCustomRange = true;
            } catch (\Throwable $e) {
                $rangeEnd   = Carbon::today();
                $rangeStart = Carbon::today()->subDays(max(0, $days - 1));
            }
        } else {
            $days = max(1, $days);
            $rangeEnd   = Carbon::today();
            $rangeStart = Carbon::today()->subDays($days - 1);
        }

        $sinceDate = $rangeStart->toDateString();
        $untilDate = $rangeEnd->toDateString();
        $diffDays  = $rangeStart->diffInDays($rangeEnd) + 1;
        $rangeLabel = $isCustomRange
            ? ($rangeStart->format('d M Y') . ' – ' . $rangeEnd->format('d M Y'))
            : ($days === 1 ? 'Today (' . $rangeEnd->format('d M') . ')' : "Last {$days} Days");

        $baseHuman = self::where('is_bot', false);
        if ($tenantId) {
            $baseHuman->where(function ($q) use ($tenantId) {
                $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
            });
        }

        $periodHuman = (clone $baseHuman)->whereBetween('visited_date', [$sinceDate, $untilDate]);

        $totalVisitsAll     = (clone $baseHuman)->count();
        $totalUniqueAll     = (clone $baseHuman)->where('is_unique_today', true)->count();
        $todayVisits        = (clone $baseHuman)->where('visited_date', $today)->count();
        $todayUnique        = (clone $baseHuman)->where('visited_date', $today)->where('is_unique_today', true)->count();

        $totalVisitsPeriod  = (clone $periodHuman)->count();
        $uniqueVisitsPeriod = (clone $periodHuman)->where('is_unique_today', true)->count();
        $seoVisitsPeriod    = (clone $periodHuman)->where('source_channel', 'Organic SEO')->count();
        $seoSharePercent    = $totalVisitsPeriod > 0 ? round(($seoVisitsPeriod / $totalVisitsPeriod) * 100, 1) : 0;

        $botBase = self::where('is_bot', true);
        if ($tenantId) {
            $botBase->where(function ($q) use ($tenantId) {
                $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
            });
        }
        $botCrawlsTotal  = (clone $botBase)->count();
        $botCrawlsPeriod = (clone $botBase)->whereBetween('visited_date', [$sinceDate, $untilDate])->count();

        // Channel Breakdown (selected range)
        $channelRows = (clone $periodHuman)
            ->select('source_channel', DB::raw('COUNT(*) as total'))
            ->groupBy('source_channel')
            ->orderByDesc('total')
            ->get();

        // Top Sources (Google, Facebook, Bing, Direct, etc.)
        $topSources = (clone $periodHuman)
            ->select('source_name', 'source_channel', DB::raw('COUNT(*) as total'))
            ->groupBy('source_name', 'source_channel')
            ->orderByDesc('total')
            ->take(8)
            ->get();

        // Device Breakdown
        $deviceStats = (clone $periodHuman)
            ->select('device_type', DB::raw('COUNT(*) as total'))
            ->groupBy('device_type')
            ->orderByDesc('total')
            ->get();

        // Browser Breakdown
        $browserStats = (clone $periodHuman)
            ->select('browser', DB::raw('COUNT(*) as total'))
            ->groupBy('browser')
            ->orderByDesc('total')
            ->get();

        // Country Breakdown
        $countryStats = (clone $periodHuman)
            ->select('country', DB::raw('COUNT(*) as total'))
            ->groupBy('country')
            ->orderByDesc('total')
            ->take(8)
            ->get();

        // Trend Builder: hourly when single day is chosen, daily across selected range (up to 90 points)
        $dailyTrend = [];
        $maxDaily = 1;

        if ($diffDays === 1) {
            $singleRows = (clone $periodHuman)->select('created_at', 'source_channel', 'is_unique_today')->get();
            $hourBuckets = [];
            foreach ($singleRows as $r) {
                $h = $r->created_at ? $r->created_at->format('H') : '00';
                if (!isset($hourBuckets[$h])) {
                    $hourBuckets[$h] = ['total' => 0, 'seo' => 0, 'unique' => 0];
                }
                $hourBuckets[$h]['total']++;
                if ($r->source_channel === 'Organic SEO') {
                    $hourBuckets[$h]['seo']++;
                }
                if ($r->is_unique_today) {
                    $hourBuckets[$h]['unique']++;
                }
            }
            for ($h = 0; $h < 24; $h += 2) {
                $h1 = str_pad((string) $h, 2, '0', STR_PAD_LEFT);
                $h2 = str_pad((string) ($h + 1), 2, '0', STR_PAD_LEFT);
                $tot  = ($hourBuckets[$h1]['total'] ?? 0) + ($hourBuckets[$h2]['total'] ?? 0);
                $seoV = ($hourBuckets[$h1]['seo'] ?? 0) + ($hourBuckets[$h2]['seo'] ?? 0);
                $uniq = ($hourBuckets[$h1]['unique'] ?? 0) + ($hourBuckets[$h2]['unique'] ?? 0);
                if ($tot > $maxDaily) {
                    $maxDaily = $tot;
                }
                $dailyTrend[] = [
                    'date'   => $h1 . ':00',
                    'total'  => $tot,
                    'seo'    => $seoV,
                    'unique' => $uniq,
                ];
            }
        } else {
            // For presets >= 7d or custom range, show selected period (cap display start if > 90d so charts remain readable)
            $chartStart = $diffDays > 90 ? $rangeEnd->copy()->subDays(89) : $rangeStart->copy();
            $rawTrend = (clone $baseHuman)
                ->whereBetween('visited_date', [$chartStart->toDateString(), $untilDate])
                ->select(
                    'visited_date',
                    DB::raw('COUNT(*) as total_visits'),
                    DB::raw("SUM(CASE WHEN source_channel = 'Organic SEO' THEN 1 ELSE 0 END) as seo_visits"),
                    DB::raw("SUM(CASE WHEN is_unique_today = 1 THEN 1 ELSE 0 END) as unique_visits")
                )
                ->groupBy('visited_date')
                ->get()
                ->keyBy(fn($r) => $r->visited_date instanceof Carbon ? $r->visited_date->toDateString() : (string) $r->visited_date);

            $period = CarbonPeriod::create($chartStart, $rangeEnd);
            foreach ($period as $d) {
                $dKey = $d->toDateString();
                $row  = $rawTrend->get($dKey);
                $tot  = $row ? (int) $row->total_visits : 0;
                $seoV = $row ? (int) $row->seo_visits : 0;
                $uniq = $row ? (int) $row->unique_visits : 0;
                if ($tot > $maxDaily) {
                    $maxDaily = $tot;
                }
                $dailyTrend[] = [
                    'date'   => $d->format('d M'),
                    'total'  => $tot,
                    'seo'    => $seoV,
                    'unique' => $uniq,
                ];
            }
        }

        // Enquiry / Lead SEO Attribution (All-time + Selected Range)
        $enqQuery = WebEnquiry::query();
        if ($tenantId) {
            $enqQuery->where(function ($q) use ($tenantId) {
                $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
            });
        }
        $enqPeriodQuery = (clone $enqQuery)
            ->whereDate('created_at', '>=', $sinceDate)
            ->whereDate('created_at', '<=', $untilDate);

        $totalLeads       = (clone $enqQuery)->count();
        $totalLeadsPeriod = (clone $enqPeriodQuery)->count();
        $hasChannelCol    = Schema::hasColumn('web_enquiries', 'source_channel');
        $seoLeads         = $hasChannelCol ? (clone $enqQuery)->where('source_channel', 'Organic SEO')->count() : 0;
        $seoLeadsPeriod   = $hasChannelCol ? (clone $enqPeriodQuery)->where('source_channel', 'Organic SEO')->count() : 0;

        // Recent Live Visitors within selected range
        $recentVisitors = (clone $periodHuman)
            ->orderByDesc('id')
            ->take(40)
            ->get();

        // Recent Search Engine Crawlers within selected range
        $recentBots = (clone $botBase)
            ->whereBetween('visited_date', [$sinceDate, $untilDate])
            ->orderByDesc('id')
            ->take(15)
            ->get();

        return [
            'range_start'         => $sinceDate,
            'range_end'           => $untilDate,
            'range_label'         => $rangeLabel,
            'is_custom_range'     => $isCustomRange,
            'diff_days'           => $diffDays,
            'total_visits_all'    => $totalVisitsAll,
            'total_unique_all'    => $totalUniqueAll,
            'today_visits'        => $todayVisits,
            'today_unique'        => $todayUnique,
            'total_visits_period' => $totalVisitsPeriod,
            'unique_visits_period'=> $uniqueVisitsPeriod,
            'seo_visits_period'   => $seoVisitsPeriod,
            'seo_share_percent'   => $seoSharePercent,
            'bot_crawls_total'    => $botCrawlsTotal,
            'bot_crawls_30d'      => $botCrawlsPeriod,
            'bot_crawls_period'   => $botCrawlsPeriod,
            'total_leads'         => $totalLeads,
            'seo_leads'           => $seoLeads,
            'total_leads_period'  => $totalLeadsPeriod,
            'seo_leads_period'    => $seoLeadsPeriod,
            'channel_rows'        => $channelRows,
            'top_sources'         => $topSources,
            'device_stats'        => $deviceStats,
            'browser_stats'       => $browserStats,
            'country_stats'       => $countryStats,
            'daily_trend'         => $dailyTrend,
            'max_daily'           => $maxDaily,
            'recent_visitors'     => $recentVisitors,
            'recent_bots'         => $recentBots,
        ];
    }
}

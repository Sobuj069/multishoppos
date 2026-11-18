<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Error') | SM Cloud POS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        :root {
            --bg-canvas: #0f172a;
            --card-sky-1: #6ba3db;
            --card-sky-2: #b4dbf9;
            --card-sky-3: #86b9e9;
            --text-navy: #0c1a38;
            --text-muted: #243b66;
            --brand-primary: #0c1a38;
            --brand-green: #25D366;
            --font-main: 'Plus Jakarta Sans', 'Hind Siliguri', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
        body {
            background-color: var(--bg-canvas);
            background-image: 
                radial-gradient(circle at 15% 20%, rgba(59, 130, 246, 0.12) 0%, transparent 40%),
                radial-gradient(circle at 85% 80%, rgba(14, 165, 233, 0.1) 0%, transparent 45%);
            font-family: var(--font-main);
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }
        .error-container {
            width: 100%;
            max-width: 760px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }
        .error-card {
            background: linear-gradient(145deg, #6ba3db 0%, #b2d9f7 42%, #84b7e8 100%);
            border-radius: 28px;
            box-shadow: 
                0 30px 70px -15px rgba(0, 0, 0, 0.55),
                0 0 0 1px rgba(255, 255, 255, 0.25) inset,
                0 2px 4px rgba(255, 255, 255, 0.4) inset;
            padding: 32px 36px 36px;
            position: relative;
            overflow: hidden;
            text-align: center;
            animation: cardAppear 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        @keyframes cardAppear {
            0% { opacity: 0; transform: translateY(20px) scale(0.97); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }
        /* Soft cloud decorations inside the sky card */
        .card-cloud {
            position: absolute;
            background: rgba(255, 255, 255, 0.22);
            filter: blur(28px);
            border-radius: 50%;
            pointer-events: none;
            z-index: 1;
        }
        .card-cloud-1 {
            width: 260px;
            height: 140px;
            top: -40px;
            right: -50px;
        }
        .card-cloud-2 {
            width: 320px;
            height: 160px;
            bottom: -60px;
            left: -60px;
            background: rgba(255, 255, 255, 0.3);
        }
        /* Top Brand Bar */
        .card-header-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            z-index: 3;
            margin-bottom: 12px;
        }
        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: rgba(255, 255, 255, 0.22);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: 7px 16px;
            border-radius: 9999px;
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #ffffff;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: -0.2px;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(12, 26, 56, 0.08);
        }
        .brand-badge svg {
            width: 20px;
            height: 20px;
            fill: #ffffff;
        }
        .status-pill {
            background: rgba(12, 26, 56, 0.12);
            color: var(--text-navy);
            padding: 5px 14px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        /* Artwork Area with Big Numbers + 3D Mascots */
        .artwork-wrap {
            position: relative;
            width: 100%;
            height: 240px;
            margin: 6px 0 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2;
        }
        .hero-code {
            position: absolute;
            font-size: 148px;
            font-weight: 900;
            line-height: 1;
            letter-spacing: -6px;
            color: rgba(255, 255, 255, 0.94);
            text-shadow: 
                0 1px 0 rgba(255, 255, 255, 0.8),
                0 12px 35px rgba(12, 26, 56, 0.12);
            user-select: none;
            z-index: 1;
        }
        .hero-characters {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 440px;
            height: 230px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        /* Floating Animations for Mascots */
        .char-monster-green {
            animation: monsterKick 4s ease-in-out infinite;
            transform-origin: center bottom;
        }
        .char-buddy-blue {
            animation: buddyFly 3.5s ease-in-out infinite;
            transform-origin: center center;
        }
        .char-wrench {
            animation: wrenchWiggle 2s ease-in-out infinite;
            transform-origin: 30% 70%;
        }
        .char-sparkle {
            animation: sparklePulse 1.8s ease-in-out infinite;
        }
        @keyframes monsterKick {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-7px) rotate(1.5deg); }
        }
        @keyframes buddyFly {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-11px) rotate(-3.5deg); }
        }
        @keyframes wrenchWiggle {
            0%, 100% { transform: rotate(0deg); }
            50% { transform: rotate(-15deg); }
        }
        @keyframes sparklePulse {
            0%, 100% { transform: scale(0.85); opacity: 0.6; }
            50% { transform: scale(1.15); opacity: 1; }
        }
        /* Typography & Copy */
        .content-wrap {
            position: relative;
            z-index: 3;
            max-width: 580px;
            margin: 0 auto;
        }
        .error-title {
            color: var(--text-navy);
            font-size: 28px;
            font-weight: 800;
            line-height: 1.25;
            letter-spacing: -0.6px;
            margin-bottom: 8px;
        }
        .error-desc {
            color: var(--text-muted);
            font-size: 15.5px;
            font-weight: 500;
            line-height: 1.5;
            margin-bottom: 6px;
        }
        .error-desc-bn {
            color: #1e3a66;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 24px;
            opacity: 0.95;
        }
        /* Action Buttons */
        .button-group {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
            position: relative;
            z-index: 3;
        }
        .btn-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 22px;
            border-radius: 9999px;
            font-size: 14.5px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: none;
            outline: none;
            transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
            min-height: 44px;
        }
        .btn-action:hover {
            transform: translateY(-2px);
        }
        .btn-action:active {
            transform: translateY(0);
        }
        .btn-primary-navy {
            background: var(--text-navy);
            color: #ffffff;
            box-shadow: 0 8px 20px -4px rgba(12, 26, 56, 0.38);
        }
        .btn-primary-navy:hover {
            background: #060e20;
            box-shadow: 0 12px 24px -4px rgba(12, 26, 56, 0.5);
            color: #ffffff;
        }
        .btn-glass-white {
            background: rgba(255, 255, 255, 0.92);
            color: var(--text-navy);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.6);
            box-shadow: 0 4px 14px rgba(12, 26, 56, 0.08);
        }
        .btn-glass-white:hover {
            background: #ffffff;
            box-shadow: 0 6px 18px rgba(12, 26, 56, 0.14);
            color: var(--text-navy);
        }
        .btn-whatsapp-green {
            background: #25D366;
            color: #ffffff;
            box-shadow: 0 6px 18px -2px rgba(37, 211, 102, 0.4);
        }
        .btn-whatsapp-green:hover {
            background: #20bd5a;
            box-shadow: 0 10px 22px -2px rgba(37, 211, 102, 0.55);
            color: #ffffff;
        }
        .btn-action svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }
        /* Footer meta info */
        .footer-note {
            margin-top: 18px;
            font-size: 11.5px;
            color: rgba(255, 255, 255, 0.45);
            text-align: center;
        }
        .footer-note a {
            color: rgba(255, 255, 255, 0.65);
            text-decoration: underline;
        }
        /* Mobile Breakpoints */
        @media (max-width: 640px) {
            body {
                padding: 16px 10px;
            }
            .error-card {
                padding: 22px 18px 26px;
                border-radius: 22px;
            }
            .artwork-wrap {
                height: 180px;
                margin: 4px 0 12px;
            }
            .hero-code {
                font-size: 96px;
                letter-spacing: -4px;
            }
            .hero-characters {
                height: 175px;
                max-width: 320px;
            }
            .error-title {
                font-size: 21px;
                letter-spacing: -0.3px;
            }
            .error-desc {
                font-size: 13.5px;
            }
            .error-desc-bn {
                font-size: 12.5px;
                margin-bottom: 18px;
            }
            .button-group {
                flex-direction: column;
                width: 100%;
                gap: 9px;
            }
            .btn-action {
                width: 100%;
                font-size: 14px;
                padding: 10px 18px;
            }
            .brand-badge {
                font-size: 13px;
                padding: 5px 12px;
            }
            .brand-badge svg {
                width: 16px;
                height: 16px;
            }
        }
    </style>
    @yield('extra_css')
</head>
<body>
    <div class="error-container">
        <div class="error-card">
            <!-- Background Clouds -->
            <div class="card-cloud card-cloud-1"></div>
            <div class="card-cloud card-cloud-2"></div>

            <!-- Card Header -->
            <div class="card-header-bar">
                <a href="{{ url('/') }}" class="brand-badge">
                    <svg viewBox="0 0 24 24">
                        <path d="M19.35 10.04C18.67 6.59 15.64 4 12 4 9.11 4 6.6 5.64 5.35 8.04 2.34 8.36 0 10.91 0 14c0 3.31 2.69 6 6 6h13c2.76 0 5-2.24 5-5 0-2.64-2.05-4.78-4.65-4.96zM19 18H6c-2.21 0-4-1.79-4-4 0-2.05 1.53-3.76 3.56-3.97l1.07-.11.5-.95C8.08 7.14 9.94 6 12 6c2.62 0 4.88 1.86 5.39 4.43l.3 1.5 1.53.11c1.56.1 2.78 1.41 2.78 2.96 0 1.65-1.35 3-3 3z"/>
                    </svg>
                    <span>SM Cloud POS</span>
                </a>
                <span class="status-pill">@yield('status_badge', 'System Notice')</span>
            </div>

            <!-- Artwork Area: Big 3D Code + Mascots -->
            <div class="artwork-wrap">
                <div class="hero-code">@yield('code', '500')</div>
                <div class="hero-characters">
                    @yield('character_svg')
                </div>
            </div>

            <!-- Content Area -->
            <div class="content-wrap">
                <h1 class="error-title">@yield('heading', 'Hold on, Something went wrong')</h1>
                <p class="error-desc">@yield('message', "We're experiencing a momentary glitch, but don't worry - our team is on it.")</p>
                <p class="error-desc-bn">@yield('message_bn', 'একটু অপেক্ষা করুন, কোথাও কিছু গোলমাল হয়েছে! পেজটি রিলোড দিন অথবা ড্যাশবোর্ডে ফিরে যান।')</p>
            </div>

            <!-- Action Buttons -->
            <div class="button-group">
                @section('buttons')
                    <a href="{{ url('/dashboard') }}" class="btn-action btn-primary-navy">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                        <span>ড্যাশবোর্ডে যান</span>
                    </a>

                    <button type="button" onclick="window.location.reload();" class="btn-action btn-glass-white">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="23 4 23 10 17 10"></polyline>
                            <polyline points="1 20 1 14 7 14"></polyline>
                            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
                        </svg>
                        <span>রিলোড দিন</span>
                    </button>

                    <a href="https://wa.me/88017121551970?text={{ urlencode('Hello SM Cloud Support, I am experiencing an issue: ' . (request()->fullUrl() ?? 'POS') . ' (Code: ' . ($__env->yieldContent('code') ?: '500') . ')') }}" target="_blank" rel="noopener noreferrer" class="btn-action btn-whatsapp-green">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.592 2.654-.696c1.004.573 1.954.887 2.806.887 3.18 0 5.767-2.587 5.768-5.766.001-3.182-2.585-5.77-5.768-5.77zm3.395 8.163c-.144.405-.837.774-1.17.824-.312.045-.694.06-2.029-.492-1.631-.674-2.671-2.327-2.752-2.435-.08-.108-.66-879-.66-1.673 0-.795.416-1.187.564-1.348.148-.162.324-.202.432-.202.108 0 .216.002.31.006.101.004.237-.038.37.283.136.324.464 1.134.505 1.216.041.082.069.178.014.288-.054.11-.082.178-.163.273-.082.096-.172.214-.246.288-.082.082-.168.172-.072.336.096.164.426.702.915 1.137.629.56 1.159.734 1.323.816.164.082.26.069.356-.041.096-.11.411-.479.521-.643.11-.164.219-.137.369-.082.15.054.958.452 1.122.534.164.082.274.123.315.191.041.069.041.398-.103.803z"/>
                        </svg>
                        <span>সাপোর্ট</span>
                    </a>
                @show
            </div>
        </div>

        <div class="footer-note">
            SM Cloud IT Platform &copy; {{ date('Y') }} &bull; All Rights Reserved &bull; <a href="{{ url('/') }}">হোম পেজ</a>
        </div>
    </div>
</body>
</html>

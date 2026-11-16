<!DOCTYPE html>
<html lang="en">

<head>
    <script>
        (function() {
            const theme = localStorage.getItem('theme');
            if (theme === 'dark') {
                document.documentElement.classList.add('dark-theme');
            }
        })();
    </script>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="My Software">
    <meta name="keywords" content="admin, software">
    <meta name="author" content="SM Cloud IT">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>{{ get_setting('com_name') ?: 'SM Cloud POS' }} | @yield('page-title')</title>
    <!-- Favicon & PWA -->
    <link rel="shortcut icon" href="{{ url('favicon.ico') }}?v={{ time() }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ url('backend/images/favicon.png') }}?v={{ time() }}">
    <link rel="apple-touch-icon" href="{{ url('backend/images/pwa-icon-192-v3.png') }}?v={{ time() }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}?v={{ time() }}">
    <meta name="theme-color" content="#872C00">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="SM Cloud IT POS">
    
    <!-- Google Font: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Start css -->
    <link href="{{ asset('backend') }}/plugins/slick/slick.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('backend') }}/css/all.min.css">
    <link href="{{ asset('backend') }}/plugins/slick/slick-theme.css" rel="stylesheet">
    <link href="{{ asset('backend') }}/plugins/select2/select2.css" rel="stylesheet">
    <link href="{{ asset('backend') }}/css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <link href="{{ asset('backend') }}/css/bootstrap-fileupload.css" rel="stylesheet" type="text/css">
    <link href="{{ asset('backend') }}/css/icons.css" rel="stylesheet" type="text/css">
    <link href="{{ asset('backend') }}/css/flag-icon.min.css" rel="stylesheet" type="text/css">
    <link href="{{ asset('backend') }}/css/style.css" rel="stylesheet" type="text/css">
    <link href="{{ asset('backend') }}/css/multi-dash.css" rel="stylesheet" type="text/css">
    <!-- Summernote css -->
    <link href="{{ asset('backend') }}/plugins/summernote/summernote-bs4.css" rel="stylesheet">
    <!-- ToastMagic css -->
    {!! ToastMagic::styles() !!}
    <!-- iziToast css -->
    <link href="{{ asset('backend') }}/plugins/iziToast/css/iziToast.css" rel="stylesheet">
    <!-- toggle css -->
    <link href="{{ asset('backend') }}/css/bootstrap-toggle.min.css" rel="stylesheet" type="text/css">
    <!-- End css -->
    
    <!-- Start script -->
    <link href="{{ asset('backend') }}/css/jquery-ui.css" rel="stylesheet" type="text/css">
    <script src="{{ asset('backend') }}/js/jquery.min.js"></script>
    <script src="{{ asset('backend') }}/js/jquery-ui.js"></script>
    <!-- End script -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('css')
    @include('backend.layouts.includes.critical-styles')
</head>

<body class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 transition-colors duration-300 {{ Route::currentRouteName() == 'dashboard' ? 'dashboard-page' : '' }}">
    @include('backend.layouts.includes.preloader')
    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.body.classList.add('dark-theme');
        }
    </script>
    <div id="containerbar" class="main-container">
        @php
            $route = Route::currentRouteName();
        @endphp
        <!-- Mobile Overlay -->
        <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeMobileSidebar()"></div>
        @include('backend.layouts.includes.sidebar')
        <div class="rightbar">
            @if(\App\Services\TenantManager::isImpersonating())
                <div class="alert alert-warning m-0 rounded-0 d-flex align-items-center justify-content-between px-3 py-2 shadow-sm" style="background: #fef3c7; color: #92400e; border-bottom: 1px solid #fde68a; font-size: 0.85rem; font-weight: 700; z-index: 1050; position: relative;">
                    <div>
                        <i class="fas fa-user-secret mr-2"></i>
                        <span>{{ __('You are currently impersonating merchant store:') }} <b>{{ \App\Services\TenantManager::getTenant()?->company_name }}</b></span>
                    </div>
                    <a href="{{ route('saas.tenants.stop-impersonate') }}" class="btn btn-sm btn-danger font-weight-bold px-3 py-1" style="border-radius: 6px;">
                        <i class="fas fa-right-from-bracket mr-1"></i> {{ __('Exit Store & Return to SaaS Admin') }}
                    </a>
                </div>
            @endif

            @include('backend.layouts.includes.header')

            @php
                $activeTenant = \App\Services\TenantManager::getTenant() ?: (auth()->check() && auth()->user()->tenant_id ? \App\Models\SaasTenant::find(auth()->user()->tenant_id) : null);
            @endphp
            @if(auth()->check() && !auth()->user()->isSuperAdmin() && $activeTenant && $activeTenant->isTrialing())
                @php
                    $daysRemaining = $activeTenant->trialDaysLeft();
                    $waMsg = "Hello SuperAdmin, amar store '{$activeTenant->company_name}' er 14-days free trial cholche. Subscription package somporke jante chai.";
                @endphp
                <div class="alert m-0 rounded-0 d-flex align-items-center justify-content-between px-3 py-1.5 shadow-sm" style="background: linear-gradient(90deg, #fffbeb, #fef3c7); color: #92400e; border-bottom: 1px solid #fde68a; font-size: 0.82rem; font-weight: 600; z-index: 1040;">
                    <div>
                        <i class="fas fa-hourglass-half mr-1 text-warning"></i>
                        <span>আপনার <b>১৪ দিনের ফ্রি ট্রায়াল</b> চালু রয়েছে (আর <b>{{ $daysRemaining }}</b> দিন বাকি)।</span>
                    </div>
                    <div>
                        <a href="https://wa.me/88017121551970?text={{ urlencode($waMsg) }}" target="_blank" class="btn btn-xs btn-success font-weight-bold px-2 py-1" style="background: #25D366; border-color: #25D366; border-radius: 5px; font-size: 11px;">
                            <i class="fab fa-whatsapp mr-1"></i> WhatsApp: 017121551970
                        </a>
                    </div>
                </div>
            @endif
            @if (request()->is('system-preview/pos') || $route == 'invoice.create'|| $route == 'quotation.create' || $route == 'quotation.edit' || $route == 'quotation.print' || $route == 'purchase.return.print' || $route == 'stock-adjust.show' ||$route == 'stock-adjust.create'||$route == 'employee.salary.details'|| $route == 'transfer.print'|| $route == 'transfer.create' || $route == 'purchase.imei-print' || $route == 'due.invoice.print' || $route == 'used.create' || $route == 'return.create' || $route == 'damage.create' || $route == 'invoice.exchange' || $route == 'inv.edit' || $route == 'invoice.print' || $route == 'purchase.print')
                <div class="flex-grow w-full">
                    @yield('invoice')
                </div>
            @else
                <div class="contentbar">
                    @if ($route != 'dashboard' && $route != 'setting.index')
                        @include('backend.layouts.includes.breadcrumb')
                    @endif
                    @yield('content')
                </div>
            @endif
            @include('backend.layouts.includes.footer')
        </div>
    </div>
    <!-- Start js -->
    <script src="{{ asset('backend') }}/js/popper.min.js"></script>
    <script src="{{ asset('backend') }}/js/bootstrap.min.js"></script>
    <script src="{{ asset('backend') }}/js/modernizr.min.js"></script>
    <script src="{{ asset('backend') }}/js/detect.js"></script>
    <!-- Slick js -->
    <script src="{{ asset('backend') }}/plugins/slick/slick.min.js"></script>

    <!-- Select2 js -->
    <script src="{{ asset('backend') }}/plugins/select2/select2.min.js"></script>

    <!--select2-->
    <script>
        $(document).ready(function() {
            if ($.isFunction($.fn.select2)) {
                $('.select2').each(function() {
                    var $this = $(this);
                    var modal = $this.closest('.modal');
                    if (modal.length) {
                        $this.select2({
                            width: '100%',
                            theme: 'default',
                            dropdownParent: modal
                        });
                    } else {
                        $this.select2({
                            width: '100%',
                            theme: 'default'
                        });
                    }
                });
            }

            // Auto-submit filter forms on select or date change (instant filtering across all modules)
            $(document).on('change', 'form.auto-submit select, form.auto-submit input[type="date"], form[method="GET"] select:not(.no-auto-submit):not(.variation_select):not([name^="variation"]), form[method="get"] select:not(.no-auto-submit):not(.variation_select):not([name^="variation"]), form[method="GET"] input[type="date"]:not(.no-auto-submit), form[method="get"] input[type="date"]:not(.no-auto-submit)', function() {
                var $form = $(this).closest('form');
                if ($form.hasClass('ajax-filter') || $form.attr('id') === 'productFilterForm') {
                    return;
                }
                $form.submit();
            });

            // Auto-open modal if 'add=1' is in URL
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('add')) {
                $('#addModal').modal('show');
            }
        });

        // Disable mouse wheel scroll changing value on number inputs
        $(document).on("wheel", "input[type=number]", function (e) {
            $(this).blur();
        });

        // Handle print events efficiently only when printing is triggered
        window.addEventListener('beforeprint', () => {
            if (document.documentElement.classList.contains('dark-theme')) {
                document.documentElement.classList.remove('dark-theme');
                document.documentElement.classList.add('was-dark-theme');
            }
            if (document.body.classList.contains('dark-theme')) {
                document.body.classList.remove('dark-theme');
                document.body.classList.add('was-dark-theme');
            }
            
            // Hide action columns during print only
            $('table').each(function(tableIndex) {
                let table = $(this);
                table.find('thead th').each(function(index) {
                    let text = $(this).text().trim().toLowerCase();
                    if (text === 'action' || text === 'actions') {
                        table.find('tr').each(function() {
                            $(this).find('th:eq(' + index + '), td:eq(' + index + ')').addClass('d-print-none');
                        });
                    }
                });
            });
        });

        window.addEventListener('afterprint', () => {
            if (document.documentElement.classList.contains('was-dark-theme')) {
                document.documentElement.classList.add('dark-theme');
                document.documentElement.classList.remove('was-dark-theme');
            }
            if (document.body.classList.contains('was-dark-theme')) {
                document.body.classList.add('dark-theme');
                document.body.classList.remove('was-dark-theme');
            }
        });
    </script>

    <!-- Summernote js -->
    <script src="{{ asset('backend') }}/plugins/summernote/summernote-bs4.min.js"></script>
    <!-- Core js -->
    <script src="{{ asset('backend') }}/js/core.js"></script>
    <script src="{{ asset('backend') }}/js/bootstrap-fileupload.js"></script>
    <script src="{{ asset('backend') }}/js/status-update.js"></script>
    <!-- Toaster js -->
    {!! ToastMagic::scripts() !!}
    <script src="{{ asset('backend') }}/plugins/iziToast/js/iziToast.js"></script>
    <!-- Bootstrap Toggle js -->
    <script src="{{ asset('backend') }}/js/bootstrap-toggle.min.js"></script>
    @include('vendor.lara-izitoast.toast')
    @include('backend.layouts.includes.calculator')
    @include('backend.layouts.includes.report-export-scripts')
    @include('backend.layouts.includes.pwa-installer')
    @stack('js')

    <!-- PWA Service Worker Registration -->
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('{{ asset("sw.js") }}').catch(() => {});
            });
        }
    </script>
</body>
</html>
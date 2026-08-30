<div class="pt-3 md:pt-4 print-hide">
    <div class="row">
        <div class="col-lg-12">
            <div class="mt-0 mb-0 py-2.5 px-4 md:px-6 bg-white dark:bg-slate-900 card_style rounded-bottom-flat transition-all duration-300 shadow-sm border-b-0">
                <div class="flex flex-row items-center justify-between gap-3"> 
                    <!-- Left Section: Title & Breadcrumb Links -->
                    <div class="space-y-1 min-w-0">
                        <h1 class="text-sm md:text-lg font-bold text-slate-800 dark:text-slate-100 tracking-tight m-0 leading-tight truncate">
                            @yield('page-title')
                        </h1>
                        
                        <nav class="flex overflow-x-auto custom-scrollbar pb-0.5" aria-label="Breadcrumb">
                            <ol class="flex items-center space-x-2 text-[10px] md:text-xs font-medium tracking-wide text-slate-400 dark:text-slate-500 whitespace-nowrap">
                                <li class="hidden sm:flex items-center">
                                    <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors flex items-center gap-1.5">
                                        <i class="feather icon-home text-xs"></i> {{ __('Home') }}
                                    </a>
                                </li>
                                
                                @php
                                    $section_title = explode('-', $__env->yieldContent('section-title'));
                                @endphp
                                
                                @if ($section_title)
                                    @foreach ($section_title as $title)
                                        @if (trim($title) != '')
                                            <li class="hidden sm:flex items-center space-x-2">
                                                <span class="text-slate-300 dark:text-slate-600 font-light">/</span>
                                                <a href="javascript:void(0);" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors hover:cursor-default">
                                                    {{ __(str_replace('_', ' ', $title)) }}
                                                </a>
                                            </li>
                                        @endif
                                    @endforeach
                                @endif
                                
                                <li class="flex items-center space-x-2">
                                    <span class="sm:hidden text-slate-300 dark:text-slate-600 font-light">/</span>
                                    <span class="text-indigo-600 dark:text-indigo-400 font-semibold">@yield('page-title')</span>
                                </li>
                            </ol>
                        </nav>
                    </div>

                    <!-- Right Section: Action Buttons -->
                    <div class="flex items-center justify-end shrink-0 pt-0 breadcrumb-action-area">
                        <div class="flex flex-wrap gap-2 md:gap-3">
                            @yield('action-button')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

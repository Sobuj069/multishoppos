@extends('backend.layouts.master')
@section('section-title', __('User Access Control'))
@section('page-title', __('Manage User Permissions'))

@section('action-button')
    <a href="{{ route('user.index') }}" class="btn add_list_btn">
        <i class="mr-2 feather icon-arrow-left"></i>
        {{ __('Back to Users') }}
    </a>
@endsection

@push('css')
<style>
/* =========================================================
   MODERN USER PERMISSIONS MATRIX STUDIO STYLES
   ========================================================= */
.matrix-user-header {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    padding: 22px 26px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
    margin-bottom: 24px;
}
.user-avatar-badge {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    background: linear-gradient(135deg, #872c00 0%, #b43d03 100%);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    font-weight: 800;
    box-shadow: 0 4px 12px rgba(135, 44, 0, 0.25);
}

/* Sticky Control Toolbar */
.matrix-toolbar {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 14px 20px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
    margin-bottom: 24px;
    position: sticky;
    top: 75px;
    z-index: 20;
    backdrop-filter: blur(8px);
}
.matrix-search-box {
    position: relative;
    max-width: 320px;
    width: 100%;
}
.matrix-search-box input {
    border-radius: 10px;
    border: 1px solid #cbd5e1;
    padding: 8px 12px 8px 36px;
    font-size: 13.5px;
    width: 100%;
    background: #f8fafc;
    transition: all 0.2s ease;
}
.matrix-search-box input:focus {
    background: #ffffff;
    border-color: #872c00;
    box-shadow: 0 0 0 3px rgba(135, 44, 0, 0.12);
    outline: none;
}
.matrix-search-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 14px;
    pointer-events: none;
}

.matrix-counter-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    background: #fff7ed;
    color: #c2410c;
    border-radius: 9999px;
    font-size: 13px;
    font-weight: 700;
    border: 1px solid #ffedd5;
}

/* Permission Category Card */
.perm-cat-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    overflow: hidden;
    height: 100%;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
    transition: all 0.2s ease;
    display: flex;
    flex-direction: column;
}
.perm-cat-card:hover {
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
    border-color: #cbd5e1;
}
.perm-cat-header {
    padding: 12px 16px;
    background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.perm-cat-title {
    font-size: 13.5px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 0;
}
.perm-cat-body {
    padding: 12px 14px;
    flex: 1;
}

/* Permission Row Items */
.perm-item-label {
    display: flex;
    align-items: center;
    padding: 8px 10px;
    border-radius: 10px;
    margin-bottom: 4px;
    cursor: pointer;
    transition: all 0.15s ease;
    border: 1px solid transparent;
}
.perm-item-label:hover {
    background: #f8fafc;
    border-color: #e2e8f0;
}
.perm-item-label.is-checked {
    background: #fff7ed;
    border-color: #fed7aa;
}
.perm-item-label input[type="checkbox"] {
    width: 17px;
    height: 17px;
    border-radius: 5px;
    accent-color: #872c00;
    margin-right: 10px;
    cursor: pointer;
}
.perm-item-text {
    font-size: 13px;
    font-weight: 600;
    color: #334155;
    line-height: 1.3;
}
.perm-item-label.is-checked .perm-item-text {
    color: #9a3412;
    font-weight: 700;
}

/* Custom modern switch */
.perm-switch {
    position: relative;
    display: inline-block;
    width: 38px;
    height: 20px;
}
.perm-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}
.perm-slider {
    position: absolute;
    cursor: pointer;
    top: 0; left: 0; right: 0; bottom: 0;
    background-color: #cbd5e1;
    transition: .3s;
    border-radius: 34px;
}
.perm-slider:before {
    position: absolute;
    content: "";
    height: 14px;
    width: 14px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: .3s;
    border-radius: 50%;
}
.perm-switch input:checked + .perm-slider {
    background-color: #872c00;
}
.perm-switch input:checked + .perm-slider:before {
    transform: translateX(18px);
}

/* Sticky Bottom Footer Bar */
.matrix-save-bar {
    position: sticky;
    bottom: 20px;
    z-index: 30;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 14px 24px;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.12);
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
}
.matrix-btn-submit {
    background: linear-gradient(135deg, #872c00 0%, #b43d03 100%);
    color: #ffffff !important;
    font-size: 14px;
    font-weight: 700;
    padding: 10px 26px;
    border-radius: 10px;
    border: none;
    box-shadow: 0 4px 12px rgba(135, 44, 0, 0.25);
    transition: all 0.2s ease;
}
.matrix-btn-submit:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(135, 44, 0, 0.35);
}

/* Dark Mode */
body.dark-theme .matrix-user-header,
body.dark-theme .matrix-toolbar,
body.dark-theme .matrix-save-bar,
body.dark-theme .perm-cat-card {
    background: #1e293b;
    border-color: #334155;
    color: #f8fafc;
}
body.dark-theme .matrix-search-box input {
    background: #0f172a;
    border-color: #334155;
    color: #f8fafc;
}
body.dark-theme .perm-cat-header {
    background: #0f172a;
    border-bottom-color: #334155;
}
body.dark-theme .perm-cat-title {
    color: #f8fafc;
}
body.dark-theme .perm-item-text {
    color: #cbd5e1;
}
body.dark-theme .perm-item-label:hover {
    background: #0f172a;
    border-color: #334155;
}
body.dark-theme .perm-item-label.is-checked {
    background: #431407;
    border-color: #7c2d12;
}
body.dark-theme .perm-item-label.is-checked .perm-item-text {
    color: #fdba74;
}
</style>
@endpush

@section('content')
<div class="container-fluid py-2">
    <!-- 1. User Info Header -->
    <div class="matrix-user-header">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="user-avatar-badge">
                    {{ strtoupper(substr($user->name ?: 'U', 0, 2)) }}
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <h4 class="font-weight-bold mb-0 text-slate-800 dark:text-slate-100">{{ $user->name }}</h4>
                        <span class="badge badge-secondary px-2.5 py-1 text-xs font-semibold">{{ $user->role?->name ?? 'No Role' }}</span>
                        @if($user->tenant)
                            <span class="badge badge-info px-2.5 py-1 text-xs font-semibold"><i class="fas fa-store mr-1"></i> {{ $user->tenant->company_name }}</span>
                        @endif
                        @if($hasCustom)
                            <span class="badge badge-warning px-2.5 py-1 text-xs font-bold text-dark"><i class="fas fa-user-lock mr-1"></i> {{ __('Custom Permissions Active') }}</span>
                        @else
                            <span class="badge badge-light border px-2.5 py-1 text-xs font-semibold text-muted">{{ __('Role Inherited') }}</span>
                        @endif
                    </div>
                    <div class="text-muted small mt-1">
                        <span class="mr-3"><i class="feather icon-mail mr-1"></i> {{ $user->email }}</span>
                        @if($user->phone)
                            <span class="mr-3"><i class="feather icon-phone mr-1"></i> {{ $user->phone }}</span>
                        @endif
                        @if($user->branch)
                            <span><i class="feather icon-home mr-1"></i> {{ $user->branch->name }}</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                @if($hasCustom)
                    <form action="{{ route('user.permissions.reset', $user->id) }}" method="POST" onsubmit="return confirm('{{ __('Reset permissions to role defaults for this user?') }}');">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger font-weight-bold px-3" style="border-radius: 8px;">
                            <i class="feather icon-rotate-ccw mr-1"></i> {{ __('Reset to Role Default') }}
                        </button>
                    </form>
                @endif
                <div class="matrix-counter-badge">
                    <i class="feather icon-check-circle"></i>
                    <span><strong id="live-perm-counter">0</strong> {{ __('of') }} <strong id="live-perm-total">0</strong> {{ __('Permissions Enabled') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Sticky Control Toolbar -->
    <div class="matrix-toolbar d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="matrix-search-box">
            <i class="feather icon-search matrix-search-icon"></i>
            <input type="text" id="permQuickSearch" placeholder="{{ __('Filter permissions...') }}">
        </div>

        <div class="d-flex align-items-center gap-3 flex-wrap">
            {{-- Role Presets Dropdown --}}
            <div class="d-flex align-items-center gap-2">
                <span class="text-xs font-weight-bold text-muted">{{ __('Load Preset:') }}</span>
                <select id="rolePresetSelect" class="form-control form-control-sm" style="width: auto; border-radius: 8px; font-weight: 600;">
                    <option value="">{{ __('-- Select Role Template --') }}</option>
                    @foreach($roles as $r)
                        <option value="{{ $r->id }}">{{ $r->name }}</option>
                    @endforeach
                </select>
            </div>

            <label class="d-flex align-items-center gap-2 mb-0 cursor-pointer user-select-none">
                <span class="perm-switch">
                    <input type="checkbox" id="select_all_permissions">
                    <span class="perm-slider"></span>
                </span>
                <span class="font-weight-bold text-slate-700 dark:text-slate-200" style="font-size: 13.5px;">
                    {{ __('Enable All Privileges') }}
                </span>
            </label>
        </div>
    </div>

    <!-- 3. Permission Category Bento Grid -->
    <form class="needs-validation" action="{{ route('user.permissions.update', $user->id) }}" method="POST" id="userPermForm">
        @csrf
        @method('PUT')

        @php
            $sortedRouteList = collect($routeList)->sortByDesc(function ($permissions) {
                return count($permissions);
            });
        @endphp

        <div class="row g-3" id="permMatrixGrid">
            @foreach ($sortedRouteList as $key => $value)
                @php
                    $grpTotal = count($routeList[$key]);
                    $grpChecked = count(array_filter($routeList[$key]));
                    $isGrpChecked = ($grpTotal > 0 && $grpTotal === $grpChecked);
                    $isDashboard = ($key === 'dashboard');
                @endphp
                <div class="{{ $isDashboard ? 'col-12 col-lg-8 col-xl-6' : 'col-12 col-md-6 col-lg-4 col-xl-3' }} mb-4 perm-group-card-wrapper" data-group-name="{{ strtolower(str_replace(['-', '_'], ' ', $key)) }}{{ $isDashboard ? ' dashboard sections widgets ড্যাশবোর্ড' : '' }}">
                    <div class="perm-cat-card {{ $isDashboard ? 'border-warning shadow-sm' : '' }}">
                        <div class="perm-cat-header" @if($isDashboard) style="background: linear-gradient(135deg, rgba(234, 88, 12, 0.08), rgba(249, 115, 22, 0.02)); border-bottom: 1.5px solid rgba(234, 88, 12, 0.2);" @endif>
                            <div class="d-flex align-items-center">
                                <label class="perm-switch mr-2 mb-0" title="{{ __('Toggle module') }}">
                                    <input type="checkbox" class="group-select-all" data-group="{{ $key }}" {{ $isGrpChecked ? 'checked' : '' }}>
                                    <span class="perm-slider"></span>
                                </label>
                                <div>
                                    <h6 class="perm-cat-title {{ $isDashboard ? '' : 'text-capitalize' }} mb-0">
                                        {{ $isDashboard ? __('Dashboard Sections & Widgets') : ($key === 'return' ? __('Return (Sale & Purchase Return)') : ($key === 'invoice' ? __('Invoice & Sales') : str_replace(['-', '_'], ' ', $key))) }}
                                    </h6>
                                    @if($isDashboard)
                                        <span class="text-muted" style="font-size: 11px;">(ড্যাশবোর্ড সেকশন ও উইজেট নিয়ন্ত্রণ)</span>
                                    @endif
                                </div>
                            </div>
                            <span class="badge {{ $isDashboard ? 'badge-warning text-dark' : 'badge-light border text-slate-600' }} text-xs font-weight-bold px-2 py-1 group-counter" data-group="{{ $key }}">
                                {{ $grpChecked }}/{{ $grpTotal }}
                            </span>
                        </div>
                        <div class="perm-cat-body">
                            @if($isDashboard)
                                <div class="row g-2">
                                    @foreach ($value as $k => $route)
                                        @php
                                            $secInfo = function_exists('get_dashboard_section_info') ? get_dashboard_section_info($k) : null;
                                            $secLabel = $secInfo['label'] ?? str_replace('-', ' ', str_replace('_', ' ', ucfirst($k)));
                                            $secIcon = $secInfo['icon'] ?? 'feather icon-check-circle';
                                        @endphp
                                        <div class="col-12 col-sm-6 mb-1">
                                            <label class="perm-item-label h-100 py-2 {{ $routeList[$key][$k] ? 'is-checked' : '' }}" style="display: flex; align-items: flex-start;">
                                                <input type="checkbox"
                                                       class="perm-checkbox group-item-{{ $key }} mt-1"
                                                       name="permission[{{ $key }}][]"
                                                       value="{{ $k }}"
                                                       data-group="{{ $key }}"
                                                       {{ $routeList[$key][$k] ? 'checked' : '' }}>
                                                <span class="perm-item-text ml-1" style="font-size: 12px; line-height: 1.35;">
                                                    <i class="{{ $secIcon }} text-muted mr-1" style="font-size: 11px;"></i>
                                                    <strong class="d-block text-dark">{{ $secInfo['name'] ?? $k }}</strong>
                                                    <span class="text-muted" style="font-size: 11px;">{{ $secLabel }}</span>
                                                </span>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                @foreach ($value as $k => $route)
                                    <label class="perm-item-label {{ $routeList[$key][$k] ? 'is-checked' : '' }}">
                                        <input type="checkbox"
                                               class="perm-checkbox group-item-{{ $key }}"
                                               name="permission[{{ $key }}][]"
                                               value="{{ $k }}"
                                               data-group="{{ $key }}"
                                               {{ $routeList[$key][$k] ? 'checked' : '' }}>
                                        <span class="perm-item-text text-capitalize">{{ function_exists('get_permission_friendly_label') ? get_permission_friendly_label($key, $k) : str_replace(['-', '_'], ' ', $k) }}</span>
                                    </label>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- 4. Sticky Bottom Save Bar -->
        <div class="matrix-save-bar">
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('user.index') }}" class="btn btn-sm btn-outline-secondary font-weight-bold px-3" style="border-radius: 8px;">
                    <i class="feather icon-x mr-1"></i> {{ __('Cancel') }}
                </a>
                <span class="text-muted text-xs d-none d-md-inline">
                    <i class="feather icon-info mr-1"></i> {{ __('Changes take effect immediately upon saving.') }}
                </span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="submit" class="matrix-btn-submit">
                    <i class="feather icon-save mr-1"></i> {{ __('Save Permissions for') }} {{ $user->name }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('js')
<script>
    // Role templates data map
    const rolePresets = {
        @foreach($roles as $r)
            "{{ $r->id }}": {!! json_encode(is_string($r->permission) ? json_decode($r->permission, true) : ($r->permission ?: [])) !!},
        @endforeach
    };

    $(document).ready(function() {
        function updateCounters() {
            let total = $('.perm-checkbox').length;
            let checked = $('.perm-checkbox:checked').length;
            $('#live-perm-counter').text(checked);
            $('#live-perm-total').text(total);
            $('#select_all_permissions').prop('checked', total > 0 && total === checked);

            $('.group-select-all').each(function() {
                let grp = $(this).data('group');
                let grpTotal = $('.group-item-' + grp).length;
                let grpChecked = $('.group-item-' + grp + ':checked').length;
                $(this).prop('checked', grpTotal > 0 && grpTotal === grpChecked);
                $('.group-counter[data-group="' + grp + '"]').text(grpChecked + '/' + grpTotal);
            });
        }

        updateCounters();

        // Individual checkbox click
        $(document).on('change', '.perm-checkbox', function() {
            let label = $(this).closest('.perm-item-label');
            if ($(this).is(':checked')) {
                label.addClass('is-checked');
            } else {
                label.removeClass('is-checked');
            }
            updateCounters();
        });

        // Group select all toggle
        $(document).on('change', '.group-select-all', function() {
            let grp = $(this).data('group');
            let isChecked = $(this).is(':checked');
            $('.group-item-' + grp).prop('checked', isChecked).each(function() {
                if (isChecked) {
                    $(this).closest('.perm-item-label').addClass('is-checked');
                } else {
                    $(this).closest('.perm-item-label').removeClass('is-checked');
                }
            });
            updateCounters();
        });

        // Global select all toggle
        $('#select_all_permissions').on('change', function() {
            let isChecked = $(this).is(':checked');
            $('.perm-checkbox').prop('checked', isChecked).each(function() {
                if (isChecked) {
                    $(this).closest('.perm-item-label').addClass('is-checked');
                } else {
                    $(this).closest('.perm-item-label').removeClass('is-checked');
                }
            });
            $('.group-select-all').prop('checked', isChecked);
            updateCounters();
        });

        // Quick search filter
        $('#permQuickSearch').on('input', function() {
            let query = $(this).val().toLowerCase().trim();
            if (!query) {
                $('.perm-group-card-wrapper').show();
                $('.perm-item-label').show();
                return;
            }

            $('.perm-group-card-wrapper').each(function() {
                let groupName = $(this).data('group-name');
                let hasMatch = groupName.includes(query);
                let visibleItems = 0;

                $(this).find('.perm-item-label').each(function() {
                    let text = $(this).find('.perm-item-text').text().toLowerCase();
                    if (hasMatch || text.includes(query)) {
                        $(this).show();
                        visibleItems++;
                    } else {
                        $(this).hide();
                    }
                });

                if (hasMatch || visibleItems > 0) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });

        // Apply Role Preset
        $('#rolePresetSelect').on('change', function() {
            let roleId = $(this).val();
            if (!roleId || !rolePresets[roleId]) return;

            let preset = rolePresets[roleId];
            $('.perm-checkbox').each(function() {
                let grp = $(this).data('group');
                let val = $(this).val();
                let shouldCheck = false;

                if (preset[grp] && preset[grp][val] !== undefined) {
                    let v = preset[grp][val];
                    shouldCheck = (v === true || v === 'true' || v === 1 || v === '1');
                }

                $(this).prop('checked', shouldCheck);
                if (shouldCheck) {
                    $(this).closest('.perm-item-label').addClass('is-checked');
                } else {
                    $(this).closest('.perm-item-label').removeClass('is-checked');
                }
            });

            updateCounters();
        });
    });
</script>
@endpush
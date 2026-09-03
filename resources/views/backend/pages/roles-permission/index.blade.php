@extends('backend.layouts.master')
@section('section-title', __('Role & Access Control'))
@section('page-title', __('Roles & Permissions'))

@if (check_permission('roles-permission.create'))
    @section('action-button')
        <a class="btn add_list_btn" href="{{ route('roles-permission.create') }}">
            <i class="mr-2 feather icon-plus-circle"></i>
            {{ __('Add New Role') }}
        </a>
    @endsection
@endif

@push('css')
<style>
/* =========================================================
   ROLES & PERMISSIONS MODERN INDEX STYLES
   ========================================================= */
.role-hero-kpi {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 16px 20px;
    position: relative;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
    transition: all 0.25s ease;
}
.role-hero-kpi:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
}
.role-hero-kpi::before {
    content: '';
    position: absolute;
    top: 0;
    left: 20px;
    right: 20px;
    height: 3px;
    border-radius: 0 0 4px 4px;
}
.kpi-roles::before { background: #6366f1; }
.kpi-active::before { background: #10b981; }
.kpi-users::before { background: #f59e0b; }

.role-kpi-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}
.kpi-roles .role-kpi-icon { background: #eef2ff; color: #6366f1; }
.kpi-active .role-kpi-icon { background: #ecfdf5; color: #059669; }
.kpi-users .role-kpi-icon { background: #fffbeb; color: #d97706; }

.role-kpi-label {
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: #64748b;
    margin-bottom: 2px;
}
.role-kpi-val {
    font-size: 1.5rem;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.1;
}

.role-modern-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
}

.role-modern-table {
    width: 100%;
    margin-bottom: 0;
}
.role-modern-table thead th {
    background: #f8fafc !important;
    color: #475569 !important;
    font-size: 11.5px !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.6px !important;
    padding: 14px 18px !important;
    border-top: none !important;
    border-bottom: 2px solid #e2e8f0 !important;
}
.role-modern-table tbody td {
    padding: 16px 18px !important;
    vertical-align: middle !important;
    border-bottom: 1px solid #f1f5f9 !important;
    color: #1e293b;
    font-size: 13.5px;
}
.role-modern-table tbody tr:hover td {
    background-color: #f8fafc;
}

.role-avatar-badge {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    font-weight: 700;
    flex-shrink: 0;
}
.role-slug-badge {
    display: inline-block;
    padding: 2px 8px;
    background: #f1f5f9;
    color: #64748b;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
    font-family: monospace;
}

.role-user-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 12px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 9999px;
    font-size: 12.5px;
    font-weight: 700;
    color: #334155;
}

.btn-edit-role {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    background: #eef2ff;
    color: #4f46e5 !important;
    border-radius: 8px;
    font-size: 12.5px;
    font-weight: 700;
    transition: all 0.2s ease;
    border: 1px solid #c7d2fe;
}
.btn-edit-role:hover {
    background: #4f46e5;
    color: #ffffff !important;
    border-color: #4f46e5;
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(79, 70, 229, 0.25);
}

/* Dark Theme */
body.dark-theme .role-hero-kpi {
    background: #1e293b;
    border-color: #334155;
}
body.dark-theme .role-kpi-val {
    color: #f8fafc;
}
body.dark-theme .role-kpi-label {
    color: #94a3b8;
}
body.dark-theme .role-modern-card {
    background: #1e293b;
    border-color: #334155;
}
body.dark-theme .role-modern-table thead th {
    background: #0f172a !important;
    color: #94a3b8 !important;
    border-bottom-color: #334155 !important;
}
body.dark-theme .role-modern-table tbody td {
    color: #f1f5f9;
    border-bottom-color: #334155;
}
body.dark-theme .role-modern-table tbody tr:hover td {
    background-color: #0f172a;
}
body.dark-theme .role-slug-badge {
    background: #0f172a;
    color: #94a3b8;
}
body.dark-theme .role-user-pill {
    background: #0f172a;
    border-color: #334155;
    color: #cbd5e1;
}
body.dark-theme .btn-edit-role {
    background: #312e81;
    color: #c7d2fe !important;
    border-color: #4338ca;
}
body.dark-theme .btn-edit-role:hover {
    background: #6366f1;
    color: #ffffff !important;
}
</style>
@endpush

@section('content')
    <!-- KPI Summary Row -->
    <div class="row g-3 mb-4">
        <div class="col-md-4 mb-3 mb-md-0">
            <div class="role-hero-kpi kpi-roles d-flex align-items-center justify-content-between">
                <div>
                    <div class="role-kpi-label">{{ __('Configured Roles') }}</div>
                    <div class="role-kpi-val text-indigo">{{ count($roles) }}</div>
                    <small class="text-muted">{{ __('Security levels in system') }}</small>
                </div>
                <div class="role-kpi-icon">
                    <i class="feather icon-shield"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3 mb-md-0">
            <div class="role-hero-kpi kpi-active d-flex align-items-center justify-content-between">
                <div>
                    <div class="role-kpi-label">{{ __('Active Roles') }}</div>
                    <div class="role-kpi-val text-success">{{ $roles->where('status', 1)->count() }}</div>
                    <small class="text-muted">{{ __('Enabled for assignments') }}</small>
                </div>
                <div class="role-kpi-icon">
                    <i class="feather icon-check-circle"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="role-hero-kpi kpi-users d-flex align-items-center justify-content-between">
                <div>
                    <div class="role-kpi-label">{{ __('Total Staff Users') }}</div>
                    <div class="role-kpi-val text-warning">{{ $roles->sum(function($r) { return $r->users ? $r->users->count() : 0; }) }}</div>
                    <small class="text-muted">{{ __('Users mapped to roles') }}</small>
                </div>
                <div class="role-kpi-icon">
                    <i class="feather icon-users"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="role-modern-card">
        <div class="p-3.5 border-b border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-indigo-50 dark:bg-indigo-950/50 text-indigo-600 dark:text-indigo-400 d-flex align-items-center justify-content-center">
                    <i class="feather icon-lock"></i>
                </div>
                <div>
                    <h6 class="font-bold text-slate-800 dark:text-slate-100 mb-0" style="font-size: 15px;">{{ __('Role Hierarchy & Permission Matrix') }}</h6>
                    <span class="text-xs text-slate-400">{{ __('Manage user roles, capability matrices, and operational privileges') }}</span>
                </div>
            </div>
            <span class="badge badge-light border text-dark font-weight-bold px-2.5 py-1.5" style="border-radius: 8px;">
                {{ count($roles) }} {{ __('Total Roles') }}
            </span>
        </div>

        <div class="table-responsive">
            <table class="table role-modern-table text-left">
                <thead>
                    <tr>
                        <th style="width: 70px;" class="text-center">#</th>
                        <th>{{ __('Role Name') }}</th>
                        <th class="text-center">{{ __('Assigned Users') }}</th>
                        <th class="text-center">{{ __('Status') }}</th>
                        <th class="text-right" style="width: 140px;">{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($roles as $role)
                        <tr>
                            <td class="text-center font-weight-bold text-muted">{{ $loop->iteration }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="role-avatar-badge mr-3">
                                        <i class="feather {{ $role->status == 1 ? 'icon-shield' : 'icon-slash' }}"></i>
                                    </div>
                                    <div>
                                        <div class="font-weight-bold text-dark dark:text-white" style="font-size: 14.5px;">
                                            {{ $role->name }}
                                        </div>
                                        <div class="mt-0.5">
                                            <span class="role-slug-badge">{{ $role->slug ?? Str::slug($role->name) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="role-user-pill">
                                    <i class="feather icon-user text-muted"></i>
                                    <span>{{ $role->users ? $role->users->count() : 0 }} {{ __('Users') }}</span>
                                </span>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" data-toggle="toggle" data-on="{{ __('Active') }}"
                                    class="status-update" {{ $role->status == 1 ? 'checked' : '' }}
                                    data-off="{{ __('Inactive') }}" data-onstyle="success" data-offstyle="danger"
                                    data-size="small"
                                    data-id="{{ $role->id }}" data-model="Role">
                            </td>
                            <td class="text-right">
                                <a href="{{ route('roles-permission.edit', $role->id) }}" class="btn-edit-role">
                                    <i class="feather icon-edit-2"></i>
                                    <span>{{ __('Edit Matrix') }}</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="feather icon-shield text-slate-300" style="font-size: 40px;"></i>
                                <p class="mt-2 font-weight-bold">{{ __('No Roles Configured') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

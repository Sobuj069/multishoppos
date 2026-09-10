@extends('backend.layouts.master')
@section('page-title', __('SaaS Tenant Directory'))

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap: 12px;">
        <div>
            <h4 class="font-weight-bold mb-1" style="color: #872c00;"><i class="fas fa-store mr-1"></i> {{ __('Merchant Store Directory') }}</h4>
            <p class="text-muted small mb-0">{{ __('Manage all registered SaaS tenants, subscriptions, and quotas') }}</p>
        </div>
        <div>
            <a href="{{ route('saas.tenants.create') }}" class="btn btn-sm text-white font-weight-bold px-3" style="background: #872c00; border-radius: 8px;">
                <i class="fas fa-plus mr-1"></i> {{ __('Add New Merchant') }}
            </a>
        </div>
    </div>

    {{-- Filter Strip --}}
    <div class="card border-0 shadow-sm rounded-lg mb-3 p-3">
        <form method="GET" action="{{ route('saas.tenants.index') }}" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="{{ __('Search by company, owner name, phone, or subdomain...') }}" value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                    <option value="">{{ __('All Statuses') }}</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                    <option value="trial" {{ request('status') === 'trial' ? 'selected' : '' }}>{{ __('Trial') }}</option>
                    <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>{{ __('Suspended') }}</option>
                    <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>{{ __('Expired') }}</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-sm btn-dark w-100"><i class="fas fa-filter mr-1"></i> {{ __('Filter') }}</button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('saas.tenants.index') }}" class="btn btn-sm btn-outline-secondary w-100">{{ __('Reset') }}</a>
            </div>
        </form>
    </div>

    {{-- Tenant Table --}}
    <div class="card border-0 shadow-sm rounded-lg">
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="bg-light">
                    <tr>
                        <th>#</th>
                        <th>{{ __('Company & Owner') }}</th>
                        <th>{{ __('Subdomain / Domain') }}</th>
                        <th>{{ __('Subscribed Plan') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Expiration Date') }}</th>
                        <th class="text-right">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tenants as $tenant)
                    <tr>
                        <td>{{ $tenant->id }}</td>
                        <td>
                            <div class="font-weight-bold">{{ $tenant->company_name }}</div>
                            <small class="text-muted">{{ $tenant->name }} • {{ $tenant->phone ?? $tenant->email }}</small>
                        </td>
                        <td>
                            <span class="badge badge-light border font-weight-bold">{{ $tenant->domain_slug }}</span>
                            @if($tenant->custom_domain)
                                <div class="small text-info mt-0.5"><i class="fas fa-globe mr-1"></i> {{ $tenant->custom_domain }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-primary px-2 py-1">{{ $tenant->plan?->name ?? 'No Plan' }}</span>
                        </td>
                        <td>
                            @if($tenant->status === 'active')
                                <span class="badge badge-success">{{ __('Active') }}</span>
                            @elseif($tenant->status === 'trial')
                                <span class="badge badge-warning">{{ __('Trial (14-Day)') }}</span>
                            @elseif($tenant->status === 'suspended')
                                <span class="badge badge-danger">{{ __('Suspended') }}</span>
                            @else
                                <span class="badge badge-secondary">{{ ucfirst($tenant->status) }}</span>
                            @endif
                        </td>
                        <td class="small">
                            {{ $tenant->status === 'trial' ? ($tenant->trial_ends_at?->format('d M Y') ?? 'N/A') : ($tenant->subscription_ends_at?->format('d M Y') ?? 'N/A') }}
                        </td>
                        <td class="text-right">
                            @php
                                $tenantUser = $tenant->ownerUser();
                            @endphp
                            @if($tenantUser && auth()->check() && auth()->user()->isSuperAdmin())
                                <a href="{{ route('user.permissions', $tenantUser->id) }}" class="btn btn-sm btn-warning text-dark font-weight-bold" title="{{ __('Manage User Permissions for ' . $tenant->company_name) }}">
                                    <i class="fas fa-user-shield mr-1"></i> {{ __('Permissions') }}
                                </a>
                            @endif
                            <a href="{{ route('saas.tenants.impersonate', $tenant->id) }}" class="btn btn-sm btn-primary" title="{{ __('Login into Store Dashboard') }}">
                                <i class="fas fa-right-to-bracket mr-1"></i> {{ __('Login') }}
                            </a>
                            <form action="{{ route('saas.tenants.toggle-status', $tenant->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $tenant->status === 'active' ? 'btn-outline-danger' : 'btn-outline-success' }}" title="{{ $tenant->status === 'active' ? 'Suspend' : 'Activate' }}">
                                    <i class="fas {{ $tenant->status === 'active' ? 'fa-pause' : 'fa-play' }}"></i>
                                </button>
                            </form>
                            <a href="{{ route('saas.tenants.edit', $tenant->id) }}" class="btn btn-sm btn-outline-secondary" title="{{ __('Edit Store Details') }}">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">{{ __('No merchants match your criteria.') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($tenants->hasPages())
        <div class="card-footer bg-white py-2">
            {{ $tenants->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
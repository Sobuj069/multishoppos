@extends('backend.layouts.master')
@section('page-title', __('SaaS Tenant Directory'))

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap: 12px;">
        <div>
            <h4 class="font-weight-bold mb-1" style="color: #872c00;"><i class="fas fa-store mr-1"></i> {{ __('Merchant Store Directory') }}</h4>
            <p class="text-muted small mb-0">{{ __('Manage all registered SaaS tenants, subscriptions, and quotas') }}</p>
        </div>
        <div class="d-flex align-items-center" style="gap: 8px;">
            <a href="{{ route('saas.product-importer.index') }}" class="btn btn-sm btn-warning font-weight-bold px-3 text-dark shadow-sm" style="border-radius: 8px;">
                <i class="fas fa-robot mr-1"></i> {{ __('AI Product Importer') }}
            </a>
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
                        <th>{{ __('SSL Gateway') }}</th>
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
                        <td>
                            @if((int)($tenant->ssl_permission ?? 0) === 1)
                                <span class="badge badge-success px-2 py-1" style="font-weight: 700;"><i class="fas fa-check-circle mr-1"></i> {{ __('Allowed') }}</span>
                            @else
                                <span class="badge badge-secondary px-2 py-1" style="font-weight: 600; opacity: 0.85;"><i class="fas fa-ban mr-1"></i> {{ __('Restricted') }}</span>
                            @endif
                            <form action="{{ route('saas.tenants.toggle-ssl', $tenant->id) }}" method="POST" class="d-inline ml-1">
                                @csrf
                                <button type="submit" class="btn btn-xs {{ (int)($tenant->ssl_permission ?? 0) === 1 ? 'btn-outline-danger' : 'btn-outline-success' }}" style="padding: 2px 7px; font-size: 11px; font-weight: 700;" title="{{ (int)($tenant->ssl_permission ?? 0) === 1 ? __('Revoke SSL Permission') : __('Grant SSL Permission') }}">
                                    {{ (int)($tenant->ssl_permission ?? 0) === 1 ? __('Revoke') : __('Allow') }}
                                </button>
                            </form>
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
                            <a href="{{ route('saas.product-importer.index', ['tenant_id' => $tenant->id]) }}" class="btn btn-sm btn-outline-warning" title="{{ __('Import Products with AI for ' . $tenant->company_name) }}">
                                <i class="fas fa-robot"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-warning" data-toggle="modal" data-target="#resetPasswordModal{{ $tenant->id }}" title="{{ __('Set / Reset Store Password') }}">
                                <i class="fas fa-key"></i>
                            </button>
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

                            <!-- Quick Reset Password Modal -->
                            <div class="modal fade text-left" id="resetPasswordModal{{ $tenant->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content border-0 shadow">
                                        <div class="modal-header bg-light">
                                            <h5 class="modal-title font-weight-bold" style="color: #872c00;">
                                                <i class="fas fa-key mr-1 text-warning"></i> {{ __('Reset Password') }}
                                            </h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form action="{{ route('saas.tenants.reset-password', $tenant->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label font-weight-bold small text-muted text-uppercase mb-1">{{ __('Store & Owner') }}</label>
                                                    <div class="font-weight-bold text-dark">{{ $tenant->company_name }}</div>
                                                    <div class="small text-muted">{{ $tenant->name }}</div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label font-weight-bold small text-muted text-uppercase mb-1">{{ __('Login Email') }}</label>
                                                    <input type="text" class="form-control bg-light" readonly value="{{ $tenantUser ? $tenantUser->email : $tenant->email }}">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label font-weight-bold">{{ __('New Password') }} <span class="text-danger">*</span></label>
                                                    <div class="input-group">
                                                        <input type="text" name="password" id="modal_pass_{{ $tenant->id }}" class="form-control font-weight-bold" required minlength="6" placeholder="{{ __('e.g. 12345678') }}" value="12345678">
                                                        <div class="input-group-append">
                                                            <button class="btn btn-outline-secondary" type="button" onclick="var p = document.getElementById('modal_pass_{{ $tenant->id }}'); if(p) p.value = '12345678';" title="Use 12345678">
                                                                {{ __('12345678') }}
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <small class="text-muted">{{ __('Minimum 6 characters. Enter any new password or keep default 12345678.') }}</small>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light py-2">
                                                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">{{ __('Cancel') }}</button>
                                                <button type="submit" class="btn btn-primary btn-sm font-weight-bold px-3" style="background: #872c00; border-color: #872c00;">
                                                    <i class="fas fa-save mr-1"></i> {{ __('Save New Password') }}
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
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
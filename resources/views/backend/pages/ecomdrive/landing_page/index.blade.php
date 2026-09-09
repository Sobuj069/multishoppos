@extends('backend.layouts.master')
@section('page-title', __('High-Converting 1-Page Landing Funnels'))

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex align-items-center justify-content-between mb-3 bg-white p-3 rounded-xl border border-slate-200 shadow-sm">
        <div>
            <h4 class="font-weight-bold mb-1" style="color: #872c00;">
                <i class="fas fa-funnel-dollar mr-2"></i>{{ __('Landing Pages & Express 1-Page Funnel Builder') }}
            </h4>
            <p class="text-muted mb-0 font-12">{{ __('High-speed mobile checkout funnels with integrated Meta CAPI and fraud protection.') }}</p>
        </div>
        <a href="{{ route('ecomdrive.landing.create') }}" class="btn btn-sm text-white font-weight-bold" style="background: #872c00; border-radius: 8px;">
            <i class="fas fa-plus-circle mr-1"></i> {{ __('Create Landing Page') }}
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-xl bg-white overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                <thead style="background: #f8fafc; font-size: 11px; text-transform: uppercase;">
                    <tr>
                        <th>{{ __('Title') }}</th>
                        <th>{{ __('Product') }}</th>
                        <th>{{ __('Public Link') }}</th>
                        <th>{{ __('Visits') }}</th>
                        <th>{{ __('Orders') }}</th>
                        <th>{{ __('Status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pages as $page)
                    <tr>
                        <td class="font-weight-bold" style="color: #872c00;">{{ $page->title }}</td>
                        <td>{{ $page->mainProduct?->name }}</td>
                        <td>
                            <a href="{{ route('funnel.checkout', $page->slug) }}" target="_blank" class="btn btn-xs btn-outline-primary">
                                <i class="fas fa-external-link-alt mr-1"></i> View Funnel
                            </a>
                        </td>
                        <td class="font-weight-bold">{{ $page->visits_count }}</td>
                        <td class="font-weight-bold text-success">{{ $page->orders_count }}</td>
                        <td>
                            <span class="badge {{ $page->is_active ? 'bg-success' : 'bg-secondary' }} text-white">
                                {{ $page->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">{{ __('No landing pages created yet.') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
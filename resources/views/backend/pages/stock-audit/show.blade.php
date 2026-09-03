@extends('backend.layouts.master')
@section('page-title', __('Stock Audit Details - ') . $audit->audit_no)

@push('css')
<style>
    .audit-details-wrapper {
        max-width: 1440px;
        margin: 0 auto;
        padding: 10px 0 40px 0;
    }
    .pos-modern-card {
        background: #ffffff;
        border-radius: 12px;
        border: 1.5px solid #94a3b8;
        box-shadow: 0 4px 16px -2px rgba(15, 23, 42, 0.06);
        margin-bottom: 20px;
        overflow: hidden;
        transition: all 0.2s ease;
    }
    .dark-theme .pos-modern-card {
        background: #130f2e !important;
        border-color: #334155 !important;
    }
    .pos-modern-card-header {
        padding: 14px 20px;
        background: #f1f5f9;
        border-bottom: 1.5px solid #94a3b8;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }
    .dark-theme .pos-modern-card-header {
        background: #171338 !important;
        border-bottom-color: #334155 !important;
    }
    .audit-table {
        border-collapse: collapse !important;
        width: 100% !important;
        border: 1.5px solid #64748b !important;
    }
    .audit-table thead th {
        background: #0f172a !important;
        color: #ffffff !important;
        font-weight: 800 !important;
        font-size: 12px !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
        border: 1px solid #334155 !important;
        padding: 12px 10px !important;
        vertical-align: middle !important;
        text-align: center;
    }
    .audit-table tbody td {
        border: 1px solid #cbd5e1 !important;
        vertical-align: middle !important;
        padding: 9px 8px !important;
        font-size: 13px !important;
    }
    .dark-theme .audit-table tbody td {
        border: 1px solid #334155 !important;
        color: #e2e8f0 !important;
    }
    .stat-box-item {
        background: #ffffff;
        border: 1.5px solid #94a3b8;
        border-radius: 10px;
        padding: 14px;
        text-align: center;
    }
    .dark-theme .stat-box-item {
        background: #171338;
        border-color: #334155;
    }
</style>
@endpush

@section('content')
<div class="audit-details-wrapper">
    
    <!-- Top Action Bar Card -->
    <div class="pos-modern-card">
        <div class="pos-modern-card-header">
            <div>
                <div class="d-flex align-items-center gap-2">
                    <h5 class="mb-0 font-weight-bold text-dark">{{ $audit->audit_no }}</h5>
                    <span class="badge badge-success px-2 py-1 font-weight-bold uppercase" style="font-size: 11.5px;">
                        {{ $audit->status }}
                    </span>
                </div>
                <small class="text-muted font-weight-bold mt-1 d-block">
                    {{ __('Date:') }} {{ \Carbon\Carbon::parse($audit->date)->format('d M, Y') }} | 
                    {{ __('Branch:') }} {{ $audit->branch->name ?? 'Main Branch' }} | 
                    {{ __('Auditor:') }} {{ $audit->auditor->name ?? 'N/A' }}
                </small>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('stock-audit.index') }}" class="btn btn-sm btn-outline-secondary font-weight-bold px-3 py-1.5" style="border-radius: 6px;">
                    <i class="feather icon-arrow-left mr-1"></i>
                    {{ __('Back to List') }}
                </a>
                <a href="{{ route('stock-audit.print', $audit->id) }}" target="_blank" class="btn btn-sm font-weight-bold text-white px-3 py-1.5" style="border-radius: 6px; background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                    <i class="feather icon-printer mr-1"></i>
                    {{ __('Print Report') }}
                </a>
            </div>
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="row mb-3">
        <div class="col-md col-sm-6 mb-2">
            <div class="stat-box-item">
                <span class="text-xs font-weight-bold text-muted text-uppercase d-block mb-1">{{ __('Total Items') }}</span>
                <h4 class="mb-0 font-weight-bold text-dark">{{ $audit->total_items }}</h4>
            </div>
        </div>

        <div class="col-md col-sm-6 mb-2">
            <div class="stat-box-item" style="border-color: #a7f3d0; background: #ecfdf5;">
                <span class="text-xs font-weight-bold text-uppercase d-block mb-1" style="color: #059669;">{{ __('Matched Items') }}</span>
                <h4 class="mb-0 font-weight-bold" style="color: #047857;">{{ $audit->matched_items }}</h4>
            </div>
        </div>

        <div class="col-md col-sm-6 mb-2">
            <div class="stat-box-item" style="border-color: #fecaca; background: #fef2f2;">
                <span class="text-xs font-weight-bold text-danger text-uppercase d-block mb-1">{{ __('Discrepancy Items') }}</span>
                <h4 class="mb-0 font-weight-bold text-danger">{{ $audit->discrepancy_items }}</h4>
            </div>
        </div>

        <div class="col-md col-sm-6 mb-2">
            <div class="stat-box-item" style="border-color: #fde68a; background: #fffbeb;">
                <span class="text-xs font-weight-bold text-uppercase d-block mb-1" style="color: #d97706;">{{ __('Deficit Qty') }}</span>
                <h4 class="mb-0 font-weight-bold" style="color: #b45309;">{{ number_format($audit->total_deficit_qty, 2) }}</h4>
            </div>
        </div>

        <div class="col-md col-sm-6 mb-2">
            <div class="stat-box-item" style="border-color: #bae6fd; background: #f0f9ff;">
                <span class="text-xs font-weight-bold text-uppercase d-block mb-1" style="color: #0284c7;">{{ __('Surplus Qty') }}</span>
                <h4 class="mb-0 font-weight-bold" style="color: #0369a1;">{{ number_format($audit->total_surplus_qty, 2) }}</h4>
            </div>
        </div>
    </div>

    @if($audit->note)
    <div class="pos-modern-card p-3 mb-3">
        <span class="text-xs font-weight-bold text-muted text-uppercase d-block mb-1">{{ __('Audit Note') }}</span>
        <p class="text-dark font-weight-bold mb-0" style="font-size: 13px;">{{ $audit->note }}</p>
    </div>
    @endif

    <!-- Audit Item Details Table -->
    <div class="pos-modern-card">
        <div class="pos-modern-card-header">
            <h5 class="mb-0 font-weight-bold text-dark">
                <i class="feather icon-list mr-1"></i> {{ __('Audit Item Details') }}
            </h5>
        </div>
        <div class="p-3">
            <div class="table-responsive">
                <table class="table audit-table text-center">
                    <thead>
                        <tr>
                            <th width="4%">#</th>
                            <th class="text-left" width="28%">{{ __('Product Name') }}</th>
                            <th width="10%">{{ __('Unit') }}</th>
                            <th width="12%">{{ __('System Stock') }}</th>
                            <th width="12%">{{ __('Scanned Qty') }}</th>
                            <th width="12%">{{ __('Physical Stock') }}</th>
                            <th width="12%">{{ __('Variance') }}</th>
                            <th width="10%">{{ __('Status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($audit->items as $key => $item)
                        @php
                            $diff = $item->diff_qty;
                        @endphp
                        <tr>
                            <td><strong>{{ $key + 1 }}</strong></td>
                            <td class="text-left">
                                <div class="font-weight-bold text-dark">{{ $item->product->name ?? 'N/A' }}</div>
                                <small class="text-muted">Code/Barcode: {{ $item->product->code ?? $item->product->barcode ?? 'N/A' }}</small>
                            </td>
                            <td>
                                <span class="badge badge-light border font-weight-bold text-dark px-2 py-1">{{ $item->product->unit->name ?? '' }}</span>
                            </td>
                            <td>
                                <strong>{{ number_format($item->system_qty, 2) }}</strong>
                            </td>
                            <td>
                                <strong style="color: #059669;">{{ number_format($item->scanned_qty, 2) }}</strong>
                            </td>
                            <td>
                                <strong class="text-dark">{{ number_format($item->physical_qty, 2) }}</strong>
                            </td>
                            <td class="font-weight-bold {{ abs($diff) < 0.001 ? 'text-success' : ($diff < 0 ? 'text-danger' : 'text-primary') }}" style="font-size: 14px;">
                                {{ $diff > 0 ? '+'.number_format($diff, 2) : number_format($diff, 2) }}
                            </td>
                            <td>
                                @if(abs($diff) < 0.001)
                                    <span class="badge badge-success px-2 py-1 font-weight-bold" style="font-size: 11px;">
                                        <i class="feather icon-check mr-1"></i> Match
                                    </span>
                                @elseif($diff < 0)
                                    <span class="badge badge-danger px-2 py-1 font-weight-bold" style="font-size: 11px;">
                                        <i class="feather icon-minus mr-1"></i> Short ({{ abs($diff) }})
                                    </span>
                                @else
                                    <span class="badge badge-primary px-2 py-1 font-weight-bold" style="font-size: 11px; background: #0284c7;">
                                        <i class="feather icon-plus mr-1"></i> Surplus (+{{ $diff }})
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('backend.layouts.master')
@section('section-title', __('Smart Retail Suite'))
@section('page-title', __('Low-Stock & Auto Purchase Requisitions'))

@push('css')
    <style>
        body:not(.dark-theme) .report-filter-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.03);
        }

        body:not(.dark-theme) .report-table-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .report-table thead th {
            background: #0f172a;
            color: #ffffff;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 10px 14px;
            border: none;
        }

        body:not(.dark-theme) .report-table tbody td {
            padding: 10px 14px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            font-size: 12.5px;
            vertical-align: middle;
        }

        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 20px;
        }

        body:not(.dark-theme) .kpi-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        }

        .kpi-val {
            font-size: 24px;
            font-weight: 800;
            font-family: monospace;
            margin-top: 4px;
        }

        /* Dark Theme Support */
        .dark-theme .kpi-card, body.dark-theme .kpi-card,
        .dark-theme .report-filter-card, body.dark-theme .report-filter-card,
        .dark-theme .report-table-card, body.dark-theme .report-table-card {
            background: #181438 !important;
            border-color: #334155 !important;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2) !important;
            color: #f1f5f9 !important;
        }
        .dark-theme .report-table tbody td, body.dark-theme .report-table tbody td {
            background: #181438 !important;
            border-bottom: 1px solid #334155 !important;
            color: #f1f5f9 !important;
        }
        .dark-theme .border-bottom, body.dark-theme .border-bottom,
        .dark-theme .border-top, body.dark-theme .border-top {
            border-color: #334155 !important;
        }
        .dark-theme .bg-light, body.dark-theme .bg-light {
            background-color: #130f2e !important;
            border-color: #334155 !important;
            color: #f1f5f9 !important;
        }
        .dark-theme .text-dark, body.dark-theme .text-dark {
            color: #f1f5f9 !important;
        }
        .dark-theme label, body.dark-theme label {
            color: #cbd5e1 !important;
        }
    </style>
@endpush

@section('content')
@php
    $currency = get_setting('com_currency') ?: 'Tk.';
@endphp

<div class="row">
    <div class="col-12">

        {{-- ══ KPI SUMMARY ══ --}}
        <div class="kpi-grid">
            <div class="kpi-card border-left border-danger" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Low Stock Products') }}</div>
                <div class="kpi-val text-danger">{{ $lowStockProducts->count() }}</div>
                <small class="text-danger font-weight-bold">{{ __('Stock is at or below 5 units') }}</small>
            </div>

            <div class="kpi-card border-left border-warning" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Draft Requisitions') }}</div>
                <div class="kpi-val text-warning">{{ $totalDraftRequisitions }}</div>
                <small class="text-muted">{{ __('Pending approval / PO order') }}</small>
            </div>

            <div class="kpi-card border-left border-success" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Approved Orders') }}</div>
                <div class="kpi-val text-success">{{ $totalApprovedRequisitions }}</div>
                <small class="text-muted">{{ __('Ready for supplier delivery') }}</small>
            </div>
        </div>

        {{-- ══ 1-CLICK AUTO REQUISITION GENERATOR ══ --}}
        <div class="report-filter-card bg-light border-primary" style="border-left: 4px solid #4f46e5;">
            <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
                <div>
                    <h5 class="m-0 font-weight-bold text-dark">
                        <i class="feather icon-zap mr-1 text-primary"></i> {{ __('Auto-Generate Low-Stock Purchase Requisition') }}
                    </h5>
                    <small class="text-muted">
                        {{ __('Scan all :count products with low inventory and automatically create a suggested Purchase Order draft.', ['count' => $lowStockProducts->count()]) }}
                    </small>
                </div>
                <form action="{{ route('retail.requisitions.auto') }}" method="POST" class="form-inline">
                    @csrf
                    <div class="form-group mr-2 mb-2">
                        <label class="small font-weight-bold mr-1">{{ __('Threshold:') }}</label>
                        <input type="number" name="threshold" value="5" class="form-control form-control-sm" style="width: 70px;">
                    </div>
                    <div class="form-group mr-2 mb-2">
                        <label class="small font-weight-bold mr-1">{{ __('Reorder Qty:') }}</label>
                        <input type="number" name="reorder_qty" value="10" class="form-control form-control-sm" style="width: 70px;">
                    </div>
                    <div class="form-group mr-2 mb-2">
                        <select name="supplier_id" class="form-control form-control-sm select2">
                            <option value="">{{ __('⚡ Auto-Split by Supplier (All Suppliers)') }}</option>
                            @foreach($suppliers as $s)
                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm font-weight-bold mb-2 shadow-sm">
                        <i class="feather icon-plus-circle mr-1"></i> {{ __('Generate Requisition') }}
                    </button>
                </form>
            </div>
        </div>

        {{-- ══ REQUISITIONS ROSTER ══ --}}
        <div class="report-table-card">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-light">
                <h5 class="m-0 font-weight-bold text-dark">
                    <i class="feather icon-clipboard mr-1 text-primary"></i> {{ __('Purchase Requisitions & Orders Log') }}
                </h5>
                <span class="badge badge-light border text-muted">{{ $requisitions->total() }} {{ __('Requisitions') }}</span>
            </div>

            <div class="table-responsive">
                <table class="table report-table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 45px; text-align: center;">#</th>
                            <th>{{ __('Requisition No') }}</th>
                            <th>{{ __('Date') }}</th>
                            <th>{{ __('Assigned Supplier') }}</th>
                            <th style="text-align: center;">{{ __('Total Items') }}</th>
                            <th style="text-align: right;">{{ __('Estimated Cost') }}</th>
                            <th style="text-align: center;">{{ __('Status') }}</th>
                            <th style="text-align: center;">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requisitions as $index => $req)
                            <tr>
                                <td style="text-align: center; color: #64748b; font-weight: 600;">{{ $index + 1 }}</td>
                                <td>
                                    <strong class="text-primary font-mono">{{ $req->requisition_no }}</strong>
                                    <br><small class="text-muted">By: {{ $req->creator?->name }}</small>
                                </td>
                                <td>{{ $req->requisition_date->format('d M, Y') }}</td>
                                <td>
                                    <strong>{{ $req->supplier?->name ?: 'General / Unassigned' }}</strong>
                                    @if($req->supplier?->phone)
                                        <br><small class="text-muted">{{ $req->supplier->phone }}</small>
                                    @endif
                                </td>
                                <td style="text-align: center; font-weight: 700;">
                                    {{ $req->items->count() }} items
                                </td>
                                <td style="text-align: right; font-family: monospace; font-size: 13.5px; font-weight: 800; color: #047857;">
                                    {{ number_format($req->total_estimated_amount, 2) }} {{ $currency }}
                                </td>
                                <td style="text-align: center;">
                                    <span class="badge {{ $req->status == 'Approved' ? 'badge-success' : ($req->status == 'Ordered' ? 'badge-primary' : 'badge-warning') }} px-2.5 py-1">
                                        {{ $req->status }}
                                    </span>
                                </td>
                                <td style="text-align: center;">
                                    <a href="{{ route('purchase.create', ['requisition_id' => $req->id]) }}" class="btn btn-sm btn-success font-weight-bold mr-1" title="{{ __('Convert to Purchase Order') }}">
                                        <i class="feather icon-shopping-cart"></i> {{ __('Purchase') }} ➔
                                    </a>
                                    <a href="{{ route('retail.requisitions.show', $req->id) }}" class="btn btn-sm btn-outline-primary" title="View Items">
                                        <i class="feather icon-eye"></i> View
                                    </a>
                                    <form action="{{ route('retail.requisitions.destroy', $req->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this requisition?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger ml-1">
                                            <i class="feather icon-trash-2"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="feather icon-clipboard fa-3x mb-3 d-block text-slate-400"></i>
                                    <h6>{{ __('No purchase requisitions created yet.') }}</h6>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top">
                {{ $requisitions->links() }}
            </div>
        </div>

    </div>
</div>
@endsection

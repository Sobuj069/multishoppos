@extends('backend.layouts.master')
@section('section-title', __('Smart Retail Suite'))
@section('page-title', __('Requisition Details: ') . $requisition->requisition_no)

@push('css')
    <style>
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

        /* Dark Theme Support */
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
    </style>
@endpush

@section('content')
@php
    $currency = get_setting('com_currency') ?: 'Tk.';
@endphp

<div class="row">
    <div class="col-12">

        <div class="report-table-card">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-light">
                <div>
                    <h5 class="m-0 font-weight-bold text-dark">
                        {{ __('Requisition PO Draft:') }} <span class="text-primary font-mono">{{ $requisition->requisition_no }}</span>
                    </h5>
                    <small class="text-muted">{{ __('Created on') }} {{ $requisition->requisition_date->format('d M, Y') }} {{ __('by') }} {{ $requisition->creator?->name }}</small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('purchase.create', ['requisition_id' => $requisition->id]) }}" class="btn btn-sm btn-success font-weight-bold shadow-sm">
                        <i class="feather icon-shopping-cart mr-1"></i> {{ __('Convert to Purchase (পারচেজ করুন)') }} ➔
                    </a>
                    <form action="{{ route('retail.requisitions.status', $requisition->id) }}" method="POST" class="form-inline">
                        @csrf
                        <select name="status" class="form-control form-control-sm mr-1 font-weight-bold" onchange="this.form.submit()">
                            <option value="Draft" {{ $requisition->status == 'Draft' ? 'selected' : '' }}>Draft</option>
                            <option value="Pending" {{ $requisition->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Approved" {{ $requisition->status == 'Approved' ? 'selected' : '' }}>Approved</option>
                            <option value="Ordered" {{ $requisition->status == 'Ordered' ? 'selected' : '' }}>Ordered</option>
                            <option value="Rejected" {{ $requisition->status == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </form>
                    <a href="{{ route('retail.requisitions.index') }}" class="btn btn-sm btn-light border font-weight-bold">
                        <i class="feather icon-arrow-left mr-1"></i> {{ __('Back') }}
                    </a>
                </div>
            </div>

            <div class="p-3 border-bottom">
                <div class="row">
                    <div class="col-md-4 mb-2">
                        <span class="text-muted small text-uppercase font-weight-bold">{{ __('Supplier') }}:</span>
                        <div class="font-weight-bold">{{ $requisition->supplier?->name ?: 'General / Multiple Suppliers' }}</div>
                        <small class="text-muted">{{ $requisition->supplier?->phone }}</small>
                    </div>
                    <div class="col-md-4 mb-2">
                        <span class="text-muted small text-uppercase font-weight-bold">{{ __('Branch') }}:</span>
                        <div class="font-weight-bold">{{ $requisition->branch?->name ?? 'Main Branch' }}</div>
                    </div>
                    <div class="col-md-4 mb-2">
                        <span class="text-muted small text-uppercase font-weight-bold">{{ __('Estimated Total Amount') }}:</span>
                        <div class="font-weight-bold font-mono text-success" style="font-size: 16px;">
                            {{ number_format($requisition->total_estimated_amount, 2) }} {{ $currency }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table report-table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 45px; text-align: center;">#</th>
                            <th>{{ __('Product Description') }}</th>
                            <th style="text-align: center;">{{ __('Current Stock') }}</th>
                            <th style="text-align: center;">{{ __('Suggested Reorder Qty') }}</th>
                            <th style="text-align: right;">{{ __('Est. Unit Cost') }}</th>
                            <th style="text-align: right;">{{ __('Line Total Estimated') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requisition->items as $index => $item)
                            <tr>
                                <td style="text-align: center; color: #64748b; font-weight: 600;">{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $item->product?->name }}</strong>
                                    @if($item->product?->barcode)
                                        <br><small class="text-muted font-mono">Barcode: {{ $item->product->barcode }}</small>
                                    @endif
                                </td>
                                <td style="text-align: center;">
                                    <span class="badge {{ $item->current_stock <= 0 ? 'badge-danger' : 'badge-warning' }} font-mono">
                                        {{ number_format($item->current_stock, 0) }} pcs
                                    </span>
                                </td>
                                <td style="text-align: center; font-family: monospace; font-size: 14px; font-weight: 800; color: #4f46e5;">
                                    {{ number_format($item->reorder_quantity, 0) }} pcs
                                </td>
                                <td style="text-align: right; font-family: monospace; font-weight: 700;">
                                    {{ number_format($item->estimated_unit_cost, 2) }} {{ $currency }}
                                </td>
                                <td style="text-align: right; font-family: monospace; font-size: 13.5px; font-weight: 800; color: #047857;">
                                    {{ number_format($item->total_estimated_cost, 2) }} {{ $currency }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr style="background: #f8fafc; font-size: 14px;">
                            <td colspan="5" style="text-align: right; font-weight: 900;">{{ __('Grand Total Estimated Cost:') }}</td>
                            <td style="text-align: right; font-family: monospace; font-weight: 900; color: #047857;">
                                {{ number_format($requisition->total_estimated_amount, 2) }} {{ $currency }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection

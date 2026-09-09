@extends('backend.layouts.master')
@section('section-title', __('Stock Procurement'))
@section('page-title', __('Purchase Invoices'))

@push('css')
<style>
    /* =========================================================
       ECOMDRIVE COMMAND CENTER - PURCHASE INVOICES STYLING
       ========================================================= */
    .pur-index-wrapper {
        max-width: 100%;
    }
    .pur-header-banner {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 16px -2px rgba(15, 23, 42, 0.05);
        padding: 18px 22px;
        margin-bottom: 20px;
    }
    .dark-theme .pur-header-banner {
        background: #18120e !important;
        border-color: #2b1b14 !important;
    }
    .btn-pur-action {
        background: linear-gradient(135deg, #872c00 0%, #ff6b00 100%) !important;
        color: #ffffff !important;
        font-weight: 700;
        border-radius: 10px !important;
        padding: 8px 18px !important;
        border: none !important;
        box-shadow: 0 4px 12px rgba(135, 44, 0, 0.25) !important;
        transition: all 0.2s ease !important;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13.5px;
    }
    .btn-pur-action:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(135, 44, 0, 0.35) !important;
        color: #ffffff !important;
    }
    .btn-pur-secondary {
        background: #18120e !important;
        color: #ffffff !important;
        font-weight: 700;
        border-radius: 10px !important;
        padding: 8px 16px !important;
        border: 1px solid rgba(255, 255, 255, 0.15) !important;
        transition: all 0.2s ease !important;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13.5px;
    }
    .btn-pur-secondary:hover {
        background: #2b1b14 !important;
        color: #ffffff !important;
    }

    /* KPI Bento Grid */
    .pur-kpi-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 20px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 14px -2px rgba(15, 23, 42, 0.04);
        transition: all 0.2s ease;
        height: 100%;
    }
    .dark-theme .pur-kpi-box {
        background: #18120e !important;
        border-color: #2b1b14 !important;
    }
    .pur-kpi-box:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px -2px rgba(15, 23, 42, 0.08);
    }
    .pur-kpi-box::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        bottom: 0;
        width: 4px;
        border-radius: 4px 0 0 4px;
    }
    .kpi-border-orange::before { background: linear-gradient(180deg, #872c00, #ff6b00); }
    .kpi-border-emerald::before { background: #10b981; }
    .kpi-border-rose::before { background: #ef4444; }
    .kpi-border-blue::before { background: #3b82f6; }

    .pur-kpi-title {
        font-size: 11.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #64748b;
        margin-bottom: 4px;
    }
    .dark-theme .pur-kpi-title {
        color: #94a3b8;
    }
    .pur-kpi-val {
        font-size: 1.45rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }
    .dark-theme .pur-kpi-val {
        color: #ffffff;
    }

    /* Filter Card */
    .pur-filter-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        padding: 16px 20px;
        margin-bottom: 20px;
        box-shadow: 0 4px 14px -2px rgba(15, 23, 42, 0.04);
    }
    .dark-theme .pur-filter-card {
        background: #18120e !important;
        border-color: #2b1b14 !important;
    }
    .pur-filter-card .form-control,
    .pur-filter-card .select2-container--default .select2-selection--single {
        border-radius: 8px !important;
        border: 1px solid #cbd5e1 !important;
        font-size: 13px !important;
        min-height: 38px !important;
    }
    .pur-filter-card .form-control:focus {
        border-color: #872c00 !important;
        box-shadow: 0 0 0 3px rgba(135, 44, 0, 0.15) !important;
    }

    /* Table Container */
    .pur-table-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 16px -2px rgba(15, 23, 42, 0.05);
        margin-bottom: 25px;
        position: relative;
    }
    .dark-theme .pur-table-card {
        background: #18120e !important;
        border-color: #2b1b14 !important;
    }
    .pur-table-card .table-responsive {
        min-height: 300px;
        overflow-x: auto;
        overflow-y: visible !important;
    }
    .pur-table {
        margin-bottom: 0 !important;
        border-collapse: separate !important;
        border-spacing: 0 !important;
        width: 100% !important;
    }
    .pur-table thead th {
        background: linear-gradient(135deg, #18120e 0%, #0f172a 100%) !important;
        color: #ffffff !important;
        font-size: 11.5px !important;
        font-weight: 800 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
        padding: 12px 14px !important;
        border: none !important;
        vertical-align: middle !important;
        white-space: nowrap;
    }
    .pur-table tbody td {
        padding: 12px 14px !important;
        vertical-align: middle !important;
        font-size: 13.5px !important;
        border-top: 1px solid #f1f5f9 !important;
        border-bottom: none !important;
        color: #1e293b;
    }
    .dark-theme .pur-table tbody td {
        border-top-color: #2b1b14 !important;
        color: #e2e8f0 !important;
    }
    .pur-table tbody tr:hover td {
        background: #f8fafc !important;
    }
    .dark-theme .pur-table tbody tr:hover td {
        background: #221a15 !important;
    }
    .pur-table tfoot td {
        background: #f8fafc !important;
        font-weight: 800 !important;
        padding: 12px 14px !important;
        font-size: 14px !important;
        border-top: 2px solid #e2e8f0 !important;
    }
    .dark-theme .pur-table tfoot td {
        background: #140e0b !important;
        border-top-color: #2b1b14 !important;
        color: #ffffff !important;
    }
    .pur-table .dropdown-menu {
        box-shadow: 0 12px 30px -4px rgba(0, 0, 0, 0.22), 0 0 0 1px rgba(0, 0, 0, 0.08) !important;
        border-radius: 12px !important;
        padding: 8px 6px !important;
        min-width: 195px !important;
        z-index: 1060 !important;
    }
    .pur-table .dropdown-item {
        border-radius: 8px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        padding: 8px 12px !important;
        transition: all 0.15s ease;
    }
    .pur-table .dropdown-item:hover {
        background-color: #f1f5f9 !important;
    }
    .dark-theme .pur-table .dropdown-item:hover {
        background-color: #2b1b14 !important;
    }
</style>
@endpush

@section('content')
<div class="pur-index-wrapper py-2">
    
    <!-- 1. Executive Command Strip & Actions Header -->
    <div class="pur-header-banner d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h4 class="font-weight-bold mb-1" style="color: #872c00;">
                <i class="fas fa-boxes mr-2"></i>{{ __('Stock Procurement & Purchase Invoices') }}
            </h4>
            <p class="text-muted mb-0 font-12">{{ __('Manage supplier invoices, purchase orders, inventory arrivals, and supplier settlements in one place.') }}</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @if (check_permission('purchase.create'))
                <a href="{{ route('purchase.create') }}" class="btn-pur-action">
                    <i class="feather icon-plus-circle"></i> {{ __('+ Add New Purchase') }}
                </a>
            @endif
            @if (check_permission('rtnPurchase.index'))
                <a href="{{ route('rtnPurchase.index') }}" class="btn-pur-secondary">
                    <i class="feather icon-corner-up-left"></i> {{ __('Purchase Returns') }}
                </a>
            @endif
            <a href="javascript:void(0)" onclick="window.print()" class="btn btn-outline-dark btn-sm rounded-xl font-weight-bold d-inline-flex align-items-center gap-1">
                <i class="feather icon-printer"></i> {{ __('Print Report') }}
            </a>
        </div>
    </div>

    <!-- 2. Bento KPI Metric Cards Strip -->
    @php
        $aggPurchases = $purchases->total();
        $calcTotalAmt = 0;
        $calcTotalPaid = 0;
        $calcTotalDue = 0;
        foreach ($purchases as $p) {
            $dT = ($p->rtn_total_amount > 0) ? $p->rtn_total_amount : $p->total_amount;
            $dP = ($p->rtn_total_amount > 0) ? $p->rtn_total_paid : $p->total_paid;
            $dD = ($p->status == 1 || $p->total_due <= 0.009) ? 0 : (($p->rtn_total_amount > 0) ? $p->rtn_total_due : $p->total_due);
            $calcTotalAmt += $dT;
            $calcTotalPaid += $dP;
            $calcTotalDue += $dD;
        }
    @endphp
    <div class="row g-3 mb-3">
        <div class="col-md-3 col-6">
            <div class="pur-kpi-box kpi-border-orange">
                <div class="pur-kpi-title">{{ __('Total Invoiced Purchases') }}</div>
                <div class="pur-kpi-val" style="color: #872c00;">৳{{ number_format($calcTotalAmt, 2) }}</div>
                <div class="text-muted font-11 mt-1 font-weight-bold">{{ $aggPurchases }} {{ __('Invoices Listed') }}</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="pur-kpi-box kpi-border-emerald">
                <div class="pur-kpi-title">{{ __('Total Amount Paid') }}</div>
                <div class="pur-kpi-val text-emerald-600">৳{{ number_format($calcTotalPaid, 2) }}</div>
                <div class="text-emerald-600 font-11 mt-1 font-weight-bold"><i class="feather icon-check-circle mr-1"></i>{{ __('Settled Payments') }}</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="pur-kpi-box kpi-border-rose">
                <div class="pur-kpi-title">{{ __('Outstanding Supplier Due') }}</div>
                <div class="pur-kpi-val {{ $calcTotalDue > 0 ? 'text-danger' : 'text-muted' }}">৳{{ number_format($calcTotalDue, 2) }}</div>
                <div class="{{ $calcTotalDue > 0 ? 'text-danger' : 'text-muted' }} font-11 mt-1 font-weight-bold">
                    <i class="feather {{ $calcTotalDue > 0 ? 'icon-alert-triangle' : 'icon-shield' }} mr-1"></i>
                    {{ $calcTotalDue > 0 ? __('Pending Due Payment') : __('Zero Due (Cleared)') }}
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="pur-kpi-box kpi-border-blue">
                <div class="pur-kpi-title">{{ __('Registered Suppliers') }}</div>
                <div class="pur-kpi-val text-primary">{{ count($suppliers) }}</div>
                <div class="text-muted font-11 mt-1 font-weight-bold">{{ __('Active Vendor Network') }}</div>
            </div>
        </div>
    </div>

    <!-- 3. Smart Search & Filter Bento Bar -->
    <div class="pur-filter-card">
        <form action="{{ route('purchase.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-2 col-6">
                <label class="font-11 font-weight-bold text-muted mb-1">{{ __('Start Date') }}</label>
                <input type="date" class="form-control form-control-sm" name="startDate" value="{{ $startDate }}" />
            </div>
            <div class="col-md-2 col-6">
                <label class="font-11 font-weight-bold text-muted mb-1">{{ __('End Date') }}</label>
                <input type="date" class="form-control form-control-sm" name="endDate" value="{{ $endDate }}" />
            </div>
            <div class="col-md-3 col-12">
                <label class="font-11 font-weight-bold text-muted mb-1">{{ __('Search Barcode / Invoice # / Product') }}</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light"><i class="fa fa-barcode text-muted"></i></span>
                    <input type="text" placeholder="{{ __('Type Invoice #, Barcode or Product Name...') }}" value="{{ $barcode ?? ($purchase_no ?? '') }}"
                        name="barcode" class="form-control font-mono">
                </div>
            </div>
            <div class="col-md-2 col-6">
                <label class="font-11 font-weight-bold text-muted mb-1">{{ __('Select Product') }}</label>
                <select name="product_id" class="select2 form-control form-control-sm">
                    <option value="">{{ __('All Products') }}</option>
                    @foreach ($allProduct as $item)
                        <option value="{{ $item->id }}" {{ $product_id == $item->id ? 'selected' : '' }}>
                            {{ $item->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 col-6">
                <label class="font-11 font-weight-bold text-muted mb-1">{{ __('Select Supplier') }}</label>
                <select name="supplier_id" class="select2 form-control form-control-sm">
                    <option value="">{{ __('All Suppliers') }}</option>
                    @foreach ($suppliers as $item)
                        <option value="{{ $item->id }}" {{ $supplier_id == $item->id ? 'selected' : '' }}>
                            {{ $item->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1 col-12 d-flex gap-1 align-items-end pt-3">
                <button type="submit" class="btn btn-sm text-white font-weight-bold flex-1" style="background: #872c00; border-radius: 8px; height: 38px;">
                    <i class="feather icon-filter"></i>
                </button>
                <a href="{{ route('purchase.index') }}" class="btn btn-sm btn-outline-secondary rounded-lg d-flex align-items-center justify-content-center" style="height: 38px; width: 38px;" title="Reset Filter">
                    <i class="feather icon-refresh-cw"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- 4. Modern Purchase Invoices Matrix Table -->
    <div class="pur-table-card">
        <div class="table-responsive">
            <table class="table pur-table align-middle">
                <thead>
                    <tr>
                        <th class="text-center" width="50">{{ __('#SL') }}</th>
                        <th>{{ __('Date') }}</th>
                        <th>{{ __('Purchase Voucher #') }}</th>
                        <th>{{ __('Supplier Details') }}</th>
                        <th class="text-right">{{ __('Total Amount') }}</th>
                        <th class="text-right">{{ __('Total Paid') }}</th>
                        <th class="text-right">{{ __('Due Balance') }}</th>
                        <th class="text-center">{{ __('Payment Status') }}</th>
                        <th class="text-center" style="min-width: 140px; white-space: nowrap;">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $total_paid = 0;
                        $total_amt = 0;
                        $total_due = 0;
                    @endphp
                    @forelse($purchases as $key => $data)
                        @php
                            $display_total = ($data->rtn_total_amount > 0) ? $data->rtn_total_amount : $data->total_amount;
                            $display_paid = ($data->rtn_total_amount > 0) ? $data->rtn_total_paid : $data->total_paid;
                            $display_due = ($data->status == 1 || $data->total_due <= 0.009) ? 0 : (($data->rtn_total_amount > 0) ? $data->rtn_total_due : $data->total_due);
                            if ($display_due <= 0.009) {
                                $display_due = 0;
                            }

                            $total_paid += $display_paid;
                            $total_amt += $display_total;
                            $total_due += $display_due;
                        @endphp
                        <tr>
                            <td class="text-center font-weight-bold text-muted">{{ $key + 1 }}</td>
                            <td class="font-weight-bold font-13">
                                <i class="feather icon-calendar mr-1 text-muted"></i>{{ $data->date }}
                            </td>
                            <td>
                                <a href="javascript:void(0)" data-toggle="modal" data-target="#detailsModal-{{ $data->id }}" class="font-weight-bold font-mono text-decoration-none" style="color: #872c00; font-size: 14px;">
                                    #{{ $data->purchase_no }}
                                </a>
                                @if(!empty($data->branch))
                                    <div class="text-muted font-11"><i class="feather icon-map-pin mr-1"></i>{{ $data->branch->name }}</div>
                                @endif
                            </td>
                            <td>
                                <div class="font-weight-bold text-dark">{{ $data->supplier?->name ?: __('Walking Supplier') }}</div>
                                @if(!empty($data->supplier?->phone))
                                    <div class="text-muted font-11"><i class="feather icon-phone mr-1"></i>{{ $data->supplier->phone }}</div>
                                @endif
                            </td>
                            <td class="text-right font-weight-bold font-14" style="color: #872c00;">
                                ৳{{ number_format($display_total, 2) }}
                            </td>
                            <td class="text-right font-weight-bold text-emerald-600">
                                ৳{{ number_format($display_paid, 2) }}
                            </td>
                            <td class="text-right font-weight-bold {{ $display_due > 0 ? 'text-danger font-14' : 'text-muted' }}">
                                ৳{{ number_format($display_due, 2) }}
                            </td>
                            <td class="text-center">
                                @if ($data->status == 2)
                                    <span class="badge bg-danger text-white px-2 py-1 font-11 uppercase"><i class="feather icon-corner-up-left mr-1"></i>{{ __('Returned') }}</span>
                                @elseif ($data->status == 1 || $display_due <= 0)
                                    <span class="badge bg-emerald-500 text-white px-2 py-1 font-11 uppercase"><i class="feather icon-check-circle mr-1"></i>{{ __('Paid') }}</span>
                                @else
                                    <span class="badge bg-amber-500 text-white px-2 py-1 font-11 uppercase"><i class="feather icon-clock mr-1"></i>{{ __('Due') }}</span>
                                @endif
                            </td>
                            <td class="text-center" style="white-space: nowrap;">
                                <div class="d-inline-flex align-items-center justify-content-center" style="gap: 5px;">
                                    <button type="button" class="btn btn-info btn-sm rounded-lg" data-toggle="modal" data-target="#detailsModal-{{ $data->id }}" title="{{ __('Quick View') }}" style="padding: 4px 9px; font-size: 13px;">
                                        <i class="feather icon-eye"></i>
                                    </button>
                                    
                                    <div class="dropdown d-inline-block">
                                        <button class="btn add_list_btn btn-sm dropdown-toggle rounded-lg" type="button"
                                            id="dropdownMenuButton-{{ $data->id }}" data-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" style="padding: 4px 12px; font-weight: 700; font-size: 13px;">
                                            {{ __('Actions') }}
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right shadow-lg border-0 rounded-xl" aria-labelledby="dropdownMenuButton-{{ $data->id }}" style="min-width: 200px; z-index: 1060;">
                                            <a class="dropdown-item py-2" href="{{ route('purchase.show', $data->id) }}">
                                                <i class="feather icon-file-text mr-2 text-primary"></i> {{ __('Full Details View') }}
                                            </a>
                                            @if (check_permission('purchase.pay'))
                                                @if ($display_due > 0 && $data->status != 1)
                                                    <a class="dropdown-item py-2 text-success font-weight-bold" href="{{ url('purchase/pay/' . $data->id) }}">
                                                        <i class="feather icon-dollar-sign mr-2"></i> {{ __('Pay Due Balance') }}
                                                    </a>
                                                @endif
                                            @endif
                                            @if (check_permission('purchase.edit'))
                                                <a class="dropdown-item py-2 text-info" href="{{ url('purchase/edit/' . $data->id . '?' . http_build_query(request()->query())) }}">
                                                    <i class="feather icon-edit mr-2"></i> {{ __('Edit Purchase') }}
                                                </a>
                                            @endif
                                            @if (check_permission('rtnPurchase.edit'))
                                                <a class="dropdown-item py-2 text-warning" href="{{ route('rtnPurchase.edit', $data->id) }}">
                                                    <i class="feather icon-corner-up-left mr-2"></i> {{ __('Return to Supplier') }}
                                                </a>
                                            @endif
                                            <a class="dropdown-item py-2 text-success" href="{{ route('purchase.print', $data->id) }}" target="_blank">
                                                <i class="feather icon-printer mr-2"></i> {{ __('Print Purchase') }}
                                            </a>
                                            @if (check_permission('purchase.destroy'))
                                                <div class="dropdown-divider"></div>
                                                <a class="dropdown-item py-2 text-danger" href="#" data-toggle="modal" data-target="#deleteModal-{{ $data->id }}">
                                                    <i class="feather icon-trash-2 mr-2"></i> {{ __('Delete Invoice') }}
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="feather icon-shopping-bag fa-2x mb-2 opacity-50"></i>
                                <h6 class="font-weight-bold">{{ __('No purchase records found.') }}</h6>
                                <p class="font-12 mb-0">{{ __('Create a new purchase invoice or change filter criteria.') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($purchases->count() > 0)
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-right"><strong>{{ __('Total Summary') }}:</strong></td>
                        <td class="text-right font-weight-bold font-15" style="color: #872c00;">৳{{ number_format($total_amt, 2) }}</td>
                        <td class="text-right font-weight-bold font-15 text-emerald-600">৳{{ number_format($total_paid, 2) }}</td>
                        <td class="text-right font-weight-bold font-15 text-danger">৳{{ number_format($total_due, 2) }}</td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>

        <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="text-muted font-12">
                {{ __('Showing') }} {{ $purchases->firstItem() ?? 0 }} {{ __('to') }} {{ $purchases->lastItem() ?? 0 }} {{ __('of') }} {{ $purchases->total() }} {{ __('entries') }}
            </span>
            <div>
                {{ $purchases->onEachSide(1)->links() }}
            </div>
        </div>
    </div>
</div>

{{-- Render Modals for each purchase --}}
@foreach ($purchases as $data)
    <form action="{{ route('purchase.destroy', $data->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <x-delete-modal title="{{ __('Purchase') }}" id="{{ $data->id }}" />
    </form>

    @include('backend.pages.purchase.details-modal', ['data' => $data])
@endforeach

@endsection
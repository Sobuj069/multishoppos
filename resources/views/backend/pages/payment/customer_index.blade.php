@extends('backend.layouts.master')
@section('section-title', __('Customer Payment'))
@section('page-title', __('Customer Collection'))

@if (check_permission('payment.pay-customer-store'))
    @section('action-button')
    <a href="#" id="modal_btn" class="btn btn-success btn-sm rounded-lg font-weight-bold shadow-sm">
        <i class="feather icon-plus mr-1"></i>
        {{ __('New Customer Collection') }}
    </a>
    @endsection
@endif

@push('css')
<style>
    /* ═══════════════════════════════════════════════════════════
       FINTECH CORPORATE BANKING SUITE - CUSTOMER COLLECTION (AR)
       ═══════════════════════════════════════════════════════════ */
    .ar-hero-banner {
        background: linear-gradient(135deg, #064e3b 0%, #0f172a 50%, #134e4a 100%);
        border-radius: 16px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
        box-shadow: 0 10px 30px rgba(6, 78, 59, 0.2);
        position: relative;
        overflow: hidden;
    }
    .ar-hero-banner::after {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 220px;
        height: 220px;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.25) 0%, rgba(16, 185, 129, 0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }
    .ar-hero-title {
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.3px;
        color: #ffffff;
        margin-bottom: 6px;
    }
    .ar-hero-sub {
        font-size: 13px;
        color: #cbd5e1;
        margin-bottom: 0;
        max-width: 680px;
    }

    .fin-filter-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
    }
    .dark-theme .fin-filter-card {
        background: #1e293b;
        border-color: #334155;
    }

    /* KPI Bento */
    .ar-kpi-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px 20px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.03);
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
        transition: all 0.2s ease;
    }
    .ar-kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.06);
    }
    .dark-theme .ar-kpi-card {
        background: #1e293b;
        border-color: #334155;
    }
    .ar-kpi-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
    }
    .ar-kpi-green::before { background: #10b981; }
    .ar-kpi-amber::before { background: #f59e0b; }
    .ar-kpi-blue::before { background: #3b82f6; }

    .ar-kpi-label {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        margin-bottom: 6px;
    }
    .ar-kpi-val {
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.3px;
        line-height: 1.2;
    }
    .ar-kpi-sub {
        font-size: 11.5px;
        color: #94a3b8;
        margin-top: 6px;
    }

    /* Table */
    .ar-table-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        overflow: hidden;
    }
    .dark-theme .ar-table-card {
        background: #1e293b;
        border-color: #334155;
    }
    .ar-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .ar-table thead th {
        background: #f8fafc;
        color: #334155;
        font-weight: 800;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 13px 18px;
        border-bottom: 2px solid #e2e8f0;
    }
    .dark-theme .ar-table thead th {
        background: #0f172a;
        color: #94a3b8;
        border-color: #334155;
    }
    .ar-table tbody td {
        padding: 13px 18px;
        font-size: 13.5px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .dark-theme .ar-table tbody td {
        border-color: #334155;
    }
    .ar-table tbody tr:hover td {
        background-color: #f8fafc;
    }
    .dark-theme .ar-table tbody tr:hover td {
        background-color: #1e293b;
    }

    @media print {
        #h-hide, .app-sidebar, .app-topbar, .footer, .action-btns { display: none !important; }
        .contentbar { padding: 0 !important; margin: 0 !important; }
        .ar-table-card { border: none !important; box-shadow: none !important; }
    }
</style>
@endpush

@section('content')
@php
    $currency = empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency');
    $merchant = function_exists('get_current_merchant_info') ? get_current_merchant_info() : [
        'name' => get_setting('com_name') ?: 'Business Enterprise',
        'address' => get_setting('com_address') ?: '',
        'phone' => get_setting('com_phone') ?: '',
        'email' => get_setting('com_email') ?: '',
    ];

    $totalCollected = 0;
    $totalDiscount = 0;
    foreach ($payment as $p) {
        $totalCollected += (float) $p->amount;
        $totalDiscount += (float) ($p->discount_amount ?? 0);
    }
@endphp

<div class="row">
    <div class="col-12">

        <!-- ══ FINTECH HERO BANNER ══ -->
        <div class="ar-hero-banner d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge badge-light text-dark font-weight-bold px-2 py-0.5 rounded-pill" style="font-size: 10.5px;">
                        <i class="feather icon-arrow-down-left mr-1 text-success"></i> Accounts Receivable (AR) Hub
                    </span>
                    <span class="badge badge-success font-weight-bold px-2 py-0.5 rounded-pill" style="font-size: 10.5px;">
                        {{ $merchant['name'] }}
                    </span>
                </div>
                <h1 class="ar-hero-title">{{ __('Accounts Receivable & Customer Collections (কাস্টমার কালেকশন)') }}</h1>
                <p class="ar-hero-sub">{{ __('Customer credit receivable recoveries, invoice settlements, inward liquidity collections, and settlement discounts.') }}</p>
            </div>
            <div class="d-flex align-items-center gap-2" id="h-hide">
                @if (check_permission('payment.pay-customer-store'))
                    <a href="#" id="modal_btn" class="btn btn-light btn-sm rounded-lg font-weight-bold shadow-sm">
                        <i class="feather icon-plus mr-1 text-success"></i> {{ __('Collect From Customer') }}
                    </a>
                @endif
                <button type="button" class="btn btn-outline-light btn-sm rounded-lg font-weight-bold" onclick="window.print()">
                    <i class="feather icon-printer mr-1"></i> {{ __('Print') }}
                </button>
            </div>
        </div>

        <!-- ══ 3 AR METRIC BENTO CARDS ══ -->
        <div class="row g-3 mb-4">
            <!-- 1. Total Inward Collections -->
            <div class="col-xl-4 col-md-6 col-12 mb-2">
                <div class="ar-kpi-card ar-kpi-green">
                    <div>
                        <div class="ar-kpi-label text-success">
                            <i class="feather icon-arrow-down-left mr-1"></i> {{ __('Total Inward Collections') }}
                        </div>
                        <div class="ar-kpi-val text-success">
                            +{{ number_format($totalCollected, 2) }}
                            <span class="text-xs font-weight-normal text-muted">{{ $currency }}</span>
                        </div>
                    </div>
                    <div class="ar-kpi-sub">{{ __('Recovered customer credit liquidity') }}</div>
                </div>
            </div>

            <!-- 2. Discounts Allowed -->
            <div class="col-xl-4 col-md-6 col-12 mb-2">
                <div class="ar-kpi-card ar-kpi-amber">
                    <div>
                        <div class="ar-kpi-label text-warning">
                            <i class="feather icon-percent mr-1"></i> {{ __('Discounts Allowed') }}
                        </div>
                        <div class="ar-kpi-val text-warning">
                            {{ number_format($totalDiscount, 2) }}
                            <span class="text-xs font-weight-normal text-muted">{{ $currency }}</span>
                        </div>
                    </div>
                    <div class="ar-kpi-sub">{{ __('Early settlement concessions granted') }}</div>
                </div>
            </div>

            <!-- 3. Collections Count -->
            <div class="col-xl-4 col-md-12 col-12 mb-2">
                <div class="ar-kpi-card ar-kpi-blue">
                    <div>
                        <div class="ar-kpi-label text-primary">
                            <i class="feather icon-check-circle mr-1"></i> {{ __('Total Collections Billed') }}
                        </div>
                        <div class="ar-kpi-val text-primary">
                            {{ count($payment) }}
                            <span class="text-xs font-weight-normal text-muted">{{ __('Transactions') }}</span>
                        </div>
                    </div>
                    <div class="ar-kpi-sub">{{ __('Active customer recovery receipts') }}</div>
                </div>
            </div>
        </div>

        <!-- ══ FILTER CARD ══ -->
        <div class="card fin-filter-card mb-4" id="h-hide">
            <div class="card-body p-3">
                <form action="{{ route('payment.pay-customer') }}" method="GET">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-4 col-12">
                            <label class="small font-weight-bold text-muted mb-1">{{ __('Filter by Customer') }}</label>
                            <select class="select2 form-control form-control-sm" name="customer_id">
                                <option value="">{{ __('All Customers (সকল কাস্টমার)') }}</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ (isset($customer_id) && $customer_id == $customer->id) ? 'selected' : '' }}>
                                        {{ $customer->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="small font-weight-bold text-muted mb-1">{{ __('Start Date') }}</label>
                            <input type="date" name="start_date" class="form-control form-control-sm" value="{{ isset($sdate) ? date('Y-m-d', strtotime($sdate)) : '' }}">
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="small font-weight-bold text-muted mb-1">{{ __('End Date') }}</label>
                            <input type="date" name="end_date" class="form-control form-control-sm" value="{{ isset($edate) ? date('Y-m-d', strtotime($edate)) : '' }}">
                        </div>
                        <div class="col-md-2 col-12 d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-sm flex-fill font-weight-bold">
                                <i class="feather icon-filter mr-1"></i> {{ __('Filter') }}
                            </button>
                            <a href="{{ route('payment.pay-customer') }}" class="btn btn-light btn-sm flex-fill font-weight-bold">
                                <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- ══ AR COLLECTIONS MASTER TABLE ══ -->
        <div class="ar-table-card">
            <!-- Header bar with Title & Export Toolbar -->
            <div class="card-header bg-transparent py-3 px-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3" id="h-hide">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <h5 class="font-weight-bold mb-0 text-dark" style="font-size: 15px;">{{ __('Customer Collections Ledger') }}</h5>
                    <span class="badge badge-light px-2.5 py-1 font-weight-bold text-muted border" style="font-size: 11px;">
                        {{ count($payment) }} {{ __('Collection Records') }}
                    </span>
                </div>
                <div class="d-flex align-items-center">
                    @include('backend.layouts.includes.report-export-toolbar')
                </div>
            </div>

            <!-- Table -->
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table ar-table mb-0" id="datatable-buttons">
                        <thead>
                            <tr>
                                <th style="width: 50px;" class="text-center">{{ __('#SL') }}</th>
                                <th style="width: 120px;">{{ __('Date') }}</th>
                                <th>{{ __('Customer & Reference') }}</th>
                                <th>{{ __('Branch') }}</th>
                                <th style="width: 140px;">{{ __('Wallet Type') }}</th>
                                <th class="text-right" style="width: 170px;">{{ __('Collected Amount') }}</th>
                                <th class="text-right" style="width: 150px;">{{ __('Discount Allowed') }}</th>
                                <th style="width: 100px;" class="text-center action-btns">{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($payment as $data)
                            <tr>
                                <td class="text-center font-weight-bold text-muted">{{ $loop->index + 1 }}</td>
                                <td>
                                    <span class="font-weight-semibold text-dark">{{ date('d M Y', strtotime($data->date)) }}</span>
                                </td>
                                <td>
                                    <div class="font-weight-bold text-dark">{{ $data->transaction?->customer?->name ?: $data->customer?->name ?: 'Customer Settlement' }}</div>
                                    <div class="text-xs text-muted">{{ $data->pay_type }} @if($data->note) &bull; {{ $data->note }} @endif</div>
                                </td>
                                <td>
                                    <span class="badge badge-light px-2 py-0.5 border text-dark font-weight-bold" style="font-size: 11px;">
                                        {{ $data->branch?->name ?: 'Main Branch' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge {{ $data->wallet_type == 'Due Adjust' ? 'badge-success' : 'badge-info' }} px-2.5 py-1 font-weight-bold text-uppercase" style="font-size: 10.5px;">
                                        {{ $data->wallet_type }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <span class="font-weight-bold text-success" style="font-size: 15px;">
                                        +{{ number_format((float)$data->amount, 2) }}
                                    </span>
                                    <span class="text-xs font-weight-bold text-muted ml-1">{{ $currency }}</span>
                                </td>
                                <td class="text-right">
                                    @if($data->discount_amount > 0)
                                        <span class="font-weight-bold text-warning">{{ number_format((float)$data->discount_amount, 2) }}</span>
                                    @else
                                        <span class="text-muted">0.00</span>
                                    @endif
                                </td>
                                <td class="text-center action-btns">
                                    @if (check_permission('payment.customer-destroy'))
                                        <a href="#" data-toggle="modal" data-target="#deleteModal-{{ $data->id }}" class="btn btn-sm btn-light border text-danger rounded-lg p-1 px-2" title="{{ __('Delete') }}">
                                            <i class="feather icon-trash"></i>
                                        </a>

                                        {{-- Delete Modal --}}
                                        <form action="{{ route('payment.customer-destroy', $data->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <x-delete-modal title="{{ __('Customer Payment') }}" id="{{ $data->id }}" />
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-5">
                                    <i class="feather icon-check-circle" style="font-size: 36px; color: #cbd5e1;"></i>
                                    <p class="mt-2 mb-0">{{ __('No customer collection payments recorded.') }}</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

@include('backend.pages.payment.customer_model')

@endsection

@push('js')
<script>
    $(document).ready(function() {
        function loadCustomers(branchId) {
            $.ajax({
                url: "{{ route('get.customers.by.branch') }}",
                type: "GET",
                data: { branch_id: branchId },
                success: function(res) {
                    let options = `<option value="">{{ __('Select Customer') }}</option>`;
                    res.forEach(function(customer) {
                        options += `<option value="${customer.id}">${customer.name}</option>`;
                    });
                    $('#customer_id').html(options).trigger('change');
                }
            });
        }

        // Initial load for non-admin user
        @if (auth()->user()->branch_id != 1)
            loadCustomers("{{ auth()->user()->branch_id }}");
        @endif

        // If branch selector exists (admin)
        $('#branch_id').on('change', function() {
            let branchId = $(this).val();
            if (branchId) {
                loadCustomers(branchId);
            }
        });

        // Open modal
        $('#modal_btn').on('click', function(e) {
            e.preventDefault();
            $('#modal').modal('show');
        });

        // Modal Select2 initialization
        $('#modal').on('shown.bs.modal', function () {
            $('#modal .select2').select2({
                dropdownParent: $('#modal'),
                width: '100%'
            });
            // Ensure pay_type is populated according to wallet_type
            if ($('#wallet_type').val()) {
                $('#wallet_type').trigger('change');
            }
        });

        // Customer balance details loader
        $(document).on('change', '.customer_id, #customer_id', function () {
            let customer_id = $(this).val();
            if (!customer_id) {
                $("#details").hide(300);
                return;
            }
            let url = "{{ route('customer-account-balance', ':id') }}".replace(':id', customer_id);
            $.get(url, function(data) {
                $("#details").show(300);
                $("#account_name").text(data.customer_name || '');
                $("#due_invoice").text(data.due_invoice || '0');
                $("#total_invoice_due").text(data.invoice_due || '0.00');
                $("#wallet_balance").text(data.walletBalance || '0.00');

                let currency = "{{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}";
                $("#id_hint").html('<span class="text-danger font-weight-bold">*** বিক্রয় বাবদ পাওনা আছে ' + Math.abs(data.invoice_due || 0) + ' ' + currency + ' ***</span>');

                if ((data.walletBalance || 0) >= 0) {
                    $("#wb_hint").html('<span class="text-primary font-weight-bold">**** কাস্টমারের কাছে পাওনা আছেঃ ' + Math.abs(data.walletBalance || 0) + ' ' + currency + ' ****</span>');
                } else {
                    $("#wb_hint").html('<span class="text-success font-weight-bold">**** কাস্টমারের ওয়ালেটে জমা আছেঃ ' + Math.abs(data.walletBalance || 0) + ' ' + currency + ' ****</span>');
                }

                $(".invoice_due").val(data.invoice_due || 0);
                $(".wallet_balance").val(data.walletBalance || 0);
            });
        });

        // Dynamic Pay Mode / Type Populator
        $(document).on('change', '#wallet_type', function() {
            let wallet_type = $(this).val();
            let html = '<option value="">{{ __('Select Pay Type') }}</option>';
            if (wallet_type === 'Due Adjust') {
                html += '<option value="Money Received" selected>{{ __('Money Received') }}</option>';
            } else if (wallet_type === 'Balance Adjust') {
                html += '<option value="Money Received" selected>{{ __('Money Received') }}</option>';
                html += '<option value="Money Payment">{{ __('Money Payment') }}</option>';
            } else {
                html += '<option value="Money Received" selected>{{ __('Money Received') }}</option>';
                html += '<option value="Money Payment">{{ __('Money Payment') }}</option>';
            }
            $('#pay_type').html(html).trigger('change');
        });
    });
</script>
@endpush

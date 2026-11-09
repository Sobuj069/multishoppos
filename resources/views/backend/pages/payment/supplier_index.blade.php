@extends('backend.layouts.master')
@section('section-title', __('Supplier Payment'))
@section('page-title', __('Pay Supplier'))

@if (check_permission('payment.pay-supplier-store'))
    @section('action-button')
    <a href="#" id="modal_btn" class="btn btn-danger btn-sm rounded-lg font-weight-bold shadow-sm">
        <i class="feather icon-plus mr-1"></i>
        {{ __('New Supplier Disbursement') }}
    </a>
    @endsection
@endif

@push('css')
<style>
    /* ═══════════════════════════════════════════════════════════
       FINTECH CORPORATE BANKING SUITE - PAY SUPPLIER (AP)
       ═══════════════════════════════════════════════════════════ */
    .ap-hero-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #7f1d1d 100%);
        border-radius: 16px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
        box-shadow: 0 10px 30px rgba(127, 29, 29, 0.2);
        position: relative;
        overflow: hidden;
    }
    .ap-hero-banner::after {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 220px;
        height: 220px;
        background: radial-gradient(circle, rgba(239, 68, 68, 0.25) 0%, rgba(239, 68, 68, 0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }
    .ap-hero-title {
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.3px;
        color: #ffffff;
        margin-bottom: 6px;
    }
    .ap-hero-sub {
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
    .ap-kpi-card {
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
    .ap-kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.06);
    }
    .dark-theme .ap-kpi-card {
        background: #1e293b;
        border-color: #334155;
    }
    .ap-kpi-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
    }
    .ap-kpi-red::before { background: #ef4444; }
    .ap-kpi-green::before { background: #10b981; }
    .ap-kpi-blue::before { background: #3b82f6; }

    .ap-kpi-label {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        margin-bottom: 6px;
    }
    .ap-kpi-val {
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.3px;
        line-height: 1.2;
    }
    .ap-kpi-sub {
        font-size: 11.5px;
        color: #94a3b8;
        margin-top: 6px;
    }

    /* Table */
    .ap-table-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        overflow: hidden;
    }
    .dark-theme .ap-table-card {
        background: #1e293b;
        border-color: #334155;
    }
    .ap-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .ap-table thead th {
        background: #f8fafc;
        color: #334155;
        font-weight: 800;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 13px 18px;
        border-bottom: 2px solid #e2e8f0;
    }
    .dark-theme .ap-table thead th {
        background: #0f172a;
        color: #94a3b8;
        border-color: #334155;
    }
    .ap-table tbody td {
        padding: 13px 18px;
        font-size: 13.5px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .dark-theme .ap-table tbody td {
        border-color: #334155;
    }
    .ap-table tbody tr:hover td {
        background-color: #f8fafc;
    }
    .dark-theme .ap-table tbody tr:hover td {
        background-color: #1e293b;
    }

    @media print {
        #h-hide, .app-sidebar, .app-topbar, .footer, .action-btns { display: none !important; }
        .contentbar { padding: 0 !important; margin: 0 !important; }
        .ap-table-card { border: none !important; box-shadow: none !important; }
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

    $totalDisbursed = 0;
    $totalDiscount = 0;
    foreach ($payment as $p) {
        $totalDisbursed += (float) $p->amount;
        $totalDiscount += (float) ($p->discount_amount ?? 0);
    }
@endphp

<div class="row">
    <div class="col-12">

        <!-- ══ FINTECH HERO BANNER ══ -->
        <div class="ap-hero-banner d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge badge-light text-dark font-weight-bold px-2 py-0.5 rounded-pill" style="font-size: 10.5px;">
                        <i class="feather icon-arrow-up-right mr-1 text-danger"></i> Accounts Payable (AP) Hub
                    </span>
                    <span class="badge badge-danger font-weight-bold px-2 py-0.5 rounded-pill" style="font-size: 10.5px;">
                        {{ $merchant['name'] }}
                    </span>
                </div>
                <h1 class="ap-hero-title">{{ __('Accounts Payable & Supplier Disbursements (সাপ্লায়ার পেমেন্ট)') }}</h1>
                <p class="ap-hero-sub">{{ __('Vendor procurement settlement vouchers, due adjustments, cash disbursements, and early settlement discount tracking.') }}</p>
            </div>
            <div class="d-flex align-items-center gap-2" id="h-hide">
                @if (check_permission('payment.pay-supplier-store'))
                    <a href="#" id="modal_btn" class="btn btn-light btn-sm rounded-lg font-weight-bold shadow-sm">
                        <i class="feather icon-plus mr-1 text-danger"></i> {{ __('Pay Supplier Voucher') }}
                    </a>
                @endif
                <button type="button" class="btn btn-outline-light btn-sm rounded-lg font-weight-bold" onclick="window.print()">
                    <i class="feather icon-printer mr-1"></i> {{ __('Print') }}
                </button>
            </div>
        </div>

        <!-- ══ 3 AP METRIC BENTO CARDS ══ -->
        <div class="row g-3 mb-4">
            <!-- 1. Total Disbursed Outflow -->
            <div class="col-xl-4 col-md-6 col-12 mb-2">
                <div class="ap-kpi-card ap-kpi-red">
                    <div>
                        <div class="ap-kpi-label text-danger">
                            <i class="feather icon-arrow-up-right mr-1"></i> {{ __('Total Payments Disbursed') }}
                        </div>
                        <div class="ap-kpi-val text-danger">
                            -{{ number_format($totalDisbursed, 2) }}
                            <span class="text-xs font-weight-normal text-muted">{{ $currency }}</span>
                        </div>
                    </div>
                    <div class="ap-kpi-sub">{{ __('Cleared vendor liability settlements') }}</div>
                </div>
            </div>

            <!-- 2. Captured Discounts -->
            <div class="col-xl-4 col-md-6 col-12 mb-2">
                <div class="ap-kpi-card ap-kpi-green">
                    <div>
                        <div class="ap-kpi-label text-success">
                            <i class="feather icon-percent mr-1"></i> {{ __('Captured Settlement Discounts') }}
                        </div>
                        <div class="ap-kpi-val text-success">
                            {{ number_format($totalDiscount, 2) }}
                            <span class="text-xs font-weight-normal text-muted">{{ $currency }}</span>
                        </div>
                    </div>
                    <div class="ap-kpi-sub">{{ __('Cost savings achieved via early payments') }}</div>
                </div>
            </div>

            <!-- 3. Transactions Count -->
            <div class="col-xl-4 col-md-12 col-12 mb-2">
                <div class="ap-kpi-card ap-kpi-blue">
                    <div>
                        <div class="ap-kpi-label text-primary">
                            <i class="feather icon-file-text mr-1"></i> {{ __('Disbursement Records') }}
                        </div>
                        <div class="ap-kpi-val text-primary">
                            {{ $payment->total() }}
                            <span class="text-xs font-weight-normal text-muted">{{ __('Vouchers') }}</span>
                        </div>
                    </div>
                    <div class="ap-kpi-sub">{{ __('Total supplier clearance vouchers billed') }}</div>
                </div>
            </div>
        </div>

        <!-- ══ FILTER CARD ══ -->
        <div class="card fin-filter-card mb-4" id="h-hide">
            <div class="card-body p-3">
                <form action="{{ route('payment.pay-supplier') }}" method="GET">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-4 col-12">
                            <label class="small font-weight-bold text-muted mb-1">{{ __('Filter by Supplier') }}</label>
                            <select class="select2 form-control form-control-sm" name="supplier_id">
                                <option value="">{{ __('All Suppliers (সকল সাপ্লায়ার)') }}</option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" {{ (isset($supplier_id) && $supplier_id == $supplier->id) ? 'selected' : '' }}>
                                        {{ $supplier->name }}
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
                            <a href="{{ route('payment.pay-supplier') }}" class="btn btn-light btn-sm flex-fill font-weight-bold">
                                <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- ══ AP DISBURSEMENTS MASTER TABLE ══ -->
        <div class="ap-table-card">
            <!-- Header bar with Title & Export Toolbar -->
            <div class="card-header bg-transparent py-3 px-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3" id="h-hide">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <h5 class="font-weight-bold mb-0 text-dark" style="font-size: 15px;">{{ __('Supplier Payment Ledger') }}</h5>
                    <span class="badge badge-light px-2.5 py-1 font-weight-bold text-muted border" style="font-size: 11px;">
                        {{ $payment->total() }} {{ __('Cleared Payments') }}
                    </span>
                </div>
                <div class="d-flex align-items-center">
                    @include('backend.layouts.includes.report-export-toolbar')
                </div>
            </div>

            <!-- Table -->
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table ap-table mb-0" id="datatable-buttons">
                        <thead>
                            <tr>
                                <th style="width: 50px;" class="text-center">{{ __('#SL') }}</th>
                                <th style="width: 120px;">{{ __('Date') }}</th>
                                <th>{{ __('Branch') }}</th>
                                <th>{{ __('Supplier & Reference') }}</th>
                                <th style="width: 140px;">{{ __('Wallet Type') }}</th>
                                <th class="text-right" style="width: 170px;">{{ __('Disbursed Amount') }}</th>
                                <th class="text-right" style="width: 150px;">{{ __('Discount') }}</th>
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
                                    <span class="badge badge-light px-2 py-0.5 border text-dark font-weight-bold" style="font-size: 11px;">
                                        {{ $data->branch?->name ?: 'Main Branch' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="font-weight-bold text-dark">{{ $data->transaction?->supplier?->name ?: $data->supplier?->name ?: 'Vendor Settlement' }}</div>
                                    <div class="text-xs text-muted">{{ $data->pay_type }} @if($data->note) &bull; {{ $data->note }} @endif</div>
                                </td>
                                <td>
                                    <span class="badge {{ $data->wallet_type == 'Due Adjust' ? 'badge-primary' : 'badge-info' }} px-2.5 py-1 font-weight-bold text-uppercase" style="font-size: 10.5px;">
                                        {{ $data->wallet_type }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <span class="font-weight-bold text-danger" style="font-size: 15px;">
                                        -{{ number_format((float)$data->amount, 2) }}
                                    </span>
                                    <span class="text-xs font-weight-bold text-muted ml-1">{{ $currency }}</span>
                                </td>
                                <td class="text-right">
                                    @if($data->discount_amount > 0)
                                        <span class="font-weight-bold text-success">+{{ number_format((float)$data->discount_amount, 2) }}</span>
                                    @else
                                        <span class="text-muted">0.00</span>
                                    @endif
                                </td>
                                <td class="text-center action-btns">
                                    @if (check_permission('payment.supplier-destroy'))
                                        <a href="#" data-toggle="modal" data-target="#deleteModal-{{ $data->id }}" class="btn btn-sm btn-light border text-danger rounded-lg p-1 px-2" title="{{ __('Delete') }}">
                                            <i class="feather icon-trash"></i>
                                        </a>

                                        {{-- Delete Modal --}}
                                        <form action="{{ route('payment.supplier-destroy', $data->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <x-delete-modal title="{{ __('Supplier Payment') }}" id="{{ $data->id }}" />
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-5">
                                    <i class="feather icon-check-circle" style="font-size: 36px; color: #cbd5e1;"></i>
                                    <p class="mt-2 mb-0">{{ __('No supplier disbursement payments recorded.') }}</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            @if($payment->hasPages())
            <div class="card-footer bg-white py-2.5 px-3 border-top d-flex justify-content-center">
                {{ $payment->links() }}
            </div>
            @endif
        </div>

    </div>
</div>

@include('backend.pages.payment.supplier_model')

@endsection

@push('js')
<script>
    $(document).ready(function() {
        function loadSuppliers(branchId) {
            $.ajax({
                url: "{{ route('get.suppliers.by.branch') }}",
                type: "GET",
                data: { branch_id: branchId },
                success: function(res) {
                    let options = `<option value="">{{ __('Select Supplier') }}</option>`;
                    res.forEach(function(supplier) {
                        options += `<option value="${supplier.id}">${supplier.name}</option>`;
                    });
                    $('#supplier_id').html(options).trigger('change');
                }
            });
        }

        // Initial load for non-admin user
        @if (auth()->user()->branch_id != 1)
            loadSuppliers("{{ auth()->user()->branch_id }}");
        @endif

        // If branch selector exists (admin)
        $('#branch_id').on('change', function() {
            let branchId = $(this).val();
            if (branchId) {
                loadSuppliers(branchId);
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

        // Supplier balance details loader
        $(document).on('change', '.supplier_id, #supplier_id', function () {
            let supplier_id = $(this).val();
            if (!supplier_id) {
                $("#details").hide(300);
                return;
            }
            let url = "{{ route('supplier-account-balance', ':id') }}".replace(':id', supplier_id);
            $.get(url, function(data) {
                $("#details").show(300);
                $("#account_name").text(data.supplier_name || '');
                $("#due_purchase").text(data.due_purchase || '0');
                $("#total_purchase_due").text(data.purchase_due || '0.00');
                $("#wallet_balance").text(data.walletBalance || '0.00');

                let currency = "{{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}";
                $("#id_hint").html('<span class="text-danger font-weight-bold">*** ক্রয় বাবদ দেনা আছে ' + Math.abs(data.purchase_due || 0) + ' ' + currency + ' ***</span>');

                if ((data.walletBalance || 0) >= 0) {
                    $("#wb_hint").html('<span class="text-primary font-weight-bold">**** আপনার থেকে সাপ্লাইয়ার পাবেঃ ' + Math.abs(data.walletBalance || 0) + ' ' + currency + ' ****</span>');
                } else {
                    $("#wb_hint").html('<span class="text-success font-weight-bold">**** সাপ্লাইয়ারের কাছে জমা আছেঃ ' + Math.abs(data.walletBalance || 0) + ' ' + currency + ' ****</span>');
                }

                $(".purchase_due").val(data.purchase_due || 0);
                $(".wallet_balance").val(data.walletBalance || 0);
            });
        });

        // Dynamic Pay Mode / Type Populator
        $(document).on('change', '#wallet_type', function() {
            let wallet_type = $(this).val();
            let html = '<option value="">{{ __('Select Pay Type') }}</option>';
            if (wallet_type === 'Due Adjust') {
                html += '<option value="Money Payment" selected>{{ __('Money Payment') }}</option>';
            } else if (wallet_type === 'Balance Adjust') {
                html += '<option value="Money Payment" selected>{{ __('Money Payment') }}</option>';
                html += '<option value="Money Received">{{ __('Money Received') }}</option>';
            } else {
                html += '<option value="Money Payment" selected>{{ __('Money Payment') }}</option>';
                html += '<option value="Money Received">{{ __('Money Received') }}</option>';
            }
            $('#pay_type').html(html).trigger('change');
        });
    });
</script>
@endpush

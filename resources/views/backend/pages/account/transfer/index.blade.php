@extends('backend.layouts.master')
@section('section-title', __('Account'))
@section('page-title', __('Inter-Account Fund Transfer'))

@push('css')
<style>
    .transfer-hero-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #0284c7 100%);
        border-radius: 16px;
        padding: 24px;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        margin-bottom: 24px;
        box-shadow: 0 10px 25px -5px rgba(2, 132, 199, 0.25);
    }
    .transfer-hero-banner::after {
        content: '';
        position: absolute;
        top: -40%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.25) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }
    .transfer-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .transfer-kpi-card {
        background: #ffffff;
        border-radius: 14px;
        padding: 18px 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
        position: relative;
        overflow: hidden;
    }
    .transfer-kpi-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: #0284c7;
    }
    @media (max-width: 767.98px) {
        .transfer-kpi-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 8px !important;
            margin-bottom: 14px !important;
        }
        .transfer-kpi-grid > .transfer-kpi-card:last-child:nth-child(odd) {
            grid-column: span 2 !important;
        }
        .transfer-kpi-card {
            padding: 10px 12px !important;
            border-radius: 10px !important;
            min-height: 72px !important;
        }
        .transfer-kpi-card .h3 {
            font-size: 16px !important;
            line-height: 1.2 !important;
        }
        .transfer-kpi-card small, .transfer-kpi-card .small {
            font-size: 9.5px !important;
            line-height: 1.2 !important;
        }
    }
    .transfer-table-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
        overflow: hidden;
    }
    .transfer-table thead th {
        background: #0f172a;
        color: #ffffff;
        font-weight: 700;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 12px 16px;
        border: none;
    }
    .transfer-table tbody td {
        padding: 12px 16px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
    }
    .flow-badge-from {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
        border-radius: 8px;
        padding: 4px 10px;
        font-weight: 700;
        font-size: 12px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .flow-badge-to {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
        border-radius: 8px;
        padding: 4px 10px;
        font-weight: 700;
        font-size: 12px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .flow-arrow-icon {
        color: #0284c7;
        font-size: 14px;
        margin: 0 6px;
    }
</style>
@endpush

@section('content')
@php
    $currency = get_setting('com_currency') ?: '৳';
@endphp

{{-- ═══════════════════════════════════════════════════════
     HERO TRANSFER & QUICK ACTION BANNER
     ═══════════════════════════════════════════════════════ --}}
<div class="transfer-hero-banner">
    <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 16px;">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge badge-pill badge-info px-3 py-1 font-weight-bold" style="background: rgba(14, 165, 233, 0.35); border: 1px solid rgba(125, 211, 252, 0.4);">
                    <i class="feather icon-repeat mr-1"></i> {{ __('Inter-Account Clearing') }}
                </span>
                <span class="text-white-50 small">| {{ __('Instant Vault Settlement') }}</span>
            </div>
            <h3 class="m-0 font-weight-extrabold text-white" style="letter-spacing: -0.5px;">
                {{ __('Fund Transfer & Account Balancing') }}
            </h3>
        </div>
        <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
            <button type="button" id="modal_btn" class="btn btn-light font-weight-bold shadow-sm" style="color: #0369a1;">
                <i class="feather icon-plus mr-1"></i> {{ __('Initiate New Transfer') }}
            </button>
            <a href="{{ route('bank-account.index') }}" class="btn btn-outline-light font-weight-bold">
                <i class="feather icon-credit-card mr-1"></i> {{ __('All Accounts') }}
            </a>
            <a href="{{ route('transaction-history') }}" class="btn btn-outline-light font-weight-bold">
                <i class="feather icon-file-text mr-1"></i> {{ __('Statement') }}
            </a>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════
     TRANSFER KPI SUMMARY
     ═══════════════════════════════════════════════════════ --}}
<div class="transfer-kpi-grid">
    <div class="transfer-kpi-card">
        <div class="small font-weight-bold text-muted text-uppercase mb-1">
            <i class="feather icon-check-circle text-primary mr-1"></i> {{ __('Total Cleared Transfers') }}
        </div>
        <div class="font-weight-extrabold text-dark font-mono" style="font-size: 24px;">
            {{ number_format($totalTransfersSum ?? 0, 2) }} <span style="font-size: 15px; font-weight: 600;">{{ $currency }}</span>
        </div>
        <small class="text-muted d-block mt-1">{{ __('Total funds moved between internal accounts') }}</small>
    </div>

    <div class="transfer-kpi-card">
        <div class="small font-weight-bold text-muted text-uppercase mb-1">
            <i class="feather icon-activity text-info mr-1"></i> {{ __('Transfer Operations') }}
        </div>
        <div class="font-weight-extrabold text-info font-mono" style="font-size: 24px;">
            {{ $transfersCount ?? $bank_transfers->total() }} <span style="font-size: 15px; font-weight: 600; color: #64748b;">{{ __('Transactions') }}</span>
        </div>
        <small class="text-muted d-block mt-1">{{ __('Historical clearing count') }}</small>
    </div>

    <div class="transfer-kpi-card">
        <div class="small font-weight-bold text-muted text-uppercase mb-1">
            <i class="feather icon-shield text-success mr-1"></i> {{ __('Active Transfer Channels') }}
        </div>
        <div class="font-weight-extrabold text-success font-mono" style="font-size: 24px;">
            {{ $all_accounts->count() }} <span style="font-size: 15px; font-weight: 600; color: #64748b;">{{ __('Accounts') }}</span>
        </div>
        <small class="text-muted d-block mt-1">{{ __('Ready for immediate fund relocation') }}</small>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════
     TRANSFER LEDGER LOG TABLE
     ═══════════════════════════════════════════════════════ --}}
<div class="transfer-table-card mb-4">
    <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-dark">
            <i class="feather icon-list mr-1 text-primary"></i>
            {{ __('Transfer Clearing Ledger') }}
        </h6>
        <span class="badge badge-light border text-muted px-2.5 py-1">
            {{ $bank_transfers->total() }} {{ __('Transfer Records') }}
        </span>
    </div>

    <div class="table-responsive">
        <table class="table transfer-table mb-0">
            <thead>
                <tr>
                    <th style="width: 45px; text-align: center;">#</th>
                    <th>{{ __('Date') }}</th>
                    <th>{{ __('Branch') }}</th>
                    <th>{{ __('Transfer Flow (From ➔ To)') }}</th>
                    <th>{{ __('Note / Reference') }}</th>
                    <th style="text-align: right;">{{ __('Transferred Amount') }}</th>
                    <th style="text-align: center;">{{ __('Authorized By') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bank_transfers as $index => $transfer)
                    <tr>
                        <td style="text-align: center; font-weight: 700; color: #64748b;">
                            {{ $bank_transfers->firstItem() + $index }}
                        </td>
                        <td>
                            <strong class="text-dark">{{ date('d M, Y', strtotime($transfer->date)) }}</strong>
                        </td>
                        <td>
                            <span class="badge badge-light border text-dark">{{ $transfer->branch?->name ?: __('Main Branch') }}</span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center flex-wrap" style="gap: 4px;">
                                <span class="flow-badge-from" title="Debit Source">
                                    <i class="feather icon-arrow-up-right"></i>
                                    {{ $transfer->from_bank_account?->bank_name ?: __('Unknown') }}
                                </span>
                                <i class="feather icon-arrow-right flow-arrow-icon"></i>
                                <span class="flow-badge-to" title="Credit Destination">
                                    <i class="feather icon-arrow-down-left"></i>
                                    {{ $transfer->to_bank_account?->bank_name ?: __('Unknown') }}
                                </span>
                            </div>
                        </td>
                        <td>
                            <span class="text-muted small">{{ $transfer->note ?: '--' }}</span>
                        </td>
                        <td style="text-align: right; font-family: monospace; font-size: 14px; font-weight: 800; color: #0369a1;">
                            {{ number_format($transfer->amount, 2) }} {{ $currency }}
                        </td>
                        <td style="text-align: center;">
                            <span class="badge badge-light border text-muted">{{ $transfer->user?->name ?: 'System' }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="feather icon-repeat fa-3x mb-3 text-muted d-block"></i>
                            <h6>{{ __('No fund transfers initiated yet.') }}</h6>
                            <p class="small text-muted">{{ __('Use "+ Initiate New Transfer" to relocate funds between your accounts.') }}</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($bank_transfers->hasPages())
        <div class="p-3 bg-light border-top d-flex justify-content-center">
            {{ $bank_transfers->links() }}
        </div>
    @endif
</div>

@include('backend.pages.account.transfer.model')
@endsection

@push('js')
<script>
    $("#modal_btn").on("click", function () {
        $("#modal").modal("show");
    });
</script>
@endpush

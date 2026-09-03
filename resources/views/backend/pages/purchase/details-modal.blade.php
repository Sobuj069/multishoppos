@php
    $purchase_items = App\Models\PurchaseItem::where('purchase_id', $data->id)
        ->with('product.unit.related_unit', 'product_variation.size', 'product_variation.color')
        ->get();

    $display_total = ($data->rtn_total_amount > 0) ? $data->rtn_total_amount : $data->total_amount;
    $display_paid = ($data->rtn_total_amount > 0) ? $data->rtn_total_paid : $data->total_paid;
    $display_due = ($data->status == 1 || $data->total_due <= 0.009) ? 0 : (($data->rtn_total_amount > 0) ? $data->rtn_total_due : $data->total_due);
    if ($display_due <= 0.009) {
        $display_due = 0;
    }

    $total_items_subtotal = 0;
    $total_qty_sum = 0;
@endphp

@once
@push('css')
<style>
/* =========================================================
   NEW REDESIGNED PURCHASE DETAILS MODAL
   ========================================================= */
.pur-modern-modal .modal-dialog {
    max-width: 1100px;
    margin: 1.75rem auto;
}

.pur-modern-modal .modal-content {
    border-radius: 20px !important;
    border: 1px solid #e2e8f0 !important;
    background: #ffffff !important;
    box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.22), 0 0 0 1px rgba(15, 23, 42, 0.05) !important;
    overflow: hidden;
}

/* Header */
.pur-modern-modal .pur-modal-header {
    padding: 18px 24px;
    background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
    border-bottom: 1px solid #e2e8f0;
    position: relative;
}
.pur-modern-modal .pur-header-accent {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #0d9488 0%, #059669 50%, #10b981 100%);
}
.pur-modern-modal .pur-header-icon-box {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: linear-gradient(135deg, #0d9488 0%, #059669 100%);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    box-shadow: 0 4px 12px rgba(13, 148, 136, 0.28);
    flex-shrink: 0;
}
.pur-modern-modal .pur-modal-title {
    font-size: 1.2rem;
    font-weight: 800;
    color: #0f172a;
    letter-spacing: -0.3px;
    margin-bottom: 0;
    display: inline-block;
}
.pur-modern-modal .pur-status-pill {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 9999px;
    font-size: 12px;
    font-weight: 700;
    line-height: 1.4;
}
.pur-modern-modal .pur-status-paid {
    background: #ecfdf5;
    color: #059669;
    border: 1px solid #a7f3d0;
}
.pur-modern-modal .pur-status-due {
    background: #fffbeb;
    color: #d97706;
    border: 1px solid #fde68a;
}
.pur-modern-modal .pur-status-returned {
    background: #fef2f2;
    color: #dc2626;
    border: 1px solid #fecaca;
}
.pur-modern-modal .pur-status-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    margin-right: 6px;
    display: inline-block;
}
.pur-status-paid .pur-status-dot { background-color: #10b981; }
.pur-status-due .pur-status-dot { background-color: #f59e0b; }
.pur-status-returned .pur-status-dot { background-color: #ef4444; }

.pur-modern-modal .pur-close-btn {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #64748b;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    cursor: pointer;
    transition: all 0.2s ease;
    padding: 0;
    line-height: 1;
}
.pur-modern-modal .pur-close-btn:hover {
    background: #f1f5f9;
    color: #0f172a;
    border-color: #94a3b8;
    transform: rotate(90deg);
}

/* KPI Metric Cards */
.pur-modern-modal .pur-kpi-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 14px 16px;
    height: 100%;
    position: relative;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.02);
    transition: all 0.25s ease;
}
.pur-modern-modal .pur-kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(0, 0, 0, 0.06);
}
.pur-modern-modal .pur-kpi-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 14px;
    right: 14px;
    height: 3px;
    border-radius: 0 0 4px 4px;
}
.pur-modern-modal .pur-kpi-total::before { background: #0d9488; }
.pur-modern-modal .pur-kpi-paid::before { background: #10b981; }
.pur-modern-modal .pur-kpi-due::before { background: #64748b; }
.pur-modern-modal .pur-kpi-due.is-due::before { background: #ef4444; }
.pur-modern-modal .pur-kpi-items::before { background: #3b82f6; }

.pur-modern-modal .pur-kpi-icon {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    margin-bottom: 8px;
}
.pur-modern-modal .pur-kpi-total .pur-kpi-icon { background: #f0fdfa; color: #0d9488; }
.pur-modern-modal .pur-kpi-paid .pur-kpi-icon { background: #ecfdf5; color: #059669; }
.pur-modern-modal .pur-kpi-due .pur-kpi-icon { background: #f8fafc; color: #64748b; }
.pur-modern-modal .pur-kpi-due.is-due .pur-kpi-icon { background: #fef2f2; color: #dc2626; }
.pur-modern-modal .pur-kpi-items .pur-kpi-icon { background: #eff6ff; color: #2563eb; }

.pur-modern-modal .pur-kpi-label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: #64748b;
    margin-bottom: 2px;
}
.pur-modern-modal .pur-kpi-value {
    font-size: 1.25rem;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.2;
}
.pur-modern-modal .pur-kpi-sub {
    font-size: 11px;
    font-weight: 600;
    color: #64748b;
    margin-top: 4px;
}

/* Bento Info Cards */
.pur-modern-modal .pur-bento-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    overflow: hidden;
    height: 100%;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.02);
}
.pur-modern-modal .pur-bento-header {
    padding: 11px 16px;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
}
.pur-modern-modal .pur-bento-title {
    font-size: 13px;
    font-weight: 700;
    color: #334155;
    letter-spacing: -0.2px;
}
.pur-modern-modal .pur-bento-icon-box {
    width: 28px;
    height: 28px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    margin-right: 8px;
}
.pur-modern-modal .pur-bento-body {
    padding: 14px 16px;
}
.pur-modern-modal .pur-avatar-circle {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: linear-gradient(135deg, #0d9488 0%, #059669 100%);
    color: #ffffff;
    font-size: 18px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    box-shadow: 0 4px 10px rgba(13, 148, 136, 0.25);
}
.pur-modern-modal .pur-supplier-name {
    font-size: 15px;
    font-weight: 700;
    color: #0f172a;
}
.pur-modern-modal .pur-supplier-phone a {
    font-size: 13px;
    font-weight: 600;
    color: #0d9488;
    transition: color 0.2s;
}
.pur-modern-modal .pur-supplier-phone a:hover {
    color: #047857;
    text-decoration: underline;
}
.pur-modern-modal .pur-info-label {
    font-size: 10.5px;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: block;
    margin-bottom: 2px;
}
.pur-modern-modal .pur-info-val {
    font-size: 13px;
    font-weight: 600;
    color: #1e293b;
}

/* Modern Items Table Overrides */
.pur-modern-modal .pur-table-wrap {
    overflow-x: auto;
    border: none;
}
.pur-modern-modal table.pur-modern-table {
    width: 100%;
    border-collapse: separate !important;
    border-spacing: 0 !important;
    border: none !important;
    margin-bottom: 0;
}
.pur-modern-modal table.pur-modern-table thead th {
    background: #f8fafc !important;
    color: #475569 !important;
    font-size: 11px !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.6px !important;
    padding: 10px 12px !important;
    border: none !important;
    border-top: 1px solid #e2e8f0 !important;
    border-bottom: 2px solid #e2e8f0 !important;
    white-space: nowrap;
    text-align: left;
}
.pur-modern-modal table.pur-modern-table tbody td {
    padding: 10px 12px !important;
    font-size: 13px !important;
    color: #1e293b !important;
    vertical-align: middle !important;
    border: none !important;
    border-bottom: 1px solid #f1f5f9 !important;
    background: transparent !important;
    text-align: left;
}
.pur-modern-modal table.pur-modern-table tbody tr:hover td {
    background: #f8fafc !important;
}
.pur-modern-modal table.pur-modern-table tfoot td {
    padding: 10px 12px !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    background: #f8fafc !important;
    border-top: 2px solid #e2e8f0 !important;
    border-bottom: none !important;
    color: #0f172a !important;
}
.pur-modern-modal .pur-qty-badge {
    display: inline-block;
    padding: 3px 8px;
    background: #f1f5f9;
    color: #334155;
    border-radius: 6px;
    font-weight: 700;
    font-size: 12px;
    border: 1px solid #e2e8f0;
}

/* Modal Footer */
.pur-modern-modal .pur-modal-footer {
    padding: 14px 24px;
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
}
.pur-modern-modal .pur-audit-tag {
    font-size: 12px;
    color: #64748b;
    display: inline-flex;
    align-items: center;
}
.pur-modern-modal .pur-btn-print {
    background: linear-gradient(135deg, #0d9488 0%, #059669 100%);
    color: #ffffff !important;
    font-weight: 700;
    font-size: 13px;
    padding: 7px 16px;
    border-radius: 10px;
    border: none;
    box-shadow: 0 4px 10px rgba(13, 148, 136, 0.25);
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    text-decoration: none;
}
.pur-modern-modal .pur-btn-print:hover {
    box-shadow: 0 6px 15px rgba(13, 148, 136, 0.35);
    transform: translateY(-1px);
    color: #ffffff !important;
}
.pur-modern-modal .pur-btn-close {
    background: #ffffff;
    color: #475569 !important;
    border: 1px solid #cbd5e1;
    font-weight: 600;
    font-size: 13px;
    padding: 7px 16px;
    border-radius: 10px;
    transition: all 0.2s ease;
}
.pur-modern-modal .pur-btn-close:hover {
    background: #f1f5f9;
    color: #0f172a !important;
    border-color: #94a3b8;
}

@media (max-width: 768px) {
    .pur-modern-modal .modal-dialog {
        margin: 8px auto !important;
        max-width: calc(100vw - 16px) !important;
        width: 100% !important;
    }
    .pur-modern-modal .pur-modal-header {
        padding: 14px 16px !important;
    }
    .pur-modern-modal .pur-kpi-card {
        padding: 10px 12px !important;
    }
    .pur-modern-modal .pur-kpi-value {
        font-size: 1.1rem !important;
    }
    .pur-modern-modal .pur-modal-footer {
        padding: 12px 16px !important;
        flex-direction: column !important;
        align-items: stretch !important;
    }
    .pur-modern-modal .pur-modal-footer > div {
        width: 100% !important;
        justify-content: space-between !important;
    }
    .pur-modern-modal .pur-btn-print,
    .pur-modern-modal .pur-btn-close {
        flex: 1 !important;
        justify-content: center !important;
        text-align: center !important;
    }
}

/* =========================================================
   DARK THEME SUPPORT
   ========================================================= */
body.dark-theme .pur-modern-modal .modal-content,
.dark-theme .pur-modern-modal .modal-content {
    background: #0f172a !important;
    border-color: #334155 !important;
    color: #f1f5f9 !important;
}
body.dark-theme .pur-modern-modal .pur-modal-header,
.dark-theme .pur-modern-modal .pur-modal-header {
    background: #1e293b !important;
    border-bottom-color: #334155 !important;
}
body.dark-theme .pur-modern-modal .pur-modal-title,
.dark-theme .pur-modern-modal .pur-modal-title {
    color: #f8fafc !important;
}
body.dark-theme .pur-modern-modal .pur-close-btn,
.dark-theme .pur-modern-modal .pur-close-btn {
    background: #334155 !important;
    border-color: #475569 !important;
    color: #cbd5e1 !important;
}
body.dark-theme .pur-modern-modal .pur-close-btn:hover,
.dark-theme .pur-modern-modal .pur-close-btn:hover {
    background: #475569 !important;
    color: #ffffff !important;
}
body.dark-theme .pur-modern-modal .pur-kpi-card,
.dark-theme .pur-modern-modal .pur-kpi-card {
    background: #1e293b !important;
    border-color: #334155 !important;
}
body.dark-theme .pur-modern-modal .pur-kpi-value,
.dark-theme .pur-modern-modal .pur-kpi-value {
    color: #f8fafc !important;
}
body.dark-theme .pur-modern-modal .pur-kpi-label,
.dark-theme .pur-modern-modal .pur-kpi-label,
body.dark-theme .pur-modern-modal .pur-kpi-sub,
.dark-theme .pur-modern-modal .pur-kpi-sub {
    color: #94a3b8 !important;
}
body.dark-theme .pur-modern-modal .pur-bento-card,
.dark-theme .pur-modern-modal .pur-bento-card {
    background: #1e293b !important;
    border-color: #334155 !important;
}
body.dark-theme .pur-modern-modal .pur-bento-header,
.dark-theme .pur-modern-modal .pur-bento-header {
    background: #0f172a !important;
    border-bottom-color: #334155 !important;
}
body.dark-theme .pur-modern-modal .pur-bento-title,
.dark-theme .pur-modern-modal .pur-bento-title {
    color: #e2e8f0 !important;
}
body.dark-theme .pur-modern-modal .pur-supplier-name,
.dark-theme .pur-modern-modal .pur-supplier-name {
    color: #f8fafc !important;
}
body.dark-theme .pur-modern-modal .pur-info-val,
.dark-theme .pur-modern-modal .pur-info-val {
    color: #f1f5f9 !important;
}
body.dark-theme .pur-modern-modal .pur-info-label,
.dark-theme .pur-modern-modal .pur-info-label {
    color: #94a3b8 !important;
}
body.dark-theme .pur-modern-modal table.pur-modern-table thead th,
.dark-theme .pur-modern-modal table.pur-modern-table thead th {
    background: #0f172a !important;
    color: #94a3b8 !important;
    border-top-color: #334155 !important;
    border-bottom-color: #334155 !important;
}
body.dark-theme .pur-modern-modal table.pur-modern-table tbody td,
.dark-theme .pur-modern-modal table.pur-modern-table tbody td {
    color: #f1f5f9 !important;
    border-bottom-color: #334155 !important;
}
body.dark-theme .pur-modern-modal table.pur-modern-table tbody tr:hover td,
.dark-theme .pur-modern-modal table.pur-modern-table tbody tr:hover td {
    background: #1e293b !important;
}
body.dark-theme .pur-modern-modal table.pur-modern-table tfoot td,
.dark-theme .pur-modern-modal table.pur-modern-table tfoot td {
    background: #0f172a !important;
    color: #f8fafc !important;
    border-top-color: #334155 !important;
}
body.dark-theme .pur-modern-modal .pur-qty-badge,
.dark-theme .pur-modern-modal .pur-qty-badge {
    background: #0f172a !important;
    color: #e2e8f0 !important;
    border-color: #334155 !important;
}
body.dark-theme .pur-modern-modal .pur-modal-footer,
.dark-theme .pur-modern-modal .pur-modal-footer {
    background: #1e293b !important;
    border-top-color: #334155 !important;
}
body.dark-theme .pur-modern-modal .pur-btn-close,
.dark-theme .pur-modern-modal .pur-btn-close {
    background: #334155 !important;
    color: #cbd5e1 !important;
    border-color: #475569 !important;
}
</style>
@endpush
@endonce

{{-- Modern Redesigned Purchase Details Modal --}}
<div class="modal fade pur-modern-modal" id="detailsModal-{{ $data->id }}" tabindex="-1" role="dialog" aria-labelledby="detailsModalLabel-{{ $data->id }}" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
            
            <!-- 1. Header Bar -->
            <div class="pur-modal-header">
                <div class="pur-header-accent"></div>
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center">
                        <div class="pur-header-icon-box mr-3">
                            <i class="feather icon-shopping-cart"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                                <h5 class="pur-modal-title mr-2" id="detailsModalLabel-{{ $data->id }}">
                                    {{ __('Purchase') }} #{{ $data->purchase_no }}
                                </h5>

                                <!-- Status Badge -->
                                @if ($data->status == 2)
                                    <span class="pur-status-pill pur-status-returned">
                                        <span class="pur-status-dot"></span> {{ __('Returned') }}
                                    </span>
                                @elseif ($data->status == 1 || $display_due <= 0)
                                    <span class="pur-status-pill pur-status-paid">
                                        <span class="pur-status-dot"></span> {{ __('Paid') }}
                                    </span>
                                @else
                                    <span class="pur-status-pill pur-status-due">
                                        <span class="pur-status-dot"></span> {{ __('Due') }}
                                    </span>
                                @endif
                            </div>

                            <div class="pur-meta-sub text-muted small d-flex align-items-center flex-wrap">
                                <span><i class="feather icon-calendar mr-1 text-teal"></i> {{ $data->date }}</span>
                                <span class="mx-2 text-slate-300">•</span>
                                <span><i class="feather icon-map-pin mr-1 text-teal"></i> {{ $data->branch?->name ?? 'Default Branch' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center">
                        <a href="{{ route('purchase.print', $data->id) }}" class="pur-btn-print mr-2" target="_blank">
                            <i class="feather icon-printer mr-1"></i> {{ __('Print') }}
                        </a>
                        <button type="button" class="pur-close-btn" data-dismiss="modal" aria-label="Close" title="{{ __('Close') }}">
                            <i class="feather icon-x"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- 2. Modal Body -->
            <div class="modal-body p-3 p-md-4">
                
                <!-- Financial KPI Summary Cards Strip -->
                <div class="row g-2 mb-3">
                    <!-- Grand Total Card -->
                    <div class="col-6 col-lg-3 mb-2">
                        <div class="pur-kpi-card pur-kpi-total">
                            <div class="pur-kpi-icon">
                                <i class="feather icon-credit-card"></i>
                            </div>
                            <div class="pur-kpi-label">{{ __('Grand Total') }}</div>
                            <div class="pur-kpi-value text-teal" style="color: #0d9488;">৳{{ number_format($display_total, 2) }}</div>
                            <div class="pur-kpi-sub d-flex justify-content-between">
                                <span>Sub: ৳{{ number_format($data->estimated_amount, 2) }}</span>
                                @if($data->discount_amount > 0)
                                    <span class="text-danger">-৳{{ number_format($data->discount_amount, 2) }}</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Total Paid Card -->
                    <div class="col-6 col-lg-3 mb-2">
                        <div class="pur-kpi-card pur-kpi-paid">
                            <div class="pur-kpi-icon">
                                <i class="feather icon-check-circle"></i>
                            </div>
                            <div class="pur-kpi-label">{{ __('Total Paid') }}</div>
                            <div class="pur-kpi-value text-success">৳{{ number_format($display_paid, 2) }}</div>
                            <div class="pur-kpi-sub text-success">
                                <i class="feather icon-shield mr-1"></i> {{ $display_due <= 0 ? __('Paid in Full') : __('Partial Paid') }}
                            </div>
                        </div>
                    </div>

                    <!-- Total Due Card -->
                    <div class="col-6 col-lg-3 mb-2">
                        <div class="pur-kpi-card pur-kpi-due {{ $display_due > 0 ? 'is-due' : '' }}">
                            <div class="pur-kpi-icon">
                                <i class="feather {{ $display_due > 0 ? 'icon-alert-triangle' : 'icon-check' }}"></i>
                            </div>
                            <div class="pur-kpi-label">{{ __('Total Due') }}</div>
                            <div class="pur-kpi-value {{ $display_due > 0 ? 'text-danger' : 'text-muted' }}">
                                ৳{{ number_format($display_due, 2) }}
                            </div>
                            <div class="pur-kpi-sub {{ $display_due > 0 ? 'text-danger font-weight-bold' : '' }}">
                                {{ $display_due > 0 ? __('Payment Pending') : __('Zero Due (Cleared)') }}
                            </div>
                        </div>
                    </div>

                    <!-- Total Items Card -->
                    <div class="col-6 col-lg-3 mb-2">
                        <div class="pur-kpi-card pur-kpi-items">
                            <div class="pur-kpi-icon">
                                <i class="feather icon-package"></i>
                            </div>
                            <div class="pur-kpi-label">{{ __('Purchased Items') }}</div>
                            <div class="pur-kpi-value text-primary">
                                {{ count($purchase_items) }} {{ count($purchase_items) > 1 ? __('Items') : __('Item') }}
                            </div>
                            <div class="pur-kpi-sub text-primary">
                                <i class="feather icon-layers mr-1"></i> {{ __('Stock Inward') }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bento Info Cards: Supplier Profile & Purchase Meta -->
                <div class="row g-2 mb-3">
                    <!-- Left Bento: Supplier Profile -->
                    <div class="col-lg-6 mb-2">
                        <div class="pur-bento-card">
                            <div class="pur-bento-header d-flex align-items-center">
                                <div class="pur-bento-icon-box bg-light text-teal" style="color: #0d9488;">
                                    <i class="feather icon-truck"></i>
                                </div>
                                <h6 class="pur-bento-title mb-0">{{ __('Supplier Details') }}</h6>
                            </div>
                            <div class="pur-bento-body">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="pur-avatar-circle">
                                        {{ strtoupper(substr($data->supplier?->name ?? 'S', 0, 1)) }}
                                    </div>
                                    <div class="ml-3">
                                        <div class="pur-supplier-name">{{ $data->supplier?->name ?? __('Unknown Supplier') }}</div>
                                        <div class="pur-supplier-phone">
                                            @if(!empty($data->supplier?->phone))
                                                <a href="tel:{{ $data->supplier->phone }}">
                                                    <i class="feather icon-phone-call mr-1"></i> {{ $data->supplier->phone }}
                                                </a>
                                            @else
                                                <span class="text-muted small">{{ __('No phone number') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="row g-2 pt-2 border-top">
                                    <div class="col-6">
                                        <span class="pur-info-label">{{ __('Branch / Warehouse') }}</span>
                                        <div class="pur-info-val">{{ $data->branch?->name ?? 'Default Branch' }}</div>
                                    </div>
                                    <div class="col-6">
                                        <span class="pur-info-label">{{ __('Created By') }}</span>
                                        <div class="pur-info-val">
                                            <span class="badge badge-light border text-dark">
                                                {{ $data->user?->name ?? 'Admin' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Bento: Purchase & Tax Info -->
                    <div class="col-lg-6 mb-2">
                        <div class="pur-bento-card">
                            <div class="pur-bento-header d-flex align-items-center">
                                <div class="pur-bento-icon-box bg-light text-info">
                                    <i class="feather icon-file-text"></i>
                                </div>
                                <h6 class="pur-bento-title mb-0">{{ __('Purchase & Tax Info') }}</h6>
                            </div>
                            <div class="pur-bento-body">
                                <div class="row g-2">
                                    <div class="col-6 mb-2">
                                        <span class="pur-info-label">{{ __('Purchase Date') }}</span>
                                        <div class="pur-info-val font-weight-bold">{{ $data->date }}</div>
                                    </div>
                                    <div class="col-6 mb-2">
                                        <span class="pur-info-label">{{ __('Payment Status') }}</span>
                                        <div class="pur-info-val">
                                            @if ($data->status == 2)
                                                <span class="badge badge-danger">{{ __('Returned') }}</span>
                                            @elseif ($data->status == 1 || $display_due <= 0)
                                                <span class="badge badge-success">{{ __('Paid') }}</span>
                                            @else
                                                <span class="badge badge-warning">{{ __('Due') }}</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-6">
                                        <span class="pur-info-label">{{ __('Discount') }}</span>
                                        <div class="pur-info-val {{ $data->discount_amount > 0 ? 'text-danger font-weight-bold' : '' }}">
                                            ৳{{ number_format($data->discount_amount, 2) }} {{ str_contains($data->discount, '%') ? "({$data->discount})" : '' }}
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <span class="pur-info-label">{{ __('VAT / Tax') }}</span>
                                        <div class="pur-info-val">
                                            ৳{{ number_format($data->vat_amount, 2) }} {{ str_contains($data->vat, '%') ? "({$data->vat})" : '' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Items Purchased Card & Modern Table -->
                <div class="pur-bento-card mb-2">
                    <div class="pur-bento-header d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <div class="pur-bento-icon-box bg-light text-teal" style="color: #0d9488;">
                                <i class="feather icon-box"></i>
                            </div>
                            <h6 class="pur-bento-title mb-0">{{ __('Items Purchased') }}</h6>
                        </div>
                        <span class="badge badge-light border text-dark font-weight-bold px-2 py-1">
                            {{ count($purchase_items) }} {{ count($purchase_items) > 1 ? __('Items') : __('Item') }}
                        </span>
                    </div>

                    <div class="table-responsive pur-table-wrap">
                        <table class="table pur-modern-table mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 45px;">#</th>
                                    <th>{{ __('Item Name & Details') }}</th>
                                    <th class="text-center">{{ __('Qty') }}</th>
                                    <th class="text-right">{{ __('Unit Rate') }}</th>
                                    <th class="text-right">{{ __('Subtotal') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($purchase_items as $m_idx => $m_item)
                                    @php
                                        $product = $m_item->product ?? App\Models\Product::where('id', $m_item->product_id)->with('unit.related_unit')->first();
                                        if ($product?->unit?->related_unit == null) {
                                            $qty_str = $m_item->actual_main . ' ' . ($product?->unit?->name ?? 'pcs');
                                        } else {
                                            $sub_qty = $m_item->actual_sub == null ? 0 : $m_item->actual_sub;
                                            $qty_str = $m_item->actual_main . ' ' . ($product?->unit?->name ?? 'pcs') . ($sub_qty > 0 ? (' ' . $sub_qty . ' ' . $product->unit->related_unit->name) : '');
                                        }
                                        $total_items_subtotal += $m_item->subtotal;
                                        $total_qty_sum += $m_item->actual_main;
                                    @endphp
                                    <tr>
                                        <td class="text-center font-weight-bold text-muted">{{ $m_idx + 1 }}</td>
                                        <td>
                                            <div class="font-weight-bold text-dark">{{ $m_item->product?->name }}</div>
                                            
                                            <div class="d-flex flex-wrap gap-1 mt-1">
                                                @if ($m_item->product_variation_id != null)
                                                    <span class="badge badge-light border text-muted">
                                                        <i class="feather icon-tag mr-1"></i>{{ $m_item->product_variation?->size?->size }}-{{ $m_item->product_variation?->color?->color }}
                                                    </span>
                                                @endif
                                                @if ($m_item->is_return == 1)
                                                    <span class="badge badge-danger">
                                                        <i class="feather icon-corner-up-left mr-1"></i>{{ __('Return') }}
                                                    </span>
                                                @endif
                                                @if (!empty($m_item->imei))
                                                    <span class="badge badge-light border text-primary font-monospace">
                                                        IMEI: {{ str_replace(["\r\n", "\n", "\r"], ', ', $m_item->imei) }}
                                                    </span>
                                                @endif
                                                @if($m_item->warranty_value)
                                                    <span class="badge badge-light border text-warning">
                                                        <i class="feather icon-shield mr-1"></i>{{ $m_item->warranty_value }} {{ $m_item->warranty_unit }}
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="pur-qty-badge">
                                                {{ $qty_str }}
                                            </span>
                                        </td>
                                        <td class="text-right font-weight-bold">৳{{ number_format($m_item->rate, 2) }}</td>
                                        <td class="text-right font-weight-bold text-primary">৳{{ number_format($m_item->subtotal, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="2" class="text-right text-uppercase font-weight-bold">{{ __('Total') }}:</td>
                                    <td class="text-center font-weight-bold">{{ $total_qty_sum }} pcs</td>
                                    <td></td>
                                    <td class="text-right font-weight-bold text-primary">৳{{ number_format($total_items_subtotal, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

            </div>

            <!-- 3. Modal Footer -->
            <div class="pur-modal-footer">
                <div class="d-flex align-items-center flex-wrap gap-2 text-muted small">
                    <div class="pur-audit-tag mr-3">
                        <i class="feather icon-user mr-1 text-teal" style="color: #0d9488;"></i>
                        <span>{{ __('Created By') }}: <strong class="text-dark ml-1">{{ $data->user?->name ?? 'Admin' }}</strong></span>
                    </div>
                </div>

                <div class="d-flex align-items-center">
                    <button type="button" class="pur-btn-close mr-2" data-dismiss="modal">
                        {{ __('Close') }}
                    </button>
                    <a href="{{ route('purchase.print', $data->id) }}" class="pur-btn-print" target="_blank">
                        <i class="feather icon-printer mr-1.5"></i> {{ __('Print Purchase') }}
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>

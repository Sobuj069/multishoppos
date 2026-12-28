@php
    $raw_modal_items = App\Models\InvoiceItem::where('invoice_id', $data->id)
        ->with('product.unit.related_unit', 'product_variation.size', 'product_variation.color')
        ->get();
    $modal_items = $raw_modal_items->groupBy(function($item) {
        return $item->product_id . '_' . ($item->product_variation_id ?? 0);
    });
    $modal_total_profit = 0;
    $modal_total_sale_subtotal = 0;
    $modal_total_pur_subtotal = 0;
    $modal_total_qty_count = 0;

    $isEditedInvoice = ($data->is_edited == 1 || $data->is_edited == 2 || $data->edit_status == 'edited' || $data->edit_status == 'exchange' || ($data->bankTransactions && $data->bankTransactions->count() > 1));
    $firstTx = $data->bankTransactions ? $data->bankTransactions->where('pay_type', 'invpay')->first() : null;
    $origDate = $firstTx?->date ?? date('Y-m-d', strtotime($data->created_at));
    $origPaid = (float)($firstTx?->amount ?? 0);
    $addedPaid = (float)($data->bankTransactions ? $data->bankTransactions->where('pay_type', 'invpay_edit')->sum('amount') : 0);
    $origAmt = max(0, (float)$data->total_amount - $addedPaid);
    $totalQtyCount = $raw_modal_items->sum('actual_main');
    $origQtyCount = max(1, $totalQtyCount - ($addedPaid > 0 ? 1 : 0));
@endphp

@once
@push('css')
<style>
/* =========================================================
   NEW REDESIGNED SAAS-GRADE INVOICE DETAILS MODAL
   ========================================================= */
.inv-modern-modal .modal-dialog {
    max-width: 1100px;
    margin: 1.75rem auto;
}

.inv-modern-modal .modal-content {
    border-radius: 20px !important;
    border: 1px solid #e2e8f0 !important;
    background: #ffffff !important;
    box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.22), 0 0 0 1px rgba(15, 23, 42, 0.05) !important;
    overflow: hidden;
}

/* Header */
.inv-modern-modal .inv-modal-header {
    padding: 18px 24px;
    background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
    border-bottom: 1px solid #e2e8f0;
    position: relative;
}
.inv-modern-modal .inv-header-accent {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #2563eb 0%, #4f46e5 50%, #7c3aed 100%);
}
.inv-modern-modal .inv-header-icon-box {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.28);
    flex-shrink: 0;
}
.inv-modern-modal .inv-modal-title {
    font-size: 1.2rem;
    font-weight: 800;
    color: #0f172a;
    letter-spacing: -0.3px;
    margin-bottom: 0;
    display: inline-block;
}
.inv-modern-modal .inv-status-pill {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 9999px;
    font-size: 12px;
    font-weight: 700;
    line-height: 1.4;
}
.inv-modern-modal .inv-status-paid {
    background: #ecfdf5;
    color: #059669;
    border: 1px solid #a7f3d0;
}
.inv-modern-modal .inv-status-due {
    background: #fffbeb;
    color: #d97706;
    border: 1px solid #fde68a;
}
.inv-modern-modal .inv-status-returned {
    background: #fef2f2;
    color: #dc2626;
    border: 1px solid #fecaca;
}
.inv-modern-modal .inv-status-edited {
    background: #f0f9ff;
    color: #0284c7;
    border: 1px solid #bae6fd;
}
.inv-modern-modal .inv-status-exchange {
    background: #f5f3ff;
    color: #7c3aed;
    border: 1px solid #ddd6fe;
}
.inv-modern-modal .inv-status-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    margin-right: 6px;
    display: inline-block;
}
.inv-status-paid .inv-status-dot { background-color: #10b981; }
.inv-status-due .inv-status-dot { background-color: #f59e0b; }
.inv-status-returned .inv-status-dot { background-color: #ef4444; }

.inv-modern-modal .inv-badge-outlet {
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #cbd5e1;
    display: inline-flex;
    align-items: center;
    padding: 3px 9px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.inv-modern-modal .inv-badge-online {
    background: #e0f2fe;
    color: #0369a1;
    border: 1px solid #7dd3fc;
    display: inline-flex;
    align-items: center;
    padding: 3px 9px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.inv-modern-modal .inv-close-btn {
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
.inv-modern-modal .inv-close-btn:hover {
    background: #f1f5f9;
    color: #0f172a;
    border-color: #94a3b8;
    transform: rotate(90deg);
}

/* KPI Metric Cards */
.inv-modern-modal .inv-kpi-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 14px 16px;
    height: 100%;
    position: relative;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.02);
    transition: all 0.25s ease;
}
.inv-modern-modal .inv-kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(0, 0, 0, 0.06);
}
.inv-modern-modal .inv-kpi-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 14px;
    right: 14px;
    height: 3px;
    border-radius: 0 0 4px 4px;
}
.inv-modern-modal .inv-kpi-total::before { background: #3b82f6; }
.inv-modern-modal .inv-kpi-paid::before { background: #10b981; }
.inv-modern-modal .inv-kpi-due::before { background: #64748b; }
.inv-modern-modal .inv-kpi-due.is-due::before { background: #ef4444; }
.inv-modern-modal .inv-kpi-profit::before { background: #0d9488; }

.inv-modern-modal .inv-kpi-icon {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    margin-bottom: 8px;
}
.inv-modern-modal .inv-kpi-total .inv-kpi-icon { background: #eff6ff; color: #2563eb; }
.inv-modern-modal .inv-kpi-paid .inv-kpi-icon { background: #ecfdf5; color: #059669; }
.inv-modern-modal .inv-kpi-due .inv-kpi-icon { background: #f8fafc; color: #64748b; }
.inv-modern-modal .inv-kpi-due.is-due .inv-kpi-icon { background: #fef2f2; color: #dc2626; }
.inv-modern-modal .inv-kpi-profit .inv-kpi-icon { background: #f0fdfa; color: #0d9488; }

.inv-modern-modal .inv-kpi-label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: #64748b;
    margin-bottom: 2px;
}
.inv-modern-modal .inv-kpi-value {
    font-size: 1.25rem;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.2;
}
.inv-modern-modal .inv-kpi-sub {
    font-size: 11px;
    font-weight: 600;
    color: #64748b;
    margin-top: 4px;
}

/* Bento Info Cards */
.inv-modern-modal .inv-bento-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    overflow: hidden;
    height: 100%;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.02);
}
.inv-modern-modal .inv-bento-header {
    padding: 11px 16px;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
}
.inv-modern-modal .inv-bento-title {
    font-size: 13px;
    font-weight: 700;
    color: #334155;
    letter-spacing: -0.2px;
}
.inv-modern-modal .inv-bento-icon-box {
    width: 28px;
    height: 28px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    margin-right: 8px;
}
.inv-modern-modal .inv-bento-body {
    padding: 14px 16px;
}
.inv-modern-modal .inv-avatar-circle {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
    color: #ffffff;
    font-size: 18px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    box-shadow: 0 4px 10px rgba(79, 70, 229, 0.25);
}
.inv-modern-modal .inv-customer-name {
    font-size: 15px;
    font-weight: 700;
    color: #0f172a;
}
.inv-modern-modal .inv-customer-phone a {
    font-size: 13px;
    font-weight: 600;
    color: #2563eb;
    transition: color 0.2s;
}
.inv-modern-modal .inv-customer-phone a:hover {
    color: #1d4ed8;
    text-decoration: underline;
}
.inv-modern-modal .inv-info-label {
    font-size: 10.5px;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: block;
    margin-bottom: 2px;
}
.inv-modern-modal .inv-info-val {
    font-size: 13px;
    font-weight: 600;
    color: #1e293b;
}
.inv-modern-modal .inv-source-link {
    display: inline-block;
    max-width: 100%;
    text-overflow: ellipsis;
    overflow: hidden;
    white-space: nowrap;
    color: #2563eb;
    font-weight: 600;
    text-decoration: none;
}
.inv-modern-modal .inv-source-link:hover {
    text-decoration: underline;
}

/* Modern Items Table Overrides */
.inv-modern-modal .inv-table-wrap {
    overflow-x: auto;
    border: none;
}
.inv-modern-modal table.inv-modern-table {
    width: 100%;
    border-collapse: separate !important;
    border-spacing: 0 !important;
    border: none !important;
    margin-bottom: 0;
}
.inv-modern-modal table.inv-modern-table thead th {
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
.inv-modern-modal table.inv-modern-table tbody td {
    padding: 10px 12px !important;
    font-size: 13px !important;
    color: #1e293b !important;
    vertical-align: middle !important;
    border: none !important;
    border-bottom: 1px solid #f1f5f9 !important;
    background: transparent !important;
    text-align: left;
}
.inv-modern-modal table.inv-modern-table tbody tr:hover td {
    background: #f8fafc !important;
}
.inv-modern-modal table.inv-modern-table tfoot td {
    padding: 10px 12px !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    background: #f8fafc !important;
    border-top: 2px solid #e2e8f0 !important;
    border-bottom: none !important;
    color: #0f172a !important;
}
.inv-modern-modal .inv-qty-badge {
    display: inline-block;
    padding: 3px 8px;
    background: #f1f5f9;
    color: #334155;
    border-radius: 6px;
    font-weight: 700;
    font-size: 12px;
    border: 1px solid #e2e8f0;
}
.inv-modern-modal .inv-profit-badge {
    display: inline-block;
    padding: 3px 8px;
    background: #ecfdf5;
    color: #059669;
    border-radius: 6px;
    font-weight: 700;
    font-size: 12px;
    border: 1px solid #a7f3d0;
}

/* Modal Footer */
.inv-modern-modal .inv-modal-footer {
    padding: 14px 24px;
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
}
.inv-modern-modal .inv-audit-tag {
    font-size: 12px;
    color: #64748b;
    display: inline-flex;
    align-items: center;
}
.inv-modern-modal .inv-btn-print {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: #ffffff !important;
    font-weight: 700;
    font-size: 13px;
    padding: 7px 16px;
    border-radius: 10px;
    border: none;
    box-shadow: 0 4px 10px rgba(16, 185, 129, 0.25);
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    text-decoration: none;
}
.inv-modern-modal .inv-btn-print:hover {
    box-shadow: 0 6px 15px rgba(16, 185, 129, 0.35);
    transform: translateY(-1px);
    color: #ffffff !important;
}
.inv-modern-modal .inv-btn-close {
    background: #ffffff;
    color: #475569 !important;
    border: 1px solid #cbd5e1;
    font-weight: 600;
    font-size: 13px;
    padding: 7px 16px;
    border-radius: 10px;
    transition: all 0.2s ease;
}
.inv-modern-modal .inv-btn-close:hover {
    background: #f1f5f9;
    color: #0f172a !important;
    border-color: #94a3b8;
}

@media (max-width: 768px) {
    .inv-modern-modal .modal-dialog {
        margin: 8px auto !important;
        max-width: calc(100vw - 16px) !important;
        width: 100% !important;
    }
    .inv-modern-modal .inv-modal-header {
        padding: 14px 16px !important;
    }
    .inv-modern-modal .inv-kpi-card {
        padding: 10px 12px !important;
    }
    .inv-modern-modal .inv-kpi-value {
        font-size: 1.1rem !important;
    }
    .inv-modern-modal .inv-modal-footer {
        padding: 12px 16px !important;
        flex-direction: column !important;
        align-items: stretch !important;
    }
    .inv-modern-modal .inv-modal-footer > div {
        width: 100% !important;
        justify-content: space-between !important;
    }
    .inv-modern-modal .inv-btn-print,
    .inv-modern-modal .inv-btn-close {
        flex: 1 !important;
        justify-content: center !important;
        text-align: center !important;
    }
}

/* =========================================================
   DARK THEME SUPPORT
   ========================================================= */
body.dark-theme .inv-modern-modal .modal-content,
.dark-theme .inv-modern-modal .modal-content {
    background: #0f172a !important;
    border-color: #334155 !important;
    color: #f1f5f9 !important;
}
body.dark-theme .inv-modern-modal .inv-modal-header,
.dark-theme .inv-modern-modal .inv-modal-header {
    background: #1e293b !important;
    border-bottom-color: #334155 !important;
}
body.dark-theme .inv-modern-modal .inv-modal-title,
.dark-theme .inv-modern-modal .inv-modal-title {
    color: #f8fafc !important;
}
body.dark-theme .inv-modern-modal .inv-close-btn,
.dark-theme .inv-modern-modal .inv-close-btn {
    background: #334155 !important;
    border-color: #475569 !important;
    color: #cbd5e1 !important;
}
body.dark-theme .inv-modern-modal .inv-close-btn:hover,
.dark-theme .inv-modern-modal .inv-close-btn:hover {
    background: #475569 !important;
    color: #ffffff !important;
}
body.dark-theme .inv-modern-modal .inv-kpi-card,
.dark-theme .inv-modern-modal .inv-kpi-card {
    background: #1e293b !important;
    border-color: #334155 !important;
}
body.dark-theme .inv-modern-modal .inv-kpi-value,
.dark-theme .inv-modern-modal .inv-kpi-value {
    color: #f8fafc !important;
}
body.dark-theme .inv-modern-modal .inv-kpi-label,
.dark-theme .inv-modern-modal .inv-kpi-label,
body.dark-theme .inv-modern-modal .inv-kpi-sub,
.dark-theme .inv-modern-modal .inv-kpi-sub {
    color: #94a3b8 !important;
}
body.dark-theme .inv-modern-modal .inv-bento-card,
.dark-theme .inv-modern-modal .inv-bento-card {
    background: #1e293b !important;
    border-color: #334155 !important;
}
body.dark-theme .inv-modern-modal .inv-bento-header,
.dark-theme .inv-modern-modal .inv-bento-header {
    background: #0f172a !important;
    border-bottom-color: #334155 !important;
}
body.dark-theme .inv-modern-modal .inv-bento-title,
.dark-theme .inv-modern-modal .inv-bento-title {
    color: #e2e8f0 !important;
}
body.dark-theme .inv-modern-modal .inv-customer-name,
.dark-theme .inv-modern-modal .inv-customer-name {
    color: #f8fafc !important;
}
body.dark-theme .inv-modern-modal .inv-info-val,
.dark-theme .inv-modern-modal .inv-info-val {
    color: #f1f5f9 !important;
}
body.dark-theme .inv-modern-modal .inv-info-label,
.dark-theme .inv-modern-modal .inv-info-label {
    color: #94a3b8 !important;
}
body.dark-theme .inv-modern-modal table.inv-modern-table thead th,
.dark-theme .inv-modern-modal table.inv-modern-table thead th {
    background: #0f172a !important;
    color: #94a3b8 !important;
    border-top-color: #334155 !important;
    border-bottom-color: #334155 !important;
}
body.dark-theme .inv-modern-modal table.inv-modern-table tbody td,
.dark-theme .inv-modern-modal table.inv-modern-table tbody td {
    color: #f1f5f9 !important;
    border-bottom-color: #334155 !important;
}
body.dark-theme .inv-modern-modal table.inv-modern-table tbody tr:hover td,
.dark-theme .inv-modern-modal table.inv-modern-table tbody tr:hover td {
    background: #1e293b !important;
}
body.dark-theme .inv-modern-modal table.inv-modern-table tfoot td,
.dark-theme .inv-modern-modal table.inv-modern-table tfoot td {
    background: #0f172a !important;
    color: #f8fafc !important;
    border-top-color: #334155 !important;
}
body.dark-theme .inv-modern-modal .inv-qty-badge,
.dark-theme .inv-modern-modal .inv-qty-badge {
    background: #0f172a !important;
    color: #e2e8f0 !important;
    border-color: #334155 !important;
}
body.dark-theme .inv-modern-modal .inv-modal-footer,
.dark-theme .inv-modern-modal .inv-modal-footer {
    background: #1e293b !important;
    border-top-color: #334155 !important;
}
body.dark-theme .inv-modern-modal .inv-btn-close,
.dark-theme .inv-modern-modal .inv-btn-close {
    background: #334155 !important;
    color: #cbd5e1 !important;
    border-color: #475569 !important;
}
</style>
@endpush
@endonce

{{-- Modern Redesigned Invoice Details Modal --}}
<div class="modal fade inv-modern-modal" id="detailsModal-{{ $data->id }}" tabindex="-1" role="dialog" aria-labelledby="detailsModalLabel-{{ $data->id }}" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
            
            <!-- 1. Header Bar -->
            <div class="inv-modal-header">
                <div class="inv-header-accent"></div>
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center">
                        <div class="inv-header-icon-box mr-3">
                            <i class="feather icon-file-text"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                                <h5 class="inv-modal-title mr-2" id="detailsModalLabel-{{ $data->id }}">
                                    {{ __('Invoice') }} #{{ $data->invoice_no }}
                                </h5>

                                <!-- Status Badge -->
                                @if ($data->status == 0)
                                    <span class="inv-status-pill inv-status-due">
                                        <span class="inv-status-dot"></span> {{ __('Due') }}
                                    </span>
                                @elseif($data->status == 1)
                                    <span class="inv-status-pill inv-status-paid">
                                        <span class="inv-status-dot"></span> {{ __('Paid') }}
                                    </span>
                                @elseif($data->status == 2)
                                    <span class="inv-status-pill inv-status-returned">
                                        <span class="inv-status-dot"></span> {{ __('Returned') }}
                                    </span>
                                @endif

                                <!-- Edit / Exchange Badges -->
                                @if ($data->is_edited == 1 || $data->edit_status == 'edited')
                                    <span class="inv-status-pill inv-status-edited">
                                        <i class="feather icon-edit-2 mr-1"></i> {{ __('Edited') }}
                                    </span>
                                @elseif($data->is_edited == 2 || $data->edit_status == 'exchange')
                                    <span class="inv-status-pill inv-status-exchange">
                                        <i class="feather icon-repeat mr-1"></i> {{ __('Exchange') }}
                                    </span>
                                @endif

                                <!-- Sale Channel Badge -->
                                <span class="{{ strtolower($data->sale_type ?? '') == 'online' ? 'inv-badge-online' : 'inv-badge-outlet' }}">
                                    <i class="feather {{ strtolower($data->sale_type ?? '') == 'online' ? 'icon-globe' : 'icon-shopping-bag' }} mr-1"></i>
                                    {{ ucfirst($data->sale_type ?? 'Outlet') }}
                                </span>
                            </div>

                            <div class="inv-meta-sub text-muted small d-flex align-items-center flex-wrap">
                                <span><i class="feather icon-calendar mr-1 text-primary"></i> {{ $data->date }}</span>
                                <span class="mx-2 text-slate-300">•</span>
                                <span><i class="feather icon-map-pin mr-1 text-primary"></i> {{ $data->branch?->name ?? 'Default Branch' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center">
                        <a href="{{ route('invoice.print', $data->id) }}" class="inv-btn-print mr-2" target="_blank">
                            <i class="feather icon-printer mr-1"></i> {{ __('Print') }}
                        </a>
                        <button type="button" class="inv-close-btn" data-dismiss="modal" aria-label="Close" title="{{ __('Close') }}">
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
                        <div class="inv-kpi-card inv-kpi-total">
                            <div class="inv-kpi-icon">
                                <i class="feather icon-credit-card"></i>
                            </div>
                            <div class="inv-kpi-label">{{ __('Grand Total') }}</div>
                            <div class="inv-kpi-value text-primary">৳{{ number_format($data->total_amount, 2) }}</div>
                            <div class="inv-kpi-sub d-flex justify-content-between">
                                <span>Sub: ৳{{ number_format($data->estimated_amount, 2) }}</span>
                                @if($data->discount_amount > 0)
                                    <span class="text-danger">-৳{{ number_format($data->discount_amount, 2) }}</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Total Paid Card -->
                    <div class="col-6 col-lg-3 mb-2">
                        <div class="inv-kpi-card inv-kpi-paid">
                            <div class="inv-kpi-icon">
                                <i class="feather icon-check-circle"></i>
                            </div>
                            <div class="inv-kpi-label">{{ __('Total Paid') }}</div>
                            <div class="inv-kpi-value text-success">৳{{ number_format($data->total_paid, 2) }}</div>
                            <div class="inv-kpi-sub text-success">
                                <i class="feather icon-shield mr-1"></i> {{ $data->total_due <= 0 ? __('Paid in Full') : __('Partial Paid') }}
                            </div>
                        </div>
                    </div>

                    <!-- Total Due Card -->
                    <div class="col-6 col-lg-3 mb-2">
                        <div class="inv-kpi-card inv-kpi-due {{ $data->total_due > 0 ? 'is-due' : '' }}">
                            <div class="inv-kpi-icon">
                                <i class="feather {{ $data->total_due > 0 ? 'icon-alert-triangle' : 'icon-check' }}"></i>
                            </div>
                            <div class="inv-kpi-label">{{ __('Total Due') }}</div>
                            <div class="inv-kpi-value {{ $data->total_due > 0 ? 'text-danger' : 'text-muted' }}">
                                ৳{{ number_format($data->total_due, 2) }}
                            </div>
                            <div class="inv-kpi-sub {{ $data->total_due > 0 ? 'text-danger font-weight-bold' : '' }}">
                                {{ $data->total_due > 0 ? __('Payment Pending') : __('Zero Due (Cleared)') }}
                            </div>
                        </div>
                    </div>

                    <!-- Profit Card -->
                    <div class="col-6 col-lg-3 mb-2">
                        <div class="inv-kpi-card inv-kpi-profit">
                            <div class="inv-kpi-icon">
                                <i class="feather icon-trending-up"></i>
                            </div>
                            <div class="inv-kpi-label">{{ __('Estimated Profit') }}</div>
                            @php
                                $calculated_profit = $modal_total_profit - $data->discount_amount;
                            @endphp
                            <div class="inv-kpi-value" style="color: #0d9488;">
                                ৳{{ number_format($calculated_profit, 2) }}
                            </div>
                            <div class="inv-kpi-sub" style="color: #0d9488;">
                                <i class="feather icon-bar-chart-2 mr-1"></i> {{ __('Net Margin') }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bento Info Cards: Customer Profile & Order Channel Info -->
                <div class="row g-2 mb-3">
                    <!-- Left Bento: Customer Profile -->
                    <div class="col-lg-6 mb-2">
                        <div class="inv-bento-card">
                            <div class="inv-bento-header d-flex align-items-center">
                                <div class="inv-bento-icon-box bg-light text-primary">
                                    <i class="feather icon-user"></i>
                                </div>
                                <h6 class="inv-bento-title mb-0">{{ __('Customer Details') }}</h6>
                            </div>
                            <div class="inv-bento-body">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="inv-avatar-circle">
                                        {{ strtoupper(substr($data->customer?->name ?? 'C', 0, 1)) }}
                                    </div>
                                    <div class="ml-3">
                                        <div class="inv-customer-name">{{ $data->customer?->name ?? __('Unknown Customer') }}</div>
                                        <div class="inv-customer-phone">
                                            @if(!empty($data->customer?->phone))
                                                <a href="tel:{{ $data->customer->phone }}">
                                                    <i class="feather icon-phone-call mr-1"></i> {{ $data->customer->phone }}
                                                </a>
                                            @else
                                                <span class="text-muted small">{{ __('No phone number') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="row g-2 pt-2 border-top">
                                    <div class="col-6">
                                        <span class="inv-info-label">{{ __('Branch / Outlet') }}</span>
                                        <div class="inv-info-val">{{ $data->branch?->name ?? 'Default Branch' }}</div>
                                    </div>
                                    <div class="col-6">
                                        <span class="inv-info-label">{{ __('Customer Type') }}</span>
                                        <div class="inv-info-val">
                                            <span class="badge badge-light border text-dark">
                                                {{ ($data->customer?->is_default ?? 0) == 1 ? __('Walk-in') : __('Registered') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Bento: Order & Channel Info -->
                    <div class="col-lg-6 mb-2">
                        <div class="inv-bento-card">
                            <div class="inv-bento-header d-flex align-items-center">
                                <div class="inv-bento-icon-box bg-light text-info">
                                    <i class="feather icon-info"></i>
                                </div>
                                <h6 class="inv-bento-title mb-0">{{ __('Order & Channel Info') }}</h6>
                            </div>
                            <div class="inv-bento-body">
                                <div class="row g-2">
                                    <div class="col-6 mb-2">
                                        <span class="inv-info-label">{{ __('Invoice Date') }}</span>
                                        <div class="inv-info-val font-weight-bold">{{ $data->date }}</div>
                                    </div>
                                    <div class="col-6 mb-2">
                                        <span class="inv-info-label">{{ __('Sale Channel') }}</span>
                                        <div class="inv-info-val">
                                            <span class="badge {{ strtolower($data->sale_type ?? '') == 'online' ? 'badge-primary' : 'badge-secondary' }}">
                                                {{ ucfirst($data->sale_type ?? 'Outlet') }}
                                            </span>
                                        </div>
                                    </div>

                                    @if(strtolower($data->sale_type ?? '') == 'online' || !empty($data->platform) || !empty($data->courier_type) || !empty($data->consignment_id))
                                        @if($data->platform)
                                            <div class="col-6 mb-2">
                                                <span class="inv-info-label">{{ __('Platform') }}</span>
                                                <div class="inv-info-val font-weight-bold text-primary">{{ $data->platform->name }}</div>
                                            </div>
                                        @endif
                                        @if(!empty($data->courier_type))
                                            <div class="col-6 mb-2">
                                                <span class="inv-info-label">{{ __('Courier Provider') }}</span>
                                                <div class="inv-info-val"><span class="badge badge-info">{{ $data->courier_type }}</span></div>
                                            </div>
                                        @endif
                                        @if(!empty($data->consignment_id))
                                            <div class="col-6 mb-2">
                                                <span class="inv-info-label">{{ __('Consignment ID') }}</span>
                                                <div class="inv-info-val">
                                                    <span class="badge badge-primary font-monospace">{{ $data->consignment_id }}</span>
                                                </div>
                                            </div>
                                        @endif
                                        @if(!empty($data->source_link))
                                            <div class="col-12 mb-2">
                                                <span class="inv-info-label">{{ __('Source Link') }}</span>
                                                <div class="inv-info-val text-truncate">
                                                    <a href="{{ $data->source_link }}" target="_blank" class="inv-source-link">
                                                        <i class="feather icon-external-link mr-1"></i> {{ $data->source_link }}
                                                    </a>
                                                </div>
                                            </div>
                                        @endif
                                    @endif

                                    <div class="col-6">
                                        <span class="inv-info-label">{{ __('Discount') }}</span>
                                        <div class="inv-info-val {{ $data->discount_amount > 0 ? 'text-danger font-weight-bold' : '' }}">
                                            ৳{{ number_format($data->discount_amount, 2) }} {{ str_contains($data->discount, '%') ? "({$data->discount})" : '' }}
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <span class="inv-info-label">{{ __('VAT / Tax') }}</span>
                                        <div class="inv-info-val">
                                            ৳{{ number_format($data->vat_amount, 2) }} {{ str_contains($data->vat, '%') ? "({$data->vat})" : '' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- If Edited / Exchange History Card -->
                @if ($isEditedInvoice)
                    <div class="mb-3 p-3 rounded-lg border shadow-sm" style="background: linear-gradient(135deg, #f0fdf4 0%, #eff6ff 100%); border-color: #bfdbfe !important;">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="font-weight-bold text-primary" style="font-size: 13px;">
                                <i class="feather icon-calendar mr-1"></i> {{ __('Invoice Edit & Date Breakdown') }}
                            </span>
                            @if ($data->is_edited == 2 || $data->edit_status == 'exchange')
                                <span class="badge badge-primary">{{ __('Exchange') }}</span>
                            @else
                                <span class="badge badge-info">{{ __('Edited') }}</span>
                            @endif
                        </div>
                        <div class="row">
                            <div class="col-12 col-sm-6 mb-2 mb-sm-0">
                                <div class="p-2.5 bg-white rounded border border-slate-200 h-100 shadow-sm">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted small font-weight-bold text-uppercase" style="letter-spacing: 0.5px;">{{ __('Initial Sale') }}</span>
                                        <span class="badge badge-light border text-dark font-weight-bold">{{ $origDate }}</span>
                                    </div>
                                    <div class="mt-2 text-dark font-weight-bold" style="font-size: 13px;">
                                        <span>{{ __('Qty') }}: <span class="text-primary">{{ $origQtyCount }} pcs</span></span>
                                        <span class="text-muted mx-1">|</span>
                                        <span>{{ __('Amount') }}: <span class="text-primary">৳{{ number_format($origAmt > 0 ? $origAmt : $origPaid, 2) }}</span></span>
                                    </div>
                                    <div class="small text-muted mt-1">
                                        {{ __('Paid on') }} {{ $origDate }}: <strong class="text-success">৳{{ number_format($origPaid, 2) }}</strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <div class="p-2.5 bg-white rounded border border-slate-200 h-100 shadow-sm">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-success small font-weight-bold text-uppercase" style="letter-spacing: 0.5px;">{{ __('After Edit') }}</span>
                                        <span class="badge badge-info font-weight-bold">{{ $data->date }}</span>
                                    </div>
                                    <div class="mt-2 text-dark font-weight-bold" style="font-size: 13px;">
                                        <span>{{ __('Total Qty') }}: <span class="text-success">{{ $totalQtyCount }} pcs</span></span>
                                        <span class="text-muted mx-1">|</span>
                                        <span>{{ __('Total Amount') }}: <span class="text-success">৳{{ number_format($data->total_amount, 2) }}</span></span>
                                    </div>
                                    <div class="small text-muted mt-1">
                                        {{ __('Added on') }} {{ $data->date }}: <strong class="text-success">৳{{ number_format($addedPaid, 2) }}</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- 3. Items Ordered Card & Modern Table -->
                <div class="inv-bento-card mb-2">
                    <div class="inv-bento-header d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <div class="inv-bento-icon-box bg-light text-success">
                                <i class="feather icon-package"></i>
                            </div>
                            <h6 class="inv-bento-title mb-0">{{ __('Items Ordered') }}</h6>
                        </div>
                        <span class="badge badge-light border text-dark font-weight-bold px-2 py-1">
                            {{ count($modal_items) }} {{ count($modal_items) > 1 ? __('Items') : __('Item') }}
                        </span>
                    </div>

                    <div class="table-responsive inv-table-wrap">
                        <table class="table inv-modern-table mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 45px;">#</th>
                                    <th>{{ __('Item Name & Details') }}</th>
                                    <th class="text-center">{{ __('Qty') }}</th>
                                    <th class="text-right">{{ __('Sale Rate') }}</th>
                                    <th class="text-right">{{ __('Purchase Rate') }}</th>
                                    <th class="text-center">{{ __('Discount') }}</th>
                                    <th class="text-right">{{ __('Sale Subtotal') }}</th>
                                    <th class="text-right">{{ __('Purchase Subtotal') }}</th>
                                    <th class="text-right">{{ __('Profit') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($modal_items as $m_idx => $m_group)
                                    @php
                                        $m_item = $m_group->first();
                                        $tot_main = $m_group->sum('actual_main');
                                        $tot_sub = $m_group->sum('actual_sub');
                                        $tot_subtotal = $m_group->sum('subtotal');
                                        $tot_pur_subtotal = $m_group->sum('pur_subtotal');
                                        $tot_inv_subtotal = $m_group->sum('inv_subtotal');
                                        $m_profit = $tot_inv_subtotal - $tot_pur_subtotal;
                                        $modal_total_profit += $m_profit;
                                        $modal_total_sale_subtotal += $tot_subtotal;
                                        $modal_total_pur_subtotal += $tot_pur_subtotal;
                                        $modal_total_qty_count += $tot_main;

                                        $rel_val = $m_item->product?->unit?->related_value ?? 1;
                                        $tot_qty_calc = $tot_main + ($tot_sub / ($rel_val ?: 1));
                                        $unit_pur_rate = $tot_qty_calc > 0 ? ($tot_pur_subtotal / $tot_qty_calc) : 0;
                                    @endphp
                                    <tr>
                                        <td class="text-center font-weight-bold text-muted">{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="font-weight-bold text-dark">{{ $m_item->product?->name }}</div>
                                            @if (!empty($m_item->new_details))
                                                <div class="mt-1"><span class="badge badge-warning text-dark font-weight-bold" style="font-size: 10.5px; background: #fef3c7; border: 1px solid #fcd34d;">🎁 {{ $m_item->new_details }}</span></div>
                                            @endif
                                            
                                            <div class="d-flex flex-wrap gap-1 mt-1">
                                                @if ($m_item->product_variation_id != null)
                                                    <span class="badge badge-light border text-muted">
                                                        <i class="feather icon-tag mr-1"></i>{{ $m_item->product_variation?->size?->size }}-{{ $m_item->product_variation?->color?->color }}
                                                    </span>
                                                @endif
                                                @if ($m_item->suppliers && $m_item->suppliers->isNotEmpty())
                                                    <span class="badge badge-light border text-muted">
                                                        <i class="feather icon-truck mr-1"></i>{{ $m_item->suppliers->pluck('name')->implode(', ') }}
                                                    </span>
                                                @endif
                                                @if ($m_item->is_return == 1)
                                                    <span class="badge badge-danger">
                                                        <i class="feather icon-corner-up-left mr-1"></i>{{ __('Return') }}
                                                    </span>
                                                @endif
                                                @if (!empty($m_item->imei))
                                                    <span class="badge badge-light border text-primary font-monospace">
                                                        IMEI: {{ str_replace(',', ', ', $m_item->imei) }}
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
                                            <span class="inv-qty-badge">
                                                @if ($m_item->product?->unit?->related_unit == null)
                                                    {{ $tot_main }} {{ $m_item->product?->unit?->name ?? 'pcs' }}
                                                @else
                                                    @if($tot_main == 0 && $tot_sub == 0)
                                                        0 {{ $m_item->product?->unit?->name }}
                                                    @else
                                                        @if($tot_main > 0) {{ $tot_main }} {{ $m_item->product?->unit?->name }} @endif
                                                        @if($tot_main > 0 && $tot_sub > 0) - @endif
                                                        @if($tot_sub > 0) {{ $tot_sub }} {{ $m_item->product?->unit?->related_unit?->name }} @endif
                                                    @endif
                                                @endif
                                            </span>
                                        </td>
                                        <td class="text-right font-weight-bold">৳{{ number_format($m_item->rate, 2) }}</td>
                                        <td class="text-right text-muted">৳{{ number_format($unit_pur_rate, 2) }}</td>
                                        <td class="text-center">{{ $m_item->product_discount ?: '—' }}</td>
                                        <td class="text-right font-weight-bold text-primary">৳{{ number_format($tot_subtotal, 2) }}</td>
                                        <td class="text-right text-muted">৳{{ number_format($tot_pur_subtotal, 2) }}</td>
                                        <td class="text-right">
                                            <span class="inv-profit-badge">
                                                +৳{{ number_format($m_profit, 2) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="2" class="text-right text-uppercase font-weight-bold">{{ __('Total') }}:</td>
                                    <td class="text-center font-weight-bold">{{ $modal_total_qty_count }} pcs</td>
                                    <td colspan="3"></td>
                                    <td class="text-right font-weight-bold text-primary">৳{{ number_format($modal_total_sale_subtotal, 2) }}</td>
                                    <td class="text-right font-weight-bold text-muted">৳{{ number_format($modal_total_pur_subtotal, 2) }}</td>
                                    <td class="text-right">
                                        <span class="inv-profit-badge" style="font-size: 13px;">
                                            +৳{{ number_format($modal_total_profit, 2) }}
                                        </span>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

            </div>

            <!-- 3. Modal Footer -->
            <div class="inv-modal-footer">
                <div class="d-flex align-items-center flex-wrap gap-2 text-muted small">
                    <div class="inv-audit-tag mr-3">
                        <i class="feather icon-user mr-1 text-primary"></i>
                        <span>{{ __('Created By') }}: <strong class="text-dark ml-1">{{ $data->user?->name ?? 'Admin' }}</strong></span>
                    </div>
                    @if($data->updatedBy)
                        <div class="inv-audit-tag">
                            <i class="feather icon-edit-3 mr-1 text-info"></i>
                            <span>{{ __('Updated By') }}: <strong class="text-dark ml-1">{{ $data->updatedBy->name }}</strong></span>
                        </div>
                    @endif
                </div>

                <div class="d-flex align-items-center flex-wrap gap-2">
                    @if((float)$data->total_due > 0 && is_ssl_enabled_for_branch($data->branch_id))
                        <a href="{{ route('payment.sslcommerz.checkout', $data->unique_id ?: $data->id) }}" class="btn btn-sm text-white font-weight-bold" style="background: linear-gradient(135deg, #e2136e 0%, #f7941d 100%); border-radius: 10px; padding: 7px 14px; box-shadow: 0 4px 10px rgba(226, 19, 110, 0.3); text-decoration: none;" target="_blank">
                            <i class="feather icon-credit-card mr-1"></i> {{ __('Pay Online (bKash/Nagad)') }}
                        </a>
                        <button type="button" class="btn btn-sm btn-outline-secondary" style="border-radius: 10px; font-weight: 600;" onclick="navigator.clipboard.writeText('{{ route('payment.sslcommerz.checkout', $data->unique_id ?: $data->id) }}'); if(typeof toastr !== 'undefined'){ toastr.success('Online Payment Link copied to clipboard!'); } else { alert('Online Payment Link copied to clipboard!'); }">
                            <i class="feather icon-copy mr-1"></i> {{ __('Copy Pay Link') }}
                        </button>
                    @endif
                    <button type="button" class="inv-btn-close mr-2" data-dismiss="modal">
                        {{ __('Close') }}
                    </button>
                    <a href="{{ route('invoice.print', ['id' => $data->id, 'design' => 'a4']) }}" class="inv-btn-print mr-2" target="_blank" style="background: #1e3a8a;">
                        <i class="feather icon-file-text mr-1.5"></i> {{ __('Print A4') }}
                    </a>
                    <a href="{{ route('invoice.print', ['id' => $data->id, 'design' => 'pos']) }}" class="inv-btn-print" target="_blank">
                        <i class="feather icon-printer mr-1.5"></i> {{ __('Print Slip') }}
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>

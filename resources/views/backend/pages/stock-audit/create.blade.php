@extends('backend.layouts.master')
@section('page-title', __('Stock Audit (স্টক অডিট)'))

@push('css')
<style>
    .audit-wrapper {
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
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4) !important;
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
    .pos-card-icon {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        color: #ffffff;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    /* Stat Cards */
    .stat-card-box {
        background: #ffffff;
        border: 1.5px solid #94a3b8;
        border-radius: 10px;
        padding: 12px 14px;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.2s ease;
        height: 100%;
    }
    .dark-theme .stat-card-box {
        background: #171338 !important;
        border-color: #334155 !important;
    }
    .stat-icon-wrapper {
        width: 42px;
        height: 42px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        font-weight: 800;
        flex-shrink: 0;
    }
    .stat-label-text {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        line-height: 1.2;
        margin-bottom: 3px;
        display: block;
    }
    .stat-number-val {
        font-size: 20px;
        font-weight: 900;
        line-height: 1;
        margin: 0;
    }

    /* Search Container */
    .scan-search-card {
        background: #ffffff;
        border: 1.5px solid #94a3b8;
        border-radius: 12px;
        padding: 14px 18px;
        box-shadow: 0 4px 16px -2px rgba(15, 23, 42, 0.06);
        margin-bottom: 20px;
    }
    .dark-theme .scan-search-card {
        background: #130f2e;
        border-color: #334155;
    }
    .scan-input-group {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #ffffff;
        border: 1.5px solid #94a3b8;
        border-radius: 10px;
        padding: 4px 14px;
        transition: all 0.2s ease;
    }
    .scan-input-group:focus-within {
        border-color: #0f172a;
        box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.15);
    }
    .dark-theme .scan-input-group {
        background: #171338;
        border-color: #475569;
    }
    .scan-icon-badge {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        background: #0f172a;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }
    .scan-input-field {
        border: none !important;
        background: transparent !important;
        box-shadow: none !important;
        font-size: 14.5px !important;
        font-weight: 700 !important;
        color: #0f172a !important;
        padding: 8px 0 !important;
        width: 100%;
    }
    .scan-input-field:focus {
        outline: none !important;
        box-shadow: none !important;
    }
    .dark-theme .scan-input-field {
        color: #ffffff !important;
    }
    .btn-add-scan {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #ffffff !important;
        font-weight: 800;
        font-size: 14px;
        padding: 10px 22px;
        border-radius: 8px;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 2px 6px rgba(16, 185, 129, 0.3);
    }
    .btn-add-scan:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
    }

    /* Table */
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
    .audit-table tbody tr:hover {
        background-color: #f8fafc;
    }
    .dark-theme .audit-table tbody tr:hover {
        background-color: #1e293b;
    }

    /* Status Badges */
    .badge-matched {
        background: #ecfdf5;
        color: #059669;
        border: 1.5px solid #6ee7b7;
        font-weight: 800;
        font-size: 11.5px;
        padding: 4px 8px;
        border-radius: 6px;
    }
    .badge-shortage {
        background: #fef2f2;
        color: #dc2626;
        border: 1.5px solid #fca5a5;
        font-weight: 800;
        font-size: 11.5px;
        padding: 4px 8px;
        border-radius: 6px;
    }
    .badge-surplus {
        background: #f0fdf4;
        color: #15803d;
        border: 1.5px solid #86efac;
        font-weight: 800;
        font-size: 11.5px;
        padding: 4px 8px;
        border-radius: 6px;
    }
    .btn-save-audit {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #ffffff !important;
        font-weight: 800;
        font-size: 14px;
        padding: 9px 24px;
        border-radius: 8px;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.35);
        transition: all 0.2s ease;
        cursor: pointer;
    }
    .btn-save-audit:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(16, 185, 129, 0.45);
    }
</style>
@endpush

@section('content')
<div class="audit-wrapper">
    <form action="{{ route('stock-audit.store') }}" method="POST" id="auditForm">
        @csrf
        
        {{-- Header & Meta Settings Card --}}
        <div class="pos-modern-card">
            <div class="pos-modern-card-header">
                <div class="d-flex align-items-center gap-2">
                    <span class="pos-card-icon"><i class="feather icon-check-circle"></i></span>
                    <div>
                        <h5 class="mb-0 font-weight-bold text-dark">{{ __('Stock Audit (স্টক অডিট)') }}</h5>
                        <small class="text-muted font-weight-bold">{{ __('Scan or search products to enter physical stock and compare with system stock') }}</small>
                    </div>
                </div>
                
                <div class="d-flex flex-wrap align-items-center gap-3">
                    @if($userBranchId == 1)
                    <div class="d-flex align-items-center gap-2">
                        <label class="mb-0 text-xs font-weight-bold text-dark text-uppercase">{{ __('Audit Branch') }}:</label>
                        <select name="branch_id" id="branchIdSelect" class="form-control form-control-sm font-weight-bold" style="border: 1.5px solid #94a3b8; border-radius: 6px; width: 140px;">
                            @foreach($branches as $b)
                                <option value="{{ $b->id }}" {{ $activeBranchId == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @else
                    <input type="hidden" name="branch_id" id="branchIdSelect" value="{{ $activeBranchId }}">
                    @endif

                    <div class="d-flex align-items-center gap-2">
                        <label class="mb-0 text-xs font-weight-bold text-dark text-uppercase">{{ __('Audit Date') }}:</label>
                        <input type="date" name="date" value="{{ date('Y-m-d') }}" class="form-control form-control-sm font-weight-bold" style="border: 1.5px solid #94a3b8; border-radius: 6px; width: 150px;">
                    </div>
                    
                    <button type="submit" class="btn-save-audit">
                        <i class="feather icon-save"></i>
                        <span>{{ __('Save Stock Audit') }}</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- 7 Stat Cards in Balanced High-Contrast Grid --}}
        <div class="row mb-3">
            <div class="col-xl col-md-4 col-sm-6 mb-2">
                <div class="stat-card-box">
                    <div class="stat-icon-wrapper" style="background: #f1f5f9; color: #0f172a; border: 1px solid #cbd5e1;">
                        <i class="feather icon-package"></i>
                    </div>
                    <div class="flex-grow-1">
                        <span class="stat-label-text text-muted">{{ __('Total Items') }}</span>
                        <h3 class="stat-number-val text-dark" id="statTotalItems">0</h3>
                    </div>
                </div>
            </div>

            <div class="col-xl col-md-4 col-sm-6 mb-2">
                <div class="stat-card-box">
                    <div class="stat-icon-wrapper" style="background: #eef2ff; color: #4f46e5; border: 1px solid #c7d2fe;">
                        <i class="feather icon-layers"></i>
                    </div>
                    <div class="flex-grow-1">
                        <span class="stat-label-text" style="color: #4f46e5;">{{ __('System Stock') }}</span>
                        <h3 class="stat-number-val" style="color: #3730a3;" id="statTotalSystemStock">0</h3>
                    </div>
                </div>
            </div>

            <div class="col-xl col-md-4 col-sm-6 mb-2">
                <div class="stat-card-box">
                    <div class="stat-icon-wrapper" style="background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0;">
                        <i class="feather icon-check-square"></i>
                    </div>
                    <div class="flex-grow-1">
                        <span class="stat-label-text" style="color: #16a34a;">{{ __('Physical Qty') }}</span>
                        <h3 class="stat-number-val" style="color: #15803d;" id="statTotalPhysicalStock">0</h3>
                    </div>
                </div>
            </div>

            <div class="col-xl col-md-4 col-sm-6 mb-2">
                <div class="stat-card-box">
                    <div class="stat-icon-wrapper" style="background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0;">
                        <i class="feather icon-check-circle"></i>
                    </div>
                    <div class="flex-grow-1">
                        <span class="stat-label-text" style="color: #059669;">{{ __('Matched') }}</span>
                        <h3 class="stat-number-val" style="color: #047857;" id="statMatchedItems">0</h3>
                    </div>
                </div>
            </div>

            <div class="col-xl col-md-4 col-sm-6 mb-2">
                <div class="stat-card-box">
                    <div class="stat-icon-wrapper" style="background: #fef2f2; color: #dc2626; border: 1px solid #fecaca;">
                        <i class="feather icon-alert-triangle"></i>
                    </div>
                    <div class="flex-grow-1">
                        <span class="stat-label-text text-danger">{{ __('Shortage') }}</span>
                        <h3 class="stat-number-val text-danger" id="statShortItems">0</h3>
                    </div>
                </div>
            </div>

            <div class="col-xl col-md-4 col-sm-6 mb-2">
                <div class="stat-card-box">
                    <div class="stat-icon-wrapper" style="background: #f0f9ff; color: #0284c7; border: 1px solid #bae6fd;">
                        <i class="feather icon-arrow-up-right"></i>
                    </div>
                    <div class="flex-grow-1">
                        <span class="stat-label-text" style="color: #0284c7;">{{ __('Surplus') }}</span>
                        <h3 class="stat-number-val" style="color: #0369a1;" id="statSurplusItems">0</h3>
                    </div>
                </div>
            </div>

            <div class="col-xl col-md-4 col-sm-6 mb-2">
                <div class="stat-card-box">
                    <div class="stat-icon-wrapper" style="background: #fffbeb; color: #d97706; border: 1px solid #fde68a;">
                        <i class="feather icon-hash"></i>
                    </div>
                    <div class="flex-grow-1">
                        <span class="stat-label-text" style="color: #d97706;">{{ __('Total Deficit') }}</span>
                        <h3 class="stat-number-val" style="color: #b45309;" id="statTotalDeficitQty">0</h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- Barcode Scanner Card --}}
        <div class="scan-search-card">
            <label class="font-weight-bold text-dark mb-2 d-flex align-items-center gap-2" style="font-size: 13px;">
                <i class="fa fa-barcode text-primary"></i>
                {{ __('Scan Barcode, IMEI, Variation Barcode or Type Product Name/Code') }}:
            </label>
            <div class="scan-input-group">
                <div class="scan-icon-badge">
                    <i class="fa fa-barcode"></i>
                </div>
                <input type="text" id="barcodeScanner" placeholder="{{ __('Scan barcode, IMEI, variation or type product name and press Enter...') }}" class="scan-input-field" autocomplete="off">
                <button type="button" id="btnManualScan" class="btn-add-scan">
                    <i class="feather icon-plus"></i>
                    <span>{{ __('Add Item') }}</span>
                </button>
            </div>
            <div id="scanFeedbackMsg" class="mt-2 font-weight-bold" style="display: none; font-size: 13px;"></div>
        </div>

        {{-- Audit Items Table Card --}}
        <div class="pos-modern-card">
            <div class="pos-modern-card-header">
                <h5 class="mb-0 font-weight-bold text-dark">
                    <i class="feather icon-list mr-1"></i>
                    {{ __('Audit Items Table') }}
                </h5>
                <button type="button" id="btnClearAll" class="btn btn-sm btn-outline-danger font-weight-bold px-3 py-1" style="border-radius: 6px;">
                    <i class="feather icon-trash-2 mr-1"></i> {{ __('Clear Table') }}
                </button>
            </div>

            <div class="p-3">
                <div class="table-responsive">
                    <table class="table audit-table text-center" id="auditTable">
                        <thead>
                            <tr>
                                <th width="4%">#</th>
                                <th class="text-left" width="28%">{{ __('Product Name & Code') }}</th>
                                <th width="10%">{{ __('Unit') }}</th>
                                <th width="10%">{{ __('System Qty') }}</th>
                                <th width="10%">{{ __('Scanned Qty') }}</th>
                                <th width="14%">{{ __('Physical Qty') }}</th>
                                <th width="12%">{{ __('Variance / Diff') }}</th>
                                <th width="8%">{{ __('Status') }}</th>
                                <th width="4%">{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody id="auditTableBody">
                            <tr id="emptyRow">
                                <td colspan="9" class="py-5 text-center text-muted font-weight-bold">
                                    <i class="feather icon-inbox fa-2x mb-2 d-block"></i>
                                    {{ __('No products scanned yet. Please scan barcode above.') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Note Section Card --}}
        <div class="pos-modern-card p-3">
            <label class="font-weight-bold text-dark mb-1" style="font-size: 13px;">
                <i class="feather icon-file-text mr-1"></i>
                {{ __('Audit Note (Optional)') }}
            </label>
            <textarea name="note" rows="2" placeholder="{{ __('Type any note regarding this stock audit...') }}" class="form-control font-weight-bold" style="border: 1.5px solid #94a3b8; border-radius: 8px; font-size: 13px;"></textarea>
        </div>

    </form>
</div>
@endsection

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const scannerInput = document.getElementById('barcodeScanner');
        const auditTableBody = document.getElementById('auditTableBody');
        const emptyRow = document.getElementById('emptyRow');
        const btnClearAll = document.getElementById('btnClearAll');

        if (scannerInput) {
            scannerInput.focus();
        }

        const auditItems = {};

        if (scannerInput) {
            scannerInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const query = this.value.trim();
                    if (query) {
                        processScan(query);
                        this.value = '';
                    }
                }
            });
        }

        const btnManualScan = document.getElementById('btnManualScan');
        const scanFeedbackMsg = document.getElementById('scanFeedbackMsg');

        if (btnManualScan && scannerInput) {
            btnManualScan.addEventListener('click', function () {
                const query = scannerInput.value.trim();
                if (query) {
                    processScan(query);
                    scannerInput.value = '';
                }
            });
        }

        function showFeedback(msg, isSuccess = true) {
            if (!scanFeedbackMsg) return;
            scanFeedbackMsg.style.display = 'block';
            scanFeedbackMsg.className = isSuccess ? 'mt-2 font-weight-bold text-success' : 'mt-2 font-weight-bold text-danger';
            scanFeedbackMsg.innerHTML = isSuccess ? `<i class="feather icon-check-circle mr-1"></i> ${msg}` : `<i class="feather icon-alert-circle mr-1"></i> ${msg}`;
            setTimeout(() => {
                scanFeedbackMsg.style.display = 'none';
            }, 4000);
        }

        function processScan(query) {
            const branchSelect = document.getElementById('branchIdSelect');
            const branchId = branchSelect ? branchSelect.value : '';

            fetch(`{{ route('stock-audit.product-scan') }}?query=${encodeURIComponent(query)}&branch_id=${encodeURIComponent(branchId)}`)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        addProductToAudit(data.product, 1);
                        showFeedback(`"${data.product.name}" added to audit list! (Stock Qty: ${data.product.system_qty_formatted || data.product.system_qty})`, true);
                    } else {
                        showFeedback(data.message || 'Product not found!', false);
                    }
                    if (scannerInput) scannerInput.focus();
                })
                .catch(err => {
                    console.error(err);
                    showFeedback('Error searching product!', false);
                    if (scannerInput) scannerInput.focus();
                });
        }

        function addProductToAudit(product, addScannedCount = 1) {
            const key = product.variation_id ? `${product.id}_${product.variation_id}` : `${product.id}`;

            if (emptyRow && emptyRow.parentNode) {
                emptyRow.remove();
            }

            if (auditItems[key]) {
                const item = auditItems[key];
                item.scannedQty += addScannedCount;
                item.physicalQty += addScannedCount;

                const row = document.getElementById(`audit_row_${key}`);
                if (row) {
                    row.querySelector('.scanned-qty-val').textContent = item.scannedQty;
                    row.querySelector('.physical-qty-input').value = item.physicalQty;
                    updateRowVariance(key);
                }
            } else {
                auditItems[key] = {
                    productId: product.id,
                    variationId: product.variation_id || '',
                    name: product.name,
                    code: product.code || '',
                    barcode: product.barcode || '',
                    variationTitle: product.variation_title || '',
                    unitName: product.unit_name || 'Pcs',
                    systemQty: parseFloat(product.system_qty) || 0,
                    systemQtyFormatted: product.system_qty_formatted || (product.system_qty + ' ' + (product.unit_name || '')),
                    scannedQty: addScannedCount,
                    physicalQty: addScannedCount,
                };

                renderRow(key);
            }

            recalculateAllStats();
        }

        function renderRow(key) {
            const item = auditItems[key];
            const tr = document.createElement('tr');
            tr.id = `audit_row_${key}`;
            tr.className = 'font-weight-bold';

            const rowCount = Object.keys(auditItems).length;

            tr.innerHTML = `
                <td>${rowCount}</td>
                <td class="text-left">
                    <div class="font-weight-bold text-dark" style="font-size: 13.5px;">${item.name}</div>
                    <div class="d-flex align-items-center gap-1 mt-1">
                        ${item.code ? `<span class="badge badge-light border text-muted" style="font-size: 11px;">#${item.code}</span>` : ''}
                        ${item.barcode ? `<span class="badge badge-light border text-muted" style="font-size: 11px;"><i class="fa fa-barcode mr-1"></i>${item.barcode}</span>` : ''}
                        ${item.variationTitle ? `<span class="badge badge-light border font-weight-bold" style="font-size: 11px; color: #4f46e5;">${item.variationTitle}</span>` : ''}
                    </div>
                    <input type="hidden" name="items[${key}][product_id]" value="${item.productId}">
                    <input type="hidden" name="items[${key}][variation_id]" value="${item.variationId}">
                    <input type="hidden" name="items[${key}][system_qty]" value="${item.systemQty}">
                </td>
                <td>
                    <span class="badge badge-light border font-weight-bold text-dark px-2 py-1">${item.unitName}</span>
                </td>
                <td>
                    <strong style="color: #4f46e5; font-size: 14px;">${item.systemQtyFormatted}</strong>
                </td>
                <td>
                    <span class="scanned-qty-val font-weight-bold text-dark" style="font-size: 14px;">${item.scannedQty}</span>
                </td>
                <td>
                    <div class="d-flex align-items-center justify-content-center gap-1">
                        <button type="button" class="btn btn-sm btn-light border px-2 font-weight-bold btn-qty-minus" data-key="${key}">-</button>
                        <input type="number" step="any" min="0" 
                            name="items[${key}][physical_qty]" 
                            value="${item.physicalQty}" 
                            class="form-control form-control-sm text-center font-weight-bold physical-qty-input" 
                            data-key="${key}" style="width: 75px; border: 1.5px solid #94a3b8; border-radius: 6px;">
                        <button type="button" class="btn btn-sm btn-light border px-2 font-weight-bold btn-qty-plus" data-key="${key}">+</button>
                    </div>
                </td>
                <td>
                    <span class="variance-val font-weight-bold" style="font-size: 14px;">0</span>
                </td>
                <td>
                    <span class="status-badge-val badge-matched">MATCHED</span>
                </td>
                <td>
                    <button type="button" class="btn btn-sm btn-outline-danger btn-remove-row p-1" data-key="${key}" title="Remove" style="border-radius: 6px; width: 30px; height: 30px;">
                        <i class="feather icon-trash-2"></i>
                    </button>
                </td>
            `;

            auditTableBody.appendChild(tr);
            updateRowVariance(key);
        }

        function updateRowVariance(key) {
            const item = auditItems[key];
            if (!item) return;

            const row = document.getElementById(`audit_row_${key}`);
            if (!row) return;

            const variance = item.physicalQty - item.systemQty;
            const varianceElem = row.querySelector('.variance-val');
            const statusElem = row.querySelector('.status-badge-val');

            if (variance === 0) {
                varianceElem.textContent = '0';
                varianceElem.className = 'variance-val font-weight-bold text-success';
                statusElem.textContent = 'MATCHED';
                statusElem.className = 'status-badge-val badge-matched';
            } else if (variance < 0) {
                varianceElem.textContent = `${variance.toFixed(2)}`;
                varianceElem.className = 'variance-val font-weight-bold text-danger';
                statusElem.textContent = 'SHORTAGE';
                statusElem.className = 'status-badge-val badge-shortage';
            } else {
                varianceElem.textContent = `+${variance.toFixed(2)}`;
                varianceElem.className = 'variance-val font-weight-bold text-success';
                statusElem.textContent = 'SURPLUS';
                statusElem.className = 'status-badge-val badge-surplus';
            }

            recalculateAllStats();
        }

        // Stepper buttons
        document.addEventListener('click', function (e) {
            if (e.target.closest('.btn-qty-plus')) {
                const btn = e.target.closest('.btn-qty-plus');
                const key = btn.dataset.key;
                if (auditItems[key]) {
                    auditItems[key].physicalQty += 1;
                    const input = document.querySelector(`#audit_row_${key} .physical-qty-input`);
                    if (input) input.value = auditItems[key].physicalQty;
                    updateRowVariance(key);
                }
            } else if (e.target.closest('.btn-qty-minus')) {
                const btn = e.target.closest('.btn-qty-minus');
                const key = btn.dataset.key;
                if (auditItems[key] && auditItems[key].physicalQty > 0) {
                    auditItems[key].physicalQty -= 1;
                    const input = document.querySelector(`#audit_row_${key} .physical-qty-input`);
                    if (input) input.value = auditItems[key].physicalQty;
                    updateRowVariance(key);
                }
            } else if (e.target.closest('.btn-remove-row')) {
                const btn = e.target.closest('.btn-remove-row');
                const key = btn.dataset.key;
                delete auditItems[key];
                const row = document.getElementById(`audit_row_${key}`);
                if (row) row.remove();

                if (Object.keys(auditItems).length === 0) {
                    auditTableBody.innerHTML = `
                        <tr id="emptyRow">
                            <td colspan="9" class="py-5 text-center text-muted font-weight-bold">
                                <i class="feather icon-inbox fa-2x mb-2 d-block"></i>
                                {{ __('No products scanned yet. Please scan barcode above.') }}
                            </td>
                        </tr>
                    `;
                }

                recalculateAllStats();
            }
        });

        // Manual Physical Qty Input Change
        document.addEventListener('input', function (e) {
            if (e.target.classList.contains('physical-qty-input')) {
                const key = e.target.dataset.key;
                const val = parseFloat(e.target.value) || 0;
                if (auditItems[key]) {
                    auditItems[key].physicalQty = val;
                    updateRowVariance(key);
                }
            }
        });

        // Clear All button
        if (btnClearAll) {
            btnClearAll.addEventListener('click', function () {
                if (confirm('Are you sure you want to clear all items from the audit table?')) {
                    for (let k in auditItems) delete auditItems[k];
                    auditTableBody.innerHTML = `
                        <tr id="emptyRow">
                            <td colspan="9" class="py-5 text-center text-muted font-weight-bold">
                                <i class="feather icon-inbox fa-2x mb-2 d-block"></i>
                                {{ __('No products scanned yet. Please scan barcode above.') }}
                            </td>
                        </tr>
                    `;
                    recalculateAllStats();
                }
            });
        }

        // Summary Calculations
        function recalculateAllStats() {
            let totalItems = 0;
            let totalSystemStock = 0;
            let totalPhysicalStock = 0;
            let matchedItems = 0;
            let shortItems = 0;
            let surplusItems = 0;
            let totalDeficitQty = 0;

            for (let key in auditItems) {
                const item = auditItems[key];
                totalItems++;
                totalSystemStock += item.systemQty;
                totalPhysicalStock += item.physicalQty;

                const diff = item.physicalQty - item.systemQty;
                if (diff === 0) {
                    matchedItems++;
                } else if (diff < 0) {
                    shortItems++;
                    totalDeficitQty += Math.abs(diff);
                } else {
                    surplusItems++;
                }
            }

            document.getElementById('statTotalItems').textContent = totalItems;
            document.getElementById('statTotalSystemStock').textContent = totalSystemStock.toFixed(2);
            document.getElementById('statTotalPhysicalStock').textContent = totalPhysicalStock.toFixed(2);
            document.getElementById('statMatchedItems').textContent = matchedItems;
            document.getElementById('statShortItems').textContent = shortItems;
            document.getElementById('statSurplusItems').textContent = surplusItems;
            document.getElementById('statTotalDeficitQty').textContent = totalDeficitQty.toFixed(2);
        }
    });
</script>
@endpush
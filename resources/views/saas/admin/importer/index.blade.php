@extends('backend.layouts.master')
@section('page-title', __('Product Importer (API & AI Excel)'))

@section('content')
<div class="container-fluid py-3" style="max-width: 1050px;">
    {{-- Header Banner --}}
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap" style="gap: 12px;">
        <div>
            <h4 class="font-weight-bold mb-1" style="color: #872c00;">
                <i class="fas fa-cubes text-warning mr-2"></i> {{ __('SaaS Product Importer & API Converter') }}
            </h4>
            <p class="text-muted small mb-0">
                {{ __('Import products via high-speed JSON API (Marcel Catalog) or analyze spreadsheets & PDFs with Gemini AI, securely binding products to individual merchant stores.') }}
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ url('/api/marcel-catalog') }}" target="_blank" class="btn btn-sm btn-outline-info mr-2">
                <i class="fas fa-code mr-1"></i> {{ __('View Marcel JSON API') }}
            </a>
            <a href="{{ route('saas.tenants.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-store mr-1"></i> {{ __('Merchant Directory') }}
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="fas fa-exclamation-triangle mr-2"></i> {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div id="ajax_alert" class="d-none"></div>

    {{-- Tabs Navigation --}}
    <ul class="nav nav-pills mb-4 nav-justified bg-white p-2 rounded-lg shadow-sm border" id="importerNavTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active font-weight-bold py-2.5" id="api-importer-tab" data-toggle="pill" href="#api-importer-pane" role="tab" style="border-radius: 6px;">
                <i class="fas fa-bolt text-warning mr-2"></i> {{ __('1-Click API / JSON Importer') }}
                <span class="badge badge-success ml-1 font-weight-normal px-2 py-1">{{ __('1,104 Marcel Products Ready') }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link font-weight-bold py-2.5" id="excel-importer-tab" data-toggle="pill" href="#excel-importer-pane" role="tab" style="border-radius: 6px;">
                <i class="fas fa-file-excel text-success mr-2"></i> {{ __('AI Excel / PDF Spreadsheet Importer') }}
            </a>
        </li>
    </ul>

    <div class="tab-content" id="importerTabContent">

        {{-- TAB 1: 1-Click API / JSON Importer (Marcel Catalog) --}}
        <div class="tab-pane fade show active" id="api-importer-pane" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-lg overflow-hidden">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <span class="badge badge-pill text-white mr-2 px-2.5 py-1" style="background: #872c00; font-size: 13px;">1</span>
                        <h6 class="font-weight-bold mb-0 text-dark">{{ __('Import Products via API Endpoint into Merchant Store') }}</h6>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="openPreviewModal()">
                        <i class="fas fa-eye mr-1"></i> {{ __('Preview Marcel Catalog (1,104 Products)') }}
                    </button>
                </div>

                <div class="card-body p-4">
                    <form id="api_importer_form" action="{{ route('saas.product-importer.import-api') }}" method="POST">
                        @csrf

                        {{-- Target Merchant Selection --}}
                        <div class="mb-4">
                            <label class="form-label font-weight-bold text-dark mb-1">
                                <i class="fas fa-store text-primary mr-1"></i> {{ __('Select Target Merchant Store') }} <span class="text-danger">*</span>
                            </label>
                            <select name="tenant_id" id="api_tenant_select" class="form-control form-control-lg" required>
                                <option value="">-- {{ __('Choose Merchant Store to Receive Products') }} --</option>
                                @foreach($tenants as $t)
                                    <option value="{{ $t->id }}" {{ (old('tenant_id', request('tenant_id')) == $t->id) ? 'selected' : '' }}>
                                        {{ $t->company_name }} ({{ $t->name }} • {{ $t->domain_slug }} • {{ ucfirst($t->status) }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted d-block mt-1">
                                <i class="fas fa-shield-alt text-success mr-1"></i>
                                {{ __('Strict Isolation Guaranteed: Imported products, categories, and brands will ONLY be visible to this merchant store.') }}
                            </small>
                        </div>

                        {{-- API Source Selection --}}
                        <div class="mb-4">
                            <label class="form-label font-weight-bold text-dark mb-2">
                                <i class="fas fa-database text-info mr-1"></i> {{ __('Select API Data Source') }}
                            </label>
                            <div class="row">
                                <div class="col-md-12 mb-2">
                                    <div class="custom-control custom-radio p-3 border rounded-lg bg-light" style="cursor: pointer;" onclick="document.getElementById('source_marcel').click()">
                                        <input type="radio" id="source_marcel" name="api_source" value="marcel_catalog" class="custom-control-input" checked onchange="toggleApiSource(this.value)">
                                        <label class="custom-control-label font-weight-bold text-dark" for="source_marcel">
                                            <span class="badge badge-primary mr-2">Pre-Loaded</span>
                                            {{ __('Marcel Official Catalog API (All 7 Pages • 1,104 Items)') }}
                                        </label>
                                        <div class="text-muted small mt-1 pl-4">
                                            • <strong>Endpoint:</strong> <code>{{ url('/api/marcel-catalog') }}</code><br>
                                            • <strong>Brand:</strong> Marcel &nbsp;|&nbsp; <strong>Cost Price:</strong> 0 ৳ &nbsp;|&nbsp; <strong>Sale Price:</strong> PDF Price list &nbsp;|&nbsp; <strong>Categories:</strong> 46 Direct sections
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-2">
                                    <div class="custom-control custom-radio p-3 border rounded-lg" style="cursor: pointer;" onclick="document.getElementById('source_url').click()">
                                        <input type="radio" id="source_url" name="api_source" value="custom_url" class="custom-control-input" onchange="toggleApiSource(this.value)">
                                        <label class="custom-control-label font-weight-bold text-dark" for="source_url">
                                            <i class="fas fa-link text-secondary mr-1"></i> {{ __('Custom API URL') }}
                                        </label>
                                        <div class="text-muted small mt-1 pl-4">
                                            {{ __('Provide an external JSON API endpoint returning product arrays.') }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-2">
                                    <div class="custom-control custom-radio p-3 border rounded-lg" style="cursor: pointer;" onclick="document.getElementById('source_raw').click()">
                                        <input type="radio" id="source_raw" name="api_source" value="raw_json" class="custom-control-input" onchange="toggleApiSource(this.value)">
                                        <label class="custom-control-label font-weight-bold text-dark" for="source_raw">
                                            <i class="fas fa-code text-secondary mr-1"></i> {{ __('Direct Paste JSON') }}
                                        </label>
                                        <div class="text-muted small mt-1 pl-4">
                                            {{ __('Paste a custom JSON payload directly into the browser.') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Custom API URL Field --}}
                        <div id="custom_url_container" class="mb-4 d-none">
                            <label class="form-label font-weight-bold text-dark mb-1">
                                <i class="fas fa-globe text-primary mr-1"></i> {{ __('External API Endpoint URL') }}
                            </label>
                            <input type="url" name="api_url" id="api_url_input" class="form-control" placeholder="https://example.com/api/products.json">
                            <small class="text-muted">{{ __('Must return a JSON object with a "data" array or a direct product list.') }}</small>
                        </div>

                        {{-- Raw JSON Field --}}
                        <div id="raw_json_container" class="mb-4 d-none">
                            <label class="form-label font-weight-bold text-dark mb-1">
                                <i class="fas fa-terminal text-dark mr-1"></i> {{ __('Raw JSON Array') }}
                            </label>
                            <textarea name="raw_json" id="raw_json_input" class="form-control font-monospace" rows="6" placeholder='[{"name": "Model-1", "category": "Fridge", "brand": "Marcel", "purchase_price": 0, "selling_price": 25000}]'></textarea>
                        </div>

                        {{-- Price Settings --}}
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label font-weight-bold text-dark mb-1">
                                    <i class="fas fa-tag text-info mr-1"></i> {{ __('Default Purchase / Cost Price (৳)') }}
                                </label>
                                <input type="number" step="0.01" name="cost_price" class="form-control" value="0" min="0" required>
                                <small class="text-success font-weight-bold d-block mt-1">
                                    <i class="fas fa-check-circle mr-1"></i> {{ __('Strictly set to 0 as requested.') }}
                                </small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label font-weight-bold text-dark mb-1">
                                    <i class="fas fa-money-bill-wave text-success mr-1"></i> {{ __('Selling Price Rule') }}
                                </label>
                                <input type="text" class="form-control bg-light" value="{{ __('Original Catalog Listed Selling Price') }}" readonly>
                                <small class="text-muted d-block mt-1">
                                    {{ __('Uses exact selling prices extracted from the Marcel PDF catalog.') }}
                                </small>
                            </div>
                        </div>

                        {{-- Submit Button --}}
                        <button type="submit" id="btn_import_api" class="btn btn-lg text-white font-weight-bold w-100 shadow-sm py-3" style="background: linear-gradient(135deg, #872c00, #b83d00); border: none; border-radius: 8px;">
                            <span id="btn_api_spinner" class="spinner-border spinner-border-sm mr-2 d-none" role="status" aria-hidden="true"></span>
                            <span id="btn_api_text">
                                <i class="fas fa-cloud-download-alt mr-2"></i> {{ __('Import All Marcel Catalog Products to Selected Store') }}
                            </span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- TAB 2: AI Excel / PDF Importer --}}
        <div class="tab-pane fade" id="excel-importer-pane" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-lg overflow-hidden">
                <div class="card-header bg-white py-3 border-bottom">
                    <div class="d-flex align-items-center">
                        <span class="badge badge-pill text-white mr-2 px-2.5 py-1" style="background: #872c00; font-size: 13px;">1</span>
                        <h6 class="font-weight-bold mb-0 text-dark">{{ __('Upload Spreadsheet & Select Target Store') }}</h6>
                    </div>
                </div>

                <div class="card-body p-4">
                    <form id="product_importer_form" action="{{ route('saas.product-importer.analyze') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Target Merchant Selection --}}
                <div class="mb-4">
                    <label class="form-label font-weight-bold text-dark mb-1">
                        <i class="fas fa-store text-primary mr-1"></i> {{ __('Select Target Merchant / Store Company') }} <span class="text-danger">*</span>
                    </label>
                    <select name="tenant_id" id="tenant_select" class="form-control form-control-lg" required>
                        <option value="">-- {{ __('Choose Merchant Store to Receive Products') }} --</option>
                        @foreach($tenants as $t)
                            <option value="{{ $t->id }}" {{ (old('tenant_id', request('tenant_id')) == $t->id) ? 'selected' : '' }}>
                                {{ $t->company_name }} ({{ $t->name }} • {{ $t->domain_slug }} • {{ ucfirst($t->status) }})
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted d-block mt-1">
                        <i class="fas fa-shield-alt text-success mr-1"></i>
                        {{ __('Strict Isolation Guaranteed: Imported products, categories, and brands will ONLY be visible to this merchant and their authorized users.') }}
                    </small>
                </div>

                <div class="row">
                    {{-- Excel / CSV / PDF File Upload --}}
                    <div class="col-md-6 mb-4">
                        <label class="form-label font-weight-bold text-dark mb-1">
                            <i class="fas fa-file-invoice text-success mr-1"></i> {{ __('Client Excel, CSV, or PDF File') }} <span class="text-danger">*</span>
                        </label>
                        <div class="custom-file">
                            <input type="file" name="excel_file" id="excel_file" class="custom-file-input" accept=".xlsx,.xls,.csv,.pdf" required onchange="updateFileName(this)">
                            <label class="custom-file-label" id="file_label" for="excel_file">{{ __('Choose .xlsx, .xls, .csv, or .pdf file...') }}</label>
                        </div>
                        <small class="text-muted d-block mt-1">
                            {{ __('Supports Excel spreadsheets, CSV, and PDF catalogs/price lists up to 25MB.') }}
                        </small>
                    </div>

                    {{-- Gemini API Key --}}
                    <div class="col-md-6 mb-4">
                        <label class="form-label font-weight-bold text-dark mb-1">
                            <i class="fas fa-key text-warning mr-1"></i> {{ __('Google Gemini API Key') }}
                        </label>
                        <div class="input-group">
                            <input type="password" name="gemini_api_key" id="gemini_api_key" class="form-control" value="{{ old('gemini_api_key', $apiKey) }}" placeholder="AQ.Ab8RN6... or AIzaSy...">
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="button" onclick="toggleKeyVisibility()" title="Show/Hide Key">
                                    <i class="fas fa-eye" id="key_icon"></i>
                                </button>
                            </div>
                        </div>
                        <small class="text-muted d-block mt-1">
                            {{ __('Pre-loaded from server environment. Powers natural language auto-detection.') }}
                        </small>
                    </div>
                </div>

                {{-- Natural Language Prompt / Instructions --}}
                <div class="mb-4">
                    <label class="form-label font-weight-bold text-dark mb-1">
                        <i class="fas fa-magic text-purple mr-1" style="color: #6f42c1;"></i> {{ __('AI Instructions / Column Guidelines (Optional - Bengali or English)') }}
                    </label>
                    <textarea name="prompt" rows="3" class="form-control" placeholder="{{ __('e.g. \'Product Description\' holo name, \'Buy Rate\' holo purchase price, \'MRP\' holo selling price, ar \'Opening Stock\' holo quantity. Jodi barcode na thake auto create koro.') }}">{{ old('prompt') }}</textarea>
                    <small class="text-muted d-block mt-1">
                        {{ __('Type any special instructions in Bengali or English. Gemini AI will analyze your sheet headers and match them intelligently.') }}
                    </small>
                </div>

                {{-- Action Strip --}}
                <div class="d-flex justify-content-between align-items-center pt-3 border-top flex-wrap" style="gap: 12px;">
                    <span class="text-muted small">
                        <i class="fas fa-info-circle mr-1"></i> {{ __('Next step: You will preview and confirm the column mappings before products are inserted into database.') }}
                    </span>
                    <button type="submit" id="submit_btn" class="btn btn-primary px-4 py-2 font-weight-bold" style="background: #872c00; border-color: #872c00; border-radius: 8px;">
                        <i class="fas fa-wand-magic-sparkles mr-1"></i> <span id="btn_text">{{ __('Analyze & Map Columns (Next Step)') }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>{{-- /excel-importer-pane --}}
</div>{{-- /importerTabContent --}}

    {{-- Diagnosis & Reference Box --}}
    <div class="card border-0 shadow-sm rounded-lg mt-4 bg-light">
        <div class="card-body p-3">
            <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap: 8px;">
                <div class="small text-muted">
                    <i class="fas fa-info-circle text-primary mr-1"></i>
                    <strong>{{ __('API Endpoint:') }}</strong> <code>{{ url('/api/marcel-catalog') }}</code> (1,104 Items, Marcel Brand, Cost Price 0)
                </div>
                <div class="small">
                    <span class="badge badge-pill badge-success mr-2"><i class="fas fa-check"></i> CORS Enabled</span>
                    <span class="badge badge-pill badge-primary"><i class="fas fa-lock"></i> Store Isolated</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Diagnostic Activity Logs for SuperAdmin --}}
    @if(!empty($recentLogs))
    <div class="card border-0 shadow-sm rounded-lg mt-4 mb-4">
        <div class="card-header bg-white py-2 px-3 d-flex justify-content-between align-items-center" style="cursor: pointer;" data-toggle="collapse" data-target="#importerLogsCollapse">
            <span class="small font-weight-bold text-muted">
                <i class="fas fa-terminal mr-1 text-secondary"></i> {{ __('Recent Importer & AI Diagnostic Logs (Click to expand)') }}
            </span>
            <span class="badge badge-light border text-muted"><i class="fas fa-chevron-down"></i></span>
        </div>
        <div id="importerLogsCollapse" class="collapse">
            <div class="card-body p-3 bg-dark text-white rounded-bottom" style="font-family: monospace; font-size: 11px; max-height: 200px; overflow-y: auto;">
                @foreach($recentLogs as $log)
                    <div class="text-truncate text-monospace mb-1" title="{{ $log }}">
                        {{ $log }}
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>

{{-- MODAL: Catalog Preview Modal --}}
<div class="modal fade" id="catalogPreviewModal" tabindex="-1" role="dialog" aria-labelledby="catalogPreviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white py-3">
                <h5 class="modal-title font-weight-bold" id="catalogPreviewModalLabel">
                    <i class="fas fa-boxes text-warning mr-2"></i> {{ __('Marcel Product Catalog Preview') }}
                    <span class="badge badge-warning text-dark ml-2" id="preview_total_badge">Loading...</span>
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap: 10px;">
                    <div style="max-width: 350px; width: 100%;">
                        <input type="text" id="preview_search" class="form-control" placeholder="Search model or category..." onkeyup="filterPreviewTable(this.value)">
                    </div>
                    <div class="small text-muted">
                        <span class="mr-3"><i class="fas fa-tag text-success mr-1"></i> Brand: <strong>Marcel</strong></span>
                        <span><i class="fas fa-coins text-warning mr-1"></i> Cost: <strong>0 ৳</strong></span>
                    </div>
                </div>

                <div class="table-responsive border rounded" style="max-height: 500px;">
                    <table class="table table-hover table-striped mb-0 small" id="preview_table">
                        <thead class="thead-dark sticky-top">
                            <tr>
                                <th style="width: 60px;">#SL</th>
                                <th>{{ __('Product Model / Name') }}</th>
                                <th>{{ __('Category') }}</th>
                                <th>{{ __('Brand') }}</th>
                                <th class="text-right">{{ __('Cost Price') }}</th>
                                <th class="text-right">{{ __('Selling Price') }}</th>
                                <th class="text-center">{{ __('Barcode') }}</th>
                            </tr>
                        </thead>
                        <tbody id="preview_tbody">
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="fas fa-spinner fa-spin mr-2"></i> {{ __('Loading catalog data from API...') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer py-2 bg-light">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">{{ __('Close') }}</button>
                <button type="button" class="btn btn-success btn-sm" onclick="$('#catalogPreviewModal').modal('hide'); $('#api_tenant_select').focus();">
                    <i class="fas fa-check mr-1"></i> {{ __('Select Store & Import') }}
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function updateFileName(input) {
        var fileName = input.files && input.files.length ? input.files[0].name : 'Choose .xlsx, .xls, .csv, or .pdf file...';
        var lbl = document.getElementById('file_label');
        if (lbl) lbl.textContent = fileName;
    }

    function toggleKeyVisibility() {
        var input = document.getElementById('gemini_api_key');
        var icon = document.getElementById('key_icon');
        if (!input || !icon) return;
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    function toggleApiSource(val) {
        var urlCont = document.getElementById('custom_url_container');
        var rawCont = document.getElementById('raw_json_container');
        var btnText = document.getElementById('btn_api_text');

        if (val === 'custom_url') {
            if (urlCont) urlCont.classList.remove('d-none');
            if (rawCont) rawCont.classList.add('d-none');
            if (btnText) btnText.innerHTML = '<i class="fas fa-cloud-download-alt mr-2"></i> Import Products from Custom API URL';
        } else if (val === 'raw_json') {
            if (urlCont) urlCont.classList.add('d-none');
            if (rawCont) rawCont.classList.remove('d-none');
            if (btnText) btnText.innerHTML = '<i class="fas fa-code mr-2"></i> Import Pasted JSON Products';
        } else {
            if (urlCont) urlCont.classList.add('d-none');
            if (rawCont) rawCont.classList.add('d-none');
            if (btnText) btnText.innerHTML = '<i class="fas fa-cloud-download-alt mr-2"></i> Import All Marcel Catalog Products to Selected Store';
        }
    }

    var cachedCatalog = null;

    function openPreviewModal() {
        $('#catalogPreviewModal').modal('show');
        if (cachedCatalog) {
            renderPreviewTable(cachedCatalog);
            return;
        }

        fetch('{{ url("/api/marcel-catalog") }}')
            .then(function(res) { return res.json(); })
            .then(function(data) {
                cachedCatalog = data.data || [];
                var badge = document.getElementById('preview_total_badge');
                if (badge) badge.innerText = cachedCatalog.length + ' Products';
                renderPreviewTable(cachedCatalog);
            })
            .catch(function(err) {
                var tbody = document.getElementById('preview_tbody');
                if (tbody) tbody.innerHTML = '<tr><td colspan="7" class="text-center text-danger py-4"><i class="fas fa-exclamation-triangle mr-2"></i> Failed to load catalog: ' + err.message + '</td></tr>';
            });
    }

    function renderPreviewTable(items) {
        var tbody = document.getElementById('preview_tbody');
        if (!tbody) return;
        if (!items || items.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-muted">No products found.</td></tr>';
            return;
        }

        var html = '';
        var limit = Math.min(items.length, 100);
        for (var i = 0; i < limit; i++) {
            var item = items[i];
            html += '<tr>' +
                '<td class="font-weight-bold text-muted">' + (i + 1) + '</td>' +
                '<td class="font-weight-bold text-dark">' + escapeHtml(item.name) + '</td>' +
                '<td><span class="badge badge-light border">' + escapeHtml(item.category) + '</span></td>' +
                '<td><span class="badge badge-info">' + escapeHtml(item.brand) + '</span></td>' +
                '<td class="text-right text-muted">' + (item.purchase_price || 0) + ' ৳</td>' +
                '<td class="text-right font-weight-bold text-success">' + Number(item.selling_price || 0).toLocaleString() + ' ৳</td>' +
                '<td class="text-center text-monospace">' + escapeHtml(item.barcode) + '</td>' +
            '</tr>';
        }

        if (items.length > 100) {
            html += '<tr><td colspan="7" class="text-center text-muted py-2 bg-light font-italic">Showing first 100 of ' + items.length + ' products... All ' + items.length + ' will be imported.</td></tr>';
        }

        tbody.innerHTML = html;
    }

    function filterPreviewTable(query) {
        if (!cachedCatalog) return;
        var q = query.toLowerCase().trim();
        if (q === '') {
            renderPreviewTable(cachedCatalog);
            return;
        }

        var filtered = cachedCatalog.filter(function(item) {
            return (item.name && item.name.toLowerCase().includes(q)) ||
                   (item.category && item.category.toLowerCase().includes(q));
        });

        renderPreviewTable(filtered);
    }

    function escapeHtml(text) {
        if (!text) return '';
        return String(text).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    // Handle API Importer Form Submit via AJAX
    var apiForm = document.getElementById('api_importer_form');
    if (apiForm) {
        apiForm.addEventListener('submit', function(e) {
            e.preventDefault();

            var form = this;
            var btn = document.getElementById('btn_import_api');
            var spinner = document.getElementById('btn_api_spinner');
            var btnText = document.getElementById('btn_api_text');
            var alertBox = document.getElementById('ajax_alert');

            if (!document.getElementById('api_tenant_select').value) {
                alert('Please select a target merchant store first.');
                return;
            }

            btn.disabled = true;
            if (spinner) spinner.classList.remove('d-none');
            if (btnText) btnText.innerHTML = 'Importing Products to Store... Please wait (processing 1,104 items)...';
            if (alertBox) alertBox.classList.add('d-none');

            var formData = new FormData(form);

            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(function(res) {
                return res.json().then(function(data) {
                    return { status: res.status, data: data };
                });
            })
            .then(function(res) {
                btn.disabled = false;
                if (spinner) spinner.classList.add('d-none');
                if (btnText) btnText.innerHTML = '<i class="fas fa-cloud-download-alt mr-2"></i> Import Products to Selected Store';

                if (res.status === 200 && res.data.success) {
                    if (alertBox) {
                        alertBox.className = 'alert alert-success border-0 shadow-sm mb-4';
                        alertBox.innerHTML = '<div class="d-flex align-items-center justify-content-between flex-wrap" style="gap:10px;">' +
                            '<div><i class="fas fa-check-circle mr-2"></i> <strong>SUCCESS!</strong> ' + res.data.message + '</div>' +
                            '<div><a href="{{ route("product.index") }}" class="btn btn-sm btn-success font-weight-bold"><i class="fas fa-eye mr-1"></i> View Products in Catalog</a></div>' +
                        '</div>';
                        alertBox.classList.remove('d-none');
                        alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    } else {
                        alert(res.data.message);
                    }
                } else {
                    var err = (res.data && res.data.error) ? res.data.error : 'Import failed with status ' + res.status;
                    if (alertBox) {
                        alertBox.className = 'alert alert-danger border-0 shadow-sm mb-4';
                        alertBox.innerHTML = '<i class="fas fa-exclamation-triangle mr-2"></i> <strong>Import Error:</strong> ' + err;
                        alertBox.classList.remove('d-none');
                        alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    } else {
                        alert(err);
                    }
                }
            })
            .catch(function(err) {
                btn.disabled = false;
                if (spinner) spinner.classList.add('d-none');
                if (btnText) btnText.innerHTML = '<i class="fas fa-cloud-download-alt mr-2"></i> Import Products to Selected Store';
                if (alertBox) {
                    alertBox.className = 'alert alert-danger border-0 shadow-sm mb-4';
                    alertBox.innerHTML = '<i class="fas fa-exclamation-triangle mr-2"></i> <strong>Network Error:</strong> ' + err.message;
                    alertBox.classList.remove('d-none');
                } else {
                    alert(err.message);
                }
            });
        });
    }

    // Handle Excel/PDF AI Analyzer Form Submit
    var importerForm = document.getElementById('product_importer_form');
    if (importerForm) {
        importerForm.addEventListener('submit', function(e) {
            e.preventDefault();

            var form = this;
            var btn = document.getElementById('submit_btn');
            var btnText = document.getElementById('btn_text');
            var alertBox = document.getElementById('ajax_alert');

            var fileInput = document.getElementById('excel_file');
            if (!fileInput.files || !fileInput.files.length) {
                alert('Please select a file first.');
                return;
            }

            btn.disabled = true;
            btnText.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> AI is analyzing your file, please wait...';

            if (alertBox) {
                alertBox.className = 'alert alert-info border-0 shadow-sm mb-4';
                alertBox.innerHTML = '<i class="fas fa-circle-notch fa-spin mr-2"></i> <strong>Analyzing Document:</strong> Gemini AI is parsing the product tables and mapping columns. Please do not close this window...';
                alertBox.classList.remove('d-none');
                alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }

            var formData = new FormData(form);

            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json, text/html'
                }
            })
            .then(function(response) {
                var contentType = response.headers.get('content-type') || '';
                if (contentType.includes('application/json')) {
                    return response.json().then(function(data) {
                        return { status: response.status, data: data, isJson: true };
                    });
                } else {
                    return response.text().then(function(text) {
                        return { status: response.status, text: text, isJson: false };
                    });
                }
            })
            .then(function(res) {
                if (res.status === 200) {
                    if (res.isJson && res.data && res.data.redirect_url) {
                        window.location.href = res.data.redirect_url;
                        return;
                    }
                    window.location.href = '{{ route("saas.product-importer.mapping") }}';
                    return;
                }

                btn.disabled = false;
                btnText.innerHTML = '<i class="fas fa-wand-magic-sparkles mr-1"></i> Analyze & Map Columns (Next Step)';

                var errorMsg = 'An unexpected response was received from the server (HTTP ' + res.status + ').';
                if (res.isJson && res.data && res.data.error) {
                    errorMsg = res.data.error;
                } else if (!res.isJson && res.text) {
                    if (res.status === 419 || res.text.includes('Page Expired') || res.text.includes('419')) {
                        errorMsg = 'Session Expired (419). Please refresh this page and re-upload your file.';
                    } else if (res.status === 405) {
                        errorMsg = 'Method not allowed (405). Please refresh the page.';
                    }
                }

                if (alertBox) {
                    alertBox.className = 'alert alert-danger border-0 shadow-sm mb-4';
                    alertBox.innerHTML = '<i class="fas fa-exclamation-triangle mr-2"></i> <strong>Import Notice:</strong> ' + errorMsg.replace(/\n/g, '<br>');
                    alertBox.classList.remove('d-none');
                    alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                } else {
                    alert(errorMsg);
                }
            })
            .catch(function(err) {
                btn.disabled = false;
                btnText.innerHTML = '<i class="fas fa-wand-magic-sparkles mr-1"></i> Analyze & Map Columns (Next Step)';
                var msg = 'Connection timed out or network error: ' + (err.message || 'Please check your internet or try saving the PDF as an Excel (.xlsx) file.');
                if (alertBox) {
                    alertBox.className = 'alert alert-danger border-0 shadow-sm mb-4';
                    alertBox.innerHTML = '<i class="fas fa-exclamation-triangle mr-2"></i> <strong>Network Notice:</strong> ' + msg;
                    alertBox.classList.remove('d-none');
                    alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                } else {
                    alert(msg);
                }
            });
        });
    }
</script>
@endsection

@extends('backend.layouts.master')
@section('page-title', __('AI Excel Product Importer'))

@section('content')
<div class="container-fluid py-3" style="max-width: 1000px;">
    {{-- Header Banner --}}
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap" style="gap: 12px;">
        <div>
            <h4 class="font-weight-bold mb-1" style="color: #872c00;">
                <i class="fas fa-robot text-warning mr-2"></i> {{ __('AI Excel Product Importer') }}
            </h4>
            <p class="text-muted small mb-0">
                {{ __('Upload client Excel/CSV, map columns using Gemini AI or natural language prompts, and securely bind products to a specific merchant store.') }}
            </p>
        </div>
        <div>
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

<script>
    function updateFileName(input) {
        var fileName = input.files && input.files.length ? input.files[0].name : 'Choose .xlsx, .xls, or .csv file...';
        document.getElementById('file_label').textContent = fileName;
    }

    function toggleKeyVisibility() {
        var input = document.getElementById('gemini_api_key');
        var icon = document.getElementById('key_icon');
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

    // Bulletproof AJAX submission: prevents page navigation into blank/black screen!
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

            // Error occurred
            btn.disabled = false;
            btnText.innerHTML = '<i class="fas fa-wand-magic-sparkles mr-1"></i> Analyze & Map Columns (Next Step)';

            var errorMsg = 'An unexpected response was received from the server (HTTP ' + res.status + ').';
            if (res.isJson && res.data && res.data.error) {
                errorMsg = res.data.error;
            } else if (!res.isJson && res.text) {
                // Check for CSRF 419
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
</script>
@endsection

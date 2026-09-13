@extends('backend.layouts.master')
@section('page-title', __('Confirm Column Mapping - AI Product Importer'))

@section('content')
<div class="container-fluid py-3" style="max-width: 1100px;">
    {{-- Header Banner --}}
    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap" style="gap: 12px;">
        <div>
            <h4 class="font-weight-bold mb-1" style="color: #872c00;">
                <i class="fas fa-check-double text-success mr-2"></i> {{ __('Step 2: Review & Confirm Column Mapping') }}
            </h4>
            <p class="text-muted small mb-0">
                {{ __('Gemini AI has mapped your spreadsheet columns. Review the mapping below, adjust if needed, and confirm import.') }}
            </p>
        </div>
        <div>
            <a href="{{ route('saas.product-importer.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left mr-1"></i> {{ __('Re-upload / Change Store') }}
            </a>
        </div>
    </div>

    {{-- Target Store Banner --}}
    <div class="card border-0 shadow-sm rounded-lg mb-4 p-3 bg-white" style="border-left: 4px solid #872c00 !important;">
        <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 10px;">
            <div>
                <span class="text-muted small text-uppercase font-weight-bold">{{ __('Destination Merchant Store:') }}</span>
                <h5 class="font-weight-bold mb-0 text-dark">
                    <i class="fas fa-store text-primary mr-1"></i> {{ $tenant->company_name }}
                    <span class="badge badge-light border text-dark ml-2 font-weight-normal" style="font-size: 12px;">{{ $tenant->domain_slug }}</span>
                </h5>
                <small class="text-muted">{{ __('Owner:') }} {{ $tenant->name }} • {{ $tenant->email }}</small>
            </div>
            <div class="text-right">
                <div class="font-weight-bold text-dark">{{ $fileName }}</div>
                <span class="badge badge-info px-2.5 py-1" style="font-size: 12px;">
                    <i class="fas fa-list-ol mr-1"></i> {{ number_format($totalDataRows) }} {{ __('Total Data Rows') }}
                </span>
            </div>
        </div>
    </div>

    <form action="{{ route('saas.product-importer.process') }}" method="POST">
        @csrf
        <input type="hidden" name="tenant_id" value="{{ $tenant->id }}">
        <input type="hidden" name="temp_path" value="{{ $tempPath }}">

        {{-- Mapping Card --}}
        <div class="card border-0 shadow-sm rounded-lg mb-4">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="font-weight-bold mb-0 text-dark">
                    <i class="fas fa-columns text-primary mr-1"></i> {{ __('Column Mapping Configuration') }}
                </h6>
                <span class="small text-muted">
                    <i class="fas fa-wand-magic-sparkles text-warning mr-1"></i> {{ __('Auto-mapped by Gemini AI based on your instructions') }}
                </span>
            </div>
            <div class="card-body p-4">
                <div class="row">
                    {{-- 1. Product Name --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">
                            {{ __('Product Name / Title') }} <span class="text-danger">*</span>
                            @if(!empty($mapping['name']))
                                <span class="badge badge-success ml-1"><i class="fas fa-sparkles"></i> AI Mapped</span>
                            @endif
                        </label>
                        <select name="mapping[name]" class="form-control" required>
                            <option value="">-- {{ __('Select Column for Product Name') }} --</option>
                            @foreach($headers as $h)
                                <option value="{{ $h }}" {{ ($mapping['name'] ?? '') === $h ? 'selected' : '' }}>
                                    {{ $h }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">{{ __('Required. The main title or description of the product.') }}</small>
                    </div>

                    {{-- 2. Category --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">
                            {{ __('Category') }}
                            @if(!empty($mapping['category']))
                                <span class="badge badge-success ml-1"><i class="fas fa-sparkles"></i> AI Mapped</span>
                            @endif
                        </label>
                        <select name="mapping[category]" class="form-control">
                            <option value="">-- {{ __('None / Not in Excel') }} --</option>
                            @foreach($headers as $h)
                                <option value="{{ $h }}" {{ ($mapping['category'] ?? '') === $h ? 'selected' : '' }}>
                                    {{ $h }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">{{ __('Category name. New categories will be auto-created and linked to this store.') }}</small>
                    </div>

                    {{-- 3. Brand --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">
                            {{ __('Brand / Manufacturer') }}
                            @if(!empty($mapping['brand']))
                                <span class="badge badge-success ml-1"><i class="fas fa-sparkles"></i> AI Mapped</span>
                            @endif
                        </label>
                        <select name="mapping[brand]" class="form-control">
                            <option value="">-- {{ __('None / Not in Excel') }} --</option>
                            @foreach($headers as $h)
                                <option value="{{ $h }}" {{ ($mapping['brand'] ?? '') === $h ? 'selected' : '' }}>
                                    {{ $h }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">{{ __('Brand name. New brands will be auto-created and linked to this store.') }}</small>
                    </div>

                    {{-- 4. Barcode --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">
                            {{ __('Barcode / SKU / Code') }}
                            @if(!empty($mapping['barcode']))
                                <span class="badge badge-success ml-1"><i class="fas fa-sparkles"></i> AI Mapped</span>
                            @endif
                        </label>
                        <select name="mapping[barcode]" class="form-control">
                            <option value="">-- {{ __('Auto-Generate Barcodes') }} --</option>
                            @foreach($headers as $h)
                                <option value="{{ $h }}" {{ ($mapping['barcode'] ?? '') === $h ? 'selected' : '' }}>
                                    {{ $h }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">{{ __('If unmapped or blank in row, a unique barcode will be auto-generated.') }}</small>
                    </div>

                    {{-- 5. Purchase Price --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">
                            {{ __('Purchase Price (Cost)') }}
                            @if(!empty($mapping['purchase_price']))
                                <span class="badge badge-success ml-1"><i class="fas fa-sparkles"></i> AI Mapped</span>
                            @endif
                        </label>
                        <select name="mapping[purchase_price]" class="form-control">
                            <option value="">-- {{ __('None / Default 0') }} --</option>
                            @foreach($headers as $h)
                                <option value="{{ $h }}" {{ ($mapping['purchase_price'] ?? '') === $h ? 'selected' : '' }}>
                                    {{ $h }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">{{ __('Cost or buying rate per unit.') }}</small>
                    </div>

                    {{-- 6. Selling Price --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">
                            {{ __('Selling Price (Retail / MRP)') }}
                            @if(!empty($mapping['selling_price']))
                                <span class="badge badge-success ml-1"><i class="fas fa-sparkles"></i> AI Mapped</span>
                            @endif
                        </label>
                        <select name="mapping[selling_price]" class="form-control">
                            <option value="">-- {{ __('None / Default Purchase Price') }} --</option>
                            @foreach($headers as $h)
                                <option value="{{ $h }}" {{ ($mapping['selling_price'] ?? '') === $h ? 'selected' : '' }}>
                                    {{ $h }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">{{ __('Sales price for POS customers.') }}</small>
                    </div>

                    {{-- 7. Opening Stock / Quantity --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">
                            {{ __('Opening Stock / Quantity') }}
                            @if(!empty($mapping['main_qty']))
                                <span class="badge badge-success ml-1"><i class="fas fa-sparkles"></i> AI Mapped</span>
                            @endif
                        </label>
                        <select name="mapping[main_qty]" class="form-control">
                            <option value="">-- {{ __('None / Default 0') }} --</option>
                            @foreach($headers as $h)
                                <option value="{{ $h }}" {{ ($mapping['main_qty'] ?? '') === $h ? 'selected' : '' }}>
                                    {{ $h }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">{{ __('Initial stock quantity credited to this store\'s inventory.') }}</small>
                    </div>

                    {{-- 8. Unit --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">
                            {{ __('Unit of Measurement') }}
                            @if(!empty($mapping['unit']))
                                <span class="badge badge-success ml-1"><i class="fas fa-sparkles"></i> AI Mapped</span>
                            @endif
                        </label>
                        <select name="mapping[unit]" class="form-control">
                            <option value="">-- {{ __('Default (Pcs)') }} --</option>
                            @foreach($headers as $h)
                                <option value="{{ $h }}" {{ ($mapping['unit'] ?? '') === $h ? 'selected' : '' }}>
                                    {{ $h }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">{{ __('E.g. Pcs, Kg, Box. If blank, defaults to Pcs.') }}</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sample Preview Table --}}
        @if(!empty($sampleRows))
        <div class="card border-0 shadow-sm rounded-lg mb-4">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="font-weight-bold mb-0 text-dark">
                    <i class="fas fa-table text-info mr-1"></i> {{ __('Spreadsheet Preview (First Few Rows)') }}
                </h6>
            </div>
            <div class="card-body p-0 table-responsive">
                <table class="table table-sm table-striped table-hover mb-0 text-left" style="font-size: 13px;">
                    <thead class="bg-light">
                        <tr>
                            <th>#</th>
                            @foreach($headers as $h)
                                <th>{{ $h }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sampleRows as $idx => $sRow)
                            <tr>
                                <td class="text-muted font-weight-bold">{{ $idx + 1 }}</td>
                                @foreach($headers as $h)
                                    <td>{{ $sRow[$h] ?? '' }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        {{-- Bottom Actions --}}
        <div class="card border-0 shadow-sm rounded-lg p-3 bg-white mb-5">
            <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
                <div>
                    <span class="text-danger font-weight-bold"><i class="fas fa-lock mr-1"></i> {{ __('Store Lock:') }}</span>
                    <span class="text-muted small">{{ __('All items will be bound strictly to') }} <strong>{{ $tenant->company_name }}</strong>.</span>
                </div>
                <div class="d-flex" style="gap: 10px;">
                    <a href="{{ route('saas.product-importer.index') }}" class="btn btn-outline-secondary">
                        {{ __('Cancel') }}
                    </a>
                    <button type="submit" class="btn btn-primary px-4 py-2 font-weight-bold" style="background: #872c00; border-color: #872c00; border-radius: 8px;">
                        <i class="fas fa-file-import mr-1"></i> {{ __('Confirm & Import Products to ' . $tenant->company_name) }}
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

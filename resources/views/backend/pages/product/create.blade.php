@extends('backend.layouts.master')
@section('section-title', __('Product'))
@section('page-title', __('Add Product'))

@push('css')
<style>
    .product-create-wrapper {
        max-width: 1200px;
        margin: 0 auto;
    }
    .pos-modern-card {
        background: #ffffff;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 16px -2px rgba(15, 23, 42, 0.05);
        margin-bottom: 22px;
        overflow: hidden;
        transition: all 0.2s ease;
    }
    .dark-theme .pos-modern-card {
        background: #130f2e;
        border-color: #231d4d;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
    }
    .pos-modern-card-header {
        padding: 14px 20px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .dark-theme .pos-modern-card-header {
        background: #171338;
        border-bottom-color: #231d4d;
    }
    .pos-card-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        color: #ffffff;
    }
    .pos-modern-card-header h5 {
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }
    .dark-theme .pos-modern-card-header h5 {
        color: #ffffff;
    }
    .pos-modern-card-body {
        padding: 20px;
    }
    .field-label {
        font-size: 12.5px;
        font-weight: 700;
        color: #475569;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .dark-theme .field-label {
        color: #cbd5e1;
    }
    .pos-modern-card .form-control,
    .pos-modern-card .select2-container--default .select2-selection--single,
    .pos-modern-card .select2-container--default .select2-selection--multiple {
        border-radius: 8px !important;
        border: 1px solid #cbd5e1 !important;
        font-size: 13.5px !important;
        min-height: 38px !important;
        transition: all 0.2s ease !important;
    }
    .pos-modern-card .form-control:focus {
        border-color: #6366f1 !important;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15) !important;
    }
    .btn-quick-add {
        height: 38px;
        width: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px !important;
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%) !important;
        color: #ffffff !important;
        border: none !important;
        box-shadow: 0 2px 6px rgba(99, 102, 241, 0.3) !important;
        transition: all 0.2s ease !important;
    }
    .btn-quick-add:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(99, 102, 241, 0.4) !important;
        color: #ffffff !important;
    }
    .image-dropzone-box {
        border: 2px dashed #cbd5e1;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
        background: #f8fafc;
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .dark-theme .image-dropzone-box {
        background: #171338;
        border-color: #332b6b;
    }
    .btn-product-submit {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #ffffff;
        font-weight: 700;
        font-size: 15px;
        padding: 11px 36px;
        border-radius: 10px;
        border: none;
        box-shadow: 0 4px 14px rgba(16, 185, 129, 0.35);
        transition: all 0.25s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-product-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.45);
        color: #ffffff;
    }
    .branch-pill-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px;
    }
    .dark-theme .branch-pill-box {
        background: #171338;
        border-color: #231d4d;
    }
</style>
@endpush

@if (check_permission('product.update'))
    @section('action-button')
        <a href="{{ route('product.index') }}" class="btn add_list_btn">
            <i class="mr-2 feather icon-list"></i>
            {{ __('All Product') }}
        </a>
    @endsection
@endif

@section('content')
    <div class="product-create-wrapper">
        <form class="needs-validation" method="POST" action="{{ route('product.store') }}" enctype="multipart/form-data" novalidate>
            @csrf

            {{-- 1. BASIC INFORMATION CARD --}}
            <div class="pos-modern-card">
                <div class="pos-modern-card-header">
                    <span class="pos-card-icon" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);">
                        <i class="feather icon-box"></i>
                    </span>
                    <h5>{{ __('General Product Information') }}</h5>
                </div>
                <div class="pos-modern-card-body">
                    <div class="row g-3">
                        {{-- Product name --}}
                        <div class="col-md-6 mb-3">
                            <label for="name" class="field-label">{{ __('Product Name *') }}</label>
                            <input type="text" onfocus="this.select()" autofocus class="form-control" name="name" placeholder="{{ __('Enter Product Name') }}" required>
                            <div class="errors text-danger" style="font-size: 11px;">{{ $errors->has('name') ? $errors->first('name') : '' }}</div>
                        </div>

                        {{-- Product barcode --}}
                        <div class="col-md-6 mb-3">
                            <label for="barcode" class="field-label">{{ __('Barcode / Item Code') }}</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light text-muted border-right-0" style="border-radius: 8px 0 0 8px;"><i class="fa fa-barcode"></i></span>
                                </div>
                                <input type="text" class="form-control border-left-0" style="border-radius: 0 8px 8px 0;" placeholder="{{ __('Enter or Scan Barcode') }}" name="barcode">
                            </div>
                            <div class="errors text-danger" style="font-size: 11px;">{{ $errors->has('barcode') ? $errors->first('barcode') : '' }}</div>
                        </div>

                        {{-- Category --}}
                        <div class="col-md-6 mb-3">
                            <div class="row align-items-end">
                                <div class="col-10 pr-0">
                                    <label for="categoryId" class="field-label">{{ __('Category *') }}</label>
                                    <select class="select2 form-control" name="category_id" id="categoryId" required>
                                        <option selected value="">{{ __('Select Category') }}</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="errors text-danger" style="font-size: 11px;">{{ $errors->has('category_id') ? $errors->first('category_id') : '' }}</div>
                                </div>
                                <div class="col-2 pl-1">
                                    <button data-toggle="modal" type="button" data-target="#addModal1" class="btn btn-quick-add" title="{{ __('Add New Category') }}">
                                        <i class="feather icon-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Sub Category --}}
                        @if (env('APP_SUB_CATEGORY') == 'yes')
                            <div class="col-md-6 mb-3">
                                <div class="row align-items-end">
                                    <div class="col-10 pr-0">
                                        <label for="subCategoryId" class="field-label">{{ __('Sub Category') }}</label>
                                        <select class="select2 form-control" name="sub_category_id" id="subCategoryId">
                                            <option selected value="">{{ __('Select Sub Category') }}</option>
                                        </select>
                                    </div>
                                    <div class="col-2 pl-1">
                                        <a href="{{ route('sub-category.index') }}" target="_blank" class="btn btn-quick-add" title="{{ __('Add Sub Category') }}">
                                            <i class="feather icon-plus"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Brand --}}
                        <div class="col-md-6 mb-3">
                            <div class="row align-items-end">
                                <div class="col-10 pr-0">
                                    <label for="brandId" class="field-label">{{ __('Brand') }}</label>
                                    <select class="select2 form-control" name="brand_id" id="brandId">
                                        <option selected value="">{{ __('Select Brand') }}</option>
                                        @foreach ($brands as $brand)
                                            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-2 pl-1">
                                    <button data-toggle="modal" type="button" data-target="#addModal" class="btn btn-quick-add" title="{{ __('Add Brand') }}">
                                        <i class="feather icon-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Status --}}
                        <div class="col-md-3 mb-3">
                            <label for="status" class="field-label">{{ __('Status *') }}</label>
                            <select class="select2 form-control" name="status">
                                <option value="1" selected>{{ __('Active') }}</option>
                                <option value="0">{{ __('Deactive') }}</option>
                            </select>
                            <div class="errors text-danger" style="font-size: 11px;">{{ $errors->has('status') ? $errors->first('status') : '' }}</div>
                        </div>

                        {{-- IMEI --}}
                        @if (env('APP_IMEI') == 'yes')
                        <div class="col-md-3 mb-3">
                            <label for="imei" class="field-label">{{ __('Has IMEI / Serial') }}</label>
                            <select class="select2 form-control" name="imei">
                                <option value="0" selected>{{ __('No') }}</option>
                                <option value="1">{{ __('Yes') }}</option>
                            </select>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- 2. UNITS & INVENTORY SETTINGS --}}
            <div class="pos-modern-card">
                <div class="pos-modern-card-header">
                    <span class="pos-card-icon" style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);">
                        <i class="feather icon-layers"></i>
                    </span>
                    <h5>{{ __('Unit & Inventory Settings') }}</h5>
                </div>
                <div class="pos-modern-card-body">
                    <div class="row g-3">
                        @if(is_unit_enabled())
                        <div class="col-md-4 mb-3">
                            <label class="field-label">{{ __('Main Unit *') }}</label>
                            <select class="select2 form-control main_unit" name="unit_id">
                                @foreach ($units as $unit)
                                    <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="field-label">{{ __('Sub Unit') }}</label>
                            <select name="sub_unit_id" class="form-control sub_unit">
                                <option value="">{{ __('No Related Unit Found') }}</option>
                            </select>
                        </div>
                        @endif

                        <div class="{{ is_unit_enabled() ? 'col-md-4' : 'col-md-12' }} mb-3">
                            <label class="field-label">{{ __('Low Stock Alert Quantity') }}</label>
                            <input type="text" name="main_qty" value="" class="form-control" placeholder="{{ __('e.g. 5 Pcs') }}">
                        </div>

                        {{-- Variations (Size & Color) --}}
                        @if (env('APP_SC') == 'yes')
                            <div class="col-md-6 mb-3">
                                <div class="row align-items-end">
                                    <div class="col-10 pr-0">
                                        <label for="size" class="field-label">{{ __('Size Variations') }}</label>
                                        <select class="select2 product_size form-control" name="size[]" multiple data-placeholder="{{ __('Select Size(s)') }}">
                                            @foreach ($sizes as $size)
                                                <option value="{{ $size->id }}">{{ $size->size }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-2 pl-1">
                                        <button type="button" class="btn btn-quick-add" data-toggle="modal" data-target="#addSizeModal" title="{{ __('Add Size') }}">
                                            <i class="feather icon-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="row align-items-end">
                                    <div class="col-10 pr-0">
                                        <label for="color" class="field-label">{{ __('Color Variations') }}</label>
                                        <select class="select2 product_color form-control" name="color[]" multiple data-placeholder="{{ __('Select Color(s)') }}" onchange="updateColorImageInputs()">
                                            @foreach ($colors as $color)
                                                <option value="{{ $color->id }}">{{ $color->color }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-2 pl-1">
                                        <button type="button" class="btn btn-quick-add" data-toggle="modal" data-target="#addColorModal" title="{{ __('Add Color') }}">
                                            <i class="feather icon-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            {{-- Dynamic Color Images Uploader Container --}}
                            <div id="color_images_wrapper" class="col-12 mt-2" style="display: none;">
                                <div class="p-3 bg-light dark:bg-slate-900 border rounded-xl" style="border: 1px dashed #cbd5e1 !important;">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <label class="field-label mb-0 text-primary">
                                            <i class="feather icon-image mr-1"></i> {{ __('Color-Specific Images (কালার অনুযায়ী ছবি আপলোড)') }}
                                        </label>
                                        <small class="text-muted">{{ __('Upload image for each selected color') }}</small>
                                    </div>
                                    <div class="row g-3" id="color_images_container">
                                        {{-- Dynamically populated via JS --}}
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Branch Allocation --}}
                        @if (auth()->user()->branch_id == 1)
                            <div class="col-12 mt-2">
                                <label class="field-label">{{ __('Branch Availability *') }}</label>
                                <div class="branch-pill-box">
                                    <div class="custom-control custom-checkbox mb-2">
                                        <input type="checkbox" class="custom-control-input" id="select_all_branches" checked>
                                        <label class="custom-control-label font-weight-bold" for="select_all_branches">{{ __('Select All Branches') }}</label>
                                    </div>
                                    <hr class="my-2">
                                    <div class="d-flex flex-wrap gap-3" id="branch_checkbox_list">
                                        @foreach ($allBranch as $branch)
                                            <div class="custom-control custom-checkbox mr-3 mb-1">
                                                <input type="checkbox" class="custom-control-input branch-checkbox" name="branch_id[]" value="{{ $branch->id }}" id="branch_{{ $branch->id }}" checked>
                                                <label class="custom-control-label" for="branch_{{ $branch->id }}">{{ $branch->name }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="text-danger" style="font-size: 11px;">
                                        {{ $errors->has('branch_id') ? $errors->first('branch_id') : '' }}
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- 3. PRICING & COSTING CARD --}}
            <div class="pos-modern-card">
                <div class="pos-modern-card-header">
                    <span class="pos-card-icon" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                        <i class="feather icon-dollar-sign"></i>
                    </span>
                    <h5>{{ __('Pricing & Costing') }}</h5>
                </div>
                <div class="pos-modern-card-body">
                    <div class="row g-3">
                        <div class="col-md-3 mb-3">
                            <label for="purchase_price" class="field-label">{{ __('Purchase / Cost Price *') }}</label>
                            <div class="input-group">
                                <input type="number" step="any" class="form-control font-weight-bold" name="purchase_price" id="purchase_price" placeholder="0.00" required>
                                <div class="input-group-append">
                                    <span class="input-group-text bg-light text-muted" style="border-radius: 0 8px 8px 0; font-size: 11px;">Tk</span>
                                </div>
                            </div>
                            <div class="errors text-danger" style="font-size: 11px;">{{ $errors->has('purchase_price') ? $errors->first('purchase_price') : '' }}</div>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="field-label">{{ __('Regular Selling Price *') }}</label>
                            <div class="input-group">
                                <input type="number" step="any" class="form-control font-weight-bold" name="dis_selling_price" id="selling_price" placeholder="0.00" required>
                                <div class="input-group-append">
                                    <span class="input-group-text bg-light text-muted" style="border-radius: 0 8px 8px 0; font-size: 11px;">Tk</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="field-label">{{ __('Discount') }}</label>
                            <input type="text" class="form-control" name="discount" id="discount" placeholder="e.g. 10 or 10%">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="field-label">{{ __('Final Net Sale Price *') }}</label>
                            <div class="input-group">
                                <input type="number" step="any" class="form-control font-weight-bold bg-light" name="selling_price" id="discount_price" readonly placeholder="0.00">
                                <div class="input-group-append">
                                    <span class="input-group-text bg-light text-muted" style="border-radius: 0 8px 8px 0; font-size: 11px;">Tk</span>
                                </div>
                            </div>
                            <div id="price_error" class="text-danger font-weight-bold mt-1" style="display:none; font-size: 11.5px;">
                                <i class="fa fa-exclamation-triangle mr-1"></i> {{ __('Sale price cannot be below purchase price') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 4. WARRANTY COVERAGE --}}
            @if(is_warranty_enabled())
            <div class="pos-modern-card">
                <div class="pos-modern-card-header">
                    <span class="pos-card-icon" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                        <i class="feather icon-shield"></i>
                    </span>
                    <h5>{{ __('Warranty Coverage') }}</h5>
                </div>
                <div class="pos-modern-card-body">
                    <div class="row g-3">
                        <div class="col-md-4 mb-3">
                            <label class="field-label">{{ __('Warranty Preset / Type') }}</label>
                            <select class="form-control select2" name="warranty_id" id="product_warranty_id">
                                <option value="">{{ __('No Warranty / Custom') }}</option>
                                @foreach ($warranties ?? [] as $w)
                                    <option value="{{ $w->id }}" data-duration="{{ $w->duration }}" data-period="{{ $w->period }}">{{ $w->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="field-label">{{ __('Warranty Duration (Value)') }}</label>
                            <input type="number" name="warranty_value" id="product_warranty_value" class="form-control" placeholder="e.g. 1, 6, 12" min="0">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="field-label">{{ __('Warranty Unit') }}</label>
                            <select name="warranty_unit" id="product_warranty_unit" class="form-control select2">
                                <option value="Day">{{ __('Day') }}</option>
                                <option value="Month" selected>{{ __('Month') }}</option>
                                <option value="Year">{{ __('Year') }}</option>
                                <option value="Lifetime">{{ __('Lifetime') }}</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- 5. MEDIA & DESCRIPTION --}}
            <div class="pos-modern-card">
                <div class="pos-modern-card-header">
                    <span class="pos-card-icon" style="background: linear-gradient(135deg, #8b5cf6 0%, #6d28d9 100%);">
                        <i class="feather icon-image"></i>
                    </span>
                    <h5>{{ __('Product Media & Description') }}</h5>
                </div>
                <div class="pos-modern-card-body">
                    <div class="row g-3">
                        {{-- Main Featured Image --}}
                        <div class="col-md-6 mb-3">
                            <label class="field-label">{{ __('Primary Featured Image') }}</label>
                            <div class="image-dropzone-box" style="min-height: 100px;">
                                <input class="form-control image-uploadify" type="file" name="images" accept="image/*" onchange="readURL(this);" style="border: none !important; background: transparent !important;">
                                <div class="text-center">
                                    <img id="image" style="border-radius: 8px; object-fit: cover; border: 1px solid #cbd5e1; box-shadow: 0 2px 6px rgba(0,0,0,0.1);" src="{{ asset('backend/images/no_images.png') }}" width="100px" height="75px" />
                                </div>
                            </div>
                            <small class="text-muted">{{ __('Main thumbnail shown across POS and list views.') }}</small>
                        </div>

                        {{-- Additional Gallery Images --}}
                        <div class="col-md-6 mb-3">
                            <label class="field-label">
                                <i class="feather icon-grid text-primary mr-1"></i> {{ __('Multiple Gallery Images (গ্যালারি ছবি)') }}
                            </label>
                            <div class="p-2.5 bg-light dark:bg-slate-900 border rounded-xl" style="border: 1px dashed #cbd5e1 !important; min-height: 100px;">
                                <div class="custom-file mb-2">
                                    <input type="file" name="gallery_images[]" id="gallery_images_input" multiple accept="image/*" class="custom-file-input" onchange="previewGalleryImages(this)">
                                    <label class="custom-file-label text-truncate" for="gallery_images_input">{{ __('Choose multiple photos...') }}</label>
                                </div>
                                <div id="gallery_preview_container" class="d-flex flex-wrap gap-2 pt-1">
                                    {{-- Dynamic gallery previews --}}
                                </div>
                            </div>
                            <small class="text-muted">{{ __('Select multiple photos at once for product gallery.') }}</small>
                        </div>

                        <div class="col-md-12">
                            <label for="description" class="field-label">{{ __('Product Description / Specs') }}</label>
                            <textarea class="form-control summernote" id="description" name="description" rows="4"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 6. ACTION SUBMIT BAR --}}
            <div class="text-center mb-5">
                <button type="reset" class="btn btn-secondary mr-2" style="border-radius: 10px; padding: 11px 24px; font-weight: 600;">
                    <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                </button>
                <button id="submitBtn" class="btn btn-product-submit" type="submit">
                    <i class="feather icon-check-circle"></i> {{ __('Save Product') }}
                </button>
            </div>
        </form>
    </div>
    <script>
        document.getElementById('selling_price').addEventListener('input', calculateDiscount);
        document.getElementById('discount').addEventListener('input', calculateDiscount);
        function calculateDiscount() {
            let sale = parseFloat(document.getElementById('selling_price').value) || 0;
            let discountVal = document.getElementById('discount').value.toString();
            let discount = 0;

            if (discountVal.includes('%')) {
                let percent = parseFloat(discountVal.replace('%', '')) || 0;
                discount = (sale * percent) / 100;
            } else {
                discount = parseFloat(discountVal) || 0;
            }

            let finalPrice = sale - discount;
            if (finalPrice < 0) {
                finalPrice = 0;
            }
            document.getElementById('discount_price').value = finalPrice.toFixed(2);
        }
    </script>
    {{-- Add Category Modal --}}
    <form action="#" id="categoryForm" method="POST">
        @csrf
        <x-another-modal title="{{ __('Add Category') }}" sizeClass="modal-md">
            <x-input label="{{ __('Category Name *') }}" type="text" name="name" placeholder="{{ __('Enter Category Name') }}" required />
            @if (auth()->user()->branch_id == 1)
                <div class="mb-3 col-md-12">
                    <label class="form-label fw-bold mb-1">{{ __('Branch *') }}</label>
                    <select name="branch_id[]" class="form-control select2" multiple style="width: 100%">
                        @foreach ($allBranch as $branch_item)
                            <option value="{{ $branch_item->id }}">{{ $branch_item->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
        </x-another-modal>
    </form>

    {{-- Add Brand Modal --}}
    <form action="#" id="brandForm" method="POST">
        @csrf
        <x-add-modal title="{{ __('Add Brand') }}" sizeClass="modal-md">
            <x-input label="{{ __('Brand Name *') }}" type="text" name="name" placeholder="{{ __('Enter Brand Name') }}" required />
            @if (auth()->user()->branch_id == 1)
                <div class="mb-3 col-md-12">
                    <label class="form-label fw-bold mb-1">{{ __('Branch *') }}</label>
                    <select name="branch_id[]" class="form-control select2" multiple style="width: 100%">
                        @foreach ($allBranch as $branch_item)
                            <option value="{{ $branch_item->id }}">{{ $branch_item->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
        </x-add-modal>
    </form>
    <div class="modal fade" id="addSizeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="addSizeForm">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">{{ __('Add New Size') }}</h5>
                        <!-- ✅ Close button in header -->
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label ml-3">{{ __('Size Name') }}</label>
                            <input type="text" class="form-control" name="size_name" id="size_name"
                                placeholder="{{ __('Size Name') }}">
                        </div>
                        <div id="sizeError" class="text-danger"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn cancel_btn" data-dismiss="modal">{{ __('Close') }}</button>
                        <button type="submit" class="btn save_btn">{{ __('Save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- color Modal -->
    <div class="modal fade" id="addColorModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="addColorForm">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">{{ __('Add New Color') }}</h5>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label ml-3"> {{ __('Color Name') }} </label>
                            <input type="text" class="form-control" name="color_name" placeholder="{{ __('Color Name') }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn cancel_btn" data-dismiss="modal">{{ __('Close') }}</button>
                        <button type="submit" class="btn save_btn">{{ __('Save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('js')
    <script>
        // toastr compatibility wrapper for ToastMagic
        if (typeof toastr === 'undefined') {
            window.toastr = {
                success: function(msg) {
                    if (typeof window.toastMagic !== 'undefined') {
                        window.toastMagic.success(msg);
                    } else if (typeof ToastMagic !== 'undefined') {
                        (new ToastMagic()).success(msg);
                    } else {
                        console.log('Success:', msg);
                    }
                },
                error: function(msg) {
                    if (typeof window.toastMagic !== 'undefined') {
                        window.toastMagic.error(msg);
                    } else if (typeof ToastMagic !== 'undefined') {
                        (new ToastMagic()).error(msg);
                    } else {
                        console.error('Error:', msg);
                    }
                }
            };
        }

        $(document).ready(function() {

            $('#addColorForm').on('submit', function(e) {
                e.preventDefault();

                $.ajax({
                    url: "{{ route('color.ajaxStore') }}",
                    type: "POST",
                    data: $(this).serialize(),
                    success: function(response) {

                        // Modal hide
                        $('#addColorModal').modal('hide');
                        $('#addColorForm')[0].reset();
                        $('#colorError').text('');
                        if (response.color) {
                            // Create new option
                            var newOption = new Option(response.color.color_name, response.color
                                .id, false, false);

                            // Append to select2
                            $('select.product_color').append(newOption);

                            // ✅ Get current selected values
                            var currentValues = $('select.product_color').val() || [];

                            // ✅ Add new value to selected values array
                            currentValues.push(response.color.id.toString());

                            // ✅ Set multiple values
                            $('select.product_color').val(currentValues).trigger('change');

                            // Refresh select2
                            $('select.product_color').trigger('change.select2');
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            $('#colorError').text(xhr.responseJSON.errors.color_name[0]);
                        } else {
                            toastr.error('Something went wrong!');
                        }
                    }
                });
            });
        });
    </script>
    <script>
        $(document).ready(function() {

            $('#addSizeForm').on('submit', function(e) {
                e.preventDefault();

                $.ajax({
                    url: "{{ route('size.ajaxStore') }}",
                    type: "POST",
                    data: $(this).serialize(),
                    success: function(response) {

                        // Modal hide
                        $('#addSizeModal').modal('hide');
                        $('#addSizeForm')[0].reset();
                        $('#sizeError').text('');

                        // ✅ Dynamically add new option to select2 WITHOUT page reload
                        if (response.size) {
                            // Create new option
                            var newOption = new Option(response.size.size_name, response.size
                                .id, false, false);

                            // Append to select2
                            $('select.product_size').append(newOption);

                            // ✅ Get current selected values
                            var currentValues = $('select.product_size').val() || [];

                            // ✅ Add new value to selected values array
                            currentValues.push(response.size.id.toString());

                            // ✅ Set multiple values
                            $('select.product_size').val(currentValues).trigger('change');

                            // Refresh select2
                            $('select.product_size').trigger('change.select2');
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            $('#sizeError').text(xhr.responseJSON.errors.size_name[0]);
                        } else {
                            toastr.error('Something went wrong!');
                        }
                    }
                });
            });
        });
    </script>


    {{-- JavaScript --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectAll = document.getElementById('select_all_branches');
            const checkboxes = document.querySelectorAll('.branch-checkbox');

            selectAll.addEventListener('change', function() {
                checkboxes.forEach(checkbox => {
                    checkbox.checked = selectAll.checked;
                });
            });

            // Sync "Select All" if all are manually selected/deselected
            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    selectAll.checked = [...checkboxes].every(cb => cb.checked);
                });
            });
        });
    </script>

    <script type="text/javascript">
        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#image')
                        .attr('src', e.target.result)
                        .width(120)
                        .height(80);
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
    <script>
        $(document).ready(function() {
            // Attach input/change event listeners for all price & discount fields
            $('#purchase_price, #selling_price, #discount_price, #discount').on('input change', function() {
                var purchasePrice = parseFloat($('#purchase_price').val()) || 0;
                var sellingPrice = parseFloat($('#discount_price').val());
                if (isNaN(sellingPrice) || sellingPrice === 0) {
                    sellingPrice = parseFloat($('#selling_price').val()) || 0;
                }

                // Check if purchase price is greater than selling price (only if selling price is entered)
                if (sellingPrice > 0 && purchasePrice > sellingPrice) {
                    $('#price_error').show(); // Show error message
                    $('#submitBtn').attr('disabled', true); // Disable submit button
                } else {
                    $('#price_error').hide(); // Hide error message
                    $('#submitBtn').attr('disabled', false); // Enable submit button
                }
            });
        });
    </script>
    <script>
        //category modal ajax code
        $(document).ready(function() {
            $('#categoryForm').on('submit', function(e) {
                e.preventDefault(); // Prevent the default form submission

                $.ajax({
                    url: "{{ route('category.store') }}", // Define the route for submission
                    method: 'POST',
                    data: $(this).serialize(), // Serialize form data
                    success: function(response) {
                        $('#addModal1').modal('hide');
                        $('#categoryForm')[0].reset();
                        // Reset and reload the dropdown with Select2 re-initialization
                        if ($('#categoryId').data('select2')) {
                            $('#categoryId').select2('destroy');
                        }
                        $('#categoryId').load(location.href + ' #categoryId>*', function() {
                            $('#categoryId').select2({ width: '100%' });
                            toastr.success(response.message || 'Category created successfully');
                        });
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            if (errors && errors.name) {
                                toastr.error(errors.name[0]);
                            } else {
                                toastr.error('Validation failed!');
                            }
                        } else {
                            toastr.error('Something went wrong!');
                        }
                    }
                });
            });
        });
    </script>
    <script>
        //Brand modal ajax code
        $(document).ready(function() {
            $('#brandForm').on('submit', function(e) {
                e.preventDefault(); // Prevent the default form submission

                $.ajax({
                    url: "{{ route('brand.store') }}", // Define the route for submission
                    method: 'POST',
                    data: $(this).serialize(), // Serialize form data
                    success: function(response) {
                        $('#addModal').modal('hide');
                        $('#brandForm')[0].reset();
                        // Reset and reload the dropdown with Select2 re-initialization
                        if ($('#brandId').data('select2')) {
                            $('#brandId').select2('destroy');
                        }
                        $('#brandId').load(location.href + ' #brandId>*', function() {
                            $('#brandId').select2({ width: '100%' });
                            toastr.success(response.message || 'Brand created successfully');
                        });
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            if (errors && errors.name) {
                                toastr.error(errors.name[0]);
                            } else {
                                toastr.error('Validation failed!');
                            }
                        } else {
                            toastr.error('Something went wrong!');
                        }
                    }
                });
            });
        });
    </script>
    <script>
        $('.main_unit').change(function() {
            $('.sub_unit').html('<option value="">{{ __('No Related Unit Found') }}</option>');
            var main_unit_id = $(this).find(':selected').val();
            var main_unit_text = $(this).find(':selected').text();

            let url = "{{ route('product-unit', 'my_id') }}".replace('my_id', main_unit_id);

            $.ajax({
                url: url,
                method: 'GET',
                success: function(data) {
                    if (data) {
                        var sub_value = '<option value="">{{ __('Select Unit') }}</option><option value="' + data
                            .related_unit_id + '">' + data.related_unit.name + '</option>';
                        $('.sub_unit').html(sub_value);

                        // Opening Stock
                        var opening_stock = "";
                        opening_stock +=
                            `<input type="text" name="main_qty" value="" class="form-control col" placeholder="${main_unit_text}">`;
                        $('.opening_stocks').html(opening_stock);
                    } else {
                        $('.sub_unit').html('<option value="" selected>{{ __('No Related Unit Found') }}</option>');
                        // opening Stock

                        var opening_stock =
                            `<input type="text" name="main_qty" value="" class="form-control col" placeholder="${main_unit_text}">`;
                        $('.opening_stocks').html(opening_stock);
                    }
                }
            });
        });

        $('.sub_unit').change(function() {
            var sub_unit_id = $(this).find(':selected').val();
            var sub_unit_text = $(this).find(':selected').text();

            var main_unit_id = $('.main_unit').find(':selected').val();
            var main_unit_text = $('.main_unit').find(':selected').text();
            var opening_stock = '';
            if (sub_unit_id == "") {
                opening_stock =
                    `<input type="text" name="main_qty" value="" class="form-control col" placeholder="${main_unit_text}">`;
            } else {
                opening_stock +=
                    `<input type="text" name="main_qty" value="" class="form-control col" placeholder="${main_unit_text}" style="margin-right:5px;">`;
                opening_stock +=
                    `<input type="text" name="sub_qty" value="" class="form-control col" placeholder="${sub_unit_text}">`;
            }

            $('.opening_stocks').html(opening_stock);

        });
    </script>
    <script>
        $(document).ready(function() {
            if ($.fn.summernote) {
                $('#description').summernote({
                    placeholder: '{{ __("Enter Description...") }}',
                    tabsize: 2,
                    height: 150,
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'underline', 'clear']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['table', ['table']],
                        ['insert', ['link', 'picture']],
                        ['view', ['fullscreen', 'codeview']]
                    ]
                });
            }

            // Fix Select2 focus and dropdown issue inside Bootstrap modals
            $('#addModal, #addModal1').on('shown.bs.modal', function () {
                $(this).find('.select2').select2({
                    dropdownParent: $(this),
                    width: '100%',
                    placeholder: 'Select Branches',
                    allowClear: true
                });
            });

            // Dynamic Subcategory population
            $('#categoryId').on('change', function() {
                var category_id = $(this).val();
                var $subSelect = $('#subCategoryId');
                if ($subSelect.length) {
                    if (category_id) {
                        $.ajax({
                            url: "{{ route('sub-category.by-category') }}",
                            type: "GET",
                            data: { category_id: category_id },
                            success: function(data) {
                                $subSelect.empty().append('<option value="">{{ __("Select Sub Category") }}</option>');
                                $.each(data, function(key, value) {
                                    $subSelect.append('<option value="' + value.id + '">' + value.name + '</option>');
                                });
                                $subSelect.trigger('change');
                            }
                        });
                    }
                }
            });

            // Warranty auto-fill on preset selection
            $('#product_warranty_id').on('change', function() {
                var selected = $(this).find('option:selected');
                var duration = selected.data('duration');
                var period = selected.data('period');
                if (duration !== undefined && duration !== null && duration !== '') {
                    $('#product_warranty_value').val(duration);
                } else {
                    $('#product_warranty_value').val('');
                }
                if (period) {
                    $('#product_warranty_unit').val(period).trigger('change');
                }
            });

            // Initialize color variation images on change
            $('.product_color').on('change', function() {
                updateColorImageInputs();
            });
        });

        /* =========================================================================
           COLOR-SPECIFIC VARIATION IMAGES DYNAMIC HANDLER
           ========================================================================= */
        function updateColorImageInputs() {
            const selectedColors = [];
            $('.product_color option:selected').each(function() {
                const id = $(this).val();
                const text = $(this).text().trim();
                if (id) {
                    selectedColors.push({ id: id, name: text });
                }
            });

            const container = $('#color_images_container');
            const wrapper = $('#color_images_wrapper');

            if (selectedColors.length === 0) {
                wrapper.slideUp(200);
                return;
            }

            wrapper.slideDown(200);

            // Keep existing items if still selected
            const existingColorIds = [];
            container.find('.color-img-card').each(function() {
                const cId = $(this).data('color-id');
                if (!selectedColors.some(c => c.id == cId)) {
                    $(this).remove();
                } else {
                    existingColorIds.push(String(cId));
                }
            });

            // Add newly selected colors
            selectedColors.forEach(function(col) {
                if (!existingColorIds.includes(String(col.id))) {
                    const html = `
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3 color-img-card" data-color-id="${col.id}" id="color_card_${col.id}">
                            <div class="p-2.5 bg-white dark:bg-slate-800 border rounded-xl shadow-xs h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex align-items-center justify-content-between mb-2 pb-1 border-bottom">
                                        <span class="badge badge-primary px-2 py-1 font-weight-bold" style="font-size: 11.5px;">
                                            <i class="feather icon-droplet mr-1"></i>${col.name}
                                        </span>
                                        <small class="text-muted font-mono" style="font-size: 10px;">ID: ${col.id}</small>
                                    </div>
                                    <div class="text-center my-2">
                                        <div class="color-preview-box" id="prev_box_${col.id}" style="width: 100%; height: 95px; border-radius: 8px; border: 1px dashed #cbd5e1; background: #f8fafc; display: flex; align-items: center; justify-content: center; overflow: hidden; position: relative;">
                                            <img id="color_preview_${col.id}" src="{{ asset('backend/images/no_images.png') }}" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <label class="btn btn-sm btn-outline-primary btn-block mb-1 cursor-pointer font-weight-bold" style="border-radius: 6px; font-size: 11.5px; padding: 5px 8px;">
                                        <i class="feather icon-upload mr-1"></i> {{ __('Select Image') }}
                                        <input type="file" name="color_images[${col.id}]" accept="image/*" style="display: none;" onchange="previewColorImage(this, '${col.id}')">
                                    </label>
                                    <button type="button" class="btn btn-sm btn-light btn-block text-danger border-0" style="font-size: 11px; padding: 2px;" onclick="clearColorImage('${col.id}')">
                                        <i class="feather icon-trash-2 mr-1"></i> {{ __('Clear') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                    container.append(html);
                }
            });
        }

        function previewColorImage(input, colorId) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#color_preview_' + colorId).attr('src', e.target.result);
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function clearColorImage(colorId) {
            const card = $('#color_card_' + colorId);
            card.find('input[type="file"]').val('');
            $('#color_preview_' + colorId).attr('src', "{{ asset('backend/images/no_images.png') }}");
        }

        /* =========================================================================
           PRODUCT GALLERY MULTI-IMAGE PREVIEW HANDLER
           ========================================================================= */
        function previewGalleryImages(input) {
            const container = $('#gallery_preview_container');
            if (input.files && input.files.length > 0) {
                Array.from(input.files).forEach((file) => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const previewId = 'gal_' + Date.now() + '_' + Math.random().toString(36).substr(2, 5);
                        const html = `
                            <div class="gallery-preview-item position-relative mb-2 mr-2" id="${previewId}" style="width: 80px; height: 80px; border-radius: 8px; border: 1px solid #cbd5e1; overflow: hidden; background: #ffffff; box-shadow: 0 2px 6px rgba(0,0,0,0.08); display: inline-block;">
                                <img src="${e.target.result}" style="width: 100%; height: 100%; object-fit: cover;">
                                <button type="button" class="btn btn-danger btn-xs position-absolute" style="top: 2px; right: 2px; border-radius: 50%; width: 18px; height: 18px; padding: 0; display: flex; align-items: center; justify-content: center; font-size: 11px; line-height: 1;" onclick="$('#${previewId}').remove();" title="{{ __('Remove') }}">
                                    &times;
                                </button>
                            </div>
                        `;
                        container.append(html);
                    };
                    reader.readAsDataURL(file);
                });
            }
        }
    </script>
@endpush

@extends('backend.layouts.master')
@section('page-title', __('Landing Hardware & Dynamic Price Manager'))

@section('content')
<div class="container-fluid py-3">
    
    <!-- Top Action Bar -->
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap: 12px;">
        <div>
            <div class="d-flex align-items-center gap-2">
                <h4 class="font-weight-bold mb-0" style="color: #872c00;">
                    <i class="fas fa-shopping-bag mr-1"></i> {{ __('Landing Hardware Products & Live Price Manager') }}
                </h4>
                <span class="badge badge-danger font-weight-bold px-2 py-1" style="border-radius: 6px; font-size: 11px;">
                    <i class="fas fa-shield-alt mr-1"></i> SUPERADMIN ONLY
                </span>
            </div>
            <p class="text-muted small mb-0 mt-1">
                {{ __('Manage POS hardware devices, live sales prices, discounts, stock availability badges, and studio photos shown on the homepage.') }}
            </p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ url('/#hardware-section') }}" target="_blank" class="btn btn-sm btn-outline-secondary font-weight-bold px-3" style="border-radius: 8px;">
                <i class="fas fa-external-link-alt mr-1"></i> {{ __('View Live Landing Page') }}
            </a>
            <button type="button" onclick="autoFixAllPhotos()" id="btnAutoFixAllPhotos" class="btn btn-sm text-white font-weight-bold px-3 shadow-sm" style="background: #0284c7; border-radius: 8px;" title="অনলাইন থেকে সব ভুল ছবি ও মডেলের আসল ছবি অটো ডাউনলোড করুন">
                <i class="fas fa-magic mr-1"></i> <span class="btn-text">সব ভুল ছবি ১-ক্লিকে ঠিক করুন (Auto-Fix Photos)</span>
                <span class="spinner-border spinner-border-sm ml-1 d-none" role="status"></span>
            </button>
            <form action="{{ route('saas.landing-products.reset') }}" method="POST" onsubmit="return confirm('Are you sure you want to reset all products to factory defaults?');" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger font-weight-bold px-3" style="border-radius: 8px;">
                    <i class="fas fa-undo mr-1"></i> {{ __('Reset Defaults') }}
                </button>
            </form>
            <button type="button" class="btn btn-sm text-white font-weight-bold px-3 shadow-sm" style="background: #872c00; border-radius: 8px;" data-toggle="modal" data-target="#addProductModal">
                <i class="fas fa-plus mr-1"></i> {{ __('Add New Product') }}
            </button>
        </div>
    </div>

    <!-- Alert Feedback -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert" style="border-radius: 10px; background: #e6f9f0; color: #0e8a56;">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert" style="border-radius: 10px;">
            <i class="fas fa-exclamation-triangle mr-2"></i> {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- AI 1-Click Quick Importer Banner Card -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px; background: linear-gradient(135deg, #fff9f5 0%, #ffffff 100%); border-left: 4px solid #872c00 !important;">
        <div class="card-body p-3 p-md-4">
            <div class="row align-items-center">
                <div class="col-lg-4 mb-3 mb-lg-0">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="badge text-white px-2 py-1 font-weight-bold" style="background: #872c00; border-radius: 6px; font-size: 11px;">
                            <i class="fas fa-magic mr-1"></i> GEMINI AI MAGIC
                        </span>
                        <span class="text-success small font-weight-bold"><i class="fas fa-bolt mr-1"></i> Auto-Fetch & HD Image</span>
                    </div>
                    <h6 class="font-weight-bold text-dark mb-1">{{ __('1-Click Auto Product Importer from Link') }}</h6>
                    <p class="text-muted small mb-0">
                        {{ __('Paste any product link (Daraz, StarTech, Ryans, Amazon, Techland etc.) to automatically extract Bangla/English titles, prices, specs & HD white-bg photo.') }}
                    </p>
                </div>
                <div class="col-lg-8">
                    <form id="quickAiImportForm" onsubmit="event.preventDefault(); runTopBarAiExtract();">
                        <div class="input-group shadow-sm" style="border-radius: 10px; overflow: hidden;">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-white border-right-0 text-muted px-3">
                                    <i class="fas fa-link text-warning"></i>
                                </span>
                            </div>
                            <input type="text" 
                                   id="topBarAiInput" 
                                   class="form-control form-control-lg border-left-0 border-right-0 font-weight-bold" 
                                   placeholder="যেকোনো ওয়েবসাইট বা পণ্যের লিংক পেস্ট করুন (যেমন: https://startech.com.bd/...)" 
                                   style="font-size: 14px;" 
                                   required>
                            <div class="input-group-append">
                                <button type="submit" id="topBarAiBtn" class="btn text-white font-weight-bold px-3 px-md-4 d-flex align-items-center" style="background: #872c00;">
                                    <i class="fas fa-robot mr-2"></i>
                                    <span class="btn-text">{{ __('Auto Fetch with AI') }}</span>
                                    <span class="spinner-border spinner-border-sm ml-2 d-none" role="status" aria-hidden="true"></span>
                                </button>
                            </div>
                        </div>
                    </form>
                    <div id="topBarAiStatus" class="small mt-2 font-weight-bold text-primary d-none">
                        <i class="fas fa-spinner fa-spin mr-1"></i> <span>{{ __('AI is analyzing product page, extracting specs & generating HD photo...') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Hardware Products Grid / Table -->
    <div class="card border-0 shadow-sm rounded-lg overflow-hidden mb-4">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="font-weight-bold mb-0 text-dark">
                <i class="fas fa-cubes text-muted mr-1"></i> {{ __('Active Hardware Catalog Items') }} ({{ count($products) }})
            </h6>
            <span class="text-muted small">
                <i class="fas fa-info-circle mr-1 text-primary"></i> {{ __('Instant Price Update: Edit price in box & click checkmark (✓)') }}
            </span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="hardwareProductsTable">
                <thead class="thead-light" style="background: #f8fafc;">
                    <tr class="text-uppercase text-muted small">
                        <th style="width: 50px;" class="text-center">#</th>
                        <th style="width: 100px;">{{ __('Photo') }}</th>
                        <th>{{ __('Product Title & Specs') }}</th>
                        <th style="width: 150px;">{{ __('Category') }}</th>
                        <th style="width: 220px;">{{ __('Live Price & Regular (৳)') }}</th>
                        <th style="width: 130px;">{{ __('Badges') }}</th>
                        <th style="width: 90px;" class="text-center">{{ __('Status') }}</th>
                        <th style="width: 130px;" class="text-center">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $index => $item)
                    @php
                        $regularPrice = (float)($item['regular_price'] ?? ($item['price'] * 1.2));
                        $salePrice = (float)($item['price'] ?? 0);
                        $savings = max(0, $regularPrice - $salePrice);
                        $imageUrl = (!empty($item['image']) && file_exists(public_path($item['image']))) 
                            ? asset($item['image']) 
                            : asset('backend/images/hardware/pos_thermal_printer.jpg');
                    @endphp
                    <tr id="row-product-{{ $item['id'] }}">
                        <td class="text-center font-weight-bold text-muted">{{ $item['sort_order'] ?? ($index + 1) }}</td>
                        <td>
                            <div class="p-1 rounded border bg-white shadow-xs d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                                <img src="{{ $imageUrl }}" alt="{{ $item['name_bn'] }}" class="img-fluid" style="max-height: 60px; max-width: 60px; object-fit: contain;">
                            </div>
                            <button type="button" onclick="autoFetchRowPhoto({{ $item['id'] }}, this)" class="btn btn-xs btn-outline-info mt-1 px-1 py-0 w-100" style="font-size: 10px; border-radius: 4px;" title="অনলাইন থেকে সঠিক ছবি ডাউনলোড করুন">
                                <i class="fas fa-sync-alt"></i> <span class="btn-text">Auto Photo</span>
                                <span class="spinner-border spinner-border-sm d-none" style="width: 10px; height: 10px;" role="status"></span>
                            </button>
                        </td>
                        <td>
                            <div class="font-weight-bold text-dark" style="font-size: 14.5px;">{{ $item['name_bn'] }}</div>
                            @if(!empty($item['name_en']) && $item['name_en'] !== $item['name_bn'])
                                <div class="text-muted small font-italic">{{ $item['name_en'] }}</div>
                            @endif
                            <div class="text-muted small mt-1" style="font-size: 11.5px;">
                                <i class="fas fa-microchip text-primary mr-1"></i> {{ $item['specs_bn'] ?? '—' }}
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-light border text-dark px-2 py-1 font-weight-bold" style="font-size: 11px;">
                                {{ $item['category_bn'] ?? 'পিওএস হার্ডওয়্যার' }}
                            </span>
                        </td>
                        <td>
                            <!-- Quick Price Edit Form Box -->
                            <div class="p-2 rounded bg-light border">
                                <div class="d-flex align-items-center gap-1 mb-1">
                                    <span class="small font-weight-bold text-success">৳</span>
                                    <input type="number" 
                                           id="quick-price-{{ $item['id'] }}" 
                                           value="{{ (int)$salePrice }}" 
                                           class="form-control form-control-sm font-weight-bold text-dark px-2 text-right" 
                                           style="width: 100px; height: 30px; font-size: 13px;" 
                                           title="Sale Price">
                                    <button type="button" 
                                            onclick="saveQuickPrice({{ $item['id'] }})" 
                                            class="btn btn-sm btn-success p-0 px-2" 
                                            style="height: 30px;" 
                                            title="Save Price">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </div>
                                <div class="d-flex align-items-center justify-content-between text-muted" style="font-size: 11px;">
                                    <span>Regular: ৳ <input type="number" id="quick-regular-{{ $item['id'] }}" value="{{ (int)$regularPrice }}" class="border-0 bg-transparent text-muted font-weight-bold" style="width: 60px; outline: none;" onchange="saveQuickPrice({{ $item['id'] }})"></span>
                                    <span class="text-danger font-weight-bold">Save: ৳ {{ number_format($savings, 0) }}</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if(!empty($item['badge_left']))
                                <span class="badge badge-primary px-2 py-1 d-block mb-1" style="font-size: 10.5px;">{{ $item['badge_left'] }}</span>
                            @endif
                            <span class="badge badge-{{ ($item['badge_right'] ?? '') == 'ইন স্টক' ? 'success' : 'warning' }} px-2 py-1" style="font-size: 10.5px;">
                                {{ $item['badge_right'] ?? 'ইন স্টক' }}
                            </span>
                        </td>
                        <td class="text-center">
                            @if($item['is_active'] ?? true)
                                <span class="badge badge-success px-2 py-1 font-weight-bold" style="border-radius: 6px; font-size: 11px;">
                                    <i class="fas fa-check-circle mr-1"></i> Active
                                </span>
                            @else
                                <span class="badge badge-secondary px-2 py-1 font-weight-bold" style="border-radius: 6px; font-size: 11px;">
                                    Inactive
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-outline-primary" data-toggle="modal" data-target="#editModal{{ $item['id'] }}" title="Edit Full Details">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('saas.landing-products.destroy', $item['id']) }}" method="POST" onsubmit="return confirm('Remove this product from the landing page?');" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <!-- Edit Product Modal -->
                    <div class="modal fade" id="editModal{{ $item['id'] }}" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                            <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
                                <form action="{{ route('saas.landing-products.update', $item['id']) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-header text-white" style="background: #872c00; border-top-left-radius: 12px; border-top-right-radius: 12px;">
                                        <h5 class="modal-title font-weight-bold">
                                            <i class="fas fa-edit mr-1"></i> {{ __('Edit Hardware Product') }}: {{ $item['name_bn'] }}
                                        </h5>
                                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="row">
                                            <div class="col-md-7">
                                                <div class="form-group mb-3">
                                                    <label class="font-weight-bold small text-dark">{{ __('Product Name (Bangla)') }} <span class="text-danger">*</span></label>
                                                    <input type="text" name="name_bn" value="{{ $item['name_bn'] }}" class="form-control" required>
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label class="font-weight-bold small text-dark">{{ __('Product Name (English)') }}</label>
                                                    <input type="text" name="name_en" value="{{ $item['name_en'] ?? '' }}" class="form-control">
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label class="font-weight-bold small text-dark">{{ __('Category Badge Text') }}</label>
                                                    <input type="text" name="category_bn" value="{{ $item['category_bn'] ?? '' }}" class="form-control" placeholder="যেমন: থার্মাল পিওএস প্রিন্টার">
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label class="font-weight-bold small text-dark">{{ __('Specifications / Short Subtitle') }}</label>
                                                    <textarea name="specs_bn" class="form-control" rows="2" placeholder="USB + LAN ডুয়াল পোর্ট • ২০০ মিমি/সেকেন্ড আল্ট্রা ফাস্ট প্রিন্ট">{{ $item['specs_bn'] ?? '' }}</textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="form-group mb-3">
                                                    <label class="font-weight-bold small text-dark">{{ __('Sale Price (৳)') }} <span class="text-danger">*</span></label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text font-weight-bold">৳</span></div>
                                                        <input type="number" name="price" value="{{ (int)$salePrice }}" class="form-control font-weight-bold" required min="0">
                                                    </div>
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label class="font-weight-bold small text-dark">{{ __('Regular / Cross-out Price (৳)') }}</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text font-weight-bold">৳</span></div>
                                                        <input type="number" name="regular_price" value="{{ (int)$regularPrice }}" class="form-control" min="0">
                                                    </div>
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label class="font-weight-bold small text-dark">{{ __('Left Promo Badge') }}</label>
                                                    <input type="text" name="badge_left" value="{{ $item['badge_left'] ?? '' }}" class="form-control" placeholder="যেমন: বেস্ট সেলার, হট ডিল -২৫%">
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label class="font-weight-bold small text-dark">{{ __('Stock Status Badge') }}</label>
                                                    <select name="badge_right" class="form-control">
                                                        <option value="ইন স্টক" {{ ($item['badge_right'] ?? '') == 'ইন স্টক' ? 'selected' : '' }}>ইন স্টক</option>
                                                        <option value="প্রি-অর্ডার" {{ ($item['badge_right'] ?? '') == 'প্রি-অর্ডার' ? 'selected' : '' }}>প্রি-অর্ডার</option>
                                                        <option value="স্টক আউট" {{ ($item['badge_right'] ?? '') == 'স্টক আউট' ? 'selected' : '' }}>স্টক আউট</option>
                                                    </select>
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label class="font-weight-bold small text-dark">{{ __('Display Sort Order') }}</label>
                                                    <input type="number" name="sort_order" value="{{ $item['sort_order'] ?? ($index + 1) }}" class="form-control" min="1">
                                                </div>
                                            </div>
                                            <div class="col-12 mt-2">
                                                <div class="form-group mb-0 p-3 rounded bg-light border">
                                                    <label class="font-weight-bold small text-dark d-block mb-2">{{ __('Product Photo (Clean Studio White Background Recommended)') }}</label>
                                                    <div class="d-flex align-items-center gap-3">
                                                        <img src="{{ $imageUrl }}" class="rounded border p-1 bg-white" style="width: 60px; height: 60px; object-fit: contain;">
                                                        <div class="flex-grow-1">
                                                            <input type="file" name="image_file" class="form-control-file" accept="image/*">
                                                            <small class="text-muted d-block mt-1">Recommended: 800x800 square JPG/PNG with solid white background.</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer bg-light">
                                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">{{ __('Cancel') }}</button>
                                        <button type="submit" class="btn text-white btn-sm font-weight-bold px-4" style="background: #872c00;">
                                            <i class="fas fa-save mr-1"></i> {{ __('Save Changes') }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="fas fa-box-open fa-3x mb-3 text-muted"></i>
                            <p class="mb-0">{{ __('No hardware products found.') }}</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Add Product Modal (With AI Auto-Fetch Integration) -->
<div class="modal fade" id="addProductModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <form action="{{ route('saas.landing-products.store') }}" method="POST" enctype="multipart/form-data" id="addProductForm">
                @csrf
                <input type="hidden" name="ai_image_path" id="modal_ai_image_path" value="">

                <div class="modal-header text-white" style="background: #872c00;">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-plus-circle mr-1"></i> {{ __('Add New Landing Hardware Product') }}
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                
                <div class="modal-body p-4">
                    
                    <!-- AI Auto-Fetch Assistant Box inside Modal -->
                    <div class="p-3 mb-4 rounded border" style="background: #fff8f5; border-color: #ffd8c7 !important;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="font-weight-bold mb-0 text-dark small">
                                <i class="fas fa-magic mr-1" style="color: #872c00;"></i> 
                                <span style="color: #872c00;">{{ __('AI 1-Click Auto Fill from URL / Product Link') }}</span>
                            </label>
                            <span class="badge badge-warning text-dark font-weight-bold px-2 py-0" style="font-size: 10px;">
                                Gemini 3.8 Flash
                            </span>
                        </div>
                        <div class="input-group">
                            <input type="text" 
                                   id="modalAiUrlInput" 
                                   class="form-control form-control-sm" 
                                   placeholder="যেকোনো সাইটের প্রোডাক্টের লিংক পেস্ট করুন (যেমন: Daraz, StarTech, Ryans, Amazon...)" 
                                   style="font-size: 13px;">
                            <div class="input-group-append">
                                <button type="button" id="modalAiExtractBtn" class="btn btn-sm text-white font-weight-bold px-3 d-flex align-items-center" style="background: #872c00;">
                                    <i class="fas fa-bolt mr-1"></i>
                                    <span class="btn-text">{{ __('Auto-Fetch') }}</span>
                                    <span class="spinner-border spinner-border-sm ml-1 d-none" role="status" aria-hidden="true"></span>
                                </button>
                            </div>
                        </div>
                        <div id="modalAiStatus" class="small mt-2 font-weight-bold text-primary d-none">
                            <i class="fas fa-spinner fa-spin mr-1"></i> <span>{{ __('AI is analyzing page, extracting specs & generating HD photo...') }}</span>
                        </div>
                    </div>

                    <!-- AI Downloaded Photo Live Preview Box -->
                    <div id="modalAiImagePreviewBox" class="p-3 mb-4 rounded border bg-light d-none">
                        <div class="d-flex align-items-center gap-3">
                            <div class="p-1 rounded border bg-white shadow-xs d-flex align-items-center justify-content-center" style="width: 75px; height: 75px; flex-shrink: 0;">
                                <img id="modalAiImagePreviewImg" src="" class="img-fluid" style="max-height: 65px; max-width: 65px; object-fit: contain;">
                            </div>
                            <div>
                                <span class="badge badge-success px-2 py-1 font-weight-bold mb-1" style="font-size: 10.5px;">
                                    <i class="fas fa-check-circle mr-1"></i> {{ __('HD Studio Image Auto-Prepared') }}
                                </span>
                                <div class="small text-muted">
                                    {{ __('Product image has been downloaded, centered on a pure white background and prepared for high speed loading.') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Inputs -->
                    <div class="row">
                        <div class="col-md-7">
                            <div class="form-group mb-3">
                                <label class="font-weight-bold small text-dark">{{ __('Product Name (Bangla)') }} <span class="text-danger">*</span></label>
                                <input type="text" name="name_bn" id="modal_name_bn" class="form-control" placeholder="যেমন: ৮০মিমি থার্মাল পিওএস প্রিন্টার" required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold small text-dark">{{ __('Product Name (English)') }}</label>
                                <input type="text" name="name_en" id="modal_name_en" class="form-control" placeholder="e.g. 80mm Thermal POS Receipt Printer">
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold small text-dark">{{ __('Category Badge Text') }}</label>
                                <input type="text" name="category_bn" id="modal_category_bn" class="form-control" placeholder="যেমন: থার্মাল পিওএস প্রিন্টার">
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold small text-dark">{{ __('Specifications / Short Subtitle') }}</label>
                                <textarea name="specs_bn" id="modal_specs_bn" class="form-control" rows="2" placeholder="USB + LAN ডুয়াল পোর্ট • ২০০ মিমি/সেকেন্ড আল্ট্রা ফাস্ট প্রিন্ট"></textarea>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="form-group mb-3">
                                <label class="font-weight-bold small text-dark">{{ __('Sale Price (৳)') }} <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text font-weight-bold">৳</span></div>
                                    <input type="number" name="price" id="modal_price" class="form-control font-weight-bold" placeholder="6950" required min="0">
                                </div>
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold small text-dark">{{ __('Regular / Cross-out Price (৳)') }}</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text font-weight-bold">৳</span></div>
                                    <input type="number" name="regular_price" id="modal_regular_price" class="form-control" placeholder="8500" min="0">
                                </div>
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold small text-dark">{{ __('Left Promo Badge') }}</label>
                                <input type="text" name="badge_left" id="modal_badge_left" class="form-control" placeholder="যেমন: বেস্ট সেলার, হট ডিল -২৫%">
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold small text-dark">{{ __('Stock Status Badge') }}</label>
                                <select name="badge_right" id="modal_badge_right" class="form-control">
                                    <option value="ইন স্টক">ইন স্টক</option>
                                    <option value="প্রি-অর্ডার">প্রি-অর্ডার</option>
                                    <option value="স্টক আউট">স্টক আউট</option>
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold small text-dark">{{ __('Display Sort Order') }}</label>
                                <input type="number" name="sort_order" id="modal_sort_order" value="{{ count($products) + 1 }}" class="form-control" min="1">
                            </div>
                        </div>
                        <div class="col-12 mt-2">
                            <div class="form-group mb-0 p-3 rounded bg-light border">
                                <label class="font-weight-bold small text-dark d-block mb-2">{{ __('Custom Product Photo Upload (Optional if AI photo is used)') }}</label>
                                <input type="file" name="image_file" class="form-control-file" accept="image/*">
                                <small class="text-muted d-block mt-1">Recommended: 800x800 square JPG/PNG with solid white background.</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn text-white btn-sm font-weight-bold px-4" style="background: #872c00;">
                        <i class="fas fa-plus mr-1"></i> {{ __('Create Product') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= BULK / CATEGORY IMPORT PREVIEW MODAL ================= -->
<div class="modal fade" id="bulkImportModal" tabindex="-1" role="dialog" aria-labelledby="bulkImportModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document" style="max-width: 1250px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header text-white py-3" style="background: linear-gradient(135deg, #872c00 0%, #b23b00 100%);">
                <div class="d-flex align-items-center justify-content-between w-100 flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle bg-white text-dark d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                            <i class="fas fa-layer-group text-danger"></i>
                        </div>
                        <div>
                            <h5 class="modal-title font-weight-bold mb-0 text-white" id="bulkImportModalLabel">
                                {{ __('AI বাল্ক ও ক্যাটাগরি প্রোডাক্ট ইমপোর্টার (Bulk AI Preview)') }}
                            </h5>
                            <small class="text-white-50" id="bulkModalSubtitle">
                                {{ __('ক্যাটাগরি/সার্চ লিঙ্ক থেকে প্রাপ্ত পণ্যগুলো যাচাই করে এক ক্লিকে ইমপোর্ট করুন।') }}
                            </small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge badge-light px-3 py-2 font-weight-bold text-dark shadow-xs" id="bulkTotalCountBadge" style="border-radius: 20px; font-size: 12.5px;">
                            <i class="fas fa-check-circle text-success mr-1"></i> <span id="bulkTotalCountText">0</span> টি প্রোডাক্ট পাওয়া গেছে
                        </span>
                        <button type="button" class="close text-white opacity-100 ml-2" data-dismiss="modal" aria-label="Close" style="outline: none;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="modal-body p-3 p-md-4" style="background: #fdfdfd; max-height: 72vh; overflow-y: auto;">
                
                <!-- Bulk Top Control Bar -->
                <div class="p-3 rounded-lg bg-light border mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="bulkSelectAllCheckbox" checked onchange="toggleBulkSelectAll(this.checked)">
                            <label class="custom-control-label font-weight-bold text-dark cursor-pointer" for="bulkSelectAllCheckbox">
                                {{ __('সব প্রোডাক্ট নির্বাচন করুন (Select All)') }}
                            </label>
                        </div>
                        <span class="text-muted small border-left pl-3 d-none d-md-inline" id="bulkSelectedCountText">
                            নির্বাচিত: <strong class="text-success" id="bulkSelectedNumber">0</strong> টি
                        </span>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <span class="text-muted small font-italic"><i class="fas fa-info-circle text-primary mr-1"></i> নাম ও দাম প্রয়োজনে টেবিলেই পরিবর্তন করা যাবে।</span>
                    </div>
                </div>

                <!-- Products Table -->
                <div class="table-responsive rounded border bg-white shadow-xs">
                    <table class="table table-hover align-middle mb-0" id="bulkProductsPreviewTable">
                        <thead class="thead-light">
                            <tr class="text-uppercase text-muted small" style="font-size: 11px;">
                                <th style="width: 45px;" class="text-center">
                                    <i class="fas fa-check"></i>
                                </th>
                                <th style="width: 80px;" class="text-center">{{ __('ছবি') }}</th>
                                <th style="min-width: 250px;">{{ __('পণ্যের নাম (বাংলা ও ইংরেজি)') }}</th>
                                <th style="min-width: 140px;">{{ __('ক্যাটাগরি') }}</th>
                                <th style="min-width: 130px;">{{ __('বিক্রয় মূল্য (৳)') }}</th>
                                <th style="min-width: 130px;">{{ __('রেগুলার মূল্য (৳)') }}</th>
                                <th style="min-width: 130px;">{{ __('হাইলাইট ব্যাজ') }}</th>
                                <th style="width: 50px;" class="text-center">{{ __('মুছুন') }}</th>
                            </tr>
                        </thead>
                        <tbody id="bulkProductsTableBody">
                            <!-- Populated via JavaScript -->
                        </tbody>
                    </table>
                </div>

                <!-- Live Import Progress Bar -->
                <div id="bulkImportProgressWrapper" class="mt-3 p-3 rounded bg-light border d-none">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="font-weight-bold small text-primary">
                            <i class="fas fa-spinner fa-spin mr-1"></i> {{ __('প্রোডাক্টগুলো ডাটাবেজে যুক্ত হচ্ছে ও ছবি প্রসেসিং হচ্ছে...') }}
                        </span>
                    </div>
                    <div class="progress" style="height: 10px; border-radius: 6px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" style="width: 100%;"></div>
                    </div>
                </div>

            </div>

            <div class="modal-footer bg-light py-3 d-flex justify-content-between align-items-center flex-wrap">
                <button type="button" class="btn btn-secondary btn-sm px-3" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> {{ __('বাতিল করুন (Cancel)') }}
                </button>
                <button type="button" id="bulkImportSubmitBtn" class="btn text-white btn-sm font-weight-bold px-4 py-2 shadow-sm d-flex align-items-center" style="background: #872c00; border-radius: 8px;" onclick="submitBulkImport()">
                    <i class="fas fa-cloud-download-alt mr-2"></i>
                    <span class="btn-text">{{ __('নির্বাচিত সকল প্রোডাক্ট ইমপোর্ট করুন (Import All Selected)') }}</span>
                    <span class="spinner-border spinner-border-sm ml-2 d-none" role="status" aria-hidden="true"></span>
                </button>
            </div>
        </div>
    </div>
</div>

@push('js')
<script>
    // Set global AJAX setup for CSRF
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    });

    // Quick price AJAX save
    function saveQuickPrice(id) {
        const priceInput = document.getElementById('quick-price-' + id);
        const regularInput = document.getElementById('quick-regular-' + id);
        
        if (!priceInput) return;

        const price = priceInput.value;
        const regularPrice = regularInput ? regularInput.value : '';

        $.ajax({
            url: "{{ route('saas.landing-products.quick-price') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                id: id,
                price: price,
                regular_price: regularPrice
            },
            success: function(response) {
                if (typeof iziToast !== 'undefined') {
                    iziToast.success({ title: 'Success', message: response.message || 'Price updated successfully!' });
                } else if (typeof toastr !== 'undefined') {
                    toastr.success(response.message || 'Price updated successfully!');
                } else {
                    alert('✓ ' + (response.message || 'Price updated successfully!'));
                }
            },
            error: function(xhr) {
                alert('Failed to update price. Please check input.');
            }
        });
    }

    // Populate modal fields with AI extracted data
    function populateModalWithAiData(data) {
        if (!data) return;

        if (data.name_bn) $('#modal_name_bn').val(data.name_bn);
        if (data.name_en) $('#modal_name_en').val(data.name_en);
        if (data.category_bn) $('#modal_category_bn').val(data.category_bn);
        if (data.specs_bn) $('#modal_specs_bn').val(data.specs_bn);
        if (data.price) $('#modal_price').val(parseInt(data.price));
        if (data.regular_price) $('#modal_regular_price').val(parseInt(data.regular_price));
        if (data.badge_left) $('#modal_badge_left').val(data.badge_left);
        if (data.badge_right) $('#modal_badge_right').val(data.badge_right);

        if (data.image_path) {
            $('#modal_ai_image_path').val(data.image_path);
            $('#modalAiImagePreviewImg').attr('src', data.image_preview_url || ('/' + data.image_path));
            $('#modalAiImagePreviewBox').removeClass('d-none');
        }

        // Add subtle animation effect to show populated fields
        $('#addProductModal input, #addProductModal textarea').css('transition', 'background-color 0.4s ease');
        $('#addProductModal input, #addProductModal textarea').css('background-color', '#fff9e6');
        setTimeout(function() {
            $('#addProductModal input, #addProductModal textarea').css('background-color', '');
        }, 1200);
    }

    // Current in-memory list of batch extracted products
    let currentBatchProducts = [];

    // Populate bulk import modal table
    function populateBulkModalWithAiData(batchData) {
        if (!batchData || !batchData.products || !Array.isArray(batchData.products)) return;

        currentBatchProducts = batchData.products;
        const total = currentBatchProducts.length;
        $('#bulkTotalCountText').text(total);
        $('#bulkSelectedNumber').text(total);
        $('#bulkSelectAllCheckbox').prop('checked', true);

        const tbody = $('#bulkProductsTableBody');
        tbody.empty();

        currentBatchProducts.forEach(function(item, idx) {
            const salePrice = parseInt(item.price || 0);
            const regPrice = parseInt(item.regular_price || (salePrice * 1.2));
            const imgSrc = item.image_preview_url || ('/' + (item.image_path || 'backend/images/hardware/pos_thermal_printer.jpg'));

            const row = `
                <tr id="bulk-row-${idx}" class="align-middle">
                    <td class="text-center">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input bulk-item-check" id="bulk-check-${idx}" data-idx="${idx}" checked onchange="updateBulkSelectedCount()">
                            <label class="custom-control-label cursor-pointer" for="bulk-check-${idx}"></label>
                        </div>
                    </td>
                    <td class="text-center">
                        <div class="p-1 rounded border bg-white shadow-2xs d-inline-flex align-items-center justify-content-center" style="width: 55px; height: 55px;">
                            <img src="${imgSrc}" alt="${item.name_bn}" class="img-fluid" style="max-height: 48px; max-width: 48px; object-fit: contain;">
                        </div>
                        <input type="hidden" id="bulk-img-${idx}" value="${item.image_path || ''}">
                    </td>
                    <td>
                        <input type="text" class="form-control form-control-sm font-weight-bold text-dark mb-1" id="bulk-name-bn-${idx}" value="${item.name_bn || ''}" placeholder="বাংলা নাম">
                        <input type="text" class="form-control form-control-sm text-muted small" id="bulk-name-en-${idx}" value="${item.name_en || ''}" placeholder="English Model / Name">
                        <textarea class="form-control form-control-sm text-muted mt-1 small" id="bulk-specs-${idx}" rows="1" placeholder="স্পেসিফিকেশন">${item.specs_bn || ''}</textarea>
                    </td>
                    <td>
                        <input type="text" class="form-control form-control-sm font-weight-bold" id="bulk-cat-${idx}" value="${item.category_bn || 'পিওএস হার্ডওয়্যার'}">
                    </td>
                    <td>
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend"><span class="input-group-text font-weight-bold text-success">৳</span></div>
                            <input type="number" class="form-control font-weight-bold text-dark text-right" id="bulk-price-${idx}" value="${salePrice}" min="0">
                        </div>
                    </td>
                    <td>
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend"><span class="input-group-text">৳</span></div>
                            <input type="number" class="form-control text-muted text-right" id="bulk-reg-${idx}" value="${regPrice}" min="0">
                        </div>
                    </td>
                    <td>
                        <input type="text" class="form-control form-control-sm font-weight-bold text-primary" id="bulk-badge-${idx}" value="${item.badge_left || 'বেস্ট সেলার'}">
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-danger p-1 px-2" onclick="removeBulkRow(${idx})" title="তালিকা থেকে বাদ দিন">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>
            `;
            tbody.append(row);
        });

        $('#bulkImportProgressWrapper').addClass('d-none');
        $('#bulkImportSubmitBtn').prop('disabled', false);
        $('#bulkImportModal').modal('show');
    }

    // Toggle Select All
    function toggleBulkSelectAll(checked) {
        $('.bulk-item-check').prop('checked', checked);
        updateBulkSelectedCount();
    }

    // Update selected counter
    function updateBulkSelectedCount() {
        const checkedCount = $('.bulk-item-check:checked').length;
        $('#bulkSelectedNumber').text(checkedCount);
        $('#bulkImportSubmitBtn').prop('disabled', checkedCount === 0);
    }

    // Remove row from preview
    function removeBulkRow(idx) {
        $('#bulk-row-' + idx).remove();
        updateBulkSelectedCount();
        const remaining = $('.bulk-item-check').length;
        $('#bulkTotalCountText').text(remaining);
    }

    // Submit bulk import
    function submitBulkImport() {
        const selectedProducts = [];
        $('.bulk-item-check:checked').each(function() {
            const idx = $(this).data('idx');
            const nameBn = $('#bulk-name-bn-' + idx).val().trim();
            const price = parseFloat($('#bulk-price-' + idx).val()) || 0;

            if (nameBn && price > 0) {
                selectedProducts.push({
                    name_bn: nameBn,
                    name_en: $('#bulk-name-en-' + idx).val().trim() || nameBn,
                    category_bn: $('#bulk-cat-' + idx).val().trim() || 'পিওএস হার্ডওয়্যার',
                    specs_bn: $('#bulk-specs-' + idx).val().trim() || '',
                    price: price,
                    regular_price: parseFloat($('#bulk-reg-' + idx).val()) || (price * 1.2),
                    badge_left: $('#bulk-badge-' + idx).val().trim() || 'বেস্ট সেলার',
                    badge_right: 'ইন স্টক',
                    image_path: $('#bulk-img-' + idx).val().trim() || '',
                    selected: true
                });
            }
        });

        if (selectedProducts.length === 0) {
            alert('অনুগ্রহ করে অন্তত ১টি প্রোডাক্ট নির্বাচন করুন।');
            return;
        }

        const btn = $('#bulkImportSubmitBtn');
        const spinner = btn.find('.spinner-border');
        const btnText = btn.find('.btn-text');
        const progress = $('#bulkImportProgressWrapper');

        btn.prop('disabled', true);
        spinner.removeClass('d-none');
        btnText.text('ইমপোর্ট হচ্ছে...');
        progress.removeClass('d-none');

        $.ajax({
            url: "{{ route('saas.landing-products.store-batch') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                products: selectedProducts
            },
            success: function(res) {
                btn.prop('disabled', false);
                spinner.addClass('d-none');
                btnText.text('ইমপোর্ট সম্পন্ন');

                if (res.status === 'success') {
                    if (typeof iziToast !== 'undefined') {
                        iziToast.success({ title: 'Success', message: res.message });
                    } else if (typeof toastr !== 'undefined') {
                        toastr.success(res.message);
                    } else {
                        alert(res.message);
                    }

                    setTimeout(function() {
                        window.location.reload();
                    }, 1000);
                } else {
                    alert(res.message || 'ইমপোর্ট ব্যর্থ হয়েছে।');
                }
            },
            error: function(xhr) {
                btn.prop('disabled', false);
                spinner.addClass('d-none');
                btnText.text('আবার চেষ্টা করুন');
                progress.addClass('d-none');

                const err = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Error importing products in batch.';
                alert('Batch Import Failed: ' + err);
            }
        });
    }

    // Run AI Extract from Top Bar Importer
    function runTopBarAiExtract() {
        const inputVal = $('#topBarAiInput').val().trim();
        if (!inputVal) return;

        const btn = $('#topBarAiBtn');
        const spinner = btn.find('.spinner-border');
        const btnText = btn.find('.btn-text');
        const statusBox = $('#topBarAiStatus');

        btn.prop('disabled', true);
        spinner.removeClass('d-none');
        btnText.text('Fetching & Analyzing...');
        statusBox.removeClass('d-none');

        $.ajax({
            url: "{{ route('saas.landing-products.ai-extract') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                url_or_text: inputVal
            },
            success: function(res) {
                btn.prop('disabled', false);
                spinner.addClass('d-none');
                btnText.text('Auto Fetch with AI');
                statusBox.addClass('d-none');

                if (res.status === 'success' && res.data) {
                    if (res.is_batch && res.data.products) {
                        populateBulkModalWithAiData(res.data);
                        if (typeof iziToast !== 'undefined') {
                            iziToast.success({ title: 'AI Batch Success', message: res.message });
                        } else if (typeof toastr !== 'undefined') {
                            toastr.success(res.message);
                        }
                    } else {
                        $('#modalAiUrlInput').val(inputVal);
                        populateModalWithAiData(res.data);
                        $('#addProductModal').modal('show');

                        if (typeof iziToast !== 'undefined') {
                            iziToast.success({ title: 'AI Success', message: res.message || 'Product data & HD photo extracted!' });
                        } else if (typeof toastr !== 'undefined') {
                            toastr.success(res.message || 'Product data & HD photo extracted!');
                        }
                    }
                } else {
                    alert(res.message || 'Could not extract product data.');
                }
            },
            error: function(xhr) {
                btn.prop('disabled', false);
                spinner.addClass('d-none');
                btnText.text('Auto Fetch with AI');
                statusBox.addClass('d-none');

                const err = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Error extracting product data.';
                alert('AI Extract Failed: ' + err);
            }
        });
    }

    // Run AI Extract from inside Modal
    function runModalAiExtract() {
        const inputVal = $('#modalAiUrlInput').val().trim();
        if (!inputVal) {
            alert('Please paste a product URL or enter a product title.');
            return;
        }

        const btn = $('#modalAiExtractBtn');
        const spinner = btn.find('.spinner-border');
        const btnText = btn.find('.btn-text');
        const statusBox = $('#modalAiStatus');

        btn.prop('disabled', true);
        spinner.removeClass('d-none');
        btnText.text('Fetching...');
        statusBox.removeClass('d-none');

        $.ajax({
            url: "{{ route('saas.landing-products.ai-extract') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                url_or_text: inputVal
            },
            success: function(res) {
                btn.prop('disabled', false);
                spinner.addClass('d-none');
                btnText.text('Auto-Fetch');
                statusBox.addClass('d-none');

                if (res.status === 'success' && res.data) {
                    if (res.is_batch && res.data.products) {
                        $('#addProductModal').modal('hide');
                        populateBulkModalWithAiData(res.data);
                    } else {
                        populateModalWithAiData(res.data);
                    }

                    if (typeof iziToast !== 'undefined') {
                        iziToast.success({ title: 'AI Success', message: res.message || 'Product data & HD photo extracted!' });
                    } else if (typeof toastr !== 'undefined') {
                        toastr.success(res.message || 'Product data & HD photo extracted!');
                    }
                } else {
                    alert(res.message || 'Could not extract product data.');
                }
            },
            error: function(xhr) {
                btn.prop('disabled', false);
                spinner.addClass('d-none');
                btnText.text('Auto-Fetch');
                statusBox.addClass('d-none');

                const err = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Error extracting product data.';
                alert('AI Extract Failed: ' + err);
            }
        });
    }

    // Auto Fix All Photos
    function autoFixAllPhotos() {
        if (!confirm('আপনি কি সব প্রোডাক্টের ছবি অনলাইন থেকে অটো স্ক্যান করে আসল ছবিগুলো ডাউনলোড ও রিপ্লেস করতে চান?')) return;

        const btn = $('#btnAutoFixAllPhotos');
        const spinner = btn.find('.spinner-border');
        const btnText = btn.find('.btn-text');

        btn.prop('disabled', true);
        spinner.removeClass('d-none');
        btnText.text('অটো-ফিক্স হচ্ছে (অপেক্ষা করুন)...');

        $.ajax({
            url: "{{ route('saas.landing-products.auto-fix-all-images') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}"
            },
            success: function(res) {
                btn.prop('disabled', false);
                spinner.addClass('d-none');
                btnText.text('সব ভুল ছবি ১-ক্লিকে ঠিক করুন (Auto-Fix Photos)');

                if (res.status === 'success') {
                    alert(res.message || 'ছবি সফলভাবে আপডেট করা হয়েছে!');
                    location.reload();
                } else {
                    alert(res.message || 'Error fixing photos.');
                }
            },
            error: function(xhr) {
                btn.prop('disabled', false);
                spinner.addClass('d-none');
                btnText.text('সব ভুল ছবি ১-ক্লিকে ঠিক করুন (Auto-Fix Photos)');
                alert('Auto-fix failed. Please check network or try again.');
            }
        });
    }

    // Auto Fetch Single Product Photo
    function autoFetchRowPhoto(productId, element) {
        const btn = $(element);
        const spinner = btn.find('.spinner-border');
        const btnText = btn.find('.btn-text');

        btn.prop('disabled', true);
        spinner.removeClass('d-none');
        btnText.text('...');

        $.ajax({
            url: "{{ route('saas.landing-products.auto-fetch-photo') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                id: productId
            },
            success: function(res) {
                btn.prop('disabled', false);
                spinner.addClass('d-none');
                btnText.text('Auto Photo');

                if (res.status === 'success' && res.image_url) {
                    $('#row-product-' + productId + ' td img').attr('src', res.image_url);
                    if (typeof iziToast !== 'undefined') {
                        iziToast.success({ title: 'Success', message: res.message });
                    } else if (typeof toastr !== 'undefined') {
                        toastr.success(res.message);
                    } else {
                        alert(res.message);
                    }
                } else {
                    alert(res.message || 'Could not find photo.');
                }
            },
            error: function(xhr) {
                btn.prop('disabled', false);
                spinner.addClass('d-none');
                btnText.text('Auto Photo');
                const err = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Photo search failed.';
                alert(err);
            }
        });
    }

    // Bind event listeners on document ready
    $(document).ready(function() {
        $('#modalAiExtractBtn').on('click', function(e) {
            e.preventDefault();
            runModalAiExtract();
        });

        $('#modalAiUrlInput').on('keypress', function(e) {
            if (e.which === 13) {
                e.preventDefault();
                runModalAiExtract();
            }
        });
    });
</script>
@endpush
@endsection

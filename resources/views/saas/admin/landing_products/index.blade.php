@extends('backend.layouts.master')
@section('page-title', __('Landing Hardware & Dynamic Price Manager'))

@section('content')
<div class="container-fluid py-3">
    
    <!-- Top Action Bar -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap" style="gap: 12px;">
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
            <form action="{{ route('saas.landing-products.reset') }}" method="POST" onsubmit="return confirm('Are you sure you want to reset all products to factory defaults?');" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger font-weight-bold px-3" style="border-radius: 8px;">
                    <i class="fas fa-undo mr-1"></i> {{ __('Reset Defaults') }}
                </button>
            </form>
            <button type="button" class="btn btn-sm text-white font-weight-bold px-3 shadow-sm" style="background: #872c00; border-radius: 8px;" data-toggle="modal" data-target="#addProductModal">
                <i class="fas fa-plus mr-1"></i> {{ __('Add New Hardware Product') }}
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
                            <div class="p-1 rounded border bg-white shadow-xs d-flex align-items-center justify-center" style="width: 70px; height: 70px;">
                                <img src="{{ $imageUrl }}" alt="{{ $item['name_bn'] }}" class="img-fluid" style="max-height: 60px; max-width: 60px; object-fit: contain;">
                            </div>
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

<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
            <form action="{{ route('saas.landing-products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header text-white" style="background: #872c00; border-top-left-radius: 12px; border-top-right-radius: 12px;">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-plus-circle mr-1"></i> {{ __('Add New Landing Hardware Product') }}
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
                                <input type="text" name="name_bn" class="form-control" placeholder="যেমন: ৮০মিমি থার্মাল পিওএস প্রিন্টার" required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold small text-dark">{{ __('Product Name (English)') }}</label>
                                <input type="text" name="name_en" class="form-control" placeholder="e.g. 80mm Thermal POS Receipt Printer">
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold small text-dark">{{ __('Category Badge Text') }}</label>
                                <input type="text" name="category_bn" class="form-control" placeholder="যেমন: থার্মাল পিওএস প্রিন্টার">
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold small text-dark">{{ __('Specifications / Short Subtitle') }}</label>
                                <textarea name="specs_bn" class="form-control" rows="2" placeholder="USB + LAN ডুয়াল পোর্ট • ২০০ মিমি/সেকেন্ড আল্ট্রা ফাস্ট প্রিন্ট"></textarea>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="form-group mb-3">
                                <label class="font-weight-bold small text-dark">{{ __('Sale Price (৳)') }} <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text font-weight-bold">৳</span></div>
                                    <input type="number" name="price" class="form-control font-weight-bold" placeholder="6950" required min="0">
                                </div>
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold small text-dark">{{ __('Regular / Cross-out Price (৳)') }}</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text font-weight-bold">৳</span></div>
                                    <input type="number" name="regular_price" class="form-control" placeholder="8500" min="0">
                                </div>
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold small text-dark">{{ __('Left Promo Badge') }}</label>
                                <input type="text" name="badge_left" class="form-control" placeholder="যেমন: বেস্ট সেলার, হট ডিল -২৫%">
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold small text-dark">{{ __('Stock Status Badge') }}</label>
                                <select name="badge_right" class="form-control">
                                    <option value="ইন স্টক">ইন স্টক</option>
                                    <option value="প্রি-অর্ডার">প্রি-অর্ডার</option>
                                    <option value="স্টক আউট">স্টক আউট</option>
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold small text-dark">{{ __('Display Sort Order') }}</label>
                                <input type="number" name="sort_order" value="{{ count($products) + 1 }}" class="form-control" min="1">
                            </div>
                        </div>
                        <div class="col-12 mt-2">
                            <div class="form-group mb-0 p-3 rounded bg-light border">
                                <label class="font-weight-bold small text-dark d-block mb-2">{{ __('Product Photo (Clean Studio White Background Recommended)') }}</label>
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

@push('scripts')
<script>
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
                if (typeof toastr !== 'undefined') {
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
</script>
@endpush
@endsection

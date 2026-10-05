<div class="row">
    @forelse($products as $product)
    @if(env('APP_IMEI') == 'no' && $product->imei == 1)
        @continue
    @endif
    @php
        $stock_qty = product_stock_check($product);
        $pure_stock = (float) product_fake_stock_val($product);
        $is_out_of_stock = ($product->is_service == 0 && $pure_stock <= 0);
    @endphp
    @if ($is_out_of_stock)
        @continue
    @endif
    <!-- Start col -->
    <div class="col-3 col-sm-3 col-md-3 col-lg-3 col-xl-3 mb-2" style="padding: 4px !important;">
        <div class="product-bar productcss product {{ $is_out_of_stock ? 'out-of-stock' : '' }}" data-value="{{ $product->id }}" style="position: relative; cursor: pointer; padding: 0 !important; overflow: hidden !important; border-radius: 12px !important; display: flex !important; flex-direction: column !important; justify-content: space-between !important; background: #ffffff !important; border: 1.2px solid #e2e8f0 !important;">
            @if ($is_out_of_stock)
                <div class="product-out-of-stock-circle" title="{{ __('Out of Stock') }}">
                    <span>{{ __('OUT OF') }}<br>{{ __('STOCK') }}</span>
                </div>
            @endif
            <div class="product-head text-center" style="width: 100% !important; height: 95px !important; min-height: 95px !important; max-height: 95px !important; margin: 0 !important; padding: 0 !important; overflow: hidden !important; border-top-left-radius: 11px !important; border-top-right-radius: 11px !important; border-bottom-left-radius: 0 !important; border-bottom-right-radius: 0 !important; display: block !important; background: #f1f5f9 !important;">
                <img src="{{ !empty($product->images) ? url('uploads/products/' . $product->images) : url('backend/images/no_images.png') }}"
                    class="img-fluid"
                    alt="{{ $product->name }}"
                    style="width: 100% !important; height: 100% !important; min-width: 100% !important; min-height: 100% !important; max-width: 100% !important; max-height: 100% !important; object-fit: cover !important; object-position: center center !important; display: block !important; margin: 0 !important; padding: 0 !important; border: none !important; border-top-left-radius: 11px !important; border-top-right-radius: 11px !important; border-bottom-left-radius: 0 !important; border-bottom-right-radius: 0 !important;">
            </div>
            <div class="product-body text-center" style="padding: 6px 6px 8px 6px !important; width: 100% !important; box-sizing: border-box !important;">
                <div class="product-name font-weight-bold" style="font-size: 11px; line-height: 1.25; height: 28px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">{{ $product->name }}</div>
                <div class="product-price-badge my-1">
                    {{ $product->selling_price }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                </div>
                <div class="stock-status text-muted" style="font-size: 10px;">
                    @if($product->is_service == 1)
                        <span class="badge badge-info" style="font-size: 9px; padding: 2px 5px;">{{ __('Service') }}</span>
                    @else
                        <span class="{{ $pure_stock > 0 ? 'text-success' : 'text-danger' }} font-weight-bold">● {{ $stock_qty }}</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- End col -->
    @empty
    <div class="col-12 text-center py-4 my-2 pos-empty-product-state">
        <div style="width: 54px; height: 54px; margin: 0 auto 10px auto; border-radius: 50%; background: #fff7ed; color: #872c00; display: flex; align-items: center; justify-content: center; font-size: 22px; box-shadow: 0 4px 12px rgba(135, 44, 0, 0.08);">
            <i class="fas fa-boxes-stacked"></i>
        </div>
        <div class="font-weight-bold" style="font-size: 13.5px; color: #1e293b;">{{ __('Empty Product') }}</div>
        <div class="text-muted mt-1" style="font-size: 11.5px;">{{ __('No products available in this category or branch') }}</div>
    </div>
    @endforelse
</div>

<div class="pagination justify-content-center mt-2">
    {{ $products->onEachSide(0)->links() }}
</div>
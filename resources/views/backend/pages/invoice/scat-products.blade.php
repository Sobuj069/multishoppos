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
    <!-- Start col -->
    <div class="col-3 col-sm-3 col-md-3 col-lg-3 col-xl-3 mb-2">
        <div class="product-bar productcss product {{ $is_out_of_stock ? 'out-of-stock' : '' }}" data-value="{{ $product->id }}" style="position:relative; cursor:pointer;">
            @if ($is_out_of_stock)
                <div class="stock-badge" style="position: absolute; top: 6px; right: 6px; z-index: 2;">
                    <span class="badge badge-danger" style="font-size:9px; padding: 3px 6px;">{{ __('Out of Stock') }}</span>
                </div>
            @endif
            <div class="product-head text-center" style="position: relative; overflow: hidden; border-radius: 8px;">
                <img src="{{ !empty($product->images) ? url('uploads/products/' . $product->images) : url('backend/images/no_images.png') }}"
                    class="img-fluid"
                    style="height: 75px; width: 100%; object-fit: cover; border-radius: 8px;"
                    alt="{{ $product->name }}">
            </div>
            <div class="product-body pt-2 text-center">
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
    <div class="col-md-12" style="padding-bottom: 30px;">
        <div class="alert alert-danger text-center" role="alert"> {{ __('Products not available!') }}</div>
    </div>
    @endforelse
</div>

<div class="pagination justify-content-center mt-2">
    {{ $products->onEachSide(0)->links() }}
</div>


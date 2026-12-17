<div class="pos-catalog-grid">
    @php
        $currencySymbol = empty(get_setting('com_currency')) ? '৳' : get_setting('com_currency');
        $hasMoreFlag = isset($posHasMore) ? (bool) $posHasMore : false;
        $nextPageNum = $posNextPage ?? ($hasMoreFlag ? 2 : '');
    @endphp
    @forelse($products as $product)
        @if(env('APP_IMEI') == 'no' && $product->imei == 1)
            @continue
        @endif
        @php
            $pure_stock = isset($product->pos_pure_stock) ? (float) $product->pos_pure_stock : (float) product_fake_stock_val($product);
            $stock_qty = isset($product->pos_stock_qty) ? $product->pos_stock_qty : product_stock_check($product);
            $is_out_of_stock = ($product->is_service == 0 && $pure_stock <= 0);
        @endphp
        @if ($is_out_of_stock)
            @continue
        @endif
        <div class="pos-catalog-card-wrap">
            <div class="product-bar productcss product pos-pro-card" data-value="{{ $product->id }}" title="{{ $product->name }} ({{ $product->barcode }})">
                <div class="product-head pos-pro-img-wrap">
                    <img src="{{ !empty($product->images) ? url('uploads/products/' . $product->images) : url('backend/images/no_images.png') }}"
                        class="img-fluid"
                        loading="lazy"
                        alt="{{ $product->name }}">
                    <span class="pos-pro-price-pill">{{ number_format((float)$product->selling_price, 0) }} {{ $currencySymbol }}</span>
                    <span class="pos-pro-add-fab" aria-hidden="true"><i class="fa fa-plus"></i></span>
                </div>
                <div class="product-body pos-pro-body">
                    <div class="product-name pos-pro-name">{{ $product->name }}</div>
                    <div class="pos-pro-meta">
                        <span class="product-code pos-pro-code">{{ $product->barcode }}</span>
                        <span class="stock-status pos-pro-stock">
                            @if($product->is_service == 1)
                                <span class="badge badge-info" style="font-size: 9px; padding: 1px 4px;">{{ __('Svc') }}</span>
                            @else
                                <span class="{{ $pure_stock > 0 ? 'text-success' : 'text-danger' }} font-weight-bold">● {{ $stock_qty }}</span>
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="pos-empty-product-state" style="grid-column: 1 / -1; text-align: center; padding: 28px 12px;">
            <div style="width: 48px; height: 48px; margin: 0 auto 8px auto; border-radius: 50%; background: #fff7ed; color: #872c00; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                <i class="fas fa-boxes-stacked"></i>
            </div>
            <div class="font-weight-bold" style="font-size: 13px; color: #1e293b;">{{ __('No Products Found') }}</div>
            <div class="text-muted mt-1" style="font-size: 11px;">{{ __('No products available in this category or branch') }}</div>
        </div>
    @endforelse
</div>

<div class="pos-infinite-footer text-center py-2"
     data-has-more="{{ $hasMoreFlag ? '1' : '0' }}"
     data-next-page="{{ $nextPageNum }}"
     style="display: {{ $hasMoreFlag ? 'block' : 'none' }};">
    <div class="pos-infinite-spinner" style="display: none; font-size: 11px; color: #872c00; font-weight: 600;">
        <i class="fa fa-spinner fa-spin mr-1"></i> {{ __('Loading more products...') }}
    </div>
    <button type="button" class="pos-load-more-hint btn btn-link btn-sm p-0" style="font-size: 11px; color: #64748b; text-decoration: none; font-weight: 600;">
        <i class="fa fa-chevron-down mr-1"></i> {{ __('Scroll down for more') }}
    </button>
</div>

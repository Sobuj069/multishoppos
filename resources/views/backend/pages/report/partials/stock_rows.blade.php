@forelse($products as $data)
    @php
        $purchased_qty = purchased_qty($data);
        $invoiced_qty = invoiced_qty($data);
        $stock_qty = product_stock($data);
        $stock_transfer_qty = stock_transfer_qty($data);
        $stock_receive_qty = stock_receive_qty($data);
        $returned_qty = returned_qty($data);
        $damaged_qty = damaged_qty($data);
        $adjust_in = adjust_in($data);
        $adjust_out = adjust_out($data);
        $return_pur_qty = return_pur_qty($data);
    @endphp
    <tr>
        <td class="text-muted font-weight-bold">{{ ($startIndex ?? 0) + $loop->iteration }}</td>
        <td class="text-left">
            <div class="font-weight-bold text-dark" style="font-size: 13px;">{{ $data->name }}</div>
            <small class="text-muted"><i class="fa fa-barcode mr-1"></i>{{ $data->barcode }}</small>
        </td>
        <td>
            <span class="excel-cat-badge btn-view-category" 
                  data-category-name="{{ $data->category->name }}"
                  data-product-name="{{ $data->name }} - {{ $data->barcode }}"
                  title="{{ __('Click to view category details') }}">
                {{ $data->category->name }}
            </span>
        </td>
        @if (env('APP_SUB_CATEGORY') == 'yes')
            <td>
                <span class="badge badge-light border text-secondary" style="padding: 4px 8px; font-size: 11px;">
                    {{ $data->subCategory?->name ?? '-' }}
                </span>
            </td>
        @endif
        <td class="col-qty-in">{{ $purchased_qty }}</td>
        <td class="col-qty-transfer">
            {{ $stock_transfer_qty }}
            @php $allTransferOutImeis = []; @endphp
            @if ($data->imei == 1 || $data->imei == '1')
                @php
                    $userBranchId = auth()->user()->branch_id;
                    $filterBranchId = session('branch_filter_id');
                    $transOutQuery = App\Models\TransferItem::where('product_id', $data->id)
                        ->whereNotNull('imei')
                        ->where('imei', '!=', '');
                    
                    if ($userBranchId == 1) {
                        if ($filterBranchId) {
                            $transOutQuery->where('from_branch_id', $filterBranchId);
                        }
                    } else {
                        $transOutQuery->where('from_branch_id', $userBranchId);
                    }
                    
                    $transOutItems = $transOutQuery->pluck('imei')->toArray();
                    foreach ($transOutItems as $imeiStr) {
                        $imeiArray = array_filter(array_map('trim', explode("\n", str_replace("\r", "", $imeiStr))));
                        $allTransferOutImeis = array_merge($allTransferOutImeis, $imeiArray);
                    }
                @endphp
                @if (count($allTransferOutImeis) > 0)
                    <br>
                    <button type="button" class="btn btn-xs btn-info btn-view-imeis mt-1" 
                            data-product="{{ $data->name }} - {{ $data->barcode }}" 
                            data-column="{{ __('Stock Transfer') }}"
                            data-imeis="{{ json_encode(array_values($allTransferOutImeis)) }}" 
                            style="padding: 1px 5px; font-size: 10px; border-radius: 3px; background-color: #17a2b8; border-color: #17a2b8; color: #fff;">
                        <i class="fa fa-barcode"></i> {{ __('IMEI') }} ({{ count($allTransferOutImeis) }})
                    </button>
                @endif
            @endif
        </td>
        <td class="col-qty-receive">
            {{ $stock_receive_qty }}
            @php $allTransferInImeis = []; @endphp
            @if ($data->imei == 1 || $data->imei == '1')
                @php
                    $userBranchId = auth()->user()->branch_id;
                    $filterBranchId = session('branch_filter_id');
                    $transInQuery = App\Models\TransferItem::where('product_id', $data->id)
                        ->whereNotNull('imei')
                        ->where('imei', '!=', '');
                    
                    if ($userBranchId == 1) {
                        if ($filterBranchId) {
                            $transInQuery->where('to_branch_id', $filterBranchId);
                        }
                    } else {
                        $transInQuery->where('to_branch_id', $userBranchId);
                    }
                    
                    $transInItems = $transInQuery->pluck('imei')->toArray();
                    foreach ($transInItems as $imeiStr) {
                        $imeiArray = array_filter(array_map('trim', explode("\n", str_replace("\r", "", $imeiStr))));
                        $allTransferInImeis = array_merge($allTransferInImeis, $imeiArray);
                    }
                @endphp
                @if (count($allTransferInImeis) > 0)
                    <br>
                    <button type="button" class="btn btn-xs btn-info btn-view-imeis mt-1" 
                            data-product="{{ $data->name }} - {{ $data->barcode }}" 
                            data-column="{{ __('Stock Receive') }}"
                            data-imeis="{{ json_encode(array_values($allTransferInImeis)) }}" 
                            style="padding: 1px 5px; font-size: 10px; border-radius: 3px; background-color: #17a2b8; border-color: #17a2b8; color: #fff;">
                        <i class="fa fa-barcode"></i> {{ __('IMEI') }} ({{ count($allTransferInImeis) }})
                    </button>
                @endif
            @endif
        </td>
        <td class="col-qty-out">
            {{ $invoiced_qty }}
            @php
                $allSoldImeis = [];
            @endphp
            @if ($data->imei == 1 || $data->imei == '1')
                @php
                    $userBranchId = auth()->user()->branch_id;
                    $filterBranchId = session('branch_filter_id');
                    $invQuery = App\Models\InvoiceItem::where('product_id', $data->id)
                        ->whereNotNull('imei')
                        ->where('imei', '!=', '');
                    
                    if ($userBranchId == 1) {
                        if ($filterBranchId) {
                            $invQuery->where('branch_id', $filterBranchId);
                        }
                    } else {
                        $invQuery->where('branch_id', $userBranchId);
                    }
                    
                    $invoiceItems = $invQuery->pluck('imei')->toArray();
                    foreach ($invoiceItems as $imeiStr) {
                        $imeiArray = array_filter(array_map('trim', explode("\n", str_replace("\r", "", $imeiStr))));
                        $allSoldImeis = array_merge($allSoldImeis, $imeiArray);
                    }
                @endphp
                @if (count($allSoldImeis) > 0)
                    <br>
                    <button type="button" class="btn btn-xs btn-info btn-view-imeis mt-1" 
                            data-product="{{ $data->name }} - {{ $data->barcode }}" 
                            data-column="{{ __('Stock Out') }}"
                            data-imeis="{{ json_encode(array_values($allSoldImeis)) }}" 
                            style="padding: 1px 5px; font-size: 10px; border-radius: 3px; background-color: #17a2b8; border-color: #17a2b8; color: #fff;">
                        <i class="fa fa-barcode"></i> {{ __('IMEI') }} ({{ count($allSoldImeis) }})
                    </button>
                @endif
            @endif
        </td>
        <td class="col-qty-sale-ret">
            {{ $returned_qty }}
            @php
                $allSaleReturnImeis = [];
            @endphp
            @if ($data->imei == 1 || $data->imei == '1')
                @php
                    $userBranchId = auth()->user()->branch_id;
                    $filterBranchId = session('branch_filter_id');
                    $rtnQuery = App\Models\ReturnItem::where('product_id', $data->id)
                        ->whereNotNull('imei')
                        ->where('imei', '!=', '');
                    
                    if ($userBranchId == 1) {
                        if ($filterBranchId) {
                            $rtnQuery->where('branch_id', $filterBranchId);
                        }
                    } else {
                        $rtnQuery->where('branch_id', $userBranchId);
                    }
                    
                    $returnItems = $rtnQuery->pluck('imei')->toArray();
                    foreach ($returnItems as $imeiStr) {
                        $imeiArray = array_filter(array_map('trim', explode("\n", str_replace("\r", "", $imeiStr))));
                        $allSaleReturnImeis = array_merge($allSaleReturnImeis, $imeiArray);
                    }
                @endphp
                @if (count($allSaleReturnImeis) > 0)
                    <br>
                    <button type="button" class="btn btn-xs btn-info btn-view-imeis mt-1" 
                            data-product="{{ $data->name }} - {{ $data->barcode }}" 
                            data-column="{{ __('Sale Return') }}"
                            data-imeis="{{ json_encode(array_values($allSaleReturnImeis)) }}" 
                            style="padding: 1px 5px; font-size: 10px; border-radius: 3px; background-color: #17a2b8; border-color: #17a2b8; color: #fff;">
                        <i class="fa fa-barcode"></i> {{ __('IMEI') }} ({{ count($allSaleReturnImeis) }})
                    </button>
                @endif
            @endif
        </td>
        <td class="col-qty-pur-ret">
            @if ($data->imei == 1 || $data->imei == '1')
                {{ $return_pur_qty }}
                @php
                    $userBranchId = auth()->user()->branch_id;
                    $filterBranchId = session('branch_filter_id');
                    $rtnQuery = App\Models\ReturnPurchaseItem::where('product_id', $data->id)
                        ->whereNotNull('imei')
                        ->where('imei', '!=', '');
                    
                    if ($userBranchId == 1) {
                        if ($filterBranchId) {
                            $rtnQuery->where('branch_id', $filterBranchId);
                        }
                    } else {
                        $rtnQuery->where('branch_id', $userBranchId);
                    }
                    
                    $returnPurchaseItems = $rtnQuery->pluck('imei')->toArray();
                    $allReturnImeis = [];
                    foreach ($returnPurchaseItems as $imeiStr) {
                        $imeiArray = array_filter(array_map('trim', explode("\n", str_replace("\r", "", $imeiStr))));
                        $allReturnImeis = array_merge($allReturnImeis, $imeiArray);
                    }
                @endphp
                @if (count($allReturnImeis) > 0)
                    <br>
                    <button type="button" class="btn btn-xs btn-info btn-view-imeis mt-1" 
                            data-product="{{ $data->name }} - {{ $data->barcode }}" 
                            data-column="{{ __('Purchase Return') }}"
                            data-imeis="{{ json_encode(array_values($allReturnImeis)) }}" 
                            style="padding: 1px 5px; font-size: 10px; border-radius: 3px; background-color: #17a2b8; border-color: #17a2b8; color: #fff;">
                        <i class="fa fa-barcode"></i> {{ __('IMEI') }} ({{ count($allReturnImeis) }})
                    </button>
                @endif
            @else
                {{ $return_pur_qty }}
            @endif
        </td>
        <td class="col-qty-dmg">
            {{ $damaged_qty }}
            @php
                $allDamagedImeis = [];
            @endphp
            @if ($data->imei == 1 || $data->imei == '1')
                @php
                    $userBranchId = auth()->user()->branch_id;
                    $filterBranchId = session('branch_filter_id');
                    $dmgQuery = App\Models\DamageItem::where('product_id', $data->id)
                        ->whereNotNull('imei')
                        ->where('imei', '!=', '');
                    
                    if ($userBranchId == 1) {
                        if ($filterBranchId) {
                            $dmgQuery->where('branch_id', $filterBranchId);
                        }
                    } else {
                        $dmgQuery->where('branch_id', $userBranchId);
                    }
                    
                    $damageItems = $dmgQuery->pluck('imei')->toArray();
                    foreach ($damageItems as $imeiStr) {
                        $imeiArray = array_filter(array_map('trim', explode("\n", str_replace("\r", "", $imeiStr))));
                        $allDamagedImeis = array_merge($allDamagedImeis, $imeiArray);
                    }
                @endphp
                @if (count($allDamagedImeis) > 0)
                    <br>
                    <button type="button" class="btn btn-xs btn-info btn-view-imeis mt-1" 
                            data-product="{{ $data->name }} - {{ $data->barcode }}" 
                            data-column="{{ __('Damage') }}"
                            data-imeis="{{ json_encode(array_values($allDamagedImeis)) }}" 
                            style="padding: 1px 5px; font-size: 10px; border-radius: 3px; background-color: #17a2b8; border-color: #17a2b8; color: #fff;">
                        <i class="fa fa-barcode"></i> {{ __('IMEI') }} ({{ count($allDamagedImeis) }})
                    </button>
                @endif
            @endif
        </td>
        <td class="col-qty-adj-in">
            {{ $adjust_in }}
            @php $allAdjustInImeis = []; @endphp
            @if ($data->imei == 1 || $data->imei == '1')
                @php
                    $userBranchId = auth()->user()->branch_id;
                    $filterBranchId = session('branch_filter_id');
                    $adjInQuery = App\Models\AdjustStockItem::where('product_id', $data->id)
                        ->where('stock_status', 1)
                        ->whereNotNull('imei')
                        ->where('imei', '!=', '');
                    
                    if ($userBranchId == 1) {
                        if ($filterBranchId) {
                            $adjInQuery->where('branch_id', $filterBranchId);
                        }
                    } else {
                        $adjInQuery->where('branch_id', $userBranchId);
                    }
                    
                    $adjInItems = $adjInQuery->pluck('imei')->toArray();
                    foreach ($adjInItems as $imeiStr) {
                        $imeiArray = array_filter(array_map('trim', explode("\n", str_replace("\r", "", $imeiStr))));
                        $allAdjustInImeis = array_merge($allAdjustInImeis, $imeiArray);
                    }
                @endphp
                @if (count($allAdjustInImeis) > 0)
                    <br>
                    <button type="button" class="btn btn-xs btn-info btn-view-imeis mt-1" 
                            data-product="{{ $data->name }} - {{ $data->barcode }}" 
                            data-column="{{ __('Adjust In') }}"
                            data-imeis="{{ json_encode(array_values($allAdjustInImeis)) }}" 
                            style="padding: 1px 5px; font-size: 10px; border-radius: 3px; background-color: #17a2b8; border-color: #17a2b8; color: #fff;">
                        <i class="fa fa-barcode"></i> {{ __('IMEI') }} ({{ count($allAdjustInImeis) }})
                    </button>
                @endif
            @endif
        </td>
        <td class="col-qty-adj-out">
            {{ $adjust_out }}
            @php $allAdjustOutImeis = []; @endphp
            @if ($data->imei == 1 || $data->imei == '1')
                @php
                    $userBranchId = auth()->user()->branch_id;
                    $filterBranchId = session('branch_filter_id');
                    $adjOutQuery = App\Models\AdjustStockItem::where('product_id', $data->id)
                        ->where('stock_status', 0)
                        ->whereNotNull('imei')
                        ->where('imei', '!=', '');
                    
                    if ($userBranchId == 1) {
                        if ($filterBranchId) {
                            $adjOutQuery->where('branch_id', $filterBranchId);
                        }
                    } else {
                        $adjOutQuery->where('branch_id', $userBranchId);
                    }
                    
                    $adjOutItems = $adjOutQuery->pluck('imei')->toArray();
                    foreach ($adjOutItems as $imeiStr) {
                        $imeiArray = array_filter(array_map('trim', explode("\n", str_replace("\r", "", $imeiStr))));
                        $allAdjustOutImeis = array_merge($allAdjustOutImeis, $imeiArray);
                    }
                @endphp
                @if (count($allAdjustOutImeis) > 0)
                    <br>
                    <button type="button" class="btn btn-xs btn-info btn-view-imeis mt-1" 
                            data-product="{{ $data->name }} - {{ $data->barcode }}" 
                            data-column="{{ __('Adjust Out') }}"
                            data-imeis="{{ json_encode(array_values($allAdjustOutImeis)) }}" 
                            style="padding: 1px 5px; font-size: 10px; border-radius: 3px; background-color: #17a2b8; border-color: #17a2b8; color: #fff;">
                        <i class="fa fa-barcode"></i> {{ __('IMEI') }} ({{ count($allAdjustOutImeis) }})
                    </button>
                @endif
            @endif
        </td>
        <td>
            @if ($data->product_variations->count() > 0)
                @php
                    $var_total = 0;
                    foreach ($data->product_variations as $variation) {
                        $var_total += variation_stock($variation->id);
                    }
                @endphp
                <span class="excel-stock-badge {{ $var_total > 0 ? 'badge-stock-pos' : ($var_total == 0 ? 'badge-stock-zero' : 'badge-stock-neg') }}">
                    {{ $var_total }} {{ $data->unit->name ?? __('Pics') }}
                </span>
                <div class="d-print-none">
                    <button type="button" class="btn btn-xs btn-primary btn-view-variations mt-1" 
                            data-product="{{ $data->name }} - {{ $data->barcode }}"
                            data-category="{{ $data->category->name }}"
                            data-variations="{{ json_encode($data->product_variations->map(function($v) {
                                return [
                                    'size' => $v->size?->size ?? 'N/A',
                                    'color' => $v->color?->color ?? 'N/A',
                                    'stock' => variation_stock($v->id)
                                ];
                            })) }}"
                            style="padding: 1px 5px; font-size: 10px; border-radius: 3px; background-color: #007bff; border-color: #007bff; color: #fff; cursor: pointer;">
                        <i class="fa fa-list"></i> {{ __('Variations') }}
                    </button>
                </div>
                <div class="mt-2 text-left d-none d-print-block" style="font-size: 11px; background: #f8f9fa; padding: 5px; border-radius: 4px; border: 1px solid #ddd; min-width: 150px;">
                    @foreach ($data->product_variations as $v)
                        <div class="d-flex justify-content-between align-items-center" style="border-bottom: 1px solid #eee; padding: 2px 0;">
                            <span style="margin-right: 10px;">{{ $v->size?->size ?? 'N/A' }} - {{ $v->color?->color ?? 'N/A' }}</span>
                            <strong>{{ variation_stock($v->id) }}</strong>
                        </div>
                    @endforeach
                </div>
            @else
                <span class="excel-stock-badge {{ (float)$stock_qty > 0 ? 'badge-stock-pos' : ((float)$stock_qty == 0 ? 'badge-stock-zero' : 'badge-stock-neg') }}">
                    {{ $stock_qty }}
                </span>
            @endif

            @if ($data->imei == 1 || $data->imei == '1')
                @php
                    $userBranchId = auth()->user()->branch_id;
                    $filterBranchId = session('branch_filter_id');
                    $purQuery = App\Models\PurchaseItem::where('product_id', $data->id)
                        ->whereNotNull('imei')
                        ->where('imei', '!=', '');
                    
                    if ($userBranchId == 1) {
                        if ($filterBranchId) {
                            $purQuery->where('branch_id', $filterBranchId);
                        }
                    } else {
                        $purQuery->where('branch_id', $userBranchId);
                    }
                    
                    $purchaseItems = $purQuery->pluck('imei')->toArray();
                    $allImeis = [];
                    foreach ($purchaseItems as $imeiStr) {
                        $imeiArray = array_filter(array_map('trim', explode("\n", str_replace("\r", "", $imeiStr))));
                        $allImeis = array_merge($allImeis, $imeiArray);
                    }

                    // Merge Adjust In IMEIs into all received IMEIs
                    $allImeis = array_merge($allImeis, $allAdjustInImeis ?? []);

                    $snQuery = App\Models\SerialNumber::where('product_id', $data->id)->where('status', 1);
                    if ($userBranchId == 1) {
                        if ($filterBranchId) {
                            $snQuery->where('branch_id', $filterBranchId);
                        }
                    } else {
                        $snQuery->where('branch_id', $userBranchId);
                    }
                    $snAvailable = $snQuery->pluck('serial')->toArray();
                    if (!empty($snAvailable)) {
                        $availableImeis = $snAvailable;
                    } else if (!App\Models\SerialNumber::where('product_id', $data->id)->exists()) {
                        $out = array_merge($allSoldImeis ?? [], $allReturnImeis ?? [], $allDamagedImeis ?? [], $allTransferOutImeis ?? [], $allAdjustOutImeis ?? []);
                        $actuallyOut = array_diff($out, $allSaleReturnImeis ?? []);
                        $availableImeis = array_diff($allImeis, $actuallyOut);
                    } else {
                        $availableImeis = [];
                    }
                @endphp
                @if (count($availableImeis) > 0)
                    <br>
                    <button type="button" class="btn btn-xs btn-info btn-view-imeis mt-1" 
                            data-product="{{ $data->name }} - {{ $data->barcode }}" 
                            data-column="{{ __('Available Stock') }}"
                            data-imeis="{{ json_encode(array_values($availableImeis)) }}" 
                            style="padding: 1px 5px; font-size: 10px; border-radius: 3px; background-color: #17a2b8; border-color: #17a2b8; color: #fff;">
                        <i class="fa fa-barcode"></i> {{ __('IMEI') }} ({{ count($availableImeis) }})
                    </button>
                @endif
            @endif

            @if (is_rack_enabled())
            {{-- Rack Badges & Quick Change Button --}}
            <div class="mt-2 d-flex flex-wrap align-items-center justify-content-center" id="rack-container-{{ $data->id }}">
                <div id="rack-badges-{{ $data->id }}" class="d-inline-flex flex-wrap align-items-center">
                    @if ($data->racks->count() > 0)
                        @foreach ($data->racks as $rk)
                            <span class="badge badge-warning text-dark font-weight-bold mr-1 mb-1" style="font-size: 11px; padding: 3px 6px;">
                                <i class="feather icon-layers"></i> {{ $rk->name }}
                            </span>
                        @endforeach
                    @else
                        <span class="badge badge-light text-muted font-italic mr-1 mb-1" style="font-size: 11px; padding: 3px 6px;">
                            {{ __('No Rack') }}
                        </span>
                    @endif
                </div>
                <button type="button" class="btn btn-xs btn-outline-primary btn-edit-rack mb-1" 
                        data-product-id="{{ $data->id }}" 
                        data-product-name="{{ $data->name }} - {{ $data->barcode }}" 
                        data-rack-ids="{{ json_encode($data->racks->pluck('id')) }}" 
                        title="{{ __('Change Rack') }}" 
                        style="padding: 2px 6px; font-size: 10px; border-radius: 4px;">
                    <i class="feather icon-edit"></i> {{ __('Rack') }}
                </button>
            </div>
            @endif
        </td>
    </tr>
@empty
    <tr>
        <td colspan="100%" class="text-center text-danger no_data_style py-4 font-weight-bold">{{ __('No Data Available') }}</td>
    </tr>
@endforelse

@forelse($products as $data)
    @php
        $count_inv = App\Models\InvoiceItem::where('product_id', $data->id)->count();
        $count_pur = App\Models\PurchaseItem::where('product_id', $data->id)->count();

        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', auth()->user()->branch_id);

        if ($userBranchId == 1) {
            if ($filterBranchId) {
                $branch_product = App\Models\BranchProduct::where('branch_id', $filterBranchId)
                    ->where('product_id', $data->id)
                    ->get();
            } else {
                $branch_product = App\Models\BranchProduct::where('product_id', $data->id)->get();
            }
        } else {
            $branch_product = App\Models\BranchProduct::where('product_id', $data->id)
                ->where('branch_id', $userBranchId)
                ->get();
        }
    @endphp
    <tr>
        <td class="table_data_style_left">{{ ($products->currentPage() - 1) * $products->perPage() + $loop->iteration }}</td>
        <td>
            @foreach ($branch_product as $branch)
                <span class="badge badge-primary">{{ $branch->branch?->name }}</span>
            @endforeach
        </td>
        <td>
            {{ $data->name }}
            @if (env('APP_SC') == 'yes')
                @if (count($data->product_variations) > 0)
                    <div class="mt-2">
                        <select name="variation[]" class="form-control variation_select"
                            data-product-id="{{ $data->id }}" style="padding-right: 30px; text-overflow: ellipsis; white-space: nowrap; overflow: hidden; min-width: 120px; font-size: 13px; height: 32px; padding-top: 4px; padding-bottom: 4px;">
                            <option value="">{{ __('Select Variation') }}</option>
                            @foreach ($data->product_variations as $variation)
                                @if ($data->id == $variation->product_id)
                                    <option data-variation_id="{{ $variation->id }}"
                                        value="{{ $variation->size?->size }}-{{ $variation->color?->color }}">
                                        {{ $variation->size?->size }}-{{ $variation->color?->color }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                @endif
            @endif
        </td>
        <td>{{ $data->barcode }}</td>
        @if (env('APP_IMEI') == 'yes')
        <td>
            @if ($data->imei == '1')
                <span class="badge badge-success">{{ __('Yes') }}</span>
            @else
                <span class="badge badge-danger">{{ __('No') }}</span>
            @endif
        </td>
        @endif
        <td>{{ $data->category?->name }}</td>
        @if (env('APP_SUB_CATEGORY') == 'yes')
            <td>{{ $data->subCategory?->name ?? '-' }}</td>
        @endif
        <td>{{ $data->purchase_price }}</td>
        <td>{{ $data->selling_price }}</td>
        <td>
            <a href="#" class="btn btn-primary-rgba generated_barcode"
                data-name="{{ $data->name }}" data-category="{{ $data->category?->name }}" data-code="{{ $data->barcode }}"
                data-id="{{ $data->id }}" data-dis_price="{{ $data->dis_selling_price }}" data-discount="{{ $data->discount }}" data-price="{{ $data->selling_price }}">
                <i class="fa fa-barcode"></i>
            </a>
        </td>
        <td class="table_data_style_right">
            <div class="dropdown">
                <button class="btn add_list_btn btn-sm dropdown-toggle" type="button"
                    data-toggle="dropdown">
                    {{ __('Action') }}
                </button>
                <div class="dropdown-menu">
                    @if (check_permission('product.edit'))
                        <a href="{{ route('product.edit', $data->id) }}"
                            class="dropdown-item text-primary">
                            <i class="feather icon-edit"></i> {{ __('Edit') }}
                        </a>
                    @endif

                    @if (check_permission('product.destroy'))
                        @if ($count_inv < 1 && $count_pur < 1)
                            <a href="#" data-toggle="modal"
                                data-target="#deleteModal-{{ $data->id }}"
                                class="dropdown-item text-danger">
                                <i class="feather icon-trash"></i> {{ __('Delete') }}
                            </a>
                        @endif
                    @endif
                </div>
            </div>
        </td>
    </tr>
    <form action="{{ route('product.destroy', $data->id) }}" method="POST">
        @csrf
        <x-delete-modal title="{{ __('Product') }}" id="{{ $data->id }}" />
    </form>

@empty
    @if($products->currentPage() == 1)
        <tr>
            <td colspan="100%" class="text-center no_data_style text-danger py-4">{{ __('No Data Available') }}
            </td>
        </tr>
    @endif
@endforelse

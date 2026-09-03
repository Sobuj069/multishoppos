@extends('backend.layouts.master')
@section('section-title', __('Return'))
@section('page-title', __('Return Purchase List'))

@push('css')
<style>
    .filter-card {
        background: #ffffff;
        border: 1.5px solid #94a3b8;
        border-radius: 12px;
        box-shadow: 0 4px 16px -2px rgba(15, 23, 42, 0.06);
        margin-bottom: 20px;
        padding: 18px;
    }
    .dark-theme .filter-card {
        background: #130f2e;
        border-color: #334155;
    }
    .list-table-card {
        background: #ffffff;
        border: 1.5px solid #94a3b8;
        border-radius: 12px;
        box-shadow: 0 4px 16px -2px rgba(15, 23, 42, 0.06);
        overflow: hidden;
        margin-bottom: 50px;
    }
    .dark-theme .list-table-card {
        background: #130f2e;
        border-color: #334155;
    }
    .modern-table {
        border-collapse: collapse !important;
        width: 100% !important;
        border: 1.5px solid #64748b !important;
    }
    .modern-table thead th {
        background: #0f172a !important;
        color: #ffffff !important;
        font-weight: 800 !important;
        font-size: 12px !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
        border: 1px solid #334155 !important;
        padding: 11px 8px !important;
        vertical-align: middle !important;
        text-align: center;
    }
    .modern-table tbody td {
        border: 1px solid #cbd5e1 !important;
        vertical-align: middle !important;
        padding: 9px 8px !important;
        font-size: 13px !important;
    }
    .dark-theme .modern-table tbody td {
        border: 1px solid #334155 !important;
        color: #e2e8f0 !important;
    }
    .modern-table tbody tr:hover {
        background-color: #f8fafc;
    }
    .dark-theme .modern-table tbody tr:hover {
        background-color: #1e293b;
    }
    .table-footer-row {
        background: #0f172a !important;
        color: #ffffff !important;
    }
    .table-footer-row td {
        background: #0f172a !important;
        color: #ffffff !important;
        border: 1px solid #334155 !important;
        font-size: 15px !important;
        font-weight: 800 !important;
        padding: 12px 10px !important;
    }
    .table-footer-row .total-val {
        color: #10b981 !important;
        font-size: 18px !important;
    }
    .btn-filter-action {
        background: #0f172a !important;
        color: #ffffff !important;
        font-weight: 700;
        border-radius: 8px;
        padding: 8px 18px;
        border: 1px solid #334155;
        transition: all 0.2s ease;
    }
    .btn-filter-action:hover {
        background: #1e293b !important;
        color: #ffffff !important;
        transform: translateY(-1px);
    }
    .btn-reset-action {
        background: #ef4444 !important;
        color: #ffffff !important;
        font-weight: 700;
        border-radius: 8px;
        padding: 8px 18px;
        border: 1px solid #dc2626;
        transition: all 0.2s ease;
    }
    .btn-reset-action:hover {
        background: #dc2626 !important;
        color: #ffffff !important;
        transform: translateY(-1px);
    }
    .btn-print-action {
        background: #334155 !important;
        color: #ffffff !important;
        font-weight: 700;
        border-radius: 8px;
        padding: 8px 20px;
        border: 1px solid #475569;
        transition: all 0.2s ease;
    }
    .btn-print-action:hover {
        background: #0f172a !important;
        color: #ffffff !important;
        transform: translateY(-1px);
    }
</style>
@endpush

@section('content')
    <div class="row">
        <div class="col-lg-12">
            {{-- Filter Card --}}
            <div class="filter-card" id="h-hide">
                <form action="{{ url('rtnPurchase')}}">
                    <div class="form-row">
                        <div class="form-group col-md-3">
                            <label class="font-weight-bold mb-1" style="font-size: 12.5px;">{{ __('Barcode / Product / Purchase') }}</label>
                            <input type="text" name="barcode" class="form-control barcode-filter-input font-weight-bold" data-barcode-input
                                placeholder="{{ __('Scan Barcode / Purchase / Product') }}" value="{{ $barcode ?? '' }}" style="border-radius: 8px; border: 1.5px solid #94a3b8;">
                        </div>
                        <div class="form-group col-md-3">
                            <label class="font-weight-bold mb-1" style="font-size: 12.5px;">{{ __('Supplier') }}</label>
                            <select class="select2 form-control" name="supplier_id" style="width: 100%;">
                                <option selected value="">{{ __('Select Supplier') }}</option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" {{ ($supplier->id == ($supplier_id ?? '')) ? 'selected' : '' }}>{{ $supplier->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label class="font-weight-bold mb-1" style="font-size: 12.5px;">{{ __('Start Date') }}</label>
                            <input type="date" name="startDate" class="form-control font-weight-bold" value="{{ $startDate ?? '' }}" style="border-radius: 8px; border: 1.5px solid #94a3b8;">
                        </div>
                        <div class="form-group col-md-3">
                            <label class="font-weight-bold mb-1" style="font-size: 12.5px;">{{ __('End Date') }}</label>
                            <input type="date" name="endDate" class="form-control font-weight-bold" value="{{ $endDate ?? '' }}" style="border-radius: 8px; border: 1.5px solid #94a3b8;">
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mt-2">
                        <div class="d-flex align-items-center gap-2">
                            <button class="btn btn-filter-action" type="submit">
                                <i class="fa fa-sliders mr-1"></i> {{ __('Filter') }}
                            </button>
                            <a href="{{ url('rtnPurchase') }}" class="btn btn-reset-action ml-2">{{ __('Reset') }}</a>
                        </div>
                        <a href="javascript:void(0)" class="btn btn-print-action" onclick="window.print()">
                            <i class="feather icon-printer mr-1"></i> {{ __('Print') }}
                        </a>
                    </div>
                </form>
            </div>

            {{-- Table Card --}}
            <div class="list-table-card">
                <div class="p-3">
                    <div class="table-responsive">
                        <table id="datatable-buttons" class="table modern-table table-striped text-center">
                            <thead>
                                <tr>
                                    <th width="4%">{{ __('#SL') }}</th>
                                    <th width="10%">{{ __('Date') }}</th>
                                    <th width="12%">{{ __('Purchase No') }}</th>
                                    <th width="10%">{{ __('Branch') }}</th>
                                    <th class="text-left" width="22%">{{ __('Product') }}</th>
                                    <th width="12%">{{ __('Qty') }}</th>
                                    <th width="10%">{{ __('Return By') }}</th>
                                    <th width="10%">{{ __('Supplier') }}</th>
                                    <th width="10%">{{ __('Price') }}</th>
                                    <th width="5%">{{ __('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $total_amt = 0;
                                @endphp
                                @forelse ($returns as $key=> $item)
                                    @php
                                        $returnItems= App\Models\ReturnPurchaseItem::where('rtnPurchase_id',$item->id)->get();
                                        $total_amt += $item->total_return;
                                    @endphp
                                    <tr>
                                        <td><strong>{{ $key+1 }}</strong></td>
                                        <td>{{ date('Y-m-d', strtotime($item->date)) }}</td>
                                        <td><strong>{{ $item->purchase?->purchase_no ?? 'Deleted' }}</strong></td>
                                        <td>{{ $item->branch?->name }}</td>
                                        <td class="text-left">
                                            @foreach ($returnItems as $rtn)
                                                <div class="font-weight-bold text-dark">{{ $rtn->product?->name }}</div>
                                                @if($rtn->product_variation_id != null)
                                                    <span class="badge badge-light border text-muted" style="font-size: 11px;">
                                                        {{ $rtn->product_variation?->size?->size }} - {{ $rtn->product_variation?->color?->color }}
                                                    </span>
                                                @endif
                                            @endforeach
                                        </td>
                                        <td>
                                            @foreach ($returnItems as $rtn)
                                                <div>
                                                    @if ($rtn->product?->unit?->related_unit == null)
                                                        <strong>{{ $rtn->main_qty }}</strong> <small class="text-muted">{{ $rtn->product?->unit?->name }}</small>
                                                    @else
                                                        <strong>{{ $rtn->main_qty }}</strong> <small class="text-muted">{{ $rtn->product?->unit?->name }}</small> - 
                                                        <strong>{{ $rtn->sub_qty }}</strong> <small class="text-muted">{{ $rtn->product?->unit?->related_unit?->name }}</small>
                                                    @endif
                                                    @if (!empty($rtn->imei))
                                                        <br><small class="text-muted"><i class="fa fa-barcode mr-1"></i>{{ str_replace("\n", ", ", $rtn->imei) }}</small>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </td>
                                        <td>{{ $item->user?->name }}</td>
                                        <td>{{ $item->supplier?->name }}</td>
                                        <td class="font-weight-bold">৳ {{ number_format($item->total_return, 2) }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-outline-dark dropdown-toggle font-weight-bold py-1 px-2" type="button"
                                                    id="dropdownMenuButton" data-toggle="dropdown" style="border-radius: 6px;">
                                                    {{ __('Action') }}
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton">
                                                    @if (check_permission('purchase.destroy'))
                                                        <a class="dropdown-item text-danger font-weight-bold" href="#" data-toggle="modal"
                                                            data-target="#deleteModal-{{$item->id}}">
                                                            <i class="feather icon-trash mr-1"></i> {{ __('Delete') }}
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                            {{-- delete modal --}}
                                            <form action="{{ route('return.purchase.delete', $item->id) }}" method="GET">
                                                @csrf
                                                <x-delete-modal title="{{ __('Return') }}" id="{{ $item->id }}" />
                                                <input type="hidden" name="return_id" value="{{$item->id}}">
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center py-4 text-muted font-weight-bold">
                                            <i class="feather icon-inbox mr-1"></i> {{ __('No Return Purchase Records Found') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr class="table-footer-row text-right">
                                    <td colspan="7" class="text-right text-white">
                                        {{ __('Total Return Amount') }}:
                                    </td>
                                    <td colspan="2" class="text-left">
                                        <span class="total-val">৳ {{ number_format($total_amt, 2) }}</span>
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

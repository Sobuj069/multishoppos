@extends('backend.layouts.master')
@section('section-title', __('Procurement'))
@section('page-title', __('Purchase Returns Matrix'))

@push('css')
<style>
    /* 4-Tier KPI Bento Grid */
    .kpi-bento-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }
    .kpi-bento-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 16px -2px rgba(15, 23, 42, 0.05);
        padding: 16px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
        transition: all 0.2s ease;
    }
    .kpi-bento-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px -4px rgba(15, 23, 42, 0.1);
    }
    .dark-theme .kpi-bento-card {
        background: #140e0b;
        border-color: #2b1b14;
    }
    .kpi-icon-pill {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: #ffffff;
        flex-shrink: 0;
    }
    .kpi-title {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        margin-bottom: 4px;
    }
    .dark-theme .kpi-title {
        color: #94a3b8;
    }
    .kpi-value {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.5px;
    }
    .dark-theme .kpi-value {
        color: #ffffff;
    }

    /* Filter Strip */
    .filter-bento-strip {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 16px -2px rgba(15, 23, 42, 0.05);
        padding: 18px 20px;
        margin-bottom: 20px;
    }
    .dark-theme .filter-bento-strip {
        background: #140e0b;
        border-color: #2b1b14;
    }

    .matrix-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 20px -4px rgba(15, 23, 42, 0.06);
        overflow: hidden;
        margin-bottom: 40px;
    }
    .dark-theme .matrix-card {
        background: #140e0b;
        border-color: #2b1b14;
    }

    .modern-table {
        margin-bottom: 0 !important;
        border-collapse: separate !important;
        border-spacing: 0 !important;
        width: 100% !important;
    }
    .modern-table thead th {
        background: linear-gradient(135deg, #18120e 0%, #0f172a 100%) !important;
        color: #ffffff !important;
        font-size: 11.5px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
        padding: 12px 10px !important;
        border: none !important;
        vertical-align: middle !important;
        text-align: center;
    }
    .modern-table tbody tr {
        transition: background-color 0.15s ease;
        border-bottom: 1px solid #f1f5f9;
    }
    .modern-table tbody tr:hover {
        background-color: #f8fafc;
    }
    .dark-theme .modern-table tbody tr:hover {
        background-color: #1a130f;
    }
    .modern-table tbody td {
        padding: 12px 10px !important;
        vertical-align: middle !important;
        font-size: 13px !important;
        border-top: 1px solid #e2e8f0 !important;
    }
    .dark-theme .modern-table tbody td {
        border-top-color: #2b1b14 !important;
        color: #e2e8f0;
    }

    .table-footer-row {
        background: #0f172a !important;
        color: #ffffff !important;
    }
    .table-footer-row td {
        background: #0f172a !important;
        color: #ffffff !important;
        font-size: 14px !important;
        font-weight: 800 !important;
        padding: 14px 10px !important;
        border: none !important;
    }
    .table-footer-row .total-val {
        color: #ef4444 !important;
        font-size: 18px !important;
    }

    .btn-filter-action {
        background: #872c00 !important;
        color: #ffffff !important;
        font-weight: 700;
        border-radius: 8px;
        padding: 8px 18px;
        border: none;
        transition: all 0.2s ease;
    }
    .btn-filter-action:hover {
        background: #9e3602 !important;
        transform: translateY(-1px);
    }
    .btn-reset-action {
        background: #f1f5f9 !important;
        color: #475569 !important;
        font-weight: 700;
        border-radius: 8px;
        padding: 8px 18px;
        border: 1px solid #cbd5e1;
        transition: all 0.2s ease;
    }
    .btn-reset-action:hover {
        background: #fee2e2 !important;
        color: #dc2626 !important;
        border-color: #fca5a5;
    }
    .btn-print-action {
        background: #1e293b !important;
        color: #ffffff !important;
        font-weight: 700;
        border-radius: 8px;
        padding: 8px 18px;
        border: 1px solid #334155;
        transition: all 0.2s ease;
    }
    @media (max-width: 767.98px) {
        .filter-bento-strip {
            padding: 10px 12px !important;
            margin-bottom: 12px !important;
        }
        .filter-bento-strip .form-group {
            margin-bottom: 6px !important;
        }
        .filter-bento-strip .form-control,
        .filter-bento-strip .btn {
            height: 36px !important;
            font-size: 12px !important;
        }
        .filter-bento-strip label {
            font-size: 10.5px !important;
            margin-bottom: 2px !important;
        }
        .kpi-bento-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 8px !important;
        }
        .kpi-bento-card {
            padding: 10px 12px !important;
            border-radius: 10px !important;
            min-height: 70px !important;
        }
        .kpi-bento-card .kpi-title {
            font-size: 10px !important;
        }
        .kpi-bento-card .kpi-value {
            font-size: 15px !important;
        }
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        {{-- 4-Tier Bento KPI Summary Strip --}}
        @php
            $totalReturnsCount = $returns->total();
            $totalReturnValue = \App\Models\ReturnPurchase::sum('total_return');
            $todayReturnsCount = \App\Models\ReturnPurchase::whereDate('created_at', date('Y-m-d'))->count();
            $todayReturnValue = \App\Models\ReturnPurchase::whereDate('created_at', date('Y-m-d'))->sum('total_return');
        @endphp
        <div class="kpi-bento-grid">
            <div class="kpi-bento-card">
                <div>
                    <div class="kpi-title">{{ __('Total Returns Count') }}</div>
                    <div class="kpi-value">{{ number_format($totalReturnsCount) }}</div>
                </div>
                <div class="kpi-icon-pill" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">
                    <i class="feather icon-corner-up-left"></i>
                </div>
            </div>

            <div class="kpi-bento-card">
                <div>
                    <div class="kpi-title">{{ __('Total Returned Value') }}</div>
                    <div class="kpi-value text-danger">{{ empty(get_setting('com_currency')) ?: get_setting('com_currency') }} {{ number_format($totalReturnValue, 2) }}</div>
                </div>
                <div class="kpi-icon-pill" style="background: linear-gradient(135deg, #872c00 0%, #b53d00 100%);">
                    <i class="feather icon-trending-down"></i>
                </div>
            </div>

            <div class="kpi-bento-card">
                <div>
                    <div class="kpi-title">{{ __('Today Returned Orders') }}</div>
                    <div class="kpi-value">{{ number_format($todayReturnsCount) }}</div>
                </div>
                <div class="kpi-icon-pill" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);">
                    <i class="feather icon-clock"></i>
                </div>
            </div>

            <div class="kpi-bento-card">
                <div>
                    <div class="kpi-title">{{ __('Today Return Amount') }}</div>
                    <div class="kpi-value">{{ empty(get_setting('com_currency')) ?: get_setting('com_currency') }} {{ number_format($todayReturnValue, 2) }}</div>
                </div>
                <div class="kpi-icon-pill" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                    <i class="feather icon-check-circle"></i>
                </div>
            </div>
        </div>

        {{-- Filter Strip --}}
        <div class="filter-bento-strip" id="h-hide">
            <form action="{{ url('rtnPurchase')}}">
                <div class="form-row align-items-end">
                    <div class="form-group col-6 col-md-3 mb-2 px-1 px-md-2">
                        <label class="font-weight-bold mb-1" style="font-size: 11.5px; text-transform: uppercase;">{{ __('Barcode / Purchase No') }}</label>
                        <input type="text" name="barcode" class="form-control barcode-filter-input font-weight-bold" data-barcode-input
                            placeholder="{{ __('Scan or type ref...') }}" value="{{ $barcode ?? '' }}" style="border-radius: 8px; border: 1.5px solid #cbd5e1; height: 40px;">
                    </div>
                    <div class="form-group col-6 col-md-3 mb-2 px-1 px-md-2">
                        <label class="font-weight-bold mb-1" style="font-size: 11.5px; text-transform: uppercase;">{{ __('Supplier') }}</label>
                        <select class="select2 form-control" name="supplier_id" style="width: 100%;">
                            <option selected value="">{{ __('All Suppliers') }}</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ ($supplier->id == ($supplier_id ?? '')) ? 'selected' : '' }}>{{ $supplier->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-6 col-md-2 mb-2 px-1 px-md-2">
                        <label class="font-weight-bold mb-1" style="font-size: 11.5px; text-transform: uppercase;">{{ __('Start Date') }}</label>
                        <input type="date" name="startDate" class="form-control font-weight-bold" value="{{ $startDate ?? '' }}" style="border-radius: 8px; border: 1.5px solid #cbd5e1; height: 40px;">
                    </div>
                    <div class="form-group col-6 col-md-2 mb-2 px-1 px-md-2">
                        <label class="font-weight-bold mb-1" style="font-size: 11.5px; text-transform: uppercase;">{{ __('End Date') }}</label>
                        <input type="date" name="endDate" class="form-control font-weight-bold" value="{{ $endDate ?? '' }}" style="border-radius: 8px; border: 1.5px solid #cbd5e1; height: 40px;">
                    </div>
                    <div class="form-group col-12 col-md-2 mb-2 px-1 px-md-2 d-flex align-items-center gap-2">
                        <button type="submit" class="btn btn-filter-action flex-grow-1" style="height: 40px;">
                            <i class="feather icon-filter mr-1"></i> {{ __('Filter') }}
                        </button>
                        <a href="{{ url('rtnPurchase') }}" class="btn btn-reset-action" style="height: 40px;">
                            <i class="feather icon-rotate-ccw"></i>
                        </a>
                        <a href="javascript:void(0)" class="btn btn-print-action" onclick="window.print()" style="height: 40px;">
                            <i class="feather icon-printer"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>

        {{-- Table Matrix Card --}}
        <div class="matrix-card">
            <div class="table-responsive">
                <table class="table modern-table text-center">
                    <thead>
                        <tr>
                            <th width="4%">#SL</th>
                            <th width="10%">{{ __('Date') }}</th>
                            <th width="12%">{{ __('Purchase No') }}</th>
                            <th width="10%">{{ __('Branch') }}</th>
                            <th class="text-left" width="22%">{{ __('Product Details') }}</th>
                            <th width="12%">{{ __('Return Qty') }}</th>
                            <th width="10%">{{ __('Return By') }}</th>
                            <th width="10%">{{ __('Supplier') }}</th>
                            <th width="10%">{{ __('Total Return') }}</th>
                            <th width="5%">{{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $total_amt = 0;
                        @endphp
                        @forelse ($returns as $key => $item)
                            @php
                                $returnItems = App\Models\ReturnPurchaseItem::where('rtnPurchase_id', $item->id)->get();
                                $total_amt += $item->total_return;
                            @endphp
                            <tr>
                                <td class="font-weight-bold text-muted">{{ $key + 1 }}</td>
                                <td>{{ date('d M, Y', strtotime($item->date)) }}</td>
                                <td>
                                    <span class="badge badge-light border font-weight-bold px-2 py-1" style="font-size: 12px;">
                                        {{ $item->purchase?->purchase_no ?? ('#'.$item->purchase_id) }}
                                    </span>
                                </td>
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
                                <td><strong>{{ $item->supplier?->name }}</strong></td>
                                <td class="font-weight-bold text-danger">{{ empty(get_setting('com_currency')) ?: get_setting('com_currency') }} {{ number_format($item->total_return, 2) }}</td>
                                <td class="text-center" style="white-space: nowrap;">
                                    <div class="dropdown d-inline-block">
                                        <button class="btn add_list_btn btn-sm dropdown-toggle rounded-lg" type="button"
                                            id="dropdownMenuButton-{{ $item->id }}" data-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" style="padding: 4px 12px; font-weight: 700; font-size: 13px;">
                                            {{ __('Action') }}
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right shadow-lg border-0 rounded-xl" aria-labelledby="dropdownMenuButton-{{ $item->id }}" style="min-width: 160px; z-index: 1060;">
                                            @if (check_permission('purchase.destroy'))
                                                <a class="dropdown-item py-2 text-danger font-weight-bold" href="#" data-toggle="modal"
                                                    data-target="#deleteModal-{{$item->id}}">
                                                    <i class="feather icon-trash mr-2"></i> {{ __('Delete') }}
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                    {{-- delete modal --}}
                                    <form action="{{ route('return.purchase.delete', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        @csrf
                                        <x-delete-modal title="{{ __('Return') }}" id="{{ $item->id }}" />
                                        <input type="hidden" name="return_id" value="{{$item->id}}">
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-5 text-muted font-weight-bold">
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
                                <span class="total-val">{{ empty(get_setting('com_currency')) ?: get_setting('com_currency') }} {{ number_format($total_amt, 2) }}</span>
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            @if ($returns->hasPages())
                <div class="p-3 d-flex justify-content-end border-top">
                    {{ $returns->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
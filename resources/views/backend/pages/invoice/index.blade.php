@extends('backend.layouts.master')
@section('section-title', __('Invoice'))
@section('page-title', __('Invoice List'))
@if (check_permission('invoice.create'))
    @section('action-button')
        <a href="{{ route('invoice.create') }}" class="btn add_list_btn">
            <i class="mr-2 feather icon-plus"></i>
            {{ __('Add Invoice') }}
        </a>
    @endsection
@endif
@push('css')
    <style>
        @media print {

            table,
            table th,
            table td {
                color: black !important;
            }

            .h-hide {
                display: none;
            }
        }

        .table-responsive {
            overflow: visible !important;
        }

        @media (max-width: 768px) {
            .table-responsive {
                overflow-x: auto !important;
                overflow-y: hidden !important;
            }
        }

        .card_style {
            overflow: visible !important;
        }

        /* Modern Status Badges */
        .badge-status {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            font-size: 11.5px;
            font-weight: 700;
            border-radius: 9999px;
            line-height: 1.3;
            letter-spacing: 0.3px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        }
        .badge-status i {
            font-size: 11px;
        }
        .badge-status.badge-paid {
            background-color: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }
        .badge-status.badge-partial {
            background-color: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
        }
        .badge-status.badge-due {
            background-color: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }
        .badge-status.badge-returned {
            background-color: #fdf2f8;
            color: #be185d;
            border: 1px solid #fbcfe8;
        }

        /* Secondary Modification Tag (Edited / Exchange) */
        .badge-tag {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            padding: 2px 8px;
            font-size: 10px;
            font-weight: 700;
            border-radius: 5px;
            line-height: 1.2;
            letter-spacing: 0.2px;
        }
        .badge-tag-edited {
            background-color: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
        }
        .badge-tag-exchange {
            background-color: #f5f3ff;
            color: #7c3aed;
            border: 1px solid #ddd6fe;
        }

        /* Modern Action Button */
        .btn-invoice-action {
            background-color: #f8fafc;
            color: #334155;
            border: 1px solid #cbd5e1;
            font-weight: 600;
            font-size: 12px;
            padding: 5px 12px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease-in-out;
            cursor: pointer;
        }
        .btn-invoice-action:hover, .btn-invoice-action:focus {
            background-color: #f1f5f9;
            color: #0f172a;
            border-color: #94a3b8;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
        }
        .btn-invoice-action:after {
            margin-left: 6px;
            vertical-align: middle;
        }

        /* Modern Dropdown Menu */
        .dropdown-menu-modern {
            min-width: 180px;
            padding: 6px;
            border-radius: 10px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.12), 0 8px 10px -6px rgba(0, 0, 0, 0.08) !important;
            border: 1px solid #e2e8f0 !important;
            background-color: #ffffff;
            z-index: 1050;
        }
        .dropdown-menu-modern .dropdown-item {
            padding: 7px 12px;
            font-size: 12.5px;
            font-weight: 600;
            color: #334155;
            border-radius: 6px;
            display: flex;
            align-items: center;
            transition: all 0.15s ease;
        }
        .dropdown-menu-modern .dropdown-item i {
            font-size: 14px;
            width: 18px;
            text-align: center;
        }
        .dropdown-menu-modern .dropdown-item:hover {
            background-color: #f1f5f9;
            color: #0f172a;
        }
        .dropdown-menu-modern .dropdown-item.text-danger:hover {
            background-color: #fef2f2;
            color: #dc2626 !important;
        }
        .dropdown-menu-modern .dropdown-item.text-success:hover {
            background-color: #ecfdf5;
            color: #047857 !important;
        }

        /* Dark Theme Adaptability */
        .dark-theme .btn-invoice-action, body.dark-theme .btn-invoice-action {
            background-color: #1e293b;
            color: #e2e8f0;
            border-color: #334155;
        }
        .dark-theme .btn-invoice-action:hover, body.dark-theme .btn-invoice-action:hover {
            background-color: #334155;
            color: #ffffff;
        }
        .dark-theme .dropdown-menu-modern, body.dark-theme .dropdown-menu-modern {
            background-color: #1e293b !important;
            border-color: #334155 !important;
        }
        .dark-theme .dropdown-menu-modern .dropdown-item, body.dark-theme .dropdown-menu-modern .dropdown-item {
            color: #cbd5e1;
        }
        .dark-theme .dropdown-menu-modern .dropdown-item:hover, body.dark-theme .dropdown-menu-modern .dropdown-item:hover {
            background-color: #334155;
            color: #ffffff;
        }

        /* Details Modal Theme Adaptability */
        .summary-box-modal {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 15px;
            transition: all 0.3s ease;
        }
        .modal-detail-label {
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }
        .modal-detail-value {
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
        }
        
        /* Dark Mode Overrides for Details Modal */
        .dark-theme .modal-content,
        body.dark-theme .modal-content {
            background-color: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
        }
        .dark-theme .summary-box-modal,
        body.dark-theme .summary-box-modal {
            background-color: #0f172a !important;
            border-color: #334155 !important;
        }
        .dark-theme .modal-detail-label,
        body.dark-theme .modal-detail-label {
            color: #94a3b8 !important;
        }
        .dark-theme .modal-detail-value,
        body.dark-theme .modal-detail-value {
            color: #f1f5f9 !important;
        }
        .dark-theme .modal-body .table,
        body.dark-theme .modal-body .table {
            color: #f1f5f9 !important;
        }
        .dark-theme .modal-body .table thead th,
        body.dark-theme .modal-body .table thead th {
            background-color: #0f172a !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
        }
        .dark-theme .modal-body .table td,
        body.dark-theme .modal-body .table td {
            border-color: #334155 !important;
            color: #f1f5f9 !important;
        }
        .dark-theme .modal-body .bg-light,
        body.dark-theme .modal-body .bg-light {
            background-color: #0f172a !important;
        }
        .dark-theme .modal-body .text-muted,
        body.dark-theme .modal-body .text-muted {
            color: #94a3b8 !important;
        }
        .dark-theme .modal-body hr,
        body.dark-theme .modal-body hr {
            border-top-color: #334155 !important;
        }
    </style>
@endpush
@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card m-b-30 card_style">
                <div class="card-body pt-1">
                    <form action="{{ route('invoice.index') }}" method="GET">
                        <div class="row h-hide align-items-end mb-2">
                            <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-12 mb-2">
                                <label class="font-weight-bold text-muted small mb-1">{{ __('Start Date') }}</label>
                                <input type="date" class="form-control" name="startDate" value="{{ $startDate }}" />
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-12 mb-2">
                                <label class="font-weight-bold text-muted small mb-1">{{ __('End Date') }}</label>
                                <input type="date" class="form-control" name="endDate" value="{{ $endDate }}" />
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-12 mb-2">
                                <label class="font-weight-bold text-muted small mb-1">{{ __('Barcode / Invoice') }}</label>
                                <input type="text" placeholder="{{ __('Scan Barcode / Invoice No') }}" name="barcode"
                                    value="{{ $barcode ?? ($invoice_no ?? '') }}" class="form-control barcode-filter-input" data-barcode-input>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-12 mb-2">
                                <label class="font-weight-bold text-muted small mb-1">{{ __('Product') }}</label>
                                <select name="product_id" id="" class="select2 form-control">
                                    <option value="">{{ __('Select Product') }}</option>
                                    @foreach ($allProduct as $item)
                                        <option value="{{ $item->id }}"{{ $product_id == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-12 mb-2">
                                <label class="font-weight-bold text-muted small mb-1">{{ __('Category') }}</label>
                                <select name="category_id" id="" class="select2 form-control">
                                    <option value="">{{ __('Select Category') }}</option>
                                    @foreach ($allCategory ?? [] as $item)
                                        <option value="{{ $item->id }}"{{ ($category_id ?? '') == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @if (env('APP_SUB_CATEGORY') == 'yes')
                                <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-12 mb-2">
                                    <label class="font-weight-bold text-muted small mb-1">{{ __('Sub Category') }}</label>
                                    <select name="sub_category_id" id="" class="select2 form-control">
                                        <option value="">{{ __('Select Sub Category') }}</option>
                                        @foreach ($allSubCategory ?? [] as $subItem)
                                            <option value="{{ $subItem->id }}"{{ ($sub_category_id ?? '') == $subItem->id ? 'selected' : '' }}>
                                                {{ $subItem->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                            <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-12 mb-2">
                                <label class="font-weight-bold text-muted small mb-1">{{ __('Customer') }}</label>
                                <select name="customer_id" id="" class="select2 form-control">
                                    <option value="">{{ __('Select Customer') }}</option>
                                    @foreach ($allCustomer as $item)
                                        <option
                                            value="{{ $item->id }}"{{ $customer_id == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }} {{ $item->phone }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-12 mb-2">
                                <label class="font-weight-bold text-muted small mb-1">{{ __('Supplier') }}</label>
                                <select name="supplier_id" id="" class="select2 form-control">
                                    <option value="">{{ __('Select Supplier') }}</option>
                                    @foreach ($allSupplier as $item)
                                        <option
                                            value="{{ $item->id }}"{{ $supplier_id == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @if (env('APP_IMEI') == 'yes')
                            <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-12 mb-2">
                                <label class="font-weight-bold text-muted small mb-1">{{ __('IMEI') }}</label>
                                <input type="text" placeholder="{{ __('Enter IMEI') }}" name="imei"
                                    value="{{ $imei }}" class="form-control">
                            </div>
                            @endif
                            <div class="col-xl-3 col-lg-4 col-md-6 col-12 mb-2 d-flex align-items-center">
                                
                                <a href="{{ route('invoice.index') }}" class="btn add_list_btn_reset mr-1">{{ __('Reset') }}</a>
                                <a href="" class="btn add_list_btn ml-auto" onclick="window.print()">{{ __('Print') }}</a>
                            </div>
                        </div>
                    </form>
                    <div class="table-responsive mt-2">
                        <table id="datatable-buttons" class="table table-striped table-bordered w-100" style="width: 100% !important;">
                            <thead class="header_bg">
                                <tr class="text-center">
                                    <th class="header_style_left"> {{ __('#SL') }} </th>
                                    <th> {{ __('Date') }} </th>
                                    <th> {{ __('Invoice No') }} </th>
                                    <th> {{ __('Customer') }} </th>
                                    <th> {{ __('Total Amount') }} </th>
                                    <th> {{ __('Total Paid') }} </th>
                                    <th> {{ __('Total Due') }} </th>
                                    <th> {{ __('Status') }} </th>
                                    <th class="header_style_right"> {{ __('Action') }} </th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $total_paid = 0;
                                    $total_amt = 0;
                                    $total_due = 0;
                                    $total_profit = 0;
                                @endphp
                                @forelse($invoices as $key => $data)
                                    @php
                                        $total_paid += $data->total_paid;
                                        $total_amt += $data->total_amount;
                                        $total_due += $data->total_due;
                                        $inv_items = App\Models\InvoiceItem::where('invoice_id', $data->id)->get();
                                        $payments = App\Models\BankTransaction::where('invoice_id', $data->id)->get();
                                        $pay_count = $payments->count();
                                        $return_tbl = App\Models\ReturnTbl::where('invoice_id', $data->id)->first();
                                        $del_invoice = App\Models\Invoice::where('id', $data->id)->latest()->first();
                                        // dd($del_invoice->id);
                                    @endphp
                                    <tr class="text-center">
                                        <td class="table_data_style_left">{{ $key + 1 }}</td>
                                        <td>{{ $data->date }}</td>
                                        <td>
                                            <a href="javascript:void(0)" data-toggle="modal" data-target="#detailsModal-{{ $data->id }}" class="text-primary font-weight-bold" title="{{ __('Click to View Details') }}">
                                                {{ $data->invoice_no }}
                                            </a>
                                            @if(!empty($data->consignment_id))
                                                <div><span class="badge bg-primary text-white mt-1" style="font-size: 11px; font-family: monospace;">CID: {{ $data->consignment_id }}</span></div>
                                            @endif
                                        </td>
                                        <td>{{ $data->customer->name }}</td>
                                        @php
                                            $purchaseCost = 0;
                                            $saleCost = 0;
                                            foreach($inv_items as $item) {
                                                $purchaseCost += $item->pur_subtotal;
                                                $saleCost += $item->inv_subtotal;
                                            }
                                            $profit = $saleCost - $purchaseCost - $data->discount_amount;
                                            $total_profit += $profit;
                                        @endphp
                                        <td>{{ $data->total_amount }}</td>
                                        <td>{{ $data->total_paid }}</td>
                                        <td>{{ $data->total_due }}</td>
                                        <td>
                                            @if ($data->status == 2)
                                                <span class="badge-status badge-returned"><i class="feather icon-corner-up-left"></i> {{ __('Returned') }}</span>
                                            @elseif ($data->total_due <= 0 && $data->total_paid > 0)
                                                <span class="badge-status badge-paid"><i class="feather icon-check-circle"></i> {{ __('Paid') }}</span>
                                            @elseif ($data->total_paid > 0 && $data->total_due > 0)
                                                <span class="badge-status badge-partial"><i class="feather icon-clock"></i> {{ __('Partial') }}</span>
                                            @else
                                                <span class="badge-status badge-due"><i class="feather icon-alert-circle"></i> {{ __('Due') }}</span>
                                            @endif

                                            @if ($data->is_edited == 1 || $data->edit_status == 'edited')
                                                <div class="mt-1"><span class="badge-tag badge-tag-edited" title="{{ __('Invoice was edited') }}"><i class="feather icon-edit-2"></i> {{ __('Edited') }}</span></div>
                                            @elseif($data->is_edited == 2 || $data->edit_status == 'exchange')
                                                <div class="mt-1"><span class="badge-tag badge-tag-exchange" title="{{ __('Invoice was exchanged') }}"><i class="feather icon-refresh-cw"></i> {{ __('Exchange') }}</span></div>
                                            @endif
                                        </td>
                                        <td class="table_data_style_right text-center" style="white-space: nowrap;">
                                            <div class="dropdown d-inline-block">
                                                <button class="btn btn-invoice-action dropdown-toggle" type="button"
                                                    id="dropdownMenuButton-{{ $data->id }}" data-toggle="dropdown" data-boundary="window">
                                                    <i class="feather icon-more-horizontal mr-1 text-muted"></i> {{ __('Action') }}
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-right shadow border-0 dropdown-menu-modern" aria-labelledby="dropdownMenuButton-{{ $data->id }}">
                                                    <a class="dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#detailsModal-{{ $data->id }}">
                                                        <i class="feather icon-eye text-info mr-2"></i> <span>{{ __('View Details') }}</span>
                                                    </a>

                                                    <a class="dropdown-item" href="{{ route('invoice.print', $data->id) }}" target="_blank">
                                                        <i class="feather icon-printer text-success mr-2"></i> <span>{{ __('Print Invoice') }}</span>
                                                    </a>
                                                     @if (check_permission('invoice.edit'))
                                                         @if ($return_tbl?->invoice_id == $data->id)
                                                             <a class="dropdown-item text-muted disabled" href="#" onclick="alert('{{ __('This invoice has returns and cannot be edited. Please delete the return first.') }}'); return false;">
                                                                 <i class="feather icon-edit text-muted mr-2"></i> <span>{{ __('Edit & Exchange') }}</span> <small class="badge badge-warning ml-auto">{{ __('Returned') }}</small>
                                                             </a>
                                                         @else
                                                             <a class="dropdown-item" href="{{ route('inv.edit', $data->id) }}">
                                                                 <i class="feather icon-edit text-primary mr-2"></i> <span>{{ __('Edit & Exchange') }}</span>
                                                             </a>
                                                         @endif
                                                     @endif
                                                     @if (check_permission('invoice.pay') && $data->total_due > 0)
                                                         <a class="dropdown-item" href="{{ url('invoice/pay/' . $data->id) }}">
                                                             <i class="feather icon-dollar-sign text-success mr-2"></i> <span>{{ __('Pay Due') }}</span>
                                                         </a>
                                                     @endif

                                                     <div class="dropdown-divider my-1"></div>

                                                     @if (check_permission('return.create') || check_permission('return.sale') || check_permission('invoice.return'))
                                                         <a href="{{ url('return/sale/' . $data->id) }}" class="dropdown-item text-danger">
                                                             <i class="feather icon-corner-up-left mr-2"></i> <span>{{ __('Return') }}</span>
                                                         </a>
                                                     @endif
                                                

                                                     @if (check_permission('invoice.destroy'))
                                                         <a href="#" class="dropdown-item text-danger" data-toggle="modal"
                                                             data-target="#deleteModal-{{ $data->id }}">
                                                             <i class="feather icon-trash-2 mr-2"></i> <span>{{ __('Delete') }}</span>
                                                             @if ($return_tbl?->invoice_id == $data->id)
                                                                 <small class="badge badge-warning ml-auto">{{ __('Returned') }}</small>
                                                             @endif
                                                         </a>
                                                     @endif
                                                 </div>
                                             </div>
                                         </td>
                                     </tr>
                                @empty
                                     <tr>
                                         <td colspan="9" class="text-center text-danger no_data_style">{{ __('No Invoice Found') }}
                                         </td>
                                     </tr>
                                @endforelse
                             </tbody>
                              <tfoot>
                                  <tr class="text-right table-footer-row">
                                      <td colspan="4" class="text-right text-white"><strong>{{ __('Total') }}: </strong></td>
                                      <td><strong class="total-val">{{ number_format($total_amt, 2) }}</strong></td>
                                      <td><strong class="total-val">{{ number_format($total_paid, 2) }}</strong></td>
                                      <td><strong class="total-val text-warning">{{ number_format($total_due, 2) }}</strong></td>
                                      <td colspan="2"></td>
                                  </tr>
                              </tfoot>
                        </table>

                        {{-- Render modals here outside the table --}}
                        @foreach ($invoices as $data)
                             @php
                                 $return_tbl = App\Models\ReturnTbl::where('invoice_id', $data->id)->first();
                             @endphp

                             {{-- return amount modal  --}}
                             <form action="{{ route('invoice.return.amount', $data->id) }}" method="POST">
                                 @csrf
                                 <x-edit-modal title="{{ __('Payment Amount') }}" sizeClass="modal-md" id="{{ $data->id }}">
                                     <div class="mt-2 col-md-12">
                                         <label class="form-label font-weight-bold">{{ __('Date') }}</label>
                                         <input type="date" class="form-control" value="{{ date('Y-m-d') }}"
                                             name="date">
                                         <div class="error">
                                             {{ (isset($errors) && $errors->has('date')) ? $errors->first('date') : '' }}</div>
                                     </div>
                                     <div class="mt-2 col-md-12">
                                         <label class="form-label font-weight-bold">{{ __('Bank Account *') }}</label>
                                         @php
                                             $bank_accounts = App\Models\BankAccount::where('status', 1)
                                                 ->orderBy('bank_name', 'asc')
                                                 ->get();
                                         @endphp
                                         <select class="select2" name="bank_id">
                                             @foreach ($bank_accounts as $bank_account)
                                                 <option value="{{ $bank_account->id }}">
                                                     {{ $bank_account->bank_name }}
                                                 </option>
                                             @endforeach
                                         </select>
                                     </div>

                                     <div class="mt-2 col-md-12">
                                         <input type="hidden" name="return_cus_amount" id=""
                                             value="{{ $data->total_paid }}">
                                         <label for="return_paid_amount" class="form-label fw-bold">{{ __('Amount *') }}</label>
                                         <input type="number" class="form-control" min="1" step="any"
                                             required placeholder="{{ __('Enter Amount') }}" name="return_paid_amount"
                                             value="{{ abs($data->total_paid) }}">
                                         <div class="error">
                                             {{ (isset($errors) && $errors->has('return_paid_amount')) ? $errors->first('return_paid_amount') : '' }}
                                         </div>
                                     </div>
                                 </x-edit-modal>
                             </form>

                             {{-- delete modal --}}
                             <form action="{{ route('invoice.destroy', $data->id) }}" method="POST">
                                 @csrf
                                 @method('DELETE')
                                 <x-delete-modal title="{{ __('Invoice') }}" id="{{ $data->id }}" />
                             </form>

                             {{-- Details Modal --}}
                             @include('backend.pages.invoice.details-modal', ['data' => $data])
                        @endforeach

                        {{ $invoices->onEachSide(1)->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

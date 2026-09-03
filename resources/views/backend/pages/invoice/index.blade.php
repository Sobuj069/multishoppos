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
                                <button type="submit" class="btn add_list_btn mr-1">{{ __('Filter') }}</button>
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
                                            <strong>{{ $data->invoice_no }}</strong>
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
                                            @if ($data->status == 0)
                                                <span class="badge badge-warning">{{ __('Due') }}</span>
                                            @elseif($data->status == 1)
                                                <span class="badge badge-success">{{ __('Paid') }}</span>
                                            @elseif($data->status == 2)
                                                <span class="badge badge-danger">{{ __('Returned') }}</span>
                                            @endif
                                            @if ($data->is_edited == 1 || $data->edit_status == 'edited')
                                                <span class="badge badge-info" title="{{ __('Invoice was edited') }}">{{ __('Edited') }}</span>
                                            @elseif($data->is_edited == 2 || $data->edit_status == 'exchange')
                                                <span class="badge badge-primary" title="{{ __('Invoice was exchanged') }}">{{ __('Exchange') }}</span>
                                            @endif
                                        </td>
                                        <td class="table_data_style_right text-center" style="white-space: nowrap;">
                                            <div class="d-inline-flex align-items-center justify-content-center" style="gap: 4px;">
                                                <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#detailsModal-{{ $data->id }}" title="{{ __('Quick View') }}" style="padding: 5px 9px;">
                                                    <i class="feather icon-eye"></i>
                                                </button>
                                                <div class="dropdown d-inline-block">
                                                    <button class="btn add_list_btn btn-sm dropdown-toggle" type="button"
                                                        id="dropdownMenuButton-{{ $data->id }}" data-toggle="dropdown" data-boundary="window" style="padding: 5px 10px;">
                                                        {{ __('Action') }}
                                                    </button>
                                                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton-{{ $data->id }}">
                                                    <a class="dropdown-item text-info" href="{{ route('invoice.print', $data->id) }}">
                                                        <i class="feather icon-eye"></i> {{ __('View Details') }}
                                                    </a>

                                                    <a class="dropdown-item text-success" href="{{ route('invoice.print', $data->id) }}">
                                                        <i class="feather icon-printer"></i> {{ __('Print') }}
                                                    </a>
                                                     @if (check_permission('invoice.edit'))
                                                         @if ($return_tbl?->invoice_id == $data->id)
                                                             <a class="dropdown-item text-muted disabled" href="#" onclick="alert('{{ __('This invoice has returns and cannot be edited. Please delete the return first.') }}'); return false;">
                                                                 <i class="feather icon-edit"></i> {{ __('Edit & Exchange') }} <small class="badge badge-warning">{{ __('Returned') }}</small>
                                                             </a>
                                                         @else
                                                             <a class="dropdown-item text-primary" href="{{ route('inv.edit', $data->id) }}">
                                                                 <i class="feather icon-edit"></i> {{ __('Edit & Exchange') }}
                                                             </a>
                                                         @endif
                                                     @endif
                                                     {{-- pay button  --}}
                                                     @if (check_permission('invoice.pay'))
                                                         @if ($data->total_due > 0)
                                                             <a class="dropdown-item text-success"
                                                                 href="{{ url('invoice/pay/' . $data->id) }}">
                                                                 <i class="feather icon-dollar-sign"></i> {{ __('Due') }}
                                                             </a>
                                                         @endif
                                                     @endif
                                                     {{-- return --}}
                                                     @if (check_permission('return.create'))
                                                         <a href="{{ url('return/sale/' . $data->id) }}"
                                                             class="dropdown-item text-danger">
                                                             <i class="fa fa-undo"></i> {{ __('Return') }}
                                                         </a>
                                                     @endif
                                                

                                                     {{-- delete --}}
                                                     @if (check_permission('invoice.destroy'))
                                                         <a href="#" class="dropdown-item text-danger" data-toggle="modal"
                                                             data-target="#deleteModal-{{ $data->id }}">
                                                             <i class="feather icon-trash"></i> Delete
                                                             @if ($return_tbl?->invoice_id == $data->id)
                                                                 <small class="badge badge-warning">Returned</small>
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

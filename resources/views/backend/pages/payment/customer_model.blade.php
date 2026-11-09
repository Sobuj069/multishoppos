<div class="modal fade" id="modal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">

            <!-- Modal Header -->
            <div class="modal-header text-white px-4 py-3" style="background: linear-gradient(135deg, #064e3b 0%, #0f172a 60%, #134e4a 100%);">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-white text-success d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; font-size: 16px;">
                        <i class="feather icon-arrow-down-left"></i>
                    </div>
                    <div>
                        <h5 class="modal-title font-weight-bold mb-0 text-white" id="paymentModalLabel">{{ __('Customer Collection Voucher') }}</h5>
                        <span class="text-xs text-slate-300">{{ __('Accounts Receivable Inward Recovery & Due Adjustment') }}</span>
                    </div>
                </div>
                <button type="button" class="close text-white opacity-75 hover:opacity-100" data-dismiss="modal" aria-label="Close" style="font-size: 24px; outline: none;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-4 bg-light">
                <form class="needs-validation" method="POST" action="{{ route('payment.pay-customer-store') }}" enctype="multipart/form-data">
                    @csrf

                    @if (auth()->user()->branch_id == 1)
                        <div class="form-group mb-3">
                            <label class="form-label font-weight-bold small text-muted text-uppercase mb-1">{{ __('Operating Branch *') }}</label>
                            <select class="select2 form-control" name="branch_id" id="branch_id" required>
                                <option value="">{{ __('Select Branch') }}</option>
                                @foreach ($allBranch as $branch)
                                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        <input type="hidden" name="branch_id" id="branch_id" value="{{ auth()->user()->branch_id }}">
                    @endif

                    <div class="row g-3">
                        <!-- Date -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold small text-muted text-uppercase mb-1">{{ __('Collection Date *') }}</label>
                            <input type="date" class="form-control" value="{{ date('Y-m-d') }}" name="date" required>
                            <div class="error text-danger small">{{ (isset($errors) && $errors->has('date')) ? $errors->first('date') : '' }}</div>
                        </div>

                        <!-- Customer Selection -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold small text-muted text-uppercase mb-1">{{ __('Client / Customer *') }}</label>
                            <select class="select2 customer_id form-control" id="customer_id" name="customer_id" required>
                                <option selected value="">{{ __('Select Customer') }}</option>
                            </select>
                            <input type="hidden" name="account_type" value="Customer">
                            <div class="error text-danger small">{{ (isset($errors) && $errors->has('customer_id')) ? $errors->first('customer_id') : '' }}</div>
                        </div>
                    </div>

                    <!-- Live Customer Balance Preview Card -->
                    <div class="p-3 rounded-lg mb-3" id="details" style="background: #ffffff; border: 1.5px dashed #cbd5e1;">
                        <div class="row align-items-center text-center">
                            <div class="col-6 border-right">
                                <div class="text-xs text-muted font-weight-bold uppercase">{{ __('Total Invoice Due') }} (<span id="due_invoice">0</span>)</div>
                                <div class="h5 font-weight-bold text-danger mb-0 mt-1">
                                    <span id="total_invoice_due">0.00</span> {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                                </div>
                                <div class="text-xs text-muted" id="id_hint"></div>
                            </div>
                            <div class="col-6">
                                <div class="text-xs text-muted font-weight-bold uppercase"><span class="wb_text">{{ __('Personal Balance') }}</span></div>
                                <div class="h5 font-weight-bold text-success mb-0 mt-1">
                                    <span id="wallet_balance">0.00</span> {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                                </div>
                                <div class="text-xs text-muted" id="wb_hint"></div>
                            </div>
                        </div>
                        <input type="hidden" name="invoice_due" class="invoice_due" value="">
                        <input type="hidden" name="wallet_balance" class="wallet_balance" value="">
                    </div>

                    <div class="row g-3">
                        <!-- Wallet Type -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold small text-muted text-uppercase mb-1">{{ __('Wallet Adjustment Type *') }}</label>
                            <select class="select2 wallet_type form-control" name="wallet_type" id="wallet_type" required>
                                <option selected value="">{{ __('Select Wallet') }}</option>
                                <option value="Due Adjust">{{ __('Due Adjust (বকেয়া আদায় সমন্বয়)') }}</option>
                                <option value="Balance Adjust">{{ __('Balance Adjust (ওয়ালেট ব্যালেন্স সমন্বয়)') }}</option>
                            </select>
                            <div class="error text-danger small">{{ (isset($errors) && $errors->has('wallet_type')) ? $errors->first('wallet_type') : '' }}</div>
                        </div>

                        <!-- Pay Type -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold small text-muted text-uppercase mb-1">{{ __('Collection Mode / Pay Type *') }}</label>
                            <select class="select2 pay_type form-control" name="pay_type" id="pay_type" required>
                                <option value="">{{ __('Select Pay Type') }}</option>
                                <option value="Money Received" selected>{{ __('Money Received') }}</option>
                                <option value="Money Payment">{{ __('Money Payment') }}</option>
                            </select>
                            <div class="error text-danger small">{{ (isset($errors) && $errors->has('pay_type')) ? $errors->first('pay_type') : '' }}</div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <!-- Collected Amount -->
                        <div class="col-md-6 mb-3">
                            <label for="amount" class="form-label font-weight-bold small text-muted text-uppercase mb-1">{{ __('Collection Amount *') }}</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white font-weight-bold text-success">+</span>
                                </div>
                                <input type="number" class="form-control font-weight-bold" min="1" step="any" placeholder="0.00" name="amount" required style="font-size: 15px;">
                            </div>
                            <div class="error text-danger small">{{ (isset($errors) && $errors->has('amount')) ? $errors->first('amount') : '' }}</div>
                        </div>

                        <!-- Discount Amount -->
                        <div class="col-md-6 mb-3">
                            <label for="discount" class="form-label font-weight-bold small text-muted text-uppercase mb-1">{{ __('Discount Allowed') }}</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white font-weight-bold text-warning">%</span>
                                </div>
                                <input type="number" class="form-control" min="0" step="any" placeholder="0.00" name="discount_amount">
                            </div>
                            <div class="error text-danger small">{{ (isset($errors) && $errors->has('discount_amount')) ? $errors->first('discount_amount') : '' }}</div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <!-- Credit Bank Account Destination -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold small text-muted text-uppercase mb-1">{{ __('Credit Bank / Cash Account *') }}</label>
                            <select class="select2 form-control" name="bank_id" required>
                                <option selected value="">{{ __('Select Treasury Account') }}</option>
                                @foreach ($bank_accounts as $bank_account)
                                    <option value="{{ $bank_account->id }}">
                                        {{ $bank_account->bank_name }} ({{ $bank_account->account_number }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Voucher Note -->
                        <div class="col-md-6 mb-3">
                            <label for="details" class="form-label font-weight-bold small text-muted text-uppercase mb-1">{{ __('Reference / Receipt Note') }}</label>
                            <input type="text" name="note" class="form-control" placeholder="{{ __('e.g. Cleared via Cheque / Bank Transfer') }}">
                        </div>
                    </div>

                    <!-- Modal Actions -->
                    <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top mt-2">
                        <button type="button" class="btn btn-light font-weight-bold rounded-lg px-4" data-dismiss="modal">{{ __('Cancel') }}</button>
                        <button class="btn btn-success font-weight-bold rounded-lg px-4 shadow-sm" type="submit">
                            <i class="feather icon-check mr-1"></i> {{ __('Record Collection') }}
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

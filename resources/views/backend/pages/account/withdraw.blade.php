@extends('backend.layouts.master')
@section('section-title', __('Account'))
@section('page-title', __('Fund Withdrawal & Owner Disbursement'))

@push('css')
<style>
    .withdraw-portal-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
        overflow: hidden;
        margin-bottom: 24px;
    }
    .portal-header-withdraw {
        background: linear-gradient(135deg, #881337 0%, #be123c 50%, #e11d48 100%);
        color: #ffffff;
        padding: 20px 24px;
    }
    .quick-chip-withdraw {
        display: inline-block;
        padding: 6px 14px;
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        cursor: pointer;
        margin-right: 6px;
        margin-bottom: 8px;
        transition: all 0.2s;
    }
    .quick-chip-withdraw:hover {
        background: #be123c;
        color: #ffffff;
        border-color: #be123c;
        transform: translateY(-1px);
    }
    .calc-projection-box-withdraw {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
    }
    .calc-row-withdraw {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px dashed #e2e8f0;
        font-size: 13px;
    }
    .calc-row-withdraw:last-child {
        border-bottom: none;
        padding-top: 12px;
        font-size: 15px;
        font-weight: 800;
    }
    .virtual-preview-card-withdraw {
        background: linear-gradient(135deg, #4c0519 0%, #9f1239 50%, #e11d48 100%);
        border-radius: 16px;
        padding: 20px;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 20px -5px rgba(190, 18, 60, 0.3);
        margin-bottom: 20px;
    }
    .emv-chip-preview {
        width: 34px;
        height: 24px;
        background: linear-gradient(135deg, #e2b963 0%, #fef08a 50%, #ca8a04 100%);
        border-radius: 4px;
        position: relative;
        border: 1px solid #a16207;
    }
</style>
@endpush

@section('content')
@php
    $currency = get_setting('com_currency') ?: '৳';
@endphp

<div class="row">
    <div class="col-12">
        <div class="withdraw-portal-card">
            {{-- Header --}}
            <div class="portal-header-withdraw d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
                <div>
                    <span class="badge badge-pill badge-light font-weight-bold text-danger px-3 py-1 mb-1">
                        <i class="feather icon-arrow-up-right mr-1"></i> {{ __('Bank Cashier & Disbursement Desk') }}
                    </span>
                    <h4 class="m-0 font-weight-extrabold text-white">
                        {{ __('Fund Withdrawal & Capital Outflow') }}
                    </h4>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('bank-account.index') }}" class="btn btn-sm btn-light font-weight-bold shadow-sm">
                        <i class="feather icon-credit-card mr-1"></i> {{ __('All Accounts') }}
                    </a>
                    <a href="{{ route('deposit-create') }}" class="btn btn-sm btn-outline-light font-weight-bold">
                        <i class="feather icon-arrow-down-left mr-1"></i> {{ __('Deposit Funds') }}
                    </a>
                    <a href="{{ route('transaction-history') }}" class="btn btn-sm btn-outline-light font-weight-bold">
                        <i class="feather icon-file-text mr-1"></i> {{ __('Statement') }}
                    </a>
                </div>
            </div>

            <div class="card-body p-4">
                <div class="row">
                    {{-- ══ LEFT COLUMN: THE WITHDRAWAL SLIP FORM ══ --}}
                    <div class="col-lg-7 pr-lg-4 border-right">
                        <form method="POST" action="{{ route('withdraw-store') }}" id="withdrawForm">
                            @csrf

                            @if (auth()->user()->branch_id == 1 && $allBranch->count() > 1)
                                <div class="form-group mb-3">
                                    <label class="form-label font-weight-bold text-dark">{{ __('Branch *') }}</label>
                                    <select class="select2 form-control" name="branch_id" id="branch_id" required>
                                        @foreach ($allBranch as $branch)
                                            <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @else
                                <input type="hidden" name="branch_id" value="{{ auth()->user()->branch_id }}">
                            @endif

                            <div class="row">
                                {{-- Date --}}
                                <div class="col-md-6 form-group mb-3">
                                    <label class="form-label font-weight-bold text-dark">
                                        <i class="feather icon-calendar mr-1 text-primary"></i> {{ __('Withdrawal Date *') }}
                                    </label>
                                    <input type="date" class="form-control" name="date" value="{{ date('Y-m-d') }}" required>
                                </div>

                                {{-- Payee / Owner --}}
                                <div class="col-md-6 form-group mb-3">
                                    <label class="form-label font-weight-bold text-dark">
                                        <i class="feather icon-user mr-1 text-primary"></i> {{ __('Owner / Payee *') }}
                                    </label>
                                    <select class="select2 form-control" name="owner_id" required>
                                        <option value="">{{ __('Select Payee') }}</option>
                                        @foreach ($owners as $owner)
                                            <option value="{{ $owner->id }}" {{ $loop->first ? 'selected' : '' }}>
                                                {{ $owner->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- Source Bank Account --}}
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold text-dark">
                                    <i class="feather icon-credit-card mr-1 text-primary"></i> {{ __('Source Bank Account / Vault *') }}
                                </label>
                                <select class="select2 form-control" name="bank_id" id="withdrawBankSelector" required>
                                    <option value="">{{ __('Select Source Bank Account') }}</option>
                                    @foreach ($bank_accounts as $acc)
                                        <option value="{{ $acc->id }}" 
                                                data-name="{{ $acc->bank_name }}" 
                                                data-acc="{{ $acc->account_number }}"
                                                data-bal="{{ $acc->current_balance }}"
                                                {{ request('bank_id') == $acc->id ? 'selected' : ($loop->first && !request('bank_id') ? 'selected' : '') }}>
                                            {{ $acc->bank_name }} ({{ $acc->account_number ?: 'A/C #' . $acc->id }}) - Available: {{ number_format($acc->current_balance, 2) }} {{ $currency }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Preset Amount Pills --}}
                            <div class="form-group mb-2">
                                <label class="form-label font-weight-bold text-muted small text-uppercase">
                                    {{ __('⚡ Quick Preset Amount:') }}
                                </label>
                                <div>
                                    <span class="quick-chip-withdraw" onclick="setWithdrawAmount(1000)">1,000 {{ $currency }}</span>
                                    <span class="quick-chip-withdraw" onclick="setWithdrawAmount(5000)">5,000 {{ $currency }}</span>
                                    <span class="quick-chip-withdraw" onclick="setWithdrawAmount(10000)">10,000 {{ $currency }}</span>
                                    <span class="quick-chip-withdraw" onclick="setWithdrawAmount(50000)">50,000 {{ $currency }}</span>
                                    <span class="quick-chip-withdraw" onclick="setAllAvailableBalance()">{{ __('All Available Balance') }}</span>
                                </div>
                            </div>

                            {{-- Withdraw Amount Input --}}
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold text-dark" style="font-size: 15px;">
                                    {{ __('Withdrawal Amount *') }}
                                </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text font-weight-bold bg-danger text-white" style="font-size: 18px;">
                                            - {{ $currency }}
                                        </span>
                                    </div>
                                    <input type="number" step="any" min="0.01" class="form-control font-mono font-weight-bold text-dark" 
                                           name="withdraw_amount" id="withdrawAmount" placeholder="0.00" 
                                           style="font-size: 22px; height: 50px;" required>
                                </div>
                            </div>

                            {{-- Note / Cheque --}}
                            <div class="form-group mb-4">
                                <label class="form-label font-weight-bold text-dark">{{ __('Note / Purpose / Cheque No') }}</label>
                                <textarea name="note" class="form-control" rows="2" placeholder="{{ __('e.g. Owner monthly dividend, cheque slip no #33481...') }}"></textarea>
                            </div>

                            {{-- Submit Button --}}
                            <button type="submit" class="btn btn-danger btn-lg btn-block font-weight-bold shadow" id="withdrawSubmitBtn">
                                <i class="feather icon-check-circle mr-1"></i> {{ __('Authorize & Debit Withdrawal') }} ➔
                            </button>
                        </form>
                    </div>

                    {{-- ══ RIGHT COLUMN: LIVE BANK CARD & OVERDRAFT MONITOR ══ --}}
                    <div class="col-lg-5 pl-lg-4 mt-4 mt-lg-0">
                        {{-- Live Virtual Card --}}
                        <div class="virtual-preview-card-withdraw">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="emv-chip-preview"></div>
                                    <i class="feather icon-rss" style="opacity: 0.85;"></i>
                                </div>
                                <span class="badge badge-pill badge-light text-danger font-weight-bold px-2 py-1" style="font-size: 10px;">
                                    {{ __('DEBIT SOURCE') }}
                                </span>
                            </div>

                            <h5 class="font-weight-bold text-white mb-0" id="withdrawCardBankName">
                                {{ __('Select Account') }}
                            </h5>
                            <small class="text-white-50 font-mono" id="withdrawCardAccNo">•••• •••• ••••</small>

                            <div class="mt-3">
                                <div style="font-size: 10px; text-transform: uppercase; letter-spacing: 0.8px; opacity: 0.8;">
                                    {{ __('Available Balance') }}
                                </div>
                                <div class="font-weight-extrabold font-mono" style="font-size: 22px;" id="withdrawCardCurrentBal">
                                    0.00 {{ $currency }}
                                </div>
                            </div>
                        </div>

                        {{-- Dynamic Calculation Box --}}
                        <div class="calc-projection-box-withdraw mb-3">
                            <h6 class="font-weight-bold text-dark mb-2">
                                <i class="feather icon-activity mr-1 text-danger"></i>
                                {{ __('Live Ledger Impact Projection') }}
                            </h6>
                            <div class="calc-row-withdraw">
                                <span class="text-muted">{{ __('Current Available Balance:') }}</span>
                                <span class="font-mono font-weight-bold text-dark" id="withdrawCalcBefore">0.00 {{ $currency }}</span>
                            </div>
                            <div class="calc-row-withdraw">
                                <span class="text-danger font-weight-bold">- {{ __('Withdrawal Amount:') }}</span>
                                <span class="font-mono font-weight-bold text-danger" id="withdrawCalcDebit">-0.00 {{ $currency }}</span>
                            </div>
                            <div class="calc-row-withdraw">
                                <span class="text-dark font-weight-extrabold">{{ __('Remaining Balance:') }}</span>
                                <span class="font-mono font-weight-extrabold" id="withdrawCalcAfter" style="font-size: 18px;">0.00 {{ $currency }}</span>
                            </div>

                            {{-- Overdraft Alert --}}
                            <div id="overdraftAlert" class="alert alert-danger mt-3 p-2 small mb-0 d-none font-weight-bold">
                                <i class="feather icon-alert-triangle mr-1"></i>
                                {{ __('Warning: Withdrawal amount exceeds available balance!') }}
                            </div>
                        </div>

                        {{-- Recent Withdrawals Mini-Feed --}}
                        @if (isset($recent_withdrawals) && $recent_withdrawals->count() > 0)
                            <div class="card border-0 bg-light rounded-lg p-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="m-0 font-weight-bold text-dark" style="font-size: 12px;">
                                        <i class="feather icon-clock mr-1 text-muted"></i> {{ __('Recent 5 Withdrawals') }}
                                    </h6>
                                    <a href="{{ route('transaction-history', ['trans_type' => 'withdraw']) }}" class="small text-danger font-weight-bold">{{ __('View All') }}</a>
                                </div>
                                <ul class="list-unstyled m-0" style="font-size: 12px;">
                                    @foreach ($recent_withdrawals as $rw)
                                        <li class="d-flex justify-content-between align-items-center py-1 border-bottom">
                                            <div>
                                                <strong>{{ $rw->bank_account?->bank_name }}</strong>
                                                <small class="text-muted d-block">{{ date('d M, Y', strtotime($rw->date)) }}</small>
                                            </div>
                                            <span class="font-mono font-weight-bold text-danger">
                                                -{{ number_format($rw->amount, 2) }} {{ $currency }}
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
    function updateWithdrawCalculation() {
        var selectedOption = $('#withdrawBankSelector').find(':selected');
        var bankName = selectedOption.data('name') || 'Select Account';
        var accNo = selectedOption.data('acc') || '•••• •••• ••••';
        var currentBal = parseFloat(selectedOption.data('bal') || 0);

        $('#withdrawCardBankName').text(bankName);
        $('#withdrawCardAccNo').text(accNo);
        $('#withdrawCardCurrentBal').text(currentBal.toLocaleString('en-US', {minimumFractionDigits: 2}) + ' {{ $currency }}');
        $('#withdrawCalcBefore').text(currentBal.toLocaleString('en-US', {minimumFractionDigits: 2}) + ' {{ $currency }}');

        var withdrawVal = parseFloat($('#withdrawAmount').val() || 0);
        $('#withdrawCalcDebit').text('-' + withdrawVal.toLocaleString('en-US', {minimumFractionDigits: 2}) + ' {{ $currency }}');

        var remainingBal = currentBal - withdrawVal;
        $('#withdrawCalcAfter').text(remainingBal.toLocaleString('en-US', {minimumFractionDigits: 2}) + ' {{ $currency }}');

        if (remainingBal < 0) {
            $('#withdrawCalcAfter').removeClass('text-success').addClass('text-danger');
            $('#overdraftAlert').removeClass('d-none');
            $('#withdrawSubmitBtn').prop('disabled', true).addClass('opacity-50');
        } else {
            $('#withdrawCalcAfter').removeClass('text-danger').addClass('text-success');
            $('#overdraftAlert').addClass('d-none');
            $('#withdrawSubmitBtn').prop('disabled', false).removeClass('opacity-50');
        }
    }

    function setWithdrawAmount(amount) {
        var current = parseFloat($('#withdrawAmount').val() || 0);
        $('#withdrawAmount').val(current + amount);
        updateWithdrawCalculation();
    }

    function setAllAvailableBalance() {
        var currentBal = parseFloat($('#withdrawBankSelector').find(':selected').data('bal') || 0);
        if (currentBal > 0) {
            $('#withdrawAmount').val(currentBal);
            updateWithdrawCalculation();
        }
    }

    $(document).ready(function() {
        $('#withdrawBankSelector').on('change', function() {
            var bankId = $(this).val();
            if (bankId) {
                $.ajax({
                    url: "{{ route('get-account-balance') }}",
                    type: "GET",
                    data: { bank_id: bankId },
                    success: function(res) {
                        $('#withdrawBankSelector').find(':selected').data('bal', res.balance);
                        updateWithdrawCalculation();
                    }
                });
            } else {
                updateWithdrawCalculation();
            }
        });

        $('#withdrawAmount').on('input', function() {
            updateWithdrawCalculation();
        });

        // Trigger initial calculation
        updateWithdrawCalculation();
    });
</script>
@endpush

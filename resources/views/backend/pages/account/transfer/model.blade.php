@php
    $currency = get_setting('com_currency') ?: '৳';
@endphp

<div class="modal fade" id="modal" tabindex="-1" aria-labelledby="transferModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 18px; overflow: hidden;">

            {{-- Modal Header --}}
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%); padding: 18px 24px;">
                <div>
                    <h5 class="modal-title font-weight-bold text-white mb-0" id="transferModalLabel">
                        <i class="feather icon-repeat mr-2 text-info"></i> {{ __('Inter-Account Fund Transfer') }}
                    </h5>
                    <small class="text-white-50">{{ __('Relocate and clear funds between two internal accounts or vaults') }}</small>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.85;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            {{-- Modal Body --}}
            <div class="modal-body p-4 bg-light">
                <form method="POST" action="{{ route('bank-transfer-store') }}" id="transferModalForm">
                    @csrf

                    @if (auth()->user()->branch_id == 1 && isset($allBranch) && $allBranch->count() > 1)
                        <div class="mb-3">
                            <label class="form-label font-weight-bold text-dark">{{ __('Branch *') }}</label>
                            <select class="select2 form-control" name="branch_id" id="modal_branch_id" required>
                                @foreach ($allBranch as $branch)
                                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        <input type="hidden" name="branch_id" value="{{ auth()->user()->branch_id }}">
                    @endif

                    {{-- ══ INTER-ACCOUNT FLOW WIRE BOXES ══ --}}
                    <div class="row align-items-center mb-3">
                        {{-- From Account --}}
                        <div class="col-md-5">
                            <div class="card p-3 border-danger shadow-sm h-100" style="border-top: 4px solid #ef4444; border-radius: 12px; background: #ffffff;">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="badge badge-danger font-weight-bold" style="font-size: 10px;">
                                        <i class="feather icon-arrow-up-right mr-1"></i> {{ __('FROM (DEBIT)') }}
                                    </span>
                                    <small class="text-muted font-mono" id="modalFromBalText">{{ __('Bal: 0.00') }}</small>
                                </div>
                                <label class="form-label font-weight-bold text-dark small mb-1">{{ __('Source Account *') }}</label>
                                <select class="form-control form-control-sm select2 from_bank_id" name="from_bank_id" id="modal_from_bank_id" required>
                                    <option value="">{{ __('Select Source Account') }}</option>
                                    @foreach ($all_accounts as $bank_account)
                                        <option value="{{ $bank_account->id }}" 
                                                data-bal="{{ $bank_account->current_balance ?? 0 }}"
                                                {{ request('from_bank_id') == $bank_account->id ? 'selected' : '' }}>
                                            {{ $bank_account->bank_name }} ({{ number_format($bank_account->current_balance ?? 0, 2) }} {{ $currency }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Flow Icon in Middle --}}
                        <div class="col-md-2 text-center my-2 my-md-0">
                            <div class="d-inline-flex justify-content-center align-items-center rounded-circle bg-white border shadow-sm" style="width: 44px; height: 44px; color: #0284c7; font-size: 18px;">
                                <i class="feather icon-arrow-right d-none d-md-inline"></i>
                                <i class="feather icon-arrow-down d-inline d-md-none"></i>
                            </div>
                        </div>

                        {{-- To Account --}}
                        <div class="col-md-5">
                            <div class="card p-3 border-success shadow-sm h-100" style="border-top: 4px solid #10b981; border-radius: 12px; background: #ffffff;">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="badge badge-success font-weight-bold" style="font-size: 10px;">
                                        <i class="feather icon-arrow-down-left mr-1"></i> {{ __('TO (CREDIT)') }}
                                    </span>
                                    <small class="text-muted font-mono" id="modalToBalText">{{ __('Bal: 0.00') }}</small>
                                </div>
                                <label class="form-label font-weight-bold text-dark small mb-1">{{ __('Destination Account *') }}</label>
                                <select class="form-control form-control-sm select2 to_bank_id" name="to_bank_id" id="modal_to_bank_id" required>
                                    <option value="">{{ __('Select Destination') }}</option>
                                    @foreach ($all_accounts as $bank_account)
                                        <option value="{{ $bank_account->id }}" 
                                                data-bal="{{ $bank_account->current_balance ?? 0 }}">
                                            {{ $bank_account->bank_name }} ({{ number_format($bank_account->current_balance ?? 0, 2) }} {{ $currency }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Date & Amount Row --}}
                    <div class="row">
                        <div class="col-md-5 form-group mb-3">
                            <label class="form-label font-weight-bold text-dark small">
                                <i class="feather icon-calendar mr-1 text-primary"></i> {{ __('Transfer Date *') }}
                            </label>
                            <input type="date" class="form-control" name="date" value="{{ date('Y-m-d') }}" required>
                        </div>

                        <div class="col-md-7 form-group mb-3">
                            <label class="form-label font-weight-bold text-dark small">
                                <i class="feather icon-dollar-sign mr-1 text-primary"></i> {{ __('Transfer Amount *') }}
                            </label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text font-weight-bold bg-primary text-white font-mono">
                                        {{ $currency }}
                                    </span>
                                </div>
                                <input type="number" step="any" min="0.01" class="form-control font-mono font-weight-bold" 
                                       name="transfer_amount" id="modalTransferAmount" placeholder="0.00" 
                                       style="font-size: 18px;" required>
                            </div>
                        </div>
                    </div>

                    {{-- Overdraft Warning Alert --}}
                    <div id="modalTransferOverdraftAlert" class="alert alert-danger p-2 small mb-3 d-none font-weight-bold">
                        <i class="feather icon-alert-triangle mr-1"></i>
                        {{ __('Transfer amount exceeds available balance in source account!') }}
                    </div>

                    {{-- Note --}}
                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold text-dark small">{{ __('Note / Clearing Reference') }}</label>
                        <input type="text" name="note" class="form-control" placeholder="{{ __('e.g. Bank to cash drawer clearance, ATM cash pull...') }}">
                    </div>

                    {{-- Modal Actions --}}
                    <div class="d-flex justify-content-end align-items-center gap-2 pt-2 border-top">
                        <button type="button" class="btn btn-light border px-4 font-weight-bold" data-dismiss="modal">
                            {{ __('Cancel') }}
                        </button>
                        <button type="submit" class="btn btn-primary px-4 font-weight-bold shadow-sm" id="modalTransferSubmitBtn">
                            <i class="feather icon-check mr-1"></i> {{ __('Execute Transfer') }} ➔
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
<script>
    function updateTransferModalCheck() {
        var fromOption = $('#modal_from_bank_id').find(':selected');
        var fromBal = parseFloat(fromOption.data('bal') || 0);
        $('#modalFromBalText').text('{{ __("Bal:") }} ' + fromBal.toLocaleString('en-US', {minimumFractionDigits: 2}) + ' {{ $currency }}');

        var toOption = $('#modal_to_bank_id').find(':selected');
        var toBal = parseFloat(toOption.data('bal') || 0);
        $('#modalToBalText').text('{{ __("Bal:") }} ' + toBal.toLocaleString('en-US', {minimumFractionDigits: 2}) + ' {{ $currency }}');

        var transferAmt = parseFloat($('#modalTransferAmount').val() || 0);

        if (transferAmt > 0 && transferAmt > fromBal) {
            $('#modalTransferOverdraftAlert').removeClass('d-none');
            $('#modalTransferSubmitBtn').prop('disabled', true);
        } else {
            $('#modalTransferOverdraftAlert').addClass('d-none');
            $('#modalTransferSubmitBtn').prop('disabled', false);
        }
    }

    $(document).ready(function() {
        $('#modal_from_bank_id').on('change', function() {
            var bankId = $(this).val();
            if (bankId) {
                $.ajax({
                    url: "{{ route('get-account-balance') }}",
                    type: "GET",
                    data: { bank_id: bankId },
                    success: function(res) {
                        $('#modal_from_bank_id').find(':selected').data('bal', res.balance);
                        updateTransferModalCheck();
                    }
                });
            } else {
                updateTransferModalCheck();
            }
        });

        $('#modal_to_bank_id').on('change', function() {
            var bankId = $(this).val();
            if (bankId) {
                $.ajax({
                    url: "{{ route('get-account-balance') }}",
                    type: "GET",
                    data: { bank_id: bankId },
                    success: function(res) {
                        $('#modal_to_bank_id').find(':selected').data('bal', res.balance);
                        updateTransferModalCheck();
                    }
                });
            } else {
                updateTransferModalCheck();
            }
        });

        $('#modalTransferAmount').on('input', function() {
            updateTransferModalCheck();
        });

        // Trigger on open
        $('#modal').on('shown.bs.modal', function () {
            updateTransferModalCheck();
        });
    });
</script>
@endpush

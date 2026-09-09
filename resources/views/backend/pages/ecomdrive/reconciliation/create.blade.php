@extends('backend.layouts.master')
@section('page-title', __('New Courier Remittance Settlement'))

@section('content')
<div class="container-fluid py-3">
    <div class="card border-0 shadow-sm rounded-xl bg-white p-4 max-w-4xl mx-auto">
        <h4 class="font-weight-bold mb-3" style="color: #872c00;">
            <i class="fas fa-calculator mr-2"></i>{{ __('Create Courier Remittance Settlement') }}
        </h4>

        <form method="POST" action="{{ route('ecomdrive.reconciliation.store') }}">
            @csrf
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="font-12 font-weight-bold">Courier Driver *</label>
                    <select name="courier_name" class="form-select form-select-sm" required>
                        <option value="Steadfast">Steadfast Courier</option>
                        <option value="Pathao">Pathao Courier</option>
                        <option value="RedX">RedX Courier</option>
                        <option value="Paperfly">Paperfly</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="font-12 font-weight-bold">Statement Reference #</label>
                    <input type="text" name="statement_ref" value="STMT-{{ date('ymd-His') }}" class="form-control form-control-sm font-mono">
                </div>
                <div class="col-md-4">
                    <label class="font-12 font-weight-bold">Settlement Date *</label>
                    <input type="date" name="settlement_date" value="{{ date('Y-m-d') }}" class="form-control form-control-sm" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="font-12 font-weight-bold">Deposit Net Amount into Bank Account *</label>
                <select name="bank_account_id" class="form-select form-select-sm" required>
                    @foreach($bankAccounts as $bank)
                        <option value="{{ $bank->id }}">{{ $bank->name }} (Balance: Tk {{ number_format($bank->current_balance, 2) }})</option>
                    @endforeach
                </select>
            </div>

            <h5 class="font-weight-bold mt-4 mb-2" style="color: #872c00;">Parcel Tracking Entries</h5>
            <div class="table-responsive">
                <table class="table table-bordered align-middle" id="entriesTable">
                    <thead style="background: #f8fafc; font-size: 11px;">
                        <tr>
                            <th>Tracking ID / Invoice #</th>
                            <th>COD Amount</th>
                            <th>Delivery Fee</th>
                            <th>Return Fee</th>
                            <th width="50"></th>
                        </tr>
                    </thead>
                    <tbody id="entriesTbody">
                        <tr>
                            <td><input type="text" name="entries[0][tracking_id]" required class="form-control form-control-sm font-mono" placeholder="Tracking ID"></td>
                            <td><input type="number" name="entries[0][cod_amount]" step="0.01" value="0" class="form-control form-control-sm"></td>
                            <td><input type="number" name="entries[0][delivery_fee]" step="0.01" value="60" class="form-control form-control-sm"></td>
                            <td><input type="number" name="entries[0][return_fee]" step="0.01" value="0" class="form-control form-control-sm"></td>
                            <td><button type="button" class="btn btn-xs btn-outline-danger" onclick="removeRow(this)"><i class="fas fa-trash"></i></button></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between mt-2">
                <button type="button" class="btn btn-sm btn-outline-dark" onclick="addRow()">
                    <i class="fas fa-plus mr-1"></i> Add Entry
                </button>
                <button type="submit" class="btn btn-sm text-white font-weight-bold px-4" style="background: #872c00;">
                    <i class="fas fa-check-circle mr-1"></i> Reconcile & Deposit
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    let rowIndex = 1;
    function addRow() {
        const tbody = document.getElementById('entriesTbody');
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="text" name="entries[${rowIndex}][tracking_id]" required class="form-control form-control-sm font-mono" placeholder="Tracking ID"></td>
            <td><input type="number" name="entries[${rowIndex}][cod_amount]" step="0.01" value="0" class="form-control form-control-sm"></td>
            <td><input type="number" name="entries[${rowIndex}][delivery_fee]" step="0.01" value="60" class="form-control form-control-sm"></td>
            <td><input type="number" name="entries[${rowIndex}][return_fee]" step="0.01" value="0" class="form-control form-control-sm"></td>
            <td><button type="button" class="btn btn-xs btn-outline-danger" onclick="removeRow(this)"><i class="fas fa-trash"></i></button></td>
        `;
        tbody.appendChild(tr);
        rowIndex++;
    }

    function removeRow(btn) {
        btn.closest('tr').remove();
    }
</script>
@endsection
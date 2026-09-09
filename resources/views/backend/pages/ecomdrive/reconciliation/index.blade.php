@extends('backend.layouts.master')
@section('page-title', __('Courier COD Remittance & Reconciliation'))

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-3 bg-white p-3 rounded-xl border border-slate-200 shadow-sm">
        <div>
            <h4 class="font-weight-bold mb-1" style="color: #872c00;">
                <i class="fas fa-file-invoice-dollar mr-2"></i>{{ __('Courier COD Reconciliation & Payout Settlements') }}
            </h4>
            <p class="text-muted mb-0 font-12">{{ __('Reconcile courier remittance sheets, deduct delivery/return fees, and credit bank accounts.') }}</p>
        </div>
        <a href="{{ route('ecomdrive.reconciliation.create') }}" class="btn btn-sm text-white font-weight-bold" style="background: #872c00; border-radius: 8px;">
            <i class="fas fa-plus-circle mr-1"></i> {{ __('New Courier Settlement') }}
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-xl bg-white overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                <thead style="background: #f8fafc; font-size: 11px; text-transform: uppercase;">
                    <tr>
                        <th>{{ __('Statement Ref') }}</th>
                        <th>{{ __('Courier') }}</th>
                        <th>{{ __('Settlement Date') }}</th>
                        <th>{{ __('Parcels') }}</th>
                        <th>{{ __('Total COD') }}</th>
                        <th>{{ __('Deductions') }}</th>
                        <th>{{ __('Net Payout') }}</th>
                        <th>{{ __('Bank Deposited') }}</th>
                        <th>{{ __('Status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reconciliations as $rec)
                    <tr>
                        <td class="font-weight-bold font-mono">{{ $rec->statement_ref }}</td>
                        <td><span class="badge bg-dark text-white uppercase">{{ $rec->courier_name }}</span></td>
                        <td>{{ $rec->settlement_date ? $rec->settlement_date->format('d M, Y') : 'N/A' }}</td>
                        <td class="font-weight-bold">{{ $rec->total_parcels }}</td>
                        <td class="font-weight-bold">Tk {{ number_format($rec->total_cod_amount, 2) }}</td>
                        <td class="text-danger font-weight-bold">-Tk {{ number_format($rec->total_delivery_fee + $rec->total_return_fee, 2) }}</td>
                        <td class="font-weight-bold text-success font-14">Tk {{ number_format($rec->net_settlement_amount, 2) }}</td>
                        <td>{{ $rec->bankAccount?->name ?: 'N/A' }}</td>
                        <td><span class="badge bg-success text-white px-2 py-1 uppercase">{{ $rec->status }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">{{ __('No reconciliation statements recorded.') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 border-top">
            {{ $reconciliations->links() }}
        </div>
    </div>
</div>
@endsection
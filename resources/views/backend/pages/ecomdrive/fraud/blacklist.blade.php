@extends('backend.layouts.master')
@section('page-title', __('Customer Phone Blacklist'))

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex align-items-center justify-content-between mb-3 bg-white p-3 rounded-xl border border-slate-200 shadow-sm">
        <div>
            <h4 class="font-weight-bold mb-1" style="color: #dc2626;">
                <i class="fas fa-ban mr-2"></i>{{ __('Customer Fraud Blacklist Manager') }}
            </h4>
            <p class="text-muted mb-0 font-12">{{ __('Blocked phone numbers will trigger immediate alerts and prevent auto order processing.') }}</p>
        </div>
        <a href="{{ route('ecomdrive.fraud.index') }}" class="btn btn-sm btn-outline-dark">
            <i class="fas fa-arrow-left mr-1"></i> {{ __('Back to Fraud Shield') }}
        </a>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-xl bg-white p-3">
                <h5 class="font-weight-bold mb-3" style="color: #dc2626;"><i class="fas fa-user-slash mr-1"></i> Add to Blacklist</h5>
                <form method="POST" action="{{ route('ecomdrive.fraud.blacklist.store') }}">
                    @csrf
                    <div class="mb-2">
                        <label class="font-12 font-weight-bold">Phone Number *</label>
                        <input type="text" name="phone" required class="form-control form-control-sm font-mono" placeholder="01700000000">
                    </div>
                    <div class="mb-2">
                        <label class="font-12 font-weight-bold">Customer Name</label>
                        <input type="text" name="customer_name" class="form-control form-control-sm" placeholder="Optional Name">
                    </div>
                    <div class="mb-2">
                        <label class="font-12 font-weight-bold">Address / Location</label>
                        <input type="text" name="address" class="form-control form-control-sm" placeholder="Optional Address">
                    </div>
                    <div class="mb-3">
                        <label class="font-12 font-weight-bold">Blacklist Reason</label>
                        <textarea name="reason" class="form-control form-control-sm" rows="3" placeholder="e.g. Returned 3 parcels repeatedly, fake phone number"></textarea>
                    </div>
                    <button type="submit" class="btn btn-sm text-white font-weight-bold w-100" style="background: #dc2626;">
                        <i class="fas fa-ban mr-1"></i> Block Customer
                    </button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-xl bg-white overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                        <thead style="background: #f8fafc; font-size: 11px; text-transform: uppercase;">
                            <tr>
                                <th>{{ __('Phone') }}</th>
                                <th>{{ __('Name & Location') }}</th>
                                <th>{{ __('Reason') }}</th>
                                <th>{{ __('Reported By') }}</th>
                                <th>{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($blacklists as $item)
                            <tr>
                                <td class="font-weight-bold font-mono text-danger">{{ $item->phone }}</td>
                                <td>
                                    <div>{{ $item->customer_name ?: 'N/A' }}</div>
                                    <div class="text-muted font-11">{{ $item->address ?: 'N/A' }}</div>
                                </td>
                                <td>{{ $item->reason }}</td>
                                <td class="text-muted font-11">{{ $item->reporter?->name ?: 'Admin' }}</td>
                                <td>
                                    <form method="POST" action="{{ route('ecomdrive.fraud.blacklist.remove', $item->id) }}" onsubmit="return confirm('Remove from blacklist?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-xs btn-outline-danger"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">{{ __('No blacklisted customers.') }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
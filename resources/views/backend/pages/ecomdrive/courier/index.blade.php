@extends('backend.layouts.master')
@section('page-title', __('Courier & Logistics Fulfillment Hub'))

@section('content')
<div class="container-fluid py-3">
    <!-- Header Banner -->
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-3 bg-white p-3 rounded-xl border border-slate-200 shadow-sm">
        <div>
            <h4 class="font-weight-bold mb-1" style="color: #872c00;">
                <i class="fas fa-shipping-fast mr-2"></i>{{ __('Multi-Courier Logistics & Dispatch Hub') }}
            </h4>
            <p class="text-muted mb-0 font-12">{{ __('Manage Steadfast, Pathao, RedX, Paperfly & eCourier parcels from a single command center.') }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('setting.index') }}#templates" class="btn btn-sm text-white font-weight-bold" style="background: #2563eb; border-radius: 8px;">
                <i class="fas fa-barcode mr-1"></i> {{ __('Label Templates') }}
            </a>
            <a href="{{ route('ecomdrive.courier.settings') }}" class="btn btn-sm text-white font-weight-bold" style="background: #18120e; border-radius: 8px;">
                <i class="fas fa-sliders-h mr-1"></i> {{ __('Courier API Settings') }}
            </a>
            <a href="{{ route('invoice.online.sale') }}" class="btn btn-sm text-white font-weight-bold" style="background: linear-gradient(135deg, #872c00, #ff6b00); border-radius: 8px;">
                <i class="fas fa-cart-arrow-down mr-1"></i> {{ __('Pending Web Orders') }}
            </a>
        </div>
    </div>

    <!-- Status KPI Grid -->
    <div class="row g-3 mb-3">
        <div class="col-md-2 col-6">
            <div class="card border-0 shadow-sm p-3 rounded-xl bg-white border-start border-4" style="border-left-color: #872c00 !important;">
                <span class="text-muted font-11 font-weight-bold uppercase">{{ __('Total Parcels') }}</span>
                <h4 class="font-weight-bold mb-0 mt-1" style="color: #872c00;">{{ $statusCounts['total'] }}</h4>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card border-0 shadow-sm p-3 rounded-xl bg-white border-start border-4 border-primary">
                <span class="text-muted font-11 font-weight-bold uppercase">{{ __('Booked / Placed') }}</span>
                <h4 class="font-weight-bold mb-0 mt-1 text-primary">{{ $statusCounts['placed'] }}</h4>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card border-0 shadow-sm p-3 rounded-xl bg-white border-start border-4 border-warning">
                <span class="text-muted font-11 font-weight-bold uppercase">{{ __('In Transit') }}</span>
                <h4 class="font-weight-bold mb-0 mt-1 text-warning">{{ $statusCounts['in_transit'] }}</h4>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm p-3 rounded-xl bg-white border-start border-4 border-success">
                <span class="text-muted font-11 font-weight-bold uppercase">{{ __('Delivered') }}</span>
                <h4 class="font-weight-bold mb-0 mt-1 text-success">{{ $statusCounts['delivered'] }}</h4>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm p-3 rounded-xl bg-white border-start border-4 border-danger">
                <span class="text-muted font-11 font-weight-bold uppercase">{{ __('Returned / Cancelled') }}</span>
                <h4 class="font-weight-bold mb-0 mt-1 text-danger">{{ $statusCounts['returned'] }}</h4>
            </div>
        </div>
    </div>

    <!-- Filter & Table Card -->
    <div class="card border-0 shadow-sm rounded-xl bg-white overflow-hidden">
        <div class="p-3 border-bottom border-slate-100 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <form method="GET" class="d-flex flex-wrap gap-2 align-items-center">
                <select name="courier" class="form-select form-select-sm" style="width: 150px;" onchange="this.form.submit()">
                    <option value="">{{ __('All Couriers') }}</option>
                    <option value="steadfast" {{ request('courier') == 'steadfast' ? 'selected' : '' }}>Steadfast</option>
                    <option value="pathao" {{ request('courier') == 'pathao' ? 'selected' : '' }}>Pathao</option>
                    <option value="redx" {{ request('courier') == 'redx' ? 'selected' : '' }}>RedX</option>
                    <option value="paperfly" {{ request('courier') == 'paperfly' ? 'selected' : '' }}>Paperfly</option>
                    <option value="ecourier" {{ request('courier') == 'ecourier' ? 'selected' : '' }}>eCourier</option>
                </select>
                <select name="status" class="form-select form-select-sm" style="width: 150px;" onchange="this.form.submit()">
                    <option value="">{{ __('All Statuses') }}</option>
                    <option value="placed" {{ request('status') == 'placed' ? 'selected' : '' }}>Placed</option>
                    <option value="in_transit" {{ request('status') == 'in_transit' ? 'selected' : '' }}>In Transit</option>
                    <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                    <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Returned</option>
                </select>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search Tracking / Phone..." style="width: 200px;">
                <button type="submit" class="btn btn-sm btn-dark"><i class="fas fa-search"></i></button>
            </form>
            <div>
                <button onclick="printSelectedLabels()" class="btn btn-sm btn-outline-dark font-weight-bold">
                    <i class="fas fa-print mr-1"></i> {{ __('Print Thermal Labels (4x6)') }}
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background: #f8fafc; font-size: 11px; text-transform: uppercase;">
                    <tr>
                        <th width="40"><input type="checkbox" id="selectAll" onclick="toggleSelectAll(this)"></th>
                        <th>{{ __('Invoice #') }}</th>
                        <th>{{ __('Courier') }}</th>
                        <th>{{ __('Tracking Code') }}</th>
                        <th>{{ __('Recipient') }}</th>
                        <th>{{ __('COD Amount') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Booked At') }}</th>
                    </tr>
                </thead>
                <tbody style="font-size: 13px;">
                    @forelse($bookings as $booking)
                    <tr>
                        <td><input type="checkbox" class="booking-check" value="{{ $booking->id }}"></td>
                        <td class="font-weight-bold">
                            <a href="{{ route('invoice.show', $booking->invoice_id) }}" style="color: #872c00;">
                                #{{ $booking->invoice?->invoice_no }}
                            </a>
                        </td>
                        <td>
                            <span class="badge bg-dark text-white px-2 py-1 uppercase">{{ $booking->courier_name }}</span>
                        </td>
                        <td>
                            <span class="badge bg-slate-100 text-dark border font-mono">{{ $booking->tracking_id ?: 'Pending' }}</span>
                        </td>
                        <td>
                            <div>{{ $booking->recipient_name }}</div>
                            <div class="text-muted font-11"><i class="fas fa-phone mr-1"></i>{{ $booking->recipient_phone }}</div>
                        </td>
                        <td class="font-weight-bold text-emerald-600">
                            Tk {{ number_format($booking->cod_amount, 2) }}
                        </td>
                        <td>
                            @php
                                $statusClass = match(strtolower($booking->status)) {
                                    'delivered' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                                    'returned', 'cancelled' => 'bg-rose-100 text-rose-800 border-rose-300',
                                    'in_transit' => 'bg-amber-100 text-amber-800 border-amber-300',
                                    default => 'bg-blue-100 text-blue-800 border-blue-300'
                                };
                            @endphp
                            <span class="badge {{ $statusClass }} border font-11 px-2 py-1 uppercase">
                                {{ $booking->status }}
                            </span>
                        </td>
                        <td class="text-muted font-11">
                            {{ $booking->booked_at ? $booking->booked_at->format('d M, Y h:i A') : 'N/A' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">
                            <i class="fas fa-box-open fa-2x mb-2 opacity-50"></i>
                            <p class="mb-0">{{ __('No courier bookings found.') }}</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 border-top border-slate-100">
            {{ $bookings->links() }}
        </div>
    </div>
</div>

<script>
    function toggleSelectAll(master) {
        document.querySelectorAll('.booking-check').forEach(cb => cb.checked = master.checked);
    }

    function printSelectedLabels() {
        const selected = Array.from(document.querySelectorAll('.booking-check:checked')).map(cb => cb.value);
        if (selected.length === 0) {
            alert('Please select at least one booking to print labels.');
            return;
        }
        window.open('{{ route("ecomdrive.courier.label_print") }}?ids=' + selected.join(','), '_blank');
    }
</script>
@endsection
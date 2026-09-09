@extends('backend.layouts.master')
@section('page-title', __('Fake Order Shield & Customer Fraud Protection'))

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-3 bg-white p-3 rounded-xl border border-slate-200 shadow-sm">
        <div>
            <h4 class="font-weight-bold mb-1" style="color: #872c00;">
                <i class="fas fa-shield-alt mr-2"></i>{{ __('Fake Order Shield & COD Risk Analyzer') }}
            </h4>
            <p class="text-muted mb-0 font-12">{{ __('Real-time Bangladesh courier history score, duplicate order shield, and phone blacklist.') }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('ecomdrive.fraud.blacklist') }}" class="btn btn-sm text-white font-weight-bold" style="background: #dc2626; border-radius: 8px;">
                <i class="fas fa-ban mr-1"></i> {{ __('Blacklist Manager') }} ({{ $blacklistsCount }})
            </a>
        </div>
    </div>

    <!-- Quick Phone Checker -->
    <div class="card border-0 shadow-sm rounded-xl bg-white p-4 mb-3">
        <h5 class="font-weight-bold mb-2" style="color: #872c00;"><i class="fas fa-search mr-1"></i> Live Customer Phone Risk Check</h5>
        <div class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text" id="fraudCheckPhone" class="form-control" placeholder="Enter customer mobile number (e.g. 01700000000)">
            </div>
            <div class="col-md-2">
                <button onclick="runFraudCheck()" class="btn text-white font-weight-bold w-100" style="background: #872c00;">
                    <i class="fas fa-search-plus mr-1"></i> Run Risk Scan
                </button>
            </div>
        </div>
        <div id="fraudResultArea" class="mt-3" style="display: none;"></div>
    </div>

    <!-- Recent Logs -->
    <div class="card border-0 shadow-sm rounded-xl bg-white overflow-hidden">
        <div class="p-3 border-bottom font-weight-bold" style="color: #872c00;">
            <i class="fas fa-history mr-1"></i> {{ __('Recent Customer Fraud Scans') }}
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                <thead style="background: #f8fafc; font-size: 11px; text-transform: uppercase;">
                    <tr>
                        <th>{{ __('Customer Phone') }}</th>
                        <th>{{ __('Total Parcels') }}</th>
                        <th>{{ __('Delivered') }}</th>
                        <th>{{ __('Returned') }}</th>
                        <th>{{ __('Success Rate') }}</th>
                        <th>{{ __('Risk Level') }}</th>
                        <th>{{ __('Scanned At') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentLogs as $log)
                    <tr>
                        <td class="font-weight-bold font-mono">{{ $log->customer_phone }}</td>
                        <td>{{ $log->total_parcels }}</td>
                        <td class="text-emerald-600 font-weight-bold">{{ $log->delivered_parcels }}</td>
                        <td class="text-rose-600 font-weight-bold">{{ $log->cancelled_parcels }}</td>
                        <td class="font-weight-bold">{{ $log->success_rate }}%</td>
                        <td>
                            @php
                                $cls = match($log->risk_level) {
                                    'high_risk', 'blacklisted' => 'bg-danger',
                                    'medium_risk' => 'bg-warning text-dark',
                                    default => 'bg-success'
                                };
                            @endphp
                            <span class="badge {{ $cls }} text-white px-2 py-1 uppercase">{{ $log->risk_level }}</span>
                        </td>
                        <td class="text-muted font-11">{{ $log->created_at->diffForHumans() }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">{{ __('No fraud scans recorded yet.') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function runFraudCheck() {
        const phone = document.getElementById('fraudCheckPhone').value.trim();
        if (!phone) {
            alert('Please enter a phone number.');
            return;
        }

        const resArea = document.getElementById('fraudResultArea');
        resArea.style.display = 'block';
        resArea.innerHTML = '<div class="alert alert-info"><i class="fas fa-spinner fa-spin mr-1"></i> Scanning Bangladesh courier history...</div>';

        fetch('{{ url("ecomdrive/fraud/check-ajax") }}/' + phone)
            .then(res => res.json())
            .then(data => {
                let html = `
                <div class="p-3 rounded border" style="background: ${data.badge_bg}15; border-color: ${data.badge_bg} !important;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h5 class="mb-0 font-weight-bold" style="color: ${data.badge_bg};">${data.risk_label}</h5>
                        <span class="badge text-white px-3 py-1" style="background: ${data.badge_bg}; font-size: 13px;">${data.overall_success_rate}% Delivery Success</span>
                    </div>
                    <div class="row text-center mt-2 g-2">
                        <div class="col-4"><div class="p-2 bg-white rounded border font-weight-bold">Total: ${data.total_parcels}</div></div>
                        <div class="col-4"><div class="p-2 bg-white rounded border font-weight-bold text-success">Delivered: ${data.total_delivered}</div></div>
                        <div class="col-4"><div class="p-2 bg-white rounded border font-weight-bold text-danger">Cancelled: ${data.total_cancelled}</div></div>
                    </div>
                    ${data.warning_message ? `<div class="mt-2 text-danger font-weight-bold"><i class="fas fa-exclamation-triangle mr-1"></i> ${data.warning_message}</div>` : ''}
                </div>`;
                resArea.innerHTML = html;
            })
            .catch(err => {
                resArea.innerHTML = '<div class="alert alert-danger">Error querying fraud check API.</div>';
            });
    }
</script>
@endsection
@extends('backend.layouts.master')
@section('page-title', __('Automated SMS & Notification Rules'))

@section('content')
<div class="container-fluid py-3">
    <div class="mb-3 bg-white p-3 rounded-xl border border-slate-200 shadow-sm d-flex align-items-center justify-content-between">
        <div>
            <h4 class="font-weight-bold mb-1" style="color: #872c00;">
                <i class="fas fa-sms mr-2"></i>{{ __('Automated SMS & WhatsApp Notification Workflows') }}
            </h4>
            <p class="text-muted mb-0 font-12">{{ __('Configure automated messages dispatched on Order Placed, Shipped, and Delivered events.') }}</p>
        </div>
        <button onclick="openTestSmsModal()" class="btn btn-sm btn-outline-dark">
            <i class="fas fa-paper-plane mr-1"></i> Send Test SMS
        </button>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-xl bg-white p-3">
                <h5 class="font-weight-bold mb-3" style="color: #872c00;"><i class="fas fa-bolt mr-1"></i> Automated Event Rules</h5>
                @foreach($rules as $rule)
                <div class="border rounded-xl p-3 mb-3 bg-slate-50">
                    <form method="POST" action="{{ route('ecomdrive.sms.update_rule', $rule->id) }}">
                        @csrf
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="font-weight-bold font-13" style="color: #872c00;">{{ $rule->title }}</span>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" {{ $rule->is_active ? 'checked' : '' }}>
                            </div>
                        </div>
                        <textarea name="template_text" class="form-control form-control-sm mb-2" rows="2">{{ $rule->template_text }}</textarea>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted font-11">Tags: {customer_name}, {invoice_no}, {tracking_code}</span>
                            <button type="submit" class="btn btn-xs btn-dark">Update Template</button>
                        </div>
                    </form>
                </div>
                @endforeach
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-xl bg-white overflow-hidden">
                <div class="p-3 border-bottom font-weight-bold" style="color: #872c00;">
                    <i class="fas fa-history mr-1"></i> SMS Transmission Logs
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                        <thead style="background: #f8fafc; font-size: 11px; text-transform: uppercase;">
                            <tr>
                                <th>{{ __('Recipient') }}</th>
                                <th>{{ __('Message') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Time') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $log)
                            <tr>
                                <td class="font-mono font-weight-bold">{{ $log->recipient_phone }}</td>
                                <td class="font-12">{{ Str::limit($log->message_text, 40) }}</td>
                                <td><span class="badge bg-success text-white">{{ $log->status }}</span></td>
                                <td class="text-muted font-11">{{ $log->created_at->diffForHumans() }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">{{ __('No SMS logs recorded.') }}</td>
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
@extends('backend.layouts.master')
@section('page-title', __('Meta Facebook Conversion API (CAPI)'))

@section('content')
<div class="container-fluid py-3">
    <div class="mb-3 bg-white p-3 rounded-xl border border-slate-200 shadow-sm d-flex align-items-center justify-content-between">
        <div>
            <h4 class="font-weight-bold mb-1" style="color: #872c00;">
                <i class="fab fa-facebook mr-2"></i>{{ __('Meta / Facebook Conversion API (CAPI) Settings') }}
            </h4>
            <p class="text-muted mb-0 font-12">{{ __('Send server-side Purchase, ViewContent, and Lead events with SHA-256 encrypted match keys for maximum ROAS.') }}</p>
        </div>
        <button onclick="testCapiEvent()" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-paper-plane mr-1"></i> {{ __('Send Test Event') }}
        </button>
    </div>

    <div class="row g-3">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-xl bg-white p-3">
                <form method="POST" action="{{ route('ecomdrive.capi.settings.update') }}">
                    @csrf
                    <div class="mb-2">
                        <label class="font-12 font-weight-bold">Meta Pixel ID *</label>
                        <input type="text" name="pixel_id" value="{{ $setting->pixel_id }}" required class="form-control form-control-sm font-mono" placeholder="e.g. 123456789012345">
                    </div>
                    <div class="mb-2">
                        <label class="font-12 font-weight-bold">System User Access Token *</label>
                        <textarea name="access_token" required class="form-control form-control-sm font-mono" rows="4" placeholder="EAAB... Meta Graph API Access Token">{{ $setting->access_token }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="font-12 font-weight-bold">Test Event Code (Optional)</label>
                        <input type="text" name="test_event_code" value="{{ $setting->test_event_code }}" class="form-control form-control-sm font-mono" placeholder="e.g. TEST12345">
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_active" id="capiActive" {{ $setting->is_active ? 'checked' : '' }}>
                        <label class="form-check-label font-12 font-weight-bold" for="capiActive">Enable Server-Side Conversion API</label>
                    </div>
                    <button type="submit" class="btn btn-sm text-white font-weight-bold w-100" style="background: #872c00;">
                        <i class="fas fa-save mr-1"></i> Save Meta CAPI Settings
                    </button>
                </form>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card border-0 shadow-sm rounded-xl bg-white overflow-hidden">
                <div class="p-3 border-bottom font-weight-bold" style="color: #872c00;">
                    <i class="fas fa-satellite-dish mr-1"></i> Recent CAPI Server Events Dispatched
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                        <thead style="background: #f8fafc; font-size: 11px; text-transform: uppercase;">
                            <tr>
                                <th>{{ __('Event') }}</th>
                                <th>{{ __('Event ID') }}</th>
                                <th>{{ __('UTM Campaign') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Time') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentEvents as $evt)
                            <tr>
                                <td class="font-weight-bold" style="color: #872c00;">{{ $evt->event_name }}</td>
                                <td class="font-mono font-11 text-muted">{{ $evt->event_id }}</td>
                                <td class="font-12">{{ $evt->utm_campaign ?: 'direct' }}</td>
                                <td>
                                    <span class="badge {{ $evt->status === 'sent' ? 'bg-success' : 'bg-danger' }} text-white px-2 py-1 uppercase">
                                        {{ $evt->status }}
                                    </span>
                                </td>
                                <td class="text-muted font-11">{{ $evt->created_at->diffForHumans() }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">{{ __('No conversion events recorded yet.') }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function testCapiEvent() {
        fetch('{{ route("ecomdrive.capi.test") }}', {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}
        })
        .then(res => res.json())
        .then(data => {
            alert(data.success ? 'Meta CAPI Test Event sent successfully!' : 'Test event failed: ' + data.message);
        });
    }
</script>
@endsection
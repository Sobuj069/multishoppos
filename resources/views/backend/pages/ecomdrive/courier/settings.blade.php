@extends('backend.layouts.master')
@section('page-title', __('Courier API Integration Settings'))

@section('content')
<div class="container-fluid py-3">
    <div class="mb-3 bg-white p-3 rounded-xl border border-slate-200 shadow-sm d-flex align-items-center justify-content-between">
        <div>
            <h4 class="font-weight-bold mb-1" style="color: #872c00;">
                <i class="fas fa-cogs mr-2"></i>{{ __('Courier API Gateway Settings') }}
            </h4>
            <p class="text-muted mb-0 font-12">{{ __('Configure API keys and credentials for Steadfast, Pathao, RedX, Paperfly, and eCourier.') }}</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('setting.index') }}#templates" class="btn btn-sm btn-primary text-white font-weight-bold" style="background: #2563eb; border-color: #2563eb;">
                <i class="fas fa-barcode mr-1"></i> {{ __('Sticker & Label Templates') }}
            </a>
            <a href="{{ route('ecomdrive.courier.index') }}" class="btn btn-sm btn-outline-dark">
                <i class="fas fa-arrow-left mr-1"></i> {{ __('Back to Logistics Hub') }}
            </a>
        </div>
    </div>

    <div class="row g-3">
        @foreach($settings as $setting)
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-xl bg-white p-3">
                <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                    <h5 class="font-weight-bold mb-0 uppercase" style="color: #872c00;">
                        <i class="fas fa-truck mr-1"></i> {{ $setting->display_name }}
                    </h5>
                    <div>
                        @if($setting->is_default)
                            <span class="badge bg-success text-white px-2 py-1 mr-1">DEFAULT</span>
                        @endif
                        <span class="badge {{ $setting->is_active ? 'bg-primary' : 'bg-secondary' }} text-white px-2 py-1">
                            {{ $setting->is_active ? 'ACTIVE' : 'INACTIVE' }}
                        </span>
                    </div>
                </div>

                <form method="POST" action="{{ route('ecomdrive.courier.settings.update', $setting->id) }}">
                    @csrf
                    <div class="mb-2">
                        <label class="font-12 font-weight-bold">API Key</label>
                        <input type="text" name="api_key" value="{{ $setting->api_key }}" class="form-control form-control-sm font-mono" placeholder="Enter API Key">
                    </div>
                    <div class="mb-2">
                        <label class="font-12 font-weight-bold">Secret Key</label>
                        <input type="text" name="secret_key" value="{{ $setting->secret_key }}" class="form-control form-control-sm font-mono" placeholder="Enter Secret Key">
                    </div>
                    <div class="row mb-2">
                        <div class="col-6">
                            <label class="font-12 font-weight-bold">Client / Store ID</label>
                            <input type="text" name="store_id" value="{{ $setting->store_id }}" class="form-control form-control-sm" placeholder="Store ID">
                        </div>
                        <div class="col-6">
                            <label class="font-12 font-weight-bold">Base API URL</label>
                            <input type="text" name="base_url" value="{{ $setting->base_url }}" class="form-control form-control-sm" placeholder="Default endpoint">
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between mt-3 pt-2 border-top">
                        <div class="d-flex gap-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" id="act_{{ $setting->id }}" {{ $setting->is_active ? 'checked' : '' }}>
                                <label class="form-check-label font-12" for="act_{{ $setting->id }}">Enable Courier</label>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_default" id="def_{{ $setting->id }}" {{ $setting->is_default ? 'checked' : '' }}>
                                <label class="form-check-label font-12" for="def_{{ $setting->id }}">Set Default</label>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-sm text-white font-weight-bold" style="background: #872c00;">
                            <i class="fas fa-save mr-1"></i> Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
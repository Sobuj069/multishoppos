@extends('backend.layouts.master')
@section('page-title', __('Create Landing Page Funnel'))

@section('content')
<div class="container-fluid py-3">
    <div class="card border-0 shadow-sm rounded-xl bg-white p-4 max-w-3xl mx-auto">
        <h4 class="font-weight-bold mb-3" style="color: #872c00;">
            <i class="fas fa-magic mr-2"></i>{{ __('Create 1-Page Express Checkout Funnel') }}
        </h4>

        <form method="POST" action="{{ route('ecomdrive.landing.store') }}">
            @csrf
            <div class="mb-3">
                <label class="font-12 font-weight-bold">Funnel Page Title *</label>
                <input type="text" name="title" required class="form-control form-control-sm" placeholder="e.g. Exclusive Wireless Earbuds Offer">
            </div>
            <div class="mb-3">
                <label class="font-12 font-weight-bold">Select Primary Product *</label>
                <select name="product_id" required class="form-select form-select-sm">
                    @foreach($products as $p)
                        <option value="{{ $p->id }}">{{ $p->name }} (Tk {{ number_format($p->price, 2) }})</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="font-12 font-weight-bold">Headline Banner</label>
                <input type="text" name="headline" class="form-control form-control-sm" placeholder="e.g. বিশেষ ছাড়! সীমিত সময়ের জন্য অর্ডারে পাচ্ছেন ফ্রি ডেলিভারি!">
            </div>
            <div class="row mb-3">
                <div class="col-6">
                    <label class="font-12 font-weight-bold">Inside Dhaka Delivery (Tk)</label>
                    <input type="number" name="delivery_inside_dhaka" value="60" class="form-control form-control-sm">
                </div>
                <div class="col-6">
                    <label class="font-12 font-weight-bold">Outside Dhaka Delivery (Tk)</label>
                    <input type="number" name="delivery_outside_dhaka" value="120" class="form-control form-control-sm">
                </div>
            </div>
            <div class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox" name="is_active" id="actFunnel" checked>
                <label class="form-check-label font-12 font-weight-bold" for="actFunnel">Publish Funnel Immediately</label>
            </div>
            <button type="submit" class="btn text-white font-weight-bold w-100" style="background: #872c00;">
                <i class="fas fa-rocket mr-1"></i> Launch Landing Page
            </button>
        </form>
    </div>
</div>
@endsection
@extends('errors.layout')

@section('title', '429 - Too Many Requests')
@section('code', '429')
@section('status_badge', '429 • অতিরিক্ত অনুরোধ')
@section('heading', 'Slow down, Take a breather')
@section('message', 'You have sent too many requests in a short time. Please wait a moment.')
@section('message_bn', 'অল্প সময়ে খুব বেশি রিকোয়েস্ট পাঠানো হয়েছে। অনুগ্রহ করে কিছুক্ষণ অপেক্ষা করে আবার চেষ্টা করুন।')

@section('buttons')
    <button type="button" onclick="setTimeout(() => window.location.reload(), 1000);" class="btn-action btn-primary-navy">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="23 4 23 10 17 10"></polyline>
            <polyline points="1 20 1 14 7 14"></polyline>
            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
        </svg>
        <span>রিলোড দিন</span>
    </button>

    <a href="{{ url('/dashboard') }}" class="btn-action btn-glass-white">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
            <polyline points="9 22 9 12 15 12 15 22"></polyline>
        </svg>
        <span>ড্যাশবোর্ড</span>
    </a>
@endsection

@section('character_svg')
    @include('errors.illustrations.clock')
@endsection

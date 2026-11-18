@extends('errors.layout')

@section('title', '419 - Page Expired')
@section('code', '419')
@section('status_badge', '419 • সেশন শেষ')
@section('heading', 'Hold on, Session Expired')
@section('message', 'Your session has timed out due to inactivity or page expiration.')
@section('message_bn', 'নিরাপত্তাজনিত কারণে আপনার সেশনের সময়সীমা শেষ হয়ে গেছে। অনুগ্রহ করে পেজটি রিলোড দিন অথবা পুনরায় লগইন করুন।')

@section('buttons')
    <button type="button" onclick="window.location.reload();" class="btn-action btn-primary-navy">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="23 4 23 10 17 10"></polyline>
            <polyline points="1 20 1 14 7 14"></polyline>
            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
        </svg>
        <span>রিলোড দিন</span>
    </button>

    <a href="{{ url('/login') }}" class="btn-action btn-glass-white">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
        </svg>
        <span>লগইন করুন</span>
    </a>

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

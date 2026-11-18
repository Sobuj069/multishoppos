@extends('errors.layout')

@section('title', '401 - Unauthorized')
@section('code', '401')
@section('status_badge', '401 • লগইন প্রয়োজন')
@section('heading', 'Hold on, You are not allowed here')
@section('message', 'Please log in to access this page.')
@section('message_bn', 'এই পেজে প্রবেশ করতে অনুগ্রহ করে প্রথমে আপনার অ্যাকাউন্টে লগইন করুন।')

@section('buttons')
    <a href="{{ url('/login') }}" class="btn-action btn-primary-navy">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
        </svg>
        <span>লগইন করুন (Log in)</span>
    </a>

    <a href="{{ url('/') }}" class="btn-action btn-glass-white">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
            <polyline points="9 22 9 12 15 12 15 22"></polyline>
        </svg>
        <span>হোম পেজ</span>
    </a>

    <a href="https://wa.me/88017121551970?text={{ urlencode('Hello SM Cloud Support, I need help accessing the POS system: 401 Unauthorized') }}" target="_blank" rel="noopener noreferrer" class="btn-action btn-whatsapp-green">
        <svg viewBox="0 0 24 24" fill="currentColor">
            <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.592 2.654-.696c1.004.573 1.954.887 2.806.887 3.18 0 5.767-2.587 5.768-5.766.001-3.182-2.585-5.77-5.768-5.77zm3.395 8.163c-.144.405-.837.774-1.17.824-.312.045-.694.06-2.029-.492-1.631-.674-2.671-2.327-2.752-2.435-.08-.108-.66-879-.66-1.673 0-.795.416-1.187.564-1.348.148-.162.324-.202.432-.202.108 0 .216.002.31.006.101.004.237-.038.37.283.136.324.464 1.134.505 1.216.041.082.069.178.014.288-.054.11-.082.178-.163.273-.082.096-.172.214-.246.288-.082.082-.168.172-.072.336.096.164.426.702.915 1.137.629.56 1.159.734 1.323.816.164.082.26.069.356-.041.096-.11.411-.479.521-.643.11-.164.219-.137.369-.082.15.054.958.452 1.122.534.164.082.274.123.315.191.041.069.041.398-.103.803z"/>
        </svg>
        <span>সাপোর্ট</span>
    </a>
@endsection

@section('character_svg')
    @include('errors.illustrations.bouncer')
@endsection

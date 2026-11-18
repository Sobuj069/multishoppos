@extends('errors.layout')

@section('title', '503 - Under Maintenance')
@section('code', '503')
@section('status_badge', '503 • সিস্টেম রক্ষণাবেক্ষণ')
@section('heading', 'We will be right back!')
@section('message', 'Our system is currently undergoing scheduled maintenance and performance upgrades.')
@section('message_bn', 'আমাদের প্ল্যাটফর্মে সিস্টেম আপডেট ও রক্ষণাবেক্ষণের কাজ চলছে। খুব শীঘ্রই আমরা ফিরে আসছি, একটু পর আবার চেষ্টা করুন।')

@section('buttons')
    <button type="button" onclick="window.location.reload();" class="btn-action btn-primary-navy">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="23 4 23 10 17 10"></polyline>
            <polyline points="1 20 1 14 7 14"></polyline>
            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
        </svg>
        <span>পুনরায় চেষ্টা করুন</span>
    </button>

    <a href="https://wa.me/88017121551970?text={{ urlencode('Hello SM Cloud Support, I am checking the status during 503 maintenance') }}" target="_blank" rel="noopener noreferrer" class="btn-action btn-whatsapp-green">
        <svg viewBox="0 0 24 24" fill="currentColor">
            <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.592 2.654-.696c1.004.573 1.954.887 2.806.887 3.18 0 5.767-2.587 5.768-5.766.001-3.182-2.585-5.77-5.768-5.77zm3.395 8.163c-.144.405-.837.774-1.17.824-.312.045-.694.06-2.029-.492-1.631-.674-2.671-2.327-2.752-2.435-.08-.108-.66-879-.66-1.673 0-.795.416-1.187.564-1.348.148-.162.324-.202.432-.202.108 0 .216.002.31.006.101.004.237-.038.37.283.136.324.464 1.134.505 1.216.041.082.069.178.014.288-.054.11-.082.178-.163.273-.082.096-.172.214-.246.288-.082.082-.168.172-.072.336.096.164.426.702.915 1.137.629.56 1.159.734 1.323.816.164.082.26.069.356-.041.096-.11.411-.479.521-.643.11-.164.219-.137.369-.082.15.054.958.452 1.122.534.164.082.274.123.315.191.041.069.041.398-.103.803z"/>
        </svg>
        <span>আপডেট জানতে যোগাযোগ</span>
    </a>
@endsection

@section('character_svg')
    @include('errors.illustrations.maintenance')
@endsection

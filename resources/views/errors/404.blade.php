@extends('errors.layout')

@section('title', '404 - Page Not Found')
@section('code', '404')
@section('status_badge', '404 • পেজ পাওয়া যায়নি')
@section('heading', 'Oops! Page Not Found')
@section('message', "The page or file you are looking for might have been moved, renamed, or doesn't exist.")
@section('message_bn', 'উফ্! আপনি যে পেজটি বা ফাইলটি খুঁজছেন তা মুছে ফেলা হয়েছে অথবা লিংকটি ভুল। অনুগ্রহ করে ড্যাশবোর্ডে ফিরে যান।')

@section('character_svg')
    @include('errors.illustrations.search')
@endsection

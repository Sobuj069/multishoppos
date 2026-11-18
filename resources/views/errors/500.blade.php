@extends('errors.layout')

@section('title', '500 - Server Error')
@section('code', '500')
@section('status_badge', '500 • সার্ভার এরর')
@section('heading', 'Hold on, Something went wrong')
@section('message', "We're experiencing a glitch on our end, but don't worry - our team is on it.")
@section('message_bn', 'একটু অপেক্ষা করুন, সার্ভারে সাময়িক কারিগরি ত্রুটি হয়েছে। দয়া করে পেজটি রিলোড দিন অথবা ড্যাশবোর্ডে ফিরে যান।')

@section('character_svg')
    @include('errors.illustrations.repair')
@endsection

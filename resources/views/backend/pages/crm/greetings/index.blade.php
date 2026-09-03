@extends('backend.layouts.master')
@section('section-title', __('CRM Suite'))
@section('page-title', __('Birthday & Anniversary Automated Wish Hub'))

@push('css')
    <style>
        .report-table-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .report-table thead th {
            background: #0f172a;
            color: #ffffff;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 10px 14px;
            border: none;
        }

        .report-table tbody td {
            padding: 10px 14px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            font-size: 12.5px;
            vertical-align: middle;
        }

        .celebration-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .celebration-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1.5px solid #e2e8f0;
            padding: 18px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        }

        .celebration-val {
            font-size: 26px;
            font-weight: 800;
            font-family: monospace;
            margin-top: 4px;
        }

        @media (max-width: 992px) {
            .celebration-grid { grid-template-columns: 1fr; }
        }
    </style>
@endpush

@section('content')
@php
    $comName = get_setting('com_name') ?: 'MultiShop POS';
@endphp

<div class="row">
    <div class="col-12">

        {{-- ══ CELEBRATION SUMMARY HERO ══ --}}
        <div class="celebration-grid">
            <div class="celebration-card border-left border-warning" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">🎂 {{ __('Birthdays Today') }}</div>
                <div class="celebration-val text-warning">{{ count($birthdayToday) }}</div>
                <small class="text-muted">{{ __('Customers celebrating birthday today') }}</small>
            </div>

            <div class="celebration-card border-left border-danger" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">💍 {{ __('Anniversaries Today') }}</div>
                <div class="celebration-val text-danger">{{ count($anniversaryToday) }}</div>
                <small class="text-muted">{{ __('Customers celebrating anniversary today') }}</small>
            </div>

            <div class="celebration-card border-left border-primary" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">📅 {{ __('Upcoming Next 7 Days') }}</div>
                <div class="celebration-val text-primary">{{ count($upcomingCelebrations) }}</div>
                <small class="text-muted">{{ __('Advance celebration alerts') }}</small>
            </div>
        </div>

        {{-- ══ TODAY'S CELEBRATIONS ══ --}}
        <div class="report-table-card">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-light">
                <h5 class="m-0 font-weight-bold text-dark">
                    <span class="mr-1">🎉</span> {{ __('Today’s Celebrations & Special Wish Actions') }}
                </h5>
                <span class="badge badge-success px-2 py-1">{{ count($birthdayToday) + count($anniversaryToday) }} {{ __('Celebrations') }}</span>
            </div>

            <div class="table-responsive">
                <table class="table report-table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 45px; text-align: center;">#</th>
                            <th>{{ __('Customer Name') }}</th>
                            <th>{{ __('Phone / Contact') }}</th>
                            <th>{{ __('Celebration Event') }}</th>
                            <th>{{ __('Date') }}</th>
                            <th style="text-align: center;">{{ __('1-Click Greeting Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $idx = 1; @endphp
                        @foreach($birthdayToday as $c)
                            @php
                                $bdayMsg = "শুভ জন্মদিন " . $c->name . "! 🎂 " . $comName . "-এর পক্ষ থেকে আপনার জীবনের প্রতিটি দিন হোক আনন্দময়। আপনার জন্মদিনের বিশেষ উপহার হিসেবে পরবর্তী কেনাকাটায় থাকছে বিশেষ সারপ্রাইজ ডিসকাউন্ট!";
                                $waUrl = "https://wa.me/" . preg_replace('/[^0-9]/', '', $c->phone) . "?text=" . urlencode($bdayMsg);
                            @endphp
                            <tr>
                                <td style="text-align: center; color: #64748b; font-weight: 600;">{{ $idx++ }}</td>
                                <td><strong>{{ $c->name }}</strong></td>
                                <td><span class="font-weight-bold text-dark">{{ $c->phone ?: 'N/A' }}</span></td>
                                <td><span class="badge badge-warning px-2 py-1 font-weight-bold">🎂 Birthday Today</span></td>
                                <td>{{ date('d M', strtotime($c->birth_date)) }}</td>
                                <td style="text-align: center;">
                                    @if($c->phone)
                                        <a href="{{ $waUrl }}" target="_blank" class="btn btn-sm btn-success font-weight-bold">
                                            <i class="fa fa-whatsapp mr-1"></i> {{ __('Send Birthday Wish') }}
                                        </a>
                                        <a href="tel:{{ $c->phone }}" class="btn btn-sm btn-outline-primary ml-1" title="Call">
                                            <i class="fa fa-phone"></i>
                                        </a>
                                    @else
                                        <span class="text-muted">No phone</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach

                        @foreach($anniversaryToday as $c)
                            @php
                                $anniMsg = "শুভ বিবাহবার্ষিকী " . $c->name . "! 💍 " . $comName . "-এর পক্ষ থেকে আপনার সুন্দর দাম্পত্য জীবনের জন্য রইল উষ্ণ শুভেচ্ছা ও ভালোবাসা!";
                                $waUrl = "https://wa.me/" . preg_replace('/[^0-9]/', '', $c->phone) . "?text=" . urlencode($anniMsg);
                            @endphp
                            <tr>
                                <td style="text-align: center; color: #64748b; font-weight: 600;">{{ $idx++ }}</td>
                                <td><strong>{{ $c->name }}</strong></td>
                                <td><span class="font-weight-bold text-dark">{{ $c->phone ?: 'N/A' }}</span></td>
                                <td><span class="badge badge-danger px-2 py-1 font-weight-bold">💍 Anniversary Today</span></td>
                                <td>{{ date('d M', strtotime($c->anni_date)) }}</td>
                                <td style="text-align: center;">
                                    @if($c->phone)
                                        <a href="{{ $waUrl }}" target="_blank" class="btn btn-sm btn-danger font-weight-bold">
                                            <i class="fa fa-whatsapp mr-1"></i> {{ __('Send Anniversary Wish') }}
                                        </a>
                                        <a href="tel:{{ $c->phone }}" class="btn btn-sm btn-outline-primary ml-1" title="Call">
                                            <i class="fa fa-phone"></i>
                                        </a>
                                    @else
                                        <span class="text-muted">No phone</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach

                        @if(count($birthdayToday) === 0 && count($anniversaryToday) === 0)
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fa fa-birthday-cake fa-3x mb-3 d-block text-slate-400"></i>
                                    <h6>{{ __('No customer birthdays or anniversaries recorded for today.') }}</h6>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ══ UPCOMING NEXT 7 DAYS ══ --}}
        <div class="report-table-card">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-light">
                <h5 class="m-0 font-weight-bold text-dark">
                    <i class="feather icon-calendar mr-1 text-primary"></i> {{ __('Upcoming in the Next 7 Days') }}
                </h5>
                <span class="badge badge-light border text-muted">{{ count($upcomingCelebrations) }} {{ __('Upcoming') }}</span>
            </div>

            <div class="table-responsive">
                <table class="table report-table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 45px; text-align: center;">#</th>
                            <th>{{ __('Customer Name') }}</th>
                            <th>{{ __('Contact') }}</th>
                            <th>{{ __('Event') }}</th>
                            <th>{{ __('Event Date') }}</th>
                            <th style="text-align: center;">{{ __('Advance Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($upcomingCelebrations as $uIndex => $uc)
                            <tr>
                                <td style="text-align: center; color: #64748b; font-weight: 600;">{{ $loop->iteration }}</td>
                                <td><strong>{{ $uc->name }}</strong></td>
                                <td>{{ $uc->phone ?: 'N/A' }}</td>
                                <td>
                                    <span class="badge {{ $uc->celebration_type == 'Birthday' ? 'badge-warning' : 'badge-danger' }}">
                                        {{ $uc->celebration_type }}
                                    </span>
                                </td>
                                <td><strong>{{ $uc->celebration_date->format('d M, Y (l)') }}</strong></td>
                                <td style="text-align: center;">
                                    @if($uc->phone)
                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $uc->phone) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                            <i class="fa fa-whatsapp mr-1"></i> Send Promo
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    {{ __('No upcoming celebrations in the next 7 days.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection

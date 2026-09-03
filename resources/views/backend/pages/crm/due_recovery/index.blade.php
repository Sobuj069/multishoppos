@extends('backend.layouts.master')
@section('section-title', __('CRM Suite'))
@section('page-title', __('Automated Due & Credit Recovery Manager'))

@push('css')
    <style>
        .report-filter-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.03);
        }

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

        .bucket-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .bucket-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1.5px solid #e2e8f0;
            padding: 18px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        }

        .bucket-val {
            font-size: 24px;
            font-weight: 800;
            font-family: monospace;
            margin-top: 4px;
        }

        @media (max-width: 992px) {
            .bucket-grid { grid-template-columns: 1fr; }
        }
    </style>
@endpush

@section('content')
@php
    $currency = get_setting('com_currency') ?: 'Tk.';
    $comName = get_setting('com_name') ?: 'MultiShop POS';
@endphp

<div class="row">
    <div class="col-12">

        {{-- ══ KPI SUMMARY ══ --}}
        <div class="bucket-grid">
            <div class="bucket-card border-left border-warning" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Total Outstanding Balance') }}</div>
                <div class="bucket-val text-warning">{{ number_format($totalDueSum, 2) }} {{ $currency }}</div>
                <small class="text-muted">{{ $totalDebtorsCount }} {{ __('Debtor accounts') }}</small>
            </div>

            <div class="bucket-card border-left border-danger" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Critical Overdue (60+ Days)') }}</div>
                <div class="bucket-val text-danger">{{ number_format($criticalDueSum, 2) }} {{ $currency }}</div>
                <small class="text-danger font-weight-bold">{{ __('Requires immediate recovery actions') }}</small>
            </div>

            <div class="bucket-card border-left border-info" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Average Due Per Client') }}</div>
                <div class="bucket-val text-dark">
                    {{ number_format($totalDebtorsCount > 0 ? $totalDueSum / $totalDebtorsCount : 0, 2) }} {{ $currency }}
                </div>
                <small class="text-muted">{{ __('Across all credit customers') }}</small>
            </div>
        </div>

        {{-- ══ FILTER BAR ══ --}}
        <div class="report-filter-card">
            <form action="{{ route('crm.due_recovery.index') }}" method="GET">
                <div class="form-row align-items-end">
                    <div class="col-lg-4 col-md-5 col-sm-6 mb-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Search Debtor') }}</label>
                        <input type="text" name="search" class="form-control" placeholder="{{ __('Name, Phone...') }}" value="{{ request('search') }}" style="height: 38px !important;">
                    </div>

                    <div class="col-lg-3 col-md-3 col-sm-6 mb-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Aging Bucket') }}</label>
                        <select class="form-control select2" name="bucket">
                            <option value="all">{{ __('All Aging Buckets') }}</option>
                            <option value="1-15" {{ request('bucket') == '1-15' ? 'selected' : '' }}>1-15 Days</option>
                            <option value="16-30" {{ request('bucket') == '16-30' ? 'selected' : '' }}>16-30 Days</option>
                            <option value="31-60" {{ request('bucket') == '31-60' ? 'selected' : '' }}>31-60 Days</option>
                            <option value="60+" {{ request('bucket') == '60+' ? 'selected' : '' }}>60+ Days (Critical)</option>
                        </select>
                    </div>

                    <div class="col-lg-5 col-md-4 col-12 mb-3">
                        <div class="d-flex align-items-center gap-1">
                            <button type="submit" class="btn btn-primary btn-sm flex-grow-1 font-weight-bold" style="height: 38px;">
                                <i class="fa fa-sliders mr-1"></i> {{ __('Filter') }}
                            </button>
                            <a href="{{ route('crm.due_recovery.index') }}" class="btn btn-light border btn-sm flex-grow-1 font-weight-bold" style="height: 38px; display:flex; align-items:center; justify-content:center;">
                                <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- ══ DEBTORS TABLE ══ --}}
        <div class="report-table-card">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-light">
                <h5 class="m-0 font-weight-bold text-dark">
                    <i class="fa fa-money mr-1 text-danger"></i> {{ __('Customer Outstanding Due & Debt Recovery Roster') }}
                </h5>
                <span class="badge badge-danger px-2 py-1">{{ count($filteredDebtors) }} {{ __('Debtors') }}</span>
            </div>

            <div class="table-responsive">
                <table class="table report-table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 45px; text-align: center;">#</th>
                            <th>{{ __('Customer Name') }}</th>
                            <th>{{ __('Contact') }}</th>
                            <th style="text-align: right;">{{ __('Outstanding Due') }}</th>
                            <th>{{ __('Aging Status') }}</th>
                            <th style="text-align: center;">{{ __('Overdue (Days)') }}</th>
                            <th style="text-align: center;">{{ __('1-Click Recovery Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($filteredDebtors as $index => $c)
                            @php
                                $dueFormatted = number_format($c->due_amount, 2);
                                $reminderMsg = "আসসালামু আলাইকুম " . $c->name . ",\n" . $comName . "-এ আপনার পূর্বের কেনাকাটায় ৳" . $dueFormatted . " বকেয়া রয়েছে। অনুগ্রহ করে বকেয়া পরিশোধে সহযোগিতা করবেন।\nধন্যবাদ,\n" . $comName;
                                $waUrl = "https://wa.me/" . preg_replace('/[^0-9]/', '', $c->phone) . "?text=" . urlencode($reminderMsg);
                            @endphp
                            <tr>
                                <td style="text-align: center; color: #64748b; font-weight: 600;">{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $c->name }}</strong>
                                    @if($c->address)
                                        <br><small class="text-muted">{{ Str::limit($c->address, 30) }}</small>
                                    @endif
                                </td>
                                <td><span class="font-weight-bold text-dark">{{ $c->phone ?: 'N/A' }}</span></td>
                                <td style="text-align: right; font-family: monospace; font-size: 14px; font-weight: 800; color: #dc2626;">
                                    {{ $dueFormatted }} {{ $currency }}
                                </td>
                                <td>
                                    <span class="badge {{ $c->aging_class }} px-2 py-1">
                                        {{ $c->aging_bucket }}
                                    </span>
                                </td>
                                <td style="text-align: center;">
                                    <span class="font-weight-bold {{ $c->days_overdue > 60 ? 'text-danger' : 'text-dark' }}">
                                        {{ $c->days_overdue }} days
                                    </span>
                                </td>
                                <td style="text-align: center;">
                                    @if($c->phone)
                                        <a href="{{ $waUrl }}" target="_blank" class="btn btn-sm btn-success font-weight-bold">
                                            <i class="fa fa-whatsapp mr-1"></i> {{ __('Send Reminder') }}
                                        </a>
                                        <a href="tel:{{ $c->phone }}" class="btn btn-sm btn-outline-primary ml-1" title="Call">
                                            <i class="fa fa-phone"></i>
                                        </a>
                                    @else
                                        <span class="text-muted">No phone</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="feather icon-check-circle fa-3x mb-3 d-block text-success"></i>
                                    <h6>{{ __('Great news! No overdue balances found.') }}</h6>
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

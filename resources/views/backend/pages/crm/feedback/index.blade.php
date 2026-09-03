@extends('backend.layouts.master')
@section('section-title', __('CRM Suite'))
@section('page-title', __('Customer Feedback & NPS Service Quality'))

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

        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 20px;
        }

        .kpi-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        }

        .kpi-val {
            font-size: 24px;
            font-weight: 800;
            font-family: monospace;
            margin-top: 4px;
        }

        .star-rating {
            color: #f59e0b;
            font-size: 14px;
        }
    </style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">

        {{-- ══ KPI SUMMARY ══ --}}
        <div class="kpi-grid">
            <div class="kpi-card border-left border-warning" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Average Customer Rating') }}</div>
                <div class="kpi-val text-warning">
                    ⭐ {{ $avgRating }} <span class="text-xs text-muted">/ 5.0</span>
                </div>
                <small class="text-muted">{{ __('Across all submitted reviews') }}</small>
            </div>

            <div class="kpi-card border-left border-success" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Net Promoter Score (NPS)') }}</div>
                <div class="kpi-val text-success">{{ $npsScore }}%</div>
                <small class="text-success font-weight-bold">{{ __('Promoters vs. Detractors Index') }}</small>
            </div>

            <div class="kpi-card border-left border-primary" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Total Reviews Logged') }}</div>
                <div class="kpi-val text-primary">{{ $totalReviews }}</div>
                <small class="text-muted">{{ __('Customer experience submissions') }}</small>
            </div>
        </div>

        {{-- ══ FILTER & ACTIONS ══ --}}
        <div class="report-filter-card">
            <form action="{{ route('crm.feedback.index') }}" method="GET">
                <div class="form-row align-items-end">
                    <div class="col-lg-4 col-md-5 col-sm-6 mb-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Filter by Rating') }}</label>
                        <select class="form-control select2" name="rating">
                            <option value="all">{{ __('All Star Ratings') }}</option>
                            <option value="5" {{ request('rating') == '5' ? 'selected' : '' }}>⭐⭐⭐⭐⭐ 5 Stars (Promoter)</option>
                            <option value="4" {{ request('rating') == '4' ? 'selected' : '' }}>⭐⭐⭐⭐ 4 Stars (Promoter)</option>
                            <option value="3" {{ request('rating') == '3' ? 'selected' : '' }}>⭐⭐⭐ 3 Stars (Passive)</option>
                            <option value="2" {{ request('rating') == '2' ? 'selected' : '' }}>⭐⭐ 2 Stars (Detractor)</option>
                            <option value="1" {{ request('rating') == '1' ? 'selected' : '' }}>⭐ 1 Star (Detractor)</option>
                        </select>
                    </div>

                    <div class="col-lg-8 col-md-7 col-12 mb-3">
                        <div class="d-flex align-items-center gap-1">
                            <button type="submit" class="btn btn-primary btn-sm flex-grow-1 font-weight-bold" style="height: 38px;">
                                <i class="fa fa-sliders mr-1"></i> {{ __('Filter') }}
                            </button>
                            <a href="{{ route('crm.feedback.index') }}" class="btn btn-light border btn-sm flex-grow-1 font-weight-bold" style="height: 38px; display:flex; align-items:center; justify-content:center;">
                                <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                            </a>
                            <button type="button" class="btn btn-success btn-sm flex-grow-1 font-weight-bold" style="height: 38px;" data-toggle="modal" data-target="#createFeedbackModal">
                                <i class="feather icon-plus mr-1"></i> {{ __('Log Customer Review') }}
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- ══ FEEDBACK TABLE ══ --}}
        <div class="report-table-card">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-light">
                <h5 class="m-0 font-weight-bold text-dark">
                    <i class="feather icon-star mr-1 text-warning"></i> {{ __('Customer Satisfaction & Reviews Log') }}
                </h5>
                <span class="badge badge-light border text-muted">{{ $feedbacks->total() }} {{ __('Reviews') }}</span>
            </div>

            <div class="table-responsive">
                <table class="table report-table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 45px; text-align: center;">#</th>
                            <th>{{ __('Customer') }}</th>
                            <th>{{ __('Rating') }}</th>
                            <th>{{ __('NPS Category') }}</th>
                            <th>{{ __('Comments & Feedback') }}</th>
                            <th>{{ __('Attending Staff') }}</th>
                            <th>{{ __('Date') }}</th>
                            <th style="text-align: center;">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($feedbacks as $index => $fb)
                            <tr>
                                <td style="text-align: center; color: #64748b; font-weight: 600;">{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $fb->customer?->name ?: 'Walk-in Client' }}</strong>
                                    @if($fb->customer?->phone)
                                        <br><small class="text-muted">{{ $fb->customer->phone }}</small>
                                    @endif
                                </td>
                                <td>
                                    <div class="star-rating">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fa {{ $i <= $fb->rating ? 'fa-star' : 'fa-star-o' }}"></i>
                                        @endfor
                                    </div>
                                </td>
                                <td>
                                    <span class="badge {{ $fb->nps_category == 'Promoter' ? 'badge-success' : ($fb->nps_category == 'Passive' ? 'badge-warning' : 'badge-danger') }} px-2 py-1">
                                        {{ $fb->nps_category }}
                                    </span>
                                </td>
                                <td>
                                    @if($fb->comments)
                                        <span>"{{ $fb->comments }}"</span>
                                    @else
                                        <span class="text-muted">No text comments provided</span>
                                    @endif
                                </td>
                                <td>{{ $fb->staff?->name ?: 'Self Service' }}</td>
                                <td>{{ $fb->created_at->format('d M, Y') }}</td>
                                <td style="text-align: center;">
                                    <form action="{{ route('crm.feedback.destroy', $fb->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this review?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="feather icon-trash-2"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="feather icon-star fa-3x mb-3 d-block text-slate-400"></i>
                                    <h6>{{ __('No feedback recorded yet.') }}</h6>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top">
                {{ $feedbacks->links() }}
            </div>
        </div>

    </div>
</div>

{{-- CREATE FEEDBACK MODAL --}}
<div class="modal fade" id="createFeedbackModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="{{ route('crm.feedback.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold">{{ __('Log Customer Feedback') }}</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-2">
                        <label class="font-weight-bold small">{{ __('Customer *') }}</label>
                        <select name="customer_id" class="form-control select2" required>
                            <option value="">{{ __('Select Customer') }}</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->phone }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Satisfaction Rating *') }}</label>
                            <select name="rating" class="form-control" required>
                                <option value="5" selected>⭐⭐⭐⭐⭐ 5 - Excellent (Promoter)</option>
                                <option value="4">⭐⭐⭐⭐ 4 - Good (Promoter)</option>
                                <option value="3">⭐⭐⭐ 3 - Average (Passive)</option>
                                <option value="2">⭐⭐ 2 - Poor (Detractor)</option>
                                <option value="1">⭐ 1 - Terrible (Detractor)</option>
                            </select>
                        </div>
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Attending Staff') }}</label>
                            <select name="staff_id" class="form-control">
                                <option value="">{{ __('Select Staff / Agent') }}</option>
                                @foreach($staffMembers as $sm)
                                    <option value="{{ $sm->id }}">{{ $sm->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group mb-2">
                        <label class="font-weight-bold small">{{ __('Customer Comments / Review') }}</label>
                        <textarea name="comments" class="form-control" rows="3" placeholder="Customer experience feedback on product quality, checkout speed, staff behavior..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary font-weight-bold">{{ __('Save Feedback') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

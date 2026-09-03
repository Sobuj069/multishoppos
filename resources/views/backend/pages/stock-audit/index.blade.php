@extends('backend.layouts.master')
@section('page-title', __('Stock Audit History'))

@push('css')
<style>
    .audit-index-wrapper {
        max-width: 1440px;
        margin: 0 auto;
        padding: 10px 0 40px 0;
    }
    .pos-modern-card {
        background: #ffffff;
        border-radius: 12px;
        border: 1.5px solid #94a3b8;
        box-shadow: 0 4px 16px -2px rgba(15, 23, 42, 0.06);
        margin-bottom: 20px;
        overflow: hidden;
        transition: all 0.2s ease;
    }
    .dark-theme .pos-modern-card {
        background: #130f2e !important;
        border-color: #334155 !important;
    }
    .pos-modern-card-header {
        padding: 14px 20px;
        background: #f1f5f9;
        border-bottom: 1.5px solid #94a3b8;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }
    .dark-theme .pos-modern-card-header {
        background: #171338 !important;
        border-bottom-color: #334155 !important;
    }
    .audit-table {
        border-collapse: collapse !important;
        width: 100% !important;
        border: 1.5px solid #64748b !important;
    }
    .audit-table thead th {
        background: #0f172a !important;
        color: #ffffff !important;
        font-weight: 800 !important;
        font-size: 12px !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
        border: 1px solid #334155 !important;
        padding: 12px 10px !important;
        vertical-align: middle !important;
        text-align: center;
    }
    .audit-table tbody td {
        border: 1px solid #cbd5e1 !important;
        vertical-align: middle !important;
        padding: 9px 8px !important;
        font-size: 13px !important;
    }
    .dark-theme .audit-table tbody td {
        border: 1px solid #334155 !important;
        color: #e2e8f0 !important;
    }
    .audit-table tbody tr:hover {
        background-color: #f8fafc;
    }
    .dark-theme .audit-table tbody tr:hover {
        background-color: #1e293b;
    }
</style>
@endpush

@section('content')
<div class="audit-index-wrapper">

    <!-- Header Section Card -->
    <div class="pos-modern-card">
        <div class="pos-modern-card-header">
            <div class="d-flex align-items-center gap-2">
                <span class="d-inline-flex align-items-center justify-content-center text-white" style="width: 34px; height: 34px; border-radius: 8px; background: #0f172a;">
                    <i class="feather icon-clipboard"></i>
                </span>
                <div>
                    <h5 class="mb-0 font-weight-bold text-dark">{{ __('Stock Audit History (স্টক অডিট হিস্টোরি)') }}</h5>
                    <small class="text-muted font-weight-bold">{{ __('View and track all completed stock audit records') }}</small>
                </div>
            </div>

            <a href="{{ route('stock-audit.create') }}" class="btn font-weight-bold text-white px-3 py-2" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 8px; font-size: 13.5px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);">
                <i class="feather icon-plus-circle mr-1"></i>
                {{ __('Start New Stock Audit') }}
            </a>
        </div>

        <!-- Filter Form -->
        <div class="p-3 border-bottom" style="background: #f8fafc; border-bottom: 1.5px solid #cbd5e1 !important;">
            <form method="GET" action="{{ route('stock-audit.index') }}" class="row align-items-end">
                <div class="col-md-3 col-sm-6 mb-2 mb-md-0">
                    <label class="font-weight-bold text-dark mb-1" style="font-size: 12px;">{{ __('Audit No') }}</label>
                    <input type="text" name="audit_no" value="{{ request('audit_no') }}" placeholder="SA-00001" class="form-control form-control-sm font-weight-bold" style="border: 1.5px solid #94a3b8; border-radius: 6px;">
                </div>

                <div class="col-md-3 col-sm-6 mb-2 mb-md-0">
                    <label class="font-weight-bold text-dark mb-1" style="font-size: 12px;">{{ __('Start Date') }}</label>
                    <input type="date" name="startDate" value="{{ request('startDate') }}" class="form-control form-control-sm font-weight-bold" style="border: 1.5px solid #94a3b8; border-radius: 6px;">
                </div>

                <div class="col-md-3 col-sm-6 mb-2 mb-md-0">
                    <label class="font-weight-bold text-dark mb-1" style="font-size: 12px;">{{ __('End Date') }}</label>
                    <input type="date" name="endDate" value="{{ request('endDate') }}" class="form-control form-control-sm font-weight-bold" style="border: 1.5px solid #94a3b8; border-radius: 6px;">
                </div>

                <div class="col-md-3 col-sm-6 d-flex align-items-center gap-2">
                    <button type="submit" class="btn btn-sm btn-dark font-weight-bold px-3 py-1 flex-grow-1" style="border-radius: 6px; height: 32px; background: #0f172a;">
                        <i class="feather icon-filter mr-1"></i> {{ __('Filter') }}
                    </button>
                    <a href="{{ route('stock-audit.index') }}" class="btn btn-sm btn-outline-secondary font-weight-bold px-3 py-1" style="border-radius: 6px; height: 32px;">
                        {{ __('Reset') }}
                    </a>
                </div>
            </form>
        </div>

        <!-- Audits List Table -->
        <div class="p-3">
            <div class="table-responsive">
                <table class="table audit-table text-center">
                    <thead>
                        <tr>
                            <th width="4%">#</th>
                            <th width="12%">{{ __('Audit No') }}</th>
                            <th width="12%">{{ __('Date') }}</th>
                            <th width="14%">{{ __('Branch') }}</th>
                            <th width="14%">{{ __('Auditor') }}</th>
                            <th width="10%">{{ __('Total Items') }}</th>
                            <th width="10%">{{ __('Matched') }}</th>
                            <th width="10%">{{ __('Discrepancy') }}</th>
                            <th width="10%">{{ __('Total Deficit') }}</th>
                            <th width="8%">{{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($audits as $key => $audit)
                        <tr>
                            <td><strong>{{ $audits->firstItem() + $key }}</strong></td>
                            <td>
                                <a href="{{ route('stock-audit.show', $audit->id) }}" class="font-weight-bold" style="color: #059669;">
                                    {{ $audit->audit_no }}
                                </a>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($audit->date)->format('d M, Y') }}</td>
                            <td><strong>{{ $audit->branch->name ?? 'Main Branch' }}</strong></td>
                            <td>{{ $audit->auditor->name ?? 'N/A' }}</td>
                            <td><strong>{{ $audit->total_items }}</strong></td>
                            <td>
                                <span class="badge badge-success px-2 py-1 font-weight-bold" style="font-size: 11px;">
                                    {{ $audit->matched_items }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $audit->discrepancy_items > 0 ? 'badge-danger' : 'badge-light border' }} px-2 py-1 font-weight-bold" style="font-size: 11px;">
                                    {{ $audit->discrepancy_items }}
                                </span>
                            </td>
                            <td class="font-weight-bold text-danger">
                                {{ number_format($audit->total_deficit_qty, 2) }}
                            </td>
                            <td>
                                <div class="d-flex align-items-center justify-content-center gap-1">
                                    <a href="{{ route('stock-audit.show', $audit->id) }}" class="btn btn-sm btn-outline-dark p-1" title="{{ __('View Details') }}" style="border-radius: 6px; width: 28px; height: 28px;">
                                        <i class="feather icon-eye"></i>
                                    </a>
                                    <a href="{{ route('stock-audit.print', $audit->id) }}" target="_blank" class="btn btn-sm btn-outline-success p-1" title="{{ __('Print Report') }}" style="border-radius: 6px; width: 28px; height: 28px;">
                                        <i class="feather icon-printer"></i>
                                    </a>
                                    <form action="{{ route('stock-audit.destroy', $audit->id) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure you want to delete this stock audit record?') }}');" style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger p-1" title="{{ __('Delete') }}" style="border-radius: 6px; width: 28px; height: 28px;">
                                            <i class="feather icon-trash-2"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="py-4 text-center text-muted font-weight-bold">
                                <i class="feather icon-inbox mr-1"></i> {{ __('No stock audit records found.') }}
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($audits->hasPages())
            <div class="mt-3">
                {{ $audits->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

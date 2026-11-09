<div class="report-export-btn-group d-print-none" role="group" aria-label="Export Report Data">
    <button type="button" class="report-export-btn report-export-csv" onclick="exportReportTable('csv', this)" title="{{ __('Download as CSV') }}">
        <i class="fa fa-file-text-o"></i> CSV
    </button>
    <button type="button" class="report-export-btn report-export-excel" onclick="exportReportTable('excel', this)" title="{{ __('Download as Excel') }}">
        <i class="fa fa-file-excel-o"></i> Excel
    </button>
    <button type="button" class="report-export-btn report-export-pdf" onclick="exportReportTable('pdf', this)" title="{{ __('Print / Save PDF') }}">
        <i class="fa fa-file-pdf-o"></i> PDF
    </button>
</div>
@once
    @include('backend.layouts.includes.report-export-scripts')
@endonce
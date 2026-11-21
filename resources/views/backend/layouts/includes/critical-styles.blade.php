<style>
    /* Critical CSS to prevent Select2 FOUC (Flash of Unstyled Content) */
    select.select2, 
    .select2-container {
        visibility: hidden !important;
    }
    
    .select2-container.select2-container--default, 
    .select2-container.select2-container--open, 
    .select2-container.select2-container--focus,
    .select2-container--enabled {
        visibility: visible !important;
    }

    /* =========================================================
       SYSTEM-WIDE MODERN DESIGN SYSTEM & HIGH-CONTRAST BORDERS
       ========================================================= */

    /* 1. Global Tables & DataTables - Crisp High-Contrast Excel Spreadsheet Matrix Grid */
    body:not(.dark-theme) table.table,
    body:not(.dark-theme) .table-bordered,
    body:not(.dark-theme) .table-hover,
    body:not(.dark-theme) .table-striped,
    body:not(.dark-theme) .pos-table,
    body:not(.dark-theme) .return-table,
    body:not(.dark-theme) .modern-table,
    body:not(.dark-theme) .purchase-table,
    body:not(.dark-theme) .report-table,
    body:not(.dark-theme) .excel-matrix-table,
    body:not(.dark-theme) table.dataTable,
    body:not(.dark-theme) .dataTable-table,
    body:not(.dark-theme) .inv-master-table {
        border: 1px solid #cbd5e1 !important;
        border-collapse: collapse !important;
        background: #ffffff !important;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
        font-size: 12.5px !important;
        margin-bottom: 0 !important;
    }

    /* Table Headers - Modern Dark Slate Excel Matrix Header with Crisp White Text */
    table thead th,
    table thead td,
    table.table thead th,
    table.table thead td,
    .table thead th,
    .table thead td,
    .table-bordered thead th,
    .table-bordered thead td,
    .table-bordered th,
    .pos-table thead th,
    .return-table thead th,
    .modern-table thead th,
    .purchase-table thead th,
    table.dataTable thead th,
    table.dataTable thead td,
    .dataTable-table thead th,
    .report-table thead th,
    .excel-matrix-table thead th,
    .header_bg,
    .header_bg th,
    .header_bg td,
    tr.header_bg th,
    tr.header_bg td,
    .header_style_left,
    .table_header_style_left,
    .header_style_right,
    thead th,
    thead td {
        background: #1e293b !important;
        background-color: #1e293b !important;
        color: #f8fafc !important;
        font-weight: 700 !important;
        font-size: 11.5px !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
        border: 1px solid #334155 !important;
        padding: 9px 8px !important;
        vertical-align: middle !important;
        text-align: center;
        white-space: nowrap;
    }

    /* Enforce pure white text for all text and icons inside table headers */
    table thead th *,
    table thead td *,
    table.table thead th *,
    .table thead th *,
    .pos-table thead th *,
    .header_bg *,
    .header_style_left *,
    .header_style_right * {
        color: #f8fafc !important;
    }

    /* Table Body Cells - Clean Crisp 1px Excel Grid Lines (Light Theme Only) */
    body:not(.dark-theme) table.table tbody td,
    body:not(.dark-theme) table.table tbody th,
    body:not(.dark-theme) .table-bordered tbody td,
    body:not(.dark-theme) .table-bordered td,
    body:not(.dark-theme) .pos-table tbody td,
    body:not(.dark-theme) .return-table tbody td,
    body:not(.dark-theme) .modern-table tbody td,
    body:not(.dark-theme) .purchase-table tbody td,
    body:not(.dark-theme) .report-table tbody td,
    body:not(.dark-theme) .excel-matrix-table tbody td,
    body:not(.dark-theme) table.dataTable tbody td,
    body:not(.dark-theme) .dataTable-table tbody td,
    body:not(.dark-theme) .inv-master-table tbody td,
    body:not(.dark-theme) .table_data_style,
    body:not(.dark-theme) .table_data_style_left,
    body:not(.dark-theme) .table_data_style_right {
        border: 1px solid #e2e8f0 !important;
        vertical-align: middle !important;
        padding: 7px 9px !important;
        font-size: 12.5px !important;
        color: #1e293b !important;
        font-weight: 500 !important;
        font-variant-numeric: tabular-nums !important;
        background: #ffffff;
    }

    /* Row Striping & Soft Warm Light Orange Hover (Light Theme Only) */
    body:not(.dark-theme) .table-striped tbody tr:nth-of-type(odd) td,
    body:not(.dark-theme) table.table tbody tr:nth-of-type(odd) td,
    body:not(.dark-theme) .inv-master-table tbody tr:nth-of-type(odd) td {
        background-color: #ffffff !important;
    }
    body:not(.dark-theme) .table-striped tbody tr:nth-of-type(even) td,
    body:not(.dark-theme) table.table tbody tr:nth-of-type(even) td,
    body:not(.dark-theme) .inv-master-table tbody tr:nth-of-type(even) td {
        background-color: #fcfcfd !important;
    }
    body:not(.dark-theme) table.table tbody tr:hover td,
    body:not(.dark-theme) .table-hover tbody tr:hover td,
    body:not(.dark-theme) .table-striped tbody tr:hover td,
    body:not(.dark-theme) .table-bordered tbody tr:hover td,
    body:not(.dark-theme) .excel-matrix-table tbody tr:hover td,
    body:not(.dark-theme) table.dataTable tbody tr:hover td,
    body:not(.dark-theme) .inv-master-table tbody tr:hover td {
        background-color: #fff7ed !important; /* Soft Light Orange Hover */
    }

    /* Table Footer (tfoot) - Clean Professional Excel Total Row (Light Theme Only) */
    body:not(.dark-theme) table tfoot,
    body:not(.dark-theme) table.dataTable tfoot,
    body:not(.dark-theme) .table-bordered tfoot,
    body:not(.dark-theme) .table tfoot,
    body:not(.dark-theme) .tfoot_style,
    body:not(.dark-theme) .footer_style,
    body:not(.dark-theme) tfoot.header_bg,
    body:not(.dark-theme) tfoot .header_bg {
        background: #f8fafc !important;
        background-color: #f8fafc !important;
        border-top: 2px solid #64748b !important;
        border-bottom: 3px double #334155 !important;
    }

    body:not(.dark-theme) table tfoot tr,
    body:not(.dark-theme) table.dataTable tfoot tr,
    body:not(.dark-theme) .table-bordered tfoot tr,
    body:not(.dark-theme) .table tfoot tr,
    body:not(.dark-theme) .table-footer-row,
    body:not(.dark-theme) tfoot tr.header_bg {
        background: #f8fafc !important;
        background-color: #f8fafc !important;
    }

    body:not(.dark-theme) table tfoot td,
    body:not(.dark-theme) table tfoot th,
    body:not(.dark-theme) table.dataTable tfoot td,
    body:not(.dark-theme) table.dataTable tfoot th,
    body:not(.dark-theme) .table-bordered tfoot td,
    body:not(.dark-theme) .table-bordered tfoot th,
    body:not(.dark-theme) .table tfoot td,
    body:not(.dark-theme) .table tfoot th,
    body:not(.dark-theme) .table-footer-row td,
    body:not(.dark-theme) .table-footer-row th,
    body:not(.dark-theme) tfoot tr.header_bg td,
    body:not(.dark-theme) tfoot tr.header_bg th {
        background: #f8fafc !important;
        background-color: #f8fafc !important;
        color: #0f172a !important;
        font-size: 12.5px !important;
        font-weight: 800 !important;
        border-top: 2px solid #64748b !important;
        border-bottom: 3px double #334155 !important;
        border-left: 1px solid #cbd5e1 !important;
        border-right: 1px solid #cbd5e1 !important;
        vertical-align: middle !important;
        padding: 8px 9px !important;
        font-variant-numeric: tabular-nums !important;
    }

    body:not(.dark-theme) table tfoot td strong,
    body:not(.dark-theme) table tfoot th strong,
    body:not(.dark-theme) table.dataTable tfoot td strong,
    body:not(.dark-theme) table.dataTable tfoot th strong,
    body:not(.dark-theme) .table-bordered tfoot td strong,
    body:not(.dark-theme) .table-bordered tfoot th strong,
    body:not(.dark-theme) .table tfoot td strong,
    body:not(.dark-theme) .table tfoot th strong,
    body:not(.dark-theme) tfoot tr.header_bg td strong,
    body:not(.dark-theme) .total-val {
        color: #0f172a !important;
        font-weight: 800 !important;
        font-size: 13px !important;
    }

    body:not(.dark-theme) table tfoot td.text-white,
    body:not(.dark-theme) table tfoot th.text-white,
    body:not(.dark-theme) table.dataTable tfoot td.text-white,
    body:not(.dark-theme) table.dataTable tfoot th.text-white,
    body:not(.dark-theme) .table tfoot td.text-white,
    body:not(.dark-theme) .table tfoot th.text-white {
        color: #0f172a !important;
    }

    body:not(.dark-theme) table tfoot td .text-warning,
    body:not(.dark-theme) table.dataTable tfoot td .text-warning,
    body:not(.dark-theme) table tfoot td.text-warning {
        color: #ea580c !important;
    }

    /* =========================================================
       COMPREHENSIVE ZERO-LEAK DARK THEME TABLE SYSTEM
       ========================================================= */
    .dark-theme table,
    .dark-theme table.table,
    .dark-theme .table-bordered,
    .dark-theme .table-hover,
    .dark-theme .table-striped,
    .dark-theme .pos-table,
    .dark-theme .return-table,
    .dark-theme .modern-table,
    .dark-theme .purchase-table,
    .dark-theme .report-table,
    .dark-theme .excel-matrix-table,
    .dark-theme table.dataTable,
    .dark-theme .dataTable-table,
    .dark-theme .inv-master-table,
    body.dark-theme table,
    body.dark-theme table.table,
    body.dark-theme .table-bordered,
    body.dark-theme .table-hover,
    body.dark-theme .table-striped,
    body.dark-theme .pos-table,
    body.dark-theme .return-table,
    body.dark-theme .modern-table,
    body.dark-theme .purchase-table,
    body.dark-theme .report-table,
    body.dark-theme .excel-matrix-table,
    body.dark-theme table.dataTable,
    body.dark-theme .dataTable-table,
    body.dark-theme .inv-master-table,
    html.dark-theme table,
    html.dark-theme table.table {
        border-color: #334155 !important;
        background: #181438 !important;
        background-color: #181438 !important;
        color: #f1f5f9 !important;
    }

    /* All tbody, tr, td, th in dark theme */
    .dark-theme table tbody,
    .dark-theme table.table tbody,
    .dark-theme table tbody tr,
    .dark-theme table.table tbody tr,
    .dark-theme .table-striped tbody tr,
    .dark-theme .inv-master-table tbody tr,
    body.dark-theme table tbody,
    body.dark-theme table.table tbody,
    body.dark-theme table tbody tr,
    body.dark-theme table.table tbody tr,
    body.dark-theme .table-striped tbody tr,
    body.dark-theme .inv-master-table tbody tr {
        background: #181438 !important;
        background-color: #181438 !important;
        border-color: #334155 !important;
        color: #f1f5f9 !important;
    }

    .dark-theme table tbody td,
    .dark-theme table tbody th,
    .dark-theme table.table tbody td,
    .dark-theme table.table tbody th,
    .dark-theme .table-bordered tbody td,
    .dark-theme .table-bordered tbody th,
    .dark-theme .pos-table tbody td,
    .dark-theme .return-table tbody td,
    .dark-theme .modern-table tbody td,
    .dark-theme .purchase-table tbody td,
    .dark-theme .report-table tbody td,
    .dark-theme .excel-matrix-table tbody td,
    .dark-theme table.dataTable tbody td,
    .dark-theme .dataTable-table tbody td,
    .dark-theme .inv-master-table tbody td,
    .dark-theme .table_data_style,
    .dark-theme .table_data_style_left,
    .dark-theme .table_data_style_right,
    body.dark-theme table tbody td,
    body.dark-theme table tbody th,
    body.dark-theme table.table tbody td,
    body.dark-theme table.table tbody th,
    body.dark-theme .table-bordered tbody td,
    body.dark-theme .table-bordered tbody th,
    body.dark-theme .pos-table tbody td,
    body.dark-theme .return-table tbody td,
    body.dark-theme .modern-table tbody td,
    body.dark-theme .purchase-table tbody td,
    body.dark-theme .report-table tbody td,
    body.dark-theme .excel-matrix-table tbody td,
    body.dark-theme table.dataTable tbody td,
    body.dark-theme .dataTable-table tbody td,
    body.dark-theme .inv-master-table tbody td,
    body.dark-theme .table_data_style,
    body.dark-theme .table_data_style_left,
    body.dark-theme .table_data_style_right {
        border: 1px solid #334155 !important;
        color: #f1f5f9 !important;
        background: #181438 !important;
        background-color: #181438 !important;
    }

    /* Odd Rows (Primary Dark Tone) - Completely overrides any odd row styling */
    .dark-theme table tbody tr:nth-of-type(odd) td,
    .dark-theme table.table tbody tr:nth-of-type(odd) td,
    .dark-theme .table-striped tbody tr:nth-of-type(odd) td,
    .dark-theme table.dataTable tbody tr:nth-of-type(odd) td,
    .dark-theme .inv-master-table tbody tr:nth-of-type(odd) td,
    .dark-theme table tbody tr:nth-child(odd) td,
    .dark-theme table.table tbody tr:nth-child(odd) td,
    .dark-theme .table-striped tbody tr:nth-child(odd) td,
    .dark-theme table.dataTable tbody tr:nth-child(odd) td,
    .dark-theme .inv-master-table tbody tr:nth-child(odd) td,
    body.dark-theme table tbody tr:nth-of-type(odd) td,
    body.dark-theme table.table tbody tr:nth-of-type(odd) td,
    body.dark-theme .table-striped tbody tr:nth-of-type(odd) td,
    body.dark-theme table.dataTable tbody tr:nth-of-type(odd) td,
    body.dark-theme .inv-master-table tbody tr:nth-of-type(odd) td,
    body.dark-theme table tbody tr:nth-child(odd) td,
    body.dark-theme table.table tbody tr:nth-child(odd) td,
    body.dark-theme .table-striped tbody tr:nth-child(odd) td,
    body.dark-theme table.dataTable tbody tr:nth-child(odd) td,
    body.dark-theme .inv-master-table tbody tr:nth-child(odd) td {
        background: #181438 !important;
        background-color: #181438 !important;
        color: #f1f5f9 !important;
    }

    /* Even Rows (Subtle deep contrast tone) */
    .dark-theme table tbody tr:nth-of-type(even) td,
    .dark-theme table.table tbody tr:nth-of-type(even) td,
    .dark-theme .table-striped tbody tr:nth-of-type(even) td,
    .dark-theme table.dataTable tbody tr:nth-of-type(even) td,
    .dark-theme .inv-master-table tbody tr:nth-of-type(even) td,
    .dark-theme table tbody tr:nth-child(even) td,
    .dark-theme table.table tbody tr:nth-child(even) td,
    .dark-theme .table-striped tbody tr:nth-child(even) td,
    .dark-theme table.dataTable tbody tr:nth-child(even) td,
    .dark-theme .inv-master-table tbody tr:nth-child(even) td,
    body.dark-theme table tbody tr:nth-of-type(even) td,
    body.dark-theme table.table tbody tr:nth-of-type(even) td,
    body.dark-theme .table-striped tbody tr:nth-of-type(even) td,
    body.dark-theme table.dataTable tbody tr:nth-of-type(even) td,
    body.dark-theme .inv-master-table tbody tr:nth-of-type(even) td,
    body.dark-theme table tbody tr:nth-child(even) td,
    body.dark-theme table.table tbody tr:nth-child(even) td,
    body.dark-theme .table-striped tbody tr:nth-child(even) td,
    body.dark-theme table.dataTable tbody tr:nth-child(even) td,
    body.dark-theme .inv-master-table tbody tr:nth-child(even) td {
        background: #1d1944 !important;
        background-color: #1d1944 !important;
        color: #f1f5f9 !important;
    }

    /* Explicit DataTables Class Overrides (.odd, .even, .sorting_1) */
    .dark-theme table.dataTable tbody tr.odd,
    .dark-theme table.dataTable tbody tr.even,
    .dark-theme table.dataTable tbody tr.odd td,
    .dark-theme table.dataTable tbody tr.even td,
    .dark-theme table.dataTable tbody tr.odd > td,
    .dark-theme table.dataTable tbody tr.even > td,
    .dark-theme table.dataTable tbody tr.odd > .sorting_1,
    .dark-theme table.dataTable tbody tr.even > .sorting_1,
    body.dark-theme table.dataTable tbody tr.odd,
    body.dark-theme table.dataTable tbody tr.even,
    body.dark-theme table.dataTable tbody tr.odd td,
    body.dark-theme table.dataTable tbody tr.even td,
    body.dark-theme table.dataTable tbody tr.odd > td,
    body.dark-theme table.dataTable tbody tr.even > td,
    body.dark-theme table.dataTable tbody tr.odd > .sorting_1,
    body.dark-theme table.dataTable tbody tr.even > .sorting_1 {
        background: #181438 !important;
        background-color: #181438 !important;
        color: #f1f5f9 !important;
    }

    /* Hover state in dark mode */
    .dark-theme table tbody tr:hover td,
    .dark-theme table.table tbody tr:hover td,
    .dark-theme .table-striped tbody tr:hover td,
    .dark-theme .table-hover tbody tr:hover td,
    .dark-theme .table-bordered tbody tr:hover td,
    .dark-theme table.dataTable tbody tr:hover td,
    .dark-theme .inv-master-table tbody tr:hover td,
    body.dark-theme table tbody tr:hover td,
    body.dark-theme table.table tbody tr:hover td,
    body.dark-theme .table-striped tbody tr:hover td,
    body.dark-theme .table-hover tbody tr:hover td,
    body.dark-theme .table-bordered tbody tr:hover td,
    body.dark-theme table.dataTable tbody tr:hover td,
    body.dark-theme .inv-master-table tbody tr:hover td {
        background: #272259 !important;
        background-color: #272259 !important;
        color: #ffffff !important;
    }

    /* Dark Theme Table Footer */
    .dark-theme table tfoot,
    .dark-theme table tfoot tr,
    .dark-theme table tfoot td,
    .dark-theme table tfoot th,
    .dark-theme table.dataTable tfoot td,
    .dark-theme table.dataTable tfoot th,
    .dark-theme .inv-footer-row td,
    body.dark-theme table tfoot,
    body.dark-theme table tfoot tr,
    body.dark-theme table tfoot td,
    body.dark-theme table tfoot th,
    body.dark-theme table.dataTable tfoot td,
    body.dark-theme table.dataTable tfoot th,
    body.dark-theme .inv-footer-row td {
        background: #100d26 !important;
        background-color: #100d26 !important;
        color: #ffffff !important;
        border-top: 2px solid #475569 !important;
        border-bottom: 3px double #94a3b8 !important;
        border-color: #334155 !important;
    }

    /* =========================================================
       UNIVERSAL ZERO-WHITE DARK THEME ENGINE (ALL PAGES & COMPONENTS)
       ========================================================= */

    /* 1. Global Cards, Panels, KPI Bento Cards, and Containers */
    .dark-theme .card,
    .dark-theme .card-body,
    .dark-theme .card-footer,
    .dark-theme .pos-modern-card,
    .dark-theme .pos-modern-card-body,
    .dark-theme .summary-card,
    .dark-theme .modern-card,
    .dark-theme .card_style,
    .dark-theme .card_top,
    .dark-theme .kpi-card,
    .dark-theme .kpi-grid > div,
    .dark-theme .kpi-bento-card,
    .dark-theme .kpi-stat-box,
    .dark-theme .bank-kpi-card,
    .dark-theme .inv-kpi-card,
    .dark-theme .stat-card-box,
    .dark-theme .stat-box-item,
    .dark-theme .stat-card,
    .dark-theme .scan-search-card,
    .dark-theme .perm-cat-card,
    .dark-theme .feat-toggle-card,
    .dark-theme .cfg-block,
    .dark-theme .cfg-card,
    .dark-theme .role-card,
    .dark-theme .report-filter-card,
    .dark-theme .report-table-card,
    .dark-theme .filter-card,
    .dark-theme .filter-bento-strip,
    .dark-theme .table-card,
    .dark-theme .inv-table-card,
    .dark-theme .inv-filter-card,
    body.dark-theme .card,
    body.dark-theme .card-body,
    body.dark-theme .card-footer,
    body.dark-theme .pos-modern-card,
    body.dark-theme .pos-modern-card-body,
    body.dark-theme .summary-card,
    body.dark-theme .modern-card,
    body.dark-theme .card_style,
    body.dark-theme .card_top,
    body.dark-theme .kpi-card,
    body.dark-theme .kpi-grid > div,
    body.dark-theme .kpi-bento-card,
    body.dark-theme .kpi-stat-box,
    body.dark-theme .bank-kpi-card,
    body.dark-theme .inv-kpi-card,
    body.dark-theme .stat-card-box,
    body.dark-theme .stat-box-item,
    body.dark-theme .stat-card,
    body.dark-theme .scan-search-card,
    body.dark-theme .perm-cat-card,
    body.dark-theme .feat-toggle-card,
    body.dark-theme .cfg-block,
    body.dark-theme .cfg-card,
    body.dark-theme .role-card,
    body.dark-theme .report-filter-card,
    body.dark-theme .report-table-card,
    body.dark-theme .filter-card,
    body.dark-theme .filter-bento-strip,
    body.dark-theme .table-card,
    body.dark-theme .inv-table-card,
    body.dark-theme .inv-filter-card,
    .dark-theme .shwapno-pos-wrapper,
    .dark-theme .shwapno-operation-bar,
    .dark-theme .shwapno-table-card,
    .dark-theme .shwapno-matrix-table-wrap,
    .dark-theme .shwapno-cart-bottom-strip,
    .dark-theme .shwapno-register-card,
    .dark-theme .shwapno-ledger-box,
    .dark-theme .pos-promo-wrap,
    .dark-theme #inline-checking-section,
    body.dark-theme .shwapno-pos-wrapper,
    body.dark-theme .shwapno-operation-bar,
    body.dark-theme .shwapno-table-card,
    body.dark-theme .shwapno-matrix-table-wrap,
    body.dark-theme .shwapno-cart-bottom-strip,
    body.dark-theme .shwapno-register-card,
    body.dark-theme .shwapno-ledger-box,
    body.dark-theme .pos-promo-wrap,
    body.dark-theme #inline-checking-section,
    html.dark-theme .card,
    html.dark-theme .kpi-card,
    html.dark-theme .report-filter-card,
    html.dark-theme .report-table-card {
        background: #181438 !important;
        background-color: #181438 !important;
        border-color: #334155 !important;
        color: #f1f5f9 !important;
    }

    /* POS Shwapno Suite Dark Enhancements */
    .dark-theme .shwapno-cart-table tbody td,
    body.dark-theme .shwapno-cart-table tbody td {
        background: #181438 !important;
        color: #f1f5f9 !important;
        border-color: #334155 !important;
    }
    .dark-theme .shwapno-cart-table tbody tr:nth-of-type(even) td,
    body.dark-theme .shwapno-cart-table tbody tr:nth-of-type(even) td {
        background: #1d1944 !important;
    }
    .dark-theme .shwapno-cart-table tbody tr:hover td,
    body.dark-theme .shwapno-cart-table tbody tr:hover td {
        background: #272259 !important;
        color: #ffffff !important;
    }
    .dark-theme .shwapno-cart-table tbody td input.form-control,
    body.dark-theme .shwapno-cart-table tbody td input.form-control {
        background: #130f2e !important;
        color: #ffffff !important;
        border-color: #334155 !important;
    }
    .dark-theme .shwapno-cart-bottom-strip,
    body.dark-theme .shwapno-cart-bottom-strip {
        background: #130f2e !important;
        border-top: 1px solid #334155 !important;
        color: #f1f5f9 !important;
    }
    .dark-theme .hotkey-pill,
    body.dark-theme .hotkey-pill {
        background: #1e1b4b !important;
        color: #cbd5e1 !important;
        border: 1px solid #334155 !important;
    }
    .dark-theme .hotkey-pill kbd,
    body.dark-theme .hotkey-pill kbd {
        background: #0f172a !important;
        color: #38bdf8 !important;
        border: 1px solid #475569 !important;
    }
    .dark-theme .shwapno-register-card,
    body.dark-theme .shwapno-register-card {
        background: #181438 !important;
        border-color: #334155 !important;
        color: #f1f5f9 !important;
    }
    .dark-theme .shwapno-ledger-box,
    body.dark-theme .shwapno-ledger-box {
        background: #130f2e !important;
        border-color: #334155 !important;
    }
    .dark-theme .shwapno-ledger-row,
    body.dark-theme .shwapno-ledger-row {
        color: #cbd5e1 !important;
        border-bottom: 1px dashed #334155 !important;
    }
    .dark-theme .shwapno-ledger-row .ledger-label,
    body.dark-theme .shwapno-ledger-row .ledger-label {
        color: #cbd5e1 !important;
    }
    .dark-theme .shwapno-ledger-row .ledger-value,
    body.dark-theme .shwapno-ledger-row .ledger-value {
        color: #f1f5f9 !important;
    }
    .dark-theme .shwapno-inline-input,
    body.dark-theme .shwapno-inline-input {
        background: #1e1b4b !important;
        border-color: #334155 !important;
        color: #ffffff !important;
    }
    .dark-theme .btn-quick-cash,
    body.dark-theme .btn-quick-cash {
        background: #1e1b4b !important;
        border-color: #334155 !important;
        color: #cbd5e1 !important;
    }
    .dark-theme .btn-quick-cash:hover,
    body.dark-theme .btn-quick-cash:hover {
        background: #272259 !important;
        color: #ffffff !important;
    }
    .dark-theme .btn-shwapno-tool,
    body.dark-theme .btn-shwapno-tool {
        background: #130f2e !important;
        border-color: #334155 !important;
        color: #cbd5e1 !important;
    }
    .dark-theme .btn-shwapno-tool:hover,
    body.dark-theme .btn-shwapno-tool:hover {
        background: #272259 !important;
        color: #ffffff !important;
    }
    .dark-theme .btn-shwapno-tool.hold_invoice_btn,
    body.dark-theme .btn-shwapno-tool.hold_invoice_btn {
        background: rgba(249, 115, 22, 0.15) !important;
        border-color: rgba(249, 115, 22, 0.4) !important;
        color: #fb923c !important;
    }
    .dark-theme .btn-shwapno-tool.hold_list_btn,
    body.dark-theme .btn-shwapno-tool.hold_list_btn {
        background: rgba(14, 165, 233, 0.15) !important;
        border-color: rgba(14, 165, 233, 0.4) !important;
        color: #38bdf8 !important;
    }
    .dark-theme .btn-shwapno-sub,
    body.dark-theme .btn-shwapno-sub {
        background: #1e1b4b !important;
        border-color: #334155 !important;
        color: #cbd5e1 !important;
    }
    .dark-theme .btn-shwapno-sub:hover,
    body.dark-theme .btn-shwapno-sub:hover {
        background: #272259 !important;
        color: #ffffff !important;
    }

    /* 2. Universal Dark Overrides for Bootstrap .bg-light, .bg-white, and Light Panels */
    .dark-theme .bg-light,
    .dark-theme .bg-light-primary,
    .dark-theme .bg-white,
    .dark-theme .card-header.bg-light,
    .dark-theme .card-header.bg-transparent,
    .dark-theme .card-footer.bg-light,
    .dark-theme div.bg-light,
    .dark-theme div.bg-white,
    .dark-theme header.bg-light,
    .dark-theme footer.bg-light,
    .dark-theme span.bg-white,
    body.dark-theme .bg-light,
    body.dark-theme .bg-light-primary,
    body.dark-theme .bg-white,
    body.dark-theme .card-header.bg-light,
    body.dark-theme .card-header.bg-transparent,
    body.dark-theme .card-footer.bg-light,
    body.dark-theme div.bg-light,
    body.dark-theme div.bg-white,
    body.dark-theme header.bg-light,
    body.dark-theme footer.bg-light,
    body.dark-theme span.bg-white,
    html.dark-theme .bg-light,
    html.dark-theme .bg-white {
        background: #130f2e !important;
        background-color: #130f2e !important;
        border-color: #334155 !important;
        color: #f1f5f9 !important;
    }

    /* 3. Universal Dark Borders (Neutral separators) */
    .dark-theme .border,
    .dark-theme .border-top,
    .dark-theme .border-bottom,
    .dark-theme .border-left,
    .dark-theme .border-right,
    body.dark-theme .border,
    body.dark-theme .border-top,
    body.dark-theme .border-bottom,
    body.dark-theme .border-left,
    body.dark-theme .border-right {
        border-color: #334155 !important;
    }
    /* Preserve intentional status borders */
    .dark-theme .border-primary, body.dark-theme .border-primary { border-color: #4f46e5 !important; }
    .dark-theme .border-success, body.dark-theme .border-success { border-color: #10b981 !important; }
    .dark-theme .border-warning, body.dark-theme .border-warning { border-color: #f59e0b !important; }
    .dark-theme .border-danger, body.dark-theme .border-danger { border-color: #ef4444 !important; }
    .dark-theme .border-info, body.dark-theme .border-info { border-color: #06b6d4 !important; }

    /* 4. Universal Dark Modals */
    .dark-theme .modal-content,
    body.dark-theme .modal-content {
        background-color: #181438 !important;
        border-color: #334155 !important;
        color: #f1f5f9 !important;
        box-shadow: 0 10px 40px rgba(0,0,0,0.6) !important;
    }
    .dark-theme .modal-header,
    .dark-theme .modal-footer,
    body.dark-theme .modal-header,
    body.dark-theme .modal-footer {
        background-color: #130f2e !important;
        border-color: #334155 !important;
        color: #f1f5f9 !important;
    }

    /* 5. Universal Dark Dropdowns */
    .dark-theme .dropdown-menu,
    body.dark-theme .dropdown-menu {
        background-color: #181438 !important;
        border-color: #334155 !important;
        color: #f1f5f9 !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5) !important;
    }
    .dark-theme .dropdown-item,
    body.dark-theme .dropdown-item {
        color: #cbd5e1 !important;
    }
    .dark-theme .dropdown-item:hover,
    .dark-theme .dropdown-item:focus,
    body.dark-theme .dropdown-item:hover,
    body.dark-theme .dropdown-item:focus {
        background-color: #272259 !important;
        color: #ffffff !important;
    }

    /* 6. Universal Dark Pagination */
    .dark-theme .page-link,
    body.dark-theme .page-link {
        background-color: #181438 !important;
        border-color: #334155 !important;
        color: #cbd5e1 !important;
    }
    .dark-theme .page-item.disabled .page-link,
    body.dark-theme .page-item.disabled .page-link {
        background-color: #0f172a !important;
        border-color: #334155 !important;
        color: #64748b !important;
    }
    .dark-theme .page-item.active .page-link,
    body.dark-theme .page-item.active .page-link {
        background: linear-gradient(135deg, #9e3602 0%, #872c00 100%) !important;
        background-color: #872c00 !important;
        border-color: #872c00 !important;
        color: #ffffff !important;
    }
    .dark-theme .page-link:hover,
    body.dark-theme .page-link:hover {
        background-color: #272259 !important;
        border-color: #ea580c !important;
        color: #ffffff !important;
    }

    /* 7. Universal Dark Buttons & Badges */
    .dark-theme .btn-light,
    body.dark-theme .btn-light {
        background-color: #130f2e !important;
        border-color: #334155 !important;
        color: #cbd5e1 !important;
    }
    .dark-theme .btn-light:hover,
    body.dark-theme .btn-light:hover {
        background-color: #272259 !important;
        border-color: #475569 !important;
        color: #ffffff !important;
    }
    .dark-theme .badge-light,
    .dark-theme .badge-secondary,
    body.dark-theme .badge-light,
    body.dark-theme .badge-secondary {
        background-color: #1e1b4b !important;
        color: #cbd5e1 !important;
        border-color: #334155 !important;
    }

    /* 8. Universal Dark Typography & Contrast */
    .dark-theme h1, .dark-theme h2, .dark-theme h3, .dark-theme h4, .dark-theme h5, .dark-theme h6,
    body.dark-theme h1, body.dark-theme h2, body.dark-theme h3, body.dark-theme h4, body.dark-theme h5, body.dark-theme h6 {
        color: #f8fafc;
    }
    .dark-theme .text-dark,
    body.dark-theme .text-dark,
    .dark-theme label,
    body.dark-theme label,
    .dark-theme table tbody td .text-dark,
    body.dark-theme table tbody td .text-dark {
        color: #f1f5f9 !important;
    }
    .dark-theme .text-muted,
    body.dark-theme .text-muted,
    .dark-theme small.text-muted,
    body.dark-theme small.text-muted,
    .dark-theme table tbody td .text-muted,
    body.dark-theme table tbody td .text-muted {
        color: #94a3b8 !important;
    }
    .dark-theme .input-group-text,
    body.dark-theme .input-group-text {
        background-color: #171338 !important;
        border-color: #475569 !important;
        color: #94a3b8 !important;
    }

    /* 2. Global Removal of Legacy Harsh Blue & Replacement with Modern Palette */
    .footerpos .footerpos_left,
    .footerpos_left {
        background: #0f172a !important;
        background-color: #0f172a !important;
        border: 1px solid #334155 !important;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2) !important;
    }

    .footerpos .footerpos_left div,
    .footerpos_left div {
        color: #ffffff !important;
    }

    .footerpos_right {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
        background-color: #059669 !important;
        border: 1px solid #047857 !important;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3) !important;
    }

    .footerpos_right div {
        color: #ffffff !important;
    }

    .bg-light-primary {
        background-color: #f1f5f9 !important;
        color: #0f172a !important;
        border: 1px solid #cbd5e1 !important;
    }

    /* 3. Global Card & Form Controls Darker Borders */
    .card,
    .pos-modern-card,
    .summary-card,
    .modern-card,
    .card_style,
    .card_top {
        border: 1.5px solid #94a3b8 !important;
        border-radius: 10px !important;
    }

    .card-header,
    .pos-modern-card-header,
    .modern-card-header {
        border-bottom: 1.5px solid #94a3b8 !important;
        background: #f1f5f9 !important;
    }

    .dark-theme .card-header,
    .dark-theme .pos-modern-card-header,
    .dark-theme .modern-card-header {
        border-bottom-color: #334155 !important;
        background: #171338 !important;
    }

    .form-control,
    .select2-container--default .select2-selection--single,
    .select2-container--default .select2-selection--multiple {
        border: 1.5px solid #94a3b8 !important;
        border-radius: 6px !important;
    }

    .form-control:focus {
        border-color: #0f172a !important;
        box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.15) !important;
    }

    .dark-theme .form-control {
        border-color: #475569 !important;
        background-color: #171338 !important;
        color: #ffffff !important;
    }

    /* =========================================================
       UNIVERSAL MOBILE RESPONSIVE ENGINE (ALL SCREENS & PAGES)
       ========================================================= */
    @media (max-width: 991px) {
        .contentbar {
            padding: 12px 10px !important;
        }
        .main-container,
        #containerbar {
            overflow-x: hidden;
            max-width: 100vw;
        }
        .rightbar {
            margin-left: 0 !important;
            width: 100% !important;
            min-width: 0 !important;
        }
    }

    @media (max-width: 768px) {
        /* General Body & Root */
        body {
            overflow-x: hidden;
            font-size: 13.5px;
        }
        
        .contentbar {
            padding: 10px 8px !important;
        }

        /* Topbar & Breadcrumbs on Mobile */
        .app-topbar {
            padding: 0 10px !important;
            height: 56px !important;
        }
        .topbar-wrapper {
            gap: 6px !important;
        }
        .breadcrumb-action-area {
            width: 100%;
            justify-content: flex-start !important;
            margin-top: 6px;
        }

        /* Cards and Bento containers */
        .card,
        .card_style,
        .card_top,
        .pos-modern-card,
        .summary-card,
        .gen-bento-card,
        .role-modern-card {
            border-radius: 12px !important;
            margin-bottom: 14px !important;
        }
        .card-body,
        .gen-bento-body,
        .matrix-role-header,
        .master-hub-header,
        .gen-settings-header {
            padding: 14px 12px !important;
            border-radius: 14px !important;
        }

        /* Form Grids on Mobile */
        .row.g-3,
        .row.g-2 {
            margin-right: -4px;
            margin-left: -4px;
        }
        .row.g-3 > [class*="col-"],
        .row.g-2 > [class*="col-"] {
            padding-right: 4px;
            padding-left: 4px;
        }

        /* Universal Modals Optimization for Mobile */
        .modal {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        .modal-dialog {
            margin: 8px auto !important;
            width: calc(100vw - 16px) !important;
            max-width: calc(100vw - 16px) !important;
        }
        .modal-content {
            border-radius: 14px !important;
            max-height: calc(100vh - 20px) !important;
            overflow: hidden !important;
        }
        .modal-header {
            padding: 12px 14px !important;
        }
        .modal-body {
            padding: 12px 12px !important;
            max-height: calc(100vh - 130px) !important;
            overflow-y: auto !important;
            -webkit-overflow-scrolling: touch !important;
        }
        .modal-footer {
            padding: 10px 14px !important;
            flex-wrap: wrap !important;
            gap: 8px !important;
        }

        /* DataTables and Table Responsiveness */
        .table-responsive {
            border-radius: 8px !important;
            -webkit-overflow-scrolling: touch !important;
            margin-bottom: 12px !important;
        }
        table.table th,
        table.table td {
            padding: 7px 6px !important;
            font-size: 12px !important;
            white-space: normal;
        }
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            text-align: left !important;
            margin-bottom: 8px !important;
            width: 100% !important;
        }
        .dataTables_wrapper .dataTables_filter input {
            width: 100% !important;
            margin-left: 0 !important;
            margin-top: 4px !important;
        }
        .dataTables_wrapper .dataTables_paginate {
            text-align: center !important;
            margin-top: 10px !important;
            width: 100% !important;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 4px;
        }

        /* Sticky Action Bars on Mobile (Settings, Roles, Master Hub) */
        .gen-save-bar,
        .matrix-save-bar,
        .master-save-bar {
            position: sticky !important;
            bottom: 8px !important;
            left: 0 !important;
            right: 0 !important;
            margin: 14px 0 0 0 !important;
            padding: 10px 14px !important;
            border-radius: 12px !important;
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 8px !important;
        }
        .gen-save-bar button,
        .matrix-save-bar button,
        .matrix-save-bar a,
        .master-save-bar button {
            width: 100% !important;
            justify-content: center;
            text-align: center;
        }

        /* Tabs and Filter strips on Mobile */
        .gen-tabs-wrap,
        .master-tabs-wrap {
            gap: 6px !important;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch !important;
            flex-wrap: nowrap !important;
            padding-bottom: 8px !important;
        }
        .gen-tab-btn,
        .master-tab-btn {
            padding: 8px 14px !important;
            font-size: 12.5px !important;
            white-space: nowrap !important;
            flex-shrink: 0 !important;
        }

        /* Feature Toggles & Bento Cards */
        .feat-toggle-card {
            padding: 12px 14px !important;
        }
        .matrix-toolbar {
            position: static !important;
            padding: 12px 14px !important;
            flex-direction: column !important;
            align-items: stretch !important;
        }
        .matrix-search-box {
            max-width: 100% !important;
        }
        .matrix-role-header {
            margin-bottom: 14px !important;
        }
        .matrix-counter-badge {
            width: 100%;
            justify-content: center;
            margin-top: 8px;
        }

        /* Form Inputs on Mobile */
        .form-control,
        .gen-form-control,
        .gen-form-select,
        .matrix-role-input {
            font-size: 14px !important;
        }

        /* Universal POS Layout Mobile 2-Step Workflow */
        @media (max-width: 991.98px) {
            .pos-mobile-nav-bar {
                display: flex !important;
            }
            .pos-layout-row {
                display: flex !important;
                flex-direction: column !important;
                flex-wrap: wrap !important;
                gap: 10px !important;
                width: 100% !important;
            }
            /* Step 1: Default on mobile -> Products catalog visible, Cart hidden */
            .pos-layout-row:not(.show-mobile-cart) .main-pos-col {
                display: none !important;
            }
            .pos-layout-row:not(.show-mobile-cart) .sidebar-pos-col {
                display: flex !important;
                flex: 0 0 100% !important;
                width: 100% !important;
                max-width: 100% !important;
                min-width: 0 !important;
            }

            /* Step 2: Cart active on mobile -> Cart & Checkout visible, Products hidden */
            .pos-layout-row.show-mobile-cart .sidebar-pos-col {
                display: none !important;
            }
            .pos-layout-row.show-mobile-cart .main-pos-col {
                display: flex !important;
                flex: 0 0 100% !important;
                width: 100% !important;
                max-width: 100% !important;
                min-width: 0 !important;
            }

            .main-pos-col .card.card_top,
            .sidebar-pos-col .card.card_top {
                height: auto !important;
                min-height: auto !important;
            }
            .pos-checkout-master-flex {
                flex-direction: column !important;
                gap: 8px !important;
            }
            .pos-billing-grid {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 6px !important;
            }
            .pos-action-buttons-col {
                width: 100% !important;
                max-width: 100% !important;
                min-width: 0 !important;
                flex-direction: row !important;
                flex-wrap: wrap !important;
                gap: 6px !important;
            }
            .pos-action-buttons-col .btn-pos-action {
                flex: 1 1 calc(50% - 3px) !important;
                min-height: 40px !important;
            }
            .pos-action-buttons-col .btn-pos-action.btn-checkout {
                flex: 1 1 100% !important;
                min-height: 44px !important;
            }
            .invoice-contentbar {
                padding: 4px 6px 14px 6px !important;
                min-height: auto !important;
            }

            /* Product Grid: 2 Columns on Mobile */
            #products .row,
            #products_alt .row {
                display: grid !important;
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 8px !important;
                margin: 0 !important;
                padding: 4px 0 !important;
            }
            #products .row > div,
            #products_alt .row > div {
                flex: none !important;
                max-width: 100% !important;
                width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .productcss {
                padding: 0 !important;
                border-radius: 12px !important;
                height: 100% !important;
                min-height: 155px !important;
                display: flex !important;
                flex-direction: column !important;
                justify-content: space-between !important;
                background: #ffffff !important;
                border: 1.5px solid #e2e8f0 !important;
                box-sizing: border-box !important;
                box-shadow: 0 2px 6px rgba(0,0,0,0.03) !important;
                overflow: hidden !important;
            }
            .productcss .product-head {
                height: 80px !important;
                width: 100% !important;
                background: #f8fafc !important;
                border-top-left-radius: 11px !important;
                border-top-right-radius: 11px !important;
                border-bottom-left-radius: 0 !important;
                border-bottom-right-radius: 0 !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                overflow: hidden !important;
                position: relative !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .productcss .product-head img {
                height: 100% !important;
                max-height: 100% !important;
                width: 100% !important;
                object-fit: cover !important;
                display: block !important;
                border-top-left-radius: 11px !important;
                border-top-right-radius: 11px !important;
                border-bottom-left-radius: 0 !important;
                border-bottom-right-radius: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .productcss .product-name {
                font-size: 11.5px !important;
                font-weight: 700 !important;
                line-height: 1.25 !important;
                height: 29px !important;
                overflow: hidden !important;
                display: -webkit-box !important;
                -webkit-line-clamp: 2 !important;
                -webkit-box-orient: vertical !important;
                margin-bottom: 2px !important;
            }
        }

    @media (max-width: 480px) {
        /* Extra small devices (phones in portrait) */
        .role-hero-kpi,
        .inv-kpi-card,
        .pur-kpi-card {
            padding: 12px !important;
            border-radius: 10px !important;
        }
        .role-kpi-val,
        .inv-kpi-value,
        .pur-kpi-value {
            font-size: 1.1rem !important;
        }
        .inv-kpi-label,
        .pur-kpi-label {
            font-size: 10px !important;
        }
    }

    /* =========================================================
       UNIVERSAL COMPACT 2-COLUMN MOBILE GRID FOR ALL KPI CARDS
       ========================================================= */
    @media (max-width: 767.98px) {
        .kpi-grid,
        .kpi-grid-4,
        .bank-kpi-grid,
        .transfer-kpi-grid,
        .pillar-grid-container,
        .ratio-grid-container,
        .pl-kpi-grid-container,
        .equity-kpi-grid,
        .ownership-kpi-grid {
            display: grid !important;
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 8px !important;
            margin-bottom: 12px !important;
        }

        .kpi-grid > *:last-child:nth-child(odd),
        .kpi-grid-4 > *:last-child:nth-child(odd),
        .bank-kpi-grid > *:last-child:nth-child(odd),
        .transfer-kpi-grid > *:last-child:nth-child(odd),
        .pillar-grid-container > *:last-child:nth-child(odd),
        .ratio-grid-container > *:last-child:nth-child(odd),
        .pl-kpi-grid-container > *:last-child:nth-child(odd),
        .equity-kpi-grid > *:last-child:nth-child(odd),
        .ownership-kpi-grid > *:last-child:nth-child(odd) {
            grid-column: span 2 !important;
        }

        .kpi-card,
        .bank-kpi-card,
        .transfer-kpi-card,
        .pillar-card,
        .ratio-card,
        .pl-kpi-card,
        .equity-kpi-card {
            padding: 10px 12px !important;
            border-radius: 10px !important;
            min-height: 70px !important;
        }

        .kpi-label,
        .kpi-title,
        .pillar-label,
        .ratio-title,
        .pl-kpi-title,
        .equity-kpi-label {
            font-size: 10px !important;
            margin-bottom: 2px !important;
            letter-spacing: 0.2px !important;
            line-height: 1.2 !important;
        }

        .kpi-value,
        .kpi-val,
        .pillar-amount,
        .ratio-val,
        .pl-kpi-val,
        .equity-kpi-val {
            font-size: 15px !important;
            letter-spacing: -0.3px !important;
            line-height: 1.2 !important;
        }

        .kpi-sub,
        .kpi-card small,
        .pillar-subtext,
        .ratio-desc,
        .pl-kpi-sub,
        .equity-kpi-sub {
            font-size: 9px !important;
            margin-top: 2px !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            line-height: 1.2 !important;
        }
    }

    /* =========================================================
       UNIVERSAL COMPACT 2-COLUMN MOBILE GRID FOR ALL FILTER FORMS
       ========================================================= */
    @media (max-width: 767.98px) {
        .filter-card .form-row > [class*="col-"]:not(.col-12),
        .filter-bento-strip .form-row > [class*="col-"]:not(.col-12),
        .report-filter-card .form-row > [class*="col-"]:not(.col-12),
        .report-filter-card .row > [class*="col-"]:not(.col-12),
        .card_style form .row > [class*="col-"]:not(.col-12),
        .card_style form .form-row > [class*="col-"]:not(.col-12),
        .fin-filter-card form .row > [class*="col-"]:not(.col-12) {
            flex: 0 0 50% !important;
            max-width: 50% !important;
            padding-left: 4px !important;
            padding-right: 4px !important;
            margin-bottom: 8px !important;
        }

        .filter-card,
        .filter-bento-strip,
        .report-filter-card,
        .fin-filter-card {
            padding: 10px 12px !important;
            margin-bottom: 12px !important;
        }

        .filter-card .form-group,
        .filter-bento-strip .form-group,
        .report-filter-card .form-group {
            margin-bottom: 6px !important;
        }

        .filter-card .form-control,
        .filter-bento-strip .form-control,
        .report-filter-card .form-control,
        .card_style form .form-control {
            height: 36px !important;
            font-size: 12px !important;
            padding: 4px 8px !important;
        }

        .filter-card label,
        .filter-bento-strip label,
        .report-filter-card label,
        .card_style form label {
            font-size: 10.5px !important;
            margin-bottom: 2px !important;
        }

        .filter-card .select2-container,
        .filter-bento-strip .select2-container,
        .report-filter-card .select2-container,
        .card_style form .select2-container {
            width: 100% !important;
        }
    }

    /* Option 3 — Zoho Books / Vyapar Cool Accounting Canvas (Light Mode Only) */
    body:not(.dark-theme),
    body:not(.dark-theme) .rightbar,
    body:not(.dark-theme) .contentbar {
        background-color: #edf1f5 !important;
    }
    body.dashboard-page .contentbar {
        padding: 0 20px 12px 20px !important;
    }
    @media (max-width: 991px) {
        body.dashboard-page .contentbar {
            padding: 0 10px 12px 10px !important;
        }
    }
    @media (max-width: 768px) {
        body.dashboard-page .contentbar {
            padding: 0 8px 12px 8px !important;
        }
    }

    /* Global Print Layout Optimization Styles */
    @media print {
        .modern-sidebar,
        .sidebar-overlay,
        header,
        footer,
        nav,
        .md\:hidden,
        .md\:hidden.h-20,
        button:not(.print-keep),
        .btn:not(.print-keep),
        .no-print,
        .print-hide,
        #chatbot,
        .chatbot-btn {
            display: none !important;
            height: 0 !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .rightbar {
            margin-left: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }
        
        .main-container,
        #containerbar,
        .contentbar,
        .invoice-contentbar {
            margin: 0 !important;
            padding: 0 !important;
            background: transparent !important;
            border: none !important;
            width: 100% !important;
        }
        
        body {
            background-color: #fff !important;
            color: #000 !important;
        }
    }
    /* Product Card Full-Cover Edge-to-Edge Image */
    .productcss,
    .product-bar.productcss {
        padding: 0 !important;
        margin: 0 !important;
        overflow: hidden !important;
        border-radius: 12px !important;
        display: flex !important;
        flex-direction: column !important;
        justify-content: space-between !important;
        box-sizing: border-box !important;
    }
    .productcss .product-head,
    .product-bar .product-head {
        width: 100% !important;
        height: 90px !important;
        min-height: 90px !important;
        max-height: 90px !important;
        margin: 0 !important;
        padding: 0 !important;
        overflow: hidden !important;
        border-top-left-radius: 11px !important;
        border-top-right-radius: 11px !important;
        border-bottom-left-radius: 0 !important;
        border-bottom-right-radius: 0 !important;
        background: #f1f5f9 !important;
        display: block !important;
        position: relative !important;
    }
    .productcss .product-head img,
    .productcss .product-head .img-fluid,
    .product-bar .product-head img,
    .product-bar .product-head .img-fluid {
        width: 100% !important;
        height: 100% !important;
        min-width: 100% !important;
        min-height: 100% !important;
        max-width: 100% !important;
        max-height: 100% !important;
        object-fit: cover !important;
        object-position: center center !important;
        display: block !important;
        margin: 0 !important;
        padding: 0 !important;
        border: none !important;
        border-top-left-radius: 11px !important;
        border-top-right-radius: 11px !important;
        border-bottom-left-radius: 0 !important;
        border-bottom-right-radius: 0 !important;
    }
    .productcss .product-body,
    .product-bar .product-body {
        padding: 6px 8px 8px 8px !important;
        width: 100% !important;
        box-sizing: border-box !important;
    }

    /* =========================================================
       GLOBAL ACTION BUTTONS & TOP BREADCRUMB BUTTONS: BRAND ORANGE (HOVER: LIGHT ORANGE)
       ========================================================= */
    .add_list_btn,
    .add_list_btn:not(.add_list_btn_reset),
    a.add_list_btn,
    button.add_list_btn,
    .breadcrumb-action-area .btn,
    .breadcrumb-action-area a,
    .breadcrumb-action-area button,
    .btn-primary:not(.btn-light):not(.btn-outline-primary),
    .btn-brand,
    .btn-stock,
    .btn-orange-theme,
    .btn-print,
    .btn-print-theme,
    a[onclick*="window.print"],
    button[onclick*="window.print"] {
        background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%) !important;
        background-color: #ea580c !important;
        border: 1px solid #c2410c !important;
        border-color: #c2410c !important;
        color: #ffffff !important;
        font-weight: 700 !important;
        border-radius: 8px !important;
        box-shadow: 0 2px 6px rgba(234, 88, 12, 0.25) !important;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1) !important;
    }
    .add_list_btn *,
    a.add_list_btn *,
    button.add_list_btn *,
    .breadcrumb-action-area .btn *,
    .breadcrumb-action-area a *,
    .breadcrumb-action-area button *,
    .btn-primary:not(.btn-light):not(.btn-outline-primary) * {
        color: #ffffff !important;
    }
    .add_list_btn:hover,
    a.add_list_btn:hover,
    button.add_list_btn:hover,
    .breadcrumb-action-area .btn:hover,
    .breadcrumb-action-area a:hover,
    .breadcrumb-action-area button:hover,
    .btn-primary:not(.btn-light):not(.btn-outline-primary):hover,
    .btn-brand:hover,
    .btn-stock:hover,
    .btn-orange-theme:hover,
    .btn-print:hover,
    .btn-print-theme:hover,
    a[onclick*="window.print"]:hover,
    button[onclick*="window.print"]:hover {
        background: linear-gradient(135deg, #fb923c 0%, #f97316 100%) !important;
        background-color: #f97316 !important;
        border-color: #ea580c !important;
        color: #ffffff !important;
        transform: translateY(-1.5px) !important;
        box-shadow: 0 5px 15px rgba(249, 115, 22, 0.45) !important;
    }
    .breadcrumb-action-area .btn:active,
    .breadcrumb-action-area a:active,
    .breadcrumb-action-area button:active,
    a.add_list_btn:active,
    button.add_list_btn:active,
    .btn-primary:active {
        background: #ea580c !important;
        background-color: #ea580c !important;
        border-color: #c2410c !important;
        color: #ffffff !important;
        transform: translateY(0px) !important;
        box-shadow: 0 2px 6px rgba(234, 88, 12, 0.35) !important;
    }
    .add_list_btn:hover *,
    a.add_list_btn:hover *,
    button.add_list_btn:hover *,
    .breadcrumb-action-area .btn:hover *,
    .breadcrumb-action-area a:hover *,
    .breadcrumb-action-area button:hover * {
        color: #ffffff !important;
    }
    .btn-primary:focus,
    .add_list_btn:focus,
    .breadcrumb-action-area .btn:focus,
    .breadcrumb-action-area a:focus,
    .breadcrumb-action-area button:focus {
        border-color: #ea580c !important;
        box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.35) !important;
    }

    /* =========================================================
       ADD CUSTOMER EXTRA_BTN THEME STYLING
       ========================================================= */
    .extra_btn,
    a.extra_btn,
    button.extra_btn {
        background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%) !important;
        background-color: #ea580c !important;
        border-color: #c2410c !important;
        color: #ffffff !important;
        box-shadow: 0 2px 6px rgba(234, 88, 12, 0.25) !important;
    }
    .extra_btn:hover,
    a.extra_btn:hover,
    button.extra_btn:hover {
        background: linear-gradient(135deg, #fb923c 0%, #f97316 100%) !important;
        background-color: #f97316 !important;
        border-color: #ea580c !important;
        color: #ffffff !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(249, 115, 22, 0.4) !important;
    }
    .extra_btn *,
    a.extra_btn *,
    button.extra_btn * {
        color: #ffffff !important;
    }

    /* =========================================================
       GLOBAL PAGINATION STYLING: BRAND ORANGE & LIGHT ORANGE HOVER
       ========================================================= */
    .page-item.active .page-link,
    .page-item .page-link.active,
    .pagination .active .page-link,
    .footable-paging .pagination > li.active a.footable-page-link {
        background: linear-gradient(135deg, #9e3602 0%, #872c00 100%) !important;
        background-color: #872c00 !important;
        border-color: #872c00 !important;
        color: #ffffff !important;
        box-shadow: 0 2px 6px rgba(135, 44, 0, 0.25) !important;
    }
    .page-item .page-link:hover,
    .footable-paging .pagination > li a.footable-page-link:hover {
        background: linear-gradient(135deg, #fb923c 0%, #f97316 100%) !important;
        background-color: #f97316 !important;
        color: #ffffff !important;
        border-color: #ea580c !important;
    }
    .page-item .page-link:focus {
        border-color: #ea580c !important;
        box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.25) !important;
    }

    /* =========================================================
       MANUAL FILTER BUTTONS: ALLOW VISIBLE FILTERING
       ========================================================= */
    .btn-filter-hidden {
        display: none !important;
    }
</style>

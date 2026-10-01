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

    /* 1. Global Tables & DataTables - Crisp High-Contrast Grid Borders */
    /* 1. Global Tables & DataTables - Crisp High-Contrast Excel Spreadsheet Matrix Grid */
    table.table,
    .table-bordered,
    .table-hover,
    .table-striped,
    .pos-table,
    .return-table,
    .modern-table,
    .purchase-table,
    .report-table,
    .excel-matrix-table,
    table.dataTable,
    .dataTable-table {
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

    /* Table Body Cells - Clean Crisp 1px Excel Grid Lines */
    table.table tbody td,
    table.table tbody th,
    .table-bordered tbody td,
    .table-bordered td,
    .pos-table tbody td,
    .return-table tbody td,
    .modern-table tbody td,
    .purchase-table tbody td,
    .report-table tbody td,
    .excel-matrix-table tbody td,
    table.dataTable tbody td,
    .dataTable-table tbody td,
    .table_data_style,
    .table_data_style_left,
    .table_data_style_right {
        border: 1px solid #e2e8f0 !important;
        vertical-align: middle !important;
        padding: 7px 9px !important;
        font-size: 12.5px !important;
        color: #1e293b !important;
        font-weight: 500 !important;
        font-variant-numeric: tabular-nums !important;
        background: #ffffff;
    }

    /* Row Striping & Soft Warm Light Orange Hover */
    .table-striped tbody tr:nth-of-type(odd) td,
    table.table tbody tr:nth-of-type(odd) td {
        background-color: #ffffff !important;
    }
    .table-striped tbody tr:nth-of-type(even) td,
    table.table tbody tr:nth-of-type(even) td {
        background-color: #fcfcfd !important;
    }
    table.table tbody tr:hover td,
    .table-hover tbody tr:hover td,
    .table-striped tbody tr:hover td,
    .table-bordered tbody tr:hover td,
    .excel-matrix-table tbody tr:hover td,
    table.dataTable tbody tr:hover td {
        background-color: #fff7ed !important; /* Soft Light Orange Hover */
    }

    /* Table Footer (tfoot) - Clean Professional Excel Total Row */
    table tfoot,
    table.dataTable tfoot,
    .table-bordered tfoot,
    .table tfoot,
    .tfoot_style,
    .footer_style,
    tfoot.header_bg,
    tfoot .header_bg {
        background: #f8fafc !important;
        background-color: #f8fafc !important;
        border-top: 2px solid #64748b !important;
        border-bottom: 3px double #334155 !important;
    }

    table tfoot tr,
    table.dataTable tfoot tr,
    .table-bordered tfoot tr,
    .table tfoot tr,
    .table-footer-row,
    tfoot tr.header_bg {
        background: #f8fafc !important;
        background-color: #f8fafc !important;
    }

    table tfoot td,
    table tfoot th,
    table.dataTable tfoot td,
    table.dataTable tfoot th,
    .table-bordered tfoot td,
    .table-bordered tfoot th,
    .table tfoot td,
    .table tfoot th,
    .table-footer-row td,
    .table-footer-row th,
    tfoot tr.header_bg td,
    tfoot tr.header_bg th {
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

    table tfoot td strong,
    table tfoot th strong,
    table.dataTable tfoot td strong,
    table.dataTable tfoot th strong,
    .table-bordered tfoot td strong,
    .table-bordered tfoot th strong,
    .table tfoot td strong,
    .table tfoot th strong,
    tfoot tr.header_bg td strong,
    .total-val {
        color: #0f172a !important;
        font-weight: 800 !important;
        font-size: 13px !important;
    }

    table tfoot td.text-white,
    table tfoot th.text-white,
    table.dataTable tfoot td.text-white,
    table.dataTable tfoot th.text-white,
    .table tfoot td.text-white,
    .table tfoot th.text-white {
        color: #0f172a !important;
    }

    table tfoot td .text-warning,
    table.dataTable tfoot td .text-warning,
    table tfoot td.text-warning {
        color: #ea580c !important;
    }

    /* Dark Theme Table Overrides */
    .dark-theme table.table,
    .dark-theme .table-bordered,
    .dark-theme .pos-table,
    .dark-theme .return-table,
    .dark-theme .modern-table,
    .dark-theme table.dataTable {
        border-color: #334155 !important;
        background: #181438 !important;
    }

    .dark-theme table.table tbody td,
    .dark-theme .table-bordered tbody td,
    .dark-theme .pos-table tbody td,
    .dark-theme .return-table tbody td,
    .dark-theme .modern-table tbody td,
    .dark-theme table.dataTable tbody td {
        border: 1px solid #334155 !important;
        color: #e2e8f0 !important;
        background: #181438 !important;
    }

    .dark-theme table.table tbody tr:nth-child(even) td {
        background-color: #1d1944 !important;
    }

    .dark-theme table.table tbody tr:hover td {
        background-color: #272259 !important;
    }

    .dark-theme table tfoot td,
    .dark-theme table tfoot th {
        background: #1e1b4b !important;
        background-color: #1e1b4b !important;
        color: #ffffff !important;
        border-top-color: #64748b !important;
        border-bottom: 3px double #94a3b8 !important;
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

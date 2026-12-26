@extends('backend.layouts.master')
@section('page-title', !empty($isQuotationCreate) ? __('Create Quotation') : __('POS'))
@push('css')
    <style>
        /* ==========================================================================
           POS LAYOUT: Products (Left 40%) | Cart (Right 60%)
           DOM order: #main-pos-area first (order:2), #category-sidebar second (order:1)
           ========================================================================== */
        .pos-layout-row {
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap !important;
            gap: 12px !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            align-items: stretch !important;
            box-sizing: border-box !important;
        }

        /* Product catalog (Left 40%) — visually displayed on the LEFT */
        .sidebar-pos-col {
            order: 1 !important;
            flex: 0 0 calc(40% - 6px) !important;
            width: calc(40% - 6px) !important;
            max-width: calc(40% - 6px) !important;
            min-width: 320px !important;
            padding: 0 !important;
            box-sizing: border-box !important;
            display: flex !important;
            flex-direction: column !important;
        }

        /* Cart & Billing (Right 60%) — visually displayed on the RIGHT */
        .main-pos-col {
            order: 2 !important;
            flex: 1 1 calc(60% - 6px) !important;
            width: calc(60% - 6px) !important;
            max-width: calc(60% - 6px) !important;
            min-width: 420px !important;
            padding: 0 !important;
            box-sizing: border-box !important;
            display: flex !important;
            flex-direction: column !important;
        }

        /* Card heights */
        .main-pos-col .card.card_top,
        .sidebar-pos-col .card.card_top {
            height: calc(100vh - 125px) !important;
            min-height: 520px !important;
            display: flex !important;
            flex-direction: column !important;
            margin-bottom: 0 !important;
            border-radius: 12px !important;
            overflow: hidden !important;
        }

        /* Cart container fills card height */
        .main-pos-col .cart-container {
            display: flex !important;
            flex-direction: column !important;
            height: 100% !important;
            padding: 8px 10px !important;
            overflow: hidden !important;
        }

        /* Cart search header: fixed */
        .main-pos-col .cart-search-header {
            flex: 0 0 auto !important;
        }

        /* Cart table section: grows */
        .main-pos-col .cart-head {
            flex: 1 1 auto !important;
            min-height: 0 !important;
            display: flex !important;
            flex-direction: column !important;
        }

        .main-pos-col .table-responsive:not(.shwapno-matrix-table-wrap) {
            flex: 1 1 auto !important;
            overflow-y: auto !important;
            min-height: 180px !important;
            max-height: calc(100vh - 280px) !important;
        }

        /* Summary panel: fixed at bottom */
        .main-pos-col .pos-summary-panel {
            flex: 0 0 auto !important;
            margin-top: auto !important;
        }

        /* Product catalog card body fills height */
        .sidebar-pos-col .card-body {
            display: flex !important;
            flex-direction: column !important;
            height: 100% !important;
            overflow: hidden !important;
        }

        /* Product grid scrolls */
        .sidebar-pos-col #products,
        .sidebar-pos-col #products_alt {
            flex: 1 1 auto !important;
            overflow-y: auto !important;
            min-height: 0 !important;
        }

        /* When products sidebar hidden via toggle */
        #category-sidebar.sidebar-pos-hidden,
        #category-sidebar-alt.sidebar-pos-hidden {
            display: none !important;
        }

        #category-sidebar.sidebar-pos-hidden ~ .main-pos-col,
        #category-sidebar-alt.sidebar-pos-hidden ~ .main-pos-col,
        .pos-layout-row.sidebar-hidden .main-pos-col {
            flex: 0 0 100% !important;
            width: 100% !important;
            max-width: 100% !important;
        }

        /* Comprehensive Mobile & Tablet Responsive POS Engine */
        @media (max-width: 991.98px) {
            .pos-layout-row {
                flex-direction: column !important;
                flex-wrap: wrap !important;
                gap: 12px !important;
            }
            .sidebar-pos-col,
            .main-pos-col {
                order: initial !important;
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
            .main-pos-col .table-responsive {
                max-height: 300px !important;
            }
        }

        @media (max-width: 767.98px) {
            .invoice-contentbar {
                padding: 4px 6px 12px 6px !important;
            }

            /* Customer & Topbar Controls Row */
            .ecommerce-sortby {
                display: flex !important;
                flex-wrap: wrap !important;
                gap: 4px !important;
                margin-bottom: 8px !important;
            }
            .ecommerce-sortby > div {
                padding: 0 !important;
            }
            .ecommerce-sortby .col-auto,
            .ecommerce-sortby .col {
                flex: 1 1 auto !important;
                max-width: 100% !important;
            }
            .ecommerce-sortby div:has(#date),
            .ecommerce-sortby .col-auto[style*="width: 115px"] {
                flex: 0 0 calc(50% - 2px) !important;
                width: auto !important;
                max-width: none !important;
            }
            .ecommerce-sortby div:has(#customer_id),
            .ecommerce-sortby .col:has(.select2) {
                flex: 0 0 100% !important;
                width: 100% !important;
                order: 1 !important;
            }

            /* Checkout Master Flex */
            .pos-checkout-master-flex {
                flex-direction: column !important;
                gap: 8px !important;
            }

            /* 2-Column Responsive Billing Grid */
            .pos-billing-grid {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 6px !important;
            }
            .pos-clean-input {
                height: 34px !important;
                font-size: 13px !important;
            }
            .pos-field-label {
                font-size: 10px !important;
            }

            /* Action Buttons (Full Width / Touch Targets) */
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
                font-size: 12.5px !important;
                border-radius: 8px !important;
            }
            .pos-action-buttons-col .btn-pos-action.btn-checkout {
                flex: 1 1 100% !important;
                min-height: 44px !important;
                font-size: 14px !important;
            }

            /* Mid Toolbar Tools */
            .checkout-actions-row {
                flex-direction: column !important;
                align-items: stretch !important;
                gap: 6px !important;
            }
            .payment-button-group {
                justify-content: space-between !important;
                width: 100% !important;
                gap: 4px !important;
            }
            .btn-pos-tool {
                flex: 1 1 auto !important;
                height: 34px !important;
                font-size: 11.5px !important;
            }

            /* Cart Table on Mobile */
            .main-pos-col .table-responsive {
                max-height: 220px !important;
                min-height: 100px !important;
                overflow-x: auto !important;
                -webkit-overflow-scrolling: touch !important;
            }
            .main-pos-col .table-responsive table th,
            .main-pos-col .table-responsive table td {
                padding: 6px 4px !important;
                font-size: 11.5px !important;
            }

            /* Product Grid: 2 Clean Columns on Mobile */
            #products .row,
            #products_alt .row {
                display: flex !important;
                flex-wrap: wrap !important;
                margin-left: -3px !important;
                margin-right: -3px !important;
            }
            #products .col-xl-3,
            #products .col-lg-4,
            #products .col-md-4,
            #products .col-6,
            #products_alt .col-xl-3,
            #products_alt .col-lg-4,
            #products_alt .col-md-4,
            #products_alt .col-6 {
                flex: 0 0 50% !important;
                max-width: 50% !important;
                width: 50% !important;
                padding-left: 3px !important;
                padding-right: 3px !important;
                margin-bottom: 6px !important;
            }
            .productcss,
            .product-bar.productcss {
                padding: 0 !important;
                min-height: 135px !important;
            }
            .productcss .product-head,
            .product-bar.productcss .product-head {
                height: 65px !important;
                min-height: 65px !important;
            }
            .productcss .product-body,
            .product-bar.productcss .product-body {
                padding: 4px 6px 6px 6px !important;
            }
            .productcss .product-name,
            .product-bar.productcss .product-name {
                font-size: 10.5px !important;
                height: 24px !important;
            }
            .product-price-badge {
                font-size: 0.72rem !important;
                padding: 1px 6px !important;
            }

            /* Category Filter Pills on Mobile */
            .pos-category-pills {
                padding: 2px 0 6px 0 !important;
                gap: 4px !important;
            }
            .pos-cat-pill {
                padding: 4px 10px !important;
                font-size: 11px !important;
            }
        }

        @media (max-width: 480px) {
            .pos-summary-banner {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 4px !important;
            }
            .pos-billing-grid {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 4px !important;
            }
            .pos-clean-input {
                font-size: 12px !important;
                height: 32px !important;
            }
            .pos-field-label {
                font-size: 9px !important;
            }
        }

        /* Legacy selectors kept for JS toggle compatibility */
        #pos-row-container, #pos-row-container-alt { }
        #main-pos-area, #main-pos-area-alt { }
        #category-sidebar, #category-sidebar-alt { }

        /* Category Filter Pills */
        .pos-category-pills {
            display: flex;
            align-items: center;
            gap: 6px;
            overflow-x: auto;
            padding: 4px 2px 8px 2px;
            margin-bottom: 8px;
            scrollbar-width: none;
            -webkit-overflow-scrolling: touch;
        }
        .pos-category-pills::-webkit-scrollbar {
            display: none;
        }
        .pos-cat-pill {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            white-space: nowrap;
            border: 1.5px solid #e2e8f0;
            background: #ffffff;
            color: #475569;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .pos-cat-pill:hover {
            border-color: #ff6b00;
            color: #ff6b00;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(255, 107, 0, 0.15);
        }
        .pos-cat-pill.active {
            background: linear-gradient(135deg, #ff6b00 0%, #c2410c 100%) !important;
            color: #ffffff !important;
            border-color: transparent !important;
            box-shadow: 0 4px 12px rgba(255, 107, 0, 0.35) !important;
        }
        .dark-theme .pos-cat-pill {
            background: #130f2e;
            border-color: #231d4d;
            color: #cbd5e1;
        }
        .dark-theme .pos-cat-pill.active {
            background: linear-gradient(135deg, #ff6b00 0%, #c2410c 100%) !important;
            color: #ffffff !important;
        }

        /* Modern Product Card (Full-Cover Edge-to-Edge Image) */
        .product-bar.productcss,
        .productcss {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px !important;
            padding: 0 !important;
            transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03) !important;
            position: relative !important;
            cursor: pointer !important;
            overflow: hidden !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: space-between !important;
            height: 100% !important;
            min-height: 160px !important;
            box-sizing: border-box !important;
        }
        .product-bar.productcss:hover,
        .productcss:hover {
            transform: translateY(-3px) !important;
            border-color: #ff6b00 !important;
            box-shadow: 0 6px 16px rgba(255, 107, 0, 0.18) !important;
        }
        .product-bar.productcss:active,
        .productcss:active {
            transform: scale(0.97) !important;
        }
        .dark-theme .product-bar.productcss,
        body.dark-theme .productcss {
            background: #130f2e !important;
            border-color: #231d4d !important;
        }
        .dark-theme .product-bar.productcss:hover,
        body.dark-theme .productcss:hover {
            border-color: #ff6b00 !important;
            box-shadow: 0 8px 22px rgba(255, 107, 0, 0.28) !important;
        }

        .product-bar.productcss .product-head,
        .productcss .product-head {
            width: 100% !important;
            height: 85px !important;
            min-height: 85px !important;
            max-height: 85px !important;
            margin: 0 !important;
            padding: 0 !important;
            overflow: hidden !important;
            border-top-left-radius: 11px !important;
            border-top-right-radius: 11px !important;
            border-bottom-left-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
            background: #f8fafc !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            position: relative !important;
        }
        .dark-theme .product-bar.productcss .product-head,
        body.dark-theme .productcss .product-head {
            background: #0c0a1f !important;
        }

        .product-bar.productcss .product-head img,
        .productcss .product-head img,
        .product-bar.productcss .product-head .img-fluid,
        .productcss .product-head .img-fluid {
            width: 100% !important;
            height: 100% !important;
            min-width: 100% !important;
            min-height: 100% !important;
            max-width: 100% !important;
            max-height: 100% !important;
            object-fit: cover !important;
            display: block !important;
            border-top-left-radius: 11px !important;
            border-top-right-radius: 11px !important;
            border-bottom-left-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
        }

        .product-bar.productcss .product-body,
        .productcss .product-body {
            padding: 6px 8px 8px 8px !important;
            width: 100% !important;
            box-sizing: border-box !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: space-between !important;
            flex: 1 1 auto !important;
            text-align: center !important;
        }

        .product-price-badge {
            display: inline-block;
            font-size: 0.8rem;
            font-weight: 800;
            color: #ea580c;
            background: #fff7ed;
            padding: 2px 8px;
            border-radius: 6px;
            border: 1px solid #ffedd5;
        }
        .dark-theme .product-price-badge {
            color: #ff6b00;
            background: rgba(255, 107, 0, 0.12);
            border-color: rgba(255, 107, 0, 0.25);
        }

        /* Circular Out of Stock Badge on Top-Right Corner */
        .product-out-of-stock-circle {
            position: absolute !important;
            top: 6px !important;
            right: 6px !important;
            width: 34px !important;
            height: 34px !important;
            border-radius: 50% !important;
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important;
            color: #ffffff !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            text-align: center !important;
            font-size: 7px !important;
            font-weight: 900 !important;
            line-height: 1.05 !important;
            letter-spacing: 0.1px !important;
            text-transform: uppercase !important;
            border: 2px solid #ffffff !important;
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.45) !important;
            z-index: 10 !important;
            pointer-events: none !important;
        }

        .product-out-of-stock-circle span {
            display: block !important;
        }

        .product-bar.productcss.out-of-stock,
        .productcss.out-of-stock {
            border-color: #fecdd3 !important;
        }

        .product-bar.productcss.out-of-stock .product-head img,
        .productcss.out-of-stock .product-head img {
            filter: grayscale(35%) !important;
            opacity: 0.85 !important;
        }

        .pos-summary-panel {
            background: #f8fafc !important;
            border: 1.5px solid #e2e8f0 !important;
            border-radius: 12px !important;
            padding: 8px !important;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04) !important;
            margin-top: 4px !important;
        }

        .dark-theme .pos-summary-panel {
            background: #130f2e !important;
            border-color: #231d4d !important;
        }

        .checkout-actions-row {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            flex-wrap: wrap !important;
            gap: 8px !important;
            padding-top: 6px !important;
            border-top: 1px solid #e2e8f0 !important;
            margin-top: 4px !important;
        }

        .dark-theme .checkout-actions-row {
            border-color: #231d4d !important;
        }

        .payment-button-group {
            display: flex !important;
            align-items: center !important;
            gap: 6px !important;
            flex-wrap: wrap !important;
        }

        .btn-pos-action {
            height: 38px !important;
            padding: 0 14px !important;
            font-size: 13px !important;
            font-weight: 700 !important;
            border-radius: 8px !important;
            border: none !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            cursor: pointer !important;
            transition: all 0.2s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
        }

        .btn-pos-action:hover {
            transform: translateY(-2px) !important;
        }

        .btn-pos-action.btn-pre-order-submit {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
            color: #ffffff !important;
            box-shadow: 0 3px 10px rgba(245, 158, 11, 0.35) !important;
        }

        .btn-pos-action.btn-full-due {
            background: linear-gradient(135deg, #c2410c 0%, #7c2d12 100%) !important;
            color: #ffffff !important;
            box-shadow: 0 3px 10px rgba(194, 65, 12, 0.35) !important;
        }

        .btn-pos-action.btn-checkout {
            background: linear-gradient(135deg, #ff6b00 0%, #ea580c 100%) !important;
            color: #ffffff !important;
            box-shadow: 0 4px 14px rgba(255, 107, 0, 0.45) !important;
            font-weight: 800 !important;
            padding: 0 20px !important;
        }

        /* POS Mid Toolbar Buttons (Logo Harmonized Colors) */
        .btn-pos-tool {
            height: 34px !important;
            padding: 0 10px !important;
            font-size: 11.5px !important;
            font-weight: 700 !important;
            border-radius: 7px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            cursor: pointer !important;
            transition: all 0.2s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
            white-space: nowrap !important;
        }
        .btn-pos-tool:hover {
            transform: translateY(-2px) !important;
        }

        .btn-tool-hold {
            background: #fff7ed !important;
            color: #ea580c !important;
            border: 1.5px solid #fdba74 !important;
            box-shadow: 0 1px 3px rgba(234, 88, 12, 0.1) !important;
        }
        .btn-tool-hold:hover {
            background: #ffedd5 !important;
            border-color: #f97316 !important;
            box-shadow: 0 3px 8px rgba(234, 88, 12, 0.2) !important;
        }

        .btn-tool-holdlist {
            background: #fff7ed !important;
            color: #c2410c !important;
            border: 1.5px solid #fed7aa !important;
            box-shadow: 0 1px 3px rgba(234, 88, 12, 0.1) !important;
        }
        .btn-tool-holdlist:hover {
            background: #ffedd5 !important;
            border-color: #f97316 !important;
            box-shadow: 0 3px 8px rgba(234, 88, 12, 0.2) !important;
        }

        .btn-tool-sync {
            background: #ecfdf5 !important;
            color: #059669 !important;
            border: 1.5px solid #a7f3d0 !important;
            width: 34px !important;
            padding: 0 !important;
        }
        .btn-tool-sync:hover {
            background: #d1fae5 !important;
            border-color: #10b981 !important;
            color: #047857 !important;
        }

        .btn-tool-offline {
            background: #f8fafc !important;
            color: #334155 !important;
            border: 1.5px solid #cbd5e1 !important;
        }
        .btn-tool-offline:hover {
            background: #f1f5f9 !important;
            border-color: #94a3b8 !important;
        }

        /* Summary Banner styled to logo pattern */
        .pos-summary-banner {
            display: grid !important;
            grid-template-columns: repeat(4, 1fr) !important;
            gap: 6px !important;
            margin-top: 6px !important;
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
        }

        .pos-summary-banner-item {
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 5px 6px !important;
            text-align: center !important;
            border-radius: 8px !important;
            transition: all 0.2s ease !important;
        }

        .pos-summary-banner-item.item-qty {
            background: linear-gradient(135deg, #475569 0%, #334155 100%) !important;
            border: none !important;
            box-shadow: 0 2px 6px rgba(51, 65, 85, 0.25) !important;
        }
        .pos-summary-banner-item.item-qty .banner-label { color: rgba(255, 255, 255, 0.85) !important; }
        .pos-summary-banner-item.item-qty .banner-value { color: #ffffff !important; }

        .pos-summary-banner-item.item-gross {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%) !important;
            border: none !important;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.25) !important;
        }
        .pos-summary-banner-item.item-gross .banner-label { color: rgba(255, 255, 255, 0.85) !important; }
        .pos-summary-banner-item.item-gross .banner-value { color: #ffffff !important; }

        .pos-summary-banner-item.item-disc {
            background: linear-gradient(135deg, #ff6b00 0%, #ea580c 100%) !important;
            border: none !important;
            box-shadow: 0 2px 6px rgba(255, 107, 0, 0.25) !important;
        }
        .pos-summary-banner-item.item-disc .banner-label { color: rgba(255, 255, 255, 0.85) !important; }
        .pos-summary-banner-item.item-disc .banner-value { color: #ffffff !important; }

        .pos-summary-banner-item.item-net {
            background: linear-gradient(135deg, #872c00 0%, #ff6b00 100%) !important;
            border: none !important;
            box-shadow: 0 3px 10px rgba(255, 107, 0, 0.35) !important;
        }
        .pos-summary-banner-item.item-net .banner-label { color: rgba(255, 255, 255, 0.9) !important; }
        .pos-summary-banner-item.item-net .banner-value { color: #ffffff !important; }

        .banner-label {
            font-size: 9.5px !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.4px !important;
            line-height: 1 !important;
            margin-bottom: 2px !important;
        }

        .banner-value {
            font-size: 13px !important;
            font-weight: 800 !important;
            line-height: 1.1 !important;
        }

        #category-sidebar.sidebar-pos-hidden,
        #category-sidebar-alt.sidebar-pos-hidden,
        .sidebar-pos-hidden {
            display: none !important;
        }
        .invoice-contentbar {
            margin-top: 0px !important;
            padding: 6px 12px 10px 12px !important;
            margin-bottom: 0px !important;
            width: 100% !important;
            min-height: calc(100vh - 65px) !important;
            padding-bottom: 10px !important;
            display: flex !important;
            flex-direction: column !important;
        }

        /* Clean Billing Panel Architecture */
        .pos-summary-panel {
            background: #ffffff !important;
            border: 1.5px solid #e2e8f0 !important;
            border-radius: 10px !important;
            padding: 8px !important;
            margin-top: 6px !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04) !important;
        }

        .pos-checkout-master-flex {
            display: flex !important;
            align-items: stretch !important;
            gap: 8px !important;
            width: 100% !important;
        }

        .pos-inputs-tools-col {
            flex: 1 1 0 !important;
            min-width: 0 !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: space-between !important;
            gap: 6px !important;
        }

        .pos-billing-grid {
            display: grid !important;
            grid-template-columns: repeat(4, 1fr) !important;
            gap: 6px !important;
            width: 100% !important;
        }

        .pos-field-box {
            display: flex !important;
            flex-direction: column !important;
            min-width: 0 !important;
        }

        .pos-field-label {
            font-size: 9.5px !important;
            font-weight: 700 !important;
            margin-bottom: 2px !important;
            display: flex !important;
            align-items: center !important;
            gap: 2px !important;
            text-transform: uppercase !important;
            letter-spacing: 0.2px !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }

        .pos-clean-input {
            height: 30px !important;
            border-radius: 6px !important;
            font-size: 11.5px !important;
            padding: 2px 6px !important;
            border: 1.5px solid #e2e8f0 !important;
            background: #ffffff !important;
            color: #0f172a !important;
            transition: all 0.2s ease !important;
            width: 100% !important;
        }

        .dark-theme .pos-clean-input {
            background: #0f172a !important;
            border-color: #334155 !important;
            color: #f8fafc !important;
        }

        .pos-clean-input:focus {
            border-color: #ff6b00 !important;
            box-shadow: 0 0 0 2px rgba(255, 107, 0, 0.15) !important;
        }

        .pos-grand-total-hero {
            background: #fff7ed !important;
            border: 1.5px solid #fed7aa !important;
            border-radius: 6px !important;
            padding: 2px 4px !important;
            text-align: center !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: center !important;
            height: 30px !important;
        }

        .dark-theme .pos-grand-total-hero {
            background: rgba(255, 107, 0, 0.15) !important;
            border-color: rgba(255, 107, 0, 0.35) !important;
        }

        .pos-hero-amount {
            font-size: 13px !important;
            font-weight: 900 !important;
            color: #c2410c !important;
            line-height: 1 !important;
        }

        .dark-theme .pos-hero-amount {
            color: #ff6b00 !important;
        }

        .pos-action-buttons-col {
            width: 165px !important;
            min-width: 150px !important;
            max-width: 180px !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: space-between !important;
            gap: 4px !important;
            flex-shrink: 0 !important;
        }

        .pos-action-buttons-col .btn-pos-action {
            width: 100% !important;
            flex: 1 1 0 !important;
            min-height: 30px !important;
            margin: 0 !important;
            padding: 0 8px !important;
            font-size: 11.5px !important;
            font-weight: 800 !important;
            border-radius: 6px !important;
            white-space: nowrap !important;
        }

        /* Compact Header Bar */
        .pos-toggle-container {
            padding: 4px 8px !important;
            margin-bottom: 6px !important;
            border-radius: 10px !important;
            background: #1e1b4b !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1) !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 6px !important;
        }

        .pos-toggle-container .btn {
            padding: 4px 8px !important;
            font-size: 11.5px !important;
            height: 30px !important;
            border-radius: 6px !important;
        }

        /* Fixed POS bottom footer style */
        .pos-fixed-footer {
            display: none !important;
        }

        .pos-footer-summary {
            display: grid;
            grid-template-columns: repeat(8, 1fr);
            gap: 12px;
            margin-bottom: 12px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.02);
            transition: all 0.3s ease;
        }

        .dark-theme .pos-footer-summary {
            background: #1e293b;
            border-color: #334155;
            box-shadow: none;
        }

        .pos-summary-item {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 6px 10px;
            border-radius: 8px;
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            transition: all 0.2s ease;
        }

        .dark-theme .pos-summary-item {
            background: #0f172a;
            border-color: #1e293b;
        }

        .pos-summary-item:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        .pos-summary-item .summary-label {
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
            text-align: center;
        }

        .dark-theme .pos-summary-item .summary-label {
            color: #94a3b8;
        }

        .pos-summary-item .summary-value {
            font-size: 13px;
            font-weight: 800;
            color: #0f172a;
            text-align: center;
        }

        .dark-theme .pos-summary-item .summary-value {
            color: #f1f5f9;
        }

        .pos-summary-item.highlight-payable {
            background: #eff6ff;
            border-color: #bfdbfe;
        }

        .dark-theme .pos-summary-item.highlight-payable {
            background: #172554;
            border-color: #1e3a8a;
        }

        .pos-summary-item.highlight-payable .summary-value {
            color: #1d4ed8;
        }
        .dark-theme .pos-summary-item.highlight-payable .summary-value {
            color: #60a5fa;
        }

        .pos-footer-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
            width: 100%;
            max-width: 1600px;
            margin: 0 auto;
        }

        .btn-pos-footer {
            height: 55px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border: none;
            width: 100%;
        }

        .btn-pos-footer.btn-full-paid {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff !important;
        }
        .btn-pos-footer.btn-full-paid:hover {
            background: linear-gradient(135deg, #34d399, #10b981);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.35);
        }

        .btn-pos-footer.btn-full-due {
            background: linear-gradient(135deg, #c2410c, #7c2d12);
            color: #ffffff !important;
        }
        .btn-pos-footer.btn-full-due:hover {
            background: linear-gradient(135deg, #ea580c, #c2410c);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(194, 65, 12, 0.35);
        }

        .btn-pos-footer.btn-checkout {
            background: linear-gradient(135deg, #ff6b00, #ea580c);
            color: #ffffff !important;
        }
        .btn-pos-footer.btn-checkout:hover {
            background: linear-gradient(135deg, #ff8533, #ff6b00);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 107, 0, 0.35);
        }

        @media (max-width: 1200px) {
            .pos-footer-summary {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        @media (max-width: 768px) {
            .pos-fixed-footer {
                left: 0 !important;
                padding: 10px 15px;
            }
            .pos-footer-grid {
                gap: 10px;
            }
            .btn-pos-footer {
                height: 48px;
                font-size: 13px;
            }
            .pos-footer-summary {
                grid-template-columns: repeat(2, 1fr);
                gap: 8px;
                padding: 8px;
            }
            .pos-summary-item {
                padding: 4px 6px;
            }
            .pos-summary-item .summary-label {
                font-size: 10px;
            }
            .pos-summary-item .summary-value {
                font-size: 12px;
            }
        }

        /* Global Footer Hide for POS Page */
        footer, .footer {
            display: none !important;
        }


        /* Full Screen POS Mode Styles - Only applies in kiosk-mode */
        body.kiosk-mode header, 
        body.kiosk-mode footer,
        body.kiosk-mode .footer,
        body.kiosk-mode .breadcrumbbar {
            display: none !important;
        }

        /* If sidebar is explicitly hidden via eye toggle in kiosk mode */
        body.kiosk-mode #containerbar.sidebar-none .modern-sidebar {
            display: none !important;
        }
        body.kiosk-mode #containerbar.sidebar-none .rightbar {
            margin-left: 0 !important;
            padding: 0 !important;
            min-height: 100vh;
        }

        /* If sidebar is visible in kiosk-mode */
        body.kiosk-mode #containerbar:not(.sidebar-none) .modern-sidebar {
            display: flex !important;
        }
        body.kiosk-mode #containerbar:not(.sidebar-none) .rightbar {
            margin-left: 270px !important;
            padding: 0 !important;
            min-height: 100vh;
        }
        body.kiosk-mode #containerbar:not(.sidebar-none) #modernSidebar.mini ~ .rightbar {
            margin-left: 80px !important;
        }

        /* Navigation Toggles in Kiosk Mode */
        .kiosk-nav-toggles {
            display: none !important;
            align-items: center;
            gap: 4px;
            background: #ffffff;
            padding: 4px;
            border-radius: 50px;
            border: 1px solid #e2e8f0;
            margin-right: auto;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        }
        body.kiosk-mode .kiosk-nav-toggles {
            display: inline-flex !important;
        }
        body.dark-theme .kiosk-nav-toggles {
            background: #1e293b;
            border-color: #334155;
        }
        .kiosk-nav-btn {
            width: 32px !important;
            height: 32px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            border-radius: 50% !important;
            border: none !important;
            background: transparent !important;
            color: #64748b !important;
            transition: all 0.2s ease !important;
            cursor: pointer !important;
            padding: 0 !important;
            box-shadow: none !important;
        }
        .kiosk-nav-btn:hover {
            background: #f1f5f9 !important;
            color: #3b82f6 !important;
        }
        body.dark-theme .kiosk-nav-btn:hover {
            background: #334155 !important;
            color: #60a5fa !important;
        }

        /* POS Qty Plus/Minus Buttons Styling */
        .qty-minus-btn, .qty-plus-btn {
            border: 1px solid #cbd5e1 !important;
            background-color: #f8fafc !important;
            color: #475569 !important;
            transition: all 0.2s ease !important;
            cursor: pointer !important;
        }
        .qty-minus-btn:hover, .qty-plus-btn:hover {
            background-color: #e2e8f0 !important;
            color: #0f172a !important;
        }
        body.dark-theme .qty-minus-btn, body.dark-theme .qty-plus-btn {
            border: 1px solid #334155 !important;
            background-color: #1e293b !important;
            color: #94a3b8 !important;
        }
        body.dark-theme .qty-minus-btn:hover, body.dark-theme .qty-plus-btn:hover {
            background-color: #334155 !important;
            color: #f1f5f9 !important;
        }

        body.kiosk-mode #containerbar {
            padding: 0 !important;
            overflow-y: auto;
            overflow-x: hidden;
            height: 100vh;
        }

        /* Toggle Button Styling */
        .kiosk-toggle-btn {
            background: #f1f5f9;
            color: #475569;
            border: 1.5px solid #e2e8f0;
            width: 34px;
            height: 34px; 
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }
        .kiosk-toggle-btn:hover {
            background: #e2e8f0;
            color: #0f172a;
        }
        body.dark-theme .kiosk-toggle-btn {
            background: #1e293b;
            border-color: #334155;
            color: #94a3b8;
        }
        body.dark-theme .kiosk-toggle-btn:hover {
            background: #334155;
            color: #f1f5f9;
        }


        /* Ensure the main container takes full height */
        .flex-grow.w-full {
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Initializer Overlay */
        #pos-init-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.9);
            backdrop-blur: 8px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #fff;
            cursor: pointer;
            transition: opacity 0.4s ease;
        }
        #pos-init-overlay .init-content {
            text-align: center;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); opacity: 0.8; }
            50% { transform: scale(1.05); opacity: 1; }
            100% { transform: scale(1); opacity: 0.8; }
        }

        /* pos footer section start */

        .footerpos {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 280px;
            z-index: 1000;
        }

        .footerpos .footerpos_left {
            background: #0f172a !important;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);
            padding: 8px 12px;
            border-top-left-radius: 25px;
            border-bottom-left-radius: 25px;
            border: 1px solid #334155;
            border-right: none;
        }

        .footerpos .footerpos_left div {
            font-size: 20px;
            color: #fff;
            padding: 0 !important;
            font-weight: bold;
        }

        .footerpos_right {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
            padding: 8px 12px;
            border-top-right-radius: 25px;
            border-bottom-right-radius: 25px;
            border: 1px solid #047857;
            border-left: none;
        }

        .footerpos_right div {
            font-size: 18px;
            color: #fff;
            cursor: pointer;
            padding: 0 !important;
            font-weight: bold;
        }

        .productcss {
            cursor: pointer;
            height: 100% !important;
            border-radius: 12px !important;
            background: #fff;
            border: 1.2px solid #eaedf1;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 0 !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: space-between !important;
            text-align: center;
            margin-bottom: 0px;
            overflow: hidden !important;
            box-sizing: border-box !important;
        }
        /* Uniform Grid Spacing */
        #products .row > [class*="col-"] {
            padding: 4px !important;
        }
        .productcss:hover {
            box-shadow: 0 10px 20px rgba(0,0,0,0.08);
            border-color: #7c3aed;
            transform: translateY(-4px);
        }
        .productcss .product-head {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            height: 90px !important;
            min-height: 90px !important;
            max-height: 90px !important;
            display: block !important;
            overflow: hidden !important;
            border-top-left-radius: 11px !important;
            border-top-right-radius: 11px !important;
            border-bottom-left-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
            background: #f1f5f9 !important;
            position: relative !important;
        }
        .productcss .product-head img {
            height: 100% !important;
            width: 100% !important;
            max-height: 100% !important;
            max-width: 100% !important;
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
        .productcss .product-body {
            padding: 6px 8px 8px 8px !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }
        .productcss .product-name {
            font-size: 11px !important;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 0px !important;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.1;
            height: 24px;
        }
        .productcss .product-code {
            font-size: 10px !important;
            color: #718096;
            margin-bottom: 2px !important;
        }
        .productcss .stock-status {
            font-size: 9.5px !important;
            color: #4a5568;
            font-weight: 500;
        }

        /* Modern Pagination Styling */
        .pagination {
            gap: 3px !important;
            margin-top: 10px !important;
            margin-bottom: 0px !important;
            flex-wrap: nowrap;
            overflow-x: auto;
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
            padding-bottom: 5px;
        }
        .pagination::-webkit-scrollbar {
            display: none;
        }
        .pagination .page-item .page-link {
            border: 1px solid #e2e8f0 !important;
            border-radius: 8px !important;
            color: #4a5568 !important;
            font-size: 11px;
            font-weight: 600;
            padding: 4px 8px;
            transition: all 0.2s ease;
            background: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }
        .pagination .page-item.active .page-link {
            background: #000ce2 !important;
            border-color: #000ce2 !important;
            color: #fff !important;
            box-shadow: 0 4px 12px rgba(0, 12, 226, 0.25);
        }
        .pagination .page-item .page-link:hover:not(.active) {
            background: #f8f9fa !important;
            border-color: #cbd5e0 !important;
            color: #000ce2 !important;
            transform: translateY(-1px);
        }
        .pagination .page-item.disabled .page-link {
            background: #f1f5f9;
            color: #94a3b8 !important;
            border-color: #e2e8f0 !important;
        }

        /* Dark Mode Pagination */
        body.dark-theme .pagination .page-item .page-link {
            background: #2d3748;
            border-color: #4a5568 !important;
            color: #cbd5e0 !important;
        }
        body.dark-theme .pagination .page-item.active .page-link {
            background: #4f6ef7 !important;
            border-color: #4f6ef7 !important;
            color: #fff !important;
        }
        body.dark-theme .pagination .page-item.disabled .page-link {
            background: #1a202c;
            color: #4a5568 !important;
        }
        body.dark-theme .productcss {
            background: #1e2533 !important;
            border-color: #2d3748 !important;
        }
        body.dark-theme .productcss .product-name {
            color: #e2e8f0 !important;
        }
        body.dark-theme .productcss .product-code {
            color: #a0aec0 !important;
        }
        body.dark-theme .productcss .stock-status {
            color: #cbd5e0 !important;
        }

        /* Chrome, Safari, Edge, Opera */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Firefox */
        input[type=number] {
            -moz-appearance: textfield;
        }

        .table-responsive {
            overflow-x: auto;
        }

        /* Sidebar Toggle CSS */
        .pos-toggle-container {
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }
        
        .switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 24px;
            margin-left: 10px;
        }
        
        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 24px;
        }
        
        .slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        
        input:checked + .slider {
            background-color: #007bff;
        }
        
        input:checked + .slider:before {
            transform: translateX(26px);
        }

        .extra_btn, .btn, button, .footerpos_right div {
            cursor: pointer !important;
        }

        /* Sidebar Toggle CSS */
        #category-sidebar, #category-sidebar-alt {
            transition: all 0.3s ease;
        }
        #main-pos-area, #main-pos-area-alt {
            transition: all 0.3s ease;
        }
        .sidebar-hidden #category-sidebar, 
        .sidebar-hidden #category-sidebar-alt {
            display: none !important;
        }
        .sidebar-hidden #main-pos-area, 
        .sidebar-hidden #main-pos-area-alt {
            flex: 0 0 100% !important;
            max-width: 100% !important;
        }
        .category-toggle-btn {
            background: #6c757d;
            color: #fff;
            border: none;
            padding: 5px 15px;
            border-radius: 5px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 5px;
            font-weight: bold;
            font-size: 13px;
        }
        .ecommerce-sortby {
            margin-bottom: 5px !important;
        }
        .ecommerce-sortby label {
            margin-bottom: 3px !important;
        }
        #products {
            margin-top: 5px !important;
        }
        .category-toggle-btn:hover {
            background: #5a6268;
            color: #fff;
        }

        /* Global POS Input Height Reduction */
        .ecommerce-sortby .form-control,
        .ecommerce-sortby .select2-container--default .select2-selection--single,        .ecommerce-sortby .extra_btn, 
        .ecommerce-sortby .category-toggle-btn,
        .product_search,
        #product_search_scale,
        .barcod_style,
        .ifield .form-control,
        .bank-amount-input,
        .table .form-control {
            height: 34px !important;
            font-size: 13px !important;
            padding-top: 4px !important;
            padding-bottom: 4px !important;
        }
        
        .barcod_style {
            display: flex !important;
            align-items: center;
            justify-content: center;
        }
        
        /* Adjusting Select2 text and arrow for smaller height */
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 32px !important;
            padding-left: 10px !important;
        }
        
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 32px !important;
        }
        
        .ecommerce-sortby .extra_btn, 
        .ecommerce-sortby .category-toggle-btn {
            width: 36px !important;
            display: flex !important;
            align-items: center;
            justify-content: center;
            padding: 0 !important;
        }

        /* Modern Summary Panel - Compact Container overrides */
        .pos-summary-panel {
            background: transparent !important;
            border: none !important;
            margin-top: 10px;
            padding: 0 !important;
            box-shadow: none !important;
        }

        .pos-compact-container {
            display: flex;
            gap: 15px;
            width: 100%;
        }

        .pos-compact-card {
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 14px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
            display: flex;
            flex-direction: column;
            gap: 10px;
            transition: all 0.3s ease;
        }

        body.dark-theme .pos-compact-card {
            background: #1e293b;
            border-color: #334155;
            box-shadow: none;
        }

        .card-adjustments {
            flex: 0.95;
        }

        .card-transaction {
            flex: 1.05;
        }

        .card-title-compact {
            font-size: 11px;
            font-weight: 800;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            display: flex;
            align-items: center;
            border-bottom: 1.5px solid #f1f5f9;
            padding-bottom: 6px;
            margin-bottom: 2px;
        }

        body.dark-theme .card-title-compact {
            color: #94a3b8;
            border-bottom-color: #334155;
        }

        .compact-grid-2x2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .transaction-fields-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .transaction-note-field {
            grid-column: span 2;
        }

        .compact-pay-type {
            margin-bottom: 2px !important;
            gap: 8px !important;
        }

        .compact-pay-type .pay-type-opt {
            padding: 6px 12px !important;
            font-size: 12px !important;
            border-radius: 6px !important;
        }

        .compact-ifield-inline {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 6px;
        }

        .compact-ifield-inline .form-control {
            max-width: 140px;
        }

        .pos-summary-field {
            display: flex;
            flex-direction: column;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 8px 12px;
            transition: all 0.2s ease;
        }

        body.dark-theme .pos-summary-field {
            background: #0f172a;
            border-color: #1e293b;
        }

        .pos-summary-field:focus-within {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        .pos-summary-field label {
            font-size: 10px !important;
            font-weight: 700 !important;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px !important;
            height: 14px;
            display: flex;
            align-items: center;
        }

        body.dark-theme .pos-summary-field label {
            color: #94a3b8;
        }

        .pos-summary-field .form-control,
        .pos-summary-field input {
            border: none !important;
            background: transparent !important;
            padding: 0 !important;
            height: 24px !important;
            font-weight: 700 !important;
            font-size: 15px !important;
            color: #0f172a !important;
            box-shadow: none !important;
        }

        body.dark-theme .pos-summary-field .form-control,
        body.dark-theme .pos-summary-field input {
            color: #f1f5f9 !important;
            background: transparent !important;
        }

        /* Prevent autocomplete white background */
        .pos-summary-field input:-webkit-autofill,
        .pos-summary-field input:-webkit-autofill:hover, 
        .pos-summary-field input:-webkit-autofill:focus, 
        .pos-summary-field input:-webkit-autofill:active {
            -webkit-text-fill-color: #0f172a !important;
            transition: background-color 5000s ease-in-out 0s;
        }
        body.dark-theme .pos-summary-field input:-webkit-autofill,
        body.dark-theme .pos-summary-field input:-webkit-autofill:hover, 
        body.dark-theme .pos-summary-field input:-webkit-autofill:focus, 
        body.dark-theme .pos-summary-field input:-webkit-autofill:active {
            -webkit-text-fill-color: #f1f5f9 !important;
            transition: background-color 5000s ease-in-out 0s;
        }

        /* Highlight grand total in adjustments */
        .pos-summary-field.highlight-grand {
            background: #eff6ff;
            border-color: #bfdbfe;
        }

        body.dark-theme .pos-summary-field.highlight-grand {
            background: #172554;
            border-color: #1e3a8a;
        }

        .pos-summary-field.highlight-grand .form-control {
            color: #2563eb !important;
        }

        body.dark-theme .pos-summary-field.highlight-grand .form-control {
            color: #60a5fa !important;
        }

        /* Payment Type Radio Pills styling */
        .pay-type-row {
            display: flex;
            gap: 12px;
            margin-bottom: 12px;
            border-bottom: none;
            padding: 0;
            background: transparent !important;
        }
        .pay-type-opt {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px 16px;
            background: #f1f5f9;
            border: 1.5px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            color: #475569;
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: center;
        }
        body.dark-theme .pay-type-opt {
            background: #1e293b;
            border-color: #334155;
            color: #cbd5e1;
        }
        .pay-type-opt input[type="radio"] {
            display: none !important;
        }
        .pay-type-opt:has(input:checked) {
            background: #2563eb !important;
            border-color: #1d4ed8 !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }
        body.dark-theme .pay-type-opt:has(input:checked) {
            background: #3b82f6 !important;
            border-color: #2563eb !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        @media (max-width: 768px) {
            .pos-compact-container {
                flex-direction: column;
                gap: 12px;
            }
        }

        /* Inline unit styles inside quantity textbox */
        .quantity-input-wrapper {
            position: relative;
            display: inline-flex;
            align-items: center;
            width: 100%;
            min-width: 90px;
        }
        .quantity-input-wrapper .quantity-input {
            padding-right: 32px !important;
            width: 100%;
            text-align: center;
            font-weight: 700;
        }
        .quantity-input-wrapper .quantity-unit {
            position: absolute;
            right: 8px;
            font-size: 10px;
            font-weight: 800;
            color: #64748b;
            pointer-events: none;
            text-transform: uppercase;
        }
        body.dark-theme .quantity-input-wrapper .quantity-unit {
            color: #94a3b8;
        }
        .pos-grand-total-value {
            font-size: 22px;
            font-weight: 800;
            color: #000ce2;
            padding: 4px 12px;
            background: #eef1ff;
            border-radius: 8px;
            border: 1.5px solid #c7d7ff;
            min-width: 130px;
            text-align: right;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }
        .pos-action-section {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .btn-pay-now {
            height: 38px;
            padding: 0 20px;
            background: linear-gradient(135deg, #12b76a, #0d9f5a);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.25s ease;
            box-shadow: 0 4px 14px rgba(18,183,106,0.3);
            white-space: nowrap;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            line-height: 1;
        }
        .btn-pay-now:hover {
            background: linear-gradient(135deg, #0d9f5a, #0a8a4d);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(18,183,106,0.45);
        }
        .pos-action-section {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* General Font Size Reductions */
        .table thead th {
            font-size: 14px !important;
            padding: 8px 4px !important;
        }
        .table tbody td {
            font-size: 13px !important;
            padding: 6px 4px !important;
            vertical-align: middle !important;
        }
        /* Hide spin buttons for input number */
        .table input::-webkit-outer-spin-button,
        .table input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .table input[type=number] {
            -moz-appearance: textfield;
        }

        .table tbody td input.form-control,
        .table tbody td select.form-control {
            font-size: 13px !important;
            height: 34px !important;
            color: #0f172a !important;
            font-weight: 600 !important;
            border: 1px solid #cbd5e1 !important;
            background-color: #ffffff !important;
            border-radius: 4px !important;
            text-align: center !important;
            padding: 4px 6px !important;
            transition: all 0.2s ease !important;
            width: 100% !important;
        }
        .table tbody td input.form-control:focus,
        .table tbody td select.form-control:focus {
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2) !important;
            background-color: #ffffff !important;
        }
        /* Style for readonly/disabled fields like subtotal to be clear and prominent */
        .table tbody td input.form-control[readonly],
        .table tbody td input.form-control[disabled] {
            background-color: #f1f5f9 !important;
            border-color: #cbd5e1 !important;
            color: #1e3a8a !important;
            font-weight: 700 !important;
            cursor: not-allowed !important;
        }
        /* Style for input group containing quantity and unit badge */
        .table tbody td .input-group {
            flex-wrap: nowrap !important;
        }
        .table tbody td .input-group-text {
            font-size: 11px !important;
            padding: 0 8px !important;
            background-color: #e2e8f0 !important;
            color: #334155 !important;
            border: 1px solid #cbd5e1 !important;
            border-left: none !important;
            font-weight: 600 !important;
            display: flex;
            align-items: center;
            height: 34px !important;
            border-radius: 0 4px 4px 0 !important;
        }
        .table tbody td .input-group .quantity-input {
            border-radius: 4px 0 0 4px !important;
        }

        /* ======= DARK MODE OVERRIDES ======= */
        body.dark-theme .table tbody td input.form-control,
        body.dark-theme .table tbody td select.form-control {
            color: #f8fafc !important;
            background-color: #1e293b !important;
            border-color: #475569 !important;
        }
        body.dark-theme .table tbody td input.form-control[readonly],
        body.dark-theme .table tbody td input.form-control[disabled] {
            background-color: #0f172a !important;
            border-color: #334155 !important;
            color: #38bdf8 !important;
        }
        body.dark-theme .table tbody td .input-group-text {
            background-color: #334155 !important;
            color: #cbd5e1 !important;
            border-color: #475569 !important;
        }
        .ecommerce-sortby label {
            font-size: 13px !important;
        }
        .ecommerce-sortby .form-control, 
        .ecommerce-sortby .select2-container--default .select2-selection--single {
            font-size: 14px !important;
        }
        .input-group-text {
            font-size: 13px !important;
            padding: 0 8px !important;
        }

        /* ======= DARK MODE OVERRIDES ======= */
        body.dark-theme .pos-summary-panel {
            background: #1e2533 !important;
            border-color: #2d3748 !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3) !important;
        }
        body.dark-theme .pos-summary-field label {
            color: #a0aec0 !important;
        }
        body.dark-theme .pos-summary-field .form-control {
            background: #2d3748 !important;
            border-color: #4a5568 !important;
            color: #e2e8f0 !important;
        }
        body.dark-theme .pos-summary-field .form-control[readonly] {
            background: #1a2340 !important;
            border-color: #3b5bdb !important;
            color: #90cdf4 !important;
        }
        body.dark-theme .pos-summary-field .form-control:focus {
            background: #2d3748 !important;
            border-color: #5c7cfa !important;
            box-shadow: 0 0 0 3px rgba(92,124,250,0.2) !important;
        }
        body.dark-theme .grand-total-label {
            color: #90cdf4 !important;
        }
        body.dark-theme .category-toggle-btn {
            background: #4a5568 !important;
            color: #e2e8f0 !important;
        }
        body.dark-theme .category-toggle-btn:hover {
            background: #5a6578 !important;
        }
        /* Dark mode table rows */
        body.dark-theme tbody tr {
            background: #2d3748 !important;
            color: #e2e8f0 !important;
        }
        body.dark-theme tbody tr td {
            color: #e2e8f0 !important;
            border-color: #4a5568 !important;
        }
        body.dark-theme .table-striped tbody tr:nth-of-type(odd) {
            background: #263044 !important;
        }
        body.dark-theme .form-control {
            background: #2d3748 !important;
            border-color: #4a5568 !important;
            color: #e2e8f0 !important;
        }
        body.dark-theme .cart-search-header,
        body.dark-theme .cart-head,
        body.dark-theme .cart-container {
            background: transparent !important;
        }
        /* Light mode explicit — ensure white mode stays clean */
        body:not(.dark-theme) .pos-summary-panel {
            background: #ffffff;
            border-color: #e9ecef;
        }
        body:not(.dark-theme) .pos-summary-field .form-control {
            background: #f8f9fa;
            color: #1a1a2e;
        }

        /* Responsive Fixes */
        @media (max-width: 768px) {
            .invoice-contentbar {
                padding: 10px !important;
                margin-top: 5px;
                height: auto !important;
                overflow: visible !important;
                padding-bottom: 240px !important;
            }
            #pos-row-container, #pos-row-container-alt {
                flex-direction: column !important;
                height: auto !important;
                overflow: visible !important;
            }
            .main-pos-col, .sidebar-pos-col {
                flex: 0 0 100% !important;
                max-width: 100% !important;
                height: auto !important;
                margin-bottom: 20px !important;
            }
            body:not(.kiosk-mode) .main-pos-col,
            body:not(.kiosk-mode) .sidebar-pos-col {
                height: auto !important;
            }
            .main-pos-col .card.card_top,
            .sidebar-pos-col .card.card_top {
                height: auto !important;
                overflow: visible !important;
            }
            .table-responsive {
                height: auto !important;
                max-height: 400px !important;
                min-height: auto !important;
                overflow-y: auto !important;
            }
            .sidebar-pos-col #products {
                height: auto !important;
                max-height: 500px !important;
                overflow-y: auto !important;
            }
            .checkout-actions-row {
                flex-direction: column !important;
                align-items: stretch !important;
                gap: 12px !important;
            }
            .payment-button-group {
                justify-content: space-between !important;
                max-width: 100% !important;
                width: 100% !important;
                flex-wrap: nowrap !important;
                gap: 6px !important;
            }
            .btn-pos-action {
                flex: 1 1 0% !important;
                min-width: 0 !important;
                justify-content: center !important;
                padding: 0 4px !important;
                font-size: 10px !important;
                height: 38px !important;
                white-space: nowrap !important;
            }
            .btn-pos-action i {
                margin-right: 3px !important;
                font-size: 10px !important;
            }
            .pos-summary-banner {
                grid-template-columns: repeat(2, 1fr) !important;
            }
            .pos-summary-banner-item::after {
                display: none !important;
            }
            .cart-container {
                padding: 10px !important;
            }
            .pos-summary-panel {
                padding: 15px !important;
                margin-top: 15px;
            }
            .pos-summary-section {
                padding: 0 !important;
            }
            .pos-summary-field {
                margin-bottom: 15px !important;
            }
            .btn-pay-now {
                width: 100% !important;
                margin-top: 10px;
            }
            .grand-total-section {
                padding: 15px !important;
            }
            .grand-total-label {
                font-size: 16px !important;
            }
            .estimated_amount {
                font-size: 24px !important;
            }
            .ecommerce-sortby .col-md-3, 
            .ecommerce-sortby .col-md-8, 
            .ecommerce-sortby .col-md-1 {
                margin-bottom: 10px;
            }
            #category-sidebar, #category-sidebar-alt {
                margin-top: 20px;
            }
            .category-toggle-btn {
                display: none !important;
            }
            .sidebar-hidden #category-sidebar,
            .sidebar-hidden #category-sidebar-alt {
                display: block !important;
            }
            .table-responsive .table th, 
            .table-responsive .table td {
                white-space: nowrap !important;
                min-width: 80px;
            }
            .header_style_left {
                min-width: 150px !important;
            }
            .hide-on-mobile {
                display: none !important;
            }

            /* Summary Panel Responsiveness */
            .pos-summary-panel .summary-row {
                flex-direction: column !important;
                align-items: stretch !important;
                gap: 12px !important;
            }
            .pos-summary-field {
                width: 100% !important;
                flex: 1 1 auto !important;
                min-width: 0 !important;
                margin-bottom: 5px !important;
            }
            .pos-action-section {
                width: 100% !important;
            }
            .btn-pay-now {
                width: 100% !important;
                justify-content: center !important;
            }
            .pos-grand-total-value {
                width: 100% !important;
                justify-content: center !important;
                min-width: 0 !important;
            }
        }
        @media (max-width: 576px) {
            .ecommerce-sortby {
                flex-wrap: wrap !important;
                gap: 5px !important;
            }
            .ecommerce-sortby .col-auto {
                flex: 0 0 auto !important;
                max-width: none !important;
                margin-bottom: 5px !important;
            }
            .ecommerce-sortby .col {
                flex: 0 0 100% !important;
                max-width: 100% !important;
                margin-bottom: 5px !important;
            }
            .ecommerce-sortby div[style*="width: 115px"] {
                width: auto !important;
            }
            .select2-container {
                width: 100% !important;
            }
            .ecommerce-sortby .d-flex {
                width: 100%;
            }
        }

        /* ===== Inline Payment Panel ===== */
        #inline-payment-panel {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            margin-top: 10px;
            overflow: hidden;
            animation: slideDown 0.25s ease;
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .inline-payment-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 16px;
            background: linear-gradient(135deg, #0f172a, #1e3a8a);
            color: #fff;
            font-size: 14px;
            font-weight: 600;
        }
        .inline-payment-close {
            background: rgba(255,255,255,0.15);
            border: none;
            color: #fff;
            border-radius: 6px;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.2s;
        }
        .inline-payment-close:hover { background: rgba(255,255,255,0.25); }

        .pay-type-row {
            display: flex;
            gap: 16px;
            padding: 10px 16px;
            background: #f1f5f9;
            border-bottom: 1px solid #e2e8f0;
        }
        .pay-type-opt {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            cursor: pointer;
        }

        .inline-pay-body {
            display: flex;
            gap: 0;
        }
        .inline-pay-inputs {
            flex: 1;
            padding: 12px 14px;
            border-right: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .inline-pay-summary {
            flex: 1;
            padding: 12px 14px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .ifield { display: flex; flex-direction: column; }
        .ifield label, .ifield-label {
            font-size: 10px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 3px;
        }
        .ifield .form-control, .ifield textarea {
            font-size: 13px;
            border-radius: 7px;
            border: 1.5px solid #e2e8f0;
            background: #fff;
            padding: 5px 10px;
            height: 34px;
        }
        .ifield textarea { height: auto; resize: none; }
        .ifield-inline {
            flex-direction: row;
            align-items: center;
            gap: 8px;
        }
        .ifield-bank-name {
            flex: 1;
            font-size: 12px;
            font-weight: 600;
            color: #334155;
        }
        .ifield-inline .form-control { max-width: 110px; }

        .pay-summary-title {
            font-size: 12px;
            font-weight: 800;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
            padding-bottom: 6px;
            border-bottom: 2px solid #e2e8f0;
        }
        .pay-detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 3px 0;
            font-size: 12px;
            color: #475569;
            border-bottom: 1px dashed #f1f5f9;
        }
        .pay-detail-row strong { font-size: 12px; }
        .pay-detail-highlight {
            background: #eff6ff;
            border-radius: 6px;
            padding: 5px 8px !important;
            margin: 4px 0;
            border-bottom: none !important;
        }
        .pay-action-row {
            display: flex;
            gap: 8px;
            margin-top: 8px;
        }
        .btn-full-paid {
            flex: 1;
            padding: 6px 10px;
            background: #ecfdf5;
            color: #059669;
            border: 1.5px solid #a7f3d0;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-full-paid:hover { background: #d1fae5; }
        .btn-full-due {
            flex: 1;
            padding: 6px 10px;
            background: #fef2f2;
            color: #dc2626;
            border: 1.5px solid #fecaca;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-full-due:hover { background: #fee2e2; }
        .btn-checkout {
            width: 100%;
            margin-top: 10px;
            padding: 10px;
            background: linear-gradient(135deg, #0f172a, #1d4ed8);
            color: #fff;
            border: none;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(29,78,216,0.3);
            transition: all 0.2s;
        }
        .btn-checkout:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(29,78,216,0.4);
        }

        /* ===== Dark Mode Fixes for Unified Payment Panel ===== */
        body.dark-theme .pos-summary-panel {
            background: #1e293b;
            border-color: #334155;
            box-shadow: none;
        }
        body.dark-theme .pos-summary-field label,
        body.dark-theme .ifield label, 
        body.dark-theme .ifield-label {
            color: #94a3b8;
        }
        body.dark-theme .pos-summary-field .form-control,
        body.dark-theme .ifield .form-control, 
        body.dark-theme .ifield textarea {
            background: #0f172a;
            border-color: #334155;
            color: #f1f5f9;
        }
        body.dark-theme .pos-summary-field .form-control:focus,
        body.dark-theme .ifield .form-control:focus, 
        body.dark-theme .ifield textarea:focus {
            background: #1e293b;
            color: #fff;
        }
        body.dark-theme .unified-checkout-top {
            border-bottom-color: #334155 !important;
        }
        body.dark-theme .pay-type-opt {
            color: #cbd5e1;
        }
        body.dark-theme .inline-pay-inputs {
            border-right-color: #334155 !important;
        }
        body.dark-theme .ifield-bank-name {
            color: #cbd5e1;
        }
        body.dark-theme .pay-summary-title {
            color: #f1f5f9;
            border-bottom-color: #334155;
        }
        body.dark-theme .pay-detail-row {
            color: #94a3b8;
            border-bottom-color: #334155;
        }
        body.dark-theme .pay-detail-row strong {
            color: #e2e8f0;
        }
        body.dark-theme .pay-detail-highlight {
            background: #0f172a;
            border: 1px solid #334155 !important;
        }
        body.dark-theme .btn-full-paid {
            background: #064e3b;
            color: #34d399;
            border-color: #065f46;
        }
        body.dark-theme .btn-full-paid:hover {
            background: #065f46;
        }
        body.dark-theme .btn-full-due {
            background: #7f1d1d;
            color: #f87171;
            border-color: #991b1b;
        }
        body.dark-theme .btn-full-due:hover {
            background: #991b1b;
        }

        /* POS Toggle Container Styling (Light & Dark Mode visibility) */
        .pos-toggle-container span.text-white {
            color: #334155 !important;
        }
        body.dark-theme .pos-toggle-container span.text-white {
            color: #f1f5f9 !important;
        }

        /* Light Mode Buttons */
        body:not(.dark-theme) .pos-toggle-container .btn-warning {
            background-color: #ffa800 !important;
            border-color: #ffa800 !important;
            color: #ffffff !important;
        }
        body:not(.dark-theme) .pos-toggle-container .btn-info {
            background-color: #17a2b8 !important;
            border-color: #17a2b8 !important;
            color: #ffffff !important;
        }
        body:not(.dark-theme) .pos-toggle-container .btn-success {
            background-color: #28a745 !important;
            border-color: #28a745 !important;
            color: #ffffff !important;
        }
        body:not(.dark-theme) .pos-toggle-container .btn-dark {
            background-color: #343a40 !important;
            border-color: #343a40 !important;
            color: #ffffff !important;
        }

        /* Hover States for Light Mode Buttons */
        body:not(.dark-theme) .pos-toggle-container .btn-warning:hover {
            background-color: #e69700 !important;
            border-color: #e69700 !important;
        }
        body:not(.dark-theme) .pos-toggle-container .btn-info:hover {
            background-color: #138496 !important;
            border-color: #117a8b !important;
        }
        body:not(.dark-theme) .pos-toggle-container .btn-success:hover {
            background-color: #218838 !important;
            border-color: #1e7e34 !important;
        }
        body:not(.dark-theme) .pos-toggle-container .btn-dark:hover {
            background-color: #23272b !important;
            border-color: #1d2124 !important;
        }

        /* Dark Mode Buttons */
        body.dark-theme .pos-toggle-container .btn-warning {
            background-color: #e69700 !important;
            border-color: #e69700 !important;
            color: #ffffff !important;
        }
        body.dark-theme .pos-toggle-container .btn-info {
            background-color: #117a8b !important;
            border-color: #117a8b !important;
            color: #ffffff !important;
        }
        body.dark-theme .pos-toggle-container .btn-success {
            background-color: #1e7e34 !important;
            border-color: #1e7e34 !important;
            color: #ffffff !important;
        }
        body.dark-theme .pos-toggle-container .btn-dark {
            background-color: #1d2124 !important;
            border-color: #1d2124 !important;
            color: #ffffff !important;
        }

        /* ==================== POS PREMIUM DARK THEME OVERRIDES ==================== */

        /* Page Background & Workspace */
        body, .rightbar, #containerbar, .invoice-contentbar {
            background-color: #0d1220 !important;
            color: #f1f5f9 !important;
        }

        /* Sidebar override for main app */
        body.kiosk-mode .rightbar {
            background-color: #0d1220 !important;
        }

        /* Lock layout to viewport height & hide browser scrollbars (high specificity) */
        html, body, body.bg-slate-50, body.dark-theme, body.kiosk-mode {
            height: 100vh !important;
            overflow: hidden !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        #containerbar, body #containerbar {
            height: 100vh !important;
            overflow: hidden !important;
        }
        .rightbar, body .rightbar {
            height: 100vh !important;
            overflow: hidden !important;
            display: flex !important;
            flex-direction: column !important;
        }
        .rightbar > .flex-grow.w-full, body .rightbar > .flex-grow.w-full {
            flex: 1 !important;
            min-height: 0 !important;
            display: flex !important;
            flex-direction: column !important;
            height: auto !important;
            overflow: hidden !important;
        }
        body.kiosk-mode .rightbar > .flex-grow.w-full {
            height: 100vh !important;
        }

        /* Card Overrides & Full Height Layout Locking */
        .invoice-contentbar .card.card_top, 
        .invoice-contentbar .card {
            border-radius: 12px !important;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15) !important;
        }
        .invoice-contentbar {
            display: flex !important;
            flex-direction: column !important;
            height: 100% !important;
            overflow: hidden !important;
            padding: 10px 10px 0 10px !important;
            margin: 0 !important;
            flex: 1 !important;
            min-height: 0 !important;
        }
        body:not(.kiosk-mode) .invoice-contentbar {
            height: 100% !important;
        }
        #pos-row-container, #pos-row-container-alt {
            display: flex !important;
            flex: 1 1 0% !important;
            min-height: 0 !important;
            margin: 0 -10px !important;
        }
        .main-pos-col {
            height: 100% !important;
            display: flex !important;
            flex-direction: column !important;
            min-height: 0 !important;
        }
        body:not(.kiosk-mode) .main-pos-col {
            height: 100% !important;
        }
        .main-pos-col .card.card_top {
            height: 100% !important;
            flex: 1 1 0% !important;
            min-height: 0 !important;
            display: flex !important;
            flex-direction: column !important;
            overflow-y: auto !important;
            margin-bottom: 0 !important;
        }
        #payment_form {
            height: 100% !important;
            flex: 1 1 0% !important;
            min-height: 0 !important;
            display: flex !important;
            flex-direction: column !important;
            overflow: visible !important;
        }
        .cart-container {
            height: 100% !important;
            flex: 1 1 0% !important;
            min-height: 0 !important;
            display: flex !important;
            flex-direction: column !important;
            overflow: visible !important;
        }
        .cart-search-header {
            display: flex !important;
            flex-direction: column !important;
            flex: 0 0 auto !important;
            overflow: visible !important;
        }
        .cart-head {
            display: flex !important;
            flex-direction: column !important;
            flex: 1 1 0% !important;
            min-height: 0 !important;
            overflow: visible !important;
        }
        .table-responsive {
            flex: 1 1 0% !important;
            min-height: 150px !important;
            overflow-y: auto !important;
            margin-bottom: 15px !important;
            border-radius: 8px !important;
        }
        .pos-summary-panel {
            margin-top: auto !important;
            z-index: 10 !important;
            padding-top: 10px !important;
            flex: 0 0 auto !important;
        }
        
        .sidebar-pos-col {
            height: 100% !important;
            display: flex;
            flex-direction: column !important;
            min-height: 0 !important;
        }
        body:not(.kiosk-mode) .sidebar-pos-col {
            height: 100% !important;
        }
        .sidebar-pos-col .card.card_top {
            flex: 1 1 0% !important;
            min-height: 0 !important;
            display: flex !important;
            flex-direction: column !important;
        }

        .card-body {
            padding: 15px !important;
            display: flex !important;
            flex-direction: column !important;
            flex: 1 1 0% !important;
            min-height: 0 !important;
        }

        /* Make only products area scroll internally on right sidebar */
        .sidebar-pos-col #products {
            flex: 1 1 0% !important;
            min-height: 0 !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            padding-right: 5px;
        }

        /* Responsive CSS Grid for Products to prevent squishing at 100% zoom */
        #products .row {
            display: grid !important;
            grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)) !important;
            gap: 10px !important;
            margin: 0 !important;
            width: 100% !important;
        }
        #products .row > [class*="col-"] {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            padding: 0 !important;
        }

        /* Custom scrollbar for products list */
        .sidebar-pos-col #products::-webkit-scrollbar {
            width: 6px !important;
        }
        .sidebar-pos-col #products::-webkit-scrollbar-track {
            background: transparent !important;
        }
        .sidebar-pos-col #products::-webkit-scrollbar-thumb {
            border-radius: 3px !important;
        }
        body.dark-theme .sidebar-pos-col #products::-webkit-scrollbar-thumb {
            background: #242f49 !important;
        }
        body:not(.dark-theme) .sidebar-pos-col #products::-webkit-scrollbar-thumb {
            background: #cbd5e1 !important;
        }

        /* Top Status/Toggles Bar */
        .pos-toggle-container {
            display: flex !important;
            align-items: center !important;
            flex-wrap: wrap !important;
            gap: 8px !important;
            margin-bottom: 15px !important;
            justify-content: center !important;
        }

        #online_status {
            background-color: #10b981 !important;
            border: 1px solid #10b981 !important;
            color: #ffffff !important;
            border-radius: 6px !important;
            padding: 6px 12px !important;
            font-size: 13px !important;
            font-weight: 700 !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
            margin: 0 !important;
            text-transform: uppercase !important;
        }

        #online_status i {
            animation: blink-animation 1.5s infinite;
        }

        @keyframes blink-animation {
            0% { opacity: 0.3; }
            50% { opacity: 1; }
            100% { opacity: 0.3; }
        }

        .pos-toggle-container .btn {
            height: 34px !important;
            padding: 0 14px !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            border-radius: 6px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 6px !important;
            transition: all 0.2s ease !important;
            text-transform: capitalize !important;
        }

        .pos-toggle-container .btn-warning {
            background: transparent !important;
            border: 1.5px solid #f59e0b !important;
            color: #f59e0b !important;
        }
        .pos-toggle-container .btn-warning:hover {
            background: #f59e0b !important;
            color: #ffffff !important;
        }

        .pos-toggle-container .btn-info {
            background: transparent !important;
            border: 1.5px solid #06b6d4 !important;
            color: #06b6d4 !important;
        }
        .pos-toggle-container .btn-info:hover {
            background: #06b6d4 !important;
            color: #ffffff !important;
        }

        .pos-toggle-container .btn-success {
            background: transparent !important;
            border: 1.5px solid #10b981 !important;
            color: #10b981 !important;
        }
        .pos-toggle-container .btn-success:hover {
            background: #10b981 !important;
            color: #ffffff !important;
        }

        .pos-toggle-container .btn-dark {
            background: transparent !important;
            border: 1.5px solid #ef4444 !important;
            color: #ef4444 !important;
        }
        .pos-toggle-container .btn-dark:hover {
            background: #ef4444 !important;
            color: #ffffff !important;
        }

        .pos-toggle-container span.text-white {
            color: #94a3b8 !important;
            font-size: 12px !important;
        }

        .switch {
            margin-bottom: 0 !important;
        }

        /* Date and Customer Row */
        .ecommerce-sortby {
            margin-bottom: 15px !important;
        }

        #date, .ecommerce-sortby input[type="date"] {
            border-radius: 6px !important;
            height: 38px !important;
            font-size: 13px !important;
            padding: 6px 10px !important;
            width: 100% !important;
        }

        .select2-container--default .select2-selection--single {
            border-radius: 6px !important;
            height: 38px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 36px !important;
            padding-left: 12px !important;
            font-size: 13px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px !important;
        }

        .extra_btn {
            background: linear-gradient(135deg, #ff6b00 0%, #ea580c 100%) !important;
            background-color: #ff6b00 !important;
            border: none !important;
            color: #ffffff !important;
            border-radius: 6px !important;
            height: 38px !important;
            width: 38px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            transition: all 0.2s ease !important;
            box-shadow: 0 2px 6px rgba(255, 107, 0, 0.3) !important;
        }

        .extra_btn:hover {
            background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%) !important;
            background-color: #ea580c !important;
            transform: translateY(-1px);
        }

        /* Barcode Scanner Input Group */
        .input-group-prepend .barcod_style {
            border-right: none !important;
            border-radius: 6px 0 0 6px !important;
            height: 38px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        .product_search {
            border-radius: 0 6px 6px 0 !important;
            height: 38px !important;
            font-size: 14px !important;
        }

        .product_search:focus {
            border-color: #3b82f6 !important;
            box-shadow: none !important;
        }

        /* Cart Table Layout */
        .table {
            border: none !important;
            margin-bottom: 0 !important;
            width: 100% !important;
        }

        .table thead th {
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.6px !important;
            border-top: none !important;
            font-size: 12px !important;
            padding: 12px 10px !important;
        }

        .table tbody tr {
            transition: background-color 0.15s ease !important;
        }

        .table tbody tr td,
        .table tbody tr td:first-child,
        .table tbody tr td:last-child,
        .table_data_style_left,
        .table_data_style_right {
            border-radius: 0px !important;
        }

        .table tbody td {
            border-top: none !important;
            font-size: 13px !important;
            padding: 10px 8px !important;
            vertical-align: middle !important;
        }

        .table tbody td input.form-control,
        .table tbody td select.form-control {
            font-size: 13px !important;
            font-weight: 600 !important;
            border-radius: 6px !important;
            text-align: center !important;
            padding: 4px 6px !important;
            height: 32px !important;
        }

        .table tbody td input.form-control[readonly] {
            cursor: not-allowed !important;
        }

        .table tbody td .btn-danger {
            background-color: #ef4444 !important;
            border: none !important;
            color: #ffffff !important;
            padding: 6px 10px !important;
            border-radius: 6px !important;
            font-size: 12px !important;
            transition: background-color 0.2s !important;
        }

        .table tbody td .btn-danger:hover {
            background-color: #dc2626 !important;
        }

        /* Checkout inputs single horizontal row */
        .checkout-input-row {
            display: grid !important;
            grid-template-columns: repeat(8, 1fr) !important;
            gap: 10px !important;
            margin-bottom: 15px !important;
            align-items: end !important;
        }

        @media (max-width: 1024px) {
            .checkout-input-row {
                grid-template-columns: repeat(4, 1fr) !important;
            }
        }

        @media (max-width: 576px) {
            .checkout-input-row {
                grid-template-columns: repeat(2, 1fr) !important;
            }
        }

        .checkout-col {
            display: flex !important;
            flex-direction: column !important;
        }

        .checkout-col label {
            font-size: 10px !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.6px !important;
            margin-bottom: 4px !important;
        }

        .checkout-col .form-control,
        .checkout-col select {
            border-radius: 6px !important;
            height: 38px !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            padding: 6px 10px !important;
            width: 100% !important;
        }

        .checkout-col .form-control:focus {
            border-color: #3b82f6 !important;
            box-shadow: none !important;
        }

        /* Grand Total display column in row */
        .checkout-col.grand-total-col {
            display: flex !important;
            flex-direction: column !important;
        }

        .grand-total-box {
            border-radius: 6px !important;
            height: 38px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: flex-end !important;
            padding: 0 12px !important;
            font-size: 16px !important;
            font-weight: 800 !important;
            text-align: right !important;
        }

        /* Payment actions row (Options on left, actions on right) */
        .checkout-actions-row {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            margin-bottom: 20px !important;
            flex-wrap: wrap !important;
            gap: 15px !important;
            width: 100% !important;
        }

        /* Single/Multiple account selectors */
        .payment-type-selectors {
            display: flex !important;
            gap: 15px !important;
            align-items: center !important;
        }

        .payment-type-selectors label {
            display: flex !important;
            align-items: center !important;
            gap: 8px !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            margin-bottom: 0 !important;
            cursor: pointer !important;
        }

        .payment-type-selectors input[type="radio"] {
            appearance: none !important;
            -webkit-appearance: none !important;
            width: 16px !important;
            height: 16px !important;
            border-radius: 50% !important;
            display: inline-block !important;
            position: relative !important;
            cursor: pointer !important;
            vertical-align: middle !important;
            outline: none !important;
        }

        .payment-type-selectors input[type="radio"]:checked::after {
            content: "" !important;
            position: absolute !important;
            top: 3px !important;
            left: 3px !important;
            width: 6px !important;
            height: 6px !important;
            border-radius: 50% !important;
        }

        /* Checkout Button Row */
        .payment-button-group {
            display: flex !important;
            gap: 12px !important;
            align-items: center !important;
            flex: 1 !important;
            justify-content: flex-end !important;
            max-width: 650px !important;
        }

        .btn-pos-action {
            height: 48px !important;
            padding: 0 24px !important;
            border-radius: 8px !important;
            font-size: 15px !important;
            font-weight: 900 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;
            border: none !important;
            cursor: pointer !important;
            transition: all 0.2s ease !important;
            color: #ffffff !important;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.12) !important;
            flex: 1 !important;
            min-width: 120px !important;
            max-width: 220px !important;
        }

        .btn-pos-action.btn-full-paid {
            background-color: #10b981 !important;
        }
        .btn-pos-action.btn-full-paid:hover {
            background-color: #059669 !important;
            transform: translateY(-1px) !important;
        }

        .btn-pos-action.btn-full-due {
            background: linear-gradient(135deg, #c2410c 0%, #7c2d12 100%) !important;
            background-color: #c2410c !important;
            color: #ffffff !important;
        }
        .btn-pos-action.btn-full-due:hover {
            background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%) !important;
            background-color: #9a3412 !important;
            transform: translateY(-1px) !important;
        }

        .btn-pos-action.btn-checkout {
            background: linear-gradient(135deg, #ff6b00 0%, #ea580c 100%) !important;
            background-color: #ff6b00 !important;
            color: #ffffff !important;
        }
        .btn-pos-action.btn-checkout:hover {
            background: linear-gradient(135deg, #ff8533 0%, #ff6b00 100%) !important;
            background-color: #ea580c !important;
            transform: translateY(-1px) !important;
        }

        /* Summary Banner Block */
        .pos-summary-banner {
            display: grid !important;
            grid-template-columns: repeat(4, 1fr) !important;
            border-radius: 8px !important;
            padding: 0 !important;
            margin-top: 15px !important;
            overflow: hidden !important;
        }

        .pos-summary-banner-item {
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 12px !important;
            text-align: center !important;
            position: relative !important;
        }

        .pos-summary-banner-item:not(:last-child)::after {
            content: "" !important;
            position: absolute !important;
            right: 0 !important;
            top: 15% !important;
            height: 70% !important;
        }

        .banner-label {
            font-size: 13px !important;
            font-weight: 900 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.6px !important;
            margin-bottom: 4px !important;
        }

        .banner-value {
            font-size: 24px !important;
            font-weight: 900 !important;
        }

        /* Hide vertical dividers to keep highlighted blocks solid and clean */
        .pos-summary-banner-item::after {
            display: none !important;
        }

        /* Right Side Category & Product Cards */
        #category-sidebar, #category-sidebar-alt {
            border-radius: 12px !important;
        }

        #getProductsByCat, .sidebar-pos-col select {
            border-radius: 6px !important;
            height: 38px !important;
        }

        /* Product Cards */
        .productcss {
            border-radius: 12px !important;
            padding: 0 !important;
            position: relative !important;
            overflow: hidden !important;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1) !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: space-between !important;
            text-align: center !important;
            box-sizing: border-box !important;
        }

        .productcss:hover {
            border-color: #ff6b00 !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 6px 16px rgba(255, 107, 0, 0.15) !important;
        }

        .productcss .product-head {
            background-color: #f1f5f9 !important;
            border-top-left-radius: 11px !important;
            border-top-right-radius: 11px !important;
            border-bottom-left-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
            width: 100% !important;
            height: 90px !important;
            min-height: 90px !important;
            max-height: 90px !important;
            display: block !important;
            overflow: hidden !important;
            padding: 0 !important;
            margin: 0 !important;
            position: relative !important;
        }

        .productcss .product-head img {
            height: 100% !important;
            width: 100% !important;
            max-height: 100% !important;
            max-width: 100% !important;
            object-fit: cover !important;
            object-position: center center !important;
            display: block !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
        }

        .productcss .stock-badge {
            position: absolute !important;
            top: 0 !important;
            right: 0 !important;
            z-index: 10 !important;
        }

        .productcss .stock-badge span.badge-danger {
            background-color: #ef4444 !important;
            color: #ffffff !important;
            font-size: 9px !important;
            font-weight: 700 !important;
            padding: 3px 6px !important;
            border-radius: 0 6px 0 6px !important;
            text-transform: uppercase !important;
            letter-spacing: 0.4px !important;
        }

        .productcss .product-body {
            padding: 0 !important;
            width: 100% !important;
        }

        .productcss .product-name {
            font-size: 12px !important;
            font-weight: 600 !important;
            margin-bottom: 2px !important;
            height: 24px !important;
            line-height: 1.1 !important;
        }

        .productcss .product-code {
            font-size: 10px !important;
            margin-bottom: 2px !important;
        }

        .productcss .stock-status {
            font-size: 10px !important;
            font-weight: 500 !important;
        }

        /* Scrollbar Styling for Table */
        .table-responsive::-webkit-scrollbar {
            width: 8px !important;
            height: 8px !important;
        }
        .table-responsive::-webkit-scrollbar-track {
            border-radius: 4px !important;
        }
        .table-responsive::-webkit-scrollbar-thumb {
            border-radius: 4px !important;
        }

        /* ==================== THEME MODE STYLING ==================== */

        /* 1. DARK THEME SPECIFIC STYLES */
        body.dark-theme,
        body.dark-theme .rightbar,
        body.dark-theme #containerbar,
        body.dark-theme .invoice-contentbar {
            background-color: #0d1220 !important;
            color: #f1f5f9 !important;
        }
        
        body.dark-theme .invoice-contentbar .card.card_top, 
        body.dark-theme .invoice-contentbar .card {
            background-color: #121829 !important;
            border: 1px solid #1e293b !important;
        }

        body.dark-theme .pos-summary-panel {
            background-color: #121829 !important;
            border-top: 1.5px solid #1c233a !important;
        }

        body.dark-theme #date, 
        body.dark-theme .ecommerce-sortby input[type="date"] {
            background-color: #151b2e !important;
            border: 1.5px solid #242f49 !important;
            color: #ffffff !important;
        }

        body.dark-theme .select2-container--default .select2-selection--single {
            background-color: #151b2e !important;
            border: 1.5px solid #242f49 !important;
        }

        body.dark-theme .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #ffffff !important;
        }

        body.dark-theme .input-group-prepend .barcod_style {
            background-color: #151b2e !important;
            border: 1.5px solid #242f49 !important;
            color: #94a3b8 !important;
        }

        body.dark-theme .product_search {
            background-color: #151b2e !important;
            border: 1.5px solid #242f49 !important;
            color: #ffffff !important;
        }

        body.dark-theme .product_search:focus {
            background-color: #151b2e !important;
            color: #ffffff !important;
        }

        body.dark-theme .table-responsive {
            border: 1px solid #1c233a !important;
        }

        body.dark-theme .table {
            background-color: #0c0f1d !important;
        }

        body.dark-theme .table thead th {
            background-color: #151c30 !important;
            color: #94a3b8 !important;
            border-bottom: 2px solid #242f49 !important;
        }

        body.dark-theme .table tbody {
            background-color: #0c0f1d !important;
        }

        body.dark-theme .table tbody tr {
            background-color: #0c0f1d !important;
        }

        body.dark-theme .table tbody tr:hover {
            background-color: #111628 !important;
        }

        body.dark-theme .table tbody td {
            color: #cbd5e1 !important;
            border-bottom: 1px solid #1c233a !important;
        }

        body.dark-theme .table tbody td input.form-control,
        body.dark-theme .table tbody td select.form-control {
            background-color: #151b2e !important;
            border: 1px solid #242f49 !important;
            color: #ffffff !important;
        }

        body.dark-theme .table tbody td input.form-control[readonly] {
            background-color: #1c233a !important;
            color: #38bdf8 !important;
            border-color: #242f49 !important;
        }

        body.dark-theme .checkout-col label {
            color: #94a3b8 !important;
        }

        body.dark-theme .checkout-col .form-control,
        body.dark-theme .checkout-col select {
            background-color: #151b2e !important;
            border: 1.5px solid #242f49 !important;
            color: #ffffff !important;
        }

        body.dark-theme .grand-total-box {
            background-color: #0f1423 !important;
            border: 1.5px solid #1d4ed8 !important;
            color: #3b82f6 !important;
        }

        body.dark-theme .payment-type-selectors label {
            color: #cbd5e1 !important;
        }

        body.dark-theme .payment-type-selectors input[type="radio"] {
            border: 2px solid #475569 !important;
            background: transparent !important;
        }

        body.dark-theme .payment-type-selectors input[type="radio"]:checked {
            border-color: #ffffff !important;
        }

        body.dark-theme .payment-type-selectors input[type="radio"]:checked::after {
            background-color: #ffffff !important;
        }

        body.dark-theme .pos-summary-banner {
            background-color: transparent !important;
            border: none !important;
        }

        body.dark-theme .pos-summary-banner-item:not(:last-child)::after {
            border-right: 1.5px dashed #242f49 !important;
        }

        body.dark-theme .banner-label {
            color: #94a3b8 !important;
        }

        body.dark-theme .banner-value {
            color: #ffffff !important;
        }

        body.dark-theme #category-sidebar, 
        body.dark-theme #category-sidebar-alt {
            background-color: #121829 !important;
            border: 1px solid #1e293b !important;
        }

        body.dark-theme #getProductsByCat, 
        body.dark-theme .sidebar-pos-col select {
            background-color: #151b2e !important;
            border: 1.5px solid #242f49 !important;
            color: #ffffff !important;
        }

        body.dark-theme .productcss {
            background-color: #151b2e !important;
            border: 1px solid #242f49 !important;
        }

        body.dark-theme .productcss .product-name {
            color: #ffffff !important;
        }

        body.dark-theme .productcss .product-code {
            color: #94a3b8 !important;
        }

        body.dark-theme .productcss .stock-status {
            color: #cbd5e1 !important;
        }

        body.dark-theme .table-responsive::-webkit-scrollbar-track {
            background: rgba(15, 23, 42, 0.3) !important;
        }
        body.dark-theme .table-responsive::-webkit-scrollbar-thumb {
            background: #242f49 !important;
            border: 1px solid #1c233a !important;
        }
        body.dark-theme .table-responsive::-webkit-scrollbar-thumb:hover {
            background: #3b82f6 !important;
        }

        /* Multiple Account Dark Theme overrides */
        body.dark-theme .inline-checking-section {
            background-color: #151b2e !important;
            border: 1.5px solid #242f49 !important;
        }
        body.dark-theme .inline-checking-title {
            color: #94a3b8 !important;
        }
        body.dark-theme .bank-name-label {
            color: #cbd5e1 !important;
        }
        body.dark-theme .bank-amount-input {
            background-color: #0c0f1d !important;
            border: 1.5px solid #242f49 !important;
            color: #ffffff !important;
        }
        body.dark-theme .bank-amount-input:focus {
            border-color: #3b82f6 !important;
            background-color: #0c0f1d !important;
            color: #ffffff !important;
        }

        /* Modal Dark Theme overrides */
        body.dark-theme .modal-content {
            background-color: #121829 !important;
            border-color: #1e293b !important;
            color: #f1f5f9 !important;
        }
        body.dark-theme .modal-header {
            border-bottom: 1.5px solid #1e293b !important;
            background-color: #151c30 !important;
        }
        body.dark-theme .modal-footer {
            border-top: 1.5px solid #1e293b !important;
            background-color: #151c30 !important;
        }
        body.dark-theme .modal-body {
            background-color: #121829 !important;
        }
        body.dark-theme .modal-body .table th {
            background-color: #151c30 !important;
            border-bottom: 2px solid #242f49 !important;
            color: #94a3b8 !important;
        }
        body.dark-theme .modal-body .table td {
            border-bottom: 1px solid #1c233a !important;
            color: #cbd5e1 !important;
        }
        body.dark-theme .modal-body input.form-control,
        body.dark-theme .modal-body select.form-control {
            background-color: #151b2e !important;
            border: 1px solid #242f49 !important;
            color: #ffffff !important;
        }
        body.dark-theme .header_bg {
            background: linear-gradient(135deg, #9e3602 0%, #872c00 100%) !important;
            background-color: #872c00 !important;
            color: #ffffff !important;
        }

        /* 2. LIGHT THEME SPECIFIC STYLES */
        body:not(.dark-theme),
        body:not(.dark-theme) .rightbar,
        body:not(.dark-theme) #containerbar,
        body:not(.dark-theme) .invoice-contentbar {
            background-color: #f1f5f9 !important;
            color: #1e293b !important;
        }

        body:not(.dark-theme) .invoice-contentbar .card.card_top, 
        body:not(.dark-theme) .invoice-contentbar .card {
            background-color: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
        }

        body:not(.dark-theme) .pos-summary-panel {
            background-color: #ffffff !important;
            border-top: 1.5px solid #e2e8f0 !important;
        }

        body:not(.dark-theme) #date, 
        body:not(.dark-theme) .ecommerce-sortby input[type="date"] {
            background-color: #ffffff !important;
            border: 1.5px solid #cbd5e1 !important;
            color: #0f172a !important;
        }

        body:not(.dark-theme) .select2-container--default .select2-selection--single {
            background-color: #ffffff !important;
            border: 1.5px solid #cbd5e1 !important;
        }

        body:not(.dark-theme) .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #0f172a !important;
        }

        body:not(.dark-theme) .input-group-prepend .barcod_style {
            background-color: #f1f5f9 !important;
            border: 1.5px solid #cbd5e1 !important;
            color: #475569 !important;
        }

        body:not(.dark-theme) .product_search {
            background-color: #ffffff !important;
            border: 1.5px solid #cbd5e1 !important;
            color: #0f172a !important;
        }

        body:not(.dark-theme) .product_search:focus {
            background-color: #ffffff !important;
            color: #0f172a !important;
        }

        body:not(.dark-theme) .table-responsive {
            border: 1px solid #e2e8f0 !important;
        }

        body:not(.dark-theme) .table {
            background-color: #ffffff !important;
        }

        body:not(.dark-theme) .table thead th {
            background-color: #f8fafc !important;
            color: #475569 !important;
            border-bottom: 2px solid #e2e8f0 !important;
        }

        body:not(.dark-theme) .table tbody {
            background-color: #ffffff !important;
        }

        body:not(.dark-theme) .table tbody tr {
            background-color: #ffffff !important;
        }

        body:not(.dark-theme) .table tbody tr:hover {
            background-color: #f1f5f9 !important;
        }

        body:not(.dark-theme) .table tbody td {
            color: #334155 !important;
            border-bottom: 1px solid #e2e8f0 !important;
        }

        body:not(.dark-theme) .table tbody td input.form-control,
        body:not(.dark-theme) .table tbody td select.form-control {
            background-color: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            color: #0f172a !important;
        }

        body:not(.dark-theme) .table tbody td input.form-control[readonly] {
            background-color: #f1f5f9 !important;
            color: #1d4ed8 !important;
            border-color: #cbd5e1 !important;
        }

        body:not(.dark-theme) .checkout-col label {
            color: #475569 !important;
        }

        body:not(.dark-theme) .checkout-col .form-control,
        body:not(.dark-theme) .checkout-col select {
            background-color: #ffffff !important;
            border: 1.5px solid #cbd5e1 !important;
            color: #0f172a !important;
        }

        body:not(.dark-theme) .grand-total-box {
            background-color: #eff6ff !important;
            border: 1.5px solid #2563eb !important;
            color: #1d4ed8 !important;
        }

        body:not(.dark-theme) .payment-type-selectors label {
            color: #334155 !important;
        }

        body:not(.dark-theme) .payment-type-selectors input[type="radio"] {
            border: 2px solid #94a3b8 !important;
            background: #ffffff !important;
        }

        body:not(.dark-theme) .payment-type-selectors input[type="radio"]:checked {
            border-color: #2563eb !important;
        }

        body:not(.dark-theme) .payment-type-selectors input[type="radio"]:checked::after {
            background-color: #2563eb !important;
        }

        body:not(.dark-theme) .pos-summary-banner {
            background-color: transparent !important;
            border: none !important;
        }

        body:not(.dark-theme) .pos-summary-banner-item:not(:last-child)::after {
            border-right: 1.5px dashed #cbd5e1 !important;
        }

        body:not(.dark-theme) .banner-label {
            color: #64748b !important;
        }

        body:not(.dark-theme) .banner-value {
            color: #0f172a !important;
        }

        body:not(.dark-theme) #category-sidebar, 
        body:not(.dark-theme) #category-sidebar-alt {
            background-color: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
        }

        body:not(.dark-theme) #getProductsByCat, 
        body:not(.dark-theme) .sidebar-pos-col select {
            background-color: #ffffff !important;
            border: 1.5px solid #cbd5e1 !important;
            color: #0f172a !important;
        }

        body:not(.dark-theme) .productcss {
            background-color: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
        }

        body:not(.dark-theme) .productcss .product-name {
            color: #0f172a !important;
        }

        body:not(.dark-theme) .productcss .product-code {
            color: #64748b !important;
        }

        body:not(.dark-theme) .productcss .stock-status {
            color: #334155 !important;
        }

        body:not(.dark-theme) .table-responsive::-webkit-scrollbar-track {
            background: rgba(241, 245, 249, 0.5) !important;
        }
        body:not(.dark-theme) .table-responsive::-webkit-scrollbar-thumb {
            background: #cbd5e1 !important;
            border: 1px solid #e2e8f0 !important;
        }
        body:not(.dark-theme) .table-responsive::-webkit-scrollbar-thumb:hover {
            background: #94a3b8 !important;
        }

        /* Multiple Account Light Theme overrides */
        body:not(.dark-theme) .inline-checking-section {
            background-color: #f8fafc !important;
            border: 1.5px solid #cbd5e1 !important;
        }
        body:not(.dark-theme) .inline-checking-title {
            color: #475569 !important;
        }
        body:not(.dark-theme) .bank-name-label {
            color: #334155 !important;
        }
        body:not(.dark-theme) .bank-amount-input {
            background-color: #ffffff !important;
            border: 1.5px solid #cbd5e1 !important;
            color: #0f172a !important;
        }
        body:not(.dark-theme) .bank-amount-input:focus {
            border-color: #2563eb !important;
            background-color: #ffffff !important;
            color: #0f172a !important;
        }
        body:not(.dark-theme) .header_bg {
            background: linear-gradient(135deg, #9e3602 0%, #872c00 100%) !important;
            background-color: #872c00 !important;
            color: #ffffff !important;
        }
        body:not(.dark-theme) .table thead th {
            background: linear-gradient(135deg, #9e3602 0%, #872c00 100%) !important;
            background-color: #872c00 !important;
            color: #ffffff !important;
            border-bottom: 2px solid #561900 !important;
        }

        /* Multiple Accounts Modal custom styles */
        body.dark-theme .grand-total-banner {
            background-color: rgba(59, 130, 246, 0.15) !important;
            border: 1.5px solid rgba(59, 130, 246, 0.3) !important;
            color: #60a5fa !important;
        }
        body.dark-theme .bank-badge {
            background-color: #1e293b !important;
            color: #cbd5e1 !important;
        }
        body.dark-theme .bank-account-item {
            background-color: #151b2e !important;
            border-color: #242f49 !important;
        }
        body.dark-theme .bank-modal-amount-input {
            background-color: #0c0f1d !important;
            border-color: #242f49 !important;
            color: #ffffff !important;
        }
        body.dark-theme .bank-modal-amount-input:focus {
            border-color: #3b82f6 !important;
            background-color: #0c0f1d !important;
            color: #ffffff !important;
        }

        body:not(.dark-theme) .grand-total-banner {
            background-color: rgba(59, 130, 246, 0.08) !important;
            border: 1.5px solid rgba(59, 130, 246, 0.2) !important;
            color: #2563eb !important;
        }
        body:not(.dark-theme) .bank-badge {
            background-color: #f1f5f9 !important;
            color: #475569 !important;
        }
        body:not(.dark-theme) .bank-account-item {
            background-color: #f8fafc !important;
            border-color: #e2e8f0 !important;
        }
        body:not(.dark-theme) .bank-modal-amount-input {
            background-color: #ffffff !important;
            border: 1.5px solid #cbd5e1 !important;
            color: #0f172a !important;
        }
        body:not(.dark-theme) .bank-modal-amount-input:focus {
            border-color: #2563eb !important;
            background-color: #ffffff !important;
            color: #0f172a !important;
        }

        /* Online sale form inputs styling */
        body.dark-theme .courier-select,
        body.dark-theme .platform-select,
        body.dark-theme .source-link-input {
            background-color: #151b2e !important;
            border: 1.5px solid #242f49 !important;
            color: #ffffff !important;
            border-radius: 6px !important;
            height: 32px !important;
            padding: 4px 8px !important;
            outline: none !important;
            font-size: 13px !important;
        }
        body.dark-theme .courier-select:focus,
        body.dark-theme .platform-select:focus,
        body.dark-theme .source-link-input:focus {
            border-color: #3b82f6 !important;
            background-color: #151b2e !important;
            color: #ffffff !important;
        }
        body.dark-theme .source-link-input::placeholder {
            color: #64748b !important;
            opacity: 1 !important;
        }

        body:not(.dark-theme) .courier-select,
        body:not(.dark-theme) .platform-select,
        body:not(.dark-theme) .source-link-input {
            background-color: #ffffff !important;
            border: 1.5px solid #cbd5e1 !important;
            color: #0f172a !important;
            border-radius: 6px !important;
            height: 32px !important;
            padding: 4px 8px !important;
            outline: none !important;
            font-size: 13px !important;
        }
        body:not(.dark-theme) .courier-select:focus,
        body:not(.dark-theme) .platform-select:focus,
        body:not(.dark-theme) .source-link-input:focus {
            border-color: #2563eb !important;
            background-color: #ffffff !important;
            color: #0f172a !important;
        }
        body:not(.dark-theme) .source-link-input::placeholder {
            color: #94a3b8 !important;
            opacity: 1 !important;
        }

        /* Final overrides to ensure button styling applies on mobile */
        @media (max-width: 768px) {
            body .payment-button-group .btn-pos-action,
            body.dark-theme .payment-button-group .btn-pos-action,
            body:not(.dark-theme) .payment-button-group .btn-pos-action {
                min-width: 0 !important;
                max-width: none !important;
                font-size: 8.5px !important;
                font-weight: 700 !important;
                letter-spacing: 0px !important;
                padding: 0 4px !important;
                height: 38px !important;
                white-space: nowrap !important;
                gap: 3px !important;
            }
            body .payment-button-group .btn-pos-action i,
            body.dark-theme .payment-button-group .btn-pos-action i {
                margin-right: 1px !important;
                font-size: 9px !important;
            }
        }

        /* =============================================
           COMPREHENSIVE MOBILE RESPONSIVE OVERRIDES
           ============================================= */

        @media (max-width: 991.98px) {
            /* Unlock height/overflow so mobile can scroll */
            html, body,
            body.bg-slate-50, body.dark-theme, body.kiosk-mode,
            #containerbar, body #containerbar,
            .rightbar, body .rightbar {
                height: auto !important;
                overflow: auto !important;
                overflow-x: hidden !important;
                margin-left: 0 !important;
                width: 100% !important;
            }
            body.kiosk-mode #containerbar:not(.sidebar-none) .rightbar {
                margin-left: 0 !important;
                width: 100% !important;
            }

            .rightbar > .flex-grow.w-full {
                height: auto !important;
                overflow: visible !important;
            }

            .invoice-contentbar {
                display: block !important;
                height: auto !important;
                overflow: visible !important;
                padding: 8px !important;
                padding-bottom: 20px !important;
                margin: 0 !important;
                flex: none !important;
                min-height: 0 !important;
            }

            #pos-row-container, #pos-row-container-alt {
                display: block !important;
                flex: none !important;
                height: auto !important;
                min-height: 0 !important;
                margin: 0 !important;
            }

            .main-pos-col, .sidebar-pos-col {
                flex: 0 0 100% !important;
                max-width: 100% !important;
                width: 100% !important;
                height: auto !important;
                min-height: 0 !important;
                display: block !important;
                margin-bottom: 12px !important;
            }

            .main-pos-col .card.card_top,
            .sidebar-pos-col .card.card_top {
                height: auto !important;
                overflow: visible !important;
                flex: none !important;
                min-height: 0 !important;
            }

            #payment_form, .cart-container {
                height: auto !important;
                overflow: visible !important;
                flex: none !important;
                min-height: 0 !important;
            }

            .cart-search-header, .cart-head {
                flex: none !important;
                min-height: 0 !important;
                overflow: visible !important;
            }

            .table-responsive {
                height: auto !important;
                max-height: 380px !important;
                min-height: 120px !important;
                overflow-y: auto !important;
                flex: none !important;
            }

            .pos-summary-panel {
                margin-top: 12px !important;
                flex: none !important;
            }

            .sidebar-pos-col #products {
                flex: none !important;
                min-height: 0 !important;
                overflow-y: auto !important;
                max-height: 420px !important;
            }

            .card-body {
                display: block !important;
                flex: none !important;
                min-height: 0 !important;
                overflow: visible !important;
            }

            /* Top Toggle Bar */
            .pos-toggle-container {
                flex-wrap: wrap !important;
                gap: 5px !important;
                margin-bottom: 10px !important;
                justify-content: center !important;
            }

            .pos-toggle-container .btn {
                height: 30px !important;
                padding: 0 8px !important;
                font-size: 11px !important;
            }

            #online_status {
                font-size: 11px !important;
                padding: 4px 8px !important;
            }

            /* Date / Customer Row */
            .ecommerce-sortby {
                flex-wrap: wrap !important;
                gap: 4px !important;
                margin-bottom: 8px !important;
            }

            .ecommerce-sortby .col-auto {
                flex: 0 0 auto !important;
            }

            .ecommerce-sortby div[style*="width: 115px"] {
                width: 100px !important;
            }

            #date {
                height: 34px !important;
                font-size: 12px !important;
                padding: 4px 6px !important;
            }

            /* checkout input grid - 2 columns on mobile */
            .checkout-input-row {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 6px !important;
                margin-bottom: 8px !important;
            }

            .checkout-col label {
                font-size: 9px !important;
            }

            .checkout-col .form-control,
            .checkout-col select {
                height: 32px !important;
                font-size: 12px !important;
                padding: 4px 6px !important;
            }

            .grand-total-box {
                height: 32px !important;
                font-size: 14px !important;
                padding: 0 8px !important;
            }

            /* Payment type selector row */
            .checkout-actions-row {
                flex-direction: column !important;
                gap: 8px !important;
                margin-bottom: 8px !important;
            }

            .payment-type-selectors {
                flex-wrap: wrap !important;
                gap: 8px !important;
            }

            .payment-type-selectors label {
                font-size: 12px !important;
            }

            /* Payment buttons */
            .payment-button-group {
                justify-content: stretch !important;
                max-width: 100% !important;
                width: 100% !important;
                flex-wrap: nowrap !important;
                gap: 6px !important;
            }

            body .payment-button-group .btn-pos-action,
            body.dark-theme .payment-button-group .btn-pos-action,
            body:not(.dark-theme) .payment-button-group .btn-pos-action {
                flex: 1 !important;
                min-width: 0 !important;
                max-width: none !important;
                font-size: 10px !important;
                font-weight: 700 !important;
                padding: 0 6px !important;
                height: 40px !important;
                white-space: nowrap !important;
                gap: 3px !important;
            }

            /* Summary Banner - 2 columns on mobile */
            .pos-summary-banner {
                grid-template-columns: repeat(2, 1fr) !important;
            }

            .banner-label {
                font-size: 10px !important;
            }

            .banner-value {
                font-size: 16px !important;
            }

            .pos-summary-banner-item {
                padding: 8px !important;
            }

            /* Table font reduction */
            .table thead th {
                font-size: 10px !important;
                padding: 6px 3px !important;
                white-space: nowrap;
            }

            .table tbody td {
                font-size: 11px !important;
                padding: 5px 3px !important;
            }

            .table tbody td input.form-control,
            .table tbody td select.form-control {
                font-size: 11px !important;
                height: 28px !important;
                padding: 2px 4px !important;
            }

            /* Product grid override for mobile */
            #products .row,
            #products_alt .row {
                display: grid !important;
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 8px !important;
                margin: 0 !important;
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
                min-height: 140px !important;
                display: flex !important;
                flex-direction: column !important;
                justify-content: space-between !important;
                box-sizing: border-box !important;
                overflow: hidden !important;
            }

            .productcss .product-head {
                height: 75px !important;
                min-height: 75px !important;
                max-height: 75px !important;
                background: #f1f5f9 !important;
                border-top-left-radius: 11px !important;
                border-top-right-radius: 11px !important;
                border-bottom-left-radius: 0 !important;
                border-bottom-right-radius: 0 !important;
                display: block !important;
                overflow: hidden !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .productcss .product-head img {
                height: 100% !important;
                width: 100% !important;
                max-height: 100% !important;
                max-width: 100% !important;
                object-fit: cover !important;
                object-position: center center !important;
                display: block !important;
                margin: 0 !important;
                padding: 0 !important;
                border: none !important;
            }

            .productcss .product-name {
                font-size: 11px !important;
                font-weight: 700 !important;
                line-height: 1.25 !important;
                height: 28px !important;
                overflow: hidden !important;
                display: -webkit-box !important;
                -webkit-line-clamp: 2 !important;
                -webkit-box-orient: vertical !important;
                margin-bottom: 2px !important;
            }

            .productcss .product-code,
            .productcss .stock-status {
                font-size: 9.5px !important;
            }

            /* Online sale inline selectors */
            .courier-select-wrapper,
            .platform-select-wrapper,
            .source-link-wrapper {
                margin-top: 4px !important;
                margin-left: 0 !important;
                width: 100% !important;
            }

            .courier-select,
            .platform-select,
            .source-link-input {
                min-width: 100px !important;
                width: 100% !important;
                height: 30px !important;
                font-size: 11px !important;
            }

            /* Multiple accounts bank row */
            #inline-checking-section .col-md-4 {
                flex: 0 0 50% !important;
                max-width: 50% !important;
            }

            .bank-amount-input {
                max-width: 90px !important;
                font-size: 11px !important;
            }
        }

        /* ==========================================================================
           ULTRA-ROBUST MASTER MOBILE POS RESPONSIVE ENGINE (Highest Specificity)
           ========================================================================== */
        @media (max-width: 991.98px) {
            .pos-mobile-nav-bar {
                display: flex !important;
            }
            .pos-layout-row {
                display: flex !important;
                flex-direction: column !important;
                flex-wrap: wrap !important;
                gap: 12px !important;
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
                max-height: none !important;
            }
            .main-pos-col .table-responsive {
                max-height: 280px !important;
                min-height: 100px !important;
            }
            .pos-checkout-master-flex {
                flex-direction: column !important;
                gap: 10px !important;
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
                min-height: 42px !important;
                font-size: 13px !important;
            }
            .pos-action-buttons-col .btn-pos-action.btn-checkout {
                flex: 1 1 100% !important;
                min-height: 46px !important;
                font-size: 14.5px !important;
            }
        }

        @media (max-width: 767.98px) {
            .invoice-contentbar {
                padding: 4px 6px 14px 6px !important;
                min-height: auto !important;
            }

            /* Customer Select & Quick Controls Bar */
            .ecommerce-sortby {
                display: flex !important;
                flex-wrap: wrap !important;
                gap: 5px !important;
                margin-bottom: 8px !important;
            }
            .ecommerce-sortby > div {
                padding: 0 !important;
                margin: 0 !important;
            }
            .ecommerce-sortby .col-auto,
            .ecommerce-sortby .col {
                flex: 1 1 auto !important;
                max-width: 100% !important;
            }
            .ecommerce-sortby div:has(#date),
            .ecommerce-sortby .col-auto[style*="width: 115px"] {
                flex: 0 0 calc(45% - 3px) !important;
                width: auto !important;
                max-width: none !important;
            }
            .ecommerce-sortby div:has(#customer_id),
            .ecommerce-sortby .col:has(.select2) {
                flex: 0 0 100% !important;
                width: 100% !important;
                order: 1 !important;
            }

            /* Table Styles on Mobile */
            .main-pos-col .table-responsive {
                max-height: 220px !important;
                min-height: 90px !important;
                overflow-x: auto !important;
                -webkit-overflow-scrolling: touch !important;
                border-radius: 8px !important;
            }
            .main-pos-col .table-responsive table {
                min-width: 480px !important;
            }
            .table thead th {
                font-size: 10.5px !important;
                padding: 6px 4px !important;
            }
            .table tbody td {
                font-size: 11.5px !important;
                padding: 6px 4px !important;
            }

            /* Product Grid: 2 or 3 Columns on Mobile & Tablet */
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
                min-height: 140px !important;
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
                height: 75px !important;
                min-height: 75px !important;
                max-height: 75px !important;
                background: #f1f5f9 !important;
                border-top-left-radius: 11px !important;
                border-top-right-radius: 11px !important;
                border-bottom-left-radius: 0 !important;
                border-bottom-right-radius: 0 !important;
                display: block !important;
                overflow: hidden !important;
                position: relative !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .productcss .product-head img {
                height: 100% !important;
                width: 100% !important;
                max-height: 100% !important;
                max-width: 100% !important;
                object-fit: cover !important;
                object-position: center center !important;
                display: block !important;
                margin: 0 !important;
                padding: 0 !important;
                border: none !important;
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

            /* Billing Inputs */
            .pos-clean-input {
                height: 34px !important;
                font-size: 12.5px !important;
            }
            .pos-field-label {
                font-size: 9.5px !important;
            }
            .pos-grand-total-hero {
                height: 34px !important;
            }
            .pos-hero-amount {
                font-size: 14px !important;
            }

            /* Category Pills */
            .pos-category-pills {
                padding: 2px 0 6px 0 !important;
                gap: 4px !important;
            }
            .pos-cat-pill {
                padding: 4px 10px !important;
                font-size: 11px !important;
            }
        }

        @media (max-width: 480px) {
            .pos-billing-grid {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 4px !important;
            }
            .pos-summary-banner {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 4px !important;
            }
            .pos-clean-input {
                font-size: 12px !important;
                height: 32px !important;
            }
            .pos-field-label {
                font-size: 9px !important;
            }
            .pos-action-buttons-col .btn-pos-action {
                font-size: 11.5px !important;
                min-height: 38px !important;
            }
            .pos-action-buttons-col .btn-pos-action.btn-checkout {
                font-size: 13.5px !important;
                min-height: 42px !important;
            }
        }

        /* =========================================================
           MOBILE 2-STEP POS WORKFLOW (Step 1: Products -> Step 2: Cart)
           ========================================================= */
        .pos-mobile-nav-bar {
            display: none;
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 4px;
            margin-bottom: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            gap: 4px;
        }
        .dark-theme .pos-mobile-nav-bar {
            background: #1e293b;
            border-color: #334155;
        }
        .pos-mobile-tab-btn {
            flex: 1;
            padding: 9px 12px;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 700;
            border: none;
            background: transparent;
            color: #64748b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .pos-mobile-tab-btn.active {
            background: linear-gradient(135deg, #872c00 0%, #ff6b00 100%);
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(135, 44, 0, 0.3);
        }
        .dark-theme .pos-mobile-tab-btn {
            color: #cbd5e1;
        }
        .dark-theme .pos-mobile-tab-btn.active {
            background: linear-gradient(135deg, #ff6b00 0%, #ff8c3a 100%);
            color: #ffffff !important;
            box-shadow: 0 4px 14px rgba(255, 107, 0, 0.4);
        }

        .mobile-cart-badge {
            background: #ef4444;
            color: #ffffff;
            font-size: 10.5px;
            font-weight: 800;
            padding: 1px 7px;
            border-radius: 9999px;
            display: inline-block;
        }
        .pos-mobile-tab-btn.active .mobile-cart-badge {
            background: #ffffff;
            color: #872c00;
        }

        /* Floating Sticky Bottom Cart Bar on Mobile */
        .mobile-floating-cart-bar {
            display: none;
            position: fixed;
            bottom: 12px;
            left: 12px;
            right: 12px;
            z-index: 1050;
            background: linear-gradient(135deg, #18120e 0%, #291a12 100%);
            border: 1.5px solid #872c00;
            border-radius: 16px;
            padding: 10px 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            align-items: center;
            justify-content: space-between;
            color: #ffffff;
            cursor: pointer;
            transition: all 0.25s ease;
        }
        .dark-theme .mobile-floating-cart-bar {
            background: linear-gradient(135deg, #140e0b 0%, #20130d 100%);
            border-color: #ff6b00;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.7);
        }
        .mobile-floating-cart-bar:active {
            transform: scale(0.98);
        }
        .cart-pill-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #872c00 0%, #ff6b00 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: #ffffff;
            position: relative;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(135, 44, 0, 0.35);
        }
        .cart-pill-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ef4444;
            color: #ffffff;
            font-size: 10px;
            font-weight: 800;
            min-width: 18px;
            height: 18px;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #18120e;
        }
        .cart-pill-title {
            font-size: 10.5px;
            color: #94a3b8;
            font-weight: 600;
            line-height: 1.2;
        }
        .cart-pill-price {
            font-size: 15px;
            font-weight: 800;
            color: #34d399;
            line-height: 1.2;
        }
        .cart-pill-action-btn {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff !important;
            font-size: 13px;
            font-weight: 800;
            padding: 8px 16px;
            border-radius: 10px;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
        }

        .pos-empty-product-state div:first-child {
            transition: transform 0.2s ease;
        }
        .pos-empty-product-state:hover div:first-child {
            transform: scale(1.08);
        }
        .dark-theme .pos-empty-product-state div:first-child {
            background: #231913 !important;
            color: #ff8c3a !important;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.4) !important;
        }
        .dark-theme .pos-empty-product-state .font-weight-bold {
            color: #f1f5f9 !important;
        }
        .dark-theme .pos-empty-product-state .text-muted {
            color: #94a3b8 !important;
        }

        @media (max-width: 991.98px) {
            .pos-mobile-nav-bar {
                display: flex !important;
            }
        }
            /* ==========================================================================
           ULTRA-HIGH SPECIFICITY FULL-COVER EDGE-TO-EDGE PRODUCT IMAGE ENFORCER
           ========================================================================== */
        #products .product-bar.productcss,
        #products .productcss,
        #products_alt .product-bar.productcss,
        #products_alt .productcss,
        .sidebar-pos-col .product-bar.productcss,
        .sidebar-pos-col .productcss,
        .product-bar.productcss,
        .productcss {
            padding: 0 !important;
            margin: 0 !important;
            overflow: hidden !important;
            border-radius: 12px !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: space-between !important;
            box-sizing: border-box !important;
            background: #ffffff !important;
        }

        #products .productcss .product-head,
        #products .product-bar .product-head,
        #products_alt .productcss .product-head,
        #products_alt .product-bar .product-head,
        .sidebar-pos-col .productcss .product-head,
        .sidebar-pos-col .product-bar .product-head,
        .productcss .product-head,
        .product-bar.productcss .product-head {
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
            box-sizing: border-box !important;
        }

        #products .productcss .product-head img,
        #products .productcss .product-head .img-fluid,
        #products .product-bar .product-head img,
        #products .product-bar .product-head .img-fluid,
        #products_alt .productcss .product-head img,
        #products_alt .productcss .product-head .img-fluid,
        .sidebar-pos-col .productcss .product-head img,
        .sidebar-pos-col .productcss .product-head .img-fluid,
        .productcss .product-head img,
        .productcss .product-head .img-fluid,
        .product-bar.productcss .product-head img,
        .product-bar.productcss .product-head .img-fluid {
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
            box-sizing: border-box !important;
        }

        #products .productcss .product-body,
        #products_alt .productcss .product-body,
        .sidebar-pos-col .productcss .product-body,
        .productcss .product-body,
        .product-bar.productcss .product-body {
            padding: 6px 8px 8px 8px !important;
            width: 100% !important;
            margin: 0 !important;
            box-sizing: border-box !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: space-between !important;
            flex: 1 1 auto !important;
            text-align: center !important;
        }

        @media (max-width: 767.98px) {
            #products .productcss .product-head,
            #products .product-bar .product-head,
            #products_alt .productcss .product-head,
            #products_alt .product-bar .product-head,
            .sidebar-pos-col .productcss .product-head,
            .sidebar-pos-col .product-bar .product-head,
            .productcss .product-head,
            .product-bar.productcss .product-head {
                height: 75px !important;
                min-height: 75px !important;
                max-height: 75px !important;
            }
        }
    
        /* ==========================================================================
           SHWAPNO SUPER SHOP POS ENGINE UI STYLES
           ========================================================================== */
        .shwapno-pos-wrapper {
            display: flex;
            flex-direction: column;
            width: 100%;
            height: calc(100vh - 58px);
            max-height: calc(100vh - 58px);
            min-height: 0;
            overflow: hidden;
            background: #f5f5f4;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            color: #1c1917;
            box-sizing: border-box;
            gap: 5px;
        }

        /* 1. TOP SHWAPNO HEADER BAR (Warm Espresso & Copper) */
        .shwapno-header-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: linear-gradient(135deg, #1c1917 0%, #292524 100%);
            border-bottom: 2px solid #872c00;
            color: #ffffff;
            padding: 6px 12px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(28, 25, 23, 0.2);
            flex-shrink: 0;
            gap: 10px;
        }

        .shwapno-header-left {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .shwapno-brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: linear-gradient(135deg, #872c00 0%, #692100 100%);
            color: #ffffff;
            font-weight: 800;
            font-size: 13px;
            padding: 4px 10px;
            border-radius: 6px;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 4px rgba(135, 44, 0, 0.35);
            text-transform: uppercase;
        }

        .shwapno-header-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 11.5px;
            color: #d6d3d1;
            flex-wrap: wrap;
        }

        .shwapno-header-meta .meta-item {
            display: inline-flex;
            align-items: center;
            white-space: nowrap;
        }

        .shwapno-header-meta .meta-item i {
            color: #fdba74 !important;
        }

        .shwapno-header-meta .meta-item i.fa-desktop {
            color: #34d399 !important;
        }

        .shwapno-header-meta .meta-item strong {
            color: #ffffff;
            margin-right: 3px;
        }

        .shwapno-header-meta .meta-divider {
            color: #57534e;
            font-size: 10px;
        }

        .shwapno-header-right {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .shwapno-clock-badge {
            display: inline-flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.08);
            color: #fef3c7;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11.5px;
            font-family: monospace;
            border: 1px solid rgba(255, 255, 255, 0.16);
        }

        .btn-shwapno-head {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 28px;
            padding: 0 10px;
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.2);
            font-size: 11.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-shwapno-head:hover {
            background: #872c00;
            border-color: #9e3602;
            color: #ffffff;
        }

        /* 2. OPERATIONAL FAST SCAN & CUSTOMER STRIP */
        .shwapno-operation-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #ffffff;
            border: 1px solid #e7e5e4;
            border-radius: 8px;
            padding: 6px 10px;
            gap: 10px;
            box-shadow: 0 1px 3px rgba(28, 25, 23, 0.05);
            flex-shrink: 0;
            flex-wrap: wrap;
        }

        .shwapno-scan-box {
            flex: 1 1 380px;
            min-width: 260px;
        }

        .shwapno-scan-box .input-group {
            margin-bottom: 0 !important;
        }

        .shwapno-barcode-icon {
            background: #872c00 !important;
            color: #ffffff !important;
            border-color: #872c00 !important;
            font-size: 15px !important;
            padding: 0 10px !important;
            border-radius: 6px 0 0 6px !important;
        }

        body:not(.dark-theme) .shwapno-pos-wrapper .shwapno-scan-input,
        .shwapno-scan-input {
            height: 36px !important;
            font-size: 13.5px !important;
            font-weight: 600 !important;
            border: 1.5px solid #872c00 !important;
            border-left: none !important;
            border-radius: 0 6px 6px 0 !important;
            background: #fafaf9 !important;
            color: #1c1917 !important;
        }

        body:not(.dark-theme) .shwapno-pos-wrapper .shwapno-scan-input:focus,
        .shwapno-scan-input:focus {
            background: #ffffff !important;
            box-shadow: 0 0 0 3px rgba(135, 44, 0, 0.14) !important;
            border-color: #872c00 !important;
        }

        .shwapno-customer-box {
            display: flex;
            align-items: center;
            gap: 6px;
            flex: 1 1 360px;
            min-width: 240px;
        }

        .shwapno-customer-box .extra_btn.shwapno-icon-btn {
            background: #872c00 !important;
            border-color: #872c00 !important;
            color: #ffffff !important;
        }

        .shwapno-customer-box .extra_btn.shwapno-icon-btn:hover {
            background: #692100 !important;
            border-color: #692100 !important;
            color: #ffffff !important;
        }

        .shwapno-date-wrap {
            width: 125px;
            flex-shrink: 0;
        }

        .shwapno-date-input {
            height: 36px !important;
            padding: 4px 6px !important;
            font-size: 12px !important;
            border-radius: 6px !important;
            border: 1px solid #d6d3d1 !important;
            font-weight: 600 !important;
        }

        .shwapno-customer-select-wrap {
            flex: 1 1 auto;
            min-width: 140px;
        }

        .shwapno-customer-select-wrap .select2-container .select2-selection--single {
            height: 36px !important;
            border-radius: 6px !important;
            border: 1px solid #d6d3d1 !important;
            display: flex !important;
            align-items: center !important;
        }

        .shwapno-icon-btn {
            height: 36px !important;
            width: 36px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 0 !important;
            border-radius: 6px !important;
            flex-shrink: 0;
        }

        .shwapno-fast-tools {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
        }

        .shwapno-items-counter {
            display: flex;
            align-items: center;
            background: #f5f5f4;
            color: #292524;
            border: 1px solid #d6d3d1;
            border-radius: 6px;
            padding: 2px 8px;
            height: 36px;
            gap: 6px;
        }

        .shwapno-items-counter .counter-label {
            font-size: 11px;
            color: #57534e;
            font-weight: 700;
            text-transform: uppercase;
        }

        .shwapno-items-counter .counter-badge {
            background: #872c00;
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 900;
            padding: 1px 8px;
            border-radius: 4px;
            min-width: 24px;
            text-align: center;
        }

        .btn-shwapno-tool {
            height: 36px;
            padding: 0 10px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 700;
            border: 1px solid #d6d3d1;
            background: #fafaf9;
            color: #44403c;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.15s ease;
        }

        .btn-shwapno-tool:hover {
            background: #e7e5e4;
            color: #1c1917;
        }

        .btn-shwapno-tool.hold_invoice_btn {
            border-color: #fed7aa;
            background: #fff7ed;
            color: #872c00;
        }

        .btn-shwapno-tool.hold_invoice_btn:hover {
            background: #ffedd5;
            color: #692100;
        }

        .btn-shwapno-tool.hold_list_btn {
            border-color: #d6d3d1;
            background: #f5f5f4;
            color: #292524;
        }

        .btn-shwapno-tool.hold_list_btn:hover {
            background: #e7e5e4;
            color: #1c1917;
        }

        .btn-shwapno-tool.category-toggle-btn {
            border-color: #fdba74;
            background: #fff7ed;
            color: #872c00;
            width: 36px;
            min-width: 36px;
            padding: 0;
            font-size: 14px;
        }

        .btn-shwapno-tool.category-toggle-btn:hover {
            background: #872c00;
            color: #ffffff;
            border-color: #872c00;
        }

        .btn-shwapno-tool.category-toggle-btn.catalog-active {
            background: #872c00 !important;
            color: #ffffff !important;
            border-color: #872c00 !important;
            box-shadow: 0 1px 4px rgba(135, 44, 0, 0.35);
        }

        .btn-shwapno-tool.kiosk-toggle-btn {
            border-color: #d6d3d1;
            background: #fafaf9;
            color: #44403c;
            width: 36px;
            min-width: 36px;
            padding: 0;
            font-size: 13.5px;
        }

        .btn-shwapno-tool.kiosk-toggle-btn:hover {
            background: #e7e5e4;
            color: #1c1917;
            border-color: #a8a29e;
        }

        /* 3. MAIN WORKSPACE 2-COLUMN SPLIT (68% CART + 32% REGISTER) */
        .shwapno-main-workspace {
            display: flex;
            flex-direction: row;
            gap: 10px;
            flex: 1 1 auto;
            min-height: 0;
            width: 100%;
        }

        .shwapno-cart-section {
            flex: 1 1 68%;
            width: 68%;
            min-width: 0;
            display: flex;
            flex-direction: column;
            min-height: 0;
        }

        .shwapno-register-section {
            flex: 0 0 32%;
            width: 32%;
            min-width: 340px;
            max-width: 420px;
            display: flex;
            flex-direction: column;
            min-height: 0;
        }

        /* LEFT PANEL: EXCEL MATRIX CART TABLE CARD */
        .shwapno-table-card {
            background: #ffffff;
            border: 1px solid #e7e5e4;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(28, 25, 23, 0.05);
            display: flex;
            flex-direction: column;
            height: 100%;
            overflow: hidden;
        }

        .shwapno-matrix-table-wrap {
            flex: 1 1 100%;
            height: 100%;
            overflow-y: auto;
            overflow-x: auto;
            min-height: 0;
            background: #ffffff;
            margin: 0 !important;
        }

        .shwapno-cart-table {
            width: 100%;
            margin-bottom: 0 !important;
            border-collapse: collapse !important;
        }

        body:not(.dark-theme) .shwapno-cart-table thead tr.shwapno-thead-row th,
        .shwapno-cart-table thead tr.shwapno-thead-row th,
        .shwapno-thead-row th {
            background: #292524 !important;
            background-color: #292524 !important;
            color: #ffffff !important;
            font-size: 11.5px !important;
            font-weight: 700 !important;
            padding: 6px 6px !important;
            text-transform: uppercase !important;
            letter-spacing: 0.3px !important;
            border: 1px solid #44403c !important;
            border-bottom: 2px solid #872c00 !important;
            position: sticky !important;
            top: 0 !important;
            z-index: 10 !important;
            vertical-align: middle !important;
        }

        .shwapno-cart-table tbody td {
            font-size: 12px !important;
            padding: 4px 6px !important;
            vertical-align: middle !important;
            border: 1px solid #e7e5e4 !important;
            color: #1c1917 !important;
            background: #ffffff;
        }

        .shwapno-cart-table tbody tr:nth-of-type(even) td {
            background: #fafaf9 !important;
        }

        .shwapno-cart-table tbody tr:hover td {
            background: #fff7ed !important;
        }

        .shwapno-cart-table tbody td input.form-control {
            height: 28px !important;
            font-size: 12px !important;
            padding: 2px 4px !important;
            border-radius: 4px !important;
            border: 1px solid #d6d3d1 !important;
            text-align: center !important;
            font-weight: 600 !important;
        }

        .shwapno-cart-table tbody td input.form-control:focus {
            border-color: #872c00 !important;
            box-shadow: 0 0 0 2px rgba(135, 44, 0, 0.14) !important;
        }

        body:not(.dark-theme) .shwapno-cart-table tbody td input.form-control[readonly],
        .shwapno-cart-table tbody td input.form-control[readonly] {
            background: #f5f5f4 !important;
            color: #1c1917 !important;
            font-weight: 700 !important;
        }

        /* Cart Bottom Action Buttons Strip (Pinned under Cart) */
        .shwapno-cart-action-strip {
            padding: 8px 10px;
            background: #fafaf9;
            border-top: 1px solid #e7e5e4;
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex-shrink: 0;
            box-sizing: border-box;
        }

        .shwapno-cart-action-strip .shwapno-action-subrow {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
            width: 100%;
        }

        .shwapno-cart-action-strip .btn-shwapno-sub {
            height: 38px;
            font-size: 13px;
        }

        .shwapno-cart-action-strip .btn-shwapno-main {
            height: 44px;
            font-size: 14.5px;
            box-shadow: 0 4px 14px rgba(5, 150, 105, 0.35);
        }

        /* RIGHT PANEL: SETTLEMENT REGISTER CARD */
        .shwapno-register-card {
            background: #ffffff;
            border: 1px solid #e7e5e4;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(28, 25, 23, 0.05);
            display: flex;
            flex-direction: column;
            height: 100%;
            padding: 10px;
            overflow-y: auto;
            gap: 8px;
            box-sizing: border-box;
        }

        /* 1. FINANCIAL LEDGER BOX */
        .shwapno-ledger-box {
            background: #fafaf9;
            border: 1px solid #e7e5e4;
            border-radius: 6px;
            padding: 6px 10px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .shwapno-ledger-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
            color: #44403c;
            padding: 2px 0;
            border-bottom: 1px dashed #e7e5e4;
        }

        .shwapno-ledger-row:last-child {
            border-bottom: none;
        }

        .shwapno-ledger-row .ledger-label {
            font-weight: 600;
            display: inline-flex;
            align-items: center;
        }

        .shwapno-ledger-row .ledger-value {
            font-size: 13px;
            color: #1c1917;
        }

        .shwapno-ledger-row .ledger-input-wrap {
            width: 100px;
        }

        .shwapno-inline-input {
            height: 26px !important;
            font-size: 11.5px !important;
            padding: 2px 6px !important;
            border-radius: 4px !important;
            border: 1px solid #d6d3d1 !important;
        }

        .shwapno-pos-wrapper .pos-promo-wrap {
            background: #fafaf9 !important;
            border: 1px solid #e7e5e4 !important;
            border-radius: 8px !important;
        }

        .shwapno-pos-wrapper .pos-promo-wrap .text-primary,
        .shwapno-pos-wrapper .shwapno-tender-label .text-primary {
            color: #872c00 !important;
        }

        .shwapno-pos-wrapper .apply-pos-coupon-btn {
            background: #872c00 !important;
            border-color: #872c00 !important;
            color: #ffffff !important;
        }

        .shwapno-pos-wrapper .apply-pos-coupon-btn:hover {
            background: #692100 !important;
            border-color: #692100 !important;
            color: #ffffff !important;
        }

        /* 2. GRAND TOTAL LED HERO (Warm Espresso Dark + Crisp White Value) */
        .shwapno-grand-total-led {
            background: linear-gradient(135deg, #1c1917 0%, #292524 100%);
            border-radius: 8px;
            padding: 10px 14px;
            color: #ffffff;
            text-align: center;
            box-shadow: 0 4px 14px rgba(28, 25, 23, 0.24);
            border: 1.5px solid #44403c;
        }

        .shwapno-led-label {
            font-size: 11px;
            font-weight: 800;
            color: #d6d3d1;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .shwapno-led-display {
            display: flex;
            align-items: baseline;
            justify-content: center;
            gap: 4px;
        }

        .shwapno-led-display .shwapno-currency {
            font-size: 18px;
            font-weight: 700;
            color: #a7f3d0;
        }

        .shwapno-led-display .shwapno-led-val {
            font-size: 30px;
            font-weight: 900;
            color: #ffffff;
            font-family: monospace, sans-serif;
            letter-spacing: -0.5px;
            line-height: 1;
        }

        /* 3. TENDER BOX & DENOMINATIONS */
        .shwapno-tender-box {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .shwapno-tender-label {
            font-size: 11.5px;
            color: #44403c;
        }

        .shwapno-tender-input {
            height: 38px !important;
            font-size: 16px !important;
            font-weight: 800 !important;
            border-radius: 6px !important;
            border: 1.5px solid #059669 !important;
            text-align: center !important;
            color: #065f46 !important;
            background: #ecfdf5 !important;
        }

        .shwapno-tender-input:focus {
            background: #ffffff !important;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15) !important;
        }

        .shwapno-quick-cash-row {
            display: flex;
            align-items: center;
            gap: 4px;
            flex-wrap: wrap;
        }

        .btn-quick-cash {
            flex: 1 1 calc(33.33% - 4px);
            height: 28px;
            border-radius: 4px;
            background: #f5f5f4;
            border: 1px solid #d6d3d1;
            color: #292524;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.15s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-quick-cash:hover {
            background: #e7e5e4;
            color: #1c1917;
        }

        .btn-quick-cash-full {
            background: #fff7ed;
            border-color: #fed7aa;
            color: #872c00;
        }

        .btn-quick-cash-full:hover {
            background: #ffedd5;
        }

        .btn-quick-cash-clear {
            background: #fff1f2;
            border-color: #fda4af;
            color: #be123c;
        }

        .btn-quick-cash-clear:hover {
            background: #ffe4e6;
        }

        /* TWIN OUTPUT STATUS BOXES */
        .shwapno-twin-status-row {
            display: flex;
            gap: 6px;
        }

        .shwapno-status-box {
            flex: 1 1 50%;
            border-radius: 6px;
            padding: 6px 8px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .shwapno-status-box.change-box {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
        }

        .shwapno-status-box.change-box .box-label {
            color: #047857;
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .shwapno-status-box.due-box {
            background: #fff1f2;
            border: 1px solid #fecdd3;
        }

        .shwapno-status-box.due-box .box-label {
            color: #be123c;
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .shwapno-status-box .box-val-wrap {
            display: flex;
            align-items: center;
            gap: 2px;
        }

        .shwapno-status-box .box-currency {
            font-size: 12px;
            font-weight: 700;
        }

        .shwapno-box-input {
            height: 24px !important;
            font-size: 14px !important;
            font-weight: 800 !important;
            border: none !important;
            background: transparent !important;
            padding: 0 !important;
            text-align: right !important;
            box-shadow: none !important;
        }

        /* AUXILIARY TOOLS ROW */
        .shwapno-aux-tools-row {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
            padding-top: 4px;
            border-top: 1px dashed #e7e5e4;
        }

        .aux-pill {
            font-size: 11px;
            background: #fafaf9;
            border: 1px solid #d6d3d1;
            padding: 3px 6px;
            border-radius: 4px;
        }

        .aux-btn {
            height: 26px;
            font-size: 10.5px;
            padding: 0 6px;
            border-radius: 4px;
            border: 1px solid #d6d3d1;
            background: #ffffff;
            font-weight: 600;
        }

        .aux-input {
            height: 26px;
            font-size: 10.5px;
            max-width: 80px;
            padding: 2px 4px;
            border-radius: 4px;
        }

        /* 4. ACTION FOOTER BUTTONS (Clean Non-Wrapping 2-Row Layout) */
        .shwapno-action-footer {
            margin-top: auto;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .shwapno-action-subrow {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
            width: 100%;
        }

        .btn-shwapno-main,
        .shwapno-action-footer .btn-shwapno-main {
            width: 100%;
            height: 44px;
            border-radius: 8px;
            background: linear-gradient(135deg, #059669 0%, #047857 100%) !important;
            color: #ffffff !important;
            border: none;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.34);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
            transition: all 0.15s ease;
        }

        .btn-shwapno-main:hover,
        .shwapno-action-footer .btn-shwapno-main:hover {
            background: linear-gradient(135deg, #047857 0%, #065f46 100%) !important;
            box-shadow: 0 6px 16px rgba(5, 150, 105, 0.44);
            color: #ffffff !important;
        }

        .btn-shwapno-sub {
            height: 36px;
            border-radius: 8px;
            background: #f5f5f4;
            color: #292524;
            border: 1.5px solid #d6d3d1;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
            padding: 0 10px;
            transition: all 0.15s ease;
        }

        .btn-shwapno-sub:hover {
            background: #e7e5e4;
            color: #1c1917;
        }

        .shwapno-action-footer .btn-shwapno-sub.btn-full-due {
            background: #fff1f2 !important;
            color: #be123c !important;
            border: 1.5px solid #fda4af !important;
        }

        .shwapno-action-footer .btn-shwapno-sub.btn-full-due:hover {
            background: #ffe4e6 !important;
            border-color: #fb7185 !important;
            color: #9f1239 !important;
        }

        .shwapno-action-footer .btn-shwapno-sub.btn-qr-checkout {
            background: #292524 !important;
            color: #ffffff !important;
            border: 1px solid #44403c !important;
        }

        .shwapno-action-footer .btn-shwapno-sub.btn-qr-checkout:hover {
            background: #1c1917 !important;
            color: #ffffff !important;
        }

        /* SIDEBAR TOGGLE DRAWER STYLES */
        .sidebar-pos-col {
            transition: all 0.25s ease;
        }

        .sidebar-pos-col.sidebar-pos-hidden {
            display: none !important;
        }

        /* ═══════════════════════════════════════════════════════════
           SHWAPNO POS WARM ESPRESSO & COPPER DARK THEME SUITE
           ═══════════════════════════════════════════════════════════ */
        .dark-theme .shwapno-pos-wrapper,
        body.dark-theme .shwapno-pos-wrapper {
            background: #0c0a09 !important;
            color: #f5f5f4 !important;
        }

        .dark-theme .shwapno-operation-bar,
        body.dark-theme .shwapno-operation-bar {
            background: #1c1917 !important;
            border: 1px solid #44403c !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.35) !important;
        }

        .dark-theme .shwapno-scan-input,
        body.dark-theme .shwapno-scan-input {
            background: #0c0a09 !important;
            color: #f5f5f4 !important;
            border: 1.5px solid #9a3412 !important;
            border-left: none !important;
        }

        .dark-theme .shwapno-scan-input:focus,
        body.dark-theme .shwapno-scan-input:focus {
            background: #1c1917 !important;
            border-color: #c2410c !important;
            box-shadow: 0 0 0 3px rgba(194, 65, 12, 0.25) !important;
        }

        .dark-theme .shwapno-barcode-icon,
        body.dark-theme .shwapno-barcode-icon {
            background: #872c00 !important;
            border-color: #9a3412 !important;
            color: #ffffff !important;
        }

        .dark-theme .shwapno-date-input,
        body.dark-theme .shwapno-date-input {
            background: #0c0a09 !important;
            color: #f5f5f4 !important;
            border-color: #44403c !important;
        }

        .dark-theme .shwapno-customer-select-wrap .select2-container .select2-selection--single,
        body.dark-theme .shwapno-customer-select-wrap .select2-container .select2-selection--single {
            background-color: #0c0a09 !important;
            border-color: #44403c !important;
            color: #f5f5f4 !important;
        }

        .dark-theme .shwapno-customer-select-wrap .select2-container .select2-selection--single .select2-selection__rendered,
        body.dark-theme .shwapno-customer-select-wrap .select2-container .select2-selection--single .select2-selection__rendered {
            color: #f5f5f4 !important;
        }

        .dark-theme .shwapno-items-counter,
        body.dark-theme .shwapno-items-counter {
            background: #292524 !important;
            color: #f5f5f4 !important;
            border: 1px solid #44403c !important;
        }

        .dark-theme .shwapno-items-counter .counter-label,
        body.dark-theme .shwapno-items-counter .counter-label {
            color: #d6d3d1 !important;
        }

        .dark-theme .shwapno-items-counter .counter-badge,
        body.dark-theme .shwapno-items-counter .counter-badge {
            background: #872c00 !important;
            color: #ffffff !important;
        }

        .dark-theme .btn-shwapno-tool,
        body.dark-theme .btn-shwapno-tool {
            background: #292524 !important;
            border-color: #44403c !important;
            color: #d6d3d1 !important;
        }

        .dark-theme .btn-shwapno-tool:hover,
        body.dark-theme .btn-shwapno-tool:hover {
            background: #44403c !important;
            color: #ffffff !important;
        }

        .dark-theme .btn-shwapno-tool.hold_invoice_btn,
        body.dark-theme .btn-shwapno-tool.hold_invoice_btn {
            background: rgba(135, 44, 0, 0.28) !important;
            border-color: rgba(251, 146, 60, 0.45) !important;
            color: #fdba74 !important;
        }

        .dark-theme .btn-shwapno-tool.hold_list_btn,
        body.dark-theme .btn-shwapno-tool.hold_list_btn {
            background: #292524 !important;
            border-color: #57534e !important;
            color: #f5f5f4 !important;
        }

        .dark-theme .btn-shwapno-tool.category-toggle-btn,
        body.dark-theme .btn-shwapno-tool.category-toggle-btn {
            background: rgba(135, 44, 0, 0.28) !important;
            color: #fdba74 !important;
            border-color: rgba(251, 146, 60, 0.45) !important;
        }

        .dark-theme .btn-shwapno-tool.category-toggle-btn:hover,
        body.dark-theme .btn-shwapno-tool.category-toggle-btn:hover,
        .dark-theme .btn-shwapno-tool.category-toggle-btn.catalog-active,
        body.dark-theme .btn-shwapno-tool.category-toggle-btn.catalog-active {
            background: #872c00 !important;
            color: #ffffff !important;
            border-color: #fdba74 !important;
        }

        .dark-theme .btn-shwapno-tool.kiosk-toggle-btn,
        body.dark-theme .btn-shwapno-tool.kiosk-toggle-btn {
            background: #292524 !important;
            color: #f5f5f4 !important;
            border-color: #44403c !important;
        }

        .dark-theme .btn-shwapno-tool.kiosk-toggle-btn:hover,
        body.dark-theme .btn-shwapno-tool.kiosk-toggle-btn:hover {
            background: #44403c !important;
            color: #ffffff !important;
        }

        /* Cart Matrix Left Table */
        .dark-theme .shwapno-table-card,
        body.dark-theme .shwapno-table-card {
            background: #1c1917 !important;
            border-color: #44403c !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.35) !important;
        }

        .dark-theme .shwapno-matrix-table-wrap,
        body.dark-theme .shwapno-matrix-table-wrap {
            background: #1c1917 !important;
        }

        .dark-theme .shwapno-cart-table thead tr.shwapno-thead-row th,
        body.dark-theme .shwapno-cart-table thead tr.shwapno-thead-row th,
        .dark-theme .shwapno-thead-row th,
        body.dark-theme .shwapno-thead-row th {
            background: #292524 !important;
            background-color: #292524 !important;
            color: #f5f5f4 !important;
            border-color: #44403c !important;
            border-bottom: 2px solid #872c00 !important;
        }

        .dark-theme .shwapno-cart-table tbody td,
        body.dark-theme .shwapno-cart-table tbody td {
            background: #1c1917 !important;
            color: #f5f5f4 !important;
            border-color: #292524 !important;
        }

        .dark-theme .shwapno-cart-table tbody tr:nth-of-type(even) td,
        body.dark-theme .shwapno-cart-table tbody tr:nth-of-type(even) td {
            background: #231f1c !important;
        }

        .dark-theme .shwapno-cart-table tbody tr:hover td,
        body.dark-theme .shwapno-cart-table tbody tr:hover td {
            background: #2d241f !important;
            color: #ffffff !important;
        }

        .dark-theme .shwapno-cart-table tbody td input.form-control,
        body.dark-theme .shwapno-cart-table tbody td input.form-control {
            background: #0c0a09 !important;
            color: #ffffff !important;
            border-color: #44403c !important;
        }

        .dark-theme .shwapno-cart-table tbody td input.form-control:focus,
        body.dark-theme .shwapno-cart-table tbody td input.form-control:focus {
            border-color: #c2410c !important;
        }

        .dark-theme .shwapno-cart-table tbody td input.form-control[readonly],
        body.dark-theme .shwapno-cart-table tbody td input.form-control[readonly] {
            background: #292524 !important;
            color: #fdba74 !important;
            border-color: #44403c !important;
        }

        /* Cart Bottom Action Buttons Strip (Dark Theme) */
        .dark-theme .shwapno-cart-action-strip,
        body.dark-theme .shwapno-cart-action-strip {
            background: #141210 !important;
            border-top: 1px solid #44403c !important;
        }

        /* Right Panel Register & Ledger */
        .dark-theme .shwapno-register-card,
        body.dark-theme .shwapno-register-card {
            background: #1c1917 !important;
            border-color: #44403c !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.35) !important;
            color: #f5f5f4 !important;
        }

        .dark-theme .shwapno-ledger-box,
        body.dark-theme .shwapno-ledger-box {
            background: #141210 !important;
            border-color: #44403c !important;
        }

        .dark-theme .shwapno-ledger-row,
        body.dark-theme .shwapno-ledger-row {
            color: #d6d3d1 !important;
            border-bottom: 1px dashed #44403c !important;
        }

        .dark-theme .shwapno-ledger-row .ledger-label,
        body.dark-theme .shwapno-ledger-row .ledger-label {
            color: #d6d3d1 !important;
        }

        .dark-theme .shwapno-ledger-row .ledger-value,
        body.dark-theme .shwapno-ledger-row .ledger-value {
            color: #f5f5f4 !important;
        }

        .dark-theme .shwapno-inline-input,
        body.dark-theme .shwapno-inline-input {
            background: #0c0a09 !important;
            border-color: #44403c !important;
            color: #ffffff !important;
        }

        .dark-theme .shwapno-pos-wrapper .pos-promo-wrap,
        body.dark-theme .shwapno-pos-wrapper .pos-promo-wrap {
            background: #1c1917 !important;
            border-color: #44403c !important;
        }

        .dark-theme .shwapno-pos-wrapper .pos-promo-wrap .text-primary,
        body.dark-theme .shwapno-pos-wrapper .pos-promo-wrap .text-primary,
        .dark-theme .shwapno-pos-wrapper .shwapno-tender-label .text-primary,
        body.dark-theme .shwapno-pos-wrapper .shwapno-tender-label .text-primary {
            color: #fdba74 !important;
        }

        .dark-theme .pos_coupon_input,
        body.dark-theme .pos_coupon_input {
            background: #0c0a09 !important;
            border-color: #44403c !important;
            color: #ffffff !important;
        }

        .dark-theme .shwapno-grand-total-led,
        body.dark-theme .shwapno-grand-total-led {
            background: linear-gradient(135deg, #0c0a09 0%, #292524 100%) !important;
            border-color: #57534e !important;
        }

        .dark-theme .shwapno-grand-total-led .shwapno-led-val,
        body.dark-theme .shwapno-grand-total-led .shwapno-led-val {
            color: #ffffff !important;
        }

        .dark-theme .shwapno-tender-label,
        body.dark-theme .shwapno-tender-label {
            color: #d6d3d1 !important;
        }

        .dark-theme .shwapno-tender-input,
        body.dark-theme .shwapno-tender-input {
            background: #064e3b !important;
            color: #6ee7b7 !important;
            border-color: #059669 !important;
        }

        .dark-theme .shwapno-tender-input:focus,
        body.dark-theme .shwapno-tender-input:focus {
            background: #065f46 !important;
        }

        .dark-theme .btn-quick-cash,
        body.dark-theme .btn-quick-cash {
            background: #292524 !important;
            border-color: #44403c !important;
            color: #d6d3d1 !important;
        }

        .dark-theme .btn-quick-cash:hover,
        body.dark-theme .btn-quick-cash:hover {
            background: #44403c !important;
            color: #ffffff !important;
        }

        .dark-theme .btn-quick-cash-full,
        body.dark-theme .btn-quick-cash-full {
            background: rgba(135, 44, 0, 0.25) !important;
            border-color: rgba(251, 146, 60, 0.4) !important;
            color: #fdba74 !important;
        }

        .dark-theme .btn-quick-cash-clear,
        body.dark-theme .btn-quick-cash-clear {
            background: rgba(225, 29, 72, 0.2) !important;
            border-color: rgba(244, 63, 94, 0.45) !important;
            color: #fda4af !important;
        }

        .dark-theme .shwapno-status-box.change-box,
        body.dark-theme .shwapno-status-box.change-box {
            background: rgba(5, 150, 105, 0.14) !important;
            border-color: rgba(16, 185, 129, 0.35) !important;
        }

        .dark-theme .shwapno-status-box.change-box .box-label,
        body.dark-theme .shwapno-status-box.change-box .box-label {
            color: #6ee7b7 !important;
        }

        .dark-theme .shwapno-status-box.change-box .shwapno-box-input,
        body.dark-theme .shwapno-status-box.change-box .shwapno-box-input {
            color: #6ee7b7 !important;
        }

        .dark-theme .shwapno-status-box.due-box,
        body.dark-theme .shwapno-status-box.due-box {
            background: rgba(225, 29, 72, 0.14) !important;
            border-color: rgba(244, 63, 94, 0.35) !important;
        }

        .dark-theme .shwapno-status-box.due-box .box-label,
        body.dark-theme .shwapno-status-box.due-box .box-label {
            color: #fda4af !important;
        }

        .dark-theme .shwapno-status-box.due-box .shwapno-box-input,
        body.dark-theme .shwapno-status-box.due-box .shwapno-box-input {
            color: #fda4af !important;
        }

        .dark-theme #inline-checking-section,
        body.dark-theme #inline-checking-section {
            background: #141210 !important;
            border-color: #44403c !important;
        }

        .dark-theme .inline-checking-title,
        body.dark-theme .inline-checking-title {
            color: #a8a29e !important;
        }

        .dark-theme .bank-name-label,
        body.dark-theme .bank-name-label {
            color: #d6d3d1 !important;
        }

        .dark-theme .bank-amount-input,
        body.dark-theme .bank-amount-input {
            background: #0c0a09 !important;
            border-color: #44403c !important;
            color: #ffffff !important;
        }

        .dark-theme .shwapno-aux-tools-row,
        body.dark-theme .shwapno-aux-tools-row {
            border-top: 1px dashed #44403c !important;
        }

        .dark-theme .aux-pill,
        body.dark-theme .aux-pill {
            background: #292524 !important;
            border-color: #44403c !important;
            color: #d6d3d1 !important;
        }

        .dark-theme .aux-btn,
        body.dark-theme .aux-btn {
            background: #292524 !important;
            border-color: #44403c !important;
            color: #d6d3d1 !important;
        }

        .dark-theme .aux-input,
        body.dark-theme .aux-input {
            background: #0c0a09 !important;
            border-color: #44403c !important;
            color: #ffffff !important;
        }

        .dark-theme .btn-shwapno-sub,
        body.dark-theme .btn-shwapno-sub {
            background: #292524 !important;
            border-color: #44403c !important;
            color: #f5f5f4 !important;
        }

        .dark-theme .btn-shwapno-sub:hover,
        body.dark-theme .btn-shwapno-sub:hover {
            background: #44403c !important;
            color: #ffffff !important;
        }

        .dark-theme .shwapno-action-footer .btn-shwapno-sub.btn-full-due,
        body.dark-theme .shwapno-action-footer .btn-shwapno-sub.btn-full-due {
            background: rgba(225, 29, 72, 0.16) !important;
            border-color: rgba(244, 63, 94, 0.45) !important;
            color: #fda4af !important;
        }

        .dark-theme .shwapno-action-footer .btn-shwapno-sub.btn-qr-checkout,
        body.dark-theme .shwapno-action-footer .btn-shwapno-sub.btn-qr-checkout {
            background: #292524 !important;
            border-color: #57534e !important;
            color: #ffffff !important;
        }

        /* MOBILE WORKFLOW STYLING */
        @media (max-width: 991.98px) {
            .shwapno-pos-wrapper {
                height: auto !important;
                min-height: auto !important;
            }
            .shwapno-main-workspace {
                flex-direction: column !important;
            }
            .shwapno-cart-section,
            .shwapno-register-section {
                flex: 1 1 100% !important;
                width: 100% !important;
                max-width: 100% !important;
                min-width: 0 !important;
            }
            .shwapno-table-card {
                height: 350px !important;
            }
        }

        /* ==========================================================================
           POS PRODUCT CATALOG POPUP MODAL (Always Full-Width Main POS)
           ========================================================================== */
        .pos-layout-row .main-pos-col {
            flex: 0 0 100% !important;
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
        }

        body.catalog-body-locked {
            overflow: hidden !important;
        }

        #category-sidebar.sidebar-pos-hidden,
        #category-sidebar-alt.sidebar-pos-hidden,
        .sidebar-hidden #category-sidebar:not(.catalog-modal-open),
        .sidebar-hidden #category-sidebar-alt:not(.catalog-modal-open) {
            display: none !important;
        }

        #category-sidebar.catalog-modal-open,
        #category-sidebar-alt.catalog-modal-open {
            display: flex !important;
            position: fixed !important;
            inset: 0 !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            width: 100vw !important;
            max-width: 100vw !important;
            min-width: 0 !important;
            height: 100vh !important;
            margin: 0 !important;
            padding: 20px !important;
            background: rgba(12, 10, 9, 0.65) !important;
            backdrop-filter: blur(4px) !important;
            -webkit-backdrop-filter: blur(4px) !important;
            z-index: 1200 !important;
            align-items: center !important;
            justify-content: center !important;
            flex: none !important;
            order: initial !important;
            box-sizing: border-box !important;
        }

        #category-sidebar.catalog-modal-open > .card.card_top,
        #category-sidebar-alt.catalog-modal-open > .card.card_top {
            width: 100% !important;
            max-width: 1080px !important;
            height: 86vh !important;
            max-height: 820px !important;
            min-height: 420px !important;
            margin: 0 auto !important;
            border-radius: 16px !important;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.45) !important;
            border: 1px solid #44403c !important;
            display: flex !important;
            flex-direction: column !important;
            overflow: hidden !important;
            animation: posCatalogPopIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        #category-sidebar.catalog-modal-open > .card.card_top > .card-body,
        #category-sidebar-alt.catalog-modal-open > .card.card_top > .card-body {
            flex: 1 1 auto !important;
            min-height: 0 !important;
            height: auto !important;
            display: flex !important;
            flex-direction: column !important;
            overflow: hidden !important;
        }

        @keyframes posCatalogPopIn {
            0% { opacity: 0; transform: translateY(14px) scale(0.97); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }

        .pos-catalog-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: linear-gradient(135deg, #1c1917 0%, #292524 100%);
            border-bottom: 2px solid #872c00;
            color: #ffffff;
            padding: 12px 16px;
            flex-shrink: 0;
        }

        .pos-catalog-modal-title {
            font-size: 14.5px;
            font-weight: 800;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            letter-spacing: 0.2px;
        }

        .pos-catalog-cart-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #872c00;
            color: #ffffff;
            border: 1px solid rgba(253, 186, 116, 0.35);
            padding: 3px 10px;
            border-radius: 9999px;
            font-size: 11.5px;
            font-weight: 700;
        }

        .pos-catalog-close-btn {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.26);
            color: #ffffff;
            font-size: 22px;
            font-weight: 700;
            line-height: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            padding: 0;
            transition: all 0.15s ease;
        }

        .pos-catalog-close-btn:hover {
            background: #be123c;
            border-color: #fb7185;
            color: #ffffff;
            transform: scale(1.06);
        }

        /* Keep active category pill harmonized with Warm Copper */
        .pos-cat-pill.active {
            background: linear-gradient(135deg, #872c00 0%, #692100 100%) !important;
            box-shadow: 0 3px 10px rgba(135, 44, 0, 0.3) !important;
        }
        .pos-cat-pill:hover {
            border-color: #872c00 !important;
            color: #872c00 !important;
        }

        /* Ensure Bootstrap modals (IMEI, Variation, Customer) & Select2 stay above the Catalog Popup */
        .modal-backdrop {
            z-index: 1240 !important;
        }
        .modal {
            z-index: 1250 !important;
        }
        .select2-container--open {
            z-index: 1260 !important;
        }

        @media (max-width: 767.98px) {
            #category-sidebar.catalog-modal-open,
            #category-sidebar-alt.catalog-modal-open {
                padding: 10px !important;
            }
            #category-sidebar.catalog-modal-open > .card.card_top,
            #category-sidebar-alt.catalog-modal-open > .card.card_top {
                height: 90vh !important;
                max-height: none !important;
                min-height: 0 !important;
                border-radius: 14px !important;
            }
            .pos-catalog-modal-header {
                padding: 10px 12px;
            }
            .pos-catalog-modal-title {
                font-size: 13px;
            }
        }

        /* ==========================================================================
           MODERN 3-COLUMN SPLIT POS DESIGN (LEFT IMAGE CATALOG + CENTER 10+ CART + RIGHT FULL BILLING)
           ========================================================================== */
        @media (min-width: 992px) {
            .invoice-contentbar {
                padding: 6px 8px !important;
            }

            .pos-layout-row {
                display: flex !important;
                flex-direction: row !important;
                flex-wrap: nowrap !important;
                align-items: stretch !important;
                gap: 8px !important;
                width: 100% !important;
                height: calc(100vh - 56px) !important;
                max-height: calc(100vh - 56px) !important;
                min-height: 0 !important;
                margin: 0 !important;
                overflow: hidden !important;
            }

            body.kiosk-mode .pos-layout-row {
                height: calc(100vh - 8px) !important;
                max-height: calc(100vh - 8px) !important;
            }

            /* LEFT PANEL: DOCKED PRODUCT CATALOG WITH IMAGES */
            .pos-layout-row #category-sidebar,
            .pos-layout-row #category-sidebar-alt {
                order: 1 !important;
                position: relative !important;
                inset: auto !important;
                flex: 0 0 32% !important;
                width: 32% !important;
                min-width: 288px !important;
                max-width: 450px !important;
                height: 100% !important;
                max-height: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                background: transparent !important;
                backdrop-filter: none !important;
                -webkit-backdrop-filter: none !important;
                z-index: 2 !important;
                display: flex !important;
                flex-direction: column !important;
                overflow: hidden !important;
            }

            .pos-layout-row.sidebar-hidden #category-sidebar,
            .pos-layout-row.sidebar-hidden #category-sidebar-alt,
            .pos-layout-row #category-sidebar.sidebar-pos-hidden,
            .pos-layout-row #category-sidebar-alt.sidebar-pos-hidden {
                display: none !important;
            }

            /* RIGHT/MAIN POS WORKSPACE (CENTER CART + RIGHT BILLING) */
            .pos-layout-row .main-pos-col {
                order: 2 !important;
                flex: 1 1 auto !important;
                width: auto !important;
                max-width: none !important;
                min-width: 0 !important;
                height: 100% !important;
                display: flex !important;
                flex-direction: column !important;
                padding: 0 !important;
                margin: 0 !important;
                overflow: hidden !important;
            }

            .pos-layout-row .main-pos-col > form {
                height: 100% !important;
                display: flex !important;
                flex-direction: column !important;
                min-height: 0 !important;
            }

            .pos-layout-row .shwapno-pos-wrapper {
                height: 100% !important;
                min-height: 0 !important;
                gap: 6px !important;
                background: transparent !important;
            }
        }

        /* DOCKED CATALOG CARD STYLING */
        .pos-catalog-panel-card {
            height: 100% !important;
            max-height: 100% !important;
            min-height: 0 !important;
            border-radius: 10px !important;
            border: 1px solid #e7e5e4 !important;
            display: flex !important;
            flex-direction: column !important;
            overflow: hidden !important;
            margin: 0 !important;
            background: #ffffff !important;
        }

        .pos-catalog-panel-card > .card-body {
            flex: 1 1 auto !important;
            min-height: 0 !important;
            height: auto !important;
            display: flex !important;
            flex-direction: column !important;
            overflow: hidden !important;
            padding: 8px !important;
        }

        /* Catalog header bar: hidden when docked to eliminate wasted space */
        .pos-catalog-panel-card > .pos-catalog-modal-header,
        .sidebar-pos-col:not(.catalog-modal-open) .pos-catalog-modal-header {
            display: none !important;
        }

        .sidebar-pos-col.catalog-modal-open .pos-catalog-modal-header {
            display: flex !important;
            padding: 7px 11px !important;
            border-radius: 9px 9px 0 0 !important;
        }

        .pos-catalog-panel-card .pos-catalog-modal-title {
            font-size: 13px !important;
        }

        .pos-catalog-panel-card .pos-catalog-close-btn {
            width: 26px !important;
            height: 26px !important;
            font-size: 17px !important;
            border-radius: 6px !important;
        }

        .pos-cat-search-icon {
            height: 32px !important;
            padding: 0 8px !important;
            border-radius: 7px 0 0 7px !important;
            border-color: #d6d3d1 !important;
        }

        .pos-catalog-panel-card .live-product-search-input {
            height: 32px !important;
            font-size: 12px !important;
            border-radius: 0 7px 7px 0 !important;
            border-color: #d6d3d1 !important;
            padding: 4px 8px !important;
        }

        .pos-cat-select-wrap {
            width: 112px;
            flex-shrink: 0;
        }

        .pos-cat-select-wrap .select2-container .select2-selection--single {
            height: 32px !important;
            border-radius: 7px !important;
            border-color: #d6d3d1 !important;
            display: flex !important;
            align-items: center !important;
            font-size: 11.5px !important;
        }

        .pos-catalog-panel-card .pos-category-pills {
            display: flex !important;
            align-items: center;
            gap: 5px;
            overflow-x: auto;
            padding: 3px 0 2px 0;
            scrollbar-width: thin;
        }

        .pos-catalog-panel-card .pos-cat-pill {
            padding: 3px 9px !important;
            font-size: 11px !important;
            border-radius: 9999px !important;
            white-space: nowrap !important;
            flex-shrink: 0 !important;
        }

        .pos-products-scroll {
            flex: 1 1 auto !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            min-height: 0 !important;
            padding-right: 2px;
        }

        /* RESPONSIVE VISUAL IMAGE PRODUCT GRID */
        .pos-catalog-grid {
            display: grid !important;
            grid-template-columns: repeat(auto-fill, minmax(96px, 1fr)) !important;
            gap: 7px !important;
            width: 100% !important;
            padding: 2px 1px !important;
        }

        @media (min-width: 1480px) {
            .pos-catalog-grid {
                grid-template-columns: repeat(auto-fill, minmax(104px, 1fr)) !important;
            }
        }

        .pos-catalog-card-wrap {
            min-width: 0;
            display: flex;
        }

        .pos-pro-card.product-bar.productcss {
            width: 100% !important;
            min-height: 0 !important;
            height: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            border-radius: 10px !important;
            border: 1px solid #e7e5e4 !important;
            background: #ffffff !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: space-between !important;
            overflow: hidden !important;
            cursor: pointer !important;
            position: relative !important;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
            transition: transform 0.14s ease, border-color 0.14s ease, box-shadow 0.14s ease !important;
        }

        .pos-pro-card.product-bar.productcss:hover {
            transform: translateY(-2px) !important;
            border-color: #872c00 !important;
            box-shadow: 0 6px 14px rgba(135, 44, 0, 0.14) !important;
        }

        .pos-pro-card.product-bar.productcss:active {
            transform: scale(0.97) !important;
        }

        .pos-pro-card.pos-card-added {
            border-color: #059669 !important;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.28) !important;
        }

        .pos-pro-img-wrap.product-head {
            position: relative !important;
            width: 100% !important;
            height: 74px !important;
            min-height: 74px !important;
            max-height: 74px !important;
            margin: 0 !important;
            padding: 0 !important;
            overflow: hidden !important;
            background: #f5f5f4 !important;
            border-radius: 9px 9px 0 0 !important;
        }

        .pos-pro-img-wrap.product-head img {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            object-position: center !important;
            display: block !important;
            transition: transform 0.2s ease !important;
        }

        .pos-pro-card:hover .pos-pro-img-wrap img {
            transform: scale(1.06);
        }

        .pos-pro-price-pill {
            position: absolute;
            bottom: 4px;
            right: 4px;
            background: rgba(28, 25, 23, 0.88);
            color: #ffffff;
            font-size: 10px;
            font-weight: 800;
            padding: 1px 6px;
            border-radius: 5px;
            line-height: 1.35;
            letter-spacing: 0.1px;
            backdrop-filter: blur(2px);
            box-shadow: 0 1px 4px rgba(0,0,0,0.22);
        }

        .pos-pro-add-fab {
            position: absolute;
            top: 4px;
            right: 4px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #872c00;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            opacity: 0;
            transform: scale(0.8);
            transition: all 0.15s ease;
            box-shadow: 0 2px 6px rgba(135, 44, 0, 0.4);
        }

        .pos-pro-card:hover .pos-pro-add-fab {
            opacity: 1;
            transform: scale(1);
        }

        .pos-pro-body.product-body {
            padding: 5px 6px 6px 6px !important;
            text-align: left !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 3px !important;
            flex: 1 1 auto !important;
            justify-content: space-between !important;
        }

        .pos-pro-name.product-name {
            font-size: 11px !important;
            font-weight: 700 !important;
            line-height: 1.22 !important;
            height: 27px !important;
            color: #1c1917 !important;
            overflow: hidden !important;
            display: -webkit-box !important;
            -webkit-line-clamp: 2 !important;
            -webkit-box-orient: vertical !important;
            margin: 0 !important;
            text-align: left !important;
        }

        .pos-pro-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 4px;
            font-size: 9.5px;
            line-height: 1.1;
        }

        .pos-pro-code {
            color: #78716c;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            max-width: 52%;
        }

        .pos-pro-stock {
            white-space: nowrap;
            font-size: 9.5px !important;
        }

        /* ACTIVE STATE FOR TOPBAR CATALOG BUTTON */
        .btn-shwapno-head.category-toggle-btn.catalog-active,
        .btn-shwapno-tool.category-toggle-btn.catalog-active {
            background: #872c00 !important;
            border-color: #fdba74 !important;
            color: #ffffff !important;
            box-shadow: 0 2px 8px rgba(135, 44, 0, 0.4);
        }

        /* TIGHTENED HEADER & OPERATION BAR TO MAXIMIZE CART & BILLING VERTICAL SPACE */
        .shwapno-header-bar {
            padding: 5px 10px !important;
            gap: 6px !important;
        }

        .shwapno-operation-bar {
            padding: 5px 8px !important;
            gap: 6px !important;
            flex-wrap: nowrap !important;
        }

        .shwapno-scan-box {
            flex: 1 1 210px !important;
            min-width: 165px !important;
        }

        .shwapno-scan-input,
        body:not(.dark-theme) .shwapno-pos-wrapper .shwapno-scan-input {
            height: 32px !important;
            font-size: 12.5px !important;
            padding: 4px 8px !important;
        }

        .shwapno-barcode-icon {
            height: 32px !important;
            padding: 0 8px !important;
            font-size: 13px !important;
        }

        .shwapno-customer-box {
            flex: 1 1 230px !important;
            min-width: 185px !important;
            gap: 4px !important;
        }

        .shwapno-date-wrap {
            width: 112px !important;
        }

        .shwapno-date-input {
            height: 32px !important;
            font-size: 11px !important;
            padding: 2px 4px !important;
        }

        .shwapno-customer-select-wrap {
            min-width: 115px !important;
        }

        .shwapno-customer-select-wrap .select2-container .select2-selection--single {
            height: 32px !important;
            font-size: 12px !important;
        }

        .shwapno-icon-btn {
            height: 32px !important;
            width: 32px !important;
        }

        .shwapno-fast-tools {
            gap: 4px !important;
        }

        .shwapno-items-counter {
            height: 32px !important;
            padding: 2px 6px !important;
            gap: 4px !important;
        }

        .shwapno-items-counter .counter-label {
            font-size: 9.5px !important;
        }

        .shwapno-items-counter .counter-badge {
            font-size: 12px !important;
            padding: 0 6px !important;
        }

        .btn-shwapno-tool {
            height: 32px !important;
            padding: 0 7px !important;
            font-size: 11px !important;
        }

        @media (max-width: 1280px) {
            .shwapno-operation-bar {
                flex-wrap: wrap !important;
            }
            .shwapno-items-counter .counter-label {
                display: none !important;
            }
        }

        /* CENTER CART PANEL: HIGH-DENSITY 10+ ITEM DESIGN & ZERO WHITESPACE */
        .shwapno-main-workspace {
            display: flex !important;
            flex-direction: row !important;
            align-items: stretch !important;
            gap: 8px !important;
            flex: 1 1 100% !important;
            height: 100% !important;
            max-height: 100% !important;
            min-height: 0 !important;
            width: 100% !important;
            overflow: hidden !important;
        }

        .shwapno-cart-section {
            flex: 1 1 auto !important;
            width: auto !important;
            min-width: 0 !important;
            display: flex !important;
            flex-direction: column !important;
            height: 100% !important;
            max-height: 100% !important;
            min-height: 0 !important;
        }

        .shwapno-table-card,
        .shwapno-cart-section .shwapno-table-card {
            background: #ffffff !important;
            border: 1px solid #e7e5e4 !important;
            border-radius: 8px !important;
            box-shadow: 0 1px 3px rgba(28, 25, 23, 0.05) !important;
            display: flex !important;
            flex-direction: column !important;
            flex: 1 1 100% !important;
            height: 100% !important;
            max-height: 100% !important;
            min-height: 0 !important;
            overflow: hidden !important;
        }

        .main-pos-col .table-responsive.shwapno-matrix-table-wrap,
        .shwapno-cart-section .table-responsive.shwapno-matrix-table-wrap,
        .shwapno-table-card .shwapno-matrix-table-wrap,
        .shwapno-matrix-table-wrap {
            display: block !important;
            flex: 1 1 100% !important;
            height: 100% !important;
            max-height: 100% !important;
            min-height: 0 !important;
            overflow-y: auto !important;
            overflow-x: auto !important;
            background: #ffffff !important;
            margin: 0 !important;
        }

        .shwapno-cart-table {
            width: 100% !important;
            margin-bottom: 0 !important;
        }

        .shwapno-cart-table thead tr.shwapno-thead-row th,
        body:not(.dark-theme) .shwapno-cart-table thead tr.shwapno-thead-row th {
            padding: 6px 4px !important;
            font-size: 10.5px !important;
            white-space: nowrap !important;
        }

        .shwapno-cart-table tbody td {
            padding: 3px 4px !important;
            font-size: 11.5px !important;
            line-height: 1.2 !important;
        }

        .pos-cart-item-cell {
            min-width: 90px;
            max-width: 160px;
        }

        .pos-cart-item-title-wrap {
            display: flex;
            align-items: center;
        }

        .pos-cart-item-title {
            font-size: 11.5px;
            line-height: 1.2;
            color: #1c1917;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
            word-break: break-word;
        }

        .pos-cart-item-subline {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-top: 1px;
            line-height: 1.1;
            flex-wrap: wrap;
        }

        .pos-cart-item-subline .stock-info-label {
            font-size: 9.5px !important;
            font-weight: 600;
            color: #059669 !important;
        }

        .pos-cart-rate-cell {
            min-width: 76px;
        }

        .pos-rate-flex-wrap {
            min-width: 72px;
        }

        .pos-cart-rate-cell input.rate {
            min-width: 48px !important;
            width: 100% !important;
            text-align: center !important;
            font-weight: 700 !important;
        }

        .pos-cart-disc-cell {
            min-width: 58px;
        }

        .pos-cart-disc-cell input.product_discount {
            min-width: 48px !important;
            width: 100% !important;
            text-align: center !important;
            font-weight: 700 !important;
            background: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 4px !important;
            padding: 2px 4px !important;
        }

        .pos-cart-disc-cell input.product_discount:focus {
            border-color: #872c00 !important;
            box-shadow: 0 0 0 2px rgba(135, 44, 0, 0.15) !important;
        }

        .pos-cart-total-cell {
            min-width: 74px;
        }

        .pos-cart-total-cell input.sub_total {
            min-width: 64px !important;
            width: 100% !important;
            text-align: right !important;
            font-weight: 800 !important;
            padding-right: 4px !important;
            background: #f8fafc !important;
        }

        .pos-cart-act-cell {
            width: 28px;
            min-width: 28px;
        }

        .shwapno-cart-table tbody td input.form-control {
            height: 26px !important;
            font-size: 11.5px !important;
            padding: 1px 3px !important;
        }

        .pos-compact-qty-group {
            width: 100%;
            min-width: 96px;
            max-width: 122px;
            margin: 0 auto;
        }

        .pos-compact-qty-group .qty-minus-btn,
        .pos-compact-qty-group .qty-plus-btn {
            height: 26px !important;
            padding: 0 5px !important;
            font-size: 9px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            border-color: #d6d3d1 !important;
        }

        .pos-compact-qty-group .qty-minus-btn {
            border-radius: 4px 0 0 4px !important;
        }

        .pos-compact-qty-group .qty-plus-btn {
            border-radius: 0 !important;
        }

        .pos-compact-qty-group input.quantity-input,
        .pos-compact-qty-group input.sub_qty {
            height: 26px !important;
            min-width: 30px !important;
            font-size: 12px !important;
            font-weight: 800 !important;
            padding: 1px 2px !important;
            text-align: center !important;
        }

        .pos-compact-qty-group .pos-unit-tag {
            height: 26px !important;
            padding: 0 4px !important;
            font-size: 9.5px !important;
            font-weight: 700 !important;
            text-transform: uppercase;
            background: #f5f5f4 !important;
            color: #57534e !important;
            border-radius: 0 4px 4px 0 !important;
            display: flex !important;
            align-items: center !important;
        }

        .shwapno-cart-action-strip {
            padding: 6px 8px !important;
        }

        /* RIGHT BILLING REGISTER: ZERO CUT-OFF, COMPLETE INFO, PINNED ACTION BUTTONS */
        .shwapno-register-section {
            flex: 0 0 278px !important;
            width: 278px !important;
            min-width: 266px !important;
            max-width: 320px !important;
        }

        @media (min-width: 1440px) {
            .shwapno-register-section {
                flex: 0 0 306px !important;
                width: 306px !important;
            }
        }

        .shwapno-register-card {
            padding: 8px !important;
            gap: 6px !important;
            overflow: hidden !important;
            display: flex !important;
            flex-direction: column !important;
            height: 100% !important;
            max-height: 100% !important;
            box-sizing: border-box !important;
        }

        .shwapno-register-body {
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            gap: 6px;
            padding-right: 1px;
        }

        .shwapno-ledger-box {
            padding: 6px 8px !important;
            gap: 4px !important;
        }

        .shwapno-ledger-subtotal {
            padding: 0 0 3px 0 !important;
            border-bottom: 1px dashed #d6d3d1 !important;
        }

        .shwapno-ledger-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4px;
        }

        .shwapno-ledger-cell {
            display: flex;
            flex-direction: column;
            gap: 1px;
        }

        .ledger-cell-label {
            font-size: 9.5px;
            font-weight: 700;
            margin: 0;
            line-height: 1.1;
            display: flex;
            align-items: center;
            gap: 2px;
        }

        .shwapno-inline-input {
            height: 25px !important;
            font-size: 11.5px !important;
            padding: 1px 5px !important;
        }

        .shwapno-pos-wrapper .pos-promo-wrap {
            padding: 2px !important;
            margin: 0 !important;
            border-radius: 5px !important;
        }

        .shwapno-pos-wrapper .pos-promo-wrap .pos_coupon_input {
            height: 25px !important;
            font-size: 11px !important;
            padding: 1px 5px !important;
            border-radius: 4px 0 0 4px !important;
        }

        .shwapno-pos-wrapper .pos-promo-wrap .apply-pos-coupon-btn {
            height: 25px !important;
            padding: 0 6px !important;
            font-size: 10.5px !important;
            border-radius: 0 4px 4px 0 !important;
            line-height: 1 !important;
        }

        .shwapno-grand-total-led {
            padding: 7px 10px !important;
            border-radius: 6px !important;
        }

        .shwapno-led-label {
            font-size: 9.5px !important;
            margin-bottom: 1px !important;
            letter-spacing: 0.7px !important;
        }

        .shwapno-led-display .shwapno-currency {
            font-size: 14px !important;
        }

        .shwapno-led-display .shwapno-led-val {
            font-size: 22px !important;
            line-height: 1.1 !important;
        }

        .shwapno-tender-box {
            gap: 5px !important;
            display: flex !important;
            flex-direction: column !important;
        }

        .shwapno-tender-label {
            font-size: 10.5px !important;
            margin-bottom: 1px !important;
        }

        .shwapno-account-select-row .select2-container .select2-selection--single {
            height: 27px !important;
            font-size: 11.5px !important;
        }

        .shwapno-account-select-row .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 25px !important;
            font-size: 11.5px !important;
        }

        .shwapno-tender-input-wrap {
            display: flex !important;
            flex-direction: column !important;
            gap: 1px !important;
        }

        .shwapno-quick-cash-row {
            display: flex !important;
            align-items: center !important;
            gap: 3px !important;
            width: 100% !important;
            margin-top: 2px !important;
            margin-bottom: 2px !important;
        }

        .shwapno-quick-cash-row .btn-quick-cash {
            flex: 1 1 0% !important;
            height: 25px !important;
            min-width: 0 !important;
            border-radius: 4px !important;
            font-size: 11px !important;
            font-weight: 700 !important;
            padding: 0 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        .shwapno-twin-status-row {
            gap: 5px !important;
        }

        .shwapno-status-box {
            padding: 4px 6px !important;
            gap: 1px !important;
        }

        .shwapno-status-box .box-label {
            font-size: 9.5px !important;
        }

        .shwapno-box-input {
            height: 20px !important;
            font-size: 13px !important;
            font-weight: 700 !important;
        }

        .shwapno-aux-tools-row {
            padding-top: 3px !important;
            gap: 4px !important;
        }

        .aux-pill, .aux-btn {
            font-size: 10px !important;
            padding: 1px 5px !important;
            height: 22px !important;
        }

        .shwapno-action-footer {
            flex-shrink: 0 !important;
            margin-top: auto !important;
            padding-top: 6px !important;
            border-top: 1px solid #e7e5e4 !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 5px !important;
        }

        .shwapno-action-footer .shwapno-action-subrow {
            display: grid !important;
            grid-template-columns: 1fr 1fr !important;
            gap: 4px !important;
            width: 100% !important;
        }

        .shwapno-action-footer .btn-shwapno-sub {
            height: 29px !important;
            font-size: 11px !important;
            padding: 0 4px !important;
            border-radius: 6px !important;
        }

        .shwapno-action-footer .btn-shwapno-main {
            height: 38px !important;
            font-size: 13px !important;
            font-weight: 800 !important;
            border-radius: 6px !important;
        }

        /* DARK THEME COMPATIBILITY FOR 3-COLUMN SPLIT POS */
        .dark-theme .pos-catalog-panel-card,
        body.dark-theme .pos-catalog-panel-card {
            background: #141211 !important;
            border-color: #292524 !important;
        }

        .dark-theme .pos-pro-card.product-bar.productcss,
        body.dark-theme .pos-pro-card.product-bar.productcss {
            background: #1c1917 !important;
            border-color: #292524 !important;
        }

        .dark-theme .pos-pro-card.product-bar.productcss:hover,
        body.dark-theme .pos-pro-card.product-bar.productcss:hover {
            border-color: #ea580c !important;
        }

        .dark-theme .pos-pro-name.product-name,
        body.dark-theme .pos-pro-name.product-name,
        .dark-theme .pos-cart-item-title,
        body.dark-theme .pos-cart-item-title {
            color: #f5f5f4 !important;
        }

        .dark-theme .pos-pro-img-wrap.product-head,
        body.dark-theme .pos-pro-img-wrap.product-head {
            background: #292524 !important;
        }

        .dark-theme .pos-cat-search-icon,
        body.dark-theme .pos-cat-search-icon {
            background: #1c1917 !important;
            border-color: #44403c !important;
        }

        .dark-theme .pos-catalog-panel-card .live-product-search-input,
        body.dark-theme .pos-catalog-panel-card .live-product-search-input {
            background: #1c1917 !important;
            border-color: #44403c !important;
            color: #f5f5f4 !important;
        }

        .dark-theme .pos-compact-qty-group .pos-unit-tag,
        body.dark-theme .pos-compact-qty-group .pos-unit-tag {
            background: #292524 !important;
            color: #d6d3d1 !important;
            border-color: #44403c !important;
        }

        .dark-theme .shwapno-action-footer,
        body.dark-theme .shwapno-action-footer {
            border-top-color: #292524 !important;
        }

        /* MOBILE / TABLET (< 992px): CLEAN 2-STEP SWITCHABLE WORKFLOW */
        @media (max-width: 991.98px) {
            .pos-layout-row {
                display: block !important;
                height: auto !important;
            }
            .pos-layout-row #category-sidebar,
            .pos-layout-row #category-sidebar-alt {
                width: 100% !important;
                max-width: 100% !important;
                min-width: 0 !important;
            }
            .pos-catalog-grid {
                grid-template-columns: repeat(auto-fill, minmax(110px, 1fr)) !important;
            }
            .shwapno-register-section {
                flex: 1 1 100% !important;
                width: 100% !important;
                max-width: 100% !important;
                min-width: 0 !important;
            }
            .shwapno-register-card {
                height: auto !important;
                overflow: visible !important;
            }
            .shwapno-register-body {
                overflow: visible !important;
            }
        }
    </style>
@endpush

@section('invoice')
    @php
        $show_imei = trim(strtolower(env('APP_IMEI'))) == 'yes';
        $show_warranty = trim(strtolower(env('APP_WARRANTY'))) == 'yes';
        $extra_cols = ($show_imei ? 1 : 0) + ($show_warranty ? 1 : 0);
        $current_branch_name = session('branch_name');
        if (!$current_branch_name && isset($allBranch) && $allBranch->isNotEmpty()) {
            $targetBranchId = ($userBranchId == 1 ? ($filterBranchId ?? auth()->user()->branch_id) : auth()->user()->branch_id);
            $active_b = $allBranch->firstWhere('id', $targetBranchId);
            $current_branch_name = $active_b ? $active_b->name : null;
        }
        if (!$current_branch_name && isset($branches) && $branches->isNotEmpty()) {
            $targetBranchId = ($userBranchId == 1 ? ($filterBranchId ?? auth()->user()->branch_id) : auth()->user()->branch_id);
            $active_b = $branches->firstWhere('id', $targetBranchId);
            $current_branch_name = $active_b ? $active_b->name : null;
        }
        if (!$current_branch_name && auth()->user()->branch) {
            $current_branch_name = auth()->user()->branch->name;
        }
        $current_branch_name = $current_branch_name ?? (get_setting('com_name') ?? __('Main Branch'));
        $isDefaultCatalogOpen = function_exists('is_pos_default_catalog_enabled') ? is_pos_default_catalog_enabled() : false;
    @endphp

    @if ($userBranchId == 1)
        @if ($filterBranchId != null)
            <div class="invoice-contentbar">
                <!-- Mobile 2-Step Workflow Navigation Tabs -->
                <div class="pos-mobile-nav-bar d-flex d-lg-none">
                    <button type="button" class="pos-mobile-tab-btn active btn-mob-tab-products" onclick="switchMobilePosMode('products')">
                        <i class="fa fa-boxes-stacked mr-1"></i> {{ __('1. Select Products') }}
                    </button>
                    <button type="button" class="pos-mobile-tab-btn btn-mob-tab-cart" onclick="switchMobilePosMode('cart')">
                        <i class="fa fa-shopping-cart mr-1"></i> {{ __('2. Cart & Pay') }}
                        <span class="mobile-cart-badge total_item">0</span>
                    </button>
                </div>

                <div class="pos-layout-row {{ !$isDefaultCatalogOpen ? 'sidebar-hidden' : '' }}" id="pos-row-container">
                    <!-- Start col: SHWAPNO POS WORKSPACE (Main) -->
                    <div class="main-pos-col" id="main-pos-area">
                        <form action="{{ !empty($isQuotationCreate) ? route('quotation.store') : route('invoice.store') }}" id="payment_form" method="POST">
                            @csrf

                            @if(isset($quotation))
                                <input type="hidden" name="quotation_id" value="{{ $quotation->id }}">
                            @endif

                            <input type="hidden" name="branch_id" id="branch_id" value="{{ $activeBranchId ?? ($filterBranchId ?: auth()->user()->branch_id) }}">

                            <div class="shwapno-pos-wrapper">
                                <!-- 1. FAST OPERATIONAL SCANNER & CUSTOMER STRIP -->
                                <div class="shwapno-operation-bar">
                                    <!-- Barcode & Item Search (Autofocus, F2) -->
                                    <div class="shwapno-scan-box">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text shwapno-barcode-icon" id="basic-addon1">
                                                    <i class="fa fa-barcode"></i>
                                                </span>
                                                @if(env('APP_MOBILE_SCANNER') == 'yes')
                                                    <span class="input-group-text bg-primary text-white cursor-pointer btn-scan-camera" style="cursor: pointer;" title="{{ __('Scan with Camera') }}"><i class="fa fa-camera"></i></span>
                                                @endif
                                            </div>
                                            <input type="text" class="form-control product_search shwapno-scan-input"
                                                placeholder="{{ __('Item Code / Barcode / Search Name (F2)...') }}"
                                                aria-label="{{ __('Item Code / Barcode') }}"
                                                onkeydown="return event.keyCode !== 13" autocomplete="off" autofocus>
                                        </div>
                                        @if(is_weight_scale_enabled())
                                        <div class="input-group mb-0 mt-1 weight-scale-scan-wrap">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text barcod_style font-weight-bold" style="background: #fef3c7; color: #92400e; border-color: #fcd34d; font-size: 11px;" title="{{ __('Digital Weighing Scale Barcode Reader') }}">
                                                    <i class="fa fa-balance-scale mr-1"></i> <span class="d-none d-md-inline">{{ __('SCALE') }}</span>
                                                </span>
                                            </div>
                                            <input type="text" id="product_search_scale" class="form-control font-weight-bold"
                                                placeholder="{{ __('Scan Barcode for weight product (e.g. 02000401500)...') }}"
                                                onkeydown="return event.keyCode !== 13" autocomplete="off">
                                        </div>
                                        @endif
                                    </div>

                                    <!-- Customer & Date (F3) -->
                                    <div class="shwapno-customer-box">
                                        <div class="shwapno-date-wrap">
                                            <input type="date" class="form-control shwapno-date-input" id="date"
                                                value="{{ date('Y-m-d') }}" name="date" max="{{ date('Y-m-d') }}" required>
                                        </div>
                                        <div class="shwapno-customer-select-wrap">
                                            <select class="select2" name="customer_id" id="customer_id">
                                                @foreach ($customers as $customer)
                                                    <option value="{{ $customer->id }}"
                                                        @if(env('APP_DISCOUNT_GROUP') == 'yes')
                                                        data-discount-type="{{ $customer->discountGroup?->type }}"
                                                        data-discount-value="{{ $customer->discountGroup?->value }}"
                                                        @endif>
                                                        {{ env('APP_COMPACT_CUSTOMER') == 'yes' ? $customer->phone : ($customer->name . ' - ' . $customer->phone) }} @if(env('APP_DISCOUNT_GROUP') == 'yes' && $customer->discountGroup) (Discount: {{ $customer->discountGroup->type == 'percentage' ? number_format($customer->discountGroup->value, 0).'%' : 'Tk '.number_format($customer->discountGroup->value, 0) }}) @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        @if(env('APP_AUTOMOBILE') == 'yes')
                                        <div id="vehicle_reg_wrapper" style="display:none; min-width:140px;">
                                            <select class="select2" name="vehicle_reg_no" id="vehicle_reg_no" style="width:100%;">
                                                <option value="">-- Reg No --</option>
                                            </select>
                                        </div>
                                        @endif

                                        @if(env('APP_COURIER_FRAUD_CHECK') == 'yes')
                                        <button type="button" onclick="checkCurrentCustomerFraudModal()" class="btn btn-warning shadow-sm text-white shwapno-icon-btn" title="{{ __('Check Courier Fraud Profile') }}">
                                            <i class="fa fa-shield-alt"></i>
                                        </button>
                                        @endif

                                        <a href="#" data-toggle="modal" data-target="#addModal" onclick="$('#addModal').modal('show'); return false;"
                                            class="btn btn-primary extra_btn shadow-sm shwapno-icon-btn" title="{{ __('Add New Customer') }}">
                                            <i class="feather icon-plus"></i>
                                        </a>
                                    </div>

                                    <!-- Status & Quick Action Buttons -->
                                    <div class="shwapno-fast-tools">
                                        <!-- Catalog Grid Toggle Icon Button -->
                                        <button type="button" class="btn-shwapno-tool category-toggle-btn {{ $isDefaultCatalogOpen ? 'catalog-active' : '' }}" onclick="toggleCategorySidebar()" title="{{ __('Toggle Product Grid (Catalog)') }}" style="width: 36px; min-width: 36px; padding: 0;">
                                            <i class="fa fa-th-large"></i>
                                        </button>

                                        <!-- Fullscreen / Kiosk Toggle Icon Button -->
                                        <button type="button" onclick="toggleKioskMode()" class="btn-shwapno-tool kiosk-toggle-btn" title="{{ __('Full View / Kiosk Mode') }}" style="width: 36px; min-width: 36px; padding: 0;">
                                            <i id="kiosk-btn-icon" class="fa-solid fa-expand"></i>
                                        </button>

                                        <!-- Customer-Facing Dual Screen Display (CFD) -->
                                        <button type="button" class="btn-shwapno-tool btn-cfd-open" onclick="openCustomerDisplayWindow()" title="{{ __('Open Customer-Facing Dual Screen (CFD)') }}" style="width: 36px; min-width: 36px; padding: 0; color: #0284c7;">
                                            <i class="fa-solid fa-tv"></i>
                                        </button>

                                        <!-- Bangla Soundbox Voice Alert Toggle -->
                                        <button type="button" class="btn-shwapno-tool btn-soundbox-toggle" id="soundbox_toggle_btn" onclick="toggleSoundboxState()" title="{{ __('Bangla Soundbox Voice Notification (Click to Toggle / Test)') }}" style="width: 36px; min-width: 36px; padding: 0; color: #16a34a;">
                                            <i class="fa-solid fa-volume-high"></i>
                                        </button>

                                        <div class="shwapno-items-counter">
                                            <span class="counter-label">{{ __('No. of Items') }}</span>
                                            <span class="counter-badge total_item">0</span>
                                        </div>

                                        <button type="button" class="btn-shwapno-tool hold_invoice_btn" id="hold_invoice_btn" title="{{ __('Hold Current Cart (F4)') }}">
                                            <i class="fa fa-pause-circle mr-1"></i> {{ __('Hold') }}
                                        </button>

                                        <button type="button" class="btn-shwapno-tool hold_list_btn" id="hold_list_btn" title="{{ __('View Hold Invoices') }}">
                                            <i class="fa fa-list mr-1"></i> {{ __('Recall') }} (<span class="hold_count" id="hold_count">{{ $hold_count ?? 0 }}</span>)
                                        </button>

                                        <button type="button" class="btn-shwapno-tool offline_sync_btn" id="offline_sync_btn" title="{{ __('Sync Offline Data') }}" style="padding: 0 8px;">
                                            <i class="fa fa-refresh"></i>
                                        </button>

                                        <button type="button" class="btn-shwapno-tool offline_sales_btn" id="offline_sales_btn" data-toggle="modal" data-target="#offlineSalesModal" title="{{ __('Offline Sales') }}">
                                            <i class="fa fa-wifi mr-1"></i> (<span class="offline_sale_count" id="offline_sale_count">0</span>)
                                        </button>
                                    </div>
                                </div>

                                <!-- 3. MAIN 2-COLUMN WORKSPACE (68% LEFT CART + 32% RIGHT REGISTER) -->
                                <div class="shwapno-main-workspace">

                                    <!-- LEFT PANEL: EXCEL MATRIX CART TABLE (68%) -->
                                    <div class="shwapno-cart-section">
                                        <div class="shwapno-table-card">
                                            <div class="table-responsive shwapno-matrix-table-wrap">
                                                <table class="table shwapno-cart-table table-striped text-center">
                                                    <thead>
                                                        <tr class="shwapno-thead-row">
                                                            <th width="26%" class="text-left pl-2">{{ __('Item / Variation') }}</th>
                                                            <th width="16%">{{ __('Rate') }}</th>
                                                            @if ($show_imei)
                                                                <th width="11%">{{ __('IMEI') }}</th>
                                                            @endif
                                                            @if ($show_warranty)
                                                                <th width="10%">{{ __('Warranty') }}</th>
                                                            @endif
                                                            <th width="19%" style="min-width: 104px;">{{ __('Qty') }}</th>
                                                            <th width="14%">{{ __('Disc') }}</th>
                                                            <th width="19%">{{ __('Total') }}</th>
                                                            <th width="6%">{{ __('Act') }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="tbody">
                                                        <!-- Item rows -->
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- RIGHT PANEL: COMPLETE COMPACT BILLING REGISTER -->
                                    <div class="shwapno-register-section">
                                        <div class="shwapno-register-card">

                                            <div class="shwapno-register-body">
                                                <!-- 1. Financial Ledger Breakdown (Ultra-Compact Complete Info) -->
                                                <div class="shwapno-ledger-box">
                                                    <div class="shwapno-ledger-row shwapno-ledger-subtotal">
                                                        <span class="ledger-label"><i class="fa fa-calculator mr-1 text-muted"></i> {{ __('Subtotal') }}</span>
                                                        <span class="ledger-value font-weight-bold">৳ <span class="sub_total">0.00</span></span>
                                                    </div>

                                                    <!-- Compact 2-Column Row: Discount & Delivery -->
                                                    <div class="shwapno-ledger-grid-2">
                                                        <div class="shwapno-ledger-cell">
                                                            <label class="ledger-cell-label text-danger"><i class="fa fa-percent"></i> {{ __('Discount') }}</label>
                                                            <input type="text" class="form-control form-control-sm shwapno-inline-input discount_amount text-right font-weight-bold"
                                                                name="discount_amount" placeholder="0 or %" autocomplete="off">
                                                            <input type="hidden" class="discount" name="discount" value="0">
                                                        </div>
                                                        <div class="shwapno-ledger-cell">
                                                            <label class="ledger-cell-label text-secondary"><i class="fa fa-truck"></i> {{ __('Delivery') }}</label>
                                                            <input type="text" class="form-control form-control-sm shwapno-inline-input delivery_charge text-right font-weight-bold"
                                                                name="delivery_charge" placeholder="0" value="0" autocomplete="off">
                                                        </div>
                                                    </div>

                                                    @if (is_vat_enabled() || env('APP_LOYALTY') == 'yes')
                                                    <div class="shwapno-ledger-grid-2">
                                                        @if (is_vat_enabled())
                                                        <div class="shwapno-ledger-cell">
                                                            <label class="ledger-cell-label text-info"><i class="fa fa-receipt"></i> {{ __('VAT') }}</label>
                                                            <input type="text" class="form-control form-control-sm shwapno-inline-input vat text-right font-weight-bold"
                                                                name="vat" placeholder="0 or %" value="0" autocomplete="off">
                                                            <input type="hidden" class="vat_amount" name="vat_amount" value="0">
                                                        </div>
                                                        @endif

                                                        @if(env('APP_LOYALTY') == 'yes')
                                                        <div class="shwapno-ledger-cell" id="pay_point_col" style="display:none;">
                                                            <label class="ledger-cell-label text-warning"><i class="fa fa-star"></i> {{ __('Points') }}</label>
                                                            <div class="d-flex" style="gap: 3px;">
                                                                <input type="number" step="1" min="0" class="form-control form-control-sm shwapno-inline-input pay_point text-right font-weight-bold"
                                                                    name="pay_point" value="0" placeholder="0">
                                                                <button type="button" class="btn btn-xs btn-warning font-weight-bold text-white btn-use-max-points px-1 py-0" style="font-size: 9px; height: 26px;">MAX</button>
                                                            </div>
                                                        </div>
                                                        @endif
                                                    </div>
                                                    @endif
                                                    @if(env('APP_LOYALTY') != 'yes')
                                                        <input type="hidden" class="pay_point" name="pay_point" value="0">
                                                    @endif

                                                    <!-- Single-Line Compact Promo Code Row -->
                                                    <div class="pos-promo-wrap">
                                                        <div class="input-group input-group-sm">
                                                            <input type="text" class="form-control text-uppercase font-weight-bold pos_coupon_input" 
                                                                placeholder="{{ __('Promo Code...') }}">
                                                            <div class="input-group-append">
                                                                <button type="button" class="btn btn-primary apply-pos-coupon-btn font-weight-bold">
                                                                    <i class="fa fa-check mr-1"></i>{{ __('Apply') }}
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="applied-coupon-badge-wrap" style="display: none;">
                                                        <div class="badge badge-success p-1 d-flex align-items-center justify-content-between" style="font-size: 10.5px; background: #10b981;">
                                                            <span><i class="fa fa-check-circle mr-1"></i> <span class="applied-coupon-text"></span></span>
                                                            <button type="button" class="btn btn-xs text-white p-0 remove-pos-coupon-btn ml-2" style="background:none; border:none; line-height: 1; font-weight: bold; font-size: 13px;" title="{{ __('Remove Coupon') }}">&times;</button>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="coupon_id" id="applied_coupon_id" value="">
                                                    <input type="hidden" name="coupon_code" id="applied_coupon_code" value="">
                                                </div>

                                                <!-- 2. GRAND TOTAL LED HERO -->
                                                <div class="shwapno-grand-total-led">
                                                    <div class="shwapno-led-label">{{ __('NET PAYABLE / GRAND TOTAL') }}</div>
                                                    <div class="shwapno-led-display">
                                                        <span class="shwapno-currency">৳</span>
                                                        <span class="payable_amount shwapno-led-val">0.00</span>
                                                    </div>
                                                </div>

                                                <!-- 3. PAYMENT ACCOUNT & TENDER INPUT -->
                                                <div class="shwapno-tender-box">
                                                    <div class="shwapno-account-select-row">
                                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                                            <label class="shwapno-tender-label mb-0 font-weight-bold">
                                                                <i class="fa fa-wallet mr-1 text-primary"></i> {{ __('Payment Mode') }}
                                                            </label>
                                                            <label class="mb-0 cursor-pointer d-flex align-items-center" style="gap: 4px; font-size: 10.5px; font-weight: 600; color: #475569;">
                                                                <input type="radio" id="inlineOneAccountCompact" name="payment_type" value="pos" checked style="display:none;">
                                                                <input type="radio" id="inlineMultiAccountCompact" name="payment_type" value="checking" style="width: 12px; height: 12px;">
                                                                <span>{{ __('Multi-Account') }}</span>
                                                            </label>
                                                        </div>

                                                        <div id="inline-pos-section">
                                                            <select class="form-control select2" name="bank_id" required>
                                                                @foreach ($bank_accounts as $bank_account)
                                                                    @if(str_contains(strtolower($bank_account->bank_name), 'sslcommerz') && !is_ssl_enabled_for_branch($userBranchId ?? auth()->user()->branch_id))
                                                                        @continue
                                                                    @endif
                                                                    <option value="{{ $bank_account->id }}">{{ $bank_account->bank_name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <!-- Multi Account Sub-Grid -->
                                                    <div id="inline-checking-section" class="inline-checking-section" style="display:none; margin-bottom: 4px; padding: 6px; border-radius: 6px; background: #f8fafc; border: 1px dashed #cbd5e1;">
                                                        <label class="checkout-col label inline-checking-title" style="font-size: 10px; font-weight: 700; text-transform: uppercase; margin-bottom: 4px;">{{ __('Bank Accounts') }}</label>
                                                        <div class="row no-gutters">
                                                            @foreach ($bank_accounts as $bank_account)
                                                                <div class="col-6 p-1">
                                                                    <div class="d-flex align-items-center justify-content-between">
                                                                        <span class="bank-name-label text-truncate" style="font-size: 10.5px; font-weight: 600;">{{ $bank_account->bank_name }}</span>
                                                                        <input type="number" name="amounts[{{ $bank_account->id }}]"
                                                                            class="form-control bank-amount-input ml-1" placeholder="0" min="0" value="0" style="max-width: 70px; height: 24px; border-radius: 4px; padding: 2px 4px; font-size: 11px; text-align: center;">
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>

                                                    <!-- Paid Amount (Tender Input) -->
                                                    <div class="shwapno-tender-input-wrap">
                                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                                            <label class="shwapno-tender-label mb-0 font-weight-bold">
                                                                <i class="fa fa-hand-holding-dollar mr-1 text-success"></i> {{ __('Paid Amount') }}
                                                            </label>
                                                            <a href="javascript:void(0);" class="text-primary small font-weight-bold" onclick="setExactCash()">{{ __('Exact Paid') }}</a>
                                                        </div>
                                                        <div class="input-group input-group-sm">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text font-weight-bold" style="background: #f0fdf4; color: #15803d; border-color: #86efac;">৳</span>
                                                            </div>
                                                            <input type="number" step="any" class="form-control pay_amount font-weight-bold" name="pay_amount" value="0.00" placeholder="0.00" style="font-size: 13.5px; text-align: right; border-color: #86efac; color: #166534;" autocomplete="off">
                                                        </div>
                                                    </div>

                                                    <!-- Quick Cash Buttons Row -->
                                                    <div class="shwapno-quick-cash-row">
                                                        <button type="button" class="btn-quick-cash" onclick="addQuickCash(50)">+50</button>
                                                        <button type="button" class="btn-quick-cash" onclick="addQuickCash(100)">+100</button>
                                                        <button type="button" class="btn-quick-cash" onclick="addQuickCash(500)">+500</button>
                                                        <button type="button" class="btn-quick-cash" onclick="addQuickCash(1000)">+1000</button>
                                                        <button type="button" class="btn-quick-cash btn-quick-cash-clear" onclick="clearTenderCash()" title="{{ __('Clear tender input') }}"><i class="fa fa-eraser mr-1"></i>{{ __('Clear') }}</button>
                                                    </div>

                                                    <!-- Twin Change Return & Due Amount Output Boxes -->
                                                    <div class="shwapno-twin-status-row">
                                                        <!-- CHANGE RETURN (Green) -->
                                                        <div class="shwapno-status-box change-box">
                                                            <span class="box-label"><i class="fa fa-hand-holding-dollar mr-1"></i> {{ __('Change') }}</span>
                                                            <div class="box-val-wrap">
                                                                <span class="box-currency">৳</span>
                                                                <input type="text" class="form-control shwapno-box-input inline_change_amount font-weight-bold text-success" readonly value="0.00">
                                                            </div>
                                                        </div>

                                                        <!-- DUE AMOUNT (Red) -->
                                                        <div class="shwapno-status-box due-box">
                                                            <span class="box-label"><i class="fa fa-clock mr-1"></i> {{ __('Due') }}</span>
                                                            <div class="box-val-wrap">
                                                                <span class="box-currency">৳</span>
                                                                <input type="text" class="form-control shwapno-box-input inline_due_amount font-weight-bold text-danger" readonly value="0.00">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Extra Features Row (Installment, Online, Note, Ref Inv) -->
                                                    <div class="shwapno-aux-tools-row">
                                                        @if(env('APP_INSTALLMENT') == 'yes')
                                                        <label class="mb-0 cursor-pointer d-flex align-items-center aux-pill" title="{{ __('Installment Plan') }}">
                                                            <input type="checkbox" id="is_installment" class="is_installment_toggle mr-1" name="is_installment" value="1">
                                                            <span class="font-weight-bold text-orange"><i class="fa-solid fa-calculator"></i> {{ __('EMI') }}</span>
                                                            <span class="badge installment-details-badge ml-1" style="display: none; font-size: 9px; padding: 2px 5px; background: #ea580c; color: #fff;"></span>
                                                        </label>
                                                        @endif

                                                        @if(env('APP_ONLINE') == 'yes')
                                                        <label class="mb-0 cursor-pointer d-flex align-items-center aux-pill" title="{{ __('Online Order') }}">
                                                            <input type="checkbox" class="online-sale-toggle-chk mr-1">
                                                            <span class="font-weight-bold text-primary"><i class="fa fa-globe"></i> {{ __('Online') }}</span>
                                                            <span class="badge badge-primary online-details-badge ml-1" style="display: none; font-size: 9px;"></span>
                                                        </label>
                                                        @endif

                                                        @if(env('APP_INVOICE_NOTE') == 'yes')
                                                        <button type="button" class="btn btn-sm btn-pos-note-trigger aux-btn" title="{{ __('Invoice Note') }}">
                                                            <i class="fa-solid fa-note-sticky text-primary mr-1"></i> {{ __('Note') }}
                                                            <span class="badge badge-primary pos-note-badge ml-1" style="display: {{ (!empty($preOrder->note) || !empty($quotation->note)) ? 'inline-block' : 'none' }};">✓</span>
                                                        </button>
                                                        @endif

                                                        @if(env('APP_REF_INV') == 'yes')
                                                        <input type="text" class="form-control form-control-sm aux-input" name="ref_no" id="ref_no" placeholder="{{ __('Ref Inv') }}" value="{{ $preOrder->ref_no ?? $quotation->ref_no ?? '' }}">
                                                        @endif
                                                    </div>
                                                </div>

                                                <!-- 4. PINNED ACTION SETTLEMENT BUTTONS -->
                                                <div class="shwapno-action-footer">
                                                    @if(!empty($isQuotationCreate))
                                                    <button type="button" class="btn-shwapno-main btn-checkout" id="checkout" title="Shortcut: F12 or Enter">
                                                        <i class="fa-solid fa-file-invoice mr-1"></i> {{ __('CREATE QUOTATION & PRINT (F12)') }}
                                                    </button>
                                                    @elseif(isset($quotation))
                                                    <button type="button" class="btn-shwapno-main btn-checkout" id="checkout" title="Shortcut: F12 or Enter">
                                                        <i class="fa-solid fa-receipt mr-1"></i> {{ __('UPDATE QUOTATION') }}
                                                    </button>
                                                    @elseif(isset($preOrder) && !request('convert_mode'))
                                                    <button type="button" class="btn-shwapno-main btn-pre-order-submit" title="{{ __('Update Pre-Order') }}">
                                                        <i class="fa-solid fa-save mr-2"></i> {{ __('UPDATE PRE-ORDER') }}
                                                    </button>
                                                    @else
                                                    @if(env('APP_ONLINE') == 'yes' && !request('convert_mode'))
                                                    <button type="button" class="btn-shwapno-sub btn-pre-order-submit mb-1" style="height: 25px; font-size: 10px;" title="{{ __('Place Pre-Order without stock deduction') }}">
                                                        <i class="fa-solid fa-clock mr-1"></i> {{ __('PRE-ORDER') }}
                                                    </button>
                                                    @endif

                                                    <div class="shwapno-action-subrow">
                                                        <button type="button" class="btn-shwapno-sub btn-full-due full_due_btn" title="Shortcut: F9">
                                                            <i class="fa-solid fa-circle-minus mr-1"></i> {{ __('DUE (F9)') }}
                                                        </button>
                                                        <button type="button" class="btn-shwapno-sub btn-qr-checkout" id="qr_checkout_btn" onclick="openDynamicQrModal()" title="Shortcut: F10">
                                                            <i class="fa-solid fa-qrcode mr-1"></i> {{ __('QR PAY (F10)') }}
                                                        </button>
                                                    </div>
                                                    <button type="button" class="btn-shwapno-main btn-checkout" id="checkout" title="Shortcut: F12 or Enter">
                                                        <i class="fa-solid fa-print mr-1"></i> {{ __('BILL & PRINT (F12)') }}
                                                    </button>
                                                    @endif
                                                </div>
                                            </div>

                                            <!-- Hidden inputs for JS compatibility -->
                                            <input type="hidden" name="payable_amount" id="payable_amount" value="">
                                            <input type="hidden" name="paid_amount" id="paid_amount" value="">
                                            <input type="hidden" name="due_amount" id="due_amount" value="">
                                            <input type="hidden" name="balance" id="balance" value="">
                                            <input type="hidden" name="previous_due" id="previous_due">
                                            <input type="number" step="any" name="estimated_amount" value="0" class="estimated_amount" style="display:none;">
                                            <input type="hidden" name="note" class="note-input pos-invoice-note-field" value="{{ $preOrder->note ?? $quotation->note ?? '' }}">
                                            <input type="hidden" name="sale_type" class="sale-type-hidden-val" value="Outlet">
                                            <input type="hidden" name="courier_type" class="courier-select-val" value="">
                                            <input type="hidden" name="platform_id" class="platform-select-val" value="">
                                            <input type="hidden" name="source_link" class="source-link-val" value="">
                                            <input type="hidden" name="cod_amount" class="cod-amount-val" value="">
                                            <div class="installment-hidden-holder" style="display: none;">
                                                <input type="hidden" name="inst_advance_pay" class="inst_advance_pay_val" value="0.00">
                                                <input type="hidden" name="inst_remaining" class="inst_remaining_val" value="0.00">
                                                <input type="hidden" name="inst_total_installments" class="inst_total_installments_val" value="1">
                                                <input type="hidden" name="inst_interval_days" class="inst_interval_days_val" value="30">
                                                <input type="hidden" name="inst_total_duration" class="inst_total_duration_val" value="30">
                                                <input type="hidden" name="inst_interest_percent" class="inst_interest_percent_val" value="0">
                                                <input type="hidden" name="inst_interest_amount" class="inst_interest_amount_val" value="0.00">
                                                <input type="hidden" name="inst_per_installment" class="inst_per_installment_val" value="0.00">
                                                <input type="hidden" name="inst_total_with_interest" class="inst_total_with_interest_val" value="0.00">
                                                <input type="hidden" name="inst_first_due_date" class="inst_first_due_date_val" value="">
                                            </div>
                                        </div>
                                    </div>

                                </div>

                            </div>

                            <div class="modal fade" id="imeiModal" tabindex="-1" role="dialog" aria-hidden="true">
                                <div class="modal-dialog modal-md" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title">{{ __('Select IMEI(s)') }}</h5>
                                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <input type="text" id="imeiSearch" class="form-control mb-3" placeholder="{{ __('Search IMEI...') }}">
                                            </div>
                                            <div id="imeiList" style="max-height: 400px; overflow-y: auto;"></div>
                                        </div>
                                        <div class="modal-footer">
                                            <div class="mr-auto">
                                                {{ __('Selected') }}: <span id="selectedImeiCount" class="font-weight-bold">0</span>
                                            </div>
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Close') }}</button>
                                            <button type="button" id="confirmImei" class="btn btn-primary">{{ __('Confirm Selection') }}</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </form>
                    </div>
                    <!-- PRODUCTS (left) order:1 — Docked Visual Product Catalog -->
                    <div class="sidebar-pos-col {{ !$isDefaultCatalogOpen ? 'sidebar-pos-hidden' : '' }}" id="category-sidebar">
                        <div class="card card_top border-0 shadow-sm pos-catalog-panel-card">
                            <div class="pos-catalog-modal-header">
                                <div class="d-flex align-items-center" style="gap: 8px;">
                                    <span class="pos-catalog-modal-title">
                                        <i class="fa fa-th-large mr-1" style="color: #fdba74;"></i>{{ __('Products') }}
                                    </span>
                                    <span class="pos-catalog-cart-pill">
                                        <i class="fa fa-shopping-basket mr-1"></i><span class="total_item">0</span>
                                    </span>
                                </div>
                                <button type="button" class="pos-catalog-close-btn" onclick="toggleCategorySidebar()" title="{{ __('Hide Catalog') }}" aria-label="Hide Catalog">
                                    &times;
                                </button>
                            </div>
                            <div class="card-body p-2">
                                <!-- Catalog Topbar: Live Search & Category Selector -->
                                <div class="pos-catalog-header mb-2">
                                    <div class="d-flex align-items-center mb-1" style="gap: 6px;">
                                        <div class="input-group flex-grow-1">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-white border-right-0 text-muted pos-cat-search-icon">
                                                    <i class="fa fa-search" style="color: #872c00; font-size: 12px;"></i>
                                                </span>
                                            </div>
                                            <input type="text" class="form-control border-left-0 pl-1 live-product-search-input" placeholder="{{ __('Search products...') }}">
                                        </div>
                                        <div class="pos-cat-select-wrap">
                                            <select class="select2 form-control" name="category_id" id="getProductsByCat">
                                                <option selected value="">{{ __('All Cat') }}</option>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Interactive Horizontal Category Pills -->
                                    <div class="pos-category-pills">
                                        <button type="button" class="pos-cat-pill active" data-cat-id="">
                                            <i class="fa fa-th-large"></i> {{ __('All') }}
                                        </button>
                                        @foreach ($categories as $category)
                                            <button type="button" class="pos-cat-pill" data-cat-id="{{ $category->id }}">
                                                {{ $category->name }}
                                            </button>
                                        @endforeach
                                    </div>
                                </div>

                                <div id="products" class="pos-products-scroll">
                                    @include('backend.pages.invoice.scat-products')
                                    @if (env('APP_SERVICE') == 'yes' && isset($services) && count($services) > 0)
                                        <div class="mt-2 pt-2 border-top">
                                            <p class="font-weight-bold mb-1" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.4px; color: #64748b;">{{ __('Services') }}</p>
                                            <div class="pos-catalog-grid">
                                                @foreach($services as $product)
                                                    <div class="pos-catalog-card-wrap">
                                                        <div class="product-bar productcss product pos-pro-card" data-value="{{ $product->id }}">
                                                            <div class="product-head pos-pro-img-wrap">
                                                                <img src="{{ !empty($product->images) ? url('uploads/products/' . $product->images) : url('backend/images/no_images.png') }}" class="img-fluid" loading="lazy" alt="{{ $product->name }}">
                                                                <span class="pos-pro-price-pill">{{ number_format((float)$product->selling_price, 0) }} {{ empty(get_setting('com_currency')) ? '৳' : get_setting('com_currency') }}</span>
                                                            </div>
                                                            <div class="product-body pos-pro-body">
                                                                <div class="product-name pos-pro-name">{{ $product->name }}</div>
                                                                <div class="pos-pro-meta">
                                                                    <span class="product-code pos-pro-code">{{ $product->barcode }}</span>
                                                                    <span class="badge badge-info" style="font-size: 9px; padding: 1px 4px;">{{ __('Svc') }}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End col -->
                </div>
            </div>
        @else
            <div class="invoice-contentbar">
                <div class="row">
                    <div class="col-md-12 text-center mt-5">
                        <h2 class="text-danger">{{ __('Please Select Branch') }}</h2>
                    </div>
                </div>
            </div>
        @endif
        @else
        <div class="invoice-contentbar">
                <!-- Mobile 2-Step Workflow Navigation Tabs -->
                <div class="pos-mobile-nav-bar d-flex d-lg-none">
                    <button type="button" class="pos-mobile-tab-btn active btn-mob-tab-products" onclick="switchMobilePosMode('products')">
                        <i class="fa fa-boxes-stacked mr-1"></i> {{ __('1. Select Products') }}
                    </button>
                    <button type="button" class="pos-mobile-tab-btn btn-mob-tab-cart" onclick="switchMobilePosMode('cart')">
                        <i class="fa fa-shopping-cart mr-1"></i> {{ __('2. Cart & Pay') }}
                        <span class="mobile-cart-badge total_item">0</span>
                    </button>
                </div>

                <div class="pos-layout-row {{ !$isDefaultCatalogOpen ? 'sidebar-hidden' : '' }}" id="pos-row-container-alt">
                    <!-- Start col: SHWAPNO POS WORKSPACE (Main) -->
                    <div class="main-pos-col" id="main-pos-area-alt">
                        <form action="{{ !empty($isQuotationCreate) ? route('quotation.store') : route('invoice.store') }}" id="payment_form" method="POST">
                            @csrf

                            @if(isset($quotation))
                                <input type="hidden" name="quotation_id" value="{{ $quotation->id }}">
                            @endif

                            <input type="hidden" name="branch_id" id="branch_id" value="{{ $activeBranchId ?? ($filterBranchId ?: auth()->user()->branch_id) }}">

                            <div class="shwapno-pos-wrapper">
                                <!-- 1. FAST OPERATIONAL SCANNER & CUSTOMER STRIP -->
                                <div class="shwapno-operation-bar">
                                    <!-- Barcode & Item Search (Autofocus, F2) -->
                                    <div class="shwapno-scan-box">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text shwapno-barcode-icon" id="basic-addon1">
                                                    <i class="fa fa-barcode"></i>
                                                </span>
                                                @if(env('APP_MOBILE_SCANNER') == 'yes')
                                                    <span class="input-group-text bg-primary text-white cursor-pointer btn-scan-camera" style="cursor: pointer;" title="{{ __('Scan with Camera') }}"><i class="fa fa-camera"></i></span>
                                                @endif
                                            </div>
                                            <input type="text" class="form-control product_search shwapno-scan-input"
                                                placeholder="{{ __('Item Code / Barcode / Search Name (F2)...') }}"
                                                aria-label="{{ __('Item Code / Barcode') }}"
                                                onkeydown="return event.keyCode !== 13" autocomplete="off" autofocus>
                                        </div>
                                        @if(is_weight_scale_enabled())
                                        <div class="input-group mb-0 mt-1 weight-scale-scan-wrap">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text barcod_style font-weight-bold" style="background: #fef3c7; color: #92400e; border-color: #fcd34d; font-size: 11px;" title="{{ __('Digital Weighing Scale Barcode Reader') }}">
                                                    <i class="fa fa-balance-scale mr-1"></i> <span class="d-none d-md-inline">{{ __('SCALE') }}</span>
                                                </span>
                                            </div>
                                            <input type="text" id="product_search_scale" class="form-control font-weight-bold"
                                                placeholder="{{ __('Scan Barcode for weight product (e.g. 02000401500)...') }}"
                                                onkeydown="return event.keyCode !== 13" autocomplete="off">
                                        </div>
                                        @endif
                                    </div>

                                    <!-- Customer & Date (F3) -->
                                    <div class="shwapno-customer-box">
                                        <div class="shwapno-date-wrap">
                                            <input type="date" class="form-control shwapno-date-input" id="date"
                                                value="{{ date('Y-m-d') }}" name="date" max="{{ date('Y-m-d') }}" required>
                                        </div>
                                        <div class="shwapno-customer-select-wrap">
                                            <select class="select2" name="customer_id" id="customer_id">
                                                @foreach ($customers as $customer)
                                                    <option value="{{ $customer->id }}"
                                                        @if(env('APP_DISCOUNT_GROUP') == 'yes')
                                                        data-discount-type="{{ $customer->discountGroup?->type }}"
                                                        data-discount-value="{{ $customer->discountGroup?->value }}"
                                                        @endif>
                                                        {{ env('APP_COMPACT_CUSTOMER') == 'yes' ? $customer->phone : ($customer->name . ' - ' . $customer->phone) }} @if(env('APP_DISCOUNT_GROUP') == 'yes' && $customer->discountGroup) (Discount: {{ $customer->discountGroup->type == 'percentage' ? number_format($customer->discountGroup->value, 0).'%' : 'Tk '.number_format($customer->discountGroup->value, 0) }}) @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        @if(env('APP_AUTOMOBILE') == 'yes')
                                        <div id="vehicle_reg_wrapper" style="display:none; min-width:140px;">
                                            <select class="select2" name="vehicle_reg_no" id="vehicle_reg_no" style="width:100%;">
                                                <option value="">-- Reg No --</option>
                                            </select>
                                        </div>
                                        @endif

                                        @if(env('APP_COURIER_FRAUD_CHECK') == 'yes')
                                        <button type="button" onclick="checkCurrentCustomerFraudModal()" class="btn btn-warning shadow-sm text-white shwapno-icon-btn" title="{{ __('Check Courier Fraud Profile') }}">
                                            <i class="fa fa-shield-alt"></i>
                                        </button>
                                        @endif

                                        <a href="#" data-toggle="modal" data-target="#addModal" onclick="$('#addModal').modal('show'); return false;"
                                            class="btn btn-primary extra_btn shadow-sm shwapno-icon-btn" title="{{ __('Add New Customer') }}">
                                            <i class="feather icon-plus"></i>
                                        </a>
                                    </div>

                                    <!-- Status & Quick Action Buttons -->
                                    <div class="shwapno-fast-tools">
                                        <!-- Catalog Grid Toggle Icon Button -->
                                        <button type="button" class="btn-shwapno-tool category-toggle-btn {{ $isDefaultCatalogOpen ? 'catalog-active' : '' }}" onclick="toggleCategorySidebar()" title="{{ __('Toggle Product Grid (Catalog)') }}" style="width: 36px; min-width: 36px; padding: 0;">
                                            <i class="fa fa-th-large"></i>
                                        </button>

                                        <!-- Fullscreen / Kiosk Toggle Icon Button -->
                                        <button type="button" onclick="toggleKioskMode()" class="btn-shwapno-tool kiosk-toggle-btn" title="{{ __('Full View / Kiosk Mode') }}" style="width: 36px; min-width: 36px; padding: 0;">
                                            <i id="kiosk-btn-icon" class="fa-solid fa-expand"></i>
                                        </button>

                                        <!-- Customer-Facing Dual Screen Display (CFD) -->
                                        <button type="button" class="btn-shwapno-tool btn-cfd-open" onclick="openCustomerDisplayWindow()" title="{{ __('Open Customer-Facing Dual Screen (CFD)') }}" style="width: 36px; min-width: 36px; padding: 0; color: #0284c7;">
                                            <i class="fa-solid fa-tv"></i>
                                        </button>

                                        <!-- Bangla Soundbox Voice Alert Toggle -->
                                        <button type="button" class="btn-shwapno-tool btn-soundbox-toggle" id="soundbox_toggle_btn" onclick="toggleSoundboxState()" title="{{ __('Bangla Soundbox Voice Notification (Click to Toggle / Test)') }}" style="width: 36px; min-width: 36px; padding: 0; color: #16a34a;">
                                            <i class="fa-solid fa-volume-high"></i>
                                        </button>

                                        <div class="shwapno-items-counter">
                                            <span class="counter-label">{{ __('No. of Items') }}</span>
                                            <span class="counter-badge total_item">0</span>
                                        </div>

                                        <button type="button" class="btn-shwapno-tool hold_invoice_btn" id="hold_invoice_btn" title="{{ __('Hold Current Cart (F4)') }}">
                                            <i class="fa fa-pause-circle mr-1"></i> {{ __('Hold') }}
                                        </button>

                                        <button type="button" class="btn-shwapno-tool hold_list_btn" id="hold_list_btn" title="{{ __('View Hold Invoices') }}">
                                            <i class="fa fa-list mr-1"></i> {{ __('Recall') }} (<span class="hold_count" id="hold_count">{{ $hold_count ?? 0 }}</span>)
                                        </button>

                                        <button type="button" class="btn-shwapno-tool offline_sync_btn" id="offline_sync_btn" title="{{ __('Sync Offline Data') }}" style="padding: 0 8px;">
                                            <i class="fa fa-refresh"></i>
                                        </button>

                                        <button type="button" class="btn-shwapno-tool offline_sales_btn" id="offline_sales_btn" data-toggle="modal" data-target="#offlineSalesModal" title="{{ __('Offline Sales') }}">
                                            <i class="fa fa-wifi mr-1"></i> (<span class="offline_sale_count" id="offline_sale_count">0</span>)
                                        </button>
                                    </div>
                                </div>

                                <!-- 3. MAIN 2-COLUMN WORKSPACE (68% LEFT CART + 32% RIGHT REGISTER) -->
                                <div class="shwapno-main-workspace">

                                    <!-- LEFT PANEL: EXCEL MATRIX CART TABLE (68%) -->
                                    <div class="shwapno-cart-section">
                                        <div class="shwapno-table-card">
                                            <div class="table-responsive shwapno-matrix-table-wrap">
                                                <table class="table shwapno-cart-table table-striped text-center">
                                                    <thead>
                                                        <tr class="shwapno-thead-row">
                                                            <th width="26%" class="text-left pl-2">{{ __('Item / Variation') }}</th>
                                                            <th width="16%">{{ __('Rate') }}</th>
                                                            @if ($show_imei)
                                                                <th width="11%">{{ __('IMEI') }}</th>
                                                            @endif
                                                            @if ($show_warranty)
                                                                <th width="10%">{{ __('Warranty') }}</th>
                                                            @endif
                                                            <th width="19%" style="min-width: 104px;">{{ __('Qty') }}</th>
                                                            <th width="14%">{{ __('Disc') }}</th>
                                                            <th width="19%">{{ __('Total') }}</th>
                                                            <th width="6%">{{ __('Act') }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="tbody">
                                                        <!-- Item rows -->
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- RIGHT PANEL: COMPLETE COMPACT BILLING REGISTER -->
                                    <div class="shwapno-register-section">
                                        <div class="shwapno-register-card">

                                            <div class="shwapno-register-body">
                                                <!-- 1. Financial Ledger Breakdown (Ultra-Compact Complete Info) -->
                                                <div class="shwapno-ledger-box">
                                                    <div class="shwapno-ledger-row shwapno-ledger-subtotal">
                                                        <span class="ledger-label"><i class="fa fa-calculator mr-1 text-muted"></i> {{ __('Subtotal') }}</span>
                                                        <span class="ledger-value font-weight-bold">৳ <span class="sub_total">0.00</span></span>
                                                    </div>

                                                    <!-- Compact 2-Column Row: Discount & Delivery -->
                                                    <div class="shwapno-ledger-grid-2">
                                                        <div class="shwapno-ledger-cell">
                                                            <label class="ledger-cell-label text-danger"><i class="fa fa-percent"></i> {{ __('Discount') }}</label>
                                                            <input type="text" class="form-control form-control-sm shwapno-inline-input discount_amount text-right font-weight-bold"
                                                                name="discount_amount" placeholder="0 or %" autocomplete="off">
                                                            <input type="hidden" class="discount" name="discount" value="0">
                                                        </div>
                                                        <div class="shwapno-ledger-cell">
                                                            <label class="ledger-cell-label text-secondary"><i class="fa fa-truck"></i> {{ __('Delivery') }}</label>
                                                            <input type="text" class="form-control form-control-sm shwapno-inline-input delivery_charge text-right font-weight-bold"
                                                                name="delivery_charge" placeholder="0" value="0" autocomplete="off">
                                                        </div>
                                                    </div>

                                                    @if (is_vat_enabled() || env('APP_LOYALTY') == 'yes')
                                                    <div class="shwapno-ledger-grid-2">
                                                        @if (is_vat_enabled())
                                                        <div class="shwapno-ledger-cell">
                                                            <label class="ledger-cell-label text-info"><i class="fa fa-receipt"></i> {{ __('VAT') }}</label>
                                                            <input type="text" class="form-control form-control-sm shwapno-inline-input vat text-right font-weight-bold"
                                                                name="vat" placeholder="0 or %" value="0" autocomplete="off">
                                                            <input type="hidden" class="vat_amount" name="vat_amount" value="0">
                                                        </div>
                                                        @endif

                                                        @if(env('APP_LOYALTY') == 'yes')
                                                        <div class="shwapno-ledger-cell" id="pay_point_col" style="display:none;">
                                                            <label class="ledger-cell-label text-warning"><i class="fa fa-star"></i> {{ __('Points') }}</label>
                                                            <div class="d-flex" style="gap: 3px;">
                                                                <input type="number" step="1" min="0" class="form-control form-control-sm shwapno-inline-input pay_point text-right font-weight-bold"
                                                                    name="pay_point" value="0" placeholder="0">
                                                                <button type="button" class="btn btn-xs btn-warning font-weight-bold text-white btn-use-max-points px-1 py-0" style="font-size: 9px; height: 26px;">MAX</button>
                                                            </div>
                                                        </div>
                                                        @endif
                                                    </div>
                                                    @endif
                                                    @if(env('APP_LOYALTY') != 'yes')
                                                        <input type="hidden" class="pay_point" name="pay_point" value="0">
                                                    @endif

                                                    <!-- Single-Line Compact Promo Code Row -->
                                                    <div class="pos-promo-wrap">
                                                        <div class="input-group input-group-sm">
                                                            <input type="text" class="form-control text-uppercase font-weight-bold pos_coupon_input" 
                                                                placeholder="{{ __('Promo Code...') }}">
                                                            <div class="input-group-append">
                                                                <button type="button" class="btn btn-primary apply-pos-coupon-btn font-weight-bold">
                                                                    <i class="fa fa-check mr-1"></i>{{ __('Apply') }}
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="applied-coupon-badge-wrap" style="display: none;">
                                                        <div class="badge badge-success p-1 d-flex align-items-center justify-content-between" style="font-size: 10.5px; background: #10b981;">
                                                            <span><i class="fa fa-check-circle mr-1"></i> <span class="applied-coupon-text"></span></span>
                                                            <button type="button" class="btn btn-xs text-white p-0 remove-pos-coupon-btn ml-2" style="background:none; border:none; line-height: 1; font-weight: bold; font-size: 13px;" title="{{ __('Remove Coupon') }}">&times;</button>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="coupon_id" id="applied_coupon_id" value="">
                                                    <input type="hidden" name="coupon_code" id="applied_coupon_code" value="">
                                                </div>

                                                <!-- 2. GRAND TOTAL LED HERO -->
                                                <div class="shwapno-grand-total-led">
                                                    <div class="shwapno-led-label">{{ __('NET PAYABLE / GRAND TOTAL') }}</div>
                                                    <div class="shwapno-led-display">
                                                        <span class="shwapno-currency">৳</span>
                                                        <span class="payable_amount shwapno-led-val">0.00</span>
                                                    </div>
                                                </div>

                                                <!-- 3. PAYMENT ACCOUNT & TENDER INPUT -->
                                                <div class="shwapno-tender-box">
                                                    <div class="shwapno-account-select-row">
                                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                                            <label class="shwapno-tender-label mb-0 font-weight-bold">
                                                                <i class="fa fa-wallet mr-1 text-primary"></i> {{ __('Payment Mode') }}
                                                            </label>
                                                            <label class="mb-0 cursor-pointer d-flex align-items-center" style="gap: 4px; font-size: 10.5px; font-weight: 600; color: #475569;">
                                                                <input type="radio" id="inlineOneAccountCompact" name="payment_type" value="pos" checked style="display:none;">
                                                                <input type="radio" id="inlineMultiAccountCompact" name="payment_type" value="checking" style="width: 12px; height: 12px;">
                                                                <span>{{ __('Multi-Account') }}</span>
                                                            </label>
                                                        </div>

                                                        <div id="inline-pos-section">
                                                            <select class="form-control select2" name="bank_id" required>
                                                                @foreach ($bank_accounts as $bank_account)
                                                                    @if(str_contains(strtolower($bank_account->bank_name), 'sslcommerz') && !is_ssl_enabled_for_branch($userBranchId ?? auth()->user()->branch_id))
                                                                        @continue
                                                                    @endif
                                                                    <option value="{{ $bank_account->id }}">{{ $bank_account->bank_name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <!-- Multi Account Sub-Grid -->
                                                    <div id="inline-checking-section" class="inline-checking-section" style="display:none; margin-bottom: 4px; padding: 6px; border-radius: 6px; background: #f8fafc; border: 1px dashed #cbd5e1;">
                                                        <label class="checkout-col label inline-checking-title" style="font-size: 10px; font-weight: 700; text-transform: uppercase; margin-bottom: 4px;">{{ __('Bank Accounts') }}</label>
                                                        <div class="row no-gutters">
                                                            @foreach ($bank_accounts as $bank_account)
                                                                <div class="col-6 p-1">
                                                                    <div class="d-flex align-items-center justify-content-between">
                                                                        <span class="bank-name-label text-truncate" style="font-size: 10.5px; font-weight: 600;">{{ $bank_account->bank_name }}</span>
                                                                        <input type="number" name="amounts[{{ $bank_account->id }}]"
                                                                            class="form-control bank-amount-input ml-1" placeholder="0" min="0" value="0" style="max-width: 70px; height: 24px; border-radius: 4px; padding: 2px 4px; font-size: 11px; text-align: center;">
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>

                                                    <!-- Paid Amount (Tender Input) -->
                                                    <div class="shwapno-tender-input-wrap">
                                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                                            <label class="shwapno-tender-label mb-0 font-weight-bold">
                                                                <i class="fa fa-hand-holding-dollar mr-1 text-success"></i> {{ __('Paid Amount') }}
                                                            </label>
                                                            <a href="javascript:void(0);" class="text-primary small font-weight-bold" onclick="setExactCash()">{{ __('Exact Paid') }}</a>
                                                        </div>
                                                        <div class="input-group input-group-sm">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text font-weight-bold" style="background: #f0fdf4; color: #15803d; border-color: #86efac;">৳</span>
                                                            </div>
                                                            <input type="number" step="any" class="form-control pay_amount font-weight-bold" name="pay_amount" value="0.00" placeholder="0.00" style="font-size: 13.5px; text-align: right; border-color: #86efac; color: #166534;" autocomplete="off">
                                                        </div>
                                                    </div>

                                                    <!-- Quick Cash Buttons Row -->
                                                    <div class="shwapno-quick-cash-row">
                                                        <button type="button" class="btn-quick-cash" onclick="addQuickCash(50)">+50</button>
                                                        <button type="button" class="btn-quick-cash" onclick="addQuickCash(100)">+100</button>
                                                        <button type="button" class="btn-quick-cash" onclick="addQuickCash(500)">+500</button>
                                                        <button type="button" class="btn-quick-cash" onclick="addQuickCash(1000)">+1000</button>
                                                        <button type="button" class="btn-quick-cash btn-quick-cash-clear" onclick="clearTenderCash()" title="{{ __('Clear tender input') }}"><i class="fa fa-eraser mr-1"></i>{{ __('Clear') }}</button>
                                                    </div>

                                                    <!-- Twin Change Return & Due Amount Output Boxes -->
                                                    <div class="shwapno-twin-status-row">
                                                        <!-- CHANGE RETURN (Green) -->
                                                        <div class="shwapno-status-box change-box">
                                                            <span class="box-label"><i class="fa fa-hand-holding-dollar mr-1"></i> {{ __('Change') }}</span>
                                                            <div class="box-val-wrap">
                                                                <span class="box-currency">৳</span>
                                                                <input type="text" class="form-control shwapno-box-input inline_change_amount font-weight-bold text-success" readonly value="0.00">
                                                            </div>
                                                        </div>

                                                        <!-- DUE AMOUNT (Red) -->
                                                        <div class="shwapno-status-box due-box">
                                                            <span class="box-label"><i class="fa fa-clock mr-1"></i> {{ __('Due') }}</span>
                                                            <div class="box-val-wrap">
                                                                <span class="box-currency">৳</span>
                                                                <input type="text" class="form-control shwapno-box-input inline_due_amount font-weight-bold text-danger" readonly value="0.00">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Extra Features Row (Installment, Online, Note, Ref Inv) -->
                                                    <div class="shwapno-aux-tools-row">
                                                        @if(env('APP_INSTALLMENT') == 'yes')
                                                        <label class="mb-0 cursor-pointer d-flex align-items-center aux-pill" title="{{ __('Installment Plan') }}">
                                                            <input type="checkbox" id="is_installment" class="is_installment_toggle mr-1" name="is_installment" value="1">
                                                            <span class="font-weight-bold text-orange"><i class="fa-solid fa-calculator"></i> {{ __('EMI') }}</span>
                                                            <span class="badge installment-details-badge ml-1" style="display: none; font-size: 9px; padding: 2px 5px; background: #ea580c; color: #fff;"></span>
                                                        </label>
                                                        @endif

                                                        @if(env('APP_ONLINE') == 'yes')
                                                        <label class="mb-0 cursor-pointer d-flex align-items-center aux-pill" title="{{ __('Online Order') }}">
                                                            <input type="checkbox" class="online-sale-toggle-chk mr-1">
                                                            <span class="font-weight-bold text-primary"><i class="fa fa-globe"></i> {{ __('Online') }}</span>
                                                            <span class="badge badge-primary online-details-badge ml-1" style="display: none; font-size: 9px;"></span>
                                                        </label>
                                                        @endif

                                                        @if(env('APP_INVOICE_NOTE') == 'yes')
                                                        <button type="button" class="btn btn-sm btn-pos-note-trigger aux-btn" title="{{ __('Invoice Note') }}">
                                                            <i class="fa-solid fa-note-sticky text-primary mr-1"></i> {{ __('Note') }}
                                                            <span class="badge badge-primary pos-note-badge ml-1" style="display: {{ (!empty($preOrder->note) || !empty($quotation->note)) ? 'inline-block' : 'none' }};">✓</span>
                                                        </button>
                                                        @endif

                                                        @if(env('APP_REF_INV') == 'yes')
                                                        <input type="text" class="form-control form-control-sm aux-input" name="ref_no" id="ref_no" placeholder="{{ __('Ref Inv') }}" value="{{ $preOrder->ref_no ?? $quotation->ref_no ?? '' }}">
                                                        @endif
                                                    </div>
                                                </div>

                                                <!-- 4. PINNED ACTION SETTLEMENT BUTTONS -->
                                                <div class="shwapno-action-footer">
                                                    @if(!empty($isQuotationCreate))
                                                    <button type="button" class="btn-shwapno-main btn-checkout" id="checkout" title="Shortcut: F12 or Enter">
                                                        <i class="fa-solid fa-file-invoice mr-1"></i> {{ __('CREATE QUOTATION & PRINT (F12)') }}
                                                    </button>
                                                    @elseif(isset($quotation))
                                                    <button type="button" class="btn-shwapno-main btn-checkout" id="checkout" title="Shortcut: F12 or Enter">
                                                        <i class="fa-solid fa-receipt mr-1"></i> {{ __('UPDATE QUOTATION') }}
                                                    </button>
                                                    @elseif(isset($preOrder) && !request('convert_mode'))
                                                    <button type="button" class="btn-shwapno-main btn-pre-order-submit" title="{{ __('Update Pre-Order') }}">
                                                        <i class="fa-solid fa-save mr-2"></i> {{ __('UPDATE PRE-ORDER') }}
                                                    </button>
                                                    @else
                                                    @if(env('APP_ONLINE') == 'yes' && !request('convert_mode'))
                                                    <button type="button" class="btn-shwapno-sub btn-pre-order-submit mb-1" style="height: 25px; font-size: 10px;" title="{{ __('Place Pre-Order without stock deduction') }}">
                                                        <i class="fa-solid fa-clock mr-1"></i> {{ __('PRE-ORDER') }}
                                                    </button>
                                                    @endif

                                                    <div class="shwapno-action-subrow">
                                                        <button type="button" class="btn-shwapno-sub btn-full-due full_due_btn" title="Shortcut: F9">
                                                            <i class="fa-solid fa-circle-minus mr-1"></i> {{ __('DUE (F9)') }}
                                                        </button>
                                                        <button type="button" class="btn-shwapno-sub btn-qr-checkout" id="qr_checkout_btn" onclick="openDynamicQrModal()" title="Shortcut: F10">
                                                            <i class="fa-solid fa-qrcode mr-1"></i> {{ __('QR PAY (F10)') }}
                                                        </button>
                                                    </div>
                                                    <button type="button" class="btn-shwapno-main btn-checkout" id="checkout" title="Shortcut: F12 or Enter">
                                                        <i class="fa-solid fa-print mr-1"></i> {{ __('BILL & PRINT (F12)') }}
                                                    </button>
                                                    @endif
                                                </div>
                                            </div>

                                            <!-- Hidden inputs for JS compatibility -->
                                            <input type="hidden" name="payable_amount" id="payable_amount" value="">
                                            <input type="hidden" name="paid_amount" id="paid_amount" value="">
                                            <input type="hidden" name="due_amount" id="due_amount" value="">
                                            <input type="hidden" name="balance" id="balance" value="">
                                            <input type="hidden" name="previous_due" id="previous_due">
                                            <input type="number" step="any" name="estimated_amount" value="0" class="estimated_amount" style="display:none;">
                                            <input type="hidden" name="note" class="note-input pos-invoice-note-field" value="{{ $preOrder->note ?? $quotation->note ?? '' }}">
                                            <input type="hidden" name="sale_type" class="sale-type-hidden-val" value="Outlet">
                                            <input type="hidden" name="courier_type" class="courier-select-val" value="">
                                            <input type="hidden" name="platform_id" class="platform-select-val" value="">
                                            <input type="hidden" name="source_link" class="source-link-val" value="">
                                            <input type="hidden" name="cod_amount" class="cod-amount-val" value="">
                                            <div class="installment-hidden-holder" style="display: none;">
                                                <input type="hidden" name="inst_advance_pay" class="inst_advance_pay_val" value="0.00">
                                                <input type="hidden" name="inst_remaining" class="inst_remaining_val" value="0.00">
                                                <input type="hidden" name="inst_total_installments" class="inst_total_installments_val" value="1">
                                                <input type="hidden" name="inst_interval_days" class="inst_interval_days_val" value="30">
                                                <input type="hidden" name="inst_total_duration" class="inst_total_duration_val" value="30">
                                                <input type="hidden" name="inst_interest_percent" class="inst_interest_percent_val" value="0">
                                                <input type="hidden" name="inst_interest_amount" class="inst_interest_amount_val" value="0.00">
                                                <input type="hidden" name="inst_per_installment" class="inst_per_installment_val" value="0.00">
                                                <input type="hidden" name="inst_total_with_interest" class="inst_total_with_interest_val" value="0.00">
                                                <input type="hidden" name="inst_first_due_date" class="inst_first_due_date_val" value="">
                                            </div>
                                        </div>
                                    </div>

                                </div>

                            </div>

                            <div class="modal fade" id="imeiModal" tabindex="-1" role="dialog" aria-hidden="true">
                                <div class="modal-dialog modal-md" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title">{{ __('Select IMEI(s)') }}</h5>
                                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <input type="text" id="imeiSearch" class="form-control mb-3" placeholder="{{ __('Search IMEI...') }}">
                                            </div>
                                            <div id="imeiList" style="max-height: 400px; overflow-y: auto;"></div>
                                        </div>
                                        <div class="modal-footer">
                                            <div class="mr-auto">
                                                {{ __('Selected') }}: <span id="selectedImeiCount" class="font-weight-bold">0</span>
                                            </div>
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Close') }}</button>
                                            <button type="button" id="confirmImei" class="btn btn-primary">{{ __('Confirm Selection') }}</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </form>
                    </div>
                    <!-- PRODUCTS (left) order:1 — Docked Visual Product Catalog -->
                    <div class="sidebar-pos-col {{ !$isDefaultCatalogOpen ? 'sidebar-pos-hidden' : '' }}" id="category-sidebar-alt">
                        <div class="card card_top border-0 shadow-sm pos-catalog-panel-card">
                            <div class="pos-catalog-modal-header">
                                <div class="d-flex align-items-center" style="gap: 8px;">
                                    <span class="pos-catalog-modal-title">
                                        <i class="fa fa-th-large mr-1" style="color: #fdba74;"></i>{{ __('Products') }}
                                    </span>
                                    <span class="pos-catalog-cart-pill">
                                        <i class="fa fa-shopping-basket mr-1"></i><span class="total_item">0</span>
                                    </span>
                                </div>
                                <button type="button" class="pos-catalog-close-btn" onclick="toggleCategorySidebar()" title="{{ __('Hide Catalog') }}" aria-label="Hide Catalog">
                                    &times;
                                </button>
                            </div>
                            <div class="card-body p-2">
                                <!-- Catalog Topbar: Live Search & Category Selector -->
                                <div class="pos-catalog-header mb-2">
                                    <div class="d-flex align-items-center mb-1" style="gap: 6px;">
                                        <div class="input-group flex-grow-1">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-white border-right-0 text-muted pos-cat-search-icon">
                                                    <i class="fa fa-search" style="color: #872c00; font-size: 12px;"></i>
                                                </span>
                                            </div>
                                            <input type="text" class="form-control border-left-0 pl-1 live-product-search-input" placeholder="{{ __('Search products...') }}">
                                        </div>
                                        <div class="pos-cat-select-wrap">
                                            <select class="select2 form-control" name="category_id" id="getProductsByCat">
                                                <option selected value="">{{ __('All Cat') }}</option>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Interactive Horizontal Category Pills -->
                                    <div class="pos-category-pills">
                                        <button type="button" class="pos-cat-pill active" data-cat-id="">
                                            <i class="fa fa-th-large"></i> {{ __('All') }}
                                        </button>
                                        @foreach ($categories as $category)
                                            <button type="button" class="pos-cat-pill" data-cat-id="{{ $category->id }}">
                                                {{ $category->name }}
                                            </button>
                                        @endforeach
                                    </div>
                                </div>

                                <div id="products" class="pos-products-scroll">
                                    @include('backend.pages.invoice.scat-products')
                                    @if (env('APP_SERVICE') == 'yes' && isset($services) && count($services) > 0)
                                        <div class="mt-2 pt-2 border-top">
                                            <p class="font-weight-bold mb-1" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.4px; color: #64748b;">{{ __('Services') }}</p>
                                            <div class="pos-catalog-grid">
                                                @foreach($services as $product)
                                                    <div class="pos-catalog-card-wrap">
                                                        <div class="product-bar productcss product pos-pro-card" data-value="{{ $product->id }}">
                                                            <div class="product-head pos-pro-img-wrap">
                                                                <img src="{{ !empty($product->images) ? url('uploads/products/' . $product->images) : url('backend/images/no_images.png') }}" class="img-fluid" loading="lazy" alt="{{ $product->name }}">
                                                                <span class="pos-pro-price-pill">{{ number_format((float)$product->selling_price, 0) }} {{ empty(get_setting('com_currency')) ? '৳' : get_setting('com_currency') }}</span>
                                                            </div>
                                                            <div class="product-body pos-pro-body">
                                                                <div class="product-name pos-pro-name">{{ $product->name }}</div>
                                                                <div class="pos-pro-meta">
                                                                    <span class="product-code pos-pro-code">{{ $product->barcode }}</span>
                                                                    <span class="badge badge-info" style="font-size: 9px; padding: 1px 4px;">{{ __('Svc') }}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
        </div>
        <!-- End col -->
    @endif

    <!-- Floating Bottom Sticky Cart Bar on Mobile (Step 1 -> Step 2 trigger) -->
    <div id="mobile-floating-cart-bar" class="mobile-floating-cart-bar d-flex d-lg-none" onclick="switchMobilePosMode('cart')">
        <div class="d-flex align-items-center">
            <div class="cart-pill-icon">
                <i class="fa fa-shopping-bag"></i>
                <span class="cart-pill-badge total_item">0</span>
            </div>
            <div class="ml-2.5">
                <div class="cart-pill-title">{{ __('Cart Total') }}</div>
                <div class="cart-pill-price">৳ <span class="payable_amount">0.00</span></div>
            </div>
        </div>
        <button type="button" class="cart-pill-action-btn">
            {{ __('View Cart & Pay') }} <i class="fa fa-arrow-right ml-1"></i>
        </button>
    </div>

    {{-- Add Customer Modal (Modern iOS / Tailwind Redesign) --}}
    @include('backend.pages.invoice.add-customer-modal')

    <!-- Hold List Modal -->
    <div class="modal fade" id="holdListModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title"><i class="fa fa-pause-circle mr-2"></i>{{ __('Hold List') }}</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>{{ __('Date') }}</th>
                                    <th>{{ __('Customer') }}</th>
                                    <th>{{ __('Items') }}</th>
                                    <th>{{ __('Total') }}</th>
                                    <th>{{ __('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody id="hold_list_body">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- POS Invoice Note Modal -->
    <div class="modal fade" id="posInvoiceNoteModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 480px;">
            <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: none; box-shadow: 0 15px 35px rgba(0,0,0,0.25);">
                <div class="modal-header bg-primary text-white" style="border-bottom: none; padding: 14px 20px;">
                    <h5 class="modal-title text-white font-weight-bold d-flex align-items-center mb-0" style="color: #ffffff !important; font-size: 16px;">
                        <i class="fa fa-sticky-note mr-2 text-warning"></i>
                        <span style="color: #ffffff !important;">{{ __('Invoice Note / Remark') }}</span>
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.9; text-shadow: none; outline: none; color: #ffffff !important;">
                        <span aria-hidden="true" style="font-size: 24px; color: #ffffff !important;">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding: 20px; background: #f8fafc;">
                    <label class="font-weight-bold text-dark mb-2 d-flex align-items-center" style="font-size: 13px;">
                        <i class="fa fa-pencil-alt mr-2 text-primary"></i>{{ __('Note for this Invoice') }}
                    </label>
                    <textarea id="modal_pos_invoice_note_textarea" class="form-control" rows="4" placeholder="{{ __('Type any note, instructions, delivery instructions, or remarks for this invoice...') }}" style="border-radius: 8px; border: 1.5px solid #cbd5e1; font-size: 13px; padding: 10px; resize: vertical; box-shadow: inset 0 1px 2px rgba(0,0,0,0.05); background: #ffffff;"></textarea>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <small class="text-muted" style="font-size: 11px;">
                            <i class="fa fa-info-circle text-info mr-1"></i>{{ __('This note will appear on printed invoices and receipts.') }}
                        </small>
                        <button type="button" class="btn btn-sm btn-outline-danger" id="btn_clear_pos_invoice_note" style="font-size: 11px; padding: 2px 8px; border-radius: 5px;">
                            <i class="fa fa-trash mr-1"></i>{{ __('Clear') }}
                        </button>
                    </div>
                </div>
                <div class="modal-footer" style="padding: 12px 20px; background: #ffffff; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 8px;">
                    <button type="button" class="btn btn-secondary btn-sm font-weight-bold" data-dismiss="modal" style="border-radius: 6px; padding: 6px 16px; font-size: 13px;">
                        {{ __('Cancel') }}
                    </button>
                    <button type="button" class="btn btn-primary btn-sm font-weight-bold" id="btn_save_pos_invoice_note" data-dismiss="modal" style="border-radius: 6px; padding: 6px 20px; font-size: 13px; background: #2563eb; border: none; box-shadow: 0 2px 5px rgba(37,99,235,0.3);">
                        <i class="fa fa-check mr-1"></i> {{ __('Save Note') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- POS Online Sale Details Modal -->
    <div class="modal fade" id="posOnlineSaleModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 480px;">
            <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: none; box-shadow: 0 15px 35px rgba(0,0,0,0.25);">
                <div class="modal-header bg-primary text-white" style="border-bottom: none; padding: 14px 20px; background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important;">
                    <h5 class="modal-title text-white font-weight-bold d-flex align-items-center mb-0" style="color: #ffffff !important; font-size: 16px;">
                        <i class="fa fa-globe mr-2 text-warning"></i>
                        <span style="color: #ffffff !important;">{{ __('Online Sale & Courier Setup') }}</span>
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.9; text-shadow: none; outline: none; color: #ffffff !important;">
                        <span aria-hidden="true" style="font-size: 24px; color: #ffffff !important;">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding: 20px; background: #f8fafc;">
                    <div class="row">
                        <!-- Courier -->
                        <div class="col-6 mb-3">
                            <label class="font-weight-bold text-dark mb-1" style="font-size: 12px;">
                                <i class="fa fa-truck mr-1 text-primary"></i>{{ __('Courier Service') }}
                            </label>
                            <select id="modal_online_courier" class="form-control" style="border-radius: 6px; font-size: 13px; height: 38px;">
                                <option value="">{{ __('Select Courier') }}</option>
                                <option value="Stead Fast">Stead Fast</option>
                                <option value="Pathao">Pathao</option>
                                <option value="Paperfly">Paperfly</option>
                                <option value="RedX">RedX</option>
                                <option value="Sundarban">Sundarban Courier</option>
                                <option value="SA Paribahan">SA Paribahan</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <!-- Platform -->
                        <div class="col-6 mb-3">
                            <label class="font-weight-bold text-dark mb-1" style="font-size: 12px;">
                                <i class="fa fa-share-nodes mr-1 text-primary"></i>{{ __('Order Platform') }}
                            </label>
                            <select id="modal_online_platform" class="form-control" style="border-radius: 6px; font-size: 13px; height: 38px;">
                                <option value="">{{ __('Select Platform') }}</option>
                                @foreach($platforms as $platform)
                                    <option value="{{ $platform->id }}">{{ $platform->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Source Link -->
                        <div class="col-12 mb-3">
                            <label class="font-weight-bold text-dark mb-1" style="font-size: 12px;">
                                <i class="fa fa-link mr-1 text-primary"></i>{{ __('Source / Order Link') }}
                            </label>
                            <input type="text" id="modal_online_source_link" class="form-control" placeholder="{{ __('e.g. Facebook post/chat link, website order URL') }}" style="border-radius: 6px; font-size: 13px; height: 38px;">
                        </div>

                        <!-- COD Amount -->
                        <div class="col-12 mb-2">
                            <label class="font-weight-bold text-dark mb-1" style="font-size: 12px;">
                                <i class="fa fa-money-bill-wave mr-1 text-success"></i>{{ __('Cash On Delivery (COD) Amount') }}
                            </label>
                            <div class="input-group">
                                <input type="number" step="any" id="modal_online_cod_amount" class="form-control" placeholder="0.00" style="border-radius: 6px 0 0 6px; font-size: 14px; font-weight: 700; height: 38px;">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-outline-secondary btn-sm" id="btn_set_cod_full" style="border-radius: 0 6px 6px 0; font-size: 12px;" title="{{ __('Set to Full Due Amount') }}">
                                        {{ __('Full Due') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="padding: 12px 20px; background: #ffffff; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                    <button type="button" class="btn btn-outline-danger btn-sm font-weight-bold" id="btn_clear_online_sale" style="border-radius: 6px; padding: 6px 14px; font-size: 12px;">
                        <i class="fa fa-times mr-1"></i> {{ __('Cancel / Outlet Sale') }}
                    </button>
                    <button type="button" class="btn btn-primary btn-sm font-weight-bold" id="btn_save_online_sale" style="border-radius: 6px; padding: 6px 20px; font-size: 13px; background: #2563eb; border: none; box-shadow: 0 2px 5px rgba(37,99,235,0.3);">
                        <i class="fa fa-check mr-1"></i> {{ __('Apply Online Sale') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- POS Installment (EMI) Plan Setup Modal -->
    <div class="modal fade" id="posInstallmentModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 520px; width: 94%; margin: 1.75rem auto;">
            <div class="modal-content" style="border-radius: 14px; overflow: hidden; border: none; box-shadow: 0 15px 35px rgba(0,0,0,0.25);">
                <div class="modal-header text-white" style="border-bottom: none; padding: 14px 20px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%) !important;">
                    <h5 class="modal-title text-white font-weight-bold d-flex align-items-center mb-0" style="color: #ffffff !important; font-size: 16px;">
                        <i class="fa-solid fa-calculator mr-2 text-warning"></i>
                        <span style="color: #ffffff !important;">{{ __('Installment (EMI) Plan Setup') }}</span>
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.9; text-shadow: none; outline: none; color: #ffffff !important;">
                        <span aria-hidden="true" style="font-size: 24px; color: #ffffff !important;">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding: 16px 18px; background: #f8fafc;">
                    <!-- Cart Summary Banner -->
                    <div class="p-3 mb-3" style="background: #ffffff; border: 1px solid #fed7aa; border-radius: 10px; box-shadow: 0 2px 4px rgba(234, 88, 12, 0.06);">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div style="font-size: 11px; color: #78716c; font-weight: 600; text-transform: uppercase;">{{ __('Total Net Bill') }}</div>
                                <div style="font-size: 19px; font-weight: 800; color: #1e293b;">৳ <span id="modal_inst_bill_amount">0.00</span></div>
                            </div>
                            <div class="text-right">
                                <div style="font-size: 11px; color: #ea580c; font-weight: 600; text-transform: uppercase;">{{ __('Remaining to Pay') }}</div>
                                <div style="font-size: 19px; font-weight: 800; color: #ea580c;">৳ <span id="modal_inst_remaining_display">0.00</span></div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Preset Plans -->
                    <div class="mb-3">
                        <label class="font-weight-bold text-dark mb-1 d-flex align-items-center justify-content-between" style="font-size: 11.5px;">
                            <span><i class="fa-solid fa-bolt mr-1 text-warning"></i>{{ __('Quick Preset Plan') }}</span>
                            <small class="text-muted">{{ __('Click to auto-apply') }}</small>
                        </label>
                        <div class="d-flex flex-wrap" style="gap: 6px;">
                            <button type="button" class="btn btn-sm btn-outline-secondary inst-modal-preset-btn" data-installments="2" data-interval="15" data-duration="15" style="border-radius: 6px; font-size: 11px; font-weight: 600; padding: 4px 8px;">
                                15 Days (2x)
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary inst-modal-preset-btn" data-installments="3" data-interval="30" data-duration="60" style="border-radius: 6px; font-size: 11px; font-weight: 600; padding: 4px 8px;">
                                3 Months (3x)
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary inst-modal-preset-btn" data-installments="6" data-interval="30" data-duration="150" style="border-radius: 6px; font-size: 11px; font-weight: 600; padding: 4px 8px;">
                                6 Months (6x)
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary inst-modal-preset-btn" data-installments="12" data-interval="30" data-duration="330" style="border-radius: 6px; font-size: 11px; font-weight: 600; padding: 4px 8px;">
                                12 Months (12x)
                            </button>
                        </div>
                    </div>

                    <!-- Form Inputs Grid -->
                    <div class="row" style="margin-left: -5px; margin-right: -5px;">
                        <!-- Advance Pay -->
                        <div class="col-6 px-1 mb-2">
                            <label class="font-weight-bold text-dark mb-1" style="font-size: 11px;">
                                <i class="fa-solid fa-hand-holding-dollar mr-1 text-success"></i>{{ __('Advance Pay (৳)') }}
                            </label>
                            <input type="number" step="any" min="0" id="modal_inst_advance_pay" class="form-control form-control-sm font-weight-bold" placeholder="0.00" value="0.00" style="border-radius: 6px; font-size: 13px; height: 36px;">
                        </div>

                        <!-- Total Installments (Kisti count) -->
                        <div class="col-6 px-1 mb-2">
                            <label class="font-weight-bold text-dark mb-1" style="font-size: 11px;">
                                <i class="fa-solid fa-list-ol mr-1 text-primary"></i>{{ __('Total Installments (Kisti)') }}
                            </label>
                            <input type="number" min="1" id="modal_inst_total_installments" class="form-control form-control-sm font-weight-bold" placeholder="1" value="1" style="border-radius: 6px; font-size: 13px; height: 36px;">
                        </div>

                        <!-- Interval (Days) -->
                        <div class="col-6 px-1 mb-2">
                            <label class="font-weight-bold text-dark mb-1" style="font-size: 11px;">
                                <i class="fa-solid fa-calendar-days mr-1 text-info"></i>{{ __('Interval (Days)') }}
                            </label>
                            <input type="number" min="1" id="modal_inst_interval_days" class="form-control form-control-sm" placeholder="30" value="30" style="border-radius: 6px; font-size: 13px; height: 36px;">
                        </div>

                        <!-- Total Duration (Days) -->
                        <div class="col-6 px-1 mb-2">
                            <label class="font-weight-bold text-dark mb-1" style="font-size: 11px;">
                                <i class="fa-solid fa-hourglass-half mr-1 text-secondary"></i>{{ __('Total Duration (Days)') }}
                            </label>
                            <input type="number" min="1" id="modal_inst_total_duration" class="form-control form-control-sm" placeholder="30" value="30" style="border-radius: 6px; font-size: 13px; height: 36px;">
                        </div>

                        <!-- Interest % -->
                        <div class="col-6 px-1 mb-2">
                            <label class="font-weight-bold text-dark mb-1" style="font-size: 11px;">
                                <i class="fa-solid fa-percent mr-1 text-warning"></i>{{ __('Interest / Extra (%)') }}
                            </label>
                            <input type="number" step="any" min="0" id="modal_inst_interest_percent" class="form-control form-control-sm" placeholder="0" value="0" style="border-radius: 6px; font-size: 13px; height: 36px;">
                        </div>

                        <!-- First Due Date -->
                        <div class="col-6 px-1 mb-2">
                            <label class="font-weight-bold text-dark mb-1" style="font-size: 11px;">
                                <i class="fa-solid fa-calendar-check mr-1 text-danger"></i>{{ __('First Due Date') }}
                            </label>
                            <input type="date" id="modal_inst_first_due_date" class="form-control form-control-sm" style="border-radius: 6px; font-size: 12px; height: 36px;">
                        </div>
                    </div>

                    <!-- Per Installment Highlight Card -->
                    <div class="p-3 mt-2" style="background: #fff7ed; border: 1.5px dashed #f97316; border-radius: 10px; text-align: center;">
                        <div style="font-size: 11px; font-weight: 700; color: #c2410c; text-transform: uppercase; letter-spacing: 0.5px;">
                            {{ __('Calculated Installment Plan') }}
                        </div>
                        <div class="my-1" style="font-size: 22px; font-weight: 900; color: #ea580c;">
                            ৳ <span id="modal_inst_per_installment_display">0.00</span> <small style="font-size: 12px; font-weight: 700; color: #78716c;">/ {{ __('installment') }}</small>
                        </div>
                        <div id="modal_inst_schedule_summary_text" style="font-size: 11.5px; color: #475569; font-weight: 600;">
                            1 Installment of ৳0.00
                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between" style="padding: 12px 18px; background: #f1f5f9; border-top: 1px solid #e2e8f0;">
                    <button type="button" class="btn btn-outline-danger btn-sm font-weight-bold" id="btn_clear_pos_installment" style="border-radius: 6px; padding: 6px 14px; font-size: 12px;">
                        <i class="fa fa-times mr-1"></i> {{ __('Cancel / Disable') }}
                    </button>
                    <button type="button" class="btn btn-sm font-weight-bold text-white" id="btn_apply_pos_installment" style="border-radius: 6px; padding: 6px 20px; font-size: 13px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); border: none; box-shadow: 0 2px 6px rgba(234,88,12,0.35);">
                        <i class="fa fa-check mr-1"></i> {{ __('Apply Installment Plan') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Multiple Account Payments Modal -->
    <div class="modal fade" id="multipleAccountModal" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.3);">
                <div class="modal-header bg-primary text-white" style="border-bottom: none; padding: 16px 20px;">
                    <h5 class="modal-title font-weight-bold" style="font-size: 16px;"><i class="fa-solid fa-building-columns mr-2"></i>{{ __('Multiple Account Payments') }}</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.8; outline: none;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding: 20px;">
                    <div class="grand-total-banner mb-3 text-center py-3 rounded" style="font-size: 15px; font-weight: 800;">
                        {{ __('Grand Total') }}: <span class="modal_payable_amount">0.00</span>
                    </div>
                    <div class="bank-accounts-list" style="max-height: 300px; overflow-y: auto; padding-right: 5px;">
                        @foreach ($bank_accounts as $bank_account)
                            @php
                                $firstLetter = substr($bank_account->bank_name, 0, 1);
                                $badgeColor = '#3b82f6';
                                if ($firstLetter === 'C') $badgeColor = '#10b981';
                                if ($firstLetter === 'B') $badgeColor = '#3b82f6';
                                if ($firstLetter === 'S') $badgeColor = '#8b5cf6';
                            @endphp
                            <div class="bank-account-item d-flex align-items-center justify-content-between p-2 mb-2 rounded border" style="border-radius: 8px !important;">
                                <div class="d-flex align-items-center">
                                    <span class="bank-badge rounded-circle d-flex align-items-center justify-content-center mr-3 font-weight-bold text-uppercase text-white" style="width: 34px; height: 34px; background: {{ $badgeColor }}; font-size: 13px;">
                                        {{ $firstLetter }}
                                    </span>
                                    <span class="bank-name font-weight-bold" style="font-size: 13px;">{{ $bank_account->bank_name }}</span>
                                </div>
                                <input type="number" step="any" class="form-control bank-modal-amount-input" data-id="{{ $bank_account->id }}" placeholder="0" min="0" value="0" style="max-width: 100px; height: 32px; border-radius: 6px; padding: 4px 8px; text-align: center;">
                            </div>
                        @endforeach
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top" style="border-top: 1.5px solid #e2e8f0;">
                        <span class="font-weight-bold" style="font-size: 12px; color: #64748b;">{{ __('Total Allocated') }}:</span>
                        <span class="total_allocated_text font-weight-bold" style="font-size: 16px; color: #10b981;">0.00</span>
                    </div>
                </div>
                <div class="modal-footer" style="border-top: none; padding: 12px 20px 20px 20px; gap: 8px;">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" style="height: 38px; border-radius: 8px; font-weight: 700; font-size: 13px; padding: 0 20px;">{{ __('Cancel') }}</button>
                    <button type="button" id="confirmMultipleAccounts" class="btn btn-primary" style="height: 38px; border-radius: 8px; font-weight: 700; font-size: 13px; padding: 0 24px;">{{ __('Confirm') }}</button>
                </div>
            </div>
    @if(env('APP_MOBILE_SCANNER') == 'yes')
    <!-- Camera Barcode Scanner Modal -->
    <div class="modal fade" id="cameraScannerModal" tabindex="-1" role="dialog" aria-labelledby="cameraScannerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cameraScannerModalLabel"><i class="fa fa-camera mr-2"></i>{{ __('Scan Barcode') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn-close-scanner">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center">
                    <div id="reader" style="width: 100%; min-height: 250px; background: #f8f9fa; border: 1px dashed #ccc; border-radius: 4px;"></div>
                    <div id="scanner-result" class="mt-2 text-success font-weight-bold"></div>
                </div>
            </div>
        </div>
    </div>
    @endif
@endsection
@push('js')
    <script src="{{ asset('backend/js/qrcode.min.js') }}"></script>
    <script src="{{ asset('backend/js/pos_soundbox.js') }}"></script>
    <script>
        // Global Bank Accounts & Store Data for QR and Soundbox
        window.posBankAccounts = @json($bank_accounts ?? []);
        window.cfdChannel = ('BroadcastChannel' in window) ? new BroadcastChannel('pos_cfd_channel') : null;
        window.activeQrChannel = 'banglaqr';

        // 1. Customer-Facing Display (CFD) Window Opener
        function openCustomerDisplayWindow() {
            var url = "{{ route('pos.customer-display') }}?terminal=POS-01&branch_id={{ $activeBranchId ?? ($filterBranchId ?: auth()->user()->branch_id) }}";
            var w = 1200;
            var h = 800;
            var left = (screen.width - w) / 2;
            var top = (screen.height - h) / 2;
            var cfdWin = window.open(url, 'PosCustomerDisplay', 'width=' + w + ',height=' + h + ',top=' + top + ',left=' + left + ',toolbar=no,menubar=no,scrollbars=yes,resizable=yes');
            if (cfdWin) {
                cfdWin.focus();
                setTimeout(broadcastCurrentPosCart, 800);
            }
        }

        // 2. Bangla Soundbox Toggle
        function toggleSoundboxState() {
            if (!window.PosSoundbox) return;
            var isEnabled = window.PosSoundbox.toggle();
            var $btn = $('#soundbox_toggle_btn, .btn-soundbox-toggle');
            if (isEnabled) {
                $btn.css('color', '#16a34a').html('<i class="fa-solid fa-volume-high"></i>');
                iziToast.success({
                    title: 'Bangla Soundbox',
                    message: 'Voice Notifications: ENABLED',
                    position: 'topRight'
                });
                // Play short subtle chime tone only - NEVER announce fake payment
                if (typeof window.PosSoundbox.playChime === 'function') {
                    window.PosSoundbox.playChime();
                }
            } else {
                $btn.css('color', '#9ca3af').html('<i class="fa-solid fa-volume-xmark"></i>');
                iziToast.info({
                    title: 'Bangla Soundbox',
                    message: 'Voice Notifications: MUTED',
                    position: 'topRight'
                });
            }
        }

        // 3. Real-time Customer Display State Broadcaster
        function broadcastCurrentPosCart() {
            var items = [];
            $('#tbody tr').each(function() {
                var $row = $(this);
                // Extract clean product name ONLY (strictly no stock or warehouse info)
                var $titleEl = $row.find('.pos-cart-item-title, .product-name');
                var cleanName = '';
                if ($titleEl.length) {
                    cleanName = $titleEl.first().text().trim();
                }
                if (!cleanName) {
                    var $cloneCol = $row.find('td:first').clone();
                    $cloneCol.find('.stock-info-label, .pos-cart-item-subline, small, .badge, i, span').remove();
                    cleanName = $cloneCol.text().trim() || 'Product';
                }

                // Extract customer-facing variation (Color, Size, Model) - NEVER stock / cost / purchase
                var $varEl = $row.find('.product-desc-text, .variation_name');
                var variation = $varEl.length ? $varEl.first().text().trim() : '';
                if (variation) {
                    variation = variation
                        .replace(/Stk:\s*[\d\.]+\s*(pcs|kg|gm|ltr|box)?/gi, '')
                        .replace(/Stock:\s*[\d\.]+/gi, '')
                        .replace(/Cost:\s*[\d\.]+/gi, '')
                        .replace(/Purchase:\s*[\d\.]+/gi, '')
                        .trim();
                }

                var rate = parseFloat($row.find('.rate').val()) || 0;
                var qty = parseFloat($row.find('.quantity, .main_qty').val()) || 1;
                var total = parseFloat($row.find('.total, .row-total').val()) || (rate * qty);
                var img = $row.find('img').attr('src') || '';

                if (cleanName && cleanName !== 'Product' || rate > 0) {
                    items.push({
                        name: cleanName,
                        variation: variation,
                        rate: rate,
                        qty: qty,
                        total: total,
                        image: img
                    });
                }
            });

            var subtotal = parseFloat($('.sub_total').first().text()) || 0;
            var discount = parseFloat($('.discount_amount').val()) || 0;
            var delivery = parseFloat($('.delivery_charge').val()) || 0;
            var payable = parseFloat($('#payable_amount').val()) || 0;
            var paid = parseFloat($('.pay_amount').val()) || 0;
            var change = parseFloat($('.inline_change_amount').val()) || 0;
            var due = parseFloat($('.inline_due_amount').val()) || 0;
            var custName = $('#customer_id option:selected').text().trim() || 'Unknown Customer';

            var payload = {
                type: items.length > 0 ? 'cart' : 'idle',
                terminal: 'POS-01',
                branch_id: "{{ $activeBranchId ?? ($filterBranchId ?: (auth()->check() ? auth()->user()->branch_id : 1)) }}",
                items: items,
                subtotal: subtotal,
                discount: discount,
                delivery: delivery,
                payable: payable,
                paid: paid,
                change: change,
                due: due,
                customer_name: custName,
                timestamp: Date.now()
            };

            // Level 1: BroadcastChannel (Instant dual-screen sync)
            if (window.cfdChannel) {
                try { window.cfdChannel.postMessage(payload); } catch (e) {}
            }

            // Level 1b: Storage sync fallback
            try {
                localStorage.setItem('pos_cfd_live_state', JSON.stringify(payload));
            } catch (e) {}

            // Level 2: Fast Debounced Server Push for Wi-Fi tablets (150ms)
            if (window._cfdDebounceTimer) clearTimeout(window._cfdDebounceTimer);
            window._cfdDebounceTimer = setTimeout(function() {
                $.ajax({
                    url: "{{ route('pos.customer-display.push') }}",
                    type: "POST",
                    data: Object.assign({}, payload, { _token: "{{ csrf_token() }}" }),
                    dataType: "json"
                }).fail(function() {});
            }, 150);
        }

        // 4. Dynamic Bangla QR & MFS Generation
        function openDynamicQrModal() {
            var itemsCount = $('#tbody tr.item-row').length || $('#tbody tr').length;
            if (itemsCount === 0) {
                iziToast.warning({
                    title: '{{ __("Warning") }}',
                    message: '{{ __("Please add at least one product to the cart before generating QR.") }}',
                    position: 'topRight'
                });
                return;
            }

            var payable = parseFloat($('#payable_amount').val()) 
                || parseFloat($('.payable_amount').first().text()) 
                || parseFloat($('.sub_total').first().text()) 
                || 0;

            if (payable <= 0) {
                $('#tbody tr').each(function() {
                    var r = parseFloat($(this).find('.rate').val()) || 0;
                    var q = parseFloat($(this).find('.quantity, .main_qty').val()) || 1;
                    payable += (r * q);
                });
            }

            if (payable <= 0) {
                iziToast.warning({
                    title: '{{ __("Warning") }}',
                    message: '{{ __("Payable amount must be greater than zero.") }}',
                    position: 'topRight'
                });
                return;
            }

            $('#modal_qr_amount_display').text(payable.toFixed(2));
            $('#dynamicQrPaymentModal').modal('show');

            setTimeout(function() {
                generateDynamicQr(window.activeQrChannel || 'banglaqr');
            }, 60);
        }

        function switchQrChannel(channel, btn) {
            window.activeQrChannel = channel;
            $('#qr_channel_btn_group .btn').removeClass('active btn-primary').addClass('btn-outline-primary');
            $(btn).removeClass('btn-outline-primary').addClass('active btn-primary');
            generateDynamicQr(channel);
        }

        function generateDynamicQr(channel) {
            var payable = parseFloat($('#payable_amount').val()) 
                || parseFloat($('.payable_amount').first().text()) 
                || parseFloat($('.sub_total').first().text()) 
                || 0;

            if (payable <= 0) {
                $('#tbody tr').each(function() {
                    var r = parseFloat($(this).find('.rate').val()) || 0;
                    var q = parseFloat($(this).find('.quantity, .main_qty').val()) || 1;
                    payable += (r * q);
                });
            }

            var accounts = window.posBankAccounts || [];
            var merchantNo = '';
            var merchantName = '{{ get_setting("com_name") ?? "SM CLOUD IT" }}';

            // Find matching account
            var matchedAccount = null;
            if (channel === 'bkash') {
                matchedAccount = accounts.find(a => (a.bank_name || '').toLowerCase().includes('bkash'));
            } else if (channel === 'nagad') {
                matchedAccount = accounts.find(a => (a.bank_name || '').toLowerCase().includes('nagad'));
            } else if (channel === 'rocket') {
                matchedAccount = accounts.find(a => (a.bank_name || '').toLowerCase().includes('rocket'));
            }

            if (matchedAccount) {
                merchantNo = matchedAccount.account_number || '';
            } else {
                var firstMfs = accounts.find(a => a.account_number);
                merchantNo = firstMfs ? firstMfs.account_number : '01700000000';
            }

            var cleanAmount = payable.toFixed(2);
            var refNo = 'INV' + Math.floor(Date.now() / 1000);
            var qrText = '';
            var subtext = '';
            var channelTitle = 'Bangla QR';

            if (channel === 'bkash') {
                channelTitle = 'bKash Merchant Pay';
                qrText = `bkash://payment?account=${merchantNo}&amount=${cleanAmount}&ref=${refNo}`;
                subtext = `bKash Merchant: ${merchantNo} • Reference: ${refNo}`;
            } else if (channel === 'nagad') {
                channelTitle = 'Nagad Payment';
                qrText = `nagad://payment?account=${merchantNo}&amount=${cleanAmount}&ref=${refNo}`;
                subtext = `Nagad Merchant: ${merchantNo} • Reference: ${refNo}`;
            } else if (channel === 'rocket') {
                channelTitle = 'Rocket Payment';
                qrText = `rocket://payment?account=${merchantNo}&amount=${cleanAmount}&ref=${refNo}`;
                subtext = `Rocket Account: ${merchantNo} • Reference: ${refNo}`;
            } else {
                channelTitle = 'Universal Bangla QR';
                var amtLen = cleanAmount.length < 10 ? '0' + cleanAmount.length : String(cleanAmount.length);
                qrText = `00020101021229300012bd.gov.banglaqr0111${merchantNo}52045411530305054${amtLen}${cleanAmount}5802BD5911${encodeURIComponent(merchantName)}6005DHAKA62${refNo.length + 4}050${refNo.length}${refNo}6304`;
                subtext = `Universal Bangla QR • All Banks & MFS Supported`;
            }

            $('#modal_qr_subtext').text(subtext);

            // Render in Modal with Error-Safe Fallback
            var container = document.getElementById('pos_modal_qr_container');
            if (container) {
                container.innerHTML = '';
                var renderedOk = false;
                if (typeof QRCode !== 'undefined') {
                    try {
                        new QRCode(container, {
                            text: qrText,
                            width: 200,
                            height: 200,
                            colorDark: "#000000",
                            colorLight: "#ffffff",
                            correctLevel: QRCode.CorrectLevel.M
                        });
                        renderedOk = true;
                    } catch (e) {
                        console.warn('QRCode JS render fallback:', e);
                    }
                }
                if (!renderedOk) {
                    var safeImgUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' + encodeURIComponent(qrText);
                    container.innerHTML = '<img src="' + safeImgUrl + '" style="width:200px;height:200px;display:block;" alt="Payment QR Code">';
                }
            }

            // Mirror to Customer Display live
            var cfdPayload = {
                type: 'qr_payment',
                qr_title: channelTitle,
                qr_payload: qrText,
                payable: payable
            };

            if (window.cfdChannel) {
                try { window.cfdChannel.postMessage(cfdPayload); } catch (e) {}
            }
            try {
                localStorage.setItem('pos_cfd_live_state', JSON.stringify(cfdPayload));
            } catch (e) {}
        }

        // 5. Confirm QR Payment and Submit Form (Only runs when Cashier confirms money received in account)
        function confirmQrPaymentAndSubmit() {
            var payable = parseFloat($('#payable_amount').val()) 
                || parseFloat($('.payable_amount').first().text()) 
                || parseFloat($('.pay_amount').val()) 
                || parseFloat($('.sub_total').first().text()) 
                || 0;

            if (payable <= 0) {
                $('#tbody tr').each(function() {
                    var r = parseFloat($(this).find('.rate').val()) || 0;
                    var q = parseFloat($(this).find('.quantity, .main_qty').val()) || 1;
                    payable += (r * q);
                });
            }

            var channel = window.activeQrChannel || 'bkash';

            window.isFullDueManual = false;
            $('.pay_amount').val(payable.toFixed(2));

            // Select matching bank account if present
            var accounts = window.posBankAccounts || [];
            var matched = accounts.find(a => (a.bank_name || '').toLowerCase().includes(channel));
            if (matched) {
                $('select[name="bank_id"]').val(matched.id).trigger('change');
            }

            // Capture optional TrxID into note
            var trxId = $('#modal_qr_trx_id').val();
            if (trxId && trxId.trim() !== '') {
                var currentNote = $('input[name="note"], textarea[name="note"]').val() || '';
                var qrNote = channel.toUpperCase() + ' TrxID: ' + trxId.trim();
                $('input[name="note"], textarea[name="note"]').val(currentNote ? (currentNote + ' | ' + qrNote) : qrNote);
            }

            if (typeof updateInlineAmounts === 'function') {
                updateInlineAmounts();
            }

            // Save pending voice announcement for print view guarantee
            try {
                sessionStorage.setItem('pos_soundbox_pending_bill', JSON.stringify({
                    method: channel,
                    amount: payable,
                    time: Date.now()
                }));
            } catch (e) {}

            // Play voice alert ONLY when payment is confirmed and money received in account
            if (window.PosSoundbox) {
                window.PosSoundbox.announcePayment({
                    method: channel,
                    amount: payable
                });
            }

            // Notify Customer Display
            var completedPayload = {
                type: 'bill_completed',
                payment_mode: channel.toUpperCase(),
                payable: payable,
                paid: payable
            };
            if (window.cfdChannel) {
                try { window.cfdChannel.postMessage(completedPayload); } catch (e) {}
            }
            try {
                localStorage.setItem('pos_cfd_live_state', JSON.stringify(completedPayload));
            } catch (e) {}

            $('#dynamicQrPaymentModal').modal('hide');

            setTimeout(function() {
                $('#payment_form').submit();
            }, 800);
        }

        // Test Soundbox Voice on QR Modal without submitting
        function testQrVoiceNow() {
            var payable = parseFloat($('#payable_amount').val()) 
                || parseFloat($('.payable_amount').first().text()) 
                || parseFloat($('.pay_amount').val()) 
                || parseFloat($('.sub_total').first().text()) 
                || 0;
            if (payable <= 0) {
                payable = 20990;
            }
            var channel = window.activeQrChannel || 'bkash';
            if (window.PosSoundbox) {
                window.PosSoundbox.announcePayment({
                    method: channel,
                    amount: payable
                });
            }
            if (typeof iziToast !== 'undefined') {
                iziToast.info({
                    title: 'Soundbox Test',
                    message: channel.toUpperCase() + ': ৳' + payable.toFixed(2) + ' ডেমো ভয়েস অ্যালার্ট বাজানো হচ্ছে',
                    position: 'topRight',
                    timeout: 2500
                });
            }
        }

        // When QR modal is closed/canceled without payment, return CFD to cart mode immediately
        $('#dynamicQrPaymentModal').on('hidden.bs.modal', function () {
            $('#modal_qr_trx_id').val('');
            if (typeof broadcastCurrentPosCart === 'function') {
                broadcastCurrentPosCart();
            }
        });
    </script>
    <script>
        // ===== SHWAPNO LIVE CLOCK & QUICK CASH ACTIONS =====
        function updateShwapnoLiveClock() {
            const now = new Date();
            let hours = now.getHours();
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            const ampm = hours >= 12 ? 'PM' : 'AM';
            hours = hours % 12;
            hours = hours ? hours : 12;
            const timeStr = `${String(hours).padStart(2, '0')}:${minutes}:${seconds} ${ampm}`;
            $('#shwapno-live-time').text(timeStr);
        }
        setInterval(updateShwapnoLiveClock, 1000);
        updateShwapnoLiveClock();

        function addQuickCash(amount) {
            let current = parseFloat($('.pay_amount').val()) || 0;
            let updated = current + amount;
            $('.pay_amount').val(updated.toFixed(2));
            if (typeof updateInlineAmounts === 'function') {
                updateInlineAmounts();
            }
        }

        function clearTenderCash() {
            $('.pay_amount').val('0.00');
            if (typeof updateInlineAmounts === 'function') {
                updateInlineAmounts();
            }
        }

        function setExactCash() {
            window.isFullDueManual = false;
            var payable = parseFloat($('#payable_amount').val()) || 0;
            var payPoint = parseFloat($('.pay_point').val()) || 0;
            var pointRate = window.loyaltyPointRate || 0.75;
            var pointTkValue = Math.min(payable, payPoint * pointRate);
            var needed = payable - pointTkValue;
            var finalNeeded = needed > 0 ? needed : 0;
            $('.pay_amount').val(finalNeeded.toFixed(2));
            if (typeof updateInlineAmounts === 'function') {
                updateInlineAmounts();
            }
        }
    </script>

    <script>
        // Toggle Sidebar with Persistence

        $(document).ready(function() {
            $('#cityDropdown').on('change', function() {
                let city_id = $(this).val();
                console.log(city_id);
                if (city_id) {
                    $.ajax({
                        url: "{{ route('pathao.zones') }}",
                        type: "GET",
                        data: {
                            city_id: city_id
                        },
                        success: function(response) {
                            if (response.code === 200) {
                                let options = '<option value="">Select Zone</option>';
                                $.each(response.data.data, function(index, zone) {
                                    options +=
                                        `<option value="${zone.zone_id}">${zone.zone_name}</option>`;
                                });
                                $("#zoneDropdown").html(options);
                            }
                        }
                    });
                } else {
                    $("#zoneDropdown").html('<option value="">Select Zone</option>');
                }
            });
            $('#zoneDropdown').on('change', function() {
                let zone_id = $(this).val();
                if (zone_id) {
                    $.ajax({
                        url: "{{ route('pathao.areas') }}",
                        type: "GET",
                        data: {
                            zone_id: zone_id
                        },
                        success: function(response) {
                            if (response.code === 200) {
                                let options = '<option value="">Select Area</option>';
                                $.each(response.data.data, function(index, area) {
                                    options +=
                                        `<option value="${area.area_id}">${area.area_name}</option>`;
                                });
                                $("#areaDropdown").html(options);
                            }
                        }
                    });
                } else {
                    $("#areaDropdown").html('<option value="">Select Area</option>');
                }
            });
            $('#editCityDropdown').on('change', function() {
                let city_id = $(this).val();
                if (city_id) {
                    $.ajax({
                        url: "{{ route('pathao.zones') }}",
                        type: "GET",
                        data: {
                            city_id: city_id
                        },
                        success: function(response) {
                            if (response.code === 200) {
                                let options = '<option value="">Select Zone</option>';
                                $.each(response.data.data, function(index, zone) {
                                    options +=
                                        `<option value="${zone.zone_id}">${zone.zone_name}</option>`;
                                });
                                $("#editZoneDropdown").html(options);
                            }
                        }
                    });
                } else {
                    $("#editZoneDropdown").html('<option value="">Select Zone</option>');
                }
            });
            $('#editZoneDropdown').on('change', function() {
                let zone_id = $(this).val();
                if (zone_id) {
                    $.ajax({
                        url: "{{ route('pathao.areas') }}",
                        type: "GET",
                        data: {
                            zone_id: zone_id
                        },
                        success: function(response) {
                            if (response.code === 200) {
                                let options = '<option value="">Select Area</option>';
                                $.each(response.data.data, function(index, area) {
                                    options +=
                                        `<option value="${area.area_id}">${area.area_name}</option>`;
                                });
                                $("#editAreaDropdown").html(options);
                            }
                        }
                    });
                } else {
                    $("#editAreaDropdown").html('<option value="">Select Area</option>');
                }
            });
    </script>
    <script>
        $(document).ready(function() {
            var appLoyaltyEnabled = "{{ (function_exists('is_loyalty_enabled') && is_loyalty_enabled()) ? 'yes' : 'no' }}";
            window.loyaltyPointRate = {{ (float)(function_exists('get_loyalty_settings') ? (get_loyalty_settings()['point_value'] ?? 0.75) : 0.75) }};
            window.loyaltyMinRedeem = {{ (float)(function_exists('get_loyalty_settings') ? (get_loyalty_settings()['min_redeem'] ?? 0) : 0) }};

            function updateTotalPoint() {
                if (appLoyaltyEnabled !== 'yes') {
                    $('#point_row').hide();
                    $('#pay_point_col').hide();
                    $('.pay_point').val(0);
                    return;
                }
                var customerId = $('#customer_id').val();

                if (customerId && customerId != "1") {
                    $('#point_row').show();
                    $.ajax({
                        url: '/customer/points/' + customerId,
                        type: 'GET',
                        success: function(response) {
                            if (response.status === 'disabled' || response.status === 'inactive') {
                                $('#point_row').hide();
                                $('#pay_point_col').hide();
                                $('.pay_point').val(0);
                                updateInlineAmounts();
                                return;
                            }
                            var totalPoint = response.total_point ? parseFloat(response.total_point) : 0;
                            var pointRate = response.point_rate ? parseFloat(response.point_rate) : window.loyaltyPointRate;
                            window.loyaltyPointRate = pointRate;
                            window.loyaltyMinRedeem = response.min_redeem ? parseFloat(response.min_redeem) : window.loyaltyMinRedeem;

                            var pointValue = (totalPoint * pointRate).toFixed(2);

                            $('.total_point').text(totalPoint);
                            $('#customer_available_points').text(totalPoint);
                            $('#customer_points_val').text(pointValue);
                            $('.chp-points').html(totalPoint + ' pts (<span style="color:#059669;font-weight:700;">৳' + pointValue + '</span>)');

                            if (totalPoint > 0 && totalPoint >= window.loyaltyMinRedeem) {
                                $('#pay_point_col').slideDown(150);
                                $('.pay_point').attr('max', totalPoint);
                            } else {
                                $('#pay_point_col').slideUp(150);
                                $('.pay_point').val(0);
                                $('#point_discount_text').html('Discount: ৳0.00');
                            }
                            updateInlineAmounts();
                        }
                    });
                } else {
                    $('#point_row').hide();
                    $('.total_point').text('0');
                    $('#customer_available_points').text('0');
                    $('#customer_points_val').text('0.00');
                    $('#pay_point_col').slideUp(150);
                    $('.pay_point').val(0);
                    $('#point_discount_text').html('Discount: ৳0.00');
                    updateInlineAmounts();
                }
            }
            $('#customer_id').change(updateTotalPoint);
            updateTotalPoint();

            $(document).on('input', '.pay_point', function() {
                var maxPoint = parseFloat($(this).attr('max')) || 0;
                var val = parseFloat($(this).val()) || 0;
                if (val > maxPoint) {
                    $(this).val(maxPoint);
                } else if (val < 0) {
                    $(this).val(0);
                }
                updateInlineAmounts();
            });

            $(document).on('click', '.btn-use-max-points, .btn-quick-pay-point', function(e) {
                e.preventDefault();
                var payableAmount = parseFloat($('#payable_amount').val()) || 0;
                var availablePoints = parseFloat($('.pay_point').attr('max')) || 0;
                var pointRate = window.loyaltyPointRate || 0.75;

                var neededPoints = Math.ceil(payableAmount / pointRate);
                var pointsToUse = Math.min(availablePoints, neededPoints);

                $('.pay_point').val(pointsToUse);
                
                var pointDiscount = pointsToUse * pointRate;
                var remainingPayable = Math.max(0, payableAmount - pointDiscount);
                $('.pay_amount').val(remainingPayable.toFixed(2));
                updateInlineAmounts();
            });
        });
    </script>

    <script>
        // ===== Customer Quick History Panel (Both Layouts) =====
        var quickHistoryUrl = "{{ route('customer_quick_history', '__ID__') }}";

        function buildInvoiceHtml(res) {
            var c = res.customer, s = res.stats;
            var invoiceHtml = '';
            if (!res.recent_invoices || res.recent_invoices.length === 0) {
                invoiceHtml = '<span style="color:#94a3b8; font-style:italic;">{{ __("No purchases yet") }}</span>';
            } else {
                res.recent_invoices.forEach(function(inv) {
                    var due = parseFloat(String(inv.due_amount).replace(/,/g,''));
                    var dueText = due > 0
                        ? '<span style="color:#ef4444; font-weight:600;">&#9888; {{ __("Due") }}: ' + inv.due_amount + '</span>'
                        : '<span style="color:#10b981;">&#10003; {{ __("Paid") }}</span>';
                    var itemsText = (inv.items && inv.items.length > 0)
                        ? inv.items.join(', ') + (inv.items_count > 3 ? ' +' + (inv.items_count - 3) + ' {{ __("more") }}' : '')
                        : '-';
                    invoiceHtml += '<div style="background:#fff;border-radius:6px;padding:5px 8px;margin-bottom:4px;border-left:3px solid #0ea5e9;box-shadow:0 1px 2px rgba(0,0,0,0.04);">' +
                        '<div style="display:flex;justify-content:space-between;">' +
                        '<span style="font-weight:700;color:#0369a1;">' + inv.invoice_no + '</span>' +
                        '<span style="color:#94a3b8;font-size:11px;">' + inv.date + '</span></div>' +
                        '<div style="color:#475569;margin-top:2px;font-size:11px;">' + itemsText + '</div>' +
                        '<div style="display:flex;justify-content:space-between;margin-top:2px;">' +
                        '<span style="color:#334155;font-weight:600;">&#2547; ' + inv.grand_total + '</span>' + dueText + '</div></div>';
                });
            }
            return invoiceHtml;
        }

        window.currentFraudData = null;

        function applyPanelData(panel, res) {
            var c = res.customer, s = res.stats;
            panel.find('.chp-name').text(c.name);
            panel.find('.chp-phone').text(c.phone || '-');
            panel.find('.chp-points').text(c.points);
            panel.find('.chp-purchases').text(s.total_purchases);
            panel.find('.chp-spent').text(s.total_spent);
            panel.find('.chp-due').text(s.total_due);
            panel.find('.chp-claims').text(s.active_claims);
            var dueVal = parseFloat(String(s.total_due).replace(/,/g,''));
            panel.find('.chp-due').css('color', dueVal > 0 ? '#ef4444' : '#10b981');
            panel.find('.chp-invoices-list').html(buildInvoiceHtml(res));
            if (res.fraud_check) {
                window.currentFraudData = res.fraud_check;
            }
            panel.slideDown(250);
        }

        function openFraudDetailsModal() {
            var fc = window.currentFraudData;
            if (!fc) {
                iziToast.info({ title: "{{ __('No courier fraud data available') }}", position: "topRight" });
                return;
            }
            $('#cfm_cust_name').text(fc.customer_name || 'Customer');
            $('#cfm_cust_phone').text(fc.phone || '-');
            $('#cfm_risk_badge').text(fc.risk_label).removeClass().addClass('badge badge-pill px-3 py-2 ' + fc.badge_class);
            if (fc.badge_bg) $('#cfm_risk_badge').css('background-color', fc.badge_bg).css('color', '#fff');

            $('#cfm_success_rate').text(fc.overall_success_rate + '%');

            if (fc.warning_message) {
                $('#cfm_warning_text').text(fc.warning_message);
                $('#cfm_warning_alert').show();
            } else {
                $('#cfm_warning_alert').hide();
            }

            // Populate Breakdown Table
            var tbody = '';
            var sources = fc.sources || {};
            
            var sourceNames = {
                'internal': '{{ __("Internal POS Orders") }}',
                'steadfast': '{{ __("Steadfast Courier") }}',
                'pathao': '{{ __("Pathao Courier") }}',
                'courier_api': '{{ __("Courier Fraud API") }}'
            };

            $.each(sources, function(key, s) {
                var total = s.total_orders || s.total_parcels || 0;
                var delivered = s.delivered || 0;
                var cancelled = s.returned || s.cancelled || 0;
                var rate = s.success_rate !== undefined ? s.success_rate + '%' : '-';
                var name = sourceNames[key] || key.toUpperCase();

                var badgeClass = s.success_rate >= 80 ? 'text-success' : (s.success_rate >= 50 ? 'text-warning' : 'text-danger');

                tbody += '<tr>' +
                    '<td class="text-left font-weight-bold">' + name + '</td>' +
                    '<td><span class="badge badge-light px-2 py-1">' + total + '</span></td>' +
                    '<td><span class="badge badge-success px-2 py-1">' + delivered + '</span></td>' +
                    '<td><span class="badge badge-danger px-2 py-1">' + cancelled + '</span></td>' +
                    '<td class="font-weight-bold ' + badgeClass + '">' + rate + '</td>' +
                '</tr>';
            });

            $('#cfm_sources_tbody').html(tbody);
            $('#customerFraudModal').modal('show');
        }

        function checkCurrentCustomerFraudModal() {
            var customerId = $('#customer_id').val();
            if (!customerId || customerId == 1) {
                iziToast.info({
                    title: "{{ __('Please select a customer first') }}",
                    position: "topRight"
                });
                return;
            }

            var selectedText = $('#customer_id option:selected').text();
            $('#cfm_cust_name').text(selectedText);
            $('#cfm_cust_phone').text('...');
            $('#cfm_risk_badge').text('Loading...').removeClass().addClass('badge badge-pill badge-secondary px-3 py-2');
            $('#cfm_warning_alert').hide();
            $('#cfm_sources_tbody').html('<tr><td colspan="5" class="text-center py-4"><i class="fa fa-spinner fa-spin fa-2x text-primary"></i><br><span class="text-muted small mt-2 d-inline-block">{{ __("Checking Courier Fraud Profile...") }}</span></td></tr>');
            $('#customerFraudModal').modal('show');

            var url = "{{ route('customer.fraud-check', ':id') }}".replace(':id', customerId);
            $.get(url, function(fc) {
                if (!fc || !fc.success) {
                    $('#cfm_sources_tbody').html('<tr><td colspan="5" class="text-danger py-3">{{ __("Failed to fetch fraud profile") }}</td></tr>');
                    return;
                }

                window.currentFraudData = fc;
                $('#cfm_cust_name').text(fc.customer_name || selectedText);
                $('#cfm_cust_phone').text(fc.phone || '-');
                $('#cfm_risk_badge').text(fc.risk_label).removeClass().addClass('badge badge-pill px-3 py-2 ' + fc.badge_class);
                if (fc.badge_bg) $('#cfm_risk_badge').css('background-color', fc.badge_bg).css('color', '#fff');

                $('#cfm_success_rate').text(fc.overall_success_rate + '%');

                if (fc.warning_message) {
                    $('#cfm_warning_text').text(fc.warning_message);
                    $('#cfm_warning_alert').show();
                } else {
                    $('#cfm_warning_alert').hide();
                }

                var tbody = '';
                var sources = fc.sources || {};
                var sourceNames = {
                    'internal': '{{ __("Internal POS Orders") }}',
                    'steadfast': '{{ __("Steadfast Courier") }}',
                    'pathao': '{{ __("Pathao Courier") }}',
                    'courier_api': '{{ __("Courier Fraud API") }}'
                };

                $.each(sources, function(key, s) {
                    var total = s.total_orders || s.total_parcels || 0;
                    var delivered = s.delivered || 0;
                    var cancelled = s.returned || s.cancelled || 0;
                    var rate = (s.success_rate !== null && s.success_rate !== undefined) ? s.success_rate + '%' : '-';
                    var name = sourceNames[key] || key.toUpperCase();

                    var badgeClass = s.success_rate >= 80 ? 'text-success' : (s.success_rate >= 50 ? 'text-warning' : (s.success_rate !== null ? 'text-danger' : 'text-muted'));

                    tbody += '<tr>' +
                        '<td class="text-left font-weight-bold">' + name + '</td>' +
                        '<td><span class="badge badge-light px-2 py-1">' + total + '</span></td>' +
                        '<td><span class="badge badge-success px-2 py-1">' + delivered + '</span></td>' +
                        '<td><span class="badge badge-danger px-2 py-1">' + cancelled + '</span></td>' +
                        '<td class="font-weight-bold ' + badgeClass + '">' + rate + '</td>' +
                    '</tr>';
                });

                $('#cfm_sources_tbody').html(tbody);
            }).fail(function() {
                $('#cfm_sources_tbody').html('<tr><td colspan="5" class="text-danger py-3">{{ __("Error checking courier fraud profile") }}</td></tr>');
            });
        }

        function loadCustomerHistory(customerId) {
            $('.customer-history-panel').slideUp(150);
            if (!customerId || customerId == 1) return;
            var url = quickHistoryUrl.replace('__ID__', customerId);
            $.get(url, function(res) {
                if (!res.success) return;
                // Fill all panels that are in a visible container
                $('.customer-history-panel').each(function() {
                    var panel = $(this);
                    var container = panel.closest('.cart-search-header');
                    if (container.is(':visible') || container.length === 0) {
                        applyPanelData(panel, res);
                    }
                });
            });
        }

        function applyCustomerDiscountGroup(customerId) {
            var selectedOption = $('select[name="customer_id"]').find('option:selected');
            var discountType = selectedOption.attr('data-discount-type');
            var discountValue = selectedOption.attr('data-discount-value');

            if (discountType && discountValue !== undefined && discountValue !== null && discountValue !== '') {
                if (discountType === 'percentage') {
                    $('.discount_amount').val(parseFloat(discountValue) + '%');
                } else if (discountType === 'fixed') {
                    $('.discount_amount').val(parseFloat(discountValue));
                }
            } else {
                $('.discount_amount').val('');
            }
            if (typeof totalCalculate === 'function') {
                totalCalculate();
            }
        }

        $(document).ready(function() {
            $(document).on('change', 'select[name="customer_id"]', function() {
                loadCustomerHistory($(this).val());
                applyCustomerDiscountGroup($(this).val());
            });
            // Initial load check
            var initialVal = $('select[name="customer_id"]').val();
            if (initialVal && initialVal != 1) {
                loadCustomerHistory(initialVal);
            }
            applyCustomerDiscountGroup(initialVal);
        });
    </script>

    <!-- DYNAMIC BANGLA QR & MFS PAYMENT MODAL -->
    <div class="modal fade" id="dynamicQrPaymentModal" tabindex="-1" role="dialog" aria-labelledby="dynamicQrPaymentModalLabel" aria-hidden="true" style="z-index: 10050;">
        <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 480px;">
            <div class="modal-content" style="border-radius: 12px; border: 2px solid #3b82f6; box-shadow: 0 15px 35px rgba(30, 58, 138, 0.35);">
                <div class="modal-header" style="background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%); color: #ffffff; padding: 12px 18px; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                    <h5 class="modal-title font-weight-bold d-flex align-items-center mb-0" id="dynamicQrPaymentModalLabel" style="font-size: 15px;">
                        <i class="fa-solid fa-qrcode mr-2 text-warning"></i> {{ __('Dynamic MFS & Bangla QR Pay') }}
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.85;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-3 text-center" style="background: #f8fafc;">
                    <!-- Channel Selector Tabs -->
                    <div class="btn-group btn-group-sm w-100 mb-3" role="group" id="qr_channel_btn_group">
                        <button type="button" class="btn btn-primary active font-weight-bold" onclick="switchQrChannel('banglaqr', this)">
                            <i class="fa-solid fa-qrcode mr-1"></i> Bangla QR
                        </button>
                        <button type="button" class="btn btn-outline-primary font-weight-bold" onclick="switchQrChannel('bkash', this)">
                            <img src="{{ asset('images/payments/bkash.svg') }}" style="height: 14px; vertical-align: middle; margin-right: 4px;" onerror="this.src='{{ asset('images/payment_methods/bkash.png') }}'"> bKash
                        </button>
                        <button type="button" class="btn btn-outline-primary font-weight-bold" onclick="switchQrChannel('nagad', this)">
                            <img src="{{ asset('images/payments/nagad.svg') }}" style="height: 14px; vertical-align: middle; margin-right: 4px;" onerror="this.src='{{ asset('images/payment_methods/nagad.png') }}'"> Nagad
                        </button>
                        <button type="button" class="btn btn-outline-primary font-weight-bold" onclick="switchQrChannel('rocket', this)">
                            Rocket
                        </button>
                    </div>

                    <!-- QR Display Container -->
                    <div class="d-inline-flex align-items-center justify-content-center p-3 bg-white border rounded shadow-sm mb-2" id="pos_modal_qr_container" style="min-width: 220px; min-height: 220px; position: relative;">
                        <!-- QR Code Generated Here -->
                    </div>

                    <!-- Amount Badge -->
                    <div class="mb-2">
                        <span class="badge badge-success px-3 py-2 font-weight-bold" style="font-size: 19px; font-family: monospace, sans-serif; letter-spacing: 0.5px;">
                            ৳ <span id="modal_qr_amount_display">0.00</span>
                        </span>
                    </div>

                    <!-- Info line -->
                    <div class="text-muted small mb-2" id="modal_qr_merchant_info">
                        <i class="fa fa-info-circle text-primary mr-1"></i> <span id="modal_qr_subtext">{{ __('Scan with bKash, Nagad or any Bank App to Pay') }}</span>
                    </div>

                    <!-- Payment Verification Box (Customer Scan + Pay + Arrive in Account) -->
                    <div class="card p-2 mb-2 text-left" style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px;">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="font-weight-bold text-dark" style="font-size: 11.5px;">
                                <i class="fa-solid fa-shield-halved text-success mr-1"></i> {{ __('পেমেন্ট ভেরিফিকেশন (Payment Verification)') }}
                            </span>
                            <span class="badge badge-warning text-dark font-weight-bold" style="font-size: 10px;">
                                {{ __('টাকা আসলে তবেই কনফার্ম করুন') }}
                            </span>
                        </div>
                        <div class="input-group input-group-sm mb-1">
                            <div class="input-group-prepend">
                                <span class="input-group-text font-weight-bold" style="font-size: 11px;">TrxID</span>
                            </div>
                            <input type="text" id="modal_qr_trx_id" class="form-control" placeholder="{{ __('গ্রাহকের পেমেন্ট TrxID / লাস্ট ৪ ডিজিট (ঐচ্ছিক)') }}" style="font-size: 11.5px;">
                        </div>
                        <small class="text-muted" style="font-size: 10.5px; line-height: 1.35; display: block;">
                            <i class="fa-solid fa-circle-info text-info mr-1"></i> গ্রাহক QR স্ক্যান করে ফোনে পেমেন্ট সম্পন্ন করার পর আপনার MFS অ্যাকাউন্টে টাকা ঢুকলে তবেই নিচের বাটনে চাপবেন। তখনই সাউন্ডবক্স ভয়েস অ্যালার্ট বলবে।
                        </small>
                    </div>

                    <!-- Customer Screen Sync Indicator -->
                    <div class="alert alert-info py-1 px-2 mb-0 d-flex align-items-center justify-content-center" style="font-size: 11.5px; border-radius: 6px;">
                        <span class="mr-2" style="display: inline-block; width: 8px; height: 8px; background: #10b981; border-radius: 50%;"></span>
                        <span>{{ __('Live Mirrored to Customer Secondary Screen') }}</span>
                    </div>
                </div>
                <div class="modal-footer p-2 d-flex justify-content-between align-items-center" style="background: #f1f5f9;">
                    <button type="button" class="btn btn-sm btn-outline-secondary font-weight-bold" data-dismiss="modal">
                        {{ __('বাতিল (Esc)') }}
                    </button>
                    <div class="d-flex align-items-center">
                        <button type="button" class="btn btn-sm btn-outline-info font-weight-bold mr-2" onclick="testQrVoiceNow()" title="{{ __('সাউন্ডবক্স ডেমো ভয়েস শুনুন') }}">
                            <i class="fa-solid fa-volume-high mr-1"></i> {{ __('ডেমো ভয়েস') }}
                        </button>
                        <button type="button" class="btn btn-sm btn-success font-weight-bold px-3" onclick="confirmQrPaymentAndSubmit()">
                            <i class="fa fa-check-circle mr-1"></i> {{ __('টাকা এসেছে - বিল সম্পন্ন করুন (F12)') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Offline Sales Modal -->
    <div class="modal fade" id="offlineSalesModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document" style="z-index: 9999;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('Offline Pending Sales') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>{{ __('ID') }}</th>
                                    <th>{{ __('Date') }}</th>
                                    <th>{{ __('Customer') }}</th>
                                    <th>{{ __('Total') }}</th>
                                    <th>{{ __('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody id="offline_sales_body">
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Close') }}</button>
                    <button type="button" class="btn btn-primary" id="sync_all_offline">{{ __('Sync All Now') }}</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Customer Courier Fraud Details Modal -->
    <div class="modal fade" id="customerFraudModal" tabindex="-1" role="dialog" aria-labelledby="customerFraudModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document" style="z-index: 10050;">
            <div class="modal-content" style="border-radius: 14px; overflow: hidden; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                <div class="modal-header text-white" id="cfm_modal_header" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); padding: 16px 20px;">
                    <h5 class="modal-title text-white font-weight-bold d-flex align-items-center gap-2" id="customerFraudModalLabel">
                        <i class="fa fa-shield-alt"></i> {{ __('Customer Courier & Fraud Profile') }}
                    </h5>
                    <button type="button" class="close text-white opacity-8" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding: 20px; background: #f8fafc;">
                    <!-- Top Customer Summary Card -->
                    <div class="d-flex justify-content-between align-items-center bg-white p-3 rounded-lg mb-3 shadow-sm border" style="border-radius: 10px;">
                        <div>
                            <h6 class="font-weight-bold mb-1 text-primary" id="cfm_cust_name">-</h6>
                            <div class="text-muted small"><i class="fa fa-phone"></i> <span id="cfm_cust_phone">-</span></div>
                        </div>
                        <div class="text-right">
                            <span id="cfm_risk_badge" class="badge badge-pill px-3 py-2" style="font-size: 13px;">-</span>
                            <div class="small font-weight-bold mt-1 text-dark">{{ __('Success Rate') }}: <span id="cfm_success_rate" class="text-success">100%</span></div>
                        </div>
                    </div>

                    <!-- Warning Alert Box -->
                    <div id="cfm_warning_alert" class="alert alert-danger shadow-sm mb-3" style="display: none; border-left: 5px solid #dc3545; border-radius: 8px;">
                        <div class="d-flex align-items-center">
                            <i class="fa fa-exclamation-triangle fa-2x mr-3 text-danger"></i>
                            <div id="cfm_warning_text" class="font-weight-bold"></div>
                        </div>
                    </div>

                    <!-- Courier Source Breakdown Table -->
                    <div class="card border-0 shadow-sm rounded-lg overflow-hidden mb-3" style="border-radius: 10px;">
                        <div class="card-header bg-white font-weight-bold text-dark border-bottom py-2">
                            <i class="fa fa-truck text-info"></i> {{ __('Courier & Order History Source Breakdown') }}
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover table-striped mb-0 text-center" style="font-size: 13px;">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="text-left">{{ __('Source') }}</th>
                                        <th>{{ __('Total Parcels/Orders') }}</th>
                                        <th>{{ __('Delivered') }}</th>
                                        <th>{{ __('Cancelled/Returned') }}</th>
                                        <th>{{ __('Success Rate') }}</th>
                                    </tr>
                                </thead>
                                <tbody id="cfm_sources_tbody">
                                    <tr><td colspan="5" class="text-muted py-3">{{ __('Loading fraud data...') }}</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-white border-top">
                    <button type="button" class="btn btn-secondary px-4 rounded-pill" data-dismiss="modal">{{ __('Close') }}</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Description Edit Modal -->
    <div class="modal fade" id="editProductDescModal" tabindex="-1" role="dialog" aria-labelledby="editProductDescModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document" style="z-index: 9999;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editProductDescModalLabel">{{ __('Edit Product Description') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="edit_desc_product_id">
                    <div class="form-group">
                        <label for="edit_desc_textarea" class="fw-bold">{{ __('Product Description') }}</label>
                        <textarea id="edit_desc_textarea" class="form-control" rows="4" placeholder="{{ __('Enter product description') }}"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Close') }}</button>
                    <button type="button" class="btn btn-primary" id="save_product_desc_btn">{{ __('Save Changes') }}</button>
                </div>
            </div>
        </div>
    </div>
    <script>
        // Select the input field when the page loads
        window.onload = function() {
            var inputFields = document.getElementsByClassName('product_search');
            if (inputFields.length > 0) {
                inputFields[0].select();
            }
        };
        // Clear previous draft cart on page entry
        @if(!isset($quotation))
            localStorage.removeItem("pos-items");
        @endif


    </script>

    <script>
        // iziToast compatibility layer mapping to ToastMagic
        if (typeof iziToast === 'undefined') {
            window.iziToast = {
                show: function(opts) {
                    if (window.toastMagic) {
                        if (opts.class === 'iziToast-success') window.toastMagic.success(opts.message || opts.title);
                        else if (opts.class === 'iziToast-error') window.toastMagic.error(opts.message || opts.title);
                        else window.toastMagic.info(opts.message || opts.title);
                    } else {
                        console.log(opts.message || opts.title);
                    }
                },
                success: function(opts) {
                    if (window.toastMagic) window.toastMagic.success(opts.message || opts.title);
                    else console.log(opts.message || opts.title);
                },
                error: function(opts) {
                    if (window.toastMagic) window.toastMagic.error(opts.message || opts.title);
                    else console.log(opts.message || opts.title);
                },
                warning: function(opts) {
                    if (window.toastMagic) window.toastMagic.warning(opts.message || opts.title);
                    else console.log(opts.message || opts.title);
                },
                info: function(opts) {
                    if (window.toastMagic) window.toastMagic.info(opts.message || opts.title);
                    else console.log(opts.message || opts.title);
                }
            };
        }

        // Page Load
        var empty = '';
        // $('body').addClass('toggle-menu');
        $('.product_search').blur();

        var isQuotationCreateMode = {{ !empty($isQuotationCreate) ? 'true' : 'false' }};
        var posCartStorageKey = isQuotationCreateMode ? 'quotation-items' : 'pos-items';
        var localData = localStorage.getItem(posCartStorageKey) ? JSON.parse(localStorage.getItem(posCartStorageKey)) : [];
        var env_warranty = "{{ env('APP_WARRANTY') }}";

        function showList() {
            if (localData.length <= 0) {
                $("#tbody").html(empty);
            } else {
                localData.forEach((item, index) => {
                    domPrepend(item, index, item.variation_code);
                });
            }
        }

        showList();
        estimatedAmount();

        var cartList = [];

        // Helper Functions
        function empty_field_check(placeholder) {
            if (typeof placeholder == NaN) {
                placeholder = 0;
            } else if (placeholder == null) {
                placeholder = 0;
            } else if (placeholder.trim() == "") {
                placeholder = 0;
            } else if (placeholder == 'null') {
                placeholder = 0;
            }
            return placeholder;
        }

        function parseQuantityInput(input, related_by) {
            input = input.toString().trim();

            if (input === '' || isNaN(input)) {
                return { main_qty: 0, sub_qty: 0 };
            }

            let num = parseFloat(input);
            if (num < 0) num = 0;

            if (related_by > 1) {
                let parts = input.split('.');
                let main_qty = parseInt(parts[0]) || 0;
                let sub_qty = 0;

                if (parts.length > 1) {
                    let decimalStr = parts[1].replace(/[^0-9]/g, '');
                    if (decimalStr.length > 0) {
                        sub_qty = Math.round(parseFloat('0.' + decimalStr) * related_by);
                    }
                    if (sub_qty >= related_by) {
                        main_qty += Math.floor(sub_qty / related_by);
                        sub_qty = sub_qty % related_by;
                    }
                }
                return { main_qty: main_qty, sub_qty: sub_qty };
            } else {
                return { main_qty: num, sub_qty: 0 };
            }
        }


        function to_sub_unit(main_val, sub_val, related_by, has_sub_unit) {
            if (has_sub_unit == 'true') {
                return (main_val * related_by) + sub_val;
            }
            return main_val;
        }

        function convert_to_main_and_sub(quantity, has_sub_unit, related_by) {
            var main_qty = 0;
            var main_qty_as_sub = 0;
            var sub_qty = 0;

            main_qty = parseFloat(quantity);

            if (has_sub_unit == "true" && quantity != 0 && related_by != 0) {
                main_qty = parseInt(quantity / related_by);
                main_qty_as_sub = main_qty * related_by;
                sub_qty = quantity - main_qty_as_sub;
            }

            return {
                'main_qty': main_qty,
                'sub_qty': sub_qty
            };
        }

        function calculate_sub_total(main_qty, sub_qty, unit_price, related_by, has_sub_unit, discount = 0) {
            var sub_unit_price = 0;
            if (has_sub_unit == "true" && related_by != 0) {
                sub_unit_price = parseFloat(unit_price / related_by);
            }
            var main_price = main_qty * unit_price;
            var sub_price = sub_qty * sub_unit_price;
            var subtotal = main_price + sub_price;
            // ===== Apply Discount =====
            if (typeof discount === 'string' && discount.includes("%")) {
                // If it is a % discount
                let percent = parseFloat(discount.replace('%', '')) || 0;
                subtotal = subtotal - (subtotal * (percent / 100));
            } else {
                // flat discount
                discount = parseFloat(discount) || 0;
                subtotal = subtotal - discount;
            }

            return parseFloat(subtotal).toFixed(2);
        }

        $(document).on('keyup change', '.product_discount', function(e) {
            let discount = $(this).val();
            let row = $(this).closest('tr');
            let main_qty = parseFloat(row.find('.main_qty').val()) || 0;
            let sub_qty = parseFloat(row.find('.sub_qty').val()) || 0;
            let unit_price = parseFloat(row.find('.rate').val()) || 0;
            let related_by = parseInt(row.find('.quantity-input').attr('data-related')) || 1;
            let has_sub_unit = row.find('.has_sub_unit').val();

            // Calculate gross line total (before discount)
            let sub_unit_price = 0;
            if (has_sub_unit == "true" && related_by != 0) {
                sub_unit_price = parseFloat(unit_price / related_by);
            }
            let lineGross = (main_qty * unit_price) + (sub_qty * sub_unit_price);

            // Cap per-item discount
            if (typeof discount === 'string' && discount.includes("%")) {
                let percent = parseFloat(discount.replace('%', '')) || 0;
                if (percent > 100) {
                    $(this).val('100%');
                    iziToast.warning({
                        title: "Item discount cannot exceed 100%",
                        position: "topRight",
                    });
                }
            } else {
                let flatDiscount = parseFloat(discount) || 0;
                if (flatDiscount > lineGross) {
                    $(this).val(lineGross.toFixed(2));
                    iziToast.warning({
                        title: "Item discount cannot exceed item total (" + lineGross.toFixed(2) + ")",
                        position: "topRight",
                    });
                    discount = lineGross.toFixed(2);
                }
            }

            let sub_total = calculate_sub_total(main_qty, sub_qty, unit_price, related_by, has_sub_unit, discount);
            row.find('.sub_total').val(sub_total);
            estimatedAmount();
        });

        function parseStockQty(stockText, has_sub_unit, related_by = 1) {
            if (!stockText) return 0;

            // API object response
            if (typeof stockText === 'object' && stockText.available_stock !== undefined) {
                return parseFloat(stockText.available_stock) || 0;
            }

            if (typeof stockText === 'string') {
                let matches = stockText.match(/\d+(?:\.\d+)?/g);
                if (matches && matches.length >= 2) {
                    let main = parseFloat(matches[0]) || 0;
                    let sub = parseFloat(matches[1]) || 0;
                    if (has_sub_unit && related_by > 0) {
                        return main + (sub / related_by);
                    }
                    return main + sub;
                } else if (matches && matches.length === 1) {
                    return parseFloat(matches[0]) || 0;
                }
            }

            return parseFloat(stockText) || 0;
        }
        window.parseStockText = parseStockQty;

        function addProductToCard(data, weight = null, variation_code = null, scanned_imei = null, skipStockCheck = false, item_note = null) {
            // Check if product with the same variation already exists (Skip for IMEI products unless scanned_imei is passed)
            let existingRow = $();
            if (data.product.imei != 1) {
                existingRow = $("#tbody tr").filter(function() {
                    let rowVal = $(this).find("[name='variation_id[]']").val() || "";
                    let searchVal = variation_code || "";
                    return $(this).find("input[name='product_id[]']").val() == data.product.id && rowVal == searchVal;
                });
            } else {
                existingRow = $("#tbody tr").filter(function() {
                    return $(this).find("input[name='product_id[]']").val() == data.product.id;
                });
            }

            if (existingRow.length > 0) {
                if (data.product.imei == 1) {
                    let currentInput = existingRow.find('.imei_input');
                    let currentImeis = (currentInput.val() || '').split(/\r?\n/).map(x => x.trim()).filter(Boolean);
                    if (scanned_imei) {
                        if (currentImeis.includes(scanned_imei)) {
                            iziToast.warning({
                                title: "{{ __('IMEI already added') }}",
                                message: scanned_imei + " {{ __('is already in the cart.') }}",
                                position: "topRight",
                            });
                            return false;
                        }
                        currentImeis.push(scanned_imei);
                    } else {
                        iziToast.warning({
                            title: "{{ __('Duplicate Product') }}",
                            message: "{{ __('Please select IMEI(s) from the list.') }}",
                            position: "topRight",
                        });
                        return false;
                    }
                    
                    let newQty = currentImeis.length;
                    currentInput.val(currentImeis.join('\n'));
                    existingRow.find('.selected_imeis_display').text(currentImeis.join(', '));
                    
                    existingRow.find(".quantity-input").val(newQty);
                    existingRow.find(".main_qty").val(newQty);
                    existingRow.find(".sub_qty").val(0);
                    
                    let rate = parseFloat(existingRow.find(".rate").val()) || 0;
                    let discount = parseFloat(existingRow.find(".product_discount").val()) || 0;
                    let newSubtotal = (rate * newQty) - discount;

                    existingRow.find(".sub_total").val(newSubtotal.toFixed(2));
                    existingRow.find(".sub_total_text").text(newSubtotal.toFixed(2));

                    estimatedAmount();

                    iziToast.success({
                        title: "{{ __('IMEI added to cart') }}",
                        message: scanned_imei,
                        position: "topRight",
                    });
                    return;
                }

                // Extract numeric stock value for checking
                let stockText = data.stock_qty;
                let has_sub_unit = (data.product.unit && data.product.unit.related_unit != null);
                let related_by = (data.product.unit && data.product.unit.related_value) ? data.product.unit.related_value : 1;
                let stockQty = parseStockQty(stockText, has_sub_unit, related_by);

                // Get variation stock if applicable
                let varStock = null;
                if (variation_code && data.variations) {
                    let selectedVar = data.variations.find(v => v.id == variation_code);
                    if (selectedVar) {
                        varStock = parseFloat(selectedVar.stock) || 0;
                    }
                }

                // ===== Existing product quantity increase =====
                let mainInput = existingRow.find(".pos_main_qty, .main_qty");
                let subInput = existingRow.find(".pos_sub_qty, .sub_qty");

                let currentMain = parseFloat(mainInput.val()) || 0;
                let currentSub = parseFloat(subInput.val()) || 0;
                let newMain = currentMain;
                let newSub = currentSub;

                if (typeof weight !== "undefined" && weight !== null && weight !== "" && !isNaN(weight)) {
                    let addGrams = parseFloat(weight);
                    if (has_sub_unit && related_by > 0) {
                        let totalGrams = (currentMain * related_by) + currentSub + addGrams;
                        newMain = Math.floor(totalGrams / related_by);
                        newSub = Math.round(totalGrams % related_by);
                    } else {
                        let uName = data.product.unit ? (data.product.unit.name || '').toLowerCase() : '';
                        if (uName.includes('kg') || addGrams >= 100) {
                            newMain = parseFloat((currentMain + (addGrams / 1000)).toFixed(3));
                        } else {
                            newMain = currentMain + addGrams;
                        }
                        newSub = 0;
                    }
                } else {
                    newMain = currentMain + 1;
                }

                // stock check
                let maxAvailable = (varStock !== null) ? varStock : stockQty;
                let total_requested_sub = to_sub_unit(newMain, newSub, related_by, has_sub_unit ? 'true' : 'false');
                let maxAvailableSub = has_sub_unit ? maxAvailable * related_by : maxAvailable;

                if (data.product.is_service == 0 && total_requested_sub > maxAvailableSub) {
                    iziToast.error({
                        title: "{{ __('Out of Stock!') }}",
                        message: "{{ __('Available: ') }}" + maxAvailable,
                        position: "topRight",
                    });

                    // Show field validation error on stock label
                    mainInput.css('border', '2px solid red');
                    existingRow.find('.stock-info-label').removeClass('text-muted').addClass('text-danger').css('font-weight', '600')
                        .html('⚠ Out of Stock! Available: ' + maxAvailable);
                    return false;
                }

                // visible input update
                mainInput.val(newMain);
                subInput.val(newSub);

                // ===== Subtotal Update =====
                let rate = parseFloat(existingRow.find(".rate").val()) || 0;
                let discount = parseFloat(existingRow.find(".product_discount").val()) || 0;
                let newSubtotal = calculate_sub_total(newMain, newSub, rate, related_by, has_sub_unit ? "true" : "false", discount);

                existingRow.find(".sub_total").val(newSubtotal);
                existingRow.find(".sub_total_text").text(newSubtotal);

                estimatedAmount();

                iziToast.success({
                    title: (typeof weight !== "undefined" && weight !== null && weight !== "") ? "{{ __('Weight added to cart') }}" : "{{ __('Quantity increased') }}",
                    position: "topRight",
                });
            } else {
                // Extract numeric stock value for checking
                let stockText = data.stock_qty;

                // check if product has sub unit
                let has_sub_unit = (data.product.unit && data.product.unit.related_unit != null);

                // conversion value (kg=1000gm / box=12pcs etc)
                let related_by = (data.product.unit && data.product.unit.related_value) ? data.product.unit.related_value : 1;

                // parse stock quantity
                let stockQty = parseStockQty(stockText, has_sub_unit, related_by);
                let hasVariations = (data.variations && data.variations.length > 0);

                // stock check (skipped in Pre-Order edit mode)
                if (!skipStockCheck && data.product.is_service == 0 && stockQty <= 0 && !hasVariations) {
                    iziToast.error({
                        title: "{{ __('Out of Stock!') }}",
                        message: "{{ __('This product is out of stock. Please purchase more stock.') }}",
                        position: "topRight",
                    });
                    return false;
                }

                // ===== New product add =====
                let index = localData.length;
                localData.push({
                    product: data.product,
                    stock_qty: data.stock_qty,
                    variations: data.variations || [],
                    variation_code: variation_code // store variation_code
                });

                localStorage.setItem(posCartStorageKey, JSON.stringify(localData));

                // Adding a new row to DOM
                domPrepend(data, index, variation_code, skipStockCheck, item_note);

                // set quantity, subtotal etc...
                let tr = $("#tbody tr:first"); // Since it was prepended, I'm taking the first tr

                if (data.product.imei == 1 && scanned_imei) {
                    tr.find('.imei_input').val(scanned_imei);
                    tr.find('.selected_imeis_display').text(scanned_imei);
                }

                let main_qty = 1;
                let sub_qty = 0;

                if (weight !== null && weight !== '') {
                    let has_sub_unit_row = tr.find('.has_sub_unit').val() === "true";
                    let related_by_row = parseInt(tr.find('.conversion').val() || tr.find('.pos_main_qty, .main_qty').attr('data-related')) || 1000;
                    let gram = parseFloat(weight);

                    if (has_sub_unit_row && related_by_row > 0) {
                        main_qty = Math.floor(gram / related_by_row);
                        sub_qty = Math.round(gram % related_by_row);
                    } else {
                        let uName = data.product.unit ? (data.product.unit.name || '').toLowerCase() : '';
                        if (uName.includes('kg') || gram >= 100) {
                            main_qty = parseFloat((gram / 1000).toFixed(3));
                        } else {
                            main_qty = gram;
                        }
                        sub_qty = 0;
                    }
                }

                tr.find('.pos_main_qty, .main_qty').val(main_qty);
                tr.find('.pos_sub_qty, .sub_qty').val(sub_qty);

                let rate = parseFloat(tr.find(".rate").val()) || 0;
                let discount = parseFloat(tr.find(".product_discount").val()) || 0;
                let relVal = (data.product.unit && data.product.unit.related_value) ? data.product.unit.related_value : 1;
                let hasSubStr = (data.product.unit && data.product.unit.related_unit != null) ? "true" : "false";
                let subtotal = calculate_sub_total(main_qty, sub_qty, rate, relVal, hasSubStr, discount);

                tr.find(".sub_total").val(subtotal);
                tr.find(".sub_total_text").text(subtotal);

                estimatedAmount();
            }
        }

        function addOfferItemToCart(data, qty = 1, itemDiscount = 0, note = '') {
            let index = localData.length;
            localData.push({
                product: data.product,
                stock_qty: data.stock_qty,
                variations: data.variations || [],
                variation_code: null,
                item_note: note,
                discount: itemDiscount
            });
            localStorage.setItem(posCartStorageKey, JSON.stringify(localData));

            domPrepend(data, index, null, true, note);

            let tr = $("#tbody tr:first");
            tr.find('.pos_main_qty, .main_qty').val(qty);
            tr.find('.pos_sub_qty, .sub_qty').val(0);
            tr.find('.product_discount').val(parseFloat(itemDiscount || 0).toFixed(2));

            let rate = parseFloat(tr.find(".rate").val()) || 0;
            let relVal = (data.product.unit && data.product.unit.related_value) ? data.product.unit.related_value : 1;
            let hasSubStr = (data.product.unit && data.product.unit.related_unit != null) ? "true" : "false";
            let subtotal = calculate_sub_total(qty, 0, rate, relVal, hasSubStr, itemDiscount);

            tr.find(".sub_total").val(subtotal);
            tr.find(".sub_total_text").text(subtotal);

            estimatedAmount();
        }

        // Manage Addition and Removal from LocalStorage
        function pExist(pid) {
            let ldata = localStorage.getItem(posCartStorageKey) ? JSON.parse(localStorage.getItem(posCartStorageKey)) : [];
            return ldata.some(function(el) {
                return el.product.id === pid
            });
        }

        function storedata(data) {
            if (localStorage.getItem(posCartStorageKey) != null) {
                cartList = JSON.parse(localStorage.getItem(posCartStorageKey))
                cartList.push(data);
            } else {
                cartList.push(data);
            }
            localStorage.setItem(posCartStorageKey, JSON.stringify(cartList));
        }

        var weight = null;

        function parseScaleBarcode(term) {
            term = (term || '').trim();
            // Standard weighing scale barcodes are 11-13 digits:
            // e.g. 02000401500 (11 digits): 020004 = product barcode, 01500 = 1500 grams (1.5 kg)
            if (/^\d{11,13}$/.test(term)) {
                let barcode = term.substring(0, 6);
                let grams = parseFloat(term.substring(6, 11)) || 0;
                return { barcode: barcode, weight: grams };
            }
            return null;
        }

        $("#product_search_scale").autocomplete({
            source: function(req, res) {
                let term = (req.term || '').trim();
                let parsed = parseScaleBarcode(term);
                let barcode = parsed ? parsed.barcode : (term.length >= 6 ? term.substring(0, 6) : term);
                weight = parsed ? parsed.weight : (term.length >= 11 ? (parseFloat(term.substring(6, 11)) || null) : null);

                let url = "{{ route('sc-product-search') }}";
                let branchId = ($('#branch_id').val() || '{{ $activeBranchId ?? ($filterBranchId ?: auth()->user()->branch_id) }}');
                $.get(url, {
                    req: barcode,
                    branch_id: branchId
                }, (data) => {
                    res($.map(data, function(item) {
                        let weightLabel = weight ? " - " + (weight / 1000) + " kg" : "";
                        return {
                            id: item.id,
                            label: item.name + " (" + (item.barcode || barcode) + ")" + weightLabel,
                            value: item.name + " " + (item.barcode || barcode),
                            price: item.selling_price
                        }
                    }));
                });
            },
            select: function(event, ui) {
                $(this).val(ui.item.value);
                $("#search_product_id").val(ui.item.id);
                let branchId = $('#branch_id').val();
                let url = "{{ route('sc-search-product-id', 'my_id') }}".replace('my_id', ui.item.id);
                $.get(url, { branch_id: branchId }, (data) => {
                    if (data && data.product) {
                        addProductToCard(data, weight);
                    }
                });
                $(this).val('');
                return false;
            },
            response: function(event, ui) {
                if (ui.content.length == 1) {
                    ui.item = ui.content[0];
                    $(this).data('ui-autocomplete')._trigger('select', 'autocompleteselect', ui);
                    $(this).autocomplete('close');
                }
            },
            minLength: 0
        });

        // Fast Enter / Barcode Scanner event on Scale Search Input
        $(document).on('keypress', '#product_search_scale', function(e) {
            if (e.which === 13) {
                e.preventDefault();
                let term = $(this).val().trim();
                if (!term) return false;
                let parsed = parseScaleBarcode(term);
                let barcode = parsed ? parsed.barcode : (term.length >= 6 ? term.substring(0, 6) : term);
                let scaleWeight = parsed ? parsed.weight : (term.length >= 11 ? (parseFloat(term.substring(6, 11)) || null) : null);
                let branchId = $('#branch_id').val();
                let url = "{{ route('sc-product-search') }}";
                let $input = $(this);

                $.get(url, { req: barcode, branch_id: branchId }, function(data) {
                    if (data && data.length > 0) {
                        let item = data[0];
                        let detailUrl = "{{ route('sc-search-product-id', 'my_id') }}".replace('my_id', item.id);
                        $.get(detailUrl, { branch_id: branchId }, function(detailData) {
                            if (detailData && detailData.product) {
                                addProductToCard(detailData, scaleWeight);
                                $input.val('');
                            }
                        });
                    } else {
                        iziToast.error({
                            title: "{{ __('Product Not Found') }}",
                            message: "{{ __('No product found for scale barcode: ') }}" + barcode,
                            position: "topRight"
                        });
                    }
                });
                return false;
            }
        });

        var variation_code = '';
        var scanned_term = '';
        $(".product_search").autocomplete({
            source: function(req, res) {
                let rawTerm = req.term || '';
                let term = rawTerm.trim();
                if (!term) {
                    res([]);
                    return;
                }
                scanned_term = term;
                variation_code = '';

                // 🚀 Layer 1: Instant In-Memory Filter (0-1ms)
                let termLower = term.toLowerCase();
                let currentBranchId = ($('#branch_id').val() || '{{ $activeBranchId ?? ($filterBranchId ?: auth()->user()->branch_id) }}');
                let branchKey = 'pos-offline-products-b' + currentBranchId;
                let cachedProducts = [];
                try {
                    // Purge legacy unscoped cache immediately to prevent cross-merchant leakage
                    localStorage.removeItem('pos-offline-products');
                    localStorage.removeItem('pos-offline-customers');
                    cachedProducts = JSON.parse(localStorage.getItem(branchKey) || '[]');
                } catch(e) {
                    cachedProducts = [];
                }

                let localMatches = [];
                if (cachedProducts.length > 0) {
                    localMatches = cachedProducts.filter(p => {
                        let nameMatch = p.name && p.name.toLowerCase().includes(termLower);
                        let barcodeMatch = p.barcode && p.barcode.toLowerCase().includes(termLower);
                        return nameMatch || barcodeMatch;
                    });
                }

                // If local matches exist, show immediately without waiting for server network!
                if (localMatches.length > 0) {
                    let formatted = localMatches.map(p => {
                        let outOfStock = (p.stock_qty <= 0 && p.is_service == 0 && (!p.variations || p.variations.length === 0)) ? " (Out of Stock)" : "";
                        return {
                            id: p.id,
                            label: p.name + " (" + p.selling_price +
                                " {{ empty(get_setting('com_currency')) ?: get_setting('com_currency') }}) - " +
                                (p.barcode || '') + outOfStock,
                            value: p.name + " " + (p.barcode || ''),
                            price: p.selling_price,
                            stock_qty: p.stock_qty,
                            offline_data: { product: p, stock_qty: p.stock_qty, variations: p.variations || [] }
                        };
                    });
                    res(formatted);

                    // If exact single barcode match or exact name match locally, skip server network call
                    if (localMatches.length === 1 && (localMatches[0].barcode === term || (localMatches[0].name && localMatches[0].name.toLowerCase() === termLower))) {
                        return;
                    }
                }

                // 🚀 Layer 2: Fast Server Asynchronous Search (Fallback/Deep Search)
                if (!navigator.onLine) return;

                let url = "{{ route('sc-product-search') }}";
                let branchId = ($('#branch_id').val() || '{{ $activeBranchId ?? ($filterBranchId ?: auth()->user()->branch_id) }}');
                $.get(url, { req: term, branch_id: branchId }, function(data) {
                    if (data.length === 1 && data[0].matched_variation_id) {
                        variation_code = data[0].matched_variation_id;
                    }
                    if (data.length > 0) {
                        res($.map(data, function(item) {
                            if (item.is_promotion) {
                                let stockBadge = item.stock_qty <= 0 ? " (Stock Unavailable)" : " (In Stock)";
                                return {
                                    id: item.id,
                                    label: item.name + stockBadge,
                                    value: item.name,
                                    price: item.selling_price,
                                    stock_qty: item.stock_qty,
                                    is_promotion: true,
                                    promotion_id: item.promotion_id,
                                    promo_title: item.promotion_title,
                                    promo_type: item.promotion_type,
                                    promo_discount_type: item.discount_type,
                                    promo_discount_value: item.discount_value,
                                    promo_items: item.promo_items
                                };
                            }
                            let outOfStock = (item.stock_qty <= 0 && item.is_service == 0) ? " (Out of Stock)" : "";
                            return {
                                id: item.id,
                                label: item.name + " (" + item.selling_price +
                                    " {{ empty(get_setting('com_currency')) ?: get_setting('com_currency') }}) - " +
                                    item.barcode + outOfStock,
                                value: item.name + " " + item.barcode,
                                price: item.selling_price,
                                stock_qty: item.stock_qty,
                                matched_variation_id: item.matched_variation_id || null,
                                scale_weight: item.scale_weight || null
                            };
                        }));
                    }
                });
            },
            select: function(event, ui) {
                let $input = $(this);

                // Handle Promo / Combo / BOGO Selection
                if (ui.item.is_promotion) {
                    let outOfStockList = [];
                    if (!ui.item.promo_items || ui.item.promo_items.length === 0) {
                        iziToast.warning({
                            title: "{{ __('No Items') }}",
                            message: "{{ __('This offer has no items configured.') }}",
                            position: "topRight"
                        });
                        $input.val('');
                        return false;
                    }

                    $.each(ui.item.promo_items, function(idx, pItem) {
                        if (pItem.is_service == 0 && pItem.stock_qty < pItem.qty) {
                            outOfStockList.push(pItem.name + ' (Req: ' + pItem.qty + ', Avail: ' + pItem.stock_qty + ')');
                        }
                    });

                    if (outOfStockList.length > 0) {
                        iziToast.error({
                            title: "{{ __('Offer Stock Unavailable!') }}",
                            message: "{{ __('Insufficient branch stock for: ') }}" + outOfStockList.join('; '),
                            position: "topRight",
                            timeout: 6000
                        });
                        $input.val('');
                        return false;
                    }

                    let branchId = $('#branch_id').val();
                    let promoTitle = ui.item.promo_title;
                    let promoType = ui.item.promo_type;
                    let promoItems = ui.item.promo_items;
                    let bundleDiscountVal = parseFloat(ui.item.promo_discount_value) || 0;
                    let bundleDiscountType = ui.item.promo_discount_type || 'percent';

                    $.each(promoItems, function(idx, pItem) {
                        let url = "{{ route('sc-search-product-id', 'my_id') }}".replace('my_id', pItem.product_id);
                        $.get(url, { branch_id: branchId }, function(data) {
                            let note = 'Offer: ' + promoTitle;
                            let itemDiscount = 0;
                            let qty = pItem.qty || 1;

                            if (pItem.role === 'get_free') {
                                note = 'BOGO Free: ' + promoTitle;
                                let pct = pItem.discount_pct || 100;
                                let regularPrice = parseFloat(data.product.selling_price) || 0;
                                itemDiscount = (regularPrice * (pct / 100)) * qty;
                            } else if (pItem.role === 'buy') {
                                note = 'BOGO Buy: ' + promoTitle;
                            } else if (promoType === 'combo' && bundleDiscountVal > 0) {
                                note = 'Combo: ' + promoTitle;
                                let regularPrice = parseFloat(data.product.selling_price) || 0;
                                if (bundleDiscountType === 'percent') {
                                    itemDiscount = (regularPrice * (bundleDiscountVal / 100)) * qty;
                                } else {
                                    let totalItemsCount = promoItems.length || 1;
                                    itemDiscount = (bundleDiscountVal / totalItemsCount);
                                }
                            }

                            addOfferItemToCart(data, qty, itemDiscount, note);
                        });
                    });

                    $input.val('');
                    iziToast.success({
                        title: "{{ __('Offer Added!') }}",
                        message: promoTitle + " {{ __('items added to cart with offer discount applied.') }}",
                        position: "topRight"
                    });
                    return false;
                }

                $input.val(ui.item.value);
                $("#search_product_id").val(ui.item.id);

                // Use matched_variation_id from the autocomplete item if available
                if (ui.item.matched_variation_id) {
                    variation_code = ui.item.matched_variation_id;
                }

                if (!navigator.onLine && ui.item.offline_data) {
                    addProductToCard(ui.item.offline_data);
                    $input.val('');
                    return false;
                }

                let branchId = $('#branch_id').val();
                let url = "{{ route('sc-search-product-id', 'my_id') }}".replace('my_id', ui.item.id);
                $.get(url, { branch_id: branchId }, function(data) {
                    let stockText = data.stock_qty;

                    // check if product has sub unit
                    let has_sub_unit = (data.product.unit && data.product.unit.related_unit != null);

                    // conversion value (kg=1000gm / box=12pcs etc)
                    let related_by = (data.product.unit && data.product.unit.related_value) ? data.product.unit.related_value : 1;

                    // parse stock quantity
                    let stockQty = parseStockQty(stockText, has_sub_unit, related_by);
                    let hasVariations = (data.variations && data.variations.length > 0);

                    // stock check
                    if (data.product.is_service == 0 && stockQty <= 0 && !hasVariations) {
                        iziToast.error({
                            title: "{{ __('Out of Stock!') }}",
                            message: "{{ __('This product is out of stock. Please purchase more stock.') }}",
                            position: "topRight",
                        });
                        $input.val('');
                        return false;
                    }

                    // Check if the scanned term matches any of the available IMEIs of this product
                    let matchedImei = null;
                    if (data.product.imei == 1 && data.imeis && scanned_term) {
                        let cleanTerm = scanned_term.trim().toLowerCase();
                        let matched = data.imeis.find(function(i) {
                            let s = ((typeof i === 'object') ? i.serial : i).toString().trim().toLowerCase();
                            return s === cleanTerm;
                        }) || data.imeis.find(function(i) {
                            let s = ((typeof i === 'object') ? i.serial : i).toString().trim().toLowerCase();
                            return s.includes(cleanTerm);
                        });
                        if (matched) {
                            matchedImei = (typeof matched === 'object') ? matched.serial : matched;
                        }
                    }

                    // Pass the variation_code (which may be matched_variation_id from backend), scale_weight, and matchedImei
                    let itemScaleWeight = ui.item.scale_weight || null;
                    addProductToCard(data, itemScaleWeight, variation_code, matchedImei);
                });

                $input.val('');
                return false;
            },
            response: function(event, ui) {
                if (ui.content.length == 1) {
                    ui.item = ui.content[0];
                    $(this).data('ui-autocomplete')._trigger('select', 'autocompleteselect', ui);
                    $(this).autocomplete('close');
                }
            },
            minLength: 0
        });

        $(document).on('click', '.remove-btn', function() {
            let itemIndex = $(this).attr('data-value');
            localData.splice(itemIndex, 1);
            localStorage.removeItem(posCartStorageKey);
            localStorage.setItem(posCartStorageKey, JSON.stringify(localData))
            $(this).parents('tr').remove();
            estimatedAmount();
        });

        // POS Promo Code / Voucher Coupon Handlers
        $(document).on('click', '.apply-pos-coupon-btn', function(e) {
            e.preventDefault();
            let rowWrap = $(this).closest('.shwapno-ledger-box, .pos-promo-wrap');
            let code = rowWrap.find('.pos_coupon_input').val() || $('.pos_coupon_input').val();
            code = (code || '').trim().toUpperCase();

            if (!code) {
                iziToast.warning({
                    title: "{{ __('Enter Code') }}",
                    message: "{{ __('Please enter a coupon code.') }}",
                    position: "topRight"
                });
                return;
            }

            let orderAmount = parseFloat($("input[name='estimated_amount']").val()) || 0;
            if (orderAmount <= 0) {
                iziToast.warning({
                    title: "{{ __('Cart is Empty') }}",
                    message: "{{ __('Please add items to cart before applying a coupon.') }}",
                    position: "topRight"
                });
                return;
            }

            let branchId = $('#branch_id').val();
            let btn = $(this);
            btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');

            $.post("{{ route('retail.coupons.apply') }}", {
                _token: "{{ csrf_token() }}",
                code: code,
                order_amount: orderAmount,
                branch_id: branchId
            }, function(res) {
                btn.prop('disabled', false).text("{{ __('Apply') }}");
                if (res.success) {
                    $('#applied_coupon_id').val(res.coupon_id);
                    $('#applied_coupon_code').val(res.code);
                    $('.applied-coupon-text').text(res.code + ' (-৳' + parseFloat(res.discount).toFixed(2) + ')');
                    $('.applied-coupon-badge-wrap').show();
                    $('.pos_coupon_input').val('');

                    // Apply to discount inputs
                    $('.discount_amount').val(parseFloat(res.discount).toFixed(2));
                    $('.discount').val(parseFloat(res.discount).toFixed(2));

                    totalCalculate();

                    iziToast.success({
                        title: "{{ __('Coupon Applied!') }}",
                        message: res.message || ("Saved ৳" + res.discount),
                        position: "topRight"
                    });
                }
            }).fail(function(xhr) {
                btn.prop('disabled', false).text("{{ __('Apply') }}");
                let msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : "{{ __('Invalid or inapplicable coupon code.') }}";
                iziToast.error({
                    title: "{{ __('Coupon Error') }}",
                    message: msg,
                    position: "topRight"
                });
            });
        });

        $(document).on('keypress', '.pos_coupon_input', function(e) {
            if (e.which === 13) {
                e.preventDefault();
                $(this).closest('.input-group').find('.apply-pos-coupon-btn').trigger('click');
            }
        });

        $(document).on('click', '.remove-pos-coupon-btn', function() {
            $('#applied_coupon_id').val('');
            $('#applied_coupon_code').val('');
            $('.applied-coupon-badge-wrap').hide();
            $('.discount_amount').val('0');
            $('.discount').val('0');
            totalCalculate();
            iziToast.info({
                title: "{{ __('Removed') }}",
                message: "{{ __('Coupon removed.') }}",
                position: "topRight"
            });
        });

        // Plus/Minus Quantity Button Click Handlers
        $(document).on('click', '.qty-plus-btn', function(e) {
            e.preventDefault();
            let row = $(this).closest('tr');
            let inputEl = row.find('.pos_main_qty, .main_qty');
            let currentVal = parseFloat(inputEl.val()) || 0;
            let newVal = currentVal + 1;
            inputEl.val(newVal).trigger('change');
        });

        $(document).on('click', '.qty-minus-btn', function(e) {
            e.preventDefault();
            let row = $(this).closest('tr');
            let inputEl = row.find('.pos_main_qty, .main_qty');
            let has_sub_unit = row.find('.has_sub_unit').val() === 'true';
            let sub_qty = parseFloat(row.find('.pos_sub_qty, .sub_qty').val()) || 0;
            let minAllowed = (has_sub_unit && sub_qty > 0) ? 0 : 1;
            let currentVal = parseFloat(inputEl.val()) || 0;
            let newVal = currentVal - 1;
            if (newVal < minAllowed) newVal = minAllowed;
            inputEl.val(newVal).trigger('change');
        });

        // Manage Cart items
        $(document).on('click', '.product', function() {
            let $card = $(this);
            $card.addClass('pos-card-added');
            setTimeout(function() { $card.removeClass('pos-card-added'); }, 320);
            let productId = $card.attr('data-value');
            let branchId = $('#branch_id').val();
            let url = "{{ route('sc-pos-product-id', 'my_id') }}".replace('my_id', productId);
            $.get(url, { branch_id: branchId }, data => {
                try {
                    let stockText = data.stock_qty;

                    // check if product has sub unit
                    let has_sub_unit = (data.product.unit && data.product.unit.related_unit != null) ? true : false;

                    // conversion value (kg=1000gm / box=12pcs etc)
                    let related_by = (data.product.unit && data.product.unit.related_value) ? data.product.unit.related_value : 1;

                    // parse stock quantity
                    let stockQty = parseStockQty(stockText, has_sub_unit, related_by);
                    let hasVariations = (data.variations && data.variations.length > 0);

                    // stock check
                    if (data.product.is_service == 0 && stockQty <= 0 && !hasVariations) {
                        iziToast.error({
                            title: "{{ __('Out of Stock!') }}",
                            message: "{{ __('This product is out of stock. Please purchase more stock.') }} (" + stockText + ")",
                            position: "topRight",
                        });
                        return false;
                    }
                    addProductToCard(data);
                } catch (err) {
                    console.error("Click handler callback error:", err);
                    iziToast.error({
                        title: "JS Error",
                        message: "Error processing product click: " + err.message,
                        position: "topRight"
                    });
                }
            }).fail((xhr, status, error) => {
                console.error("AJAX request failed:", xhr.responseText);
                iziToast.error({
                    title: "Server Error",
                    message: "Failed to load product details: " + error,
                    position: "topRight"
                });
            }); // Load Data to cart
        });

        function clearCart() {
            localStorage.removeItem(posCartStorageKey);
            localData = [];
            window.isFullDueManual = false;
            $("#tbody").html('');
            estimatedAmount();
            if (typeof broadcastCurrentPosCart === 'function') {
                broadcastCurrentPosCart();
            }
        }

        $("#clearList").on('click', function() {
            clearCart();
        });

        function domPrepend(data = null, index = null, variation_code = null, skipStockCheck = false, item_note = null) {
            var name = data.product.name;
            var quantity_data = '';
            var variation_data = ``;
            let main_qty_val = 1; // Default to 1 for new products
            let sub_qty_val = 0;
            let quantity_readonly = data.product.imei == 1 ? 'readonly' : '';

            // Format stock_qty for display
            let displayStock = '';
            if (typeof data.stock_qty === 'object' && data.stock_qty.available_stock) {
                displayStock = data.stock_qty.available_stock;
            } else {
                displayStock = data.stock_qty;
            }

            if (data.variations && data.variations.length > 0) {
                variation_data += `<input type="text" class="has_size" data-has-size="true" hidden>
                <select name="variation_id[]" class="form-control size" required>
                <option value="">{{ __('Select Variation') }}</option>`;

                $.each(data.variations, function(idx, value) {
                    let isOutOfStock = parseFloat(value.stock) <= 0;
                    let isMatch = variation_code && (String(variation_code) === String(value.id));
                    let selected = isMatch ? "selected" : "";
                    let disableAttr = (isOutOfStock && !isMatch && !skipStockCheck) ? 'disabled' : '';
                    variation_data += `<option stock='${value.stock}' value='${value.id}' ${selected} ${disableAttr}>
                    ${value.size || ''} - ${value.color || ''} - ${value.stock}${isOutOfStock ? ' (Out of Stock)' : ''}</option>`;
                });

                variation_data += '</select>';
            } else {
                variation_data = `<input type="text" class="has_size" data-has-size="false" hidden>
                <input type="hidden" name="variation_id[]">
                `;
            }

            let imei_data = '';
            if (data.product.imei == 1) {
                imei_data = `
                    <button type="button" class="btn btn-sm btn-info select_imei_btn" 
                        data-product-id="${data.product.id}">
                        {{ __('Select IMEI(s)') }}
                    </button>
                    <div class="selected_imeis_display mt-1" style="font-size: 11px; color: #555;"></div>
                    <input type="hidden" name="imei[]" class="imei_input" required>
                `;
            } else {
                imei_data = `<input type="hidden" name="imei[]" value="">`;
            }

            let warranty_data = '';
            if (env_warranty == 'yes') {
                let w_val = data.warranty_value || data.product.warranty_value || '';
                let w_unit = data.warranty_unit || data.product.warranty_unit || 'Month';
                let w_text = w_val ? `${w_val} ${w_unit}` : '<span class="text-muted">-</span>';
                warranty_data = `
                    <div class="d-flex align-items-center justify-content-center" style="min-width: 100px;">
                        <span class="badge badge-info px-2 py-1 font-weight-bold warranty-display-badge" style="font-size: 13px;">${w_text}</span>
                        <input type="hidden" name="warranty_value[]" class="warranty_value_input" value="${w_val}">
                        <input type="hidden" name="warranty_unit[]" class="warranty_unit_input" value="${w_unit}">
                    </div>
                `;
            } else {
                warranty_data = `
                    <input type="hidden" name="warranty_value[]" value="">
                    <input type="hidden" name="warranty_unit[]" value="">
                `;
            }

            if (data.product.is_service == 0) {
                if (typeof weight !== "undefined" && weight !== null && weight !== "" && !isNaN(weight)) {
                    let gram = parseInt(weight, 10); // Always comes in grams
                    if (data.product.unit && data.product.unit.related_unit != null) {
                        let related_by = parseInt(data.product.unit.related_value) || 1000;
                        main_qty_val = Math.floor(gram / related_by);
                        sub_qty_val = Math.round(gram % related_by);
                    } else {
                        let uName = data.product.unit ? (data.product.unit.name || '').toLowerCase() : '';
                        if (uName.includes('kg') || gram >= 100) {
                            main_qty_val = parseFloat((gram / 1000).toFixed(3));
                        } else {
                            main_qty_val = gram;
                        }
                        sub_qty_val = 0;
                    }
                }
            }

            let initialSubtotal = calculate_sub_total(
                main_qty_val,
                sub_qty_val,
                data.product.selling_price || 0,
                (data.product.unit && data.product.unit.related_value) ? data.product.unit.related_value : 1,
                (data.product.unit && data.product.unit.related_unit != null) ? "true" : "false"
            );

            if (data.product.is_service == 0) {
                if (!data.product.unit || data.product.unit.related_unit == null) {
                    let uName = data.product.unit ? (data.product.unit.name || 'pcs') : 'pcs';
                    let relVal = (data.product.unit && data.product.unit.related_value) ? data.product.unit.related_value : 1;
                    quantity_data = `
                        <input type="hidden" class="has_sub_unit" value="false">
                        <div class="input-group input-group-sm flex-nowrap pos-compact-qty-group">
                            <div class="input-group-prepend">
                                <button type="button" class="btn btn-sm btn-outline-secondary qty-minus-btn" ${data.product.imei == 1 ? 'disabled' : ''}>
                                    <i class="fa fa-minus"></i>
                                </button>
                            </div>
                            <input type="number" step="any"
                                class="form-control pos_main_qty main_qty quantity-input" 
                                name="main_qty[]"
                                data-related="${relVal}" 
                                data-stock="${displayStock}" ${quantity_readonly}
                                value="${main_qty_val}" min="1" placeholder="Qty" />
                            <div class="input-group-append">
                                <button type="button" class="btn btn-sm btn-outline-secondary qty-plus-btn" ${data.product.imei == 1 ? 'disabled' : ''}>
                                    <i class="fa fa-plus"></i>
                                </button>
                                <span class="input-group-text pos-unit-tag" title="${uName}">${uName}</span>
                            </div>
                        </div>
                        <input type="hidden" class="sub_qty pos_sub_qty" name="sub_qty[]" value="0">
                    `;
                } else {
                    let mainUnitName = data.product.unit ? (data.product.unit.name || 'kg') : 'kg';
                    let subUnitName = (data.product.unit && data.product.unit.related_unit) ? (data.product.unit.related_unit.name || 'gm') : 'gm';
                    let relVal = (data.product.unit && data.product.unit.related_value) ? data.product.unit.related_value : 1000;

                    quantity_data = `
                        <input type="hidden" class="has_sub_unit" value="true">
                        <input type="hidden" class="conversion" value="${relVal}">
                        <div class="d-flex align-items-center" style="gap: 3px; min-width: 155px;">
                            <!-- Main Unit -->
                            <div class="input-group input-group-sm flex-nowrap pos-compact-qty-group" style="flex: 1.15;">
                                <div class="input-group-prepend">
                                    <button type="button" class="btn btn-sm btn-outline-secondary qty-minus-btn" ${data.product.imei == 1 ? 'disabled' : ''}>
                                        <i class="fa fa-minus"></i>
                                    </button>
                                </div>
                                <input type="number" step="any"
                                    class="form-control pos_main_qty main_qty quantity-input" 
                                    name="main_qty[]"
                                    data-related="${relVal}" 
                                    data-stock="${displayStock}" ${quantity_readonly}
                                    value="${main_qty_val}" min="0" placeholder="${mainUnitName}" />
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-sm btn-outline-secondary qty-plus-btn" ${data.product.imei == 1 ? 'disabled' : ''}>
                                        <i class="fa fa-plus"></i>
                                    </button>
                                    <span class="input-group-text pos-unit-tag">${mainUnitName}</span>
                                </div>
                            </div>
                            <!-- Sub Unit -->
                            <div class="input-group input-group-sm flex-nowrap pos-compact-qty-group" style="flex: 0.85;">
                                <input type="number" step="any"
                                    class="form-control pos_sub_qty sub_qty" 
                                    name="sub_qty[]"
                                    data-related="${relVal}" 
                                    value="${sub_qty_val}" min="0" max="${relVal - 1}" placeholder="${subUnitName}" />
                                <div class="input-group-append">
                                    <span class="input-group-text pos-unit-tag">${subUnitName}</span>
                                </div>
                            </div>
                        </div>
                    `;
                }
            } else {
                quantity_data = `
                    <input type="hidden" class="has_sub_unit" value="false">
                    <div class="input-group input-group-sm flex-nowrap pos-compact-qty-group">
                        <div class="input-group-prepend">
                            <button type="button" class="btn btn-sm btn-outline-secondary qty-minus-btn" ${data.product.imei == 1 ? 'disabled' : ''}>
                                <i class="fa fa-minus"></i>
                            </button>
                        </div>
                        <input type="number" step="any"
                            class="form-control pos_main_qty main_qty quantity-input" 
                            name="main_qty[]"
                            data-related="1" 
                            value="${main_qty_val}" min="1" placeholder="Qty" />
                        <div class="input-group-append">
                            <button type="button" class="btn btn-sm btn-outline-secondary qty-plus-btn" ${data.product.imei == 1 ? 'disabled' : ''}>
                                <i class="fa fa-plus"></i>
                            </button>
                            <span class="input-group-text pos-unit-tag">svc</span>
                        </div>
                    </div>
                    <input type="hidden" class="sub_qty pos_sub_qty" name="sub_qty[]" value="0">
                `;
            }

            let dom = `
                    <tr id="tbody_tr" class="item-row" data-is-service="${data.product.is_service || 0}" data-product-id="${data.product.id}">
                        <td class="table_data_style_left text-left pos-cart-item-cell">
                            <div class="pos-cart-item-title-wrap">
                                <span class="font-weight-bold pos-cart-item-title" title="${data.product.name.replace(/"/g, '&quot;')}">${data.product.name}</span>
                            </div>
                            <div class="pos-cart-item-subline">
                                ${data.product.is_service == 0 ? `<small class="stock-info-label text-muted">Stk: ${displayStock || '0'}</small>` : `<small class="text-info font-weight-bold">Svc</small>`}
                                <span class="offer-tag-container">
                                    ${(item_note && item_note.trim() !== '') ? `<span class="badge badge-warning text-dark font-weight-bold ml-1" style="font-size: 9px; background: #fef3c7; border: 1px solid #fcd34d;">🎁 ${item_note}</span>` : ''}
                                </span>
                                <span class="product-description-container">
                                    <span class="product-desc-text text-muted" style="font-size: 10px; max-width: 110px; display: inline-block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; vertical-align: middle;">${data.product.description || ''}</span>
                                </span>
                            </div>
                            ${variation_data ? `<div class="mt-1">${variation_data}</div>` : ''}
                            <input type="hidden" class="name" 
                                value="${name.replace(/[&\/\\#,+()$~%.'":*?<>{}]/g, '')}" name="name[]" />
                            <input type="hidden" value="${data.product.id}" name="product_id[]" />
                            <input type="hidden" class="offer-details-input" name="new_details[]" value="${item_note || ''}" />
                        </td>
                        <td class="pos-cart-rate-cell">
                            <div class="pos-rate-flex-wrap d-flex align-items-center" style="gap: 3px;">
                                <input type="text" 
                                    class="form-control rate flex-grow-1" 
                                    name="rate[]" value="${data.product.selling_price || 0}" placeholder="Rate" />
                                <a href="javascript:void(0)" class="edit-description-btn flex-shrink-0" data-id="${data.product.id}" data-name="${data.product.name.replace(/"/g, '&quot;')}" title="{{ __('Edit Note/Desc') }}" style="cursor: pointer; color: #0284c7; padding: 1px 2px; line-height: 1;">
                                    <i class="fa fa-edit" style="font-size: 11px;"></i>
                                </a>
                            </div>
                            @if (env('SHOW_COST_RATE_IN_POS') == 'yes')
                                <div class="text-danger font-weight-bold text-center cost-rate-label" style="font-size: 9.5px; line-height: 1.1; margin-top: 2px;">
                                    C: ${parseFloat(data.product.purchase_price || 0).toFixed(0)}
                                </div>
                            @endif
                        </td>
                        @if (env('APP_IMEI') == 'yes')
                            <td style="min-width: 120px;">
                                ${imei_data}
                            </td>
                        @endif
                        @if (env('APP_WARRANTY') == 'yes')
                            <td style="min-width: 110px;">
                                ${warranty_data}
                            </td>
                        @endif
                        <td class="pos-cart-qty-cell">
                            ${quantity_data}
                        </td>
                        <td class="pos-cart-disc-cell">
                            <input type="text" style="width: 100%;" 
                                class="form-control product_discount" 
                                name="product_discount[]" value="0" placeholder="0" />
                        </td>
                        <td class="pos-cart-total-cell">
                            <input type="text" style="width: 100%;" readonly 
                                name="sub_total[]" class="form-control sub_total" 
                                value="${initialSubtotal}"/>
                        </td>
                        <td class="table_data_style_right pos-cart-act-cell">
                            <a href="#" class="remove-btn item-index text-danger" data-value="${index}" title="{{ __('Remove') }}">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    `;

            $("#tbody").prepend(dom);
        }

        function parseStockText(stockText, has_sub_unit, related_by = 1) {

            if (!stockText) return 0;

            // PC / Piece product
            if (!has_sub_unit || has_sub_unit === "false") {
                return parseFloat(stockText) || 0;
            }

            // API object response
            if (typeof stockText === 'object' && stockText.available_stock !== undefined) {
                return parseFloat(stockText.available_stock) || 0;
            }

            // If string like "2 unit 5 sub"
            if (typeof stockText === 'string') {

                let numbers = stockText.match(/\d+(\.\d+)?/g);

                let main = numbers && numbers[0] ? parseFloat(numbers[0]) : 0;
                let sub = numbers && numbers[1] ? parseFloat(numbers[1]) : 0;

                return main + (sub / related_by);
            }

            return parseFloat(stockText) || 0;
        }

        // $(document).on('keyup change', '.quantity-input', function(e) {
        //     let row = $(this).closest('tr');

        //     let input = $(this).val();
        //     let related_by = parseInt($(this).attr('data-related')) || 1;
        //     let has_sub_unit = row.find('.has_sub_unit').val();
        //     let stockText = $(this).attr('data-stock');

        //     // parse stock
        //     let stock_qty = parseStockText(stockText, has_sub_unit, related_by);
        //     let stock = stock_qty * related_by;

        //     // parse input quantity
        //     let quantities = parseQuantityInput(input, related_by);
        //     let total_quantity = to_sub_unit(
        //         quantities.main_qty,
        //         quantities.sub_qty,
        //         related_by,
        //         has_sub_unit
        //     );

        //     if (stock < total_quantity) {
        //         iziToast.warning({
        //             title: "Not Enough Stock.",
        //             position: "topRight",
        //         });

        //         // Set input to max available stock
        //         let converted = convert_to_main_and_sub(stock, has_sub_unit, related_by);
        //         quantities.main_qty = converted.main_qty;
        //         quantities.sub_qty = converted.sub_qty;

        //         $(this).val(
        //             quantities.main_qty +
        //             (quantities.sub_qty > 0 ?
        //                 '.' + quantities.sub_qty.toString().padStart(3, '0').substring(0, 3) :
        //                 '')
        //         );
        //     }

        //     // Update hidden inputs
        //     row.find('.main_qty').val(quantities.main_qty);
        //     row.find('.sub_qty').val(quantities.sub_qty);

        //     // Call handle_change to recalc subtotal
        //     handle_change($(this));
        // });
        $(document).on('keyup change input', '.pos_main_qty, .pos_sub_qty, .main_qty, .sub_qty, .quantity-input', function(e) {
            let row = $(this).closest('tr');
            let isService = row.attr('data-is-service') === '1' || row.data('is-service') == 1;

            let mainInput = row.find('.pos_main_qty, .main_qty');
            let subInput = row.find('.pos_sub_qty, .sub_qty');

            let main_val = parseFloat(mainInput.val()) || 0;
            let sub_val = parseFloat(subInput.val()) || 0;
            let has_sub_unit = row.find('.has_sub_unit').val() === 'true';
            let related_by = parseFloat(row.find('.conversion').val() || mainInput.attr('data-related')) || 1;

            if (main_val < 0) { main_val = 0; mainInput.val(0); }
            if (sub_val < 0) { sub_val = 0; subInput.val(0); }

            // Prevent subunit decimals or multiple dots if whole numbers expected
            if (isService) {
                let cleaned = String(mainInput.val()).replace(/[^0-9]/g, '');
                if (cleaned !== mainInput.val()) mainInput.val(cleaned);
                main_val = parseFloat(cleaned) || 0;
                sub_val = 0;
            } else if (has_sub_unit && related_by > 1 && sub_val >= related_by) {
                // Auto roll over sub unit into main unit if >= related_by (e.g. 1000 gm -> +1 kg)
                let extra = Math.floor(sub_val / related_by);
                main_val += extra;
                sub_val = sub_val % related_by;
                mainInput.val(main_val);
                subInput.val(sub_val);
            }

            if (!isService) {
                let variation_select = row.find('select[name="variation_id[]"]');
                let stock = 0;

                if (variation_select.length > 0) {
                    let selectedOption = variation_select.find('option:selected');
                    let variationStock = parseFloat(selectedOption.attr('stock')) || 0;
                    stock = has_sub_unit ? variationStock * related_by : variationStock;
                } else {
                    let stockText = mainInput.attr('data-stock');
                    let stock_qty = parseStockText(stockText, has_sub_unit ? 'true' : 'false', related_by);
                    stock = stock_qty * related_by;
                }

                let total_requested_sub = to_sub_unit(main_val, sub_val, related_by, has_sub_unit ? 'true' : 'false');

                if (stock < total_requested_sub) {
                    let availDisplay = has_sub_unit ? (stock / related_by).toFixed(3) : stock;
                    mainInput.css('border', '2px solid red');
                    row.find('.stock-info-label').removeClass('text-muted').addClass('text-danger').css('font-weight', '600')
                        .html('⚠ Not enough! Stock: ' + (mainInput.attr('data-stock') || availDisplay));

                    let converted = convert_to_main_and_sub(stock, has_sub_unit ? 'true' : 'false', related_by);
                    main_val = converted.main_qty;
                    sub_val = converted.sub_qty;
                    mainInput.val(main_val);
                    subInput.val(sub_val);

                    if (typeof iziToast !== 'undefined') {
                        iziToast.error({
                            title: "{{ __('Not Enough Stock!') }}",
                            message: "Available: " + (mainInput.attr('data-stock') || availDisplay),
                            position: "topRight",
                        });
                    }
                } else {
                    mainInput.css('border', '');
                    row.find('.stock-info-label').removeClass('text-danger').addClass('text-muted').css('font-weight', 'normal')
                        .html('📦 Stock: ' + (mainInput.attr('data-stock') || '0'));
                }
            }

            let price = parseFloat(row.find('.rate').val()) || 0;
            let discount = row.find('.product_discount').val() || '0';
            let subTotal = calculate_sub_total(main_val, sub_val, price, related_by, has_sub_unit ? 'true' : 'false', discount);

            row.find('.sub_total').val(subTotal);
            estimatedAmount();
        });

        // ========================================
        // ✅ Live Variation Select Change Handler (Strict Stock Check)
        // ========================================
        $(document).on('change', 'select[name="variation_id[]"]', function() {
            let row = $(this).closest('tr');
            let selectedOption = $(this).find('option:selected');
            let variationStock = parseFloat(selectedOption.attr('stock'));
            let stockLabel = row.find('.stock-info-label');
            let qtyInput = row.find('.quantity-input');

            if (isNaN(variationStock)) {
                return;
            }

            let isImeiProduct = row.find('.select_imei_btn').length > 0;

            if (variationStock <= 0 && !isImeiProduct) {
                $(this).css('border', '2px solid red');
                stockLabel.removeClass('text-muted').addClass('text-danger').css('font-weight', '600')
                    .html('⚠ Stock Out! Available: 0');
                qtyInput.val(0).css('border', '2px solid red');
                row.find('.main_qty').val(0);
                row.find('.sub_qty').val(0);
                handle_change(qtyInput);
                iziToast.error({
                    title: "{{ __('Stock Out!') }}",
                    message: "{{ __('Selected variation is out of stock.') }}",
                    position: "topRight"
                });
            } else {
                $(this).css('border', '');
                qtyInput.attr('data-stock', variationStock);
                stockLabel.removeClass('text-danger').addClass('text-muted').css('font-weight', 'normal')
                    .html('📦 Stock: ' + variationStock);
                // Trigger quantity input re-validation if not 0
                if (parseFloat(qtyInput.val()) > 0) {
                    qtyInput.trigger('input');
                }
            }
        });

        // ========================================
        // ✅ Invoice Form Submit Strict Stock Validation
        // ========================================
        $(document).on('submit', '#sc_invoice_form, form[action*="invoice"]', function(e) {
            let hasError = false;
            let errorMsg = '';

            $("#tbody tr").each(function() {
                let row = $(this);
                let isService = row.attr('data-is-service') === '1' || row.data('is-service') == 1;
                if (isService) return;

                let name = row.find('.name').val() || 'Product';
                let varSelect = row.find('select[name="variation_id[]"]');
                
                if (varSelect.length > 0) {
                    let varId = varSelect.val();
                    let selectedOpt = varSelect.find('option:selected');
                    
                    if (!varId) {
                        hasError = true;
                        errorMsg = "{{ __('Please select a variation for product:') }} " + name;
                        varSelect.css('border', '2px solid red').focus();
                        return false;
                    }
                    
                    let varStock = parseFloat(selectedOpt.attr('stock')) || 0;
                    let mainQty = parseFloat(row.find('.main_qty').val()) || 0;
                    let subQty = parseFloat(row.find('.sub_qty').val()) || 0;
                    let reqQty = mainQty + subQty;
                    
                    if (varStock <= 0 || reqQty > varStock) {
                        hasError = true;
                        errorMsg = "{{ __('Stock Out Error: Selected variation for ') }}" + name + " {{ __('is out of stock!') }} (" + "{{ __('Available: ') }}" + varStock + ")";
                        varSelect.css('border', '2px solid red');
                        row.find('.quantity-input').css('border', '2px solid red').focus();
                        return false;
                    }
                } else {
                    let qtyInput = row.find('.quantity-input');
                    let has_sub_unit = row.find('.has_sub_unit').val() === 'true' || parseFloat(qtyInput.attr('data-related')) > 1;
                    let related_by = parseFloat(qtyInput.attr('data-related')) || 1;
                    let stockText = qtyInput.attr('data-stock');
                    
                    let stockQtyInMain = parseStockQty(stockText, has_sub_unit, related_by);
                    let mainQty = parseFloat(row.find('.main_qty').val()) || 0;
                    let subQty = parseFloat(row.find('.sub_qty').val()) || 0;
                    let reqQtyInMain = (has_sub_unit && related_by > 0) ? (mainQty + (subQty / related_by)) : (mainQty + subQty);
                    
                    if (stockQtyInMain <= 0 || reqQtyInMain > (stockQtyInMain + 0.0001)) {
                        hasError = true;
                        errorMsg = "{{ __('Stock Out Error: Product ') }}" + name + " {{ __('is out of stock!') }} (" + "{{ __('Available: ') }}" + (stockText || stockQtyInMain) + ")";
                        qtyInput.css('border', '2px solid red').focus();
                        return false;
                    }
                }
            });

            if (hasError) {
                e.preventDefault();
                e.stopPropagation();
                iziToast.error({
                    title: "{{ __('Out of Stock!') }}",
                    message: errorMsg,
                    position: "topRight"
                });
                return false;
            }
        });

        // ========================================
        // ✅ Numeric-only validation for all monetary/numeric fields
        // ========================================
        $(document).on('input keyup', '.rate, .product_discount, .discount_amount, .vat, .delivery_charge, .pay_amount', function() {
            let rawVal = $(this).val();
            // Allow only numbers, dot, and % (for discount percentage)
            let cleaned = rawVal.replace(/[^0-9.%]/g, '');
            // Prevent multiple dots
            let parts = cleaned.split('.');
            if (parts.length > 2) {
                cleaned = parts[0] + '.' + parts.slice(1).join('');
            }
            if (cleaned !== rawVal) {
                $(this).val(cleaned);
                $(this).css('border', '2px solid red');
                // Show inline error
                let parentCol = $(this).closest('.checkout-col, td');
                parentCol.find('.numeric-error-msg').remove();
                parentCol.append('<small class="numeric-error-msg text-danger d-block" style="font-size:10px; font-weight:600;">⚠ Numbers only!</small>');
            } else {
                $(this).css('border', '');
                let parentCol = $(this).closest('.checkout-col, td');
                parentCol.find('.numeric-error-msg').remove();
            }
        });

        // function handle_change(obj) {
        //     let row = obj.closest('tr');

        //     let main_val = parseInt(empty_field_check(row.find('.main_qty').val())) || 0;
        //     let sub_val = parseInt(empty_field_check(row.find('.sub_qty').val())) || 0;

        //     let related_by = parseInt(row.find('.quantity-input').attr('data-related')) || 1;
        //     let has_sub_unit = row.find('.has_sub_unit').val();

        //     // stock calculate
        //     let stockText = row.find('.quantity-input').attr('data-stock');
        //     let stock_qty = parseStockText(stockText, has_sub_unit, related_by);
        //     let stock = stock_qty * related_by;

        //     let converted_sub = to_sub_unit(main_val, sub_val, related_by, has_sub_unit);

        //     if (stock < converted_sub) {
        //         iziToast.warning({
        //             title: "Not Enough Stock.",
        //             position: "topRight",
        //         });

        //         // Set max available qty
        //         let converted = convert_to_main_and_sub(stock, has_sub_unit, related_by);
        //         main_val = converted.main_qty;
        //         sub_val = converted.sub_qty;
        //         row.find('.main_qty').val(main_val);
        //         row.find('.sub_qty').val(sub_val);
        //     }

        //     let price = parseFloat(row.find('.rate').val()) || 0;
        //     let subTotal = calculate_sub_total(main_val, sub_val, price, related_by, has_sub_unit);

        //     row.find('.sub_total').val(subTotal);

        //     // Recalculate total amount
        //     estimatedAmount();
        // }

        function handle_change(obj) {
            let row = obj.closest('tr');

            let mainInput = row.find('.pos_main_qty, .main_qty');
            let subInput = row.find('.pos_sub_qty, .sub_qty');

            let main_val = parseFloat(empty_field_check(mainInput.val())) || 0;
            let sub_val = parseFloat(empty_field_check(subInput.val())) || 0;

            let related_by = parseFloat(row.find('.conversion').val() || mainInput.attr('data-related')) || 1;
            let has_sub_unit = row.find('.has_sub_unit').val();

            let isService = parseInt(row.attr('data-is-service')) || 0;

            if (isService !== 1) {
                // ✅ Check if variation exists
                let variation_select = row.find('select[name="variation_id[]"]');
                let stock = 0;

                if (variation_select.length > 0) {
                    // Get stock from selected variation
                    let selectedOption = variation_select.find('option:selected');
                    let variationStock = parseFloat(selectedOption.attr('stock')) || 0;

                    // Convert to smallest unit if sub-unit exists
                    stock = has_sub_unit === "true" ? variationStock * related_by : variationStock;
                } else {
                    // Fallback: use product stock
                    let stockText = mainInput.attr('data-stock');
                    let stock_qty = parseStockText(stockText, has_sub_unit, related_by);
                    stock = stock_qty * related_by;
                }

                let converted_sub = to_sub_unit(main_val, sub_val, related_by, has_sub_unit);

                if (stock < converted_sub) {
                    iziToast.error({
                        title: "{{ __('Not Enough Stock for selected variation.') }}",
                        position: "topRight",
                    });

                    // Set max available qty
                    let converted = convert_to_main_and_sub(stock, has_sub_unit, related_by);
                    main_val = converted.main_qty;
                    sub_val = converted.sub_qty;
                    mainInput.val(main_val);
                    subInput.val(sub_val);
                }
            }

            let price = parseFloat(row.find('.rate').val()) || 0;
            let discount = row.find('.product_discount').val() || '0';
            let subTotal = calculate_sub_total(main_val, sub_val, price, related_by, has_sub_unit, discount);

            row.find('.sub_total').val(subTotal);

            // Recalculate total amount
            estimatedAmount();
        }
        // Qty increase
        $(document).on("click", ".btn-increase", function() {
            let input = $(this).closest(".input-group").find(".main_qty");
            let val = parseFloat(input.val()) || 0;
            input.val(val + 1).trigger("change");
        });

        // Qty decrease
        $(document).on("click", ".btn-decrease", function() {
            let input = $(this).closest(".input-group").find(".main_qty");
            let val = parseFloat(input.val()) || 0;
            if (val > 1) {
                input.val(val - 1).trigger("change");
            } else if (val === 1) {
                // If it's the last item, ask if they want to remove it
                if (confirm("Remove this item from cart?")) {
                    $(this).closest('tr').find('.remove-btn').trigger('click');
                }
            }
        });

        // rate change
        $(document).on('keyup change', '.rate', function(e) {
            handle_change($(this));
            return;
        });
        // rate change
        $(document).on('keyup change', '.main_qty', function(e) {
            handle_change($(this));
            return;
        });

        $(document).on('keyup change', '.product_discount', function(e) {
            let discount = $(this).val();
            let row = $(this).closest('tr');
            let main_qty = parseFloat(row.find('.main_qty').val()) || 0;
            let sub_qty = parseFloat(row.find('.sub_qty').val()) || 0;
            let unit_price = parseFloat(row.find('.rate').val()) || 0;
            let related_by = parseInt(row.find('.quantity-input').attr('data-related')) || 1;
            let has_sub_unit = row.find('.has_sub_unit').val();

            let sub_total = calculate_sub_total(main_qty, sub_qty, unit_price, related_by, has_sub_unit, discount);
            row.find('.sub_total').val(sub_total);
            estimatedAmount();
        });

        //estimatedAmount function
        function estimatedAmount() {
            var sum = 0;

            $(".sub_total").each(function() {
                if ($(this).is('input')) {
                    var value = $(this).val();
                    if (value !== undefined && !isNaN(value) && value.length != 0) {
                        sum += parseFloat(value);
                    }
                }
            });
            $("input[name='estimated_amount']").val(sum);
            totalCalculate();
        }

        // Other Calculations - discount
        $(document).on(
            "keyup change",
            "input[name='discount_amount']",
            function() {
                let val = $(this).val();
                $("input[name='discount_amount']").not(this).val(val);
                totalCalculate();
            }
        );

        $(document).on(
            "keyup change",
            "input[name='vat']",
            function() {
                let val = $(this).val();
                $("input[name='vat']").not(this).val(val);
                totalCalculate();
            }
        );

        $(document).on(
            "keyup change",
            "input[name='pay_point']",
            function() {
                totalCalculate();
            }
        );

        $(document).on(
            "keyup change",
            "input[name='delivery_charge']",
            function() {
                totalCalculate();
            });

        function totalCalculate() {
            // Calculate total quantity (sum of all item quantities in the cart)
            let totalQty = 0;
            $("#tbody tr.item-row").each(function() {
                let row = $(this);
                let qtyInput = row.find('.quantity-input');
                let qtyVal = 0;
                if (qtyInput.length > 0) {
                    qtyVal = parseFloat(qtyInput.val()) || 0;
                } else {
                    qtyVal = parseFloat(row.find('.main_qty').val()) || 0;
                }
                totalQty += qtyVal;
            });
            let displayQty = Number.isInteger(totalQty) ? totalQty : parseFloat(totalQty.toFixed(3));
            $(".total_item").text(displayQty);

            let discount = $(".discount_amount").val();
            let estimated_amount = parseFloat(
                $("input[name='estimated_amount']").val()
            );
            discount = empty_field_check(discount);

            let delivery_amount = parseFloat(
                $("input[name='delivery_charge']").val()
            );

            let discountAmount = 0;
            if ((typeof discount === 'string' || discount instanceof String) && discount.includes("%")) {
                let removed_percent_discount = discount.replace('%', '');
                discount = parseFloat(removed_percent_discount);
                if (discount > 100) {
                    discount = 100;
                    $(".discount_amount").val('100%');
                    iziToast.warning({
                        title: "Discount cannot exceed 100%",
                        position: "topRight",
                    });
                }
                discountAmount = Math.round($(".estimated_amount").val() * (discount / 100));
            } else {
                discountAmount = parseFloat(discount) || 0;
            }

            // Cap discount: cannot exceed the gross total amount
            if (estimated_amount > 0 && discountAmount > estimated_amount) {
                discountAmount = estimated_amount;
                $(".discount_amount").val(estimated_amount.toFixed(2));
                iziToast.warning({
                    title: "Discount cannot exceed the total amount (" + estimated_amount.toFixed(2) + ")",
                    position: "topRight",
                });
            }

            let vat_input = $(".vat").val();
            vat_input = empty_field_check(vat_input);
            let vatAmount = 0;
            if ((typeof vat_input === 'string' || vat_input instanceof String) && vat_input.includes("%")) {
                let removed_percent_vat = vat_input.replace('%', '');
                vat_input = parseFloat(removed_percent_vat);
                vatAmount = Math.round($(".estimated_amount").val() * (vat_input / 100));
            } else {
                vatAmount = parseFloat(vat_input) || 0;
            }

            let total_amount = estimated_amount - discountAmount + vatAmount + delivery_amount;
            $("#grand_total").text(total_amount.toFixed(2));
            $(".sub_total").text(estimated_amount.toFixed(2));
            $(".discount_amount_display").text(discountAmount.toFixed(2));
            $(".discount").val(discountAmount.toFixed(2));
            $(".vat_amount_display").text(vatAmount.toFixed(2));
            $(".vat_amount").val(vatAmount.toFixed(2));
            $(".payable_amount").text(total_amount.toFixed(2));
            $("#payable_amount").val(total_amount.toFixed(2));
            $(".delivery_charge").text(delivery_amount.toFixed(2));
            $("#delivery_charge").val(delivery_amount.toFixed(2));

            // Update COD amount field if online sale is checked
            if ($('.online-sale-toggle-chk').is(':checked')) {
                $('.cod-amount-input').val(total_amount.toFixed(2));
            }

            // Direct Paid Amount: By default, automatically populate pay_amount with the net payable amount
            if (!window.isFullDueManual && !$('#is_installment').is(':checked')) {
                let payPoint = parseFloat($('.pay_point').val()) || 0;
                let pointTkValue = Math.min(total_amount, payPoint * (window.loyaltyPointRate || 0.75));
                let needed = total_amount - pointTkValue;
                let finalNeeded = needed > 0 ? needed : 0;
                $('.pay_amount').val(finalNeeded > 0 ? finalNeeded.toFixed(2) : (total_amount > 0 ? total_amount.toFixed(2) : '0.00'));
            }

            if (typeof updateInlineAmounts === 'function') {
                updateInlineAmounts();
            }
            if ($('#is_installment').is(':checked')) {
                if (typeof calculateInstallments === 'function') {
                    calculateInstallments();
                }
            }
            if (typeof updateMobileCartCounters === 'function') {
                updateMobileCartCounters();
            }
        }

        // ===================order modal===================
        //payment_modal_btn
        $("#payment_modal_btn").on("click", function() {
            //date
            var date = $("#date").val();
            var variation = $("#variation_id").val();
            if (date == '') {
                //Unknown Customer Can't to Create a Due
                iziToast.warning({
                    title: "Please select a date.",
                    position: "topRight",
                });
                return false;
            }
            if (variation == '') {
                //Unknown Customer Can't to Create a Due
                iziToast.warning({
                    title: "Please select a product variation.",
                    position: "topRight",
                });
                return false;
            }
            //customer_id
            var customer_id = $("#customer_id").val();
            if (customer_id == '') {
                //Unknown Customer Can't to Create a Due
                iziToast.warning({
                    title: "Please select a customer.",
                    position: "topRight",
                });
                return false;
            }
            //order_modal_obj
            if ($.trim($('.name').val()) == '') {
                iziToast.warning({
                    title: "Please select at least one product",
                    position: "topRight",
                });
                return false;
            }
            // count of tr in cart_list table
            var count = $("#tbody").find("tr#tbody_tr").length;
            $(".total_item").text(count);
            //get customer name from id="customer_id"
            var customer_name = $("#customer_id").find("option:selected").text();
            $("#payment_modal").find("#customer_name").text(customer_name);
            var customer_id = $("#customer_id").val();
            $("#payment_modal").find("input[name=customer_id]").val(customer_id);
            //show payment_modal
            $("#payment_modal").modal("show");
        });


        //id="checkout"
        $(document).on("click", "#checkout, .btn-checkout", function() {
            if (isQuotationCreateMode) {
                if ($("#tbody tr").length === 0) {
                    iziToast.warning({
                        title: "{{ __('Please add at least one product to create a quotation.') }}",
                        position: "topRight",
                    });
                    return false;
                }
                localStorage.removeItem(posCartStorageKey);
                if (typeof localData !== 'undefined') {
                    localData = [];
                }
                return true;
            }
            if (!navigator.onLine) {
                saveOfflineInvoice();
                return false;
            }
            var customer_id = $("#customer_id").val();
            var payable_amount = $("#payable_amount").val();
            var pay_amount = $(".pay_amount").val();
            var paid_amount = $("#paid_amount").val();
            var due_amount = $("#due_amount").val();
            // if (parseFloat(pay_amount) > parseFloat(payable_amount)) {
            //     iziToast.warning({
            //         title: "Sorry Over Payment Not Allowed.",
            //         position: "topRight",
            //     });
            //     return false;
            // }
            if (parseFloat(pay_amount) < 0) {
                iziToast.warning({
                    title: "Sorry Below Payment Not Allowed.",
                    position: "topRight",
                });
                return false;
            }
            if (paid_amount == 0.00 && due_amount == 0.00) {
                iziToast.warning({
                    title: "Please Enter Pay Amount.",
                    position: "topRight",
                });
                return false;
            }
            if (customer_id == 1 && due_amount != 0.00) {
                iziToast.warning({
                    title: "Unknown Customer Can't to Create a Due",
                    position: "topRight",
                });
                return false;
            }

            let imei_error = false;
            $("#tbody tr").each(function() {
                let row = $(this);
                let imeiInput = row.find('.imei_input');
                if (!imeiInput.length || !imeiInput.prop('required')) return;

                let imeiValue = (imeiInput.val() || '').trim();
                if (!imeiValue) {
                    imei_error = true;
                    return false;
                }

                let selectedCount = imeiValue.split(/\r?\n/).map(x => x.trim()).filter(Boolean).length;
                let qty = parseInt(row.find('.main_qty').val() || row.find('.quantity-input').val() || "0", 10) || 0;
                if (qty > 0 && selectedCount !== qty) {
                    imei_error = true;
                    return false;
                }
            });

            if (imei_error) {
                iziToast.warning({
                    title: "Please select IMEI for all products that require it.",
                    position: "topRight",
                });
                return false;
            }
            
            // Clear cart items from localStorage on successful checkout
            localStorage.removeItem(posCartStorageKey);
            if (typeof localData !== 'undefined') {
                localData = [];
            }
            
            $("#payment_form").submit();
        });

        // Product Catalog Docked Split (Desktop) & Modal/Tab (Mobile) Controls
        function getActiveCatalogSidebar() {
            return $('#category-sidebar').length ? $('#category-sidebar') : $('#category-sidebar-alt');
        }

        function openCategoryCatalogModal() {
            const sidebar = getActiveCatalogSidebar();
            if (!sidebar.length) return;
            if ($(window).width() > 991) {
                // Desktop: Docked Left Side Panel (3-column Split POS)
                $('#pos-row-container, #pos-row-container-alt').removeClass('sidebar-hidden');
                sidebar.removeClass('sidebar-pos-hidden catalog-modal-open');
                $('body').removeClass('catalog-body-locked');
                $('.category-toggle-btn').addClass('catalog-active');
                $('#sidebar_toggle').prop('checked', true);
            } else {
                // Mobile / Tablet: Modal Overlay
                $('#pos-row-container, #pos-row-container-alt').addClass('sidebar-hidden');
                sidebar.removeClass('sidebar-pos-hidden').addClass('catalog-modal-open');
                $('body').addClass('catalog-body-locked');
                $('.category-toggle-btn').addClass('catalog-active');
                $('#sidebar_toggle').prop('checked', true);
                setTimeout(function() {
                    sidebar.find('.live-product-search-input').first().trigger('focus');
                }, 120);
            }
        }

        function closeCategoryCatalogModal() {
            $('#category-sidebar, #category-sidebar-alt')
                .removeClass('catalog-modal-open')
                .addClass('sidebar-pos-hidden');
            $('#pos-row-container, #pos-row-container-alt').addClass('sidebar-hidden');
            $('body').removeClass('catalog-body-locked');
            $('.category-toggle-btn').removeClass('catalog-active');
            $('#sidebar_toggle').prop('checked', false);
            if ($(window).width() <= 991) {
                $('.btn-mob-tab-products').removeClass('active');
                $('.btn-mob-tab-cart').addClass('active');
            }
        }

        function toggleCategorySidebar() {
            const sidebar = getActiveCatalogSidebar();
            if (!sidebar.length) return;
            if ($(window).width() > 991) {
                if (sidebar.hasClass('sidebar-pos-hidden') || $('#pos-row-container, #pos-row-container-alt').hasClass('sidebar-hidden')) {
                    openCategoryCatalogModal();
                } else {
                    closeCategoryCatalogModal();
                }
            } else {
                if (sidebar.hasClass('catalog-modal-open')) {
                    closeCategoryCatalogModal();
                } else {
                    openCategoryCatalogModal();
                }
            }
        }

        function toggleCategorySidebarAlt() {
            toggleCategorySidebar();
        }

        // Close Catalog Popup on backdrop click
        $(document).on('click', '#category-sidebar.catalog-modal-open, #category-sidebar-alt.catalog-modal-open', function(e) {
            if (e.target === this) {
                closeCategoryCatalogModal();
            }
        });

        // Close Catalog Popup on Escape key (unless a sub-modal like IMEI/Customer is open)
        $(document).on('keydown', function(e) {
            if (e.key === 'Escape' && $('.sidebar-pos-col.catalog-modal-open').length && !$('.modal.show').length) {
                closeCategoryCatalogModal();
            }
        });

        // Full Screen Mode Logic
        function enterFullScreen() {
            if (!document.fullscreenElement && $('body').hasClass('kiosk-mode')) {
                document.documentElement.requestFullscreen().catch(err => {
                    console.log(`Error attempting to enable full-screen mode: ${err.message}`);
                });
            }
        }

        function startPOS() {
            if ($('body').hasClass('kiosk-mode')) {
                enterFullScreen();
            }
            $('#pos-init-overlay').css('opacity', '0');
            setTimeout(function() {
                $('#pos-init-overlay').remove();
            }, 400);
        }

        function toggleKioskMode() {
            const body = $('body');
            const icon = $('#kiosk-btn-icon');
            
            if (body.hasClass('kiosk-mode')) {
                // Switch to Admin View
                body.removeClass('kiosk-mode');
                if (document.fullscreenElement) {
                    document.exitFullscreen();
                }
                icon.removeClass('fa-compress').addClass('fa-expand');
                localStorage.setItem('pos_view_mode', 'admin');
            } else {
                // Switch to Kiosk View
                body.addClass('kiosk-mode');
                enterFullScreen();
                icon.removeClass('fa-expand').addClass('fa-compress');
                localStorage.setItem('pos_view_mode', 'kiosk');
            }
        }

        $(document).ready(function() {
            @if(env('APP_POS_AUTO_FULL_VIEW', 'yes') != 'no')
                // Auto start in kiosk (full view) mode on page load when enabled in settings
                localStorage.setItem('pos_view_mode', 'kiosk');
                $('body').addClass('kiosk-mode');
                $('#kiosk-btn-text').text('{{ __("Admin View") }}');
                enterFullScreen();

                // Enforce sidebar hidden by default on load for the biggest view in kiosk mode
                $('#containerbar').addClass('sidebar-none');
                $('.pos-full-hide-toggle-btn i').removeClass('fa-eye-slash').addClass('fa-eye');
                if (document.getElementById('full-hide-toggle')) {
                    $('#full-hide-toggle i').removeClass('fa-eye-slash').addClass('fa-eye');
                }
            @else
                // Start in standard mode (not auto full view)
                $('body').removeClass('kiosk-mode');
                $('#containerbar').removeClass('sidebar-none');
                $('#kiosk-btn-text').text('{{ __("Full View") }}');
                $('.pos-full-hide-toggle-btn i').removeClass('fa-eye').addClass('fa-eye-slash');
                if (document.getElementById('full-hide-toggle')) {
                    $('#full-hide-toggle i').removeClass('fa-eye').addClass('fa-eye-slash');
                }
            @endif

            // Click handler for POS full hide toggle buttons
            $(document).on('click', '.pos-full-hide-toggle-btn', function() {
                const container = $('#containerbar');
                container.toggleClass('sidebar-none');
                
                const isHidden = container.hasClass('sidebar-none');
                localStorage.setItem('sidebar_hidden', isHidden ? 'true' : 'false');
                
                // Sync icons for all eye buttons on the page
                if (isHidden) {
                    $('.pos-full-hide-toggle-btn i, #full-hide-toggle i').removeClass('fa-eye-slash').addClass('fa-eye');
                } else {
                    $('.pos-full-hide-toggle-btn i, #full-hide-toggle i').removeClass('fa-eye').addClass('fa-eye-slash');
                }
            });

            // Click handler for POS Kiosk Hamburger button
            $(document).on('click', '.pos-kiosk-hamburger-btn', function() {
                const container = $('#containerbar');
                if (container.hasClass('sidebar-none')) {
                    // If the sidebar is hidden, show it first
                    container.removeClass('sidebar-none');
                    localStorage.setItem('sidebar_hidden', 'false');
                    $('.pos-full-hide-toggle-btn i, #full-hide-toggle i').removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    // If visible, toggle mini/full using the global toggleSidebar function
                    if (typeof toggleSidebar === 'function') {
                        toggleSidebar();
                    }
                }
            });

            // Initialize POS layout based on SuperAdmin setting:
            var defaultCatalogEnabled = {{ $isDefaultCatalogOpen ? 'true' : 'false' }};
            if ($(window).width() > 991) {
                if (defaultCatalogEnabled) {
                    $('#category-sidebar, #category-sidebar-alt').removeClass('sidebar-pos-hidden catalog-modal-open');
                    $('#pos-row-container, #pos-row-container-alt').removeClass('sidebar-hidden');
                    $('.category-toggle-btn').addClass('catalog-active');
                    $('#sidebar_toggle').prop('checked', true);
                } else {
                    $('#category-sidebar, #category-sidebar-alt').addClass('sidebar-pos-hidden').removeClass('catalog-modal-open');
                    $('#pos-row-container, #pos-row-container-alt').addClass('sidebar-hidden');
                    $('.category-toggle-btn').removeClass('catalog-active');
                    $('#sidebar_toggle').prop('checked', false);
                }
            } else {
                $('#category-sidebar, #category-sidebar-alt').addClass('sidebar-pos-hidden').removeClass('catalog-modal-open');
                $('#pos-row-container, #pos-row-container-alt').addClass('sidebar-hidden');
                $('.category-toggle-btn').removeClass('catalog-active');
                $('#sidebar_toggle').prop('checked', false);
            }
        });

        // Infinite Scroll Loader for POS Products (10 products initially, +10 on scroll down)
        var posProductsLoading = false;
        var posProductsXhr = null;
        var posSearchDebounce = null;

        function fetchPosProducts(options) {
            var opts = options || {};
            var append = !!opts.append;
            var $container = $('#products');
            if (!$container.length) return;

            var $footer = $container.find('.pos-infinite-footer').first();
            var page = opts.page || 1;

            if (append) {
                if (posProductsLoading) return;
                if (!$footer.length || String($footer.attr('data-has-more')) !== '1') return;
                page = parseInt($footer.attr('data-next-page'), 10) || 2;
            } else if (posProductsXhr && posProductsXhr.readyState !== 4) {
                posProductsXhr.abort();
            }

            var cat_id = $('#getProductsByCat').val() || '';
            var branch_id = $('#branch_id').val() || '';
            var search = ($('.live-product-search-input').first().val() || '').trim();

            posProductsLoading = true;
            if (append && $footer.length) {
                $footer.find('.pos-load-more-hint').hide();
                $footer.find('.pos-infinite-spinner').show();
            }

            posProductsXhr = $.ajax({
                url: "{{ route('posProducts') }}",
                type: "GET",
                data: {
                    cat_id: cat_id,
                    branch_id: branch_id,
                    search: search,
                    page: page
                },
                success: function(data) {
                    var $parsed = $('<div>').html(data);
                    if (append) {
                        var $grid = $container.find('.pos-catalog-grid').first();
                        var $newCards = $parsed.find('.pos-catalog-card-wrap');
                        if ($grid.length && $newCards.length) {
                            $newCards.each(function() {
                                var pid = $(this).find('.product-bar').attr('data-value');
                                if (!pid || $grid.find('.product-bar[data-value="' + pid + '"]').length === 0) {
                                    $grid.append(this);
                                }
                            });
                        }
                        var $newFooter = $parsed.find('.pos-infinite-footer').first();
                        var hasMore = $newFooter.length ? String($newFooter.attr('data-has-more')) : '0';
                        var nextPage = $newFooter.length ? ($newFooter.attr('data-next-page') || '') : '';
                        if ($footer.length) {
                            $footer.attr('data-has-more', hasMore);
                            $footer.attr('data-next-page', nextPage);
                            $footer.find('.pos-infinite-spinner').hide();
                            if (hasMore === '1') {
                                $footer.show().find('.pos-load-more-hint').show();
                            } else {
                                $footer.hide();
                            }
                        }
                    } else {
                        $container.html(data);
                        $container.scrollTop(0);
                    }
                },
                error: function(xhr, status) {
                    if (status !== 'abort') {
                        console.log('Error loading POS products');
                        if ($footer.length) {
                            $footer.find('.pos-infinite-spinner').hide();
                            $footer.find('.pos-load-more-hint').show();
                        }
                    }
                },
                complete: function() {
                    posProductsLoading = false;
                }
            });
        }

        function bindPosInfiniteScroll() {
            var $scrollBox = $('#products');
            if (!$scrollBox.length) return;

            $scrollBox.off('scroll.posInfinite wheel.posInfinite').on('scroll.posInfinite', function() {
                var el = this;
                if (el.scrollTop + el.clientHeight >= el.scrollHeight - 100) {
                    fetchPosProducts({ append: true });
                }
            }).on('wheel.posInfinite', function(e) {
                var el = this;
                var deltaY = e.originalEvent ? e.originalEvent.deltaY : 0;
                if (deltaY > 0 && (el.scrollTop + el.clientHeight >= el.scrollHeight - 8)) {
                    fetchPosProducts({ append: true });
                }
            });
        }

        $(document).ready(function() {
            bindPosInfiniteScroll();
        });

        $(document).on('click', '.pos-load-more-hint', function(e) {
            e.preventDefault();
            fetchPosProducts({ append: true });
        });

        // IMEI Modal Logic
        let currentImeiBtn = null;

        $(document).on('click', '.select_imei_btn', function() {
            currentImeiBtn = $(this);
            let productId = $(this).data('product-id');
            let currentRow = $(this).closest('tr');
            let currentInput = currentRow.find('.imei_input');
            let selectedImeis = (currentInput.val() || '').split(/\r?\n/).map(x => x.trim()).filter(Boolean);
            let usedImeis = new Set();

            $('.imei_input').each(function() {
                if (this === currentInput.get(0)) return;
                let vals = ($(this).val() || '').split(/\r?\n/).map(x => x.trim()).filter(Boolean);
                vals.forEach(v => usedImeis.add(v));
            });
            
            console.log("Opening IMEI modal for product:", productId);
            
            let url = "{{ route('sc-pos-product-id', 'my_id') }}".replace('my_id', productId);
            $.get(url, data => {
                let imeis = data.imeis || [];
                let html = '';
                
                if (imeis.length === 0) {
                    html = '<div class="alert alert-warning">No available IMEIs found for this product.</div>';
                } else {
                    imeis.forEach(imei => {
                        let serial = (typeof imei === 'object') ? imei.serial : imei;
                        let w_val = (typeof imei === 'object') ? (imei.warranty_value || '') : '';
                        let w_unit = (typeof imei === 'object') ? (imei.warranty_unit || '') : '';
                        
                        let checked = selectedImeis.includes(serial.toString()) ? 'checked' : '';
                        let disabled = (!checked && usedImeis.has(serial.toString())) ? 'disabled' : '';
                        html += `
                            <div class="custom-control custom-checkbox mb-2 imei-item">
                                <input type="checkbox" class="custom-control-input imei-checkbox" 
                                    id="imei_${productId}_${serial}" value="${serial}" 
                                    data-warranty-value="${w_val}" data-warranty-unit="${w_unit}"
                                    ${checked} ${disabled}>
                                <label class="custom-control-label" for="imei_${productId}_${serial}">${serial}</label>
                            </div>
                        `;
                    });
                }
                
                $('#imeiList').html(html);
                $('#selectedImeiCount').text(selectedImeis.length);
                $('#imeiModal').modal('show');
            }).fail(function(xhr) {
                console.error("Failed to fetch IMEIs:", xhr);
                alert("Error loading IMEI data. Please check connection.");
            });
        });

        $(document).on('change', '.imei-checkbox', function() {
            let count = $('.imei-checkbox:checked').length;
            $('#selectedImeiCount').text(count);
        });

        $('#imeiSearch').on('input', function() {
            let query = $(this).val().toLowerCase();
            $('.imei-item').each(function() {
                let text = $(this).find('label').text().toLowerCase();
                $(this).toggle(text.includes(query));
            });
        });

        $('#confirmImei').on('click', function() {
            if (!currentImeiBtn) return;
            
            let selected = [];
            $('.imei-checkbox:checked').each(function() {
                selected.push($(this).val());
            });

            if (selected.length === 0) {
                iziToast.warning({
                    title: "Please select at least one IMEI.",
                    position: "topRight",
                });
                return;
            }
            
            let row = currentImeiBtn.closest('tr');
            row.find('.imei_input').val(selected.join('\n'));
            row.find('.selected_imeis_display').text(selected.join(', '));

            // Update warranty from first selected IMEI if it has warranty info
            let firstSelected = $('.imei-checkbox:checked').first();
            let imei_w_val = firstSelected.data('warranty-value');
            let imei_w_unit = firstSelected.data('warranty-unit');

            if (imei_w_val) {
                row.find('.warranty_value_input').val(imei_w_val);
            }
            if (imei_w_unit) {
                row.find('.warranty_unit_input').val(imei_w_unit);
            }
            if (imei_w_val && imei_w_unit) {
                row.find('.warranty-display-badge').text(imei_w_val + ' ' + imei_w_unit);
            }
            
            let count = selected.length;
            row.find('.main_qty').val(count);
            let qtyInput = row.find('.quantity-input');
            if (qtyInput.length > 0) {
                qtyInput.val(count).css('border', '');
            }
            row.find('.stock-info-label').removeClass('text-danger').addClass('text-muted').css('font-weight', 'normal').html('');
            
            handle_change(qtyInput.length > 0 ? qtyInput : row.find('.main_qty'));
            
            $('#imeiModal').modal('hide');
        });

        // Category Pills Filter Interaction
        $(document).on('click', '.pos-cat-pill', function() {
            $('.pos-cat-pill').removeClass('active');
            let cat_id = $(this).attr('data-cat-id') || '';
            $(`.pos-cat-pill[data-cat-id="${cat_id}"]`).addClass('active');
            $('#getProductsByCat').val(cat_id).trigger('change');
        });

        // Live Product Search on POS Catalog (Instant Filter + Server-Side Batch Fetch)
        $(document).on('input', '.live-product-search-input', function() {
            var val = $(this).val();
            $('.live-product-search-input').not(this).val(val);
            clearTimeout(posSearchDebounce);
            posSearchDebounce = setTimeout(function() {
                fetchPosProducts({ page: 1, append: false });
            }, 260);
        });

        // Product Search by Category Dropdown
        $(document).on("change", "#getProductsByCat", function() {
            var cat_id = $(this).val() || '';
            $('.pos-cat-pill').removeClass('active');
            $(`.pos-cat-pill[data-cat-id="${cat_id}"]`).addClass('active');
            fetchPosProducts({ page: 1, append: false });
        });
        // Sidebar Toggle Logic
        $(document).on('change', '#sidebar_toggle', function() {
            if ($('#pos-row-container').length) {
                toggleCategorySidebar();
            } else if ($('#pos-row-container-alt').length) {
                toggleCategorySidebarAlt();
            }
        });

        // Hold System Functions (Database-Backed with Instant Persistence)
        function updateHoldCount() {
            $.get("{{ route('invoice.hold.list') }}", function(res) {
                if (res && res.success) {
                    $('.hold_count, #hold_count, #hold_count_alt').text(res.hold_count || 0);
                }
            }).fail(function() {
                let holds = JSON.parse(localStorage.getItem('pos-holds') || '[]');
                $('.hold_count, #hold_count, #hold_count_alt').text(holds.length);
            });
        }

        $(document).ready(function() {
            updateHoldCount();
        });

        $(document).on('click', '#hold_invoice_btn, #hold_invoice_btn_alt, .hold_invoice_btn', function() {
            if (typeof localData === 'undefined' || localData.length === 0) {
                iziToast.warning({ title: "{{ __('Cart is empty') }}", position: "topRight" });
                return;
            }

            let items_data = [];
            // Products are prepended, so rows in DOM are reverse order of localData
            $("#tbody tr, #pos-row-container-alt #tbody tr").get().reverse().forEach(function(el, index) {
                let row = $(el);
                if (row.hasClass('item-row') || row.find('.main_qty').length > 0) {
                    items_data.push({
                        main_qty: row.find(".main_qty").val() || 1,
                        sub_qty: row.find(".sub_qty").val() || 0,
                        quantity_input: row.find(".quantity-input").val() || 1,
                        rate: row.find(".rate").val() || 0,
                        product_discount: row.find(".product_discount").val() || 0,
                        sub_total: row.find(".sub_total").val() || 0,
                        variation_id: row.find("select[name='variation_id[]']").val() || row.find("input[name='variation_id[]']").val() || '',
                        imei: row.find(".imei_input").val() || '',
                        imei_display: row.find(".selected_imeis_display").text() || '',
                        warranty_value: row.find(".warranty_value_input").val() || '',
                        warranty_unit: row.find(".warranty_unit_input").val() || 'Month'
                    });
                }
            });

            let custId = $("#customer_id").val() || $("select[name='customer_id']").val() || 1;
            let custName = $("#customer_id option:selected").text() || $("select[name='customer_id'] option:selected").text() || 'Unknown Customer';
            let totalAmt = parseFloat($(".estimated_amount").val()) || 0;

            let payload = {
                _token: "{{ csrf_token() }}",
                customer_id: custId,
                customer_name: custName,
                total_amount: totalAmt,
                total_items: localData.length,
                localData: JSON.parse(JSON.stringify(localData)),
                items_data: items_data
            };

            let $btn = $(this);
            $btn.prop('disabled', true);

            $.ajax({
                url: "{{ route('invoice.hold.store') }}",
                type: "POST",
                data: payload,
                success: function(res) {
                    $btn.prop('disabled', false);
                    if (res.success) {
                        clearCart();
                        $("#customer_id, select[name='customer_id']").val(1).trigger('change');
                        $('.hold_count, #hold_count, #hold_count_alt').text(res.hold_count);
                        iziToast.success({ title: "{{ __('Invoice held successfully') }}", position: "topRight" });
                    } else {
                        iziToast.error({ title: res.message || "{{ __('Failed to hold invoice') }}", position: "topRight" });
                    }
                },
                error: function() {
                    $btn.prop('disabled', false);
                    // Fallback to offline localStorage
                    let holds = JSON.parse(localStorage.getItem('pos-holds') || '[]');
                    payload.id = 'OFFLINE-' + Date.now();
                    payload.date = new Date().toLocaleString();
                    holds.push(payload);
                    localStorage.setItem('pos-holds', JSON.stringify(holds));
                    clearCart();
                    $("#customer_id, select[name='customer_id']").val(1).trigger('change');
                    updateHoldCount();
                    iziToast.warning({ title: "{{ __('Invoice held offline') }}", position: "topRight" });
                }
            });
        });

        $(document).on('click', '#hold_list_btn, #hold_list_btn_alt, .hold_list_btn', function() {
            $('#hold_list_body').html('<tr><td colspan="5" class="text-center py-3"><i class="fa fa-spinner fa-spin mr-2"></i>{{ __('Loading held invoices...') }}</td></tr>');
            $('#holdListModal').modal('show');

            $.get("{{ route('invoice.hold.list') }}", function(res) {
                if (res && res.success) {
                    $('.hold_count, #hold_count, #hold_count_alt').text(res.hold_count);
                    let html = '';
                    if (res.holds && res.holds.length > 0) {
                        res.holds.forEach((hold) => {
                            let formattedDate = new Date(hold.created_at).toLocaleString();
                            let formattedTotal = parseFloat(hold.total_amount).toFixed(2);
                            html += `
                                <tr>
                                    <td><span class="badge badge-secondary mr-1">${hold.hold_no || 'HOLD'}</span><br><small class="text-muted">${formattedDate}</small></td>
                                    <td><b>${hold.customer_name || 'N/A'}</b></td>
                                    <td><span class="badge badge-info">${hold.total_items} items</span></td>
                                    <td class="font-weight-bold text-success">৳ ${formattedTotal}</td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-primary apply-hold-db mr-1" data-id="${hold.id}" title="{{ __('Recall / Apply to Cart') }}">
                                            <i class="fa fa-check mr-1"></i> {{ __('Apply') }}
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger delete-hold-db" data-id="${hold.id}" title="{{ __('Delete') }}">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            `;
                        });
                    } else {
                        html = '<tr><td colspan="5" class="text-center text-muted py-4"><i class="fa fa-info-circle mr-1"></i> {{ __('No held invoices found') }}</td></tr>';
                    }
                    $('#hold_list_body').html(html);
                }
            }).fail(function() {
                // Fallback to localStorage if offline
                let holds = JSON.parse(localStorage.getItem('pos-holds') || '[]');
                let html = '';
                if (holds.length > 0) {
                    holds.forEach((hold, index) => {
                        let itemCount = hold.localData ? hold.localData.length : 0;
                        html += `
                            <tr>
                                <td>${hold.date || 'Offline'}</td>
                                <td>${hold.customer_name || 'N/A'}</td>
                                <td>${itemCount}</td>
                                <td>৳ ${(parseFloat(hold.total_amount || hold.total) || 0).toFixed(2)}</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-primary apply-hold-local mr-1" data-index="${index}" title="{{ __('Apply') }}"><i class="fa fa-check"></i></button>
                                    <button type="button" class="btn btn-sm btn-danger delete-hold-local" data-index="${index}" title="{{ __('Delete') }}"><i class="fa fa-trash"></i></button>
                                </td>
                            </tr>
                        `;
                    });
                } else {
                    html = '<tr><td colspan="5" class="text-center text-muted py-4">{{ __('No held invoices') }}</td></tr>';
                }
                $('#hold_list_body').html(html);
            });
        });

        // Delete from DB
        $(document).on('click', '.delete-hold-db', function() {
            let holdId = $(this).data('id');
            if (!confirm("{{ __('Are you sure you want to delete this held invoice?') }}")) return;
            
            let $row = $(this).closest('tr');
            $row.css('opacity', '0.5');

            $.ajax({
                url: "{{ url('/invoice/hold/delete') }}/" + holdId,
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(res) {
                    if (res && res.success) {
                        $('.hold_count, #hold_count, #hold_count_alt').text(res.hold_count);
                        $row.fadeOut(300, function() {
                            $(this).remove();
                            if ($('#hold_list_body tr').length === 0) {
                                $('#hold_list_body').html('<tr><td colspan="5" class="text-center text-muted py-4">{{ __('No held invoices found') }}</td></tr>');
                            }
                        });
                        iziToast.info({ title: "{{ __('Held invoice removed') }}", position: "topRight" });
                    }
                }
            });
        });

        // Delete from LocalStorage (Offline fallback)
        $(document).on('click', '.delete-hold-local', function() {
            let index = $(this).data('index');
            let holds = JSON.parse(localStorage.getItem('pos-holds') || '[]');
            holds.splice(index, 1);
            localStorage.setItem('pos-holds', JSON.stringify(holds));
            updateHoldCount();
            $('#hold_list_btn, #hold_list_btn_alt, .hold_list_btn').first().trigger('click');
        });

        // Apply / Recall from DB
        $(document).on('click', '.apply-hold-db', function() {
            let holdId = $(this).data('id');
            if (typeof localData !== 'undefined' && localData.length > 0) {
                if (!confirm("{{ __('Current cart will be cleared and replaced with this held invoice. Continue?') }}")) return;
            }

            let $btn = $(this);
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');

            $.get("{{ url('/invoice/hold/get') }}/" + holdId, function(res) {
                if (res && res.success && res.hold) {
                    let hold = res.hold;
                    let itemsData = hold.items_data || {};
                    let savedLocalData = itemsData.localData || [];
                    let savedRowItems = itemsData.items_data || [];

                    // Load Customer
                    if (hold.customer_id) {
                        $("#customer_id, select[name='customer_id']").val(hold.customer_id).trigger('change');
                    }

                    // Populate Cart
                    localData = JSON.parse(JSON.stringify(savedLocalData));
                    localStorage.setItem(posCartStorageKey, JSON.stringify(localData));

                    $("#tbody").html('');
                    localData.forEach((item, idx) => {
                        let itemData = savedRowItems[idx] || {};
                        domPrepend(item, idx, itemData.variation_id || item.variation_code);
                        let row = $("#tbody tr:first");
                        if (itemData.main_qty !== undefined && itemData.main_qty !== null) row.find(".main_qty").val(itemData.main_qty);
                        if (itemData.sub_qty !== undefined && itemData.sub_qty !== null) row.find(".sub_qty").val(itemData.sub_qty);
                        if (itemData.quantity_input !== undefined && itemData.quantity_input !== null) row.find(".quantity-input").val(itemData.quantity_input);
                        if (itemData.rate !== undefined && itemData.rate !== null) row.find(".rate").val(itemData.rate);
                        if (itemData.product_discount !== undefined && itemData.product_discount !== null) row.find(".product_discount").val(itemData.product_discount);
                        if (itemData.sub_total !== undefined && itemData.sub_total !== null) row.find(".sub_total").val(itemData.sub_total);
                        if (itemData.imei !== undefined && itemData.imei !== null) row.find(".imei_input").val(itemData.imei);
                        if (itemData.imei_display !== undefined && itemData.imei_display !== null) row.find(".selected_imeis_display").text(itemData.imei_display);
                        if (itemData.warranty_value !== undefined && itemData.warranty_value !== null) {
                            row.find(".warranty_value_input").val(itemData.warranty_value);
                            let u = itemData.warranty_unit || 'Month';
                            row.find(".warranty_unit_input").val(u);
                            row.find(".warranty-display-badge").text(itemData.warranty_value ? (itemData.warranty_value + ' ' + u) : '-');
                        }
                    });

                    estimatedAmount();
                    $('#holdListModal').modal('hide');

                    // Delete the recalled hold from DB
                    $.ajax({
                        url: "{{ url('/invoice/hold/delete') }}/" + holdId,
                        type: "POST",
                        data: { _token: "{{ csrf_token() }}" },
                        success: function(delRes) {
                            if (delRes && delRes.success) {
                                $('.hold_count, #hold_count, #hold_count_alt').text(delRes.hold_count);
                            }
                        }
                    });

                    iziToast.success({ title: "{{ __('Held invoice recalled to cart!') }}", position: "topRight" });
                }
            }).fail(function() {
                $btn.prop('disabled', false).html('<i class="fa fa-check mr-1"></i> {{ __("Apply") }}');
                iziToast.error({ title: "{{ __('Failed to load held invoice') }}", position: "topRight" });
            });
        });

        // Apply from LocalStorage (Offline fallback)
        $(document).on('click', '.apply-hold-local', function() {
            let index = $(this).data('index');
            let holds = JSON.parse(localStorage.getItem('pos-holds') || '[]');
            let hold = holds[index];

            if (!hold) return;

            if (localData.length > 0) {
                if (!confirm("{{ __('Current cart will be cleared. Continue?') }}")) return;
            }

            if (hold.customer_id) {
                $("#customer_id, select[name='customer_id']").val(hold.customer_id).trigger('change');
            }
            
            localData = JSON.parse(JSON.stringify(hold.localData || []));
            localStorage.setItem(posCartStorageKey, JSON.stringify(localData));
            
            $("#tbody").html('');
            localData.forEach((item, idx) => {
                let itemData = (hold.items_data && hold.items_data[idx]) ? hold.items_data[idx] : {};
                domPrepend(item, idx, itemData.variation_id || item.variation_code);
                let row = $("#tbody tr:first");
                if (itemData.main_qty !== undefined && itemData.main_qty !== null) row.find(".main_qty").val(itemData.main_qty);
                if (itemData.sub_qty !== undefined && itemData.sub_qty !== null) row.find(".sub_qty").val(itemData.sub_qty);
                if (itemData.quantity_input !== undefined && itemData.quantity_input !== null) row.find(".quantity-input").val(itemData.quantity_input);
                if (itemData.rate !== undefined && itemData.rate !== null) row.find(".rate").val(itemData.rate);
                if (itemData.product_discount !== undefined && itemData.product_discount !== null) row.find(".product_discount").val(itemData.product_discount);
                if (itemData.sub_total !== undefined && itemData.sub_total !== null) row.find(".sub_total").val(itemData.sub_total);
                if (itemData.imei !== undefined && itemData.imei !== null) row.find(".imei_input").val(itemData.imei);
                if (itemData.imei_display !== undefined && itemData.imei_display !== null) row.find(".selected_imeis_display").text(itemData.imei_display);
                if (itemData.warranty_value !== undefined && itemData.warranty_value !== null) {
                    row.find(".warranty_value_input").val(itemData.warranty_value);
                    let u = itemData.warranty_unit || 'Month';
                    row.find(".warranty_unit_input").val(u);
                    row.find(".warranty-display-badge").text(itemData.warranty_value ? (itemData.warranty_value + ' ' + u) : '-');
                }
            });

            holds.splice(index, 1);
            localStorage.setItem('pos-holds', JSON.stringify(holds));
            updateHoldCount();

            estimatedAmount();
            $('#holdListModal').modal('hide');
            iziToast.success({ title: "{{ __('Hold invoice applied') }}", position: "topRight" });
        });

        function getPosBranchId() {
            let bId = $('#branch_id').val();
            if (!bId || bId === '') {
                bId = '{{ $activeBranchId ?? ($filterBranchId ?: auth()->user()->branch_id) }}';
            }
            return bId || '1';
        }

        function getBranchProductCacheKey() {
            return 'pos-offline-products-b' + getPosBranchId();
        }

        function getBranchCustomerCacheKey() {
            return 'pos-offline-customers-b' + getPosBranchId();
        }

        function getBranchInvoicesCacheKey() {
            return 'pos-offline-invoices-b' + getPosBranchId();
        }

        // Offline Data Sync
        function syncOfflineData() {
            if (!navigator.onLine) return;
            $('.offline_sync_btn, #offline_sync_btn, #offline_sync_btn_alt').find('i').addClass('fa-spin');
            let branchId = getPosBranchId();
            $.get("{{ route('invoice.offline-data') }}", { branch_id: branchId }, function(data) {
                if (data && data.products) {
                    localStorage.removeItem('pos-offline-products');
                    localStorage.removeItem('pos-offline-customers');
                    localStorage.setItem(getBranchProductCacheKey(), JSON.stringify(data.products || []));
                    localStorage.setItem(getBranchCustomerCacheKey(), JSON.stringify(data.customers || []));
                    $('.offline_sync_btn, #offline_sync_btn, #offline_sync_btn_alt').find('i').removeClass('fa-spin');
                    updateOfflineCustomerDropdown();
                }
            }).fail(function() {
                $('.offline_sync_btn, #offline_sync_btn, #offline_sync_btn_alt').find('i').removeClass('fa-spin');
            });
        }

        function updateOfflineCustomerDropdown() {
            if (navigator.onLine) return;
            let customers = JSON.parse(localStorage.getItem(getBranchCustomerCacheKey()) || '[]');
            let offlineCusts = JSON.parse(localStorage.getItem('pos-offline-customers-new-b' + getPosBranchId()) || '[]');
            let all = [{id: 1, name: 'Unknown Customer', phone: '00000000000'}].concat(customers, offlineCusts);
            let html = '';
            let seen = {};
            all.forEach(c => {
                if (c && c.id && !seen[c.id]) {
                    seen[c.id] = true;
                    html += `<option value="${c.id}">${c.name}${c.phone ? ' - ' + c.phone : ''}</option>`;
                }
            });
            $('#customer_id, select[name="customer_id"]').html(html).trigger('change');
        }

        function saveOfflineInvoice() {
            let items = [];
            $("#tbody tr, #pos-row-container-alt #tbody tr").each(function() {
                let row = $(this);
                if (row.hasClass('item-row') || row.find('.main_qty').length > 0) {
                    let prodId = row.find("input[name='product_id[]']").val() || row.attr('data-product-id');
                    if (prodId) {
                        items.push({
                            product_id: prodId,
                            variation_id: row.find("select[name='variation_id[]']").val() || row.find("input[name='variation_id[]']").val() || '',
                            main_qty: parseFloat(row.find(".main_qty").val() || row.find(".quantity-input").val()) || 1,
                            sub_qty: parseFloat(row.find(".sub_qty").val()) || 0,
                            rate: parseFloat(row.find(".rate").val()) || 0,
                            product_discount: parseFloat(row.find(".product_discount").val()) || 0,
                            sub_total: parseFloat(row.find(".sub_total").val()) || 0,
                            imei: row.find(".imei_input").val() || '',
                            product_name: row.find(".item-name, td:first").text().trim()
                        });
                    }
                }
            });

            if (items.length === 0) {
                iziToast.warning({ title: "{{ __('Cart is empty') }}", position: "topRight" });
                return;
            }

            let custId = $("#customer_id").val() || $("select[name='customer_id']").val() || 1;
            let custName = $("#customer_id option:selected").text() || $("select[name='customer_id'] option:selected").text() || 'Unknown Customer';
            let totalAmount = parseFloat($("#payable_amount").val() || $(".estimated_amount").val()) || 0;
            let paidAmount = parseFloat($(".pay_amount").val()) || totalAmount;
            let dueAmount = parseFloat($("#due_amount").val()) || 0;

            let offline_inv = {
                unique_id: 'OFF-' + Date.now(),
                customer_id: custId,
                customer_name: custName,
                date: $("#date").val() || new Date().toISOString().slice(0, 10),
                branch_id: getPosBranchId(),
                items: items,
                total: totalAmount,
                discount: parseFloat($('.discount').val()) || 0,
                discount_amount: parseFloat($('.discount_amount').val()) || 0,
                vat: parseFloat($('.vat').val()) || 0,
                vat_amount: parseFloat($('.vat_amount').val()) || 0,
                paid_amount: paidAmount,
                due_amount: dueAmount
            };

            let offline_list = JSON.parse(localStorage.getItem(getBranchInvoicesCacheKey()) || '[]');
            offline_list.push(offline_inv);
            localStorage.setItem(getBranchInvoicesCacheKey(), JSON.stringify(offline_list));
            
            clearCart();
            $('#payment_modal').modal('hide');
            iziToast.success({ title: "{{ __('Invoice saved offline. Sync when online.') }}", position: "topRight" });
            updateOfflineSaleCount();
        }

        function updateOfflineSaleCount() {
            let count = JSON.parse(localStorage.getItem(getBranchInvoicesCacheKey()) || '[]').length;
            $('.offline_sale_count, #offline_sale_count, #offline_sale_count_alt').text(count);
        }

        $(document).on('click', '#offline_sales_btn, #offline_sales_btn_alt, .offline_sales_btn', function() {
            let sales = JSON.parse(localStorage.getItem(getBranchInvoicesCacheKey()) || '[]');
            let html = '';
            if (sales.length > 0) {
                sales.forEach((s, idx) => {
                    let itemCount = s.items ? s.items.length : 0;
                    let totalAmt = (parseFloat(s.total) || 0).toFixed(2);
                    html += `
                        <tr>
                            <td><span class="badge badge-warning">${s.unique_id}</span><br><small class="text-muted">${s.date}</small></td>
                            <td><b>${s.customer_name || 'N/A'}</b></td>
                            <td><span class="badge badge-info">${itemCount} items</span></td>
                            <td class="font-weight-bold text-success">৳ ${totalAmt}</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-primary apply-offline mr-1" data-index="${idx}">
                                    <i class="fa fa-cloud-upload mr-1"></i> {{ __('Sync') }}
                                </button>
                                <button type="button" class="btn btn-sm btn-danger delete-offline" data-index="${idx}">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                });
            } else {
                html = '<tr><td colspan="5" class="text-center text-muted py-4"><i class="fa fa-check-circle mr-1"></i> {{ __('No pending offline invoices') }}</td></tr>';
            }
            $('#offline_sales_body').html(html);
        });

        $(document).on('click', '.apply-offline', function() {
            let idx = $(this).data('index');
            let sales = JSON.parse(localStorage.getItem(getBranchInvoicesCacheKey()) || '[]');
            let sale = sales[idx];
            
            if (!navigator.onLine) {
                iziToast.warning({ title: "{{ __('You are offline! Cannot sync.') }}", position: "topRight" });
                return;
            }
            
            $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');
            submitOfflineInvoice(sale, idx);
        });

        function submitOfflineInvoice(sale, index, callback = null) {
            let formData = {
                _token: "{{ csrf_token() }}",
                customer_id: sale.customer_id || 1,
                date: sale.date || new Date().toISOString().slice(0, 10),
                branch_id: sale.branch_id || getPosBranchId(),
                estimated_amount: sale.total || 0,
                discount_amount: sale.discount_amount || 0,
                discount: sale.discount || 0,
                vat_amount: sale.vat_amount || 0,
                vat: sale.vat || 0,
                delivery_charge: 0,
                courier_type: '',
                previous_due: 0,
                note: 'Offline Synced Invoice (' + (sale.unique_id || '') + ')',
                balance: 0,
                sale_type: 'Outlet',
                payable_amount: sale.total,
                paid_amount: sale.paid_amount || sale.total,
                due_amount: sale.due_amount || 0,
                pay_amount: sale.paid_amount || sale.total,
                product_id: sale.items.map(i => i.product_id),
                variation_id: sale.items.map(i => i.variation_id || ''),
                main_qty: sale.items.map(i => i.main_qty || 1),
                sub_qty: sale.items.map(i => i.sub_qty || 0),
                rate: sale.items.map(i => i.rate || 0),
                imei: sale.items.map(i => i.imei || ''),
                product_discount: sale.items.map(i => i.product_discount || 0),
                sub_total: sale.items.map(i => i.sub_total || (i.main_qty * i.rate))
            };

            $.ajax({
                url: "{{ route('invoice.store') }}",
                type: "POST",
                data: formData,
                timeout: 30000,
                success: function(res) {
                    let sales = JSON.parse(localStorage.getItem(getBranchInvoicesCacheKey()) || '[]');
                    let newSales = sales.filter(s => s.unique_id !== sale.unique_id);
                    localStorage.setItem(getBranchInvoicesCacheKey(), JSON.stringify(newSales));
                    updateOfflineSaleCount();
                    
                    if ($('#offlineSalesModal').is(':visible')) {
                        $('#offline_sales_btn, #offline_sales_btn_alt, .offline_sales_btn').first().trigger('click');
                    }
                    
                    if (callback) callback(true);
                    else iziToast.success({ title: "{{ __('Invoice synced successfully!') }}", position: "topRight" });
                },
                error: function(xhr) {
                    if (callback) callback(false);
                    else {
                        let msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : "{{ __('Failed to sync invoice') }}";
                        iziToast.error({ title: msg, position: "topRight" });
                        $('.apply-offline').prop('disabled', false).html('<i class="fa fa-cloud-upload mr-1"></i> {{ __("Sync") }}');
                    }
                }
            });
        }

        $(document).on('click', '.delete-offline', function() {
            let idx = $(this).data('index');
            let sales = JSON.parse(localStorage.getItem(getBranchInvoicesCacheKey()) || '[]');
            sales.splice(idx, 1);
            localStorage.setItem(getBranchInvoicesCacheKey(), JSON.stringify(sales));
            $('#offline_sales_btn, #offline_sales_btn_alt, .offline_sales_btn').first().trigger('click');
            updateOfflineSaleCount();
        });

        $('#sync_all_offline').on('click', async function() {
            if (!navigator.onLine) {
                iziToast.warning({ title: "{{ __('Still offline!') }}", position: "topRight" });
                return;
            }
            
            let sales = JSON.parse(localStorage.getItem(getBranchInvoicesCacheKey()) || '[]');
            if (sales.length === 0) return;

            let syncBtn = $(this);
            syncBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1"></i> {{ __("Syncing...") }}');

            let toSync = [...sales];
            let successCount = 0;

            try {
                for (let sale of toSync) {
                    if (!sale) continue;

                    let result = await new Promise(resolve => {
                        let done = false;
                        let timer = setTimeout(() => {
                            if (done) return;
                            done = true;
                            resolve(false);
                        }, 25000);

                        try {
                            submitOfflineInvoice(sale, null, function(success) {
                                if (done) return;
                                done = true;
                                clearTimeout(timer);
                                resolve(!!success);
                            });
                        } catch (e) {
                            if (done) return;
                            done = true;
                            clearTimeout(timer);
                            resolve(false);
                        }
                    });

                    if (result) successCount++;
                }
            } finally {
                syncBtn.prop('disabled', false).text("{{ __('Sync All Now') }}");
            }

            iziToast.success({ title: successCount + " {{ __('Invoices synced successfully!') }}", position: "topRight" });
            if (successCount > 0) setTimeout(() => location.reload(), 1500);
        });

        // Strict Multi-Merchant Cache Isolation: Purge legacy unscoped caches immediately
        try {
            localStorage.removeItem('pos-offline-products');
            localStorage.removeItem('pos-offline-customers');
            let currentBKey = getBranchProductCacheKey();
            let currentCKey = getBranchCustomerCacheKey();
            for (let i = localStorage.length - 1; i >= 0; i--) {
                let k = localStorage.key(i);
                if (k && (k.startsWith('pos-offline-products-b') && k !== currentBKey)) {
                    localStorage.removeItem(k);
                }
                if (k && (k.startsWith('pos-offline-customers-b') && k !== currentCKey)) {
                    localStorage.removeItem(k);
                }
            }
        } catch(e) {}

        $(document).on('click', '#offline_sync_btn, #offline_sync_btn_alt, .offline_sync_btn', syncOfflineData);
        syncOfflineData();

        window.addEventListener('online', function() {
            $('#online_status').html('<span class="badge badge-success"><i class="fa fa-circle"></i> Online</span>');
            syncOfflineData();
        });
        window.addEventListener('offline', function() {
            $('#online_status').html('<span class="badge badge-danger"><i class="fa fa-wifi"></i> Offline</span>');
            updateOfflineCustomerDropdown();
        });

        $(document).ready(function() {
            updateOfflineSaleCount();
            if (!navigator.onLine) {
                $('#online_status').html('<span class="badge badge-danger"><i class="fa fa-wifi"></i> Offline</span>');
                updateOfflineCustomerDropdown();
            }
        });

        // =============================================
        // UNIFIED PAYMENT PANEL JAVASCRIPT
        // =============================================

        // 1. Sync values continuously
        function syncPaymentPanel() {
            // Sync discount display
            var discountVal = parseFloat($('.discount').val()) || 0;
            $('.discount_amount_display').text(discountVal.toFixed(2));

            var vatVal = parseFloat($('.vat_amount').val()) || 0;
            $('.vat_amount_display').text(vatVal.toFixed(2));

            // We shouldn't sync payable_amount from estimated_amount because estimated_amount is subtotal.
            // totalCalculate() already updates payable_amount correctly.
            // Just recalculate due/paid.
            updateInlineAmounts();

            // Sync subtotal
            var subTotal = parseFloat($('.estimated_amount').val()) || 0;
            $('.sub_total').text(subTotal.toFixed(2));
        }

        setInterval(syncPaymentPanel, 500);

        // 2. Payment type toggle (Single vs Multiple Account)
        $(document).on('change', 'input[name="payment_type"]', function() {
            if ($(this).val() === 'pos') {
                $('#inline-pos-section').show();
                // Clear multiple account inputs
                $('.bank-amount-input').val('0');
                $('.pay_amount').val('');
                updateInlineAmounts();
            } else {
                $('#inline-pos-section').hide();
                // Open the Multiple Account Payments modal!
                openMultipleAccountModal();
            }
        });

        // Re-open Multiple Account modal if clicking the radio button when already active
        $(document).on('click', '#inlineMultiAccountCompact', function() {
            if ($(this).is(':checked')) {
                openMultipleAccountModal();
            }
        });

        function openMultipleAccountModal() {
            // Update Grand Total inside modal
            var payableAmount = parseFloat($('#payable_amount').val()) || 0;
            $('.modal_payable_amount').text(payableAmount.toFixed(2));

            // Load values from hidden bank-amount-inputs to modal inputs
            $('.bank-modal-amount-input').each(function() {
                var bankId = $(this).attr('data-id');
                // Find matching hidden input
                var hiddenInput = $('.bank-amount-input[name="amounts[' + bankId + ']"]');
                var val = parseFloat(hiddenInput.val()) || 0;
                $(this).val(val > 0 ? val : '');
            });

            recalculateModalAllocated();
            $('#multipleAccountModal').modal('show');
        }

        function recalculateModalAllocated() {
            var sum = 0;
            $('.bank-modal-amount-input').each(function() {
                sum += parseFloat($(this).val()) || 0;
            });
            $('.total_allocated_text').text(sum.toFixed(2));
        }

        $(document).on('input', '.bank-modal-amount-input', recalculateModalAllocated);

        $(document).on('click', '#confirmMultipleAccounts', function() {
            var total = 0;
            // Copy values from modal to hidden bank-amount-inputs
            $('.bank-modal-amount-input').each(function() {
                var bankId = $(this).attr('data-id');
                var val = parseFloat($(this).val()) || 0;
                $('.bank-amount-input[name="amounts[' + bankId + ']"]').val(val);
                total += val;
            });

            // Set main screen pay_amount
            $('.pay_amount').val(total > 0 ? total.toFixed(2) : '');
            updateInlineAmounts();

            $('#multipleAccountModal').modal('hide');
        });

        // 3. Real-time amount calculation
        function updateInlineAmounts() {
            var payableAmount = parseFloat($('#payable_amount').val()) || 0;
            var payPoint     = parseFloat($('.pay_point').val()) || 0;
            var pointRate    = window.loyaltyPointRate || 0.75;
            var pointTkValue = Math.min(payableAmount, payPoint * pointRate);

            if (payPoint > 0) {
                $('#point_discount_text').html('Discount: <strong>৳' + pointTkValue.toFixed(2) + '</strong> (' + payPoint + ' pts)');
            } else {
                $('#point_discount_text').html('Discount: ৳0.00');
            }

            var payAmount    = parseFloat($('.pay_amount').val()) || 0;
            var paidAmount   = pointTkValue + payAmount;
            var dueAmount    = Math.max(0, payableAmount - paidAmount);
            var balance      = paidAmount > payableAmount ? (paidAmount - payableAmount) : 0;

            // Update display spans
            $('.paid_amount').text(paidAmount.toFixed(2));
            $('.due_amount').text(dueAmount.toFixed(2));
            $('.balance').text(balance.toFixed(2));

            // Update new inline DUE and CHANGE inputs
            $('.inline_due_amount').val(dueAmount.toFixed(2));
            $('.inline_change_amount').val(balance.toFixed(2));

            // Update hidden inputs
            $('#paid_amount').val(paidAmount.toFixed(2));
            $('#due_amount').val(dueAmount.toFixed(2));
            $('#balance').val(balance.toFixed(2));

            // Sync with Customer-Facing Dual Screen
            if (typeof broadcastCurrentPosCart === 'function') {
                broadcastCurrentPosCart();
            }
        }

        // Trigger update on pay_amount / pay_point change
        $(document).on('input', '.pay_amount', function() {
            window.isFullDueManual = true;
            updateInlineAmounts();
        });
        $(document).on('input', '.pay_point', updateInlineAmounts);

        // If Multiple Account payment mode is active, clicking pay_amount input re-opens modal for breakdown
        $(document).on('focus click', '.pay_amount', function(e) {
            if ($('#inlineMultiAccountCompact').is(':checked')) {
                e.preventDefault();
                $(this).blur();
                openMultipleAccountModal();
            }
        });

        // 4. Multiple bank account input sum
        $(document).on('input', '.bank-amount-input', function() {
            var total = 0;
            $('.bank-amount-input').each(function() {
                total += parseFloat($(this).val()) || 0;
            });
            $('.pay_amount').val(total.toFixed(2));
            window.isFullDueManual = true;
            updateInlineAmounts();
        });

        // 5. Full Paid shortcut
        $(document).on('click', '.full_pay_btn', function() {
            window.isFullDueManual = false;
            var payable = parseFloat($('#payable_amount').val()) || 0;
            var payPoint = parseFloat($('.pay_point').val()) || 0;
            var pointRate = window.loyaltyPointRate || 0.75;
            var pointTkValue = Math.min(payable, payPoint * pointRate);
            var needed = payable - pointTkValue;
            var finalNeeded = needed > 0 ? needed : 0;
            $('.pay_amount').val(finalNeeded.toFixed(2));

            if ($('#inlineMultiAccountCompact').is(':checked')) {
                // Clear all multi inputs, set full amount to first bank
                $('.bank-amount-input, .bank-modal-amount-input').val('0');
                var firstInput = $('.bank-modal-amount-input').first();
                if (firstInput.length) {
                    firstInput.val(finalNeeded.toFixed(2));
                    var bankId = firstInput.attr('data-id');
                    $('.bank-amount-input[name="amounts[' + bankId + ']"]').val(finalNeeded.toFixed(2));
                }
            }
            updateInlineAmounts();
        });

        // 6. Full Due shortcut (pay nothing, all due)
        $(document).on('click', '.full_due_btn', function() {
            window.isFullDueManual = true;
            $('.pay_amount').val('0.00');
            $('.pay_point').val('0');
            if ($('#inlineMultiAccountCompact').is(':checked')) {
                $('.bank-amount-input, .bank-modal-amount-input').val('0');
            }
            updateInlineAmounts();
        });

        // =============================================
        // 6.1 MODAL-DRIVEN INSTALLMENT (EMI) SYSTEM
        // =============================================

        // Helper to get raw Cart Net Total without installment interest
        function getPosCartNetTotal() {
            let estimatedVal = parseFloat($("input[name='estimated_amount']").val()) || 0;
            let discountVal = $(".discount_amount").first().val() || '0';
            let discountAmount = 0;
            if (discountVal.includes("%")) {
                let percent = parseFloat(discountVal.replace('%', '')) || 0;
                discountAmount = Math.round(estimatedVal * (percent / 100));
            } else {
                discountAmount = parseFloat(discountVal) || 0;
            }
            if (discountAmount > estimatedVal) discountAmount = estimatedVal;

            let vatVal = $(".vat").first().val() || '0';
            let vatAmount = 0;
            if (vatVal.includes("%")) {
                let percent = parseFloat(vatVal.replace('%', '')) || 0;
                vatAmount = Math.round(estimatedVal * (percent / 100));
            } else {
                vatAmount = parseFloat(vatVal) || 0;
            }

            let delivery = parseFloat($("input[name='delivery_charge']").first().val()) || 0;
            let net = estimatedVal - discountAmount + vatAmount + delivery;
            return Math.max(0, net);
        }

        // Live calculation inside #posInstallmentModal
        function calculateModalInstallments(source) {
            let cartTotal = getPosCartNetTotal();
            $('#modal_inst_bill_amount').text(cartTotal.toFixed(2));

            let advancePayInput = $('#modal_inst_advance_pay');
            let advancePay = parseFloat(advancePayInput.val()) || 0;
            if (advancePay > cartTotal) {
                advancePay = cartTotal;
                advancePayInput.val(advancePay.toFixed(2));
            }
            if (advancePay < 0) {
                advancePay = 0;
                advancePayInput.val('0.00');
            }

            let remaining = Math.max(0, cartTotal - advancePay);
            $('#modal_inst_remaining_display').text(remaining.toFixed(2));

            let interestPercent = parseFloat($('#modal_inst_interest_percent').val()) || 0;
            if (interestPercent < 0) interestPercent = 0;
            let interestAmount = remaining * (interestPercent / 100);
            let totalWithInterest = remaining + interestAmount;

            let intervalDaysInput = $('#modal_inst_interval_days');
            let intervalDays = parseInt(intervalDaysInput.val()) || 30;
            if (intervalDays < 1) {
                intervalDays = 1;
                intervalDaysInput.val(1);
            }

            let totalInstallmentsInput = $('#modal_inst_total_installments');
            let totalDurationInput = $('#modal_inst_total_duration');
            let totalInstallments = parseInt(totalInstallmentsInput.val()) || 1;
            if (totalInstallments < 1) {
                totalInstallments = 1;
                totalInstallmentsInput.val(1);
            }

            if (source === 'duration') {
                let duration = parseInt(totalDurationInput.val()) || 0;
                if (duration > 0) {
                    totalInstallments = Math.max(1, Math.round(duration / intervalDays) || 1);
                    totalInstallmentsInput.val(totalInstallments);
                }
            } else if (source === 'installments' || source === 'interval') {
                let calculatedDuration = (totalInstallments - 1) * intervalDays;
                totalDurationInput.val(calculatedDuration > 0 ? calculatedDuration : intervalDays);
            }

            let perInstallment = totalInstallments > 0 ? (totalWithInterest / totalInstallments) : 0;
            $('#modal_inst_per_installment_display').text(perInstallment.toFixed(2));

            let firstDueVal = $('#modal_inst_first_due_date').val();
            let scheduleSummary = totalInstallments + " {{ __('Installment(s)') }} × ৳" + perInstallment.toFixed(2) + " {{ __('every') }} " + intervalDays + " {{ __('days') }}";
            if (interestAmount > 0) {
                scheduleSummary += " (+" + interestPercent + "% {{ __('extra') }}: ৳" + interestAmount.toFixed(2) + ")";
            }
            $('#modal_inst_schedule_summary_text').text(scheduleSummary);

            return {
                cartTotal: cartTotal,
                advancePay: advancePay,
                remaining: remaining,
                interestPercent: interestPercent,
                interestAmount: interestAmount,
                totalWithInterest: totalWithInterest,
                intervalDays: intervalDays,
                totalDuration: parseInt(totalDurationInput.val()) || intervalDays,
                totalInstallments: totalInstallments,
                perInstallment: perInstallment,
                firstDueDate: firstDueVal
            };
        }

        // Real-time calculation triggers in modal
        $(document).on('input change', '#modal_inst_advance_pay', function() {
            calculateModalInstallments('advance');
        });
        $(document).on('input change', '#modal_inst_total_installments', function() {
            calculateModalInstallments('installments');
        });
        $(document).on('input change', '#modal_inst_interval_days', function() {
            calculateModalInstallments('interval');
        });
        $(document).on('input change', '#modal_inst_total_duration', function() {
            calculateModalInstallments('duration');
        });
        $(document).on('input change', '#modal_inst_interest_percent', function() {
            calculateModalInstallments('interest');
        });
        $(document).on('input change', '#modal_inst_first_due_date', function() {
            calculateModalInstallments('date');
        });

        // Preset button clicks inside modal
        $(document).on('click', '.inst-modal-preset-btn', function(e) {
            e.preventDefault();
            let installments = $(this).data('installments');
            let interval = $(this).data('interval');
            let duration = $(this).data('duration');

            $('#modal_inst_total_installments').val(installments);
            $('#modal_inst_interval_days').val(interval);
            $('#modal_inst_total_duration').val(duration);

            calculateModalInstallments('installments');
        });

        // Open Installment Modal Function
        function openPosInstallmentModal() {
            let cartTotal = getPosCartNetTotal();
            if (cartTotal <= 0) {
                triggerPosToast("{{ __('Please add products to cart before setting up installment plan.') }}", 'warning');
                $('.is_installment_toggle').prop('checked', false);
                return;
            }

            // Set default date if empty (+30 days)
            let firstDueInput = $('#modal_inst_first_due_date');
            if (!firstDueInput.val()) {
                let defaultDate = new Date();
                defaultDate.setDate(defaultDate.getDate() + 30);
                let yyyy = defaultDate.getFullYear();
                let mm = String(defaultDate.getMonth() + 1).padStart(2, '0');
                let dd = String(defaultDate.getDate()).padStart(2, '0');
                firstDueInput.val(`${yyyy}-${mm}-${dd}`);
            }

            // Load existing values from hidden fields if active
            let isCurrentActive = $('.is_installment_toggle').is(':checked');
            if (isCurrentActive) {
                let currentAdv = parseFloat($('.inst_advance_pay_val').first().val()) || 0;
                let currentInst = parseInt($('.inst_total_installments_val').first().val()) || 1;
                let currentInt = parseInt($('.inst_interval_days_val').first().val()) || 30;
                let currentDur = parseInt($('.inst_total_duration_val').first().val()) || 30;
                let currentInterest = parseFloat($('.inst_interest_percent_val').first().val()) || 0;
                let currentDate = $('.inst_first_due_date_val').first().val();

                $('#modal_inst_advance_pay').val(currentAdv > 0 ? currentAdv.toFixed(2) : '0.00');
                $('#modal_inst_total_installments').val(currentInst > 0 ? currentInst : 1);
                $('#modal_inst_interval_days').val(currentInt > 0 ? currentInt : 30);
                $('#modal_inst_total_duration').val(currentDur > 0 ? currentDur : 30);
                $('#modal_inst_interest_percent').val(currentInterest);
                if (currentDate) $('#modal_inst_first_due_date').val(currentDate);
            }

            calculateModalInstallments();
            $('#posInstallmentModal').modal('show');
        }

        // Installment checkbox toggle handler
        $(document).on('change', '.is_installment_toggle', function() {
            if ($(this).is(':checked')) {
                openPosInstallmentModal();
            } else {
                disablePosInstallmentMode();
            }
        });

        // Clicking on installment badge re-opens modal to edit
        $(document).on('click', '.installment-details-badge', function(e) {
            e.stopPropagation();
            openPosInstallmentModal();
        });

        // Apply Installment Plan from Modal
        $(document).on('click', '#btn_apply_pos_installment', function() {
            let res = calculateModalInstallments();

            // Sync values to hidden inputs in both summary panels
            $('.inst_advance_pay_val').val(res.advancePay.toFixed(2));
            $('.inst_remaining_val').val(res.remaining.toFixed(2));
            $('.inst_total_installments_val').val(res.totalInstallments);
            $('.inst_interval_days_val').val(res.intervalDays);
            $('.inst_total_duration_val').val(res.totalDuration);
            $('.inst_interest_percent_val').val(res.interestPercent);
            $('.inst_interest_amount_val').val(res.interestAmount.toFixed(2));
            $('.inst_per_installment_val').val(res.perInstallment.toFixed(2));
            $('.inst_total_with_interest_val').val(res.totalWithInterest.toFixed(2));
            $('.inst_first_due_date_val').val(res.firstDueDate);

            // Mark checkboxes checked
            $('.is_installment_toggle').prop('checked', true);

            // Lock Single account & pay_amount
            $('#inlineOneAccountCompact').prop('checked', true).trigger('change');
            $('#inlineMultiAccountCompact').prop('disabled', true);
            $('.full_pay_btn, .full_due_btn').prop('disabled', true).css('opacity', '0.5');

            // Set pay_amount to advance payment and make readonly
            $('.pay_amount').val(res.advancePay.toFixed(2)).prop('readonly', true);

            // If extra interest, reflect in payable amount
            let netPayable = res.cartTotal + res.interestAmount;
            $('.payable_amount').text(netPayable.toFixed(2));
            $('#payable_amount').val(netPayable.toFixed(2));

            // Badge text summary
            let badgeText = res.totalInstallments + 'x @ ৳' + Math.round(res.perInstallment) + ' (' + res.intervalDays + 'd)';
            $('.installment-details-badge').text(badgeText).show();

            updateInlineAmounts();
            $('#posInstallmentModal').modal('hide');
            triggerPosToast("{{ __('Installment plan configured successfully!') }}", 'success');
        });

        // Clear / Disable Installment Mode
        function disablePosInstallmentMode() {
            $('.is_installment_toggle').prop('checked', false);
            $('.installment-details-badge').hide().text('');

            // Reset hidden inputs
            $('.inst_advance_pay_val').val('0.00');
            $('.inst_remaining_val').val('0.00');
            $('.inst_total_installments_val').val('1');
            $('.inst_interval_days_val').val('30');
            $('.inst_total_duration_val').val('30');
            $('.inst_interest_percent_val').val('0');
            $('.inst_interest_amount_val').val('0.00');
            $('.inst_per_installment_val').val('0.00');
            $('.inst_total_with_interest_val').val('0.00');
            $('.inst_first_due_date_val').val('');

            // Unlock controls
            $('.pay_amount').prop('readonly', false);
            $('#inlineMultiAccountCompact').prop('disabled', false);
            $('.full_pay_btn, .full_due_btn').prop('disabled', false).css('opacity', '1');

            $('#posInstallmentModal').modal('hide');
            totalCalculate();
            triggerPosToast("{{ __('Installment mode disabled.') }}", 'info');
        }

        $(document).on('click', '#btn_clear_pos_installment', function() {
            disablePosInstallmentMode();
        });

        // Recalculate installment when cart items change
        function calculateInstallments() {
            if ($('.is_installment_toggle').is(':checked')) {
                let cartTotal = getPosCartNetTotal();
                let adv = parseFloat($('.inst_advance_pay_val').first().val()) || 0;
                if (adv > cartTotal) adv = cartTotal;

                let remaining = Math.max(0, cartTotal - adv);
                let interestPercent = parseFloat($('.inst_interest_percent_val').first().val()) || 0;
                let interestAmount = remaining * (interestPercent / 100);
                let totalWithInterest = remaining + interestAmount;
                let totalInstallments = parseInt($('.inst_total_installments_val').first().val()) || 1;
                let intervalDays = parseInt($('.inst_interval_days_val').first().val()) || 30;
                let perInstallment = totalInstallments > 0 ? (totalWithInterest / totalInstallments) : 0;

                $('.inst_advance_pay_val').val(adv.toFixed(2));
                $('.inst_remaining_val').val(remaining.toFixed(2));
                $('.inst_interest_amount_val').val(interestAmount.toFixed(2));
                $('.inst_total_with_interest_val').val(totalWithInterest.toFixed(2));
                $('.inst_per_installment_val').val(perInstallment.toFixed(2));

                let netPayable = cartTotal + interestAmount;
                $('.payable_amount').text(netPayable.toFixed(2));
                $('#payable_amount').val(netPayable.toFixed(2));
                $('.pay_amount').val(adv.toFixed(2));

                let badgeText = totalInstallments + 'x @ ৳' + Math.round(perInstallment) + ' (' + intervalDays + 'd)';
                $('.installment-details-badge').text(badgeText).show();

                if (typeof updateInlineAmounts === 'function') {
                    updateInlineAmounts();
                }
            }
        }


        // Vehicle database mapped by customer ID
        var customerVehiclesMap = {
            @foreach($customers as $cust)
                "{{ $cust->id }}": [
                    @foreach($cust->vehicles as $v)
                        @if(!empty($v->reg_no))
                        {
                            reg_no: @json($v->reg_no),
                            vehicle_name: @json($v->vehicle_name),
                            model: @json($v->model)
                        },
                        @endif
                    @endforeach
                ],
            @endforeach
        };

        $(document).on('change', '#customer_id', function() {
            var customerId = $(this).val();
            if (customerId) {
                $.ajax({
                    url: "{{ route('customer.previous.due') }}",
                    type: "GET",
                    data: { customer_id: customerId },
                    success: function(data) {
                        var due = parseFloat(data.total_due !== undefined ? data.total_due : data.due) || 0;
                        $('#previous_due').val(due.toFixed(2));
                        $('.previous_due').text(due.toFixed(2));
                        updateInlineAmounts();
                    },
                    error: function() {
                        $('#previous_due').val('0');
                        $('.previous_due').text('0.00');
                    }
                });

                @if(env('APP_AUTOMOBILE') == 'yes')
                // Load customer vehicles instantly from local map
                var vehicles = customerVehiclesMap[customerId] || [];
                var $sel = $('#vehicle_reg_no');
                var $wrapper = $('#vehicle_reg_wrapper');
                $sel.html('<option value="">-- Reg No --</option>');
                if (vehicles.length > 0) {
                    $.each(vehicles, function(i, v) {
                        var label = v.reg_no;
                        if (v.vehicle_name) label = v.vehicle_name + ' — ' + v.reg_no;
                        if (v.model) label += ' (' + v.model + ')';
                        $sel.append('<option value="' + v.reg_no + '">' + label + '</option>');
                    });
                    $wrapper.show();
                    // Re-init select2 if needed
                    if ($sel.hasClass('select2-hidden-accessible')) {
                        $sel.select2('destroy');
                    }
                    $sel.select2({ width: '100%', placeholder: '-- Reg No --', allowClear: true });
                } else {
                    $wrapper.hide();
                    $sel.val('');
                }
                @endif
            } else {
                @if(env('APP_AUTOMOBILE') == 'yes')
                $('#vehicle_reg_wrapper').hide();
                $('#vehicle_reg_no').html('<option value="">-- Reg No --</option>').val('');
                @endif
            }
        });


        // 8. Checkout button — submit form
        $(document).on('click', '#checkout', function() {
            var $btn = $(this);

            // Validation: must have at least one product
            if ($('#tbody tr').length === 0) {
                iziToast.warning({
                    title: '{{ __("Warning") }}',
                    message: '{{ __("Please add at least one product to the cart.") }}'
                });
                return;
            }

            // Debounce protection
            if ($btn.prop('disabled')) {
                iziToast.warning({
                    title: '{{ __("Wait") }}',
                    message: '{{ __("Please wait before clicking again.") }}'
                });
                return;
            }

            $btn.prop('disabled', true).html('<i class="feather icon-loader mr-2"></i> ' + (isQuotationCreateMode ? '{{ __("Creating Quotation...") }}' : '{{ __("Processing...") }}'));

            setTimeout(function() {
                $btn.prop('disabled', false).html(isQuotationCreateMode ? '<i class="fa-solid fa-file-invoice mr-1"></i> {{ __("CREATE QUOTATION & PRINT (F12)") }}' : '<i class="fa-solid fa-check-double mr-1"></i> {{ __("PAY NOW (F12)") }}');
            }, 5000);

            if (!isQuotationCreateMode) {
                // Announce Bangla Voice Soundbox & Notify CFD
                var payMethod = $('select[name="bank_id"] option:selected').text() || 'Cash';
                var payableAmount = parseFloat($('#payable_amount').val()) 
                    || parseFloat($('.payable_amount').first().text()) 
                    || parseFloat($('.sub_total').first().text()) 
                    || 0;
                var paidInput = parseFloat($('.pay_amount').val());
                var paidAmount = (!isNaN(paidInput) && paidInput > 0) ? paidInput : payableAmount;

                // Save pending voice announcement in sessionStorage so print screen can speak it reliably
                try {
                    sessionStorage.setItem('pos_soundbox_pending_bill', JSON.stringify({
                        method: payMethod,
                        amount: paidAmount,
                        time: Date.now()
                    }));
                } catch (e) {}

                if (window.PosSoundbox) {
                    window.PosSoundbox.announcePayment({ method: payMethod, amount: paidAmount });
                }
                if (window.cfdChannel) {
                    try {
                        window.cfdChannel.postMessage({
                            type: 'bill_completed',
                            payment_mode: payMethod,
                            payable: payableAmount,
                            paid: paidAmount
                        });
                    } catch(e) {}
                }
                try {
                    localStorage.setItem('pos_cfd_live_state', JSON.stringify({
                        type: 'bill_completed',
                        payment_mode: payMethod,
                        payable: payableAmount,
                        paid: paidAmount
                    }));
                } catch(e) {}
            }

            // Submit the form
            $('#payment_form').submit();
        });

        // Dynamic Bangla QR & MFS Pay (F10) Handler
        $(document).on('click', '.btn-qr-checkout, #qr_checkout_btn', function() {
            openDynamicQrModal();
        });

        // Keyboard Shortcuts
        document.addEventListener('keydown', function(event) {
            // F2 for Barcode Scan Focus
            if (event.key === 'F2') {
                event.preventDefault();
                $('.product_search:visible').first().focus().select();
            }
            // F3 for Customer Select Focus
            if (event.key === 'F3') {
                event.preventDefault();
                $('#customer_id').select2('open');
            }
            // F4 for Hold Current Cart
            if (event.key === 'F4') {
                event.preventDefault();
                $('#hold_invoice_btn:visible').first().click();
            }
            // Check if installment mode is active
            let isInstallmentActive = $('.is_installment_toggle:checked').length > 0;

            // F8 for Full Paid
            if (event.key === 'F8') {
                event.preventDefault();
                if (!isInstallmentActive) {
                    $('.full_pay_btn:visible').first().click();
                }
            }
            // F9 for Full Due
            if (event.key === 'F9') {
                event.preventDefault();
                if (!isInstallmentActive) {
                    $('.full_due_btn:visible').first().click();
                }
            }
            // F10 for QR Pay
            if (event.key === 'F10') {
                event.preventDefault();
                $('#qr_checkout_btn:visible').first().click();
            }
            // F12 for Checkout
            if (event.key === 'F12') {
                event.preventDefault();
                $('#checkout').click();
            }

            // 1st Enter: Trigger Checkout on POS screen
            if (event.key === 'Enter' || event.keyCode === 13) {
                if ($('.modal.show, .modal.in, .select2-container--open').length > 0) return;
                if ($(event.target).is('textarea')) return;
                if ($('.ui-autocomplete:visible').length > 0) return;
                if ($(event.target).is('.product_search, #barcode, #product_search_scale') && $(event.target).val().trim() !== '') {
                    return;
                }

                let hasItems = $("#tbody tr.item-row, #tbody tr#tbody_tr").length > 0 || $("#tbody tr").length > 0;
                if (hasItems) {
                    event.preventDefault();
                    $('#checkout').click();
                }
            }
        });

        // Form Submit Validation: Block checkout if any product exceeds available stock
        $(document).on('submit', '#payment_form', function(e) {
            let hasError = false;

            $("#tbody tr.item-row").each(function() {
                let row = $(this);
                let isService = row.attr('data-is-service') === '1' || row.data('is-service') == 1;
                if (isService) return; // Skip service products

                let name = row.find('.product-title-text, .product-name-title, span.font-weight-bold').first().text().trim() || 'Product';
                let has_sub_unit = row.find('.has_sub_unit').val();
                let qtyInputEl = row.find('.quantity-input');
                if (qtyInputEl.length === 0) return;

                let related_by = parseInt(qtyInputEl.attr('data-related')) || 1;

                // Get stock from selected variation if exists
                let variation_select = row.find('select[name="variation_id[]"]');
                let stock = 0;
                let displayStock = "";

                if (variation_select.length > 0) {
                    let selectedOption = variation_select.find('option:selected');
                    let variationStock = parseFloat(selectedOption.attr('stock')) || 0;
                    stock = has_sub_unit === "true" ? variationStock * related_by : variationStock;
                    displayStock = variationStock + " (Variation)";
                } else {
                    // fallback to product stock
                    let stockText = qtyInputEl.attr('data-stock');
                    displayStock = stockText || '0';
                    let stock_qty = parseStockText(stockText, has_sub_unit, related_by);
                    stock = stock_qty * related_by;
                }

                // parse input quantity (supports pure grams e.g. 0 kg + 700 gm)
                let total_quantity = 0;
                if (has_sub_unit === 'true') {
                    let mainVal = parseFloat(row.find('.pos_main_qty, .main_qty').val()) || 0;
                    let subVal = parseFloat(row.find('.pos_sub_qty, .sub_qty').val()) || 0;
                    total_quantity = (mainVal * related_by) + subVal;
                } else {
                    let input = qtyInputEl.val();
                    let quantities = parseQuantityInput(input, related_by);
                    total_quantity = to_sub_unit(
                        quantities.main_qty,
                        quantities.sub_qty,
                        related_by,
                        has_sub_unit
                    );
                }

                // ✅ Block checkout if piece product has decimals
                let inputVal = qtyInputEl.val() || '';
                if (has_sub_unit !== 'true' && inputVal.toString().includes('.')) {
                    if (typeof window.toastMagic !== 'undefined') {
                        window.toastMagic.error(name + ": " + "{{ __('Only whole numbers allowed!') }}");
                    } else if (typeof iziToast !== 'undefined') {
                        iziToast.error({
                            title: "{{ __('Invalid Quantity!') }}",
                            message: name + ": " + "{{ __('Only whole numbers allowed!') }}",
                            position: "topRight",
                        });
                    } else {
                        alert(name + ": " + "{{ __('Only whole numbers allowed!') }}");
                    }
                    qtyInputEl.css('border', '2px solid red');
                    row.find('.stock-info-label').removeClass('text-muted').addClass('text-danger').css('font-weight', '600')
                        .html('⚠ Only whole numbers allowed!');
                    hasError = true;
                }

                // Block checkout if quantity is 0 or less
                if (total_quantity <= 0) {
                    if (typeof iziToast !== 'undefined') {
                        iziToast.error({
                            title: "{{ __('Invalid Quantity!') }}",
                            message: name + ": " + "{{ __('Quantity cannot be zero or empty!') }}",
                            position: "topRight",
                        });
                    } else {
                        alert(name + ": " + "{{ __('Quantity cannot be zero or empty!') }}");
                    }
                    qtyInputEl.css('border', '2px solid red');
                    row.find('.stock-info-label').removeClass('text-muted').addClass('text-danger').css('font-weight', '600')
                        .html('⚠ Quantity cannot be zero!');
                    hasError = true;
                }

                if (!isQuotationCreateMode && stock < total_quantity) {
                    let availDisplay = (has_sub_unit === 'true') ? (stock / related_by).toFixed(3) : stock;
                    
                    if (typeof window.toastMagic !== 'undefined') {
                        window.toastMagic.error(name + ": " + "{{ __('Not Enough Stock!') }} (" + "{{ __('Available: ') }}" + displayStock + ")");
                    } else if (typeof iziToast !== 'undefined') {
                        iziToast.error({
                            title: "{{ __('Not Enough Stock!') }}",
                            message: name + ": Available: " + displayStock,
                            position: "topRight",
                        });
                    } else {
                        alert("{{ __('Not Enough Stock!') }} " + name + ": Available: " + displayStock);
                    }
                    
                    // Highlight the input box with red border
                    qtyInputEl.css('border', '2px solid red');
                    row.find('.stock-info-label').removeClass('text-muted').addClass('text-danger').css('font-weight', '600')
                        .html('⚠ Not enough! Stock: ' + displayStock);

                    hasError = true;
                }
            });

            if (hasError) {
                e.preventDefault();
                // Restore Checkout button state if it was disabled/processing
                let checkoutBtn = $('#checkout');
                checkoutBtn.prop('disabled', false).html('<i class="fa-solid fa-check-double mr-1"></i> {{ __("PAY NOW (F12)") }}');
                return false;
            }
        });

        // Online Sale Modal Configuration Handlers
        $(document).on('click', '.online-sale-toggle-chk', function(e) {
            let isChecked = $(this).is(':checked');
            if (isChecked) {
                // Populate modal with currently saved values
                let currentCourier = $('.courier-select-val').val();
                let currentPlatform = $('.platform-select-val').val();
                let currentLink = $('.source-link-val').val();
                let currentCod = $('.cod-amount-val').val();

                if (currentCourier) $('#modal_online_courier').val(currentCourier);
                if (currentPlatform) $('#modal_online_platform').val(currentPlatform);
                if (currentLink) $('#modal_online_source_link').val(currentLink);

                if (!currentCod) {
                    let payable = parseFloat($('#payable_amount').val()) || 0;
                    let paid = parseFloat($('#paid_amount').val()) || 0;
                    let due = Math.max(0, payable - paid);
                    $('#modal_online_cod_amount').val(due > 0 ? due.toFixed(2) : payable.toFixed(2));
                } else {
                    $('#modal_online_cod_amount').val(currentCod);
                }

                $('#posOnlineSaleModal').modal('show');
            } else {
                // Reset online sale to Outlet
                $('.sale-type-hidden-val').val('Outlet');
                $('.courier-select-val').val('');
                $('.platform-select-val').val('');
                $('.source-link-val').val('');
                $('.cod-amount-val').val('');
                $('.online-details-badge').hide().text('');
            }
        });

        // Set Full Due COD helper button
        $(document).on('click', '#btn_set_cod_full', function() {
            let payable = parseFloat($('#payable_amount').val()) || 0;
            let paid = parseFloat($('#paid_amount').val()) || 0;
            let due = Math.max(0, payable - paid);
            $('#modal_online_cod_amount').val(due > 0 ? due.toFixed(2) : payable.toFixed(2));
        });

        // Apply Online Sale configuration from modal
        $(document).on('click', '#btn_save_online_sale', function() {
            let courier = $('#modal_online_courier').val();
            let platform = $('#modal_online_platform').val();
            let platformText = $('#modal_online_platform option:selected').text();
            let link = $('#modal_online_source_link').val();
            let cod = $('#modal_online_cod_amount').val();

            $('.sale-type-hidden-val').val('Online');
            $('.courier-select-val').val(courier);
            $('.platform-select-val').val(platform);
            $('.source-link-val').val(link);
            $('.cod-amount-val').val(cod);
            $('.online-sale-toggle-chk').prop('checked', true);

            let badgeText = courier || (platform ? platformText : 'Online');
            $('.online-details-badge').text(badgeText).show();

            $('#posOnlineSaleModal').modal('hide');
        });

        // Cancel / Reset Online Sale from modal
        $(document).on('click', '#btn_clear_online_sale', function() {
            $('#modal_online_courier').val('');
            $('#modal_online_platform').val('');
            $('#modal_online_source_link').val('');
            $('#modal_online_cod_amount').val('');

            $('.sale-type-hidden-val').val('Outlet');
            $('.courier-select-val').val('');
            $('.platform-select-val').val('');
            $('.source-link-val').val('');
            $('.cod-amount-val').val('');
            $('.online-sale-toggle-chk').prop('checked', false);
            $('.online-details-badge').hide().text('');

            $('#posOnlineSaleModal').modal('hide');
        });

        // Click on badge to re-open modal and edit online details
        $(document).on('click', '.online-details-badge', function(e) {
            e.stopPropagation();
            let currentCourier = $('.courier-select-val').val();
            let currentPlatform = $('.platform-select-val').val();
            let currentLink = $('.source-link-val').val();
            let currentCod = $('.cod-amount-val').val();

            $('#modal_online_courier').val(currentCourier);
            $('#modal_online_platform').val(currentPlatform);
            $('#modal_online_source_link').val(currentLink);
            $('#modal_online_cod_amount').val(currentCod);

            $('#posOnlineSaleModal').modal('show');
        });

        // Initialize Summernote on description textarea
        $(document).ready(function() {
            if ($.fn.summernote) {
                $('#edit_desc_textarea').summernote({
                    height: 180,
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'italic', 'underline', 'clear']],
                        ['fontname', ['fontname']],
                        ['fontsize', ['fontsize']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['insert', ['link', 'picture', 'table']],
                        ['view', ['fullscreen', 'codeview', 'help']]
                    ]
                });
            }
        });

        // Product description editing in POS
        $(document).on('click', '.edit-description-btn', function(e) {
            e.preventDefault();
            let productId = $(this).data('id');
            let productName = $(this).data('name');
            let currentRow = $(this).closest('tr');
            let currentDesc = currentRow.find('.product-desc-text').html() || '';

            $('#edit_desc_product_id').val(productId);
            if ($.fn.summernote && $('#edit_desc_textarea').data('summernote')) {
                $('#edit_desc_textarea').summernote('code', currentDesc);
            } else {
                $('#edit_desc_textarea').val(currentDesc);
            }
            $('#editProductDescModalLabel').text('{{ __("Edit Description of") }} ' + productName);
            $('#editProductDescModal').modal('show');
        });

        $('#save_product_desc_btn').on('click', function() {
            let productId = $('#edit_desc_product_id').val();
            let newDesc = ($.fn.summernote && $('#edit_desc_textarea').data('summernote')) ? $('#edit_desc_textarea').summernote('code') : $('#edit_desc_textarea').val();
            let url = "{{ route('product.update-description', 'my_id') }}".replace('my_id', productId);

            $.ajax({
                url: url,
                type: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    description: newDesc
                },
                success: function(response) {
                    if (response.status === 'success') {
                        // Update DOM row(s)
                        $('tr[data-product-id="' + productId + '"]').each(function() {
                            $(this).find('.product-desc-text').html(newDesc);
                        });

                        // Update localStorage pos-items
                        let posItems = localStorage.getItem(posCartStorageKey) ? JSON.parse(localStorage.getItem(posCartStorageKey)) : [];
                        posItems.forEach(function(item) {
                            if (item.product && item.product.id == productId) {
                                item.product.description = newDesc;
                            }
                        });
                        localStorage.setItem(posCartStorageKey, JSON.stringify(posItems));
                        
                        // Update localData array in memory
                        if (typeof localData !== 'undefined') {
                            localData.forEach(function(item) {
                                if (item.product && item.product.id == productId) {
                                    item.product.description = newDesc;
                                }
                            });
                        }

                        if (typeof window.toastMagic !== 'undefined') {
                            window.toastMagic.success(response.message);
                        } else if (typeof iziToast !== 'undefined') {
                            iziToast.success({
                                title: "{{ __('Success') }}",
                                message: response.message,
                                position: "topRight"
                            });
                        }

                        $('#editProductDescModal').modal('hide');
                    }
                },
                error: function(xhr) {
                    let errMsg = "{{ __('Something went wrong!') }}";
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errMsg = xhr.responseJSON.message;
                    }
                    if (typeof window.toastMagic !== 'undefined') {
                        window.toastMagic.error(errMsg);
                    } else if (typeof iziToast !== 'undefined') {
                        iziToast.error({
                            title: "{{ __('Error') }}",
                            message: errMsg,
                            position: "topRight"
                        });
                    }
                }
            });
        });

        @if(isset($preOrder))
        $(document).ready(function() {
            clearCart();
            $("#customer_id").val({{ $preOrder->customer_id }}).trigger('change');

            @if(request('convert_mode'))
                // ─── CONVERT TO SALE MODE ───
                // Stay in normal Sale mode (no pre-order checkbox)
                // Inject convert_mode + pre_order_id so controller marks pre_order as converted after sale
                if ($('#pre_order_convert_input').length === 0) {
                    $('#payment_form').append('<input type="hidden" name="pre_order_id" id="pre_order_convert_input" value="{{ $preOrder->id }}">');
                    $('#payment_form').append('<input type="hidden" name="convert_mode" value="1">');
                }

                // Show a notice banner at the top
                if ($('#convert-mode-banner').length === 0) {
                    $('body').prepend('<div id="convert-mode-banner" style="position:fixed;top:56px;left:0;right:0;z-index:9998;background:linear-gradient(90deg,#16a34a,#15803d);color:#fff;text-align:center;padding:8px 16px;font-weight:700;font-size:13px;letter-spacing:.3px;box-shadow:0 2px 8px rgba(0,0,0,.15);">🔄 {{ __("Converting Pre-Order") }} <strong>{{ $preOrder->pre_order_no }}</strong> {{ __("to Sale — Complete sale then submit") }}</div>');
                }
            @else
                // ─── EDIT PRE-ORDER MODE ───
                $('.online-sale-toggle-chk').prop('checked', true).trigger('change');
                $('.is-pre-order-chk').prop('checked', true).trigger('change');
                $('.sale-type-hidden-val, #sale_type').val('Pre-Order');

                @if(isset($preOrder->note) && $preOrder->note)
                    $('.note-input').val("{{ addslashes($preOrder->note) }}");
                @endif

                if ($('#pre_order_id_input').length === 0) {
                    $('#payment_form').append('<input type="hidden" name="pre_order_id" id="pre_order_id_input" value="{{ $preOrder->id }}">');
                }
            @endif

            @foreach($preOrder->items as $item)
                @php
                    $productWithStock = \App\Models\Product::with('unit', 'variations.size', 'variations.color')->find($item->product_id);
                    $varId = $item->product_variation_id ?? null;
                    $stock = 0;
                    if ($productWithStock && $productWithStock->is_service == 0) {
                        $stock = product_stock($productWithStock);
                    }
                    $variationsMapped = $productWithStock ? $productWithStock->variations->map(function($v) {
                        return [
                            'id'    => $v->id,
                            'size'  => $v->size->size ?? '',
                            'color' => $v->color->color ?? '',
                            'stock' => variation_stock($v->id),
                        ];
                    })->values()->toArray() : [];
                    $dataObj = [
                        'product'    => $productWithStock,
                        'stock_qty'  => $stock,
                        'variations' => $variationsMapped,
                    ];
                @endphp
                @if($productWithStock)
                (function() {
                    var itemData = {!! json_encode($dataObj) !!};
                    itemData.product.selling_price = {{ $item->unit_price }};
                    var varId = {{ $varId ?? 'null' }};

                    // Pass varId so variation is pre-selected in dropdown
                    // skipStockCheck=true so out-of-stock doesn't block edit mode
                    addProductToCard(itemData, null, varId, null, true);

                    let lastRow = $("#tbody tr").first();
                    let qtyInput = lastRow.find('.quantity-input');
                    if (qtyInput.length === 0) { qtyInput = lastRow.find('.main_qty'); }
                    qtyInput.val({{ $item->quantity }}).trigger('change');

                    // Also update main_qty hidden to correct quantity
                    lastRow.find('.main_qty').val({{ $item->quantity }});

                    // Recalculate subtotal
                    let rate = parseFloat(lastRow.find('.rate').val()) || {{ $item->unit_price }};
                    let qty  = {{ $item->quantity }};
                    let sub  = rate * qty;
                    lastRow.find('.sub_total').val(sub.toFixed(2));
                    lastRow.find('.sub_total_text').text(sub.toFixed(2));
                })();
                @endif
            @endforeach
        });
        @endif

        @if(isset($quotation))
        $(document).ready(function() {
            clearCart();
            $("#customer_id").val({{ $quotation->customer_id }}).trigger('change');
            
            @foreach($quotation->quotationItems as $item)
                @php
                    $productWithStock = \App\Models\Product::with('unit', 'variations.size', 'variations.color')->find($item->product_id);
                    $stock = 0;
                    if ($productWithStock && $productWithStock->is_service == 0) {
                        $stock = product_stock($productWithStock);
                    }
                    $variationsMapped = $productWithStock ? $productWithStock->variations->map(function($v) {
                        return [
                            'id'    => $v->id,
                            'size'  => $v->size->size ?? '',
                            'color' => $v->color->color ?? '',
                            'stock' => variation_stock($v->id),
                        ];
                    })->values()->toArray() : [];
                    $dataObj = [
                        'product'    => $productWithStock,
                        'stock_qty'  => $stock,
                        'variations' => $variationsMapped,
                    ];
                @endphp
                
                @if($productWithStock)
                (function() {
                    var itemData = {!! json_encode($dataObj) !!};
                    itemData.product.selling_price = {{ $item->rate }};
                    
                    addProductToCard(itemData, null, "{{ $item->product_variation_id }}");
                    
                    let lastRow = $("#tbody tr").first();
                    let qtyInput = lastRow.find('.quantity-input');
                    if (qtyInput.length === 0) {
                        qtyInput = lastRow.find('.main_qty');
                    }
                    qtyInput.val({{ $item->main_qty }}).trigger('change');
                    lastRow.find('.product_discount').val({{ $item->product_discount ?? 0 }}).trigger('change');
                })();
                @endif
            @endforeach
        });
        @endif

        $(document).on('click', '.add-vehicle-btn', function() {
            var modal = $(this).closest('.modal');
            var container = modal.find('.vehicle-container');
            var firstBlock = container.find('.vehicle-block').first();
            var clone = firstBlock.clone();
            
            clone.find('input').val('');
            clone.find('.remove-vehicle-btn').show();
            container.append(clone);
        });

        $(document).on('click', '.btn-pre-order-submit', function(e) {
            e.preventDefault();

            var custId = $('#customer_id').val();
            if (!custId || custId == 1) {
                alert("Unknown Customer cannot place a Pre-Order. Please select a registered customer.");
                return false;
            }

            // ── Edit Mode: pre_order_id_input exists → UPDATE existing pre-order ──
            var preOrderId = $('#pre_order_id_input').val();
            if (preOrderId) {
                // Gather items from cart
                var items = [];
                $('#tbody tr').each(function() {
                    var row = $(this);
                    var productId = row.find('[name^="product_id"]').val();
                    if (!productId) return;
                    var variationId = row.find('[name^="product_variation_id"]').val() || null;
                    var qty = row.find('.quantity-input, .main_qty').val() || 1;
                    var price = row.find('[name^="selling_price"], .unit_price_input').val() || 0;
                    var discount = row.find('[name^="discount"], .discount_input').val() || 0;
                    var imei = row.find('.imei_input').val() || '';
                    items.push({
                        product_id: productId,
                        product_variation_id: variationId,
                        quantity: qty,
                        unit_price: price,
                        discount: discount,
                        imei: imei
                    });
                });

                if (items.length === 0) {
                    alert("No items in cart. Please add products before updating.");
                    return false;
                }

                var note = $('.note-input').val() || '';
                var customerId = custId;

                // Create and submit a form to pre-orders.update
                var $form = $('<form method="POST" action="/pre-order/update/' + preOrderId + '"></form>');
                $form.append($('<input type="hidden" name="_token">').val($('meta[name="csrf-token"]').attr('content')));
                $form.append($('<input type="hidden" name="_method" value="POST">'));
                $form.append($('<input type="hidden" name="customer_id">').val(customerId));
                $form.append($('<input type="hidden" name="note">').val(note));

                $.each(items, function(i, item) {
                    $form.append($('<input type="hidden">').attr('name', 'items[' + i + '][product_id]').val(item.product_id));
                    $form.append($('<input type="hidden">').attr('name', 'items[' + i + '][product_variation_id]').val(item.product_variation_id || ''));
                    $form.append($('<input type="hidden">').attr('name', 'items[' + i + '][quantity]').val(item.quantity));
                    $form.append($('<input type="hidden">').attr('name', 'items[' + i + '][unit_price]').val(item.unit_price));
                    $form.append($('<input type="hidden">').attr('name', 'items[' + i + '][discount]').val(item.discount));
                    $form.append($('<input type="hidden">').attr('name', 'items[' + i + '][imei]').val(item.imei));
                });

                $('body').append($form);
                $form.submit();
                return;
            }

            // ── New Pre-Order: open payment modal ──
            $('.online-sale-toggle-chk').prop('checked', true).trigger('change');
            $('.is-pre-order-chk').prop('checked', true).trigger('change');
            $('#payment_modal').modal('show');
        });



        $(document).on('change', '.is-pre-order-chk', function() {
            var isChecked = $(this).is(':checked');
            if (isChecked) {
                var custId = $('#customer_id').val();
                if (!custId || custId == 1) {
                    alert("Unknown Customer cannot place a Pre-Order. Please select a registered customer.");
                    $('.is-pre-order-chk').prop('checked', false);
                    $('.sale-type-hidden-val, #sale_type').val('Outlet');
                    return false;
                }
                $('.is-pre-order-chk').prop('checked', true);
                $('.sale-type-hidden-val, #sale_type').val('Pre-Order');
            } else {
                $('.is-pre-order-chk').prop('checked', false);
                var isOnlineChecked = $('.online-sale-toggle-chk').is(':checked');
                $('.sale-type-hidden-val, #sale_type').val(isOnlineChecked ? 'Online' : 'Outlet');
            }
        });

        var isPreOrderSubmitting = false;

        $(document).on('submit', '#payment_form', function(e) {
            var saleType = $('.sale-type-hidden-val').val() || $('#sale_type').val();
            var isPreOrderChecked = $('.is-pre-order-chk:checked').length > 0;

            if (saleType === 'Pre-Order' || isPreOrderChecked) {
                e.preventDefault();

                if (isPreOrderSubmitting) {
                    return false;
                }

                var customerId = $('#customer_id').val();
                if (!customerId || customerId == 1) {
                    alert("Unknown Customer cannot place a Pre-Order. Please select a registered customer.");
                    return false;
                }

                var rowCount = $('#tbody tr').length;
                if (rowCount < 1) {
                    alert("Please select at least one product for Pre-Order.");
                    return false;
                }

                isPreOrderSubmitting = true;
                var submitBtns = $('#checkout, .full_pay_btn, .full_due_btn, .btn-pre-order-submit');
                submitBtns.prop('disabled', true);

                var formData = $(this).serializeArray();
                formData = formData.filter(function(i) { return i.name !== 'sale_type'; });
                formData.push({ name: 'sale_type', value: 'Pre-Order' });

                $.ajax({
                    url: "{{ route('pre-orders.store') }}",
                    method: "POST",
                    data: $.param(formData),
                    success: function(res) {
                        if (res.status == 'success') {
                            // Direct 1-click redirect to Pre-Order List!
                            window.location.href = "{{ route('pre-orders.index') }}";
                        } else {
                            isPreOrderSubmitting = false;
                            submitBtns.prop('disabled', false);
                            alert(res.message || "Failed to place Pre-Order.");
                        }
                    },
                    error: function(xhr) {
                        isPreOrderSubmitting = false;
                        submitBtns.prop('disabled', false);
                        var msg = "Failed to create Pre-Order.";
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        }
                        alert(msg);
                    }
                });
                return false;
            }
        });

        // Helper to reliably trigger toast notifications in POS
        function triggerPosToast(msg, type) {
            type = type || 'success';
            if (typeof window.toastMagic !== 'undefined' && window.toastMagic) {
                if (type === 'success') window.toastMagic.success(msg);
                else if (type === 'error') window.toastMagic.error(msg);
                else if (type === 'warning') window.toastMagic.warning(msg);
                else window.toastMagic.info(msg);
            } else if (typeof ToastMagic !== 'undefined') {
                var tm = new ToastMagic();
                if (type === 'success') tm.success(msg);
                else if (type === 'error') tm.error(msg);
                else if (type === 'warning') tm.warning(msg);
                else tm.info(msg);
            } else if (typeof iziToast !== 'undefined' && iziToast) {
                if (type === 'success') iziToast.success({ title: msg, position: "topRight", timeout: 2500 });
                else if (type === 'error') iziToast.error({ title: msg, position: "topRight", timeout: 2500 });
                else iziToast.info({ title: msg, position: "topRight", timeout: 2500 });
            } else if (typeof toastr !== 'undefined' && toastr) {
                if (type === 'success') toastr.success(msg);
                else if (type === 'error') toastr.error(msg);
                else toastr.info(msg);
            }
        }

        // POS Invoice Note Popup Handlers
        $(document).on('click', '.btn-pos-note-trigger', function(e) {
            e.preventDefault();
            let currentNote = $('.pos-invoice-note-field').first().val() || '';
            $('#modal_pos_invoice_note_textarea').val(currentNote);
            $('#posInvoiceNoteModal').modal('show');
        });

        $('#posInvoiceNoteModal').on('shown.bs.modal', function () {
            $('#modal_pos_invoice_note_textarea').focus();
        });

        $(document).on('click', '#btn_save_pos_invoice_note', function(e) {
            var noteVal = $('#modal_pos_invoice_note_textarea').val();
            var noteText = (typeof noteVal === 'string') ? noteVal.trim() : '';
            $('.pos-invoice-note-field, .note-input').val(noteText);
            
            if (noteText.length > 0) {
                $('.pos-note-badge').show();
                $('.btn-pos-note-trigger').css({
                    'background': '#eff6ff',
                    'border-color': '#93c5fd',
                    'color': '#1d4ed8'
                }).attr('title', 'Note: ' + noteText);

                triggerPosToast("{{ __('Invoice Note saved successfully!') }}", 'success');
            } else {
                $('.pos-note-badge').hide();
                $('.btn-pos-note-trigger').css({
                    'background': '#ffffff',
                    'border-color': '#cbd5e1',
                    'color': '#334155'
                }).attr('title', '{{ __("Invoice Note") }}');

                triggerPosToast("{{ __('Invoice Note cleared.') }}", 'info');
            }
            
            $('#posInvoiceNoteModal').modal('hide');
        });

        $(document).on('click', '#btn_clear_pos_invoice_note', function(e) {
            e.preventDefault();
            $('#modal_pos_invoice_note_textarea').val('').focus();
            triggerPosToast("{{ __('Note text cleared') }}", 'info');
        });

        // Initialize button badge on page load if note exists
        $(document).ready(function() {
            let initialNote = $('.pos-invoice-note-field').first().val() || '';
            if (initialNote.trim().length > 0) {
                $('.pos-note-badge').show();
                $('.btn-pos-note-trigger').css({
                    'background': '#eff6ff',
                    'border-color': '#93c5fd',
                    'color': '#1d4ed8'
                }).attr('title', 'Note: ' + initialNote);
            }
        });

        $(document).on('click', '.remove-vehicle-btn', function() {
            $(this).closest('.vehicle-block').remove();
        });
    </script>

    @if(env('APP_MOBILE_SCANNER') == 'yes')
    <script src="https://unpkg.com/html5-qrcode"></script>
    <script>
        $(document).ready(function() {
            let html5QrcodeScanner = null;

            $(document).on('click', '.btn-scan-camera', function() {
                $('#cameraScannerModal').modal('show');
                
                setTimeout(() => {
                    if (!html5QrcodeScanner) {
                        html5QrcodeScanner = new Html5Qrcode("reader");
                    }
                    
                    const config = { 
                        fps: 10, 
                        qrbox: function(width, height) {
                            let minSize = Math.min(width, height);
                            let size = Math.floor(minSize * 0.7);
                            return { width: size, height: Math.floor(size * 0.6) };
                        },
                        aspectRatio: 1.0
                    };
                    
                    html5QrcodeScanner.start(
                        { facingMode: "environment" },
                        config,
                        onScanSuccess,
                        onScanFailure
                    ).catch(err => {
                        console.error("Error starting camera scanner: ", err);
                        iziToast.error({
                            title: "{{ __('Camera Error') }}",
                            message: "{{ __('Could not access camera. Please allow camera permissions.') }}",
                            position: "topRight"
                        });
                        $('#cameraScannerModal').modal('hide');
                    });
                }, 400);
            });

            function onScanSuccess(decodedText, decodedResult) {
                iziToast.success({
                    title: "{{ __('Scanned successfully') }}",
                    message: decodedText,
                    position: "topRight",
                    timeout: 1000
                });
                
                stopScanner();
                $('#cameraScannerModal').modal('hide');
                
                let $searchBox = $(".product_search");
                $searchBox.val(decodedText);
                $searchBox.autocomplete("search", decodedText);
            }

            function onScanFailure(error) {
                // Ignore silent failures for QR detection
            }

            function stopScanner() {
                if (html5QrcodeScanner && html5QrcodeScanner.isScanning) {
                    html5QrcodeScanner.stop().then(() => {
                        console.log("Camera scanner stopped.");
                    }).catch(err => {
                        console.error("Error stopping scanner: ", err);
                    });
                }
            }

            $('#cameraScannerModal').on('hidden.bs.modal', function () {
                stopScanner();
            });
        });
    </script>
    @endif

    <!-- Mobile 2-Step POS Mode Controller (1: Products -> 2: Cart & Checkout) -->
    <script>
        function updateMobileCartCounters() {
            var count = parseInt($('.total_item').first().text()) || 0;
            var payAmt = $('.payable_amount').first().text() || '0.00';
            $('.mobile-cart-badge, .cart-pill-badge').text(count);
            
            if ($(window).width() <= 991) {
                var isCartOpen = $('#pos-row-container').hasClass('show-mobile-cart') || $('#pos-row-container-alt').hasClass('show-mobile-cart');
                if (!isCartOpen && count > 0) {
                    $('#mobile-floating-cart-bar').css('display', 'flex');
                } else {
                    $('#mobile-floating-cart-bar').hide();
                }
            } else {
                $('#mobile-floating-cart-bar').hide();
            }
        }

        function switchMobilePosMode(mode) {
            if ($(window).width() > 991) {
                $('#pos-row-container, #pos-row-container-alt').removeClass('show-mobile-cart');
                $('#mobile-floating-cart-bar').hide();
                return;
            }

            if (mode === 'cart') {
                closeCategoryCatalogModal();
                $('#pos-row-container, #pos-row-container-alt').addClass('show-mobile-cart');
                $('.btn-mob-tab-products').removeClass('active');
                $('.btn-mob-tab-cart').addClass('active');
                $('#mobile-floating-cart-bar').hide();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                $('.btn-mob-tab-cart').removeClass('active');
                $('.btn-mob-tab-products').addClass('active');
                openCategoryCatalogModal();
                updateMobileCartCounters();
            }
        }

        $(document).ready(function() {
            // Initial setup for mobile POS: start cleanly on Cart/POS with Catalog popup closed
            if ($(window).width() <= 991) {
                switchMobilePosMode('cart');
            }

            $(window).on('resize', function() {
                if ($(window).width() > 991) {
                    $('#pos-row-container, #pos-row-container-alt').removeClass('show-mobile-cart');
                    $('#category-sidebar, #category-sidebar-alt').removeClass('catalog-modal-open');
                    $('body').removeClass('catalog-body-locked');
                    $('#mobile-floating-cart-bar').hide();
                } else {
                    if ($('.sidebar-pos-col.catalog-modal-open').length) {
                        $('.btn-mob-tab-cart').removeClass('active');
                        $('.btn-mob-tab-products').addClass('active');
                    } else {
                        $('#pos-row-container, #pos-row-container-alt').addClass('show-mobile-cart');
                        $('.btn-mob-tab-products').removeClass('active');
                        $('.btn-mob-tab-cart').addClass('active');
                    }
                }
            });

            // Observe cart changes to update floating bar visibility & counters
            const observer = new MutationObserver(function() {
                setTimeout(function() {
                    updateMobileCartCounters();
                }, 100);
            });

            const tbodyElem = document.getElementById('tbody');
            if (tbodyElem) {
                observer.observe(tbodyElem, { childList: true, subtree: true });
            }
        });
    </script>
@endpush

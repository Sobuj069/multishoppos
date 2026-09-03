@extends('backend.layouts.master')
@section('page-title', __('Dashboard'))

@push('css')
<style>
    /* ==========================================================================
       SMCLOUD IT ENTERPRISE DASHBOARD (PURPLE & CLOUD ORANGE)
       ========================================================================== */
    :root {
        --dash-primary-purple: #7c3aed;
        --dash-primary-gradient: linear-gradient(135deg, #7c3aed 0%, #9333ea 100%);
        --dash-primary-orange: #ff6b00;
        --dash-orange-gradient: linear-gradient(135deg, #ff6b00 0%, #f97316 100%);
        --dash-navy: #0c0a1f;
        --dash-navy-gradient: linear-gradient(135deg, #0c0a1f 0%, #1e1b4b 100%);
        --dash-teal: #059669;
        --dash-teal-gradient: linear-gradient(135deg, #059669 0%, #047857 100%);
        --dash-card-bg: #ffffff;
        --dash-card-border: #e2e8f0;
        --dash-text-dark: #0f172a;
        --dash-text-muted: #64748b;
    }

    .dark-theme {
        --dash-card-bg: #130f2e;
        --dash-card-border: #231d4d;
        --dash-text-dark: #f8fafc;
        --dash-text-muted: #94a3b8;
    }

    .pos-dash-wrapper {
        color: var(--dash-text-dark);
        padding-bottom: 2rem;
    }

    /* Card styling */
    .modern-card {
        background: var(--dash-card-bg);
        border: 1px solid var(--dash-card-border);
        border-radius: 12px;
        box-shadow: 0 1px 3px 0 rgba(15, 23, 42, 0.04);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        margin-bottom: 1.5rem;
        overflow: hidden;
    }
    .modern-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(124, 58, 237, 0.08);
    }
    .modern-card-header {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid var(--dash-card-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .modern-card-title {
        font-size: 0.92rem;
        font-weight: 700;
        color: var(--dash-text-dark);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .modern-card-subtitle {
        font-size: 0.75rem;
        color: var(--dash-text-muted);
        margin: 0;
        font-weight: 500;
    }
    .modern-card-body {
        padding: 1.25rem;
    }

    /* Hero Command Header */
    .hero-dash-header {
        background: var(--dash-card-bg);
        border: 1px solid var(--dash-card-border);
        border-radius: 14px;
        box-shadow: 0 2px 10px rgba(124, 58, 237, 0.04);
        margin-bottom: 1.5rem;
        overflow: hidden;
        border-left: 4px solid #7c3aed;
    }
    .hero-dash-top {
        padding: 1.25rem 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        border-bottom: 1px solid var(--dash-card-border);
    }
    .hero-dash-bottom {
        padding: 0.75rem 1.5rem;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
    }
    .dark-theme .hero-dash-bottom {
        background: #0c0a1f;
    }
    
    .hero-user-badge {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background: #f5f3ff;
        color: #7c3aed;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        margin-right: 14px;
        flex-shrink: 0;
        box-shadow: 0 2px 8px rgba(124, 58, 237, 0.15);
    }
    .dark-theme .hero-user-badge {
        background: rgba(139, 92, 246, 0.15);
        color: #a78bfa;
    }

    .hero-title {
        font-size: 1.2rem;
        font-weight: 800;
        margin: 0;
        line-height: 1.2;
        color: var(--dash-text-dark);
    }
    .hero-title span {
        color: #7c3aed;
    }
    .dark-theme .hero-title span {
        color: #a78bfa;
    }
    .hero-subtitle {
        font-size: 0.8rem;
        font-weight: 500;
        color: var(--dash-text-muted);
        margin-top: 3px;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    /* Summary Report Modal Trigger Button */
    .btn-summary-modal-trigger {
        background: #ffffff !important;
        color: #1e293b !important;
        font-weight: 700 !important;
        font-size: 0.82rem !important;
        padding: 0.45rem 0.95rem !important;
        border-radius: 9px !important;
        border: 1.5px solid #e2e8f0 !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04) !important;
        transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
        cursor: pointer !important;
    }
    .btn-summary-modal-trigger:hover {
        background: #f0fdf4 !important;
        border-color: #10b981 !important;
        color: #047857 !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2) !important;
    }
    .dark-theme .btn-summary-modal-trigger {
        background: #130f2e !important;
        border-color: rgba(255, 255, 255, 0.1) !important;
        color: #f1f5f9 !important;
    }
    .dark-theme .btn-summary-modal-trigger:hover {
        background: rgba(16, 185, 129, 0.15) !important;
        border-color: #10b981 !important;
        color: #34d399 !important;
    }

    /* Segmented Filter Pills */
    .segmented-filter-nav {
        display: inline-flex;
        background: #f1f5f9;
        padding: 3px;
        border-radius: 8px;
        gap: 2px;
    }
    .dark-theme .segmented-filter-nav {
        background: #130f2e;
    }
    .segmented-filter-btn {
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--dash-text-muted);
        padding: 0.35rem 0.85rem;
        border-radius: 6px;
        text-decoration: none !important;
        transition: all 0.2s ease;
        white-space: nowrap;
        display: inline-block;
    }
    .segmented-filter-btn:hover {
        color: #7c3aed;
        background: rgba(255, 255, 255, 0.8);
    }
    .segmented-filter-btn.active {
        background: #7c3aed !important;
        color: #ffffff !important;
        box-shadow: 0 2px 8px rgba(124, 58, 237, 0.3);
    }
    .dark-theme .segmented-filter-btn.active {
        background: #8b5cf6 !important;
        color: #ffffff !important;
    }

    /* Quick Action Button */
    .btn-pos-quick {
        background: linear-gradient(135deg, #7c3aed 0%, #ff6b00 100%) !important;
        color: #ffffff !important;
        font-weight: 700;
        font-size: 0.8rem;
        padding: 0.55rem 1.15rem;
        border-radius: 8px;
        border: none;
        box-shadow: 0 4px 12px rgba(124, 58, 237, 0.3);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none !important;
        transition: all 0.2s ease;
    }
    .btn-pos-quick:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(255, 107, 0, 0.4);
    }

    /* Dual-tier Hero KPI Cards */
    .kpi-hero-card {
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--dash-card-border);
        background: var(--dash-card-bg);
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        margin-bottom: 1.5rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .kpi-hero-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(124, 58, 237, 0.1);
    }
    .kpi-hero-top {
        padding: 1rem 1.25rem;
        color: #ffffff !important;
    }
    .kpi-hero-top.orange { 
        background: linear-gradient(135deg, #ff6b00 0%, #f97316 100%) !important; 
        color: #ffffff !important;
    }
    .kpi-hero-top.navy { 
        background: linear-gradient(135deg, #0c0a1f 0%, #1e1b4b 100%) !important; 
        color: #ffffff !important;
    }
    .kpi-hero-top.teal { 
        background: linear-gradient(135deg, #059669 0%, #047857 100%) !important; 
        color: #ffffff !important;
    }
    .kpi-hero-top.purple { 
        background: linear-gradient(135deg, #7c3aed 0%, #9333ea 100%) !important; 
        color: #ffffff !important;
    }

    .kpi-hero-top-label {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #ffffff !important;
        opacity: 0.95;
    }
    .kpi-hero-top-val {
        font-size: 1.5rem;
        font-weight: 800;
        letter-spacing: -0.5px;
        margin-top: 0.25rem;
        line-height: 1.2;
        color: #ffffff !important;
    }
    .kpi-hero-badge {
        font-size: 0.65rem;
        font-weight: 700;
        padding: 0.2rem 0.55rem;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.25);
        color: #ffffff;
        backdrop-filter: blur(4px);
    }

    .kpi-hero-bottom {
        padding: 0.9rem 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: var(--dash-card-bg);
    }
    .kpi-hero-bottom-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--dash-text-muted);
        text-transform: uppercase;
    }
    .kpi-hero-bottom-val {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--dash-text-dark);
        margin-top: 0.15rem;
    }
    .kpi-hero-link-btn {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        text-decoration: none !important;
    }
    .kpi-hero-link-btn.orange { background: #fff7ed; color: #ff6b00; }
    .kpi-hero-link-btn.orange:hover { background: #ff6b00; color: #fff; }
    .kpi-hero-link-btn.navy { background: #f1f5f9; color: #1e1b4b; }
    .kpi-hero-link-btn.navy:hover { background: #1e1b4b; color: #fff; }
    .kpi-hero-link-btn.teal { background: #ecfdf5; color: #059669; }
    .kpi-hero-link-btn.teal:hover { background: #059669; color: #fff; }
    .kpi-hero-link-btn.purple { background: #f5f3ff; color: #7c3aed; }
    .kpi-hero-link-btn.purple:hover { background: #7c3aed; color: #fff; }

    /* Mini Stats Box */
    .mini-stat-box {
        background: #f8fafc;
        border: 1px solid var(--dash-card-border);
        border-radius: 10px;
        padding: 0.75rem;
        text-align: center;
    }
    .dark-theme .mini-stat-box { background: #0c0a1f; }
    .mini-stat-title {
        font-size: 0.68rem;
        font-weight: 700;
        color: var(--dash-text-muted);
        text-transform: uppercase;
    }
    .mini-stat-val {
        font-size: 1.15rem;
        font-weight: 800;
        color: var(--dash-text-dark);
        margin-top: 0.2rem;
    }

    /* Product & List items */
    .dash-list-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.65rem 0.75rem;
        background: #f8fafc;
        border: 1px solid var(--dash-card-border);
        border-radius: 10px;
        margin-bottom: 0.6rem;
        transition: background 0.15s ease;
    }
    .dark-theme .dash-list-item { background: #0c0a1f; }
    .dash-list-item:hover {
        background: #f5f3ff;
    }
    .dash-thumb {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        object-fit: contain;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        flex-shrink: 0;
    }

    /* Status Pills */
    .dash-pill {
        font-size: 0.68rem;
        font-weight: 700;
        padding: 0.2rem 0.6rem;
        border-radius: 6px;
        display: inline-block;
    }
    .dash-pill-green { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
    .dash-pill-amber { background: #fff7ed; color: #c2410c; border: 1px solid #fed7aa; }
    .dash-pill-rose { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
    .dash-pill-orange { background: #fff7ed; color: #c2410c; border: 1px solid #fed7aa; }
    .dash-pill-purple { background: #f5f3ff; color: #6d28d9; border: 1px solid #ddd6fe; }

    /* Alert Banner */
    .dash-alert-strip {
        background: #fff7ed;
        border: 1px solid #fed7aa;
        color: #c2410c;
        border-radius: 10px;
        padding: 0.6rem 1rem;
        font-size: 0.8rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .dark-theme .dash-alert-strip {
        background: rgba(255, 107, 0, 0.12);
        border-color: rgba(255, 107, 0, 0.25);
        color: #fdba74;
    }

    /* Summary & Operations 10-Grid Cards */
    .summary-op-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.9rem 1.15rem;
        background: #f8fafc;
        border: 1px solid var(--dash-card-border);
        border-radius: 12px;
        text-decoration: none !important;
        transition: all 0.2s ease;
        height: 100%;
    }
    .dark-theme .summary-op-card { background: #0c0a1f; }
    .summary-op-card:hover {
        background: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(124, 58, 237, 0.08);
        border-color: #ddd6fe;
    }
    .summary-op-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        margin-right: 12px;
        flex-shrink: 0;
    }
    .summary-op-icon.red { background: #fef2f2; color: #dc2626; }
    .summary-op-icon.rose { background: #fef2f2; color: #e11d48; }
    .summary-op-icon.orange { background: #fff7ed; color: #ff6b00; }
    .summary-op-icon.green { background: #ecfdf5; color: #059669; }
    .summary-op-icon.purple { background: #f5f3ff; color: #7c3aed; }
    .summary-op-icon.indigo { background: #f5f3ff; color: #7c3aed; }
    .summary-op-icon.amber { background: #fff7ed; color: #ff6b00; }
    .summary-op-icon.fuchsia { background: #fae8ff; color: #c026d3; }
    .summary-op-icon.cyan { background: #f0f9ff; color: #0284c7; }
    .summary-op-icon.slate { background: #f1f5f9; color: #1e1b4b; }

    .summary-op-label {
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--dash-text-muted);
    }
    .summary-op-val {
        font-size: 1.15rem;
        font-weight: 800;
        margin-top: 0.15rem;
        line-height: 1.2;
    }
    .summary-op-arrow {
        font-size: 0.85rem;
        color: #94a3b8;
        transition: transform 0.2s ease;
    }
    .summary-op-card:hover .summary-op-arrow {
        transform: translateX(4px);
        color: #7c3aed;
    }

    /* Top Categories Item */
    .dash-cat-item {
        padding: 0.75rem 0.85rem;
        background: #f8fafc;
        border: 1px solid var(--dash-card-border);
        border-radius: 10px;
        transition: all 0.2s ease;
    }
    .dark-theme .dash-cat-item { background: #0c0a1f; }
    .dash-cat-item:hover {
        background: #ffffff;
        border-color: #ddd6fe;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(124, 58, 237, 0.06);
    }
    .dash-cat-icon {
        width: 28px;
        height: 28px;
        border-radius: 6px;
        background: #f5f3ff;
        color: #7c3aed;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        flex-shrink: 0;
    }
    .dark-theme .dash-cat-icon {
        background: rgba(124, 58, 237, 0.2);
        color: #a78bfa;
    }

    /* Quick Action Tiles */
    .dash-quick-tile {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 1rem 0.5rem;
        border-radius: 10px;
        border: 1px solid var(--dash-card-border);
        text-decoration: none !important;
        font-size: 0.76rem;
        font-weight: 700;
        transition: all 0.2s ease;
        text-align: center;
        height: 100%;
    }
    .dash-quick-tile.purple { background: #f5f3ff; border-color: #ddd6fe; color: #7c3aed; }
    .dash-quick-tile.purple:hover { background: #7c3aed; color: #ffffff; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(124, 58, 237, 0.25); }
    
    .dash-quick-tile.orange { background: #fff7ed; border-color: #fed7aa; color: #ff6b00; }
    .dash-quick-tile.orange:hover { background: #ff6b00; color: #ffffff; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(255, 107, 0, 0.25); }
    
    .dash-quick-tile.red { background: #fef2f2; border-color: #fecaca; color: #ef4444; }
    .dash-quick-tile.red:hover { background: #ef4444; color: #ffffff; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(239, 68, 68, 0.25); }
    
    .dash-quick-tile.green { background: #ecfdf5; border-color: #a7f3d0; color: #059669; }
    .dash-quick-tile.green:hover { background: #059669; color: #ffffff; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25); }

    /* Online Order Stat Tiles */
    .dash-order-stat-tile {
        padding: 0.85rem 0.5rem;
        border-radius: 10px;
        border: 1px solid var(--dash-card-border);
        transition: all 0.2s ease;
    }
    .dash-order-stat-tile:hover {
        transform: translateY(-2px);
    }
    .dash-order-stat-tile.purple { background: #f5f3ff; border-color: #ddd6fe; color: #7c3aed; }
    .dash-order-stat-tile.orange { background: #fff7ed; border-color: #fed7aa; color: #ff6b00; }
    .dash-order-stat-tile.blue   { background: #f0f9ff; border-color: #bae6fd; color: #0284c7; }
    .dash-order-stat-tile.green  { background: #ecfdf5; border-color: #a7f3d0; color: #059669; }
    .dash-order-stat-tile.slate  { background: #f8fafc; border-color: #e2e8f0; color: #475569; }
    .dash-order-stat-tile.amber  { background: #fffbeb; border-color: #fde68a; color: #d97706; }
    .dash-order-stat-tile.rose   { background: #fef2f2; border-color: #fecaca; color: #e11d48; }

    .dash-order-label {
        font-size: 0.65rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        opacity: 0.9;
        margin-bottom: 0.25rem;
    }
    .dash-order-val {
        font-size: 1.3rem;
        font-weight: 800;
        line-height: 1;
    }

    /* ==========================================================================
       MOBILE RESPONSIVENESS & ADAPTIVE LAYOUT (< 992px, < 768px, < 576px)
       ========================================================================== */
    @media (max-width: 991px) {
        .hero-dash-top {
            flex-direction: column;
            align-items: stretch !important;
            gap: 1rem;
            padding: 1.1rem 1.25rem;
        }
        .hero-dash-top > .d-flex:last-child {
            width: 100%;
            justify-content: space-between;
        }
        .date-range-box {
            flex: 1;
            min-width: 0;
            justify-content: space-between;
        }
    }

    @media (max-width: 768px) {
        .pos-dash-wrapper {
            padding-bottom: 4.5rem;
        }
        .hero-dash-header {
            border-radius: 12px;
            margin-bottom: 1rem;
        }
        .hero-dash-top {
            padding: 0.9rem;
            gap: 0.85rem;
        }
        .hero-user-badge {
            width: 40px;
            height: 40px;
            font-size: 1.05rem;
            margin-right: 10px;
            border-radius: 10px;
        }
        .hero-title {
            font-size: 1.05rem;
        }
        .hero-subtitle {
            font-size: 0.72rem;
            gap: 6px;
        }
        .hero-dash-top > .d-flex:last-child {
            flex-direction: column;
            gap: 8px;
            width: 100%;
        }
        .date-range-box {
            width: 100%;
            flex-wrap: wrap;
            padding: 6px 8px;
            gap: 4px;
        }
        .date-input-field {
            width: calc(50% - 15px) !important;
            min-width: 80px;
            font-size: 0.74rem !important;
            padding: 3px !important;
        }
        .btn-summary-report {
            width: 100%;
            justify-content: center;
            margin-top: 4px;
            padding: 0.45rem 0.75rem !important;
            font-size: 0.75rem !important;
        }
        .btn-pos-quick {
            width: 100%;
            justify-content: center;
            padding: 0.5rem 1rem !important;
            font-size: 0.78rem !important;
        }
        .hero-dash-bottom {
            padding: 0.65rem 0.85rem;
            flex-direction: column;
            align-items: stretch !important;
            gap: 0.65rem;
        }
        .segmented-filter-nav {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            padding: 3px;
            display: flex;
            justify-content: flex-start;
        }
        .segmented-filter-nav::-webkit-scrollbar {
            display: none;
        }
        .segmented-filter-btn {
            flex-shrink: 0;
            padding: 0.35rem 0.65rem;
            font-size: 0.72rem;
        }
        .modern-card {
            margin-bottom: 1rem;
            border-radius: 10px;
        }
        .modern-card-header {
            padding: 0.75rem 0.9rem;
        }
        .modern-card-title {
            font-size: 0.84rem;
        }
        .modern-card-subtitle {
            font-size: 0.7rem;
        }
        .modern-card-body {
            padding: 0.85rem;
        }
        .modern-card-body[style*="height: 310px"] {
            height: 240px !important;
        }
        .modern-card-body[style*="height: 280px"] {
            height: 220px !important;
        }
        .mini-stat-box {
            padding: 0.5rem 0.25rem;
        }
        .mini-stat-title {
            font-size: 0.6rem;
        }
        .mini-stat-val {
            font-size: 0.95rem;
        }
    }

    @media (max-width: 576px) {
        .kpi-hero-card {
            margin-bottom: 0.75rem;
            border-radius: 10px;
        }
        .kpi-hero-top {
            padding: 0.75rem 0.85rem;
        }
        .kpi-hero-top-label {
            font-size: 0.7rem;
        }
        .kpi-hero-top-val {
            font-size: 1.25rem;
            margin-top: 0.15rem;
        }
        .kpi-hero-bottom {
            padding: 0.65rem 0.85rem;
        }
        .kpi-hero-bottom-label {
            font-size: 0.68rem;
        }
        .kpi-hero-bottom-val {
            font-size: 1.05rem;
        }
        .kpi-hero-link-btn {
            width: 30px;
            height: 30px;
            font-size: 0.78rem;
        }
        .summary-op-card {
            padding: 0.65rem 0.75rem;
            border-radius: 10px;
        }
        .summary-op-icon {
            width: 36px;
            height: 36px;
            font-size: 0.95rem;
            margin-right: 8px;
            border-radius: 8px;
        }
        .summary-op-label {
            font-size: 0.72rem;
        }
        .summary-op-val {
            font-size: 0.98rem;
        }
        .summary-op-arrow {
            font-size: 0.75rem;
        }
        .dash-list-item {
            padding: 0.5rem 0.6rem;
            margin-bottom: 0.45rem;
            border-radius: 8px;
        }
        .dash-thumb {
            width: 32px;
            height: 32px;
            font-size: 0.75rem;
            margin-right: 6px !important;
        }
        .dash-pill {
            font-size: 0.62rem;
            padding: 0.15rem 0.45rem;
        }
        .dash-cat-item {
            padding: 0.55rem 0.7rem;
            margin-bottom: 0.45rem;
        }
        .dash-cat-icon {
            width: 24px;
            height: 24px;
            font-size: 0.68rem;
        }
        .dash-quick-tile {
            padding: 0.75rem 0.35rem;
            font-size: 0.7rem;
            border-radius: 8px;
        }
        .dash-quick-tile i {
            font-size: 1.05rem;
        }
        .dash-order-stat-tile {
            padding: 0.6rem 0.3rem;
            border-radius: 8px;
        }
        .dash-order-label {
            font-size: 0.58rem;
        }
        .dash-order-val {
            font-size: 1rem;
        }
    }
</style>
@endpush

@section('content')
@php
    $userBranchId = auth()->user()->branch_id;
    $filterBranchId = session('branch_filter_id', null);
    $branchIdForQuery = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId == 1 ? null : $userBranchId);

    $invoiceQuery = App\Models\Invoice::query();
    $total_return_query = App\Models\ReturnTbl::query();
    $total_purchase_query = App\Models\Purchase::query();
    $return_purchase_query = App\Models\ReturnPurchase::query();
    $baseQuery = App\Models\Invoice::where('sale_type', 'Online');
    $top_selling_query = App\Models\InvoiceItem::select('product_id', \DB::raw('SUM(main_qty) as total_qty'));

    if ($branchIdForQuery) {
        $invoiceQuery->where('branch_id', $branchIdForQuery);
        $total_return_query->where('branch_id', $branchIdForQuery);
        $total_purchase_query->where('branch_id', $branchIdForQuery);
        $return_purchase_query->where('branch_id', $branchIdForQuery);
        $baseQuery->where('branch_id', $branchIdForQuery);
        $top_selling_query->where('branch_id', $branchIdForQuery);
    }

    $total_invoice = App\Models\Invoice::getFakeSum($invoiceQuery, 'total_amount');
    $total_return = $total_return_query->sum('total_return');
    $total_purchase = $total_purchase_query->sum('total_amount');
    $return_purchase = $return_purchase_query->sum('total_return');
    $currency = '৳';

    // Order Summary Counts
    $total_orders_count = (clone $baseQuery)->count();
    $pending_orders_count = (clone $baseQuery)->whereIn('order_status', ['pending', 'in_review', 'hold', 'unknown'])->count();
    $cancelled_orders_count = (clone $baseQuery)->whereIn('order_status', ['cancelled', 'cancelled_approval_pending'])->count();
    $completed_delivered_count = (clone $baseQuery)->whereIn('order_status', ['delivered', 'partial_delivered', 'delivered_approval_pending'])->count();
    $shipped_orders_count = (clone $baseQuery)->whereNotNull('consignment_id')->where('consignment_id', '!=', '')
        ->whereNotIn('order_status', ['pending', 'in_review', 'hold', 'unknown', 'delivered', 'partial_delivered', 'delivered_approval_pending', 'cancelled', 'cancelled_approval_pending', 'returned'])->count();
    $courier_pending_count = (clone $baseQuery)->where('order_status', 'Failed to place order')->count();
    $returned_orders_count = (clone $baseQuery)->where(function($q) {
        $q->where('status', 2)->orWhereIn('order_status', ['returned']);
    })->count();

    // Top Selling Products Query
    $top_selling_products = $top_selling_query->groupBy('product_id')
        ->orderBy('total_qty', 'desc')
        ->limit(6)
        ->with('product')
        ->get();
@endphp

<div class="pos-dash-wrapper">

    {{-- ══ TOP HERO COMMAND HEADER (ORANGE ACCENT / NO BLUE) ══ --}}
    <div class="hero-dash-header">
        {{-- Top Level: User Greeting & Quick Action Controls --}}
        <div class="hero-dash-top">
            <div class="d-flex align-items-center">
                <div class="hero-user-badge">
                    <i class="fas fa-store"></i>
                </div>
                <div>
                    @php
                        $hour = date('H');
                        $greeting = ($hour >= 5 && $hour < 12) ? 'Good Morning' : (($hour >= 12 && $hour < 17) ? 'Good Afternoon' : (($hour >= 17 && $hour < 21) ? 'Good Evening' : 'Welcome back'));
                    @endphp
                    <h3 class="hero-title">
                        {{ __($greeting) }}, <span>{{ Auth::user()->name ?? __('Admin') }}</span>
                    </h3>
                    <div class="hero-subtitle">
                        <span><i class="far fa-calendar-alt text-warning mr-1"></i> {{ date('l, d F Y') }}</span>
                        @if(session('branch_name'))
                            <span class="badge badge-pill badge-warning px-2.5 py-1" style="font-size: 0.72rem; font-weight: 800; background: #fff7ed; color: #c2410c; border: 1px solid #ffedd5;">
                                <i class="fas fa-code-branch mr-1"></i> {{ session('branch_name') }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center" style="gap: 10px;">
                {{-- Summary Report Trigger Button --}}
                <button type="button" class="btn-summary-modal-trigger" data-toggle="modal" data-target="#summaryReportModal">
                    <i class="fas fa-file-invoice text-success"></i>
                    <span>{{ __('Summary Report') }}</span>
                </button>

                {{-- Direct POS Button --}}
                <a href="{{ route('invoice.create') }}" class="btn-pos-quick">
                    <i class="fas fa-cash-register"></i> {{ __('POS Screen') }}
                </a>
            </div>
        </div>

        {{-- Bottom Level: Filter Time Periods & Live Status Strip --}}
        <div class="hero-dash-bottom">
            <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                <span class="text-muted font-weight-bold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">
                    <i class="fas fa-filter text-warning mr-1"></i> {{ __('Filter Period:') }}
                </span>
                <div class="segmented-filter-nav" id="filterNav">
                    <a href="#" class="segmented-filter-btn active" data-filter="Today">{{ __('Today') }}</a>
                    <a href="#" class="segmented-filter-btn" data-filter="Yesterday">{{ __('Yesterday') }}</a>
                    <a href="#" class="segmented-filter-btn" data-filter="This-week">{{ __('This Week') }}</a>
                    <a href="#" class="segmented-filter-btn" data-filter="This-month">{{ __('This Month') }}</a>
                    <a href="#" class="segmented-filter-btn" data-filter="This-year">{{ __('This Year') }}</a>
                </div>
            </div>

            <div class="d-flex align-items-center flex-wrap" style="font-size: 0.75rem; font-weight: 700; color: var(--dash-text-muted); gap: 14px;">
                <span class="d-flex align-items-center text-success">
                    <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: #10B981; margin-right: 6px; box-shadow: 0 0 8px #10B981;"></span>
                    {{ __('Live Store Sync') }}
                </span>
                @if(!empty($low_stock_products) && count($low_stock_products) > 0)
                    <a href="{{ route('report.stock') }}" class="d-flex align-items-center text-warning font-weight-bold" style="text-decoration: none;">
                        <i class="fas fa-triangle-exclamation mr-1.5"></i>
                        {{ count($low_stock_products) }} {{ __('Low Stock Items') }} →
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Alert Notification Strip --}}
    @if(!empty($low_stock_products) && count($low_stock_products) > 0)
        <div class="dash-alert-strip">
            <div>
                <i class="fas fa-triangle-exclamation mr-2"></i>
                <strong>{{ __('Low Product Alert:') }}</strong> {{ count($low_stock_products) }} {{ __('products are currently running low on stock. Please review and restock.') }}
            </div>
            <a href="{{ route('report.stock') }}" class="font-weight-bold" style="color: inherit; text-decoration: underline;">{{ __('View Stock') }} →</a>
        </div>
    @endif

    {{-- ══ TOP 4 HERO DUAL-TIER KPI CARDS (NO BLUE) ══ --}}
    <div class="row">
        {{-- 1. Total Sales Card (Orange Accent) --}}
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="kpi-hero-card">
                <div class="kpi-hero-top orange">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="kpi-hero-top-label">{{ __('Total Sales') }}</span>
                        <span class="kpi-hero-badge"><i class="fas fa-bolt mr-1"></i>{{ __('Live') }}</span>
                    </div>
                    <div class="kpi-hero-top-val">
                        {{ $currency }} {{ number_format($total_sale ?? $total_invoice, 0) }}
                    </div>
                </div>
                <div class="kpi-hero-bottom">
                    <div>
                        <div class="kpi-hero-bottom-label"><span class="filterName">{{ __('Today') }}</span> {{ __('Sale') }}</div>
                        <div class="kpi-hero-bottom-val">{{ $currency }} <span id="saleAmount">{{ number_format($data['sale'], 0) }}</span></div>
                    </div>
                    <a href="{{ route('invoice.index') }}" class="kpi-hero-link-btn orange" title="{{ __('View Invoices') }}">
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- 2. Total Purchase Card (Navy / Slate Charcoal Accent) --}}
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="kpi-hero-card">
                <div class="kpi-hero-top navy">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="kpi-hero-top-label">{{ __('Total Purchase') }}</span>
                        <span class="kpi-hero-badge"><i class="fas fa-boxes mr-1"></i>{{ __('Cost') }}</span>
                    </div>
                    <div class="kpi-hero-top-val">
                        {{ $currency }} {{ number_format($total_pur_amount, 0) }}
                    </div>
                </div>
                <div class="kpi-hero-bottom">
                    <div>
                        <div class="kpi-hero-bottom-label"><span class="filterName">{{ __('Today') }}</span> {{ __('Purchase') }}</div>
                        <div class="kpi-hero-bottom-val">{{ $currency }} <span id="purchaseAmount">{{ number_format($data['purchase'], 0) }}</span></div>
                    </div>
                    <a href="{{ route('purchase.index') }}" class="kpi-hero-link-btn navy" title="{{ __('View Purchases') }}">
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- 3. Total Expense / Profit Card (Teal / Emerald Accent) --}}
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="kpi-hero-card">
                <div class="kpi-hero-top teal">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="kpi-hero-top-label">{{ __('Total Expense') }}</span>
                        <span class="kpi-hero-badge"><i class="fas fa-receipt mr-1"></i>{{ __('Bills') }}</span>
                    </div>
                    <div class="kpi-hero-top-val">
                        {{ $currency }} <span id="expenseAmount">{{ number_format($data['expense'], 0) }}</span>
                    </div>
                </div>
                <div class="kpi-hero-bottom">
                    <div>
                        <div class="kpi-hero-bottom-label"><span class="filterName">{{ __('Today') }}</span> {{ __('Net Profit') }}</div>
                        <div class="kpi-hero-bottom-val text-success">{{ $currency }} <span id="profitAmount">{{ number_format($data['profit'], 0) }}</span></div>
                    </div>
                    <a href="{{ route('report.profit-loss') }}" class="kpi-hero-link-btn teal" title="{{ __('Profit & Loss Report') }}">
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- 4. Stock Valuation Card (Royal Purple Accent - NO BLUE) --}}
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="kpi-hero-card">
                <div class="kpi-hero-top purple">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="kpi-hero-top-label">{{ __('Stock Valuation') }}</span>
                        <span class="kpi-hero-badge"><i class="fas fa-warehouse mr-1"></i>{{ __('Asset') }}</span>
                    </div>
                    <div class="kpi-hero-top-val">
                        {{ $currency }} {{ number_format($totalPrice, 0) }}
                    </div>
                </div>
                <div class="kpi-hero-bottom">
                    <div>
                        <div class="kpi-hero-bottom-label">{{ __('Sales Due / Receivable') }}</div>
                        <div class="kpi-hero-bottom-val text-danger">{{ $currency }} {{ number_format($total_sale_due, 0) }}</div>
                    </div>
                    <a href="{{ route('report.stock') }}" class="kpi-hero-link-btn purple" title="{{ __('Stock Report') }}">
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ══ MIDDLE ANALYTICS ROW: SALES & PURCHASE CHART (8 COLS) + OVERALL INFO (4 COLS) ══ --}}
    <div class="row">
        {{-- Left 8 Cols: Sales & Purchase Bar Chart --}}
        <div class="col-xl-8 col-lg-8 mb-4">
            <div class="modern-card h-100 mb-0 d-flex flex-column justify-content-between">
                <div class="modern-card-header">
                    <div>
                        <h5 class="modern-card-title">
                            <i class="fas fa-chart-bar text-warning"></i> {{ __('Sales & Purchase Performance') }}
                        </h5>
                        <p class="modern-card-subtitle">{{ __('Monthly revenue vs procurement cost overview') }}</p>
                    </div>
                    <div class="d-flex align-items-center" style="gap: 12px; font-size: 0.75rem; font-weight: 700;">
                        <span style="color: #4f46e5;"><i class="fas fa-square mr-1"></i> {{ __('Total Sales') }}</span>
                        <span style="color: #334155;"><i class="fas fa-square mr-1"></i> {{ __('Total Purchase') }}</span>
                    </div>
                </div>
                <div class="modern-card-body" style="height: 310px; position: relative;">
                    <canvas id="salesPurchaseChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Right 4 Cols: Overall Information & Breakdown --}}
        <div class="col-xl-4 col-lg-4 mb-4">
            <div class="modern-card h-100 mb-0 d-flex flex-column justify-content-between">
                <div class="modern-card-header">
                    <div>
                        <h5 class="modern-card-title">
                            <i class="fas fa-pie-chart text-warning"></i> {{ __('Overall Information') }}
                        </h5>
                        <p class="modern-card-subtitle">{{ __('Real-time counter snapshot') }}</p>
                    </div>
                </div>
                <div class="modern-card-body">
                    {{-- 3 Mini Stat Boxes in a row --}}
                    <div class="row no-gutters mb-3" style="gap: 6px;">
                        <div class="col mini-stat-box">
                            <i class="fas fa-truck text-dark mb-1"></i>
                            <div class="mini-stat-title">{{ __('Suppliers') }}</div>
                            <div class="mini-stat-val">{{ $total_suppliers ?? 0 }}</div>
                        </div>
                        <div class="col mini-stat-box">
                            <i class="fas fa-users text-warning mb-1"></i>
                            <div class="mini-stat-title">{{ __('Customers') }}</div>
                            <div class="mini-stat-val">{{ $total_customer ?? 0 }}</div>
                        </div>
                        <div class="col mini-stat-box">
                            <i class="fas fa-file-invoice text-success mb-1"></i>
                            <div class="mini-stat-title">{{ __('Invoices') }}</div>
                            <div class="mini-stat-val">{{ $total_invoice_count ?? 0 }}</div>
                        </div>
                    </div>

                    {{-- Donut Breakdown Chart --}}
                    <div style="height: 155px; position: relative; display: flex; align-items: center; justify-content: center;">
                        <canvas id="overviewDonutChart"></canvas>
                    </div>
                </div>
                <div class="px-3 py-2 border-top d-flex justify-content-between align-items-center" style="font-size: 0.75rem; border-color: var(--dash-card-border);">
                    <span class="text-muted font-weight-bold">{{ __('Stock Available (Sale Rate)') }}</span>
                    <span class="font-weight-bold text-success">{{ $currency }} {{ number_format($available_stock_sale_val ?? 0, 0) }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ══ SUMMARY & OPERATIONS (ALL 10 FINANCIAL & INVENTORY METRIC CARDS WITH FULL AMOUNTS) ══ --}}
    <div class="modern-card">
        <div class="modern-card-header">
            <div>
                <h5 class="modern-card-title">
                    <i class="fas fa-chart-pie text-warning"></i> {{ __('Summary & Operations') }}
                </h5>
                <p class="modern-card-subtitle">{{ __('Comprehensive overview of sales, procurement, dues, and inventory valuation') }}</p>
            </div>
            <span class="dash-pill dash-pill-orange"><i class="fas fa-sync-alt mr-1"></i> {{ __('Live Financials') }}</span>
        </div>
        <div class="modern-card-body">
            <div class="row">
                {{-- 1. Total Purchase Due --}}
                <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                    <a href="{{ route('report.supplier-due') }}" class="summary-op-card">
                        <div class="d-flex align-items-center">
                            <div class="summary-op-icon red">
                                <i class="fas fa-history"></i>
                            </div>
                            <div>
                                <div class="summary-op-label">{{ __('Total Purchase Due') }}</div>
                                <div class="summary-op-val text-danger">{{ $currency }} {{ number_format($total_pur_due, 0) }}</div>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right summary-op-arrow"></i>
                    </a>
                </div>

                {{-- 2. Total Sales Due --}}
                <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                    <a href="{{ route('report.customer-due') }}" class="summary-op-card">
                        <div class="d-flex align-items-center">
                            <div class="summary-op-icon rose">
                                <i class="fas fa-hand-holding-usd"></i>
                            </div>
                            <div>
                                <div class="summary-op-label">{{ __('Total Sales Due') }}</div>
                                <div class="summary-op-val text-danger">{{ $currency }} {{ number_format($total_sale_due, 0) }}</div>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right summary-op-arrow"></i>
                    </a>
                </div>

                {{-- 3. Total Purchase Amount --}}
                <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                    <a href="{{ route('purchase.index') }}" class="summary-op-card">
                        <div class="d-flex align-items-center">
                            <div class="summary-op-icon slate">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <div>
                                <div class="summary-op-label">{{ __('Total Purchase Amount') }}</div>
                                <div class="summary-op-val text-dark">{{ $currency }} {{ number_format($total_pur_amount, 0) }}</div>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right summary-op-arrow"></i>
                    </a>
                </div>

                {{-- 4. Total Sale Amount --}}
                <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                    <a href="{{ route('invoice.index') }}" class="summary-op-card">
                        <div class="d-flex align-items-center">
                            <div class="summary-op-icon green">
                                <i class="fas fa-sack-dollar"></i>
                            </div>
                            <div>
                                <div class="summary-op-label">{{ __('Total Sale Amount') }}</div>
                                <div class="summary-op-val text-success">{{ $currency }} {{ number_format($total_sale, 0) }}</div>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right summary-op-arrow"></i>
                    </a>
                </div>

                {{-- 5. Available Stock Amount (Purchase Rate) --}}
                <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                    <a href="{{ route('report.stock') }}" class="summary-op-card">
                        <div class="d-flex align-items-center">
                            <div class="summary-op-icon purple">
                                <i class="fas fa-layer-group"></i>
                            </div>
                            <div>
                                <div class="summary-op-label">{{ __('Available Stock Amount (Purchase Rate)') }}</div>
                                <div class="summary-op-val" style="color: #9333ea;">{{ $currency }} {{ number_format($totalPrice, 0) }}</div>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right summary-op-arrow"></i>
                    </a>
                </div>

                {{-- 6. Available Stock Amount (Sale Rate) --}}
                <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                    <a href="{{ route('report.stock') }}" class="summary-op-card">
                        <div class="d-flex align-items-center">
                            <div class="summary-op-icon indigo">
                                <i class="fas fa-boxes"></i>
                            </div>
                            <div>
                                <div class="summary-op-label">{{ __('Available Stock Amount (Sale Rate)') }}</div>
                                <div class="summary-op-val" style="color: #4f46e5;">{{ $currency }} {{ number_format($available_stock_sale_val ?? 0, 0) }}</div>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right summary-op-arrow"></i>
                    </a>
                </div>

                {{-- 7. Total Sales Return --}}
                <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                    <a href="{{ route('return.sale') }}" class="summary-op-card">
                        <div class="d-flex align-items-center">
                            <div class="summary-op-icon amber">
                                <i class="fas fa-undo"></i>
                            </div>
                            <div>
                                <div class="summary-op-label">{{ __('Total Sales Return') }}</div>
                                <div class="summary-op-val text-warning">{{ $currency }} {{ number_format($total_return_amount, 0) }}</div>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right summary-op-arrow"></i>
                    </a>
                </div>

                {{-- 8. Total Sale Qty / Invoices --}}
                <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                    <a href="{{ route('invoice.index') }}" class="summary-op-card">
                        <div class="d-flex align-items-center">
                            <div class="summary-op-icon fuchsia">
                                <i class="fas fa-file-invoice"></i>
                            </div>
                            <div>
                                <div class="summary-op-label">{{ __('Total Sale Invoices / Qty') }}</div>
                                <div class="summary-op-val text-dark">{{ number_format($total_invoice_count, 0) }}</div>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right summary-op-arrow"></i>
                    </a>
                </div>

                {{-- 9. Total Products --}}
                <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                    <a href="{{ route('product.index') }}" class="summary-op-card">
                        <div class="d-flex align-items-center">
                            <div class="summary-op-icon cyan">
                                <i class="fas fa-box-open"></i>
                            </div>
                            <div>
                                <div class="summary-op-label">{{ __('Total Products') }}</div>
                                <div class="summary-op-val text-dark">{{ number_format($total_product, 0) }}</div>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right summary-op-arrow"></i>
                    </a>
                </div>

                {{-- 10. Total Active Customers --}}
                <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                    <a href="{{ route('customer.index') }}" class="summary-op-card">
                        <div class="d-flex align-items-center">
                            <div class="summary-op-icon orange">
                                <i class="fas fa-users"></i>
                            </div>
                            <div>
                                <div class="summary-op-label">{{ __('Total Active Customers') }}</div>
                                <div class="summary-op-val" style="color: #FF6700;">{{ number_format($total_customer, 0) }}</div>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right summary-op-arrow"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ══ THIRD ROW: TOP SELLING PRODUCTS, LOW STOCK, & RECENT SALES (3 COLUMNS) ══ --}}
    <div class="row">
        {{-- Card 1: Top Selling Products --}}
        <div class="col-xl-4 col-lg-4 col-md-6 mb-4">
            <div class="modern-card h-100 mb-0">
                <div class="modern-card-header">
                    <h5 class="modern-card-title">
                        <i class="fas fa-fire text-danger"></i> {{ __('Top Selling Products') }}
                    </h5>
                    <a href="{{ route('product.index') }}" class="small font-weight-bold text-dark">{{ __('View All') }}</a>
                </div>
                <div class="modern-card-body">
                    @forelse($top_selling_products->take(5) as $item)
                        @php $product = $item->product; @endphp
                        <div class="dash-list-item">
                            <div class="d-flex align-items-center overflow-hidden mr-2">
                                @if($product && !empty($product->images) && file_exists(public_path('uploads/products/' . $product->images)))
                                    <img src="{{ asset('uploads/products/' . $product->images) }}" class="dash-thumb mr-2" alt="img">
                                @else
                                    <div class="dash-thumb mr-2 text-warning"><i class="fas fa-box"></i></div>
                                @endif
                                <div class="text-truncate">
                                    <div class="font-weight-bold text-truncate" style="font-size: 0.8rem;">{{ $product?->name ?? __('Product') }}</div>
                                    <span class="text-muted" style="font-size: 0.68rem;">{{ $product?->barcode ?: 'Code: N/A' }}</span>
                                </div>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <span class="dash-pill dash-pill-green mb-1">{{ number_format($item->total_qty, 0) }} sold</span>
                                <div class="font-weight-bold text-dark" style="font-size: 0.78rem;">{{ $currency }}{{ number_format($product?->selling_price ?? 0, 0) }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted small font-weight-bold">{{ __('No sales data recorded yet.') }}</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Card 2: Low Stock Products Alert --}}
        <div class="col-xl-4 col-lg-4 col-md-6 mb-4">
            <div class="modern-card h-100 mb-0">
                <div class="modern-card-header">
                    <h5 class="modern-card-title">
                        <i class="fas fa-triangle-exclamation text-warning"></i> {{ __('Low Stock Alert') }}
                    </h5>
                    <a href="{{ route('report.stock') }}" class="small font-weight-bold text-dark">{{ __('View All') }}</a>
                </div>
                <div class="modern-card-body">
                    @forelse($low_stock_products ?? [] as $product)
                        <div class="dash-list-item">
                            <div class="d-flex align-items-center overflow-hidden mr-2">
                                @if(!empty($product->images) && file_exists(public_path('uploads/products/' . $product->images)))
                                    <img src="{{ asset('uploads/products/' . $product->images) }}" class="dash-thumb mr-2" alt="img">
                                @else
                                    <div class="dash-thumb mr-2 text-warning"><i class="fas fa-cubes"></i></div>
                                @endif
                                <div class="text-truncate">
                                    <div class="font-weight-bold text-truncate" style="font-size: 0.8rem;">{{ $product->name }}</div>
                                    <span class="text-muted" style="font-size: 0.68rem;">{{ $product->barcode ?: 'Code: N/A' }}</span>
                                </div>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <span class="dash-pill {{ $product->current_stock_qty <= 0 ? 'dash-pill-rose' : 'dash-pill-amber' }} mb-1">
                                    {{ $product->current_stock_qty <= 0 ? 'Out of Stock' : $product->current_stock_qty . ' left' }}
                                </span>
                                <div class="font-weight-bold text-dark" style="font-size: 0.78rem;">{{ $currency }}{{ number_format($product->selling_price, 0) }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-success small font-weight-bold">
                            <i class="fas fa-check-circle mr-1"></i> {{ __('All products are adequately stocked!') }}
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Card 3: Recent Sales / Orders --}}
        <div class="col-xl-4 col-lg-4 col-md-12 mb-4">
            <div class="modern-card h-100 mb-0">
                <div class="modern-card-header">
                    <h5 class="modern-card-title">
                        <i class="fas fa-history text-warning"></i> {{ __('Recent Sales') }}
                    </h5>
                    <a href="{{ route('invoice.index') }}" class="small font-weight-bold text-dark">{{ __('View All') }}</a>
                </div>
                <div class="modern-card-body">
                    @forelse($recent_invoices ?? [] as $inv)
                        <div class="dash-list-item">
                            <div class="d-flex align-items-center overflow-hidden mr-2">
                                <div class="dash-thumb mr-2 font-weight-bold" style="background: #fff7ed; color: #FF6700;">
                                    {{ strtoupper(substr($inv->customer?->name ?? 'W', 0, 1)) }}
                                </div>
                                <div class="text-truncate">
                                    <div class="font-weight-bold text-truncate" style="font-size: 0.8rem;">{{ $inv->customer?->name ?? __('Walking Customer') }}</div>
                                    <span class="text-muted" style="font-size: 0.68rem;">{{ $inv->invoice_no }} • {{ date('d M, h:i A', strtotime($inv->created_at)) }}</span>
                                </div>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <span class="dash-pill {{ $inv->total_due > 0 ? 'dash-pill-amber' : 'dash-pill-green' }} mb-1">
                                    {{ $inv->total_due > 0 ? 'Due' : 'Paid' }}
                                </span>
                                <div class="font-weight-bold text-dark" style="font-size: 0.78rem;">{{ $currency }}{{ number_format($inv->total_amount, 0) }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted small font-weight-bold">{{ __('No recent invoices recorded.') }}</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- ══ FOURTH ROW: REVENUE TREND LINE CHART & RECENT TRANSACTIONS TABLE (6 COLS / 6 COLS) ══ --}}
    <div class="row">
        {{-- Left 6 Cols: Sales Revenue Trend Chart --}}
        <div class="col-xl-6 col-lg-6 mb-4">
            <div class="modern-card h-100 mb-0">
                <div class="modern-card-header">
                    <div>
                        <h5 class="modern-card-title">
                            <i class="fas fa-chart-line text-success"></i> {{ __('Sales Trend Analytics') }}
                        </h5>
                        <p class="modern-card-subtitle">{{ __('Annual revenue growth curve') }}</p>
                    </div>
                    <span class="dash-pill dash-pill-green">{{ date('Y') }} {{ __('Analytics') }}</span>
                </div>
                <div class="modern-card-body" style="height: 280px; position: relative;">
                    <canvas id="revenueTrendChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Right 6 Cols: Recent Transactions Table --}}
        <div class="col-xl-6 col-lg-6 mb-4">
            <div class="modern-card h-100 mb-0">
                <div class="modern-card-header">
                    <div>
                        <h5 class="modern-card-title">
                            <i class="fas fa-receipt text-warning"></i> {{ __('Recent Transactions') }}
                        </h5>
                        <p class="modern-card-subtitle">{{ __('Latest completed customer purchases') }}</p>
                    </div>
                    <a href="{{ route('invoice.index') }}" class="small font-weight-bold text-dark">{{ __('View All') }}</a>
                </div>
                <div class="modern-card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0 text-left" style="font-size: 0.78rem;">
                            <thead class="thead-light">
                                <tr>
                                    <th class="py-2.5 px-3">{{ __('Invoice') }}</th>
                                    <th class="py-2.5 px-3">{{ __('Customer') }}</th>
                                    <th class="py-2.5 px-3 text-center">{{ __('Status') }}</th>
                                    <th class="py-2.5 px-3 text-right">{{ __('Amount') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recent_invoices ?? [] as $inv)
                                    <tr>
                                        <td class="py-2.5 px-3">
                                            <a href="{{ route('invoice.show', $inv->id) }}" class="font-weight-bold text-dark">{{ $inv->invoice_no }}</a>
                                            <div class="text-muted" style="font-size: 0.68rem;">{{ date('d M Y', strtotime($inv->date)) }}</div>
                                        </td>
                                        <td class="py-2.5 px-3 font-weight-bold">
                                            {{ $inv->customer?->name ?? __('Walking Customer') }}
                                            <div class="text-muted" style="font-size: 0.68rem;">{{ $inv->customer?->phone ?: '-' }}</div>
                                        </td>
                                        <td class="py-2.5 px-3 text-center">
                                            <span class="dash-pill {{ $inv->total_due > 0 ? 'dash-pill-amber' : 'dash-pill-green' }}">
                                                {{ $inv->total_due > 0 ? 'Due' : 'Paid' }}
                                            </span>
                                        </td>
                                        <td class="py-2.5 px-3 text-right font-weight-bold text-dark">
                                            {{ $currency }}{{ number_format($inv->total_amount, 0) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">{{ __('No transactions recorded yet.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ══ FIFTH ROW: TOP CUSTOMERS, TOP CATEGORIES, QUICK SHORTCUTS (3 COLUMNS) ══ --}}
    <div class="row">
        {{-- Top Customers --}}
        <div class="col-xl-4 col-lg-4 col-md-6 mb-4">
            <div class="modern-card h-100 mb-0">
                <div class="modern-card-header">
                    <h5 class="modern-card-title">
                        <i class="fas fa-crown" style="color: #ff6b00;"></i> {{ __('Top Customers') }}
                    </h5>
                    <a href="{{ route('customer.index') }}" class="small font-weight-bold" style="color: #7c3aed;">{{ __('View All') }} &rarr;</a>
                </div>
                <div class="modern-card-body">
                    @forelse($top_customers ?? [] as $custItem)
                        @php
                            $custObj = $custItem->customer ?? $custItem;
                            $custName = $custObj?->name ?? __('Walk-in Customer');
                            $custPhone = $custObj?->phone ?: '-';
                            $ordersCount = $custItem->orders_count ?? ($custItem->invoices_count ?? 1);
                        @endphp
                        <div class="dash-list-item">
                            <div class="d-flex align-items-center overflow-hidden mr-2">
                                <div class="dash-thumb mr-2.5" style="background: #f5f3ff; color: #7c3aed; border-color: #ddd6fe;">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="text-truncate">
                                    <div class="font-weight-bold text-truncate" style="font-size: 0.82rem; color: var(--dash-text-dark);">{{ $custName }}</div>
                                    <span class="text-muted" style="font-size: 0.7rem;"><i class="fas fa-phone-alt mr-1" style="font-size: 0.6rem; opacity: 0.6;"></i>{{ $custPhone }}</span>
                                </div>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <span class="dash-pill dash-pill-purple">{{ $ordersCount }} Orders</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted small font-weight-bold">{{ __('No customer orders recorded yet.') }}</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Top Categories --}}
        <div class="col-xl-4 col-lg-4 col-md-6 mb-4">
            <div class="modern-card h-100 mb-0">
                <div class="modern-card-header">
                    <h5 class="modern-card-title">
                        <i class="fas fa-tags" style="color: #7c3aed;"></i> {{ __('Top Categories') }}
                    </h5>
                    <a href="{{ route('category.index') }}" class="small font-weight-bold" style="color: #7c3aed;">{{ __('View All') }} &rarr;</a>
                </div>
                <div class="modern-card-body">
                    @forelse($top_categories ?? [] as $cat)
                        <div class="dash-cat-item mb-2.5">
                            <div class="d-flex justify-content-between align-items-center mb-1.5">
                                <div class="d-flex align-items-center overflow-hidden mr-2">
                                    <div class="dash-cat-icon mr-2">
                                        <i class="fas fa-folder-open"></i>
                                    </div>
                                    <span class="font-weight-bold text-truncate" style="font-size: 0.82rem; color: var(--dash-text-dark);">{{ $cat->name }}</span>
                                </div>
                                <span class="dash-pill dash-pill-orange flex-shrink-0">{{ $cat->products_count }} items</span>
                            </div>
                            <div class="progress" style="height: 6px; border-radius: 6px; background: #f1f5f9;">
                                <div class="progress-bar" role="progressbar" style="width: {{ min(100, max(15, $cat->products_count * 4)) }}%; background: linear-gradient(90deg, #7c3aed 0%, #ff6b00 100%); border-radius: 6px;"></div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted small font-weight-bold">{{ __('No categories found.') }}</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Quick Operations Shortcuts --}}
        <div class="col-xl-4 col-lg-4 col-md-12 mb-4">
            <div class="modern-card h-100 mb-0">
                <div class="modern-card-header">
                    <h5 class="modern-card-title">
                        <i class="fas fa-bolt" style="color: #ff6b00;"></i> {{ __('Quick Operations') }}
                    </h5>
                    <span class="badge badge-pill badge-primary font-weight-bold" style="font-size: 0.65rem;">{{ __('Shortcuts') }}</span>
                </div>
                <div class="modern-card-body">
                    <div class="row no-gutters" style="gap: 10px;">
                        <div class="col">
                            <a href="{{ route('report.stock') }}" class="dash-quick-tile purple">
                                <i class="fas fa-layer-group fa-lg mb-1.5"></i>
                                <span>{{ __('Stock Report') }}</span>
                            </a>
                        </div>
                        <div class="col">
                            <a href="{{ route('report.customer-due') }}" class="dash-quick-tile orange">
                                <i class="fas fa-hand-holding-dollar fa-lg mb-1.5"></i>
                                <span>{{ __('Customer Due') }}</span>
                            </a>
                        </div>
                    </div>
                    <div class="row no-gutters mt-2.5" style="gap: 10px;">
                        <div class="col">
                            <a href="{{ route('report.supplier-due') }}" class="dash-quick-tile red">
                                <i class="fas fa-clock-rotate-left fa-lg mb-1.5"></i>
                                <span>{{ __('Supplier Due') }}</span>
                            </a>
                        </div>
                        <div class="col">
                            <a href="{{ route('return.sale') }}" class="dash-quick-tile green">
                                <i class="fas fa-arrow-rotate-left fa-lg mb-1.5"></i>
                                <span>{{ __('Sale Returns') }}</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (env('APP_ONLINE') == 'yes')
    {{-- ══ ONLINE ORDER SUMMARY SECTION (IF APP_ONLINE == 'yes') ══ --}}
    <div class="modern-card">
        <div class="modern-card-header">
            <h5 class="modern-card-title">
                <i class="fas fa-globe" style="color: #7c3aed;"></i> {{ __('Online Order Summary') }}
            </h5>
            <span class="dash-pill dash-pill-purple"><i class="fas fa-signal mr-1"></i> {{ __('Live E-Commerce') }}</span>
        </div>
        <div class="modern-card-body">
            <div class="row text-center">
                <div class="col-6 col-md-3 col-lg mb-2">
                    <div class="dash-order-stat-tile purple">
                        <div class="dash-order-label">{{ __('Total Orders') }}</div>
                        <div class="dash-order-val">{{ $total_orders_count }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg mb-2">
                    <div class="dash-order-stat-tile orange">
                        <div class="dash-order-label">{{ __('Pending') }}</div>
                        <div class="dash-order-val">{{ $pending_orders_count }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg mb-2">
                    <div class="dash-order-stat-tile blue">
                        <div class="dash-order-label">{{ __('Shipped') }}</div>
                        <div class="dash-order-val">{{ $shipped_orders_count }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg mb-2">
                    <div class="dash-order-stat-tile green">
                        <div class="dash-order-label">{{ __('Delivered') }}</div>
                        <div class="dash-order-val">{{ $completed_delivered_count }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg mb-2">
                    <div class="dash-order-stat-tile slate">
                        <div class="dash-order-label">{{ __('Cancelled') }}</div>
                        <div class="dash-order-val">{{ $cancelled_orders_count }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg mb-2">
                    <div class="dash-order-stat-tile amber">
                        <div class="dash-order-label">{{ __('Courier Failed') }}</div>
                        <div class="dash-order-val">{{ $courier_pending_count }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg mb-2">
                    <div class="dash-order-stat-tile rose">
                        <div class="dash-order-label">{{ __('Returned') }}</div>
                        <div class="dash-order-val">{{ $returned_orders_count }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Sales Summary Report Modal -->
    <div class="modal fade" id="summaryReportModal" tabindex="-1" role="dialog" aria-labelledby="summaryReportModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                <div class="modal-header text-white p-3 px-4 border-0" style="background: linear-gradient(135deg, #0c0a1f 0%, #1e1b4b 100%);">
                    <div class="d-flex align-items-center" style="gap: 12px;">
                        <div style="width: 38px; height: 38px; border-radius: 10px; background: rgba(16, 185, 129, 0.2); color: #34d399; display: flex; align-items: center; justify-content: center; font-size: 1.1rem;">
                            <i class="fas fa-file-invoice"></i>
                        </div>
                        <div>
                            <h5 class="modal-title font-weight-bold text-white m-0" id="summaryReportModalLabel" style="font-size: 1.05rem;">
                                {{ __('Sales & Profit Summary Report') }}
                            </h5>
                            <small class="text-slate-400" style="opacity: 0.8;">{{ __('Select date range to generate detailed summary report') }}</small>
                        </div>
                    </div>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.8; outline: none;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4 bg-white dark:bg-slate-900">
                    <!-- Quick Date Presets -->
                    <label class="font-weight-bold text-muted text-uppercase mb-2 d-block" style="font-size: 0.72rem; letter-spacing: 0.5px;">
                        {{ __('Quick Presets') }}
                    </label>
                    <div class="d-flex flex-wrap mb-3" style="gap: 6px;">
                        <button type="button" class="btn btn-sm btn-primary font-weight-bold preset-date-btn" data-preset="today">{{ __('Today') }}</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary font-weight-bold preset-date-btn" data-preset="yesterday">{{ __('Yesterday') }}</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary font-weight-bold preset-date-btn" data-preset="this_week">{{ __('This Week') }}</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary font-weight-bold preset-date-btn" data-preset="this_month">{{ __('This Month') }}</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary font-weight-bold preset-date-btn" data-preset="last_30">{{ __('Last 30 Days') }}</button>
                    </div>

                    <!-- Date Range Selection -->
                    <div class="form-row">
                        <div class="form-group col-6 mb-3">
                            <label class="font-weight-bold text-muted text-uppercase" style="font-size: 0.72rem;">{{ __('Start Date') }}</label>
                            <input type="date" id="dashStartDate" value="{{ date('Y-m-d') }}" class="form-control font-weight-bold" style="height: 40px !important;">
                        </div>
                        <div class="form-group col-6 mb-3">
                            <label class="font-weight-bold text-muted text-uppercase" style="font-size: 0.72rem;">{{ __('End Date') }}</label>
                            <input type="date" id="dashEndDate" value="{{ date('Y-m-d') }}" class="form-control font-weight-bold" style="height: 40px !important;">
                        </div>
                    </div>

                    <div class="p-3 rounded-lg bg-light border text-xs text-muted mb-1" style="border-radius: 10px;">
                        <i class="fas fa-info-circle text-primary mr-1"></i>
                        {{ __('Includes total sales volume, category breakdown, cash/bank payments, item quantities, and net profit margins.') }}
                    </div>
                </div>
                <div class="modal-footer p-3 bg-light border-top">
                    <button type="button" class="btn btn-light font-weight-bold px-3" data-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="button" id="btnGenCustomSummary" class="btn btn-success font-weight-bold px-4 shadow-sm" style="background: linear-gradient(135deg, #059669 0%, #047857 100%) !important;">
                        <i class="fas fa-print mr-1"></i> {{ __('Generate & Print Report') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof Chart !== 'undefined') {
            Chart.defaults.font.family = "'Times New Roman', Times, Georgia, serif";
        }
        const monthlySalesData = @json($monthly_sales ?? array_fill(0, 12, 0));
        const monthlyPurchasesData = @json($monthly_purchases ?? array_fill(0, 12, 0));
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        // 1. Dual Bar Chart (Sales & Purchase Performance - Orange vs Slate Charcoal - NO BLUE)
        const spCanvas = document.getElementById('salesPurchaseChart');
        if (spCanvas) {
            new Chart(spCanvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: months,
                    datasets: [
                        {
                            label: 'Sales Revenue',
                            data: monthlySalesData,
                            backgroundColor: '#7c3aed',
                            borderRadius: 6,
                            barPercentage: 0.6,
                            categoryPercentage: 0.7
                        },
                        {
                            label: 'Purchase Cost',
                            data: monthlyPurchasesData,
                            backgroundColor: '#ff6b00',
                            borderRadius: 6,
                            barPercentage: 0.6,
                            categoryPercentage: 0.7
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0c0a1f',
                            padding: 12,
                            titleFont: { size: 13, weight: 'bold' },
                            bodyFont: { size: 12 },
                            cornerRadius: 8,
                            callbacks: {
                                label: function(c) {
                                    return c.dataset.label + ': ৳' + Number(c.raw || 0).toLocaleString();
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { font: { size: 11, weight: 'bold' }, color: '#94a3b8' }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(226, 232, 240, 0.6)', drawBorder: false },
                            ticks: {
                                font: { size: 10, weight: 'bold' },
                                color: '#94a3b8',
                                callback: function(val) {
                                    return val >= 1000 ? '৳' + (val / 1000) + 'k' : '৳' + val;
                                }
                            }
                        }
                    }
                }
            });
        }

        // 2. Overall Breakdown Donut Chart
        const donutCanvas = document.getElementById('overviewDonutChart');
        if (donutCanvas) {
            const totalOrders = {{ $total_invoice_count ?? 1 }};
            const dueOrders = {{ ($total_sale_due > 0 ? 1 : 0) }};
            const completedOrders = Math.max(1, totalOrders - dueOrders);

            new Chart(donutCanvas.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Completed Sales', 'Due / Pending', 'Returns'],
                    datasets: [{
                        data: [completedOrders, dueOrders, {{ $total_return_amount > 0 ? 1 : 0 }}],
                        backgroundColor: ['#7c3aed', '#ff6b00', '#ef4444'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '72%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0c0a1f',
                            padding: 10,
                            cornerRadius: 8
                        }
                    }
                }
            });
        }

        // 3. Sales Revenue Trend Line Chart
        const trendCanvas = document.getElementById('revenueTrendChart');
        if (trendCanvas) {
            const ctx = trendCanvas.getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 250);
            gradient.addColorStop(0, 'rgba(124, 58, 237, 0.25)');
            gradient.addColorStop(1, 'rgba(124, 58, 237, 0.0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: months,
                    datasets: [{
                        label: 'Sales Revenue',
                        data: monthlySalesData,
                        borderColor: '#7c3aed',
                        borderWidth: 3,
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#7c3aed',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 12,
                            titleFont: { size: 13, weight: 'bold' },
                            bodyFont: { size: 12 },
                            cornerRadius: 8,
                            callbacks: {
                                label: function(c) {
                                    return 'Revenue: ৳' + Number(c.raw || 0).toLocaleString();
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { font: { size: 10, weight: 'bold' }, color: '#94a3b8' }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(226, 232, 240, 0.6)', drawBorder: false },
                            ticks: {
                                font: { size: 10, weight: 'bold' },
                                color: '#94a3b8',
                                callback: function(val) {
                                    return val >= 1000 ? '৳' + (val / 1000) + 'k' : '৳' + val;
                                }
                            }
                        }
                    }
                }
            });
        }
    });

    $(document).ready(function() {
        // Handle filter button clicks (AJAX Preservation)
        $('#filterNav a').click(function(e) {
            e.preventDefault(); 
            $('#filterNav a').removeClass('active');
            $(this).addClass('active');

            const filterTranslations = {
                'Today': "{{ __('Today') }}",
                'Yesterday': "{{ __('Yesterday') }}",
                'This-week': "{{ __('This Week') }}",
                'This-month': "{{ __('This Month') }}",
                'This-year': "{{ __('This Year') }}"
            };
            let selectedFilter = $(this).data('filter');
            $('.filterName').text(filterTranslations[selectedFilter] || selectedFilter);

            $.ajax({
                url: "{{ route('dashboard.filter') }}", 
                type: "GET",
                data: {
                    filter: selectedFilter
                },
                success: function(response) {
                    $('#saleAmount').text(Number(response.sale || 0).toLocaleString());
                    $('#purchaseAmount').text(Number(response.purchase || 0).toLocaleString());
                    $('#expenseAmount').text(Number(response.expense || 0).toLocaleString());
                    $('#profitAmount').text(Number(response.profit || 0).toLocaleString());
                },
                error: function(xhr) {
                    console.error('Filter error:', xhr);
                }
            });
        });

        // Date Presets Handler for Summary Report Modal
        $('.preset-date-btn').click(function() {
            $('.preset-date-btn').removeClass('btn-primary').addClass('btn-outline-secondary');
            $(this).removeClass('btn-outline-secondary').addClass('btn-primary');

            const preset = $(this).data('preset');
            const today = new Date();
            const formatDate = (d) => {
                const year = d.getFullYear();
                const month = String(d.getMonth() + 1).padStart(2, '0');
                const day = String(d.getDate()).padStart(2, '0');
                return `${year}-${month}-${day}`;
            };

            let sDate = new Date();
            let eDate = new Date();

            if (preset === 'today') {
                sDate = today;
                eDate = today;
            } else if (preset === 'yesterday') {
                sDate.setDate(today.getDate() - 1);
                eDate = new Date(sDate);
            } else if (preset === 'this_week') {
                const day = today.getDay();
                const diff = today.getDate() - day + (day === 0 ? -6 : 1); // Monday
                sDate = new Date(today.getFullYear(), today.getMonth(), diff);
                eDate = new Date();
            } else if (preset === 'this_month') {
                sDate = new Date(today.getFullYear(), today.getMonth(), 1);
                eDate = new Date();
            } else if (preset === 'last_30') {
                sDate = new Date();
                sDate.setDate(today.getDate() - 30);
                eDate = new Date();
            }

            $('#dashStartDate').val(formatDate(sDate));
            $('#dashEndDate').val(formatDate(eDate));
        });

        // Open Sales Summary Report directly in a new page/tab
        $('#btnGenCustomSummary').click(function() {
            const sDate = $('#dashStartDate').val();
            const eDate = $('#dashEndDate').val();
            if(!sDate || !eDate) {
                alert('দয়া করে তারিখ নির্বাচন করুন!');
                return;
            }
            const printUrl = `{{ route('dashboard.product-sales-summary.print') }}?start_date=${encodeURIComponent(sDate)}&end_date=${encodeURIComponent(eDate)}`;
            window.open(printUrl, '_blank');
        });
    });
</script>
@endpush

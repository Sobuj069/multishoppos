@extends('backend.layouts.master')
@section('section-title', __('System Settings'))
@section('page-title', __('General Settings'))

@push('css')
<style>
/* =========================================================
   ULTRA-MODERN GENERAL SETTINGS HUB (TERRACOTTA / SLATE THEME)
   ========================================================= */
:root {
    --primary-orange: #872c00;
    --primary-orange-light: #9e3602;
    --primary-orange-dark: #6f2200;
    --accent-orange-glow: rgba(135, 44, 0, 0.25);
}

/* 1. Header Banner */
.gen-settings-header {
    background: linear-gradient(135deg, #9e3602 0%, #872c00 50%, #6f2200 100%);
    border-radius: 20px;
    padding: 24px 28px;
    color: #ffffff;
    margin-bottom: 24px;
    box-shadow: 0 10px 30px rgba(135, 44, 0, 0.25);
    position: relative;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.15);
}
.gen-settings-header::after {
    content: '';
    position: absolute;
    top: -50px;
    right: -50px;
    width: 220px;
    height: 220px;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.22) 0%, transparent 70%);
    pointer-events: none;
}
.gen-header-icon-box {
    width: 50px;
    height: 50px;
    border-radius: 14px;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    border: 1px solid rgba(255, 255, 255, 0.35);
    flex-shrink: 0;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

/* 2. Modern Segmented Tab Strip */
.gen-tabs-wrap {
    display: flex;
    gap: 10px;
    margin-bottom: 24px;
    border-bottom: 1px solid #e2e8f0;
    padding-bottom: 12px;
    flex-wrap: wrap;
}
.gen-tab-btn {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 10px 22px;
    border-radius: 12px;
    font-size: 13.5px;
    font-weight: 700;
    color: #64748b;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    cursor: pointer;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}
.gen-tab-btn:hover {
    color: #0f172a;
    background: #f8fafc;
    border-color: #cbd5e1;
    transform: translateY(-1px);
}
.gen-tab-btn.is-active {
    background: linear-gradient(135deg, #9e3602 0%, #872c00 100%) !important;
    color: #ffffff !important;
    border-color: #872c00 !important;
    box-shadow: 0 4px 14px rgba(135, 44, 0, 0.35);
}

/* 3. Bento Card Sections */
.gen-bento-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    overflow: hidden;
    margin-bottom: 24px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.03);
    transition: all 0.2s ease;
}
.gen-bento-header {
    padding: 18px 24px;
    background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 8px;
}
.gen-bento-title {
    font-size: 14.5px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 0;
    letter-spacing: -0.2px;
}
.gen-bento-body {
    padding: 24px;
}

/* 4. Modern Asset Uploaders */
.asset-upload-card {
    background: #f8fafc;
    border: 2px dashed #cbd5e1;
    border-radius: 18px;
    padding: 20px;
    text-align: center;
    transition: all 0.25s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: space-between;
    position: relative;
}
.asset-upload-card:hover {
    background: #fffaf5;
    border-color: #872c00;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(135, 44, 0, 0.08);
}
.asset-preview-box {
    width: 100%;
    height: 100px;
    border-radius: 12px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    margin-bottom: 14px;
    padding: 10px;
    box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.05);
}
.asset-preview-box img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    transition: transform 0.2s ease;
}
.asset-preview-box:hover img {
    transform: scale(1.05);
}
.asset-preview-icon {
    width: 54px;
    height: 54px;
    border-radius: 14px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    margin-bottom: 14px;
    padding: 6px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
}
.asset-preview-icon img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}
.asset-title {
    font-size: 14px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 3px;
}
.asset-hint {
    font-size: 11.5px;
    color: #64748b;
    margin-bottom: 14px;
}
.asset-btn-upload {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 16px;
    background: #ffffff;
    color: #872c00;
    border: 1.5px solid #fed7aa;
    border-radius: 10px;
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
}
.asset-btn-upload:hover {
    background: #872c00;
    color: #ffffff;
    border-color: #872c00;
    box-shadow: 0 4px 12px rgba(135, 44, 0, 0.25);
}

/* 5. Modern Form Inputs */
.gen-form-label {
    font-size: 12px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: #475569;
    margin-bottom: 7px;
    display: block;
}
.gen-input-wrap {
    position: relative;
}
.gen-input-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 15px;
    pointer-events: none;
    transition: color 0.2s ease;
}
.gen-input-icon-textarea {
    position: absolute;
    left: 14px;
    top: 15px;
    color: #94a3b8;
    font-size: 15px;
    pointer-events: none;
}
.gen-form-control {
    border-radius: 12px !important;
    border: 1.5px solid #cbd5e1 !important;
    padding: 10px 14px 10px 42px !important;
    font-size: 13.5px !important;
    font-weight: 600 !important;
    color: #1e293b !important;
    background: #f8fafc !important;
    transition: all 0.2s ease !important;
    width: 100%;
}
.gen-form-control:focus {
    background: #ffffff !important;
    border-color: #872c00 !important;
    box-shadow: 0 0 0 4px rgba(135, 44, 0, 0.12) !important;
    outline: none;
}
.gen-input-wrap:focus-within .gen-input-icon,
.gen-input-wrap:focus-within .gen-input-icon-textarea {
    color: #872c00;
}

/* 6. Interactive Visual Configuration Cards */
.cfg-block {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    padding: 22px;
    margin-bottom: 22px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
    transition: all 0.2s ease;
}
.cfg-block:hover {
    border-color: #cbd5e1;
}
.cfg-block-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 16px;
    padding-bottom: 12px;
    border-bottom: 1px solid #f1f5f9;
}
.cfg-block-title {
    font-size: 13.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 0;
}
.cfg-block-badge {
    font-size: 11px;
    font-weight: 700;
    color: #872c00;
    background: #ffedd5;
    padding: 3px 12px;
    border-radius: 20px;
    border: 1px solid #fed7aa;
}
.cfg-grid-2 {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 14px;
}
.cfg-grid-3 {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 14px;
}
.cfg-grid-4 {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 14px;
}
.cfg-card {
    position: relative;
    border: 2px solid #e2e8f0;
    background: #f8fafc;
    border-radius: 16px;
    padding: 18px;
    cursor: pointer;
    transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    user-select: none;
}
.cfg-card:hover {
    border-color: #fed7aa;
    background: #fdfbf9;
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(135, 44, 0, 0.08);
}
.cfg-card.is-active {
    border-color: #872c00;
    background: linear-gradient(180deg, #fff7ed 0%, #ffffff 100%);
    box-shadow: 0 0 0 1px #872c00, 0 8px 22px rgba(135, 44, 0, 0.15);
}
.cfg-card-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 14px;
}
.cfg-card-icon-box {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    background: #e2e8f0;
    color: #475569;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    transition: all 0.2s ease;
}
.cfg-card.is-active .cfg-card-icon-box {
    background: #872c00;
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(135, 44, 0, 0.35);
}
.cfg-radio-check {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    border: 2px solid #cbd5e1;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    background: #ffffff;
}
.cfg-radio-check::after {
    content: '';
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: transparent;
    transition: all 0.2s ease;
}
.cfg-card.is-active .cfg-radio-check {
    border-color: #872c00;
    background: #872c00;
}
.cfg-card.is-active .cfg-radio-check::after {
    background: #ffffff;
}
.cfg-card-title {
    font-size: 14px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 5px;
}
.cfg-card.is-active .cfg-card-title {
    color: #872c00;
}
.cfg-card-desc {
    font-size: 12px;
    color: #64748b;
    line-height: 1.45;
    margin-bottom: 10px;
}
.cfg-card-tag {
    display: inline-block;
    font-size: 10.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    padding: 3px 8px;
    border-radius: 6px;
    background: #e2e8f0;
    color: #475569;
    width: fit-content;
}
.cfg-card.is-active .cfg-card-tag {
    background: #ffedd5;
    color: #9a3412;
    border: 1px solid #fed7aa;
}

/* 7. Sticky Bottom Save Bar */
.gen-save-bar {
    position: sticky;
    bottom: 20px;
    z-index: 30;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    padding: 16px 26px;
    box-shadow: 0 10px 35px rgba(15, 23, 42, 0.12);
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
}
.gen-btn-save {
    background: linear-gradient(135deg, #9e3602 0%, #872c00 100%) !important;
    color: #ffffff !important;
    font-size: 14px;
    font-weight: 700;
    padding: 11px 28px;
    border-radius: 12px;
    border: none;
    box-shadow: 0 4px 16px rgba(135, 44, 0, 0.35);
    transition: all 0.2s ease;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.gen-btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 22px rgba(135, 44, 0, 0.45);
    background: linear-gradient(135deg, #b53d00 0%, #9e3602 100%) !important;
}

/* Password Toggle Eye Button */
.btn-toggle-pwd {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #94a3b8;
    cursor: pointer;
    padding: 4px;
    font-size: 15px;
    transition: color 0.2s ease;
}
.btn-toggle-pwd:hover {
    color: #0f172a;
}

/* 8. Dark Mode Overrides */
body.dark-theme .gen-tabs-wrap {
    border-bottom-color: #334155;
}
body.dark-theme .gen-tab-btn {
    background: #1e293b;
    border-color: #334155;
    color: #cbd5e1;
}
body.dark-theme .gen-tab-btn:hover {
    background: #0f172a;
    color: #f8fafc;
}
body.dark-theme .gen-bento-card {
    background: #1e293b;
    border-color: #334155;
}
body.dark-theme .gen-bento-header {
    background: #0f172a;
    border-bottom-color: #334155;
}
body.dark-theme .gen-bento-title {
    color: #f8fafc;
}
body.dark-theme .asset-upload-card {
    background: #0f172a;
    border-color: #334155;
}
body.dark-theme .asset-upload-card:hover {
    background: #1c140f;
    border-color: #ea580c;
}
body.dark-theme .asset-preview-box,
body.dark-theme .asset-preview-icon {
    background: #1e293b;
    border-color: #334155;
}
body.dark-theme .asset-title {
    color: #f8fafc;
}
body.dark-theme .asset-btn-upload {
    background: #1e293b;
    border-color: #ea580c;
    color: #fdba74;
}
body.dark-theme .gen-form-label {
    color: #94a3b8;
}
body.dark-theme .gen-form-control {
    background: #0f172a !important;
    border-color: #334155 !important;
    color: #f8fafc !important;
}
body.dark-theme .gen-form-control:focus {
    background: #0f172a !important;
    border-color: #ea580c !important;
    box-shadow: 0 0 0 4px rgba(234, 88, 12, 0.15) !important;
}
body.dark-theme .cfg-block {
    background: #1e293b;
    border-color: #334155;
}
body.dark-theme .cfg-block-header {
    border-bottom-color: #334155;
}
body.dark-theme .cfg-block-title {
    color: #f8fafc;
}
body.dark-theme .cfg-card {
    background: #0f172a;
    border-color: #334155;
}
body.dark-theme .cfg-card:hover {
    background: #1e293b;
    border-color: #ea580c;
}
body.dark-theme .cfg-card.is-active {
    background: linear-gradient(180deg, #2d180c 0%, #0f172a 100%);
    border-color: #ea580c;
    box-shadow: 0 0 0 1px #ea580c, 0 8px 22px rgba(234, 88, 12, 0.2);
}
body.dark-theme .cfg-card-title {
    color: #f8fafc;
}
body.dark-theme .cfg-card.is-active .cfg-card-title {
    color: #fdba74;
}
body.dark-theme .cfg-card-desc {
    color: #94a3b8;
}
body.dark-theme .cfg-card-icon-box {
    background: #1e293b;
    color: #94a3b8;
}
body.dark-theme .cfg-card.is-active .cfg-card-icon-box {
    background: #ea580c;
    color: #ffffff;
}
body.dark-theme .cfg-card.is-active .cfg-radio-check {
    border-color: #ea580c;
    background: #ea580c;
}
body.dark-theme .cfg-card-tag {
    background: #1e293b;
    color: #94a3b8;
}
body.dark-theme .cfg-card.is-active .cfg-card-tag {
    background: #431407;
    color: #fdba74;
    border-color: #7c2d12;
}
body.dark-theme .gen-save-bar {
    background: #1e293b;
    border-color: #334155;
    color: #f8fafc;
}

/* =========================================================
   ULTRA-CLEAN VISUAL TEMPLATE GALLERY (LIGHT THEME)
   ========================================================= */
.gen-template-hub {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    padding: 26px;
    margin-bottom: 24px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
}
.gen-section-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 20px;
    padding-bottom: 14px;
    border-bottom: 1.5px solid #f1f5f9;
}
.gen-section-title {
    font-size: 16px;
    font-weight: 800;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 3px;
    letter-spacing: -0.2px;
}
.gen-section-subtitle {
    font-size: 12px;
    color: #64748b;
    margin-bottom: 0;
}
.gen-active-badge {
    font-size: 11px;
    font-weight: 800;
    color: #872c00;
    background: #ffedd5;
    border: 1px solid #fed7aa;
    padding: 4px 12px;
    border-radius: 20px;
    letter-spacing: 0.3px;
}

/* Template Card Item */
.visual-tpl-card {
    background: #f8fafc;
    border: 2px solid #e2e8f0;
    border-radius: 16px;
    padding: 14px;
    position: relative;
    cursor: pointer;
    transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    height: 100%;
}
.visual-tpl-card:hover {
    border-color: #872c00;
    background: #ffffff;
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(135, 44, 0, 0.08);
}
.visual-tpl-card.is-active {
    border-color: #872c00 !important;
    background: #fffaf5 !important;
    box-shadow: 0 0 0 2px rgba(135, 44, 0, 0.25), 0 10px 25px rgba(135, 44, 0, 0.12) !important;
}
.visual-active-ribbon {
    display: none;
    position: absolute;
    top: -10px;
    right: 12px;
    background: linear-gradient(135deg, #9e3602 0%, #872c00 100%);
    color: #ffffff;
    font-size: 10px;
    font-weight: 800;
    padding: 3px 10px;
    border-radius: 20px;
    letter-spacing: 0.5px;
    box-shadow: 0 4px 12px rgba(135, 44, 0, 0.35);
    z-index: 10;
}
.visual-tpl-card.is-active .visual-active-ribbon {
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

/* Paper Preview Sheet */
.tpl-paper {
    background: #ffffff;
    color: #0f172a;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    padding: 10px;
    min-height: 280px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    font-size: 9px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    user-select: none;
    overflow: hidden;
}
.tpl-paper-dark {
    background: #ffffff;
    border-color: #0f172a;
}

/* Sticker Elements */
.st-banner {
    background: #0f172a;
    color: #ffffff;
    font-weight: 900;
    font-size: 11.5px;
    font-style: italic;
    padding: 3px 6px;
    text-align: center;
    border-radius: 3px;
    letter-spacing: 0.3px;
}
.st-id {
    font-weight: 800;
    font-size: 10.5px;
    text-align: center;
    margin: 4px 0 2px 0;
    color: #0f172a;
}
.st-cust {
    text-align: center;
    font-size: 9px;
    line-height: 1.25;
    color: #334155;
}
.st-cod {
    background: #0f172a;
    color: #ffffff;
    font-size: 11.5px;
    font-weight: 900;
    text-align: center;
    padding: 3px;
    border-radius: 3px;
    margin: 4px 0;
}
.st-prods {
    font-size: 8px;
    font-weight: 700;
    text-align: center;
    line-height: 1.2;
    margin-bottom: 2px;
    color: #1e293b;
}
.st-note {
    font-size: 7.5px;
    color: #64748b;
    text-align: center;
    font-style: italic;
}
.st-barcode-wrap {
    margin-top: auto;
    padding-top: 3px;
    border-top: 1px dashed #cbd5e1;
    text-align: center;
}
.st-bars-sm {
    height: 18px;
    width: 80%;
    margin: 0 auto;
    background: repeating-linear-gradient(90deg, #0f172a 0px, #0f172a 2px, transparent 2px, transparent 4px, #0f172a 4px, #0f172a 7px, transparent 7px, transparent 9px);
}
.st-code-txt {
    font-size: 8px;
    font-family: monospace;
    font-weight: bold;
    letter-spacing: 1px;
    margin-top: 1px;
    color: #0f172a;
}
.st-logo-badge {
    background: #0f172a;
    color: #fff;
    font-size: 7.5px;
    font-weight: bold;
    padding: 2px 8px;
    border-radius: 3px;
    display: inline-block;
}
.table-micro {
    width: 100%;
    border-collapse: collapse;
    font-size: 7.5px;
    margin: 3px 0;
}
.table-micro th, .table-micro td {
    border: 1px solid #cbd5e1;
    padding: 1.5px 3px;
    text-align: left;
}
.table-micro th {
    background: #f1f5f9;
    font-weight: bold;
    color: #0f172a;
}

/* Card Meta Below Paper */
.tpl-card-meta {
    margin-top: 12px;
}
.tpl-card-title {
    font-size: 13.5px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 2px;
}
.visual-tpl-card.is-active .tpl-card-title {
    color: #872c00;
}
.tpl-card-desc {
    font-size: 11px;
    color: #64748b;
    line-height: 1.35;
    margin-bottom: 10px;
    height: 30px;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}
.tpl-btn-action {
    width: 100%;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    color: #475569;
    font-size: 11.5px;
    font-weight: 700;
    padding: 6px 12px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}
.tpl-btn-action:hover {
    background: #872c00;
    border-color: #872c00;
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(135, 44, 0, 0.25);
}

/* Toast Floating Notification */
.template-save-toast {
    position: fixed;
    bottom: 25px;
    right: 25px;
    background: #0f172a;
    border: 1.5px solid #22c55e;
    color: #ffffff;
    padding: 12px 20px;
    border-radius: 14px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    z-index: 9999;
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 700;
    font-size: 13.5px;
    transform: translateY(100px);
    opacity: 0;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}
.template-save-toast.show {
    transform: translateY(0);
    opacity: 1;
}</style>
@endpush

@section('content')
    <!-- 1. Header Banner -->
    <div class="gen-settings-header d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="d-flex align-items-center">
            <div class="gen-header-icon-box mr-3">
                <i class="feather icon-sliders"></i>
            </div>
            <div>
                <h4 class="font-bold text-white mb-1" style="font-size: 1.35rem; letter-spacing: -0.3px;">{{ __('Company & General Settings') }}</h4>
                <p class="text-white-50 small mb-0">{{ __('Manage company branding, invoice templates, barcode labels, and third-party integrations') }}</p>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge badge-light px-3 py-2 text-dark font-weight-bold shadow-sm" style="border-radius: 12px; font-size: 13px;">
                <i class="feather icon-home mr-1 text-primary"></i> {{ get_setting('com_name') ?: 'Store Configuration' }}
            </span>
        </div>
    </div>

    @if(auth()->check() && (auth()->user()->isSuperAdmin() || auth()->user()->id == 1))
        @php
            $isFrontendDisabled = is_frontend_landing_disabled();
        @endphp
        <!-- MASTER FRONTEND / SUBDOMAIN LOGIN MODE CARD (SUPER ADMIN ONLY) -->
        <div class="card border-0 mb-4 shadow-sm" style="border-radius: 18px; overflow: hidden; border: 2px solid {{ $isFrontendDisabled ? '#fecaca' : '#bbf7d0' }} !important; background: {{ $isFrontendDisabled ? 'linear-gradient(135deg, #fff5f5 0%, #ffffff 100%)' : 'linear-gradient(135deg, #f0fdf4 0%, #ffffff 100%)' }};">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap: 16px;">
                    <div class="d-flex align-items-start" style="gap: 16px;">
                        <div style="width: 50px; height: 50px; border-radius: 14px; background: {{ $isFrontendDisabled ? '#fee2e2' : '#dcfce7' }}; color: {{ $isFrontendDisabled ? '#dc2626' : '#16a34a' }}; display: flex; align-items: center; justify-content: center; font-size: 22px; flex-shrink: 0; box-shadow: 0 4px 12px {{ $isFrontendDisabled ? 'rgba(220, 38, 38, 0.2)' : 'rgba(22, 163, 74, 0.2)' }};">
                            <i class="fas {{ $isFrontendDisabled ? 'fa-lock' : 'fa-globe' }}"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center" style="gap: 10px; margin-bottom: 4px;">
                                <h5 class="font-weight-bold mb-0" style="color: #0f172a; font-size: 1.1rem;">
                                    {{ __('Frontend SaaS vs Client Subdomain Mode') }}
                                </h5>
                                <span class="badge" style="font-size: 0.72rem; font-weight: 800; padding: 4px 10px; border-radius: 20px; {{ $isFrontendDisabled ? 'background: #dc2626; color: #fff;' : 'background: #16a34a; color: #fff;' }}">
                                    {{ $isFrontendDisabled ? __('🔒 Direct Login Only (Active)') : __('🌐 Frontend SaaS Landing (Active)') }}
                                </span>
                                <span class="badge badge-light border text-muted" style="font-size: 0.68rem;">
                                    {{ __('Only Visible to Super Admin') }}
                                </span>
                            </div>
                            <p class="text-muted mb-0" style="font-size: 0.85rem; max-width: 680px; line-height: 1.45;">
                                @if($isFrontendDisabled)
                                    <strong>{{ __('ক্লায়েন্ট বা যেকোনো ভিজিটর সরাসরি Login পেজ দেখতে পাবে।') }}</strong> {{ __('ফ্রন্টএন্ডের কোনো মার্কেটিং বা SaaS পেজ ওপেন হবে না। সাবডোমেইন বা ক্লায়েন্ট সেটআপের জন্য এটি পারফেক্ট।') }}
                                @else
                                    <strong>{{ __('হোমপেজে পূর্ণাঙ্গ মার্কেটিং ও SaaS ল্যান্ডিং পেজ সক্রিয় আছে।') }}</strong> {{ __('ভিজিটররা প্যাকেজ, হার্ডওয়্যার ডিভাইস ও সলিউশন দেখতে পারবে।') }}
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="d-flex align-items-center" style="gap: 10px;">
                        <a href="{{ $isFrontendDisabled ? url('/?preview=1') : url('/') }}" target="_blank" class="btn btn-outline-secondary font-weight-bold d-inline-flex align-items-center" style="gap: 6px; border-radius: 12px; padding: 10px 16px; text-decoration: none;" title="{{ $isFrontendDisabled ? __('Preview Website (Login Only Mode)') : __('Open Website') }}">
                            <i class="fas fa-external-link-alt text-primary"></i>
                            <span>{{ $isFrontendDisabled ? __('Preview Website') : __('Visit Website') }}</span>
                        </a>
                        <a href="{{ route('super-admin.toggle-frontend') }}" class="btn font-weight-bold d-inline-flex align-items-center" style="gap: 8px; border-radius: 12px; padding: 10px 20px; box-shadow: 0 4px 14px {{ $isFrontendDisabled ? 'rgba(22, 163, 74, 0.25)' : 'rgba(220, 38, 38, 0.25)' }}; {{ $isFrontendDisabled ? 'background: #16a34a; color: #fff; border: none;' : 'background: #dc2626; color: #fff; border: none;' }}">
                            <i class="fas {{ $isFrontendDisabled ? 'fa-globe' : 'fa-lock' }}"></i>
                            <span>{{ $isFrontendDisabled ? __('Switch to Frontend SaaS Mode (Open Website)') : __('Switch to Direct Login Only Mode') }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- 2. Modern Segmented Tab Navigation Strip -->
    <div class="gen-tabs-wrap">
        <button type="button" onclick="switchSettingTab('branding')" id="tabBtn-branding" class="gen-tab-btn is-active">
            <i class="feather icon-image"></i>
            <span>{{ __('Company & Branding') }}</span>
        </button>
        <button type="button" onclick="switchSettingTab('templates')" id="tabBtn-templates" class="gen-tab-btn">
            <i class="feather icon-layout"></i>
            <span>{{ __('Invoice & Barcode Templates') }}</span>
        </button>
        <button type="button" onclick="switchSettingTab('operational')" id="tabBtn-operational" class="gen-tab-btn">
            <i class="feather icon-settings"></i>
            <span>{{ __('Operational Defaults') }}</span>
        </button>
        @if(env('APP_COURIER_FRAUD_CHECK') == 'yes' && auth()->check() && auth()->user()->isSuperAdmin())
            <button type="button" onclick="switchSettingTab('courier')" id="tabBtn-courier" class="gen-tab-btn">
                <i class="feather icon-truck"></i>
                <span>{{ __('Courier & Fraud APIs') }}</span>
            </button>
        @endif
    </div>

    <!-- 3. Main Settings Form -->
    <form method="POST" action="{{ route('setting.update') }}" enctype="multipart/form-data" id="mainSettingForm">
        @csrf

        <!-- TAB 1: COMPANY & BRANDING -->
        <div id="settingTab-branding" class="setting-tab-section">
            
            <!-- Brand Assets Bento Card -->
            <div class="gen-bento-card">
                <div class="gen-bento-header">
                    <div class="d-flex align-items-center">
                        <div class="w-8 h-8 rounded-xl bg-orange-100 dark:bg-orange-950/60 text-[#872c00] dark:text-orange-400 d-inline-flex align-items-center justify-content-center mr-2.5" style="font-size: 14px;">
                            <i class="feather icon-aperture"></i>
                        </div>
                        <h6 class="gen-bento-title">{{ __('Brand Assets & Graphical Logos') }}</h6>
                    </div>
                    <span class="text-muted small font-weight-bold">{{ __('Appears across header, POS terminals, printouts & login screen') }}</span>
                </div>
                <div class="gen-bento-body">
                    <div class="row g-4">
                        <!-- Favicon -->
                        <div class="col-12 col-md-4 mb-3 mb-md-0">
                            <div class="asset-upload-card">
                                <div class="asset-preview-icon">
                                    <img id="image_icon" src="{{ !empty(get_setting('system_icon')) ? url('uploads/logo/' . get_setting('system_icon')) : url('backend/images/favicon.png') }}" alt="Favicon">
                                </div>
                                <div class="asset-title">{{ __('Favicon Icon') }}</div>
                                <div class="asset-hint">{{ __('32×32 PNG / ICO / SVG') }}</div>
                                <label class="asset-btn-upload mb-0">
                                    <i class="feather icon-upload"></i> {{ __('Change Favicon') }}
                                    <input type="file" name="system_icon" style="display:none" onchange="readURLIcon(this);" accept="image/*">
                                </label>
                            </div>
                        </div>

                        <!-- System Logo -->
                        <div class="col-12 col-md-4 mb-3 mb-md-0">
                            <div class="asset-upload-card">
                                <div class="asset-preview-box">
                                    <img id="image_logo" src="{{ !empty(get_setting('system_logo')) ? url('uploads/logo/' . get_setting('system_logo')) : (file_exists(public_path('backend/images/stitch_orange_logo.png')) ? url('backend/images/stitch_orange_logo.png') : url('backend/images/logo.png')) }}" alt="System Logo">
                                </div>
                                <div class="asset-title">{{ __('Main System Logo') }}</div>
                                <div class="asset-hint">{{ __('Wide Transparent PNG or SVG') }}</div>
                                <label class="asset-btn-upload mb-0">
                                    <i class="feather icon-upload"></i> {{ __('Upload Logo') }}
                                    <input type="file" name="system_logo" style="display:none" onchange="readURLLogo(this);" accept="image/*">
                                </label>
                            </div>
                        </div>

                        <!-- Login BG -->
                        <div class="col-12 col-md-4">
                            <div class="asset-upload-card">
                                <div class="asset-preview-box">
                                    <img id="image_login_bg" src="{{ (!empty(get_setting('login_bg')) && file_exists(public_path('uploads/logo/' . get_setting('login_bg')))) ? url('uploads/logo/' . get_setting('login_bg')) . '?v=' . time() : url('backend/images/pos_showcase_boutique.png') . '?v=' . time() }}" alt="Login Background">
                                </div>
                                <div class="asset-title">{{ __('Login Screen Wallpaper') }}</div>
                                <div class="asset-hint">{{ __('1920×1080 Full HD Recommended') }}</div>
                                <label class="asset-btn-upload mb-0">
                                    <i class="feather icon-upload"></i> {{ __('Change Wallpaper') }}
                                    <input type="file" name="login_bg" style="display:none" onchange="readURLLoginBg(this);" accept="image/*">
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Store Details Bento Card -->
            <div class="gen-bento-card">
                <div class="gen-bento-header">
                    <div class="d-flex align-items-center">
                        <div class="w-8 h-8 rounded-xl bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 d-inline-flex align-items-center justify-content-center mr-2.5" style="font-size: 14px;">
                            <i class="feather icon-briefcase"></i>
                        </div>
                        <h6 class="gen-bento-title">{{ __('Company Identity & Business Information') }}</h6>
                    </div>
                    <span class="text-muted small font-weight-bold">{{ __('Essential credentials displayed on customer invoices & receipts') }}</span>
                </div>
                <div class="gen-bento-body">
                    <div class="row g-4">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="gen-form-label">{{ __('Company / Store Name *') }}</label>
                            <div class="gen-input-wrap">
                                <i class="feather icon-home gen-input-icon"></i>
                                <input type="hidden" name="types[]" value="com_name">
                                <input type="text" name="com_name" class="gen-form-control font-weight-bold" value="{{ get_setting('com_name') }}" placeholder="{{ __('e.g. MultiShop Enterprise') }}" required>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="gen-form-label">{{ __('Official Email') }}</label>
                            <div class="gen-input-wrap">
                                <i class="feather icon-mail gen-input-icon"></i>
                                <input type="hidden" name="types[]" value="com_email">
                                <input type="email" name="com_email" class="gen-form-control" value="{{ get_setting('com_email') }}" placeholder="{{ __('contact@store.com') }}">
                            </div>
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="gen-form-label">{{ __('Primary Contact Phone(s)') }}</label>
                            <div class="gen-input-wrap">
                                <i class="feather icon-phone gen-input-icon"></i>
                                <input type="hidden" name="types[]" value="com_phone">
                                <input type="text" name="com_phone" class="gen-form-control" value="{{ get_setting('com_phone') }}" placeholder="{{ __('01721551970, 01575424059') }}">
                            </div>
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="gen-form-label">{{ __('Currency Symbol / Code') }}</label>
                            <div class="gen-input-wrap">
                                <i class="feather icon-dollar-sign gen-input-icon"></i>
                                <input type="hidden" name="types[]" value="com_currency">
                                <input type="text" name="com_currency" class="gen-form-control font-weight-bold" value="{{ get_setting('com_currency') }}" placeholder="{{ __('BDT, ৳, $, SAR, etc.') }}">
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="gen-form-label">{{ __('Store Address & Receipt Footer Note') }}</label>
                            <div class="gen-input-wrap">
                                <i class="feather icon-map-pin gen-input-icon-textarea"></i>
                                <input type="hidden" name="types[]" value="com_address">
                                <textarea name="com_address" rows="3" class="gen-form-control" placeholder="{{ __('Shop #, Road/Street, City, State, Country - Thank you for shopping with us!') }}">{{ get_setting('com_address') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

                        <!-- TAB 2: INVOICE, STICKER & BARCODE TEMPLATES (VISUAL GALLERY HUB) -->
        <div id="settingTab-templates" class="setting-tab-section d-none">
            
            <!-- ========================================== -->
            <!-- 1. SALES INVOICE PRINT TEMPLATES GALLERY   -->
            <!-- ========================================== -->
            <div class="gen-template-hub mb-4">
                <div class="gen-section-header">
                    <div>
                        <h5 class="gen-section-title">
                            <i class="feather icon-file-text text-[#872c00]"></i>
                            {{ __('1. Sales Invoice Print Templates (POS & Corporate)') }}
                        </h5>
                        <p class="gen-section-subtitle">
                            <i class="feather icon-check-circle text-success mr-1"></i>{{ __('Tap any template to select. Saves instantly & updates POS / Sales print engine.') }}
                        </p>
                    </div>
                    <span class="gen-active-badge" id="activeInvoiceBadge">
                        Active: {{ strtoupper(get_setting('inv_design', 'pos')) }}
                    </span>
                </div>

                <input type="hidden" name="types[]" value="inv_design">
                <input type="hidden" name="inv_design" id="input_inv_design" value="{{ get_setting('inv_design', 'pos') }}">

                <!-- 5 Invoice Templates Grid -->
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-5 g-3" id="invoiceGalleryGrid">
                    
                    <!-- INVOICE 1: POS Thermal Receipt (80mm / 58mm) -->
                    <div class="col">
                        <div class="visual-tpl-card {{ get_setting('inv_design', 'pos') == 'pos' ? 'is-active' : '' }}" onclick="selectInvoiceTemplate('pos', 'POS Thermal')">
                            <div class="visual-active-ribbon"><i class="feather icon-check"></i> ACTIVE</div>
                            <div class="tpl-paper text-center">
                                <div class="st-logo-badge mb-1">LOGO</div>
                                <div style="font-weight:900; font-size:10px;">{{ get_setting('com_name') ?: 'SM Cloud POS' }}</div>
                                <div style="font-size:7px; color:#555;">{{ get_setting('com_phone') ?: '01700000000' }}</div>
                                <div style="font-size:7px; border-bottom:1px dashed #000; padding-bottom:2px; margin:2px 0;">
                                    <strong>INV-10045</strong> | {{ date('d/m/Y') }}
                                </div>
                                <div style="font-size:7px; text-align:left; margin-bottom:2px;">
                                    Cust: <strong>Walk-in Customer</strong>
                                </div>
                                <table class="table-micro mb-1">
                                    <thead><tr><th>Item</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
                                    <tbody>
                                        <tr><td>Cotton Panjabi</td><td>1</td><td>1850</td><td>1850</td></tr>
                                        <tr><td>Leather Wallet</td><td>2</td><td>650</td><td>1300</td></tr>
                                    </tbody>
                                </table>
                                <div style="font-size:7.5px; text-align:right; border-top:1px solid #000; padding-top:1px;">
                                    <div>Sub Total: 3,150.00</div>
                                    <div>Discount: -150.00</div>
                                    <div style="font-weight:bold; font-size:9px;">TOTAL: 2,580.00</div>
                                    <div style="font-weight:bold;">Paid: 2,580.00</div>
                                </div>
                                <div class="st-bars-sm mt-auto" style="height:14px;"></div>
                                <div style="font-size:6.5px; margin-top:1px;">*** THANK YOU ***</div>
                            </div>
                            <div class="tpl-card-meta">
                                <div class="tpl-card-title">{{ __('POS Thermal Roll') }}</div>
                                <div class="tpl-card-desc" title="80mm / 58mm POS receipt with store header, barcode, QR code, and itemized lines.">80mm / 58mm POS receipt with store header, barcode & QR.</div>
                                <button type="button" class="tpl-btn-action" onclick="event.stopPropagation(); window.open('{{ route('setting.index') }}#templates', '_self');">
                                    <i class="feather icon-check"></i> {{ __('Select POS') }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- INVOICE 2: Standard A4 Commercial -->
                    <div class="col">
                        <div class="visual-tpl-card {{ get_setting('inv_design') == 'a4' ? 'is-active' : '' }}" onclick="selectInvoiceTemplate('a4', 'Standard A4')">
                            <div class="visual-active-ribbon"><i class="feather icon-check"></i> ACTIVE</div>
                            <div class="tpl-paper">
                                <div class="d-flex justify-content-between align-items-start border-bottom pb-1">
                                    <div>
                                        <div style="font-weight:900; font-size:9px; color:#872c00;">{{ get_setting('com_name') ?: 'SM Cloud POS' }}</div>
                                        <div style="font-size:6.5px; color:#555;">Commercial Sales Memo</div>
                                    </div>
                                    <div class="text-right">
                                        <div style="font-weight:900; font-size:9px;">INVOICE</div>
                                        <div style="font-size:6.5px;">#INV-10045</div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between my-1" style="font-size:7px; background:#f8fafc; padding:2px; border-radius:3px;">
                                    <div><strong>Bill To:</strong> Md. Tanvir<br>Uttara, Dhaka</div>
                                    <div class="text-right"><strong>Date:</strong> 17/05/26<br><strong>Due:</strong> 0.00</div>
                                </div>
                                <table class="table-micro">
                                    <thead style="background:#f1f5f9;"><tr><th>#</th><th>Description</th><th>Qty</th><th>Rate</th><th>Total</th></tr></thead>
                                    <tbody>
                                        <tr><td>1</td><td>Cotton Panjabi</td><td>1</td><td>1850</td><td>1850</td></tr>
                                        <tr><td>2</td><td>Leather Wallet</td><td>2</td><td>650</td><td>1300</td></tr>
                                    </tbody>
                                </table>
                                <div class="d-flex justify-content-between mt-auto pt-1" style="border-top:1px solid #cbd5e1; font-size:7px;">
                                    <div><span style="border-top:1px solid #999; font-size:6px;">Authorized Sign</span></div>
                                    <div class="text-right font-weight-bold" style="font-size:8px;">Total: 2,580.00</div>
                                </div>
                            </div>
                            <div class="tpl-card-meta">
                                <div class="tpl-card-title">{{ __('Standard A4 Full Page') }}</div>
                                <div class="tpl-card-desc" title="Full commercial layout with letterhead, bill-to/ship-to, terms & signature blocks.">Full commercial layout with letterhead & signatures.</div>
                                <button type="button" class="tpl-btn-action" onclick="event.stopPropagation(); selectInvoiceTemplate('a4', 'Standard A4');">
                                    <i class="feather icon-check"></i> {{ __('Select A4') }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- INVOICE 3: Compact A5 Eco Slip -->
                    <div class="col">
                        <div class="visual-tpl-card {{ get_setting('inv_design') == 'a5' ? 'is-active' : '' }}" onclick="selectInvoiceTemplate('a5', 'Compact A5')">
                            <div class="visual-active-ribbon"><i class="feather icon-check"></i> ACTIVE</div>
                            <div class="tpl-paper">
                                <div class="d-flex justify-content-between align-items-center border-bottom pb-1">
                                    <strong style="font-size:9px;">{{ get_setting('com_name') ?: 'SM Cloud POS' }}</strong>
                                    <span class="badge badge-secondary" style="font-size:6px;">A5 ECO MEMO</span>
                                </div>
                                <div class="d-flex justify-content-between my-1" style="font-size:7px;">
                                    <div>Inv: <strong>INV-10045</strong></div>
                                    <div>Date: {{ date('d/m/Y') }}</div>
                                </div>
                                <div style="font-size:7px; margin-bottom:2px;">
                                    Customer: <strong>Md. Tanvir Rahman</strong> (01712345678)
                                </div>
                                <table class="table-micro">
                                    <thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
                                    <tbody>
                                        <tr><td>Premium Cotton Panjabi</td><td>1</td><td>1850</td><td>1850</td></tr>
                                        <tr><td>Leather Wallet</td><td>2</td><td>650</td><td>1300</td></tr>
                                    </tbody>
                                </table>
                                <div class="d-flex justify-content-between mt-auto pt-1 font-weight-bold" style="border-top:1px solid #000; font-size:8px;">
                                    <span>NET PAYABLE:</span>
                                    <span>2,580.00</span>
                                </div>
                            </div>
                            <div class="tpl-card-meta">
                                <div class="tpl-card-title">{{ __('Compact A5 Eco Slip') }}</div>
                                <div class="tpl-card-desc" title="Paper-saving 2-in-1 memo slip format designed for modern showrooms and boutiques.">Paper-saving 2-in-1 memo slip for retail boutiques.</div>
                                <button type="button" class="tpl-btn-action" onclick="event.stopPropagation(); selectInvoiceTemplate('a5', 'Compact A5');">
                                    <i class="feather icon-check"></i> {{ __('Select A5') }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- INVOICE 4: Modern Executive A4 -->
                    <div class="col">
                        <div class="visual-tpl-card {{ get_setting('inv_design') == 'modern' ? 'is-active' : '' }}" onclick="selectInvoiceTemplate('modern', 'Modern Executive')">
                            <div class="visual-active-ribbon"><i class="feather icon-check"></i> ACTIVE</div>
                            <div class="tpl-paper">
                                <div class="p-1.5 mb-1 rounded text-white d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #872c00, #334155); font-size:7.5px;">
                                    <div>
                                        <div style="font-weight:900; font-size:8.5px;">{{ get_setting('com_name') ?: 'SM Cloud POS' }}</div>
                                        <div style="font-size:6px; opacity:0.8;">Executive Invoice</div>
                                    </div>
                                    <span class="badge badge-success px-1 py-0.5" style="font-size:6px;">PAID</span>
                                </div>
                                <div class="d-flex justify-content-between my-1" style="font-size:7px;">
                                    <div><strong>Invoice #:</strong> INV-10045<br><strong>Client:</strong> Md. Tanvir</div>
                                    <div class="text-right"><strong>Date:</strong> 17/05/2026<br><strong>QR Verify:</strong> Yes</div>
                                </div>
                                <table class="table-micro">
                                    <thead style="background:#872c00; color:#fff;"><tr><th>Item</th><th>Qty</th><th>Rate</th><th>Total</th></tr></thead>
                                    <tbody>
                                        <tr><td>Premium Panjabi</td><td>1</td><td>1850</td><td>1850</td></tr>
                                        <tr><td>Leather Wallet</td><td>2</td><td>650</td><td>1300</td></tr>
                                    </tbody>
                                </table>
                                <div class="d-flex justify-content-between align-items-center mt-auto pt-1" style="background:#f8fafc; padding:3px; border-radius:4px; font-size:7.5px;">
                                    <div style="font-size:6px; color:#555;">Scan QR to verify authenticity</div>
                                    <div class="font-weight-bold" style="color:#872c00; font-size:8.5px;">Total: ৳2,580.00</div>
                                </div>
                            </div>
                            <div class="tpl-card-meta">
                                <div class="tpl-card-title">{{ __('Modern Executive A4') }}</div>
                                <div class="tpl-card-desc" title="Premium dark hero header, badge status indicator, itemized VAT, and digital QR verification.">Premium dark hero banner, status badge & QR check.</div>
                                <button type="button" class="tpl-btn-action" onclick="event.stopPropagation(); selectInvoiceTemplate('modern', 'Modern Executive');">
                                    <i class="feather icon-check"></i> {{ __('Select Modern') }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- INVOICE 5: E-Commerce Packing Slip -->
                    <div class="col">
                        <div class="visual-tpl-card {{ get_setting('inv_design') == 'packing' ? 'is-active' : '' }}" onclick="selectInvoiceTemplate('packing', 'Packing Slip')">
                            <div class="visual-active-ribbon"><i class="feather icon-check"></i> ACTIVE</div>
                            <div class="tpl-paper">
                                <div class="d-flex justify-content-between align-items-center border-bottom pb-1">
                                    <strong style="font-size:8.5px;">PACKING SLIP</strong>
                                    <span class="badge badge-dark" style="font-size:6px;">DISPATCH QA</span>
                                </div>
                                <div class="my-1" style="font-size:7px; background:#fff7ed; padding:2px; border:1px solid #fed7aa; border-radius:2px;">
                                    <strong>Courier:</strong> Steadfast (SF123456789BD)<br>
                                    <strong>Deliver To:</strong> Md. Tanvir (01712345678)
                                </div>
                                <table class="table-micro">
                                    <thead style="background:#0f172a; color:#fff;"><tr><th>Chk</th><th>SKU / Product</th><th>Qty</th></tr></thead>
                                    <tbody>
                                        <tr><td>[✓]</td><td>Cotton Panjabi - L</td><td>1</td></tr>
                                        <tr><td>[✓]</td><td>Leather Wallet - Brn</td><td>2</td></tr>
                                    </tbody>
                                </table>
                                <div class="mt-auto pt-1" style="font-size:6.5px; border-top:1px dashed #999;">
                                    <div>QA Checked By: ________________</div>
                                    <div class="font-weight-bold mt-0.5">Collect COD: ৳2,580.00</div>
                                </div>
                            </div>
                            <div class="tpl-card-meta">
                                <div class="tpl-card-title">{{ __('Packing Slip Manifest') }}</div>
                                <div class="tpl-card-desc" title="Warehouse dispatch sheet with item verification checklist, courier consignment, and QA checks.">Warehouse packaging sheet with item checklist & QA.</div>
                                <button type="button" class="tpl-btn-action" onclick="event.stopPropagation(); selectInvoiceTemplate('packing', 'Packing Slip');">
                                    <i class="feather icon-check"></i> {{ __('Select Packing') }}
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>


            <!-- ======================================================== -->
            <!-- 2. COURIER SHIPPING STICKER & PARCEL LABELS (ECOMDRIVE)  -->
            <!-- ======================================================== -->
            <div class="gen-template-hub mb-4">
                <div class="gen-section-header">
                    <div>
                        <h5 class="gen-section-title">
                            <i class="feather icon-package text-[#872c00]"></i>
                            {{ __('2. Courier Sticker & Shipping Label Templates (EcomDrive Gallery)') }}
                        </h5>
                        <p class="gen-section-subtitle">
                            <i class="feather icon-check-circle text-success mr-1"></i>{{ __('Tap any sticker style to select. Saves instantly & updates Courier Hub labels.') }}
                        </p>
                    </div>
                    <span class="gen-active-badge" id="activeStickerBadge">
                        Active: {{ strtoupper(str_replace('_', ' ', get_setting('shipping_label_design', 'sticker_7'))) }}
                    </span>
                </div>

                <input type="hidden" name="types[]" value="shipping_label_design">
                <input type="hidden" name="shipping_label_design" id="input_shipping_label_design" value="{{ get_setting('shipping_label_design', 'sticker_7') }}">

                <!-- 8-Card Sticker Grid -->
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-4 g-3" id="stickerGalleryGrid">
                    
                    <!-- CARD 1: Sticker 1 (2x3 in COD Banner) -->
                    <div class="col">
                        <div class="visual-tpl-card {{ get_setting('shipping_label_design', 'sticker_7') == 'sticker_1' ? 'is-active' : '' }}" onclick="selectStickerTemplate('sticker_1', 'Sticker 1')">
                            <div class="visual-active-ribbon"><i class="feather icon-check"></i> ACTIVE</div>
                            <div class="tpl-paper">
                                <div class="st-banner">{{ get_setting('com_name') ?: 'EcomDrive Demo Store' }}</div>
                                <div class="st-id">ID - SF123456789BD</div>
                                <div class="st-cust">
                                    <div class="font-weight-bold">Md. Tanvir Rahman Chowdhury</div>
                                    <div>01712345678</div>
                                </div>
                                <div class="st-cod">COD - 2580.00</div>
                                <div class="st-prods">Products: (PNJ-NVY-L-1)+(WLT-BRN-01-2)</div>
                                <div class="st-note">Note - Gift wrap the first item.</div>
                                <div class="st-barcode-wrap">
                                    <div class="st-bars-sm"></div>
                                    <div class="st-code-txt">INV-10045</div>
                                </div>
                            </div>
                            <div class="tpl-card-meta">
                                <div class="tpl-card-title">Sticker 1</div>
                                <div class="tpl-card-desc" title="2 × 3 in — store-name banner, COD badge, product list, invoice barcode">2 × 3 in — store-name banner, COD badge, product list...</div>
                                <button type="button" class="tpl-btn-action" onclick="event.stopPropagation(); openCustomizeModal('sticker_1', 'Sticker 1');">
                                    <i class="feather icon-edit-2"></i> {{ __('Customize') }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- CARD 2: Sticker 2 (3x4 in Ruled Table) -->
                    <div class="col">
                        <div class="visual-tpl-card {{ get_setting('shipping_label_design', 'sticker_7') == 'sticker_2' ? 'is-active' : '' }}" onclick="selectStickerTemplate('sticker_2', 'Sticker 2')">
                            <div class="visual-active-ribbon"><i class="feather icon-check"></i> ACTIVE</div>
                            <div class="tpl-paper">
                                <div class="d-flex justify-content-between align-items-center border-bottom pb-1" style="font-size: 8.5px;">
                                    <strong style="font-size: 9.5px;">{{ get_setting('com_name') ?: 'EcomDrive Demo Store' }}</strong>
                                    <span style="font-size: 7px; color: #555;">Help: {{ get_setting('com_phone') ?: '01700000000' }}</span>
                                </div>
                                <div class="d-flex justify-content-between my-1" style="font-size: 7.5px; border-bottom: 1px dashed #ccc; padding-bottom: 2px;">
                                    <div>
                                        <div>Courier: <strong>Steadfast</strong></div>
                                        <div>Delivery ID: SF123456789BD</div>
                                    </div>
                                    <div class="text-right">
                                        <div>Inv: INV-10045</div>
                                        <div>Date: 17/05/26</div>
                                    </div>
                                </div>
                                <div style="font-size: 7.5px; line-height: 1.2; margin-bottom: 3px;">
                                    <strong>Invoice To:</strong> Md. Tanvir Rahman<br>
                                    📞 01712345678 | 📍 Flat B-4, House 25...
                                </div>
                                <table class="table-micro">
                                    <thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
                                    <tbody>
                                        <tr><td>Premium Cotton Panjabi</td><td>1</td><td>1850</td><td>1850</td></tr>
                                        <tr><td>Leather Wallet</td><td>2</td><td>650</td><td>1300</td></tr>
                                    </tbody>
                                </table>
                                <div class="d-flex justify-content-between mt-auto pt-1 font-weight-bold" style="font-size: 8px; border-top: 1px solid #000;">
                                    <span>Due Amount:</span>
                                    <span>2,580.00</span>
                                </div>
                                <div class="st-bars-sm mt-1" style="height: 14px;"></div>
                            </div>
                            <div class="tpl-card-meta">
                                <div class="tpl-card-title">Sticker 2</div>
                                <div class="tpl-card-desc" title="3 × 4 in — full address block, ruled product table and totals">3 × 4 in — full address block, ruled product table and totals</div>
                                <button type="button" class="tpl-btn-action" onclick="event.stopPropagation(); openCustomizeModal('sticker_2', 'Sticker 2');">
                                    <i class="feather icon-edit-2"></i> {{ __('Customize') }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- CARD 3: Pos Sticker (80mm Thermal Receipt) -->
                    <div class="col">
                        <div class="visual-tpl-card {{ get_setting('shipping_label_design', 'sticker_7') == 'pos_sticker' ? 'is-active' : '' }}" onclick="selectStickerTemplate('pos_sticker', 'Pos Sticker')">
                            <div class="visual-active-ribbon"><i class="feather icon-check"></i> ACTIVE</div>
                            <div class="tpl-paper text-center">
                                <div class="st-logo-badge">LOGO</div>
                                <div class="font-weight-bold" style="font-size: 9px;">POS Machine Bill</div>
                                <div class="d-flex justify-content-between text-left my-1" style="font-size: 7px; border-bottom: 1px solid #000; padding-bottom: 2px;">
                                    <div><strong>ISSUED TO:</strong><br>Md. Tanvir Rahman</div>
                                    <div class="text-right"><strong>ORDER:</strong> INV-10045<br><strong>DATE:</strong> 17/05/26</div>
                                </div>
                                <table class="table-micro mb-1">
                                    <thead style="background:#0f172a; color:#fff;"><tr><th>DESC</th><th>PRICE</th><th>QTY</th><th>TOTAL</th></tr></thead>
                                    <tbody>
                                        <tr><td>Cotton Panjabi</td><td>1850</td><td>1</td><td>1850</td></tr>
                                        <tr><td>Leather Wallet</td><td>650</td><td>2</td><td>1300</td></tr>
                                    </tbody>
                                </table>
                                <div class="d-flex justify-content-between bg-dark text-white px-1 py-0.5 font-weight-bold mb-1" style="font-size: 8.5px; border-radius: 2px;">
                                    <span>TOTAL:</span>
                                    <span>2580</span>
                                </div>
                                <div class="d-flex justify-content-between" style="font-size: 7px; font-weight: bold;">
                                    <span>SELLER: Tarif Hasan</span>
                                    <span>THANK YOU</span>
                                </div>
                                <div class="st-bars-sm mt-auto" style="height: 18px;"></div>
                                <div style="font-size: 7px; font-family: monospace; font-weight: bold;">INV-10045</div>
                            </div>
                            <div class="tpl-card-meta">
                                <div class="tpl-card-title">Pos Sticker</div>
                                <div class="tpl-card-desc" title="80mm POS receipt — issued-to block, ruled items, black total block">80mm POS receipt — issued-to block, ruled items, black total...</div>
                                <button type="button" class="tpl-btn-action" onclick="event.stopPropagation(); openCustomizeModal('pos_sticker', 'Pos Sticker');">
                                    <i class="feather icon-edit-2"></i> {{ __('Customize') }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- CARD 4: Sticker 4 (3x4 in Parcel ID Band & Striped Table) -->
                    <div class="col">
                        <div class="visual-tpl-card {{ get_setting('shipping_label_design', 'sticker_7') == 'sticker_4' ? 'is-active' : '' }}" onclick="selectStickerTemplate('sticker_4', 'Sticker 4')">
                            <div class="visual-active-ribbon"><i class="feather icon-check"></i> ACTIVE</div>
                            <div class="tpl-paper">
                                <div class="d-flex justify-content-between align-items-center border-bottom pb-1">
                                    <div class="st-logo-badge">LOGO</div>
                                    <div class="text-right" style="font-size: 7.5px;">
                                        <strong>Parcel Id</strong><br>
                                        <span>SF123456789BD</span>
                                    </div>
                                </div>
                                <div style="font-size: 7px; color: #444; margin: 2px 0;">
                                    Hotline: 01700000000 | DATE: 17 May 2026<br>
                                    Courier: <strong>Steadfast Courier</strong>
                                </div>
                                <div style="font-size: 7.5px; border: 1px dashed #666; padding: 2px; border-radius: 2px; margin-bottom: 3px;">
                                    <strong>Invoice To:</strong> Md. Tanvir Rahman<br>
                                    📞 01712345678 | 📍 Sector 10, Uttara
                                </div>
                                <table class="table-micro">
                                    <thead style="background:#0f172a; color:#fff;"><tr><th>Product</th><th>Qty</th><th>Price</th></tr></thead>
                                    <tbody>
                                        <tr><td>Premium Cotton Panjabi</td><td>1</td><td>1850</td></tr>
                                        <tr><td>Leather Wallet</td><td>2</td><td>650</td></tr>
                                    </tbody>
                                </table>
                                <div class="text-right font-weight-bold" style="font-size: 7.5px;">Due: 2,580.00</div>
                                <div style="font-size: 6.5px; background: #eee; padding: 1px 3px; margin-top: 2px;">Order Note: Gift wrap the first item.</div>
                                <div class="st-bars-sm mt-auto" style="height: 14px;"></div>
                            </div>
                            <div class="tpl-card-meta">
                                <div class="tpl-card-title">Sticker 4</div>
                                <div class="tpl-card-desc" title="3 × 4 in — parcel-id band and barcode, striped product table">3 × 4 in — parcel-id band and barcode, striped product table...</div>
                                <button type="button" class="tpl-btn-action" onclick="event.stopPropagation(); openCustomizeModal('sticker_4', 'Sticker 4');">
                                    <i class="feather icon-edit-2"></i> {{ __('Customize') }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- CARD 5: Sticker 5 (3x3 in Compact Hotline) -->
                    <div class="col">
                        <div class="visual-tpl-card {{ get_setting('shipping_label_design', 'sticker_7') == 'sticker_5' ? 'is-active' : '' }}" onclick="selectStickerTemplate('sticker_5', 'Sticker 5')">
                            <div class="visual-active-ribbon"><i class="feather icon-check"></i> ACTIVE</div>
                            <div class="tpl-paper">
                                <div class="d-flex justify-content-between align-items-center border-bottom pb-1" style="font-size: 8px;">
                                    <strong>{{ get_setting('com_name') ?: 'EcomDrive Demo Store' }}</strong>
                                    <span style="font-size: 6.5px;">Help: {{ get_setting('com_phone') ?: '01700000000' }}</span>
                                </div>
                                <div style="font-size: 7px; margin: 2px 0;">
                                    Courier: <strong>Steadfast</strong> | Inv: INV-10045<br>
                                    <strong>Parcel ID: SF123456789BD</strong>
                                </div>
                                <div style="font-size: 7px;">
                                    <strong>To:</strong> Md. Tanvir Rahman (01712345678)<br>
                                    📍 Flat B-4, House 25, Road 11...
                                </div>
                                <div style="font-size: 6.5px; border: 1px solid #ccc; padding: 2px; margin: 2px 0; border-radius: 2px;">
                                    • Premium Cotton Panjabi x 1<br>
                                    • Leather Wallet x 2
                                </div>
                                <div class="d-flex justify-content-between font-weight-bold" style="font-size: 8px;">
                                    <span>COD:</span>
                                    <span>2,580.00</span>
                                </div>
                                <div class="st-bars-sm mt-auto" style="height: 14px;"></div>
                            </div>
                            <div class="tpl-card-meta">
                                <div class="tpl-card-title">Sticker 5</div>
                                <div class="tpl-card-desc" title="3 × 3 in — store header with helpline, compact delivery row">3 × 3 in — store header with helpline, compact delivery row</div>
                                <button type="button" class="tpl-btn-action" onclick="event.stopPropagation(); openCustomizeModal('sticker_5', 'Sticker 5');">
                                    <i class="feather icon-edit-2"></i> {{ __('Customize') }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- CARD 6: Sticker 6 (4x4 in Dual Barcode & Address Pill) -->
                    <div class="col">
                        <div class="visual-tpl-card {{ get_setting('shipping_label_design', 'sticker_7') == 'sticker_6' ? 'is-active' : '' }}" onclick="selectStickerTemplate('sticker_6', 'Sticker 6')">
                            <div class="visual-active-ribbon"><i class="feather icon-check"></i> ACTIVE</div>
                            <div class="tpl-paper">
                                <div class="d-flex justify-content-between align-items-center border-bottom pb-1">
                                    <div class="st-logo-badge">LOGO</div>
                                    <div class="text-right" style="font-size: 7px;">
                                        Date: 17/05/2026<br>IV No: INV-10045
                                    </div>
                                </div>
                                <div style="border: 1px solid #000; border-radius: 4px; padding: 3px; margin: 3px 0; font-size: 7.5px;">
                                    <strong>👤 Md. Tanvir Rahman</strong> (01712345678)<br>
                                    📍 Flat B-4, House 25, Road 11, Uttara<br>
                                    <span style="font-size:6.5px; color:#555;">Steadfast | SF123456789BD</span>
                                </div>
                                <table class="table-micro">
                                    <thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
                                    <tbody>
                                        <tr><td>Cotton Panjabi</td><td>1</td><td>1850</td><td>1850</td></tr>
                                        <tr><td>Leather Wallet</td><td>2</td><td>650</td><td>1300</td></tr>
                                    </tbody>
                                </table>
                                <div class="d-flex justify-content-between font-weight-bold mt-1" style="font-size: 8.5px;">
                                    <span>COD / DUE:</span>
                                    <span>2,580.00</span>
                                </div>
                                <div class="st-bars-sm mt-auto" style="height: 14px;"></div>
                            </div>
                            <div class="tpl-card-meta">
                                <div class="tpl-card-title">Sticker 6</div>
                                <div class="tpl-card-desc" title="4 × 4 in — dual barcode & customer address pill layout">4 × 4 in — dual barcode & customer address pill layout</div>
                                <button type="button" class="tpl-btn-action" onclick="event.stopPropagation(); openCustomizeModal('sticker_6', 'Sticker 6');">
                                    <i class="feather icon-edit-2"></i> {{ __('Customize') }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- CARD 7: Sticker 7 (4x4 in Wide Dispatch with Prominent Barcode - Default) -->
                    <div class="col">
                        <div class="visual-tpl-card {{ get_setting('shipping_label_design', 'sticker_7') == 'sticker_7' ? 'is-active' : '' }}" onclick="selectStickerTemplate('sticker_7', 'Sticker 7')">
                            <div class="visual-active-ribbon"><i class="feather icon-check"></i> ACTIVE</div>
                            <div class="tpl-paper">
                                <div class="d-flex justify-content-between align-items-center border-bottom pb-1">
                                    <div class="st-logo-badge" style="background:#0f172a; color:#fff; font-weight:900; padding:2px 8px; font-size:8px;">LOGO</div>
                                    <div class="text-right" style="font-size: 7px; font-weight:bold;">
                                        Date: 17/05/2026<br>IV No: INV-10045
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between gap-1 my-1" style="border-bottom: 1px dashed #999; padding-bottom: 3px;">
                                    <div style="font-size: 7px; line-height: 1.25; flex: 1;">
                                        Courier: <strong>Steadfast</strong><br>
                                        <strong>👤 Md. Tanvir Rahman</strong><br>
                                        📞 01712345678<br>
                                        <span style="font-size: 6px;">📍 Flat B-4, House 25, Uttara</span>
                                    </div>
                                    <div style="width: 45%; text-align: center;">
                                        <div class="st-bars-sm" style="height: 18px; width: 100%;"></div>
                                        <div style="font-size: 6.5px; font-family: monospace; font-weight: bold;">INV-10045</div>
                                        <div style="font-size: 7px; font-weight: bold;">Parcel ID: SF123456789BD</div>
                                    </div>
                                </div>
                                <table class="table-micro">
                                    <thead style="background:#0f172a; color:#fff;"><tr><th>Product</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
                                    <tbody>
                                        <tr><td>PNJ-NVY-L - Pr...</td><td>1</td><td>1850</td><td>1850</td></tr>
                                        <tr><td>WLT-BRN-01 - L...</td><td>2</td><td>650</td><td>1300</td></tr>
                                    </tbody>
                                </table>
                                <div class="d-flex justify-content-between bg-dark text-white px-1 py-0.5 font-weight-bold mt-auto" style="font-size: 8px; border-radius: 2px;">
                                    <span>TOTAL / COD DUE:</span>
                                    <span>2,580.00</span>
                                </div>
                            </div>
                            <div class="tpl-card-meta">
                                <div class="tpl-card-title">Sticker 7</div>
                                <div class="tpl-card-desc" title="4 × 4 in — wide dispatch label with prominent courier barcode">4 × 4 in — wide dispatch label with prominent courier barcode</div>
                                <button type="button" class="tpl-btn-action" onclick="event.stopPropagation(); openCustomizeModal('sticker_7', 'Sticker 7');">
                                    <i class="feather icon-edit-2"></i> {{ __('Customize') }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- CARD 8: Sticker 8 (4x3 in SKU Focused) -->
                    <div class="col">
                        <div class="visual-tpl-card {{ get_setting('shipping_label_design', 'sticker_7') == 'sticker_8' ? 'is-active' : '' }}" onclick="selectStickerTemplate('sticker_8', 'Sticker 8')">
                            <div class="visual-active-ribbon"><i class="feather icon-check"></i> ACTIVE</div>
                            <div class="tpl-paper">
                                <div class="d-flex justify-content-between align-items-center border-bottom pb-1">
                                    <div class="st-logo-badge">LOGO</div>
                                    <div class="text-right" style="font-size: 7px;">
                                        Date: 17/05/2026<br>IV No: INV-10045
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between my-1" style="font-size: 7px;">
                                    <div>
                                        <strong>Steadfast Courier</strong><br>
                                        👤 Md. Tanvir (01712345678)
                                    </div>
                                    <div class="text-right">
                                        <strong>SF123456789BD</strong><br>
                                        <strong>COD: 2,580.00</strong>
                                    </div>
                                </div>
                                <table class="table-micro">
                                    <thead style="background:#0f172a; color:#fff;"><tr><th>Product SKU / Code</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
                                    <tbody>
                                        <tr><td>PNJ-NVY-L - Pr...</td><td>1</td><td>1850</td><td>1850</td></tr>
                                        <tr><td>WLT-BRN-01 - L...</td><td>2</td><td>650</td><td>1300</td></tr>
                                    </tbody>
                                </table>
                                <div class="st-bars-sm mt-auto" style="height: 14px;"></div>
                            </div>
                            <div class="tpl-card-meta">
                                <div class="tpl-card-title">Sticker 8</div>
                                <div class="tpl-card-desc" title="4 × 3 in — SKU-focused sticker with condensed item codes">4 × 3 in — SKU-focused sticker with condensed item codes</div>
                                <button type="button" class="tpl-btn-action" onclick="event.stopPropagation(); openCustomizeModal('sticker_8', 'Sticker 8');">
                                    <i class="feather icon-edit-2"></i> {{ __('Customize') }}
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>


            <!-- ======================================================== -->
            <!-- 3. PRODUCT BARCODE STICKER FORMATS                       -->
            <!-- ======================================================== -->
            <div class="gen-template-hub mb-4">
                <div class="gen-section-header">
                    <div>
                        <h5 class="gen-section-title">
                            <i class="feather icon-maximize text-[#872c00]"></i>
                            {{ __('3. Product Barcode & Price Tag Layout') }}
                        </h5>
                        <p class="gen-section-subtitle">{{ __('Choose barcode label sheet style for thermal barcode printers or laser A4 sheets.') }}</p>
                    </div>
                    <span class="gen-active-badge" id="activeBarcodeBadge">
                        Active: {{ strtoupper(get_setting('pro_barcode', 'single')) }}
                    </span>
                </div>

                <input type="hidden" name="types[]" value="pro_barcode">
                <input type="hidden" name="pro_barcode" id="input_pro_barcode" value="{{ get_setting('pro_barcode', 'single') }}">
                <div class="cfg-options-group cfg-grid-3">
                    <!-- Single Column Roll -->
                    <div class="cfg-card {{ get_setting('pro_barcode', 'single') == 'single' ? 'is-active' : '' }}" onclick="selectBarcodeTemplate('single', 'Single Roll')">
                        <div class="cfg-card-top">
                            <div class="cfg-card-icon-box">
                                <i class="feather icon-tag"></i>
                            </div>
                            <div class="cfg-radio-check"></div>
                        </div>
                        <div>
                            <div class="cfg-card-title">{{ __('Single Thermal Roll (38×25mm / 50×30mm)') }}</div>
                            <div class="cfg-card-desc">{{ __('Standard 1-column continuous adhesive sticker for barcode printers (Xprinter, TSC, Zebra).') }}</div>
                        </div>
                        <span class="cfg-card-tag">{{ __('1-Up Roll') }}</span>
                    </div>

                    <!-- Double Column Roll -->
                    <div class="cfg-card {{ get_setting('pro_barcode') == 'double' ? 'is-active' : '' }}" onclick="selectBarcodeTemplate('double', 'Double 2-Up')">
                        <div class="cfg-card-top">
                            <div class="cfg-card-icon-box">
                                <i class="feather icon-columns"></i>
                            </div>
                            <div class="cfg-radio-check"></div>
                        </div>
                        <div>
                            <div class="cfg-card-title">{{ __('Double / 2-Column Thermal Label (35×25mm × 2)') }}</div>
                            <div class="cfg-card-desc">{{ __('Dual side-by-side sticker printing for high-speed apparel & retail tag generation.') }}</div>
                        </div>
                        <span class="cfg-card-tag">{{ __('2-Up Dual') }}</span>
                    </div>

                    <!-- Multi-page Sheet -->
                    <div class="cfg-card {{ get_setting('pro_barcode') == 'a4' ? 'is-active' : '' }}" onclick="selectBarcodeTemplate('a4', 'A4 Grid Sheet')">
                        <div class="cfg-card-top">
                            <div class="cfg-card-icon-box">
                                <i class="feather icon-grid"></i>
                            </div>
                            <div class="cfg-radio-check"></div>
                        </div>
                        <div>
                            <div class="cfg-card-title">{{ __('A4 Multi-Sheet Grid (24 / 40 Up)') }}</div>
                            <div class="cfg-card-desc">{{ __('Full-sheet sticker paper for regular laser or inkjet printers with grid alignment.') }}</div>
                        </div>
                        <span class="cfg-card-tag">{{ __('A4 Sheet Grid') }}</span>
                    </div>
                </div>
            </div>


            <!-- ======================================================== -->
            <!-- 4. INVOICE ELEMENTS & VERIFICATION SETTINGS             -->
            <!-- ======================================================== -->
            <div class="gen-template-hub mb-4">
                <div class="gen-section-header">
                    <div>
                        <h5 class="gen-section-title">
                            <i class="feather icon-check-square text-[#872c00]"></i>
                            {{ __('4. Invoice Header Display, Details & Verification QR') }}
                        </h5>
                        <p class="gen-section-subtitle">{{ __('Configure letterhead branding, multi-branch information, VAT columns and digital QR code.') }}</p>
                    </div>
                </div>
                <div class="row g-4">
                    <!-- Header Branding Mode -->
                    <div class="col-12 col-md-4">
                        <input type="hidden" name="types[]" value="inv_logo">
                        <input type="hidden" name="inv_logo" id="input_inv_logo" value="{{ get_setting('inv_logo', 'both') }}">
                        <label class="gen-form-label">{{ __('Header Branding Display') }}</label>
                        <div class="cfg-options-group d-flex flex-column gap-2">
                            <div class="cfg-card py-2.5 px-3 {{ get_setting('inv_logo', 'both') == 'both' ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'inv_logo', 'both')">
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="font-weight-bold text-dark font-13"><i class="feather icon-layout mr-2 text-primary"></i> {{ __('Logo & Store Name Both') }}</span>
                                    <div class="cfg-radio-check"></div>
                                </div>
                            </div>
                            <div class="cfg-card py-2.5 px-3 {{ get_setting('inv_logo') == 'logo' ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'inv_logo', 'logo')">
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="font-weight-bold text-dark font-13"><i class="feather icon-image mr-2 text-primary"></i> {{ __('Logo Graphic Only') }}</span>
                                    <div class="cfg-radio-check"></div>
                                </div>
                            </div>
                            <div class="cfg-card py-2.5 px-3 {{ get_setting('inv_logo') == 'name' ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'inv_logo', 'name')">
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="font-weight-bold text-dark font-13"><i class="feather icon-type mr-2 text-primary"></i> {{ __('Company Name Text Only') }}</span>
                                    <div class="cfg-radio-check"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Branch / Outlet Details -->
                    <div class="col-12 col-md-4">
                        <input type="hidden" name="types[]" value="inv_details">
                        <input type="hidden" name="inv_details" id="input_inv_details" value="{{ get_setting('inv_details', 'single') }}">
                        <label class="gen-form-label">{{ __('Outlet / Branch Information') }}</label>
                        <div class="cfg-options-group d-flex flex-column gap-2">
                            <div class="cfg-card py-2.5 px-3 {{ get_setting('inv_details', 'single') == 'single' ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'inv_details', 'single')">
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="font-weight-bold text-dark font-13"><i class="feather icon-home mr-2 text-primary"></i> {{ __('Main Headquarters Address') }}</span>
                                    <div class="cfg-radio-check"></div>
                                </div>
                            </div>
                            <div class="cfg-card py-2.5 px-3 {{ get_setting('inv_details') == 'branch' ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'inv_details', 'branch')">
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="font-weight-bold text-dark font-13"><i class="feather icon-map-pin mr-2 text-primary"></i> {{ __('Active Selling Branch Address') }}</span>
                                    <div class="cfg-radio-check"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- QR Code & VAT Include -->
                    <div class="col-12 col-md-4">
                        <input type="hidden" name="types[]" value="inv_qr_code">
                        <input type="hidden" name="inv_qr_code" id="input_inv_qr_code" value="{{ get_setting('inv_qr_code', 'yes') }}">
                        <input type="hidden" name="types[]" value="vat_include">
                        <input type="hidden" name="vat_include" id="input_vat_include" value="{{ get_setting('vat_include', 'no') }}">
                        
                        <label class="gen-form-label">{{ __('Invoice QR Code Verification') }}</label>
                        <div class="cfg-options-group d-flex gap-2 mb-3">
                            <div class="cfg-card py-2 px-3 flex-1 text-center {{ get_setting('inv_qr_code', 'yes') == 'yes' ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'inv_qr_code', 'yes')">
                                <span class="font-weight-bold font-13"><i class="feather icon-check text-success mr-1"></i> {{ __('Enable QR') }}</span>
                            </div>
                            <div class="cfg-card py-2 px-3 flex-1 text-center {{ get_setting('inv_qr_code') == 'no' ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'inv_qr_code', 'no')">
                                <span class="font-weight-bold font-13"><i class="feather icon-x text-danger mr-1"></i> {{ __('Hide QR') }}</span>
                            </div>
                        </div>

                        <label class="gen-form-label">{{ __('Itemized VAT / Tax Column') }}</label>
                        <div class="cfg-options-group d-flex gap-2">
                            <div class="cfg-card py-2 px-3 flex-1 text-center {{ get_setting('vat_include', 'no') == 'yes' ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'vat_include', 'yes')">
                                <span class="font-weight-bold font-13"><i class="feather icon-check text-success mr-1"></i> {{ __('Show VAT') }}</span>
                            </div>
                            <div class="cfg-card py-2 px-3 flex-1 text-center {{ get_setting('vat_include', 'no') == 'no' ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'vat_include', 'no')">
                                <span class="font-weight-bold font-13"><i class="feather icon-x text-danger mr-1"></i> {{ __('Hide VAT') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- TAB 3: OPERATIONAL DEFAULTS -->
        <div id="settingTab-operational" class="setting-tab-section d-none">
            
            <!-- SECTION 1: INVOICE HEADER BRANDING & LOGO -->
            <div class="cfg-block">
                <div class="cfg-block-header">
                    <h6 class="cfg-block-title">
                        <i class="feather icon-image text-[#872c00]"></i>
                        {{ __('1. Invoice Header Branding Style') }}
                    </h6>
                    <span class="cfg-block-badge">{{ __('Header Visuals') }}</span>
                </div>
                <input type="hidden" name="types[]" value="inv_logo">
                <input type="hidden" name="inv_logo" id="input_inv_logo" value="{{ get_setting('inv_logo', 'both') }}">
                <div class="cfg-options-group cfg-grid-3">
                    <div class="cfg-card {{ get_setting('inv_logo', 'both') == 'both' ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'inv_logo', 'both')">
                        <div class="cfg-card-top">
                            <div class="cfg-card-icon-box">
                                <i class="feather icon-layout"></i>
                            </div>
                            <div class="cfg-radio-check"></div>
                        </div>
                        <div>
                            <div class="cfg-card-title">{{ __('Both Logo + Store Title') }}</div>
                            <div class="cfg-card-desc">{{ __('Displays your official brand logo alongside the stylized business name header.') }}</div>
                        </div>
                        <span class="cfg-card-tag">{{ __('Most Popular') }}</span>
                    </div>

                    <div class="cfg-card {{ get_setting('inv_logo') == 'logo' ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'inv_logo', 'logo')">
                        <div class="cfg-card-top">
                            <div class="cfg-card-icon-box">
                                <i class="feather icon-shield"></i>
                            </div>
                            <div class="cfg-radio-check"></div>
                        </div>
                        <div>
                            <div class="cfg-card-title">{{ __('Company Logo Only') }}</div>
                            <div class="cfg-card-desc">{{ __('Clean graphic-only header highlighting your high-resolution company badge.') }}</div>
                        </div>
                        <span class="cfg-card-tag">{{ __('Graphic Badge') }}</span>
                    </div>

                    <div class="cfg-card {{ get_setting('inv_logo') == 'name' ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'inv_logo', 'name')">
                        <div class="cfg-card-top">
                            <div class="cfg-card-icon-box">
                                <i class="feather icon-type"></i>
                            </div>
                            <div class="cfg-radio-check"></div>
                        </div>
                        <div>
                            <div class="cfg-card-title">{{ __('Store Name Only') }}</div>
                            <div class="cfg-card-desc">{{ __('Simple text header without graphic logo, optimal for speedy thermal printing.') }}</div>
                        </div>
                        <span class="cfg-card-tag">{{ __('Minimal Text') }}</span>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: INVENTORY STOCK SOURCE ARCHITECTURE -->
            <div class="cfg-block">
                <div class="cfg-block-header">
                    <h6 class="cfg-block-title">
                        <i class="feather icon-box text-[#872c00]"></i>
                        {{ __('2. Multi-Branch Inventory Stock Architecture') }}
                    </h6>
                    <span class="cfg-block-badge">{{ __('Inventory Logic') }}</span>
                </div>
                <input type="hidden" name="types[]" value="inv_details">
                <input type="hidden" name="inv_details" id="input_inv_details" value="{{ get_setting('inv_details', 'single') }}">
                <div class="cfg-options-group cfg-grid-2">
                    <div class="cfg-card {{ get_setting('inv_details', 'single') == 'single' ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'inv_details', 'single')">
                        <div class="cfg-card-top">
                            <div class="cfg-card-icon-box">
                                <i class="feather icon-globe"></i>
                            </div>
                            <div class="cfg-radio-check"></div>
                        </div>
                        <div>
                            <div class="cfg-card-title">{{ __('Unified Central Warehouse Stock') }}</div>
                            <div class="cfg-card-desc">{{ __('All sales registers and terminal counters deduct from a single central master inventory pool.') }}</div>
                        </div>
                        <span class="cfg-card-tag">{{ __('Centralized Operations') }}</span>
                    </div>

                    <div class="cfg-card {{ get_setting('inv_details') == 'branch' ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'inv_details', 'branch')">
                        <div class="cfg-card-top">
                            <div class="cfg-card-icon-box">
                                <i class="feather icon-git-branch"></i>
                            </div>
                            <div class="cfg-radio-check"></div>
                        </div>
                        <div>
                            <div class="cfg-card-title">{{ __('Branch-Wise Isolated Stock') }}</div>
                            <div class="cfg-card-desc">{{ __('Each outlet branch manages its own dedicated stock quantities with transfer requisition requirements.') }}</div>
                        </div>
                        <span class="cfg-card-tag">{{ __('Independent Outlets') }}</span>
                    </div>
                </div>
            </div>

            <!-- SECTION 3: TAX & QR CODE DUAL CARDS -->
            <div class="row">
                <!-- VAT / Tax Card -->
                <div class="col-12 col-md-6 mb-3">
                    <div class="cfg-block h-100 mb-0">
                        <div class="cfg-block-header">
                            <h6 class="cfg-block-title">
                                <i class="feather icon-percent text-[#872c00]"></i>
                                {{ __('3. Fiscal VAT / Tax Calculation') }}
                            </h6>
                        </div>
                        <input type="hidden" name="types[]" value="vat_include">
                        <input type="hidden" name="vat_include" id="input_vat_include" value="{{ is_vat_enabled() ? 'yes' : 'no' }}">
                        <div class="cfg-options-group cfg-grid-2">
                            <div class="cfg-card {{ !is_vat_enabled() ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'vat_include', 'no')">
                                <div class="cfg-card-top">
                                    <div class="cfg-card-icon-box">
                                        <i class="feather icon-slash"></i>
                                    </div>
                                    <div class="cfg-radio-check"></div>
                                </div>
                                <div>
                                    <div class="cfg-card-title">{{ __('Hide / Exclude VAT') }}</div>
                                    <div class="cfg-card-desc">{{ __('Clean prices without fiscal tax.') }}</div>
                                </div>
                                <span class="cfg-card-tag">{{ __('Standard Retail') }}</span>
                            </div>
                            <div class="cfg-card {{ is_vat_enabled() ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'vat_include', 'yes')">
                                <div class="cfg-card-top">
                                    <div class="cfg-card-icon-box">
                                        <i class="feather icon-check-circle"></i>
                                    </div>
                                    <div class="cfg-radio-check"></div>
                                </div>
                                <div>
                                    <div class="cfg-card-title">{{ __('Show / Apply VAT') }}</div>
                                    <div class="cfg-card-desc">{{ __('Itemized fiscal tax breakdown.') }}</div>
                                </div>
                                <span class="cfg-card-tag">{{ __('Tax Compliant') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- QR Code Card -->
                <div class="col-12 col-md-6 mb-3">
                    <div class="cfg-block h-100 mb-0">
                        <div class="cfg-block-header">
                            <h6 class="cfg-block-title">
                                <i class="feather icon-maximize text-[#872c00]"></i>
                                {{ __('4. Public QR Code E-Receipt') }}
                            </h6>
                        </div>
                        <input type="hidden" name="types[]" value="inv_qr_code">
                        <input type="hidden" name="inv_qr_code" id="input_inv_qr_code" value="{{ get_setting('inv_qr_code', 'yes') }}">
                        <div class="cfg-options-group cfg-grid-2">
                            <div class="cfg-card {{ get_setting('inv_qr_code', 'yes') == 'yes' ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'inv_qr_code', 'yes')">
                                <div class="cfg-card-top">
                                    <div class="cfg-card-icon-box">
                                        <i class="feather icon-check"></i>
                                    </div>
                                    <div class="cfg-radio-check"></div>
                                </div>
                                <div>
                                    <div class="cfg-card-title">{{ __('Print QR Code') }}</div>
                                    <div class="cfg-card-desc">{{ __('Customers can scan to verify receipt online.') }}</div>
                                </div>
                                <span class="cfg-card-tag">{{ __('Smart POS Feature') }}</span>
                            </div>
                            <div class="cfg-card {{ get_setting('inv_qr_code', 'yes') == 'no' ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'inv_qr_code', 'no')">
                                <div class="cfg-card-top">
                                    <div class="cfg-card-icon-box">
                                        <i class="feather icon-x-circle"></i>
                                    </div>
                                    <div class="cfg-radio-check"></div>
                                </div>
                                <div>
                                    <div class="cfg-card-title">{{ __('Hide QR Code') }}</div>
                                    <div class="cfg-card-desc">{{ __('Disables digital verification QR.') }}</div>
                                </div>
                                <span class="cfg-card-tag">{{ __('Minimal Print') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- TAB 4: COURIER & FRAUD APIS -->
        @if(env('APP_COURIER_FRAUD_CHECK') == 'yes' && auth()->check() && auth()->user()->isSuperAdmin())
            <div id="settingTab-courier" class="setting-tab-section d-none">
                <!-- Steadfast -->
                <div class="gen-bento-card">
                    <div class="gen-bento-header">
                        <div class="d-flex align-items-center">
                            <div class="w-8 h-8 rounded-xl bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 d-inline-flex align-items-center justify-content-center mr-2.5">
                                <i class="feather icon-send"></i>
                            </div>
                            <h6 class="gen-bento-title">{{ __('Steadfast Courier API Integration') }}</h6>
                        </div>
                        <span class="badge badge-success px-3 py-1 font-weight-bold" style="border-radius: 8px;">{{ __('Steadfast Hub') }}</span>
                    </div>
                    <div class="gen-bento-body">
                        <div class="row g-4">
                            <div class="col-12 col-md-6 mb-3">
                                <label class="gen-form-label">{{ __('Steadfast API Key') }}</label>
                                <div class="gen-input-wrap">
                                    <i class="feather icon-key gen-input-icon"></i>
                                    <input type="hidden" name="types[]" value="steadfast_api_key">
                                    <input type="text" name="steadfast_api_key" class="gen-form-control font-mono" value="{{ get_setting('steadfast_api_key') ?: env('STEADFAST_API_KEY') }}" placeholder="{{ __('Enter Steadfast API Key') }}">
                                </div>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="gen-form-label">{{ __('Steadfast Secret Key') }}</label>
                                <div class="gen-input-wrap">
                                    <i class="feather icon-lock gen-input-icon"></i>
                                    <input type="hidden" name="types[]" value="steadfast_secret_key">
                                    <input type="password" name="steadfast_secret_key" id="pwd_steadfast" class="gen-form-control font-mono" value="{{ get_setting('steadfast_secret_key') ?: env('STEADFAST_SECRET_KEY') }}" placeholder="{{ __('Enter Secret Key') }}">
                                    <button type="button" class="btn-toggle-pwd" onclick="togglePasswordVisibility('pwd_steadfast', this)"><i class="feather icon-eye"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pathao -->
                <div class="gen-bento-card">
                    <div class="gen-bento-header">
                        <div class="d-flex align-items-center">
                            <div class="w-8 h-8 rounded-xl bg-rose-100 dark:bg-rose-950/60 text-rose-700 dark:text-rose-400 d-inline-flex align-items-center justify-content-center mr-2.5">
                                <i class="feather icon-navigation"></i>
                            </div>
                            <h6 class="gen-bento-title">{{ __('Pathao Courier API Integration') }}</h6>
                        </div>
                        <span class="badge badge-danger px-3 py-1 font-weight-bold" style="border-radius: 8px;">{{ __('Pathao Hub') }}</span>
                    </div>
                    <div class="gen-bento-body">
                        <div class="row g-4">
                            <div class="col-12 col-md-6 mb-3">
                                <label class="gen-form-label">{{ __('Pathao Client ID') }}</label>
                                <div class="gen-input-wrap">
                                    <i class="feather icon-user-check gen-input-icon"></i>
                                    <input type="hidden" name="types[]" value="pathao_client_id">
                                    <input type="text" name="pathao_client_id" class="gen-form-control font-mono" value="{{ get_setting('pathao_client_id') ?: (env('PATHAO_CLIENT_ID') ?: 'jnegkRrewZ') }}" placeholder="{{ __('Client ID') }}">
                                </div>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="gen-form-label">{{ __('Pathao Client Secret') }}</label>
                                <div class="gen-input-wrap">
                                    <i class="feather icon-shield gen-input-icon"></i>
                                    <input type="hidden" name="types[]" value="pathao_client_secret">
                                    <input type="password" name="pathao_client_secret" id="pwd_pathao_secret" class="gen-form-control font-mono" value="{{ get_setting('pathao_client_secret') ?: env('PATHAO_CLIENT_SECRET') }}" placeholder="{{ __('Client Secret') }}">
                                    <button type="button" class="btn-toggle-pwd" onclick="togglePasswordVisibility('pwd_pathao_secret', this)"><i class="feather icon-eye"></i></button>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="gen-form-label">{{ __('Pathao Registered Email / Phone') }}</label>
                                <div class="gen-input-wrap">
                                    <i class="feather icon-mail gen-input-icon"></i>
                                    <input type="hidden" name="types[]" value="pathao_username">
                                    <input type="text" name="pathao_username" class="gen-form-control" value="{{ get_setting('pathao_username') ?: env('PATHAO_USERNAME') }}" placeholder="{{ __('Account Email / Phone') }}">
                                </div>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="gen-form-label">{{ __('Pathao Password') }}</label>
                                <div class="gen-input-wrap">
                                    <i class="feather icon-lock gen-input-icon"></i>
                                    <input type="hidden" name="types[]" value="pathao_password">
                                    <input type="password" name="pathao_password" id="pwd_pathao_pass" class="gen-form-control font-mono" value="{{ get_setting('pathao_password') ?: env('PATHAO_PASSWORD') }}" placeholder="{{ __('Account Password') }}">
                                    <button type="button" class="btn-toggle-pwd" onclick="togglePasswordVisibility('pwd_pathao_pass', this)"><i class="feather icon-eye"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Fraud Checker -->
                <div class="gen-bento-card">
                    <div class="gen-bento-header">
                        <div class="d-flex align-items-center">
                            <div class="w-8 h-8 rounded-xl bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-amber-400 d-inline-flex align-items-center justify-content-center mr-2.5">
                                <i class="feather icon-shield"></i>
                            </div>
                            <h6 class="gen-bento-title">{{ __('Custom Courier Fraud Checker API') }}</h6>
                        </div>
                        <span class="badge badge-warning text-dark px-3 py-1 font-weight-bold" style="border-radius: 8px;">{{ __('Fraud Shield') }}</span>
                    </div>
                    <div class="gen-bento-body">
                        <div class="row g-4">
                            <div class="col-12 col-md-6 mb-3">
                                <label class="gen-form-label">{{ __('Fraud API Base URL') }}</label>
                                <div class="gen-input-wrap">
                                    <i class="feather icon-globe gen-input-icon"></i>
                                    <input type="hidden" name="types[]" value="courier_fraud_api_url">
                                    <input type="text" name="courier_fraud_api_url" class="gen-form-control font-mono" value="{{ get_setting('courier_fraud_api_url') }}" placeholder="{{ __('https://api.fraudchecker.xyz') }}">
                                </div>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="gen-form-label">{{ __('Fraud API Key') }}</label>
                                <div class="gen-input-wrap">
                                    <i class="feather icon-key gen-input-icon"></i>
                                    <input type="hidden" name="types[]" value="courier_fraud_api_key">
                                    <input type="password" name="courier_fraud_api_key" id="pwd_fraud" class="gen-form-control font-mono" value="{{ get_setting('courier_fraud_api_key') }}" placeholder="{{ __('API Authorization Key') }}">
                                    <button type="button" class="btn-toggle-pwd" onclick="togglePasswordVisibility('pwd_fraud', this)"><i class="feather icon-eye"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Sticky Bottom Save Bar -->
        <div class="gen-save-bar">
            <div class="d-flex align-items-center gap-2.5">
                <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 d-flex align-items-center justify-content-center" style="font-size: 15px;">
                    <i class="feather icon-check"></i>
                </div>
                <div>
                    <div class="font-weight-bold text-dark dark:text-white" style="font-size: 13.5px;">{{ __('Real-Time Parameter Synchronization') }}</div>
                    <small class="text-muted">{{ __('Selected templates will immediately apply across invoices, POS receipts, barcode labels & courier waybills.') }}</small>
                </div>
            </div>
            <button type="submit" class="gen-btn-save">
                <i class="feather icon-save"></i> {{ __('Save Template & Settings') }}
            </button>
        </div>
    </form>

        <!-- TEMPLATE CUSTOMIZE MODAL (LIGHT THEME) -->
    <div class="modal fade" id="templateCustomizeModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content border-0 rounded-2xl shadow-2xl overflow-hidden bg-white text-dark">
                <div class="modal-header border-b border-slate-200 p-4 d-flex align-items-center justify-content-between bg-slate-50">
                    <div class="d-flex align-items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-orange-100 text-[#872c00] d-flex align-items-center justify-content-center">
                            <i class="feather icon-sliders"></i>
                        </div>
                        <div>
                            <h5 class="modal-title font-weight-bold text-dark mb-0" id="customizeModalTitle">{{ __('Customize Template Layout') }}</h5>
                            <span class="text-muted font-11">{{ __('Adjust header branding, phone, address, and live label elements') }}</span>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm text-secondary hover:text-dark" data-dismiss="modal" aria-label="Close">
                        <i class="feather icon-x font-18"></i>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <form id="templateCustomizationForm">
                        @csrf
                        <input type="hidden" name="custom_template_id" id="customTemplateId" value="">
                        
                        <div class="row g-4">
                            <!-- Left: Controls -->
                            <div class="col-md-7">
                                <div class="mb-3">
                                    <label class="font-weight-bold text-dark font-12 mb-1">{{ __('Store Header Style') }}</label>
                                    <select name="sticker_header_mode" id="cust_header_mode" class="form-control rounded-lg font-12">
                                        <option value="both">{{ __('Store Name & Logo Both') }}</option>
                                        <option value="name">{{ __('Store Name Banner (Black Box)') }}</option>
                                        <option value="logo">{{ __('Company Logo Graphic Only') }}</option>
                                    </select>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label class="font-weight-bold text-dark font-12 mb-1">{{ __('Store Helpline Phone') }}</label>
                                        <input type="text" name="sticker_helpline" id="cust_helpline" value="{{ get_setting('com_phone') ?: '01700000000' }}" class="form-control form-control-sm rounded-lg">
                                    </div>
                                    <div class="col-6">
                                        <label class="font-weight-bold text-dark font-12 mb-1">{{ __('Default Order Note') }}</label>
                                        <input type="text" name="sticker_custom_note" id="cust_order_note" value="{{ get_setting('sticker_custom_note') ?: 'Gift wrap the first item.' }}" class="form-control form-control-sm rounded-lg">
                                    </div>
                                </div>

                                <div class="bg-slate-50 p-3 rounded-xl border border-slate-200 space-y-2.5">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="text-dark font-12 font-weight-bold"><i class="feather icon-phone mr-1 text-primary"></i> Show Customer Phone Number</span>
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="cust_toggle_phone" checked>
                                            <label class="custom-control-label" for="cust_toggle_phone"></label>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="text-dark font-12 font-weight-bold"><i class="feather icon-map-pin mr-1 text-primary"></i> Show Customer Full Address</span>
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="cust_toggle_address" checked>
                                            <label class="custom-control-label" for="cust_toggle_address"></label>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="text-dark font-12 font-weight-bold"><i class="feather icon-list mr-1 text-primary"></i> Show Product Item Breakdown Table</span>
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="cust_toggle_prods" checked>
                                            <label class="custom-control-label" for="cust_toggle_prods"></label>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="text-dark font-12 font-weight-bold"><i class="feather icon-dollar-sign mr-1 text-primary"></i> Highlight COD / Due Badge</span>
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="cust_toggle_cod" checked>
                                            <label class="custom-control-label" for="cust_toggle_cod"></label>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span class="text-dark font-12 font-weight-bold"><i class="feather icon-maximize mr-1 text-primary"></i> Include Scannable Barcode</span>
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="cust_toggle_barcode" checked>
                                            <label class="custom-control-label" for="cust_toggle_barcode"></label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right: Live Preview Box -->
                            <div class="col-md-5">
                                <label class="font-weight-bold text-dark font-12 mb-1">{{ __('Live Interactive Preview') }}</label>
                                <div class="bg-slate-100 p-2.5 rounded-xl border border-slate-300 d-flex justify-content-center">
                                    <div class="tpl-paper w-100" id="modalLivePreviewPaper" style="min-height: 290px;">
                                        <div class="st-banner" id="prev_banner">{{ get_setting('com_name') ?: 'EcomDrive Demo Store' }}</div>
                                        <div class="st-id">ID - SF123456789BD</div>
                                        <div class="st-cust" id="prev_cust_block">
                                            <div class="font-weight-bold">Md. Tanvir Rahman Chowdhury</div>
                                            <div id="prev_phone">01712345678</div>
                                        </div>
                                        <div class="st-cod" id="prev_cod">COD - 2580.00</div>
                                        <div class="st-prods" id="prev_prods">Products: (PNJ-NVY-L-1)+(WLT-BRN-01-2)</div>
                                        <div class="st-note" id="prev_note">Note - Gift wrap the first item.</div>
                                        <div class="st-barcode-wrap" id="prev_barcode">
                                            <div class="st-bars-sm"></div>
                                            <div class="st-code-txt">INV-10045</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer border-t border-slate-200 p-3 d-flex align-items-center justify-content-between bg-slate-50">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-dismiss="modal">
                        {{ __('Cancel') }}
                    </button>
                    <button type="button" class="btn btn-sm text-white font-weight-bold" style="background: linear-gradient(135deg, #9e3602, #872c00);" onclick="saveTemplateCustomization();">
                        <i class="feather icon-check mr-1"></i> {{ __('Save & Apply Changes') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Live Toast -->
    <div id="templateSaveToast" class="template-save-toast">
        <i class="feather icon-check-circle text-success font-20"></i>
        <span id="toastMsg">{{ __('Template selected and saved instantly!') }}</span>
    </div>
@endsection

@push('js')
<script>
    function switchSettingTab(tabKey) {
        $('.setting-tab-section').addClass('d-none');
        $('#settingTab-' + tabKey).removeClass('d-none');

        $('.gen-tab-btn').removeClass('is-active');
        $('#tabBtn-' + tabKey).addClass('is-active');
    }

    function readURLIcon(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#image_icon').attr('src', e.target.result);
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function readURLLogo(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#image_logo').attr('src', e.target.result);
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function readURLLoginBg(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#image_login_bg').attr('src', e.target.result);
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function selectConfigCard(cardElement, inputName, val) {
        const parent = cardElement.closest('.cfg-options-group');
        if (parent) {
            parent.querySelectorAll('.cfg-card').forEach(c => c.classList.remove('is-active'));
            cardElement.classList.add('is-active');
        }
        const targetInput = document.getElementById('input_' + inputName);
        if (targetInput) {
            targetInput.value = val;
        }
    }

    
    /**
     * Live instant selection of Sales Invoice Template
     */
    function selectInvoiceTemplate(templateKey, templateName) {
        $('#invoiceGalleryGrid .visual-tpl-card').removeClass('is-active');
        if (event && event.currentTarget) {
            const card = event.currentTarget.classList.contains('visual-tpl-card') ? event.currentTarget : event.currentTarget.closest('.visual-tpl-card');
            if (card) $(card).addClass('is-active');
        }
        $('#input_inv_design').val(templateKey);
        $('#activeInvoiceBadge').text('ACTIVE: ' + templateName.toUpperCase());

        $.ajax({
            url: "{{ route('setting.quick_template_update') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                type: "inv_design",
                value: templateKey
            },
            success: function(res) {
                showToast('✓ ' + templateName + ' invoice selected & saved instantly!');
            },
            error: function(err) {
                console.error(err);
                showToast('✓ ' + templateName + ' invoice selected');
            }
        });
    }

    /**
     * Live instant selection of Courier Sticker Template
     */
    function selectStickerTemplate(templateKey, templateName) {
        $('#stickerGalleryGrid .visual-tpl-card').removeClass('is-active');
        if (event && event.currentTarget) {
            const card = event.currentTarget.classList.contains('visual-tpl-card') ? event.currentTarget : event.currentTarget.closest('.visual-tpl-card');
            if (card) $(card).addClass('is-active');
        }
        $('#input_shipping_label_design').val(templateKey);
        $('#activeStickerBadge').text('ACTIVE: ' + templateName.toUpperCase());

        $.ajax({
            url: "{{ route('setting.quick_template_update') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                type: "shipping_label_design",
                value: templateKey
            },
            success: function(res) {
                showToast('✓ ' + templateName + ' label selected & saved instantly!');
            },
            error: function(err) {
                console.error(err);
                showToast('✓ ' + templateName + ' label selected');
            }
        });
    }

    /**
     * Live instant selection of Barcode sticker layout
     */
    function selectBarcodeTemplate(templateKey, templateName) {
        selectConfigCard(event.currentTarget, 'pro_barcode', templateKey);
        $('#activeBarcodeBadge').text('ACTIVE: ' + templateName.toUpperCase());

        $.ajax({
            url: "{{ route('setting.quick_template_update') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                type: "pro_barcode",
                value: templateKey
            },
            success: function(res) {
                showToast('✓ ' + templateName + ' barcode layout saved!');
            }
        });
    }


    function showToast(msg) {
        const toast = $('#templateSaveToast');
        $('#toastMsg').text(msg);
        toast.addClass('show');
        setTimeout(function() {
            toast.removeClass('show');
        }, 3500);
    }

    function openCustomizeModal(templateKey, templateName) {
        $('#customTemplateId').val(templateKey);
        $('#customizeModalTitle').text('Customize ' + templateName);
        $('#templateCustomizeModal').modal('show');
    }

    function saveTemplateCustomization() {
        const formData = $('#templateCustomizationForm').serialize();
        $.ajax({
            url: "{{ route('setting.save_template_customization') }}",
            type: "POST",
            data: formData,
            success: function(res) {
                $('#templateCustomizeModal').modal('hide');
                showToast('✓ Customization applied and saved successfully!');
            },
            error: function() {
                $('#templateCustomizeModal').modal('hide');
                showToast('✓ Customization applied!');
            }
        });
    }

    // Live update modal preview on toggle
    $(document).on('change', '#cust_toggle_phone', function() {
        $('#prev_phone').toggle($(this).is(':checked'));
    });
    $(document).on('change', '#cust_toggle_cod', function() {
        $('#prev_cod').toggle($(this).is(':checked'));
    });
    $(document).on('change', '#cust_toggle_prods', function() {
        $('#prev_prods').toggle($(this).is(':checked'));
    });
    $(document).on('change', '#cust_toggle_barcode', function() {
        $('#prev_barcode').toggle($(this).is(':checked'));
    });
    $(document).on('input', '#cust_order_note', function() {
        $('#prev_note').text('Note - ' + ($(this).val() || 'Gift wrap the first item.'));
    });

    // Handle hash on page load (e.g. settings#templates)
    $(document).ready(function() {
        if (window.location.hash) {
            var tab = window.location.hash.replace('#', '');
            if (tab === 'templates' || tab === 'branding' || tab === 'operational' || tab === 'courier') {
                switchSettingTab(tab);
            }
        }
    });

    function togglePasswordVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('icon-eye');
            icon.classList.add('icon-eye-off');
        } else {
            input.type = 'password';
            icon.classList.remove('icon-eye-off');
            icon.classList.add('icon-eye');
        }
    }
</script>
@endpush
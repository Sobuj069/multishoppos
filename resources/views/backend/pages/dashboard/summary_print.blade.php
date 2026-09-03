<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Sales Summary Report ({{ $sdate }} to {{ $edate }})</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Noto+Sans+Bengali:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', 'Noto Sans Bengali', 'Segoe UI', Arial, sans-serif;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        body {
            background-color: #f1f5f9;
            color: #0f172a;
            padding: 30px 15px;
        }

        .print-btn-bar {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            align-items: center;
            margin-bottom: 20px;
            max-width: 960px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-action {
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 700;
            border-radius: 8px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            border: none;
            transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .btn-pdf { background-color: #dc2626 !important; color: #ffffff !important; }
        .btn-pdf:hover { background-color: #b91c1c !important; transform: translateY(-1px); }

        .btn-wa { background-color: #10b981 !important; color: #ffffff !important; }
        .btn-wa:hover { background-color: #059669 !important; transform: translateY(-1px); }

        .btn-print { background-color: #0f172a !important; color: #ffffff !important; }
        .btn-print:hover { background-color: #1e293b !important; transform: translateY(-1px); }

        /* Report Paper Container */
        .report-sheet {
            max-width: 960px;
            margin: 0 auto;
            background: #ffffff;
            padding: 35px 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
            position: relative;
        }

        /* Top Header */
        .report-header {
            text-align: center;
            padding-bottom: 18px;
            margin-bottom: 20px;
            border-bottom: 2px solid #0f172a;
        }

        .company-logo {
            max-height: 65px;
            max-width: 220px;
            object-fit: contain;
            margin-bottom: 8px;
        }

        .company-title {
            font-size: 24px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #0f172a;
            margin-bottom: 3px;
        }

        .company-meta {
            font-size: 12.5px;
            color: #475569;
            line-height: 1.4;
            font-weight: 500;
        }

        .report-badge {
            display: inline-block;
            background: #0f172a;
            color: #ffffff;
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 6px 22px;
            border-radius: 6px;
            margin-top: 12px;
        }

        /* Metadata Table */
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            border: 1.5px solid #cbd5e1;
            background: #ffffff;
        }

        .meta-table td {
            padding: 8px 14px;
            font-size: 12px;
            border: 1px solid #cbd5e1;
            vertical-align: middle;
        }

        .meta-label {
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            font-size: 11px;
            width: 18%;
            background: #f8fafc;
        }

        .meta-val {
            font-weight: 800;
            color: #0f172a;
            width: 32%;
        }

        /* KPI Summary Grid Table */
        .kpi-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 22px;
            border: 2px solid #0f172a;
        }

        .kpi-table td {
            width: 25%;
            padding: 12px 10px;
            text-align: center;
            border: 1.5px solid #0f172a;
            background: #f8fafc;
        }

        .kpi-val {
            font-size: 20px;
            font-weight: 900;
            color: #0f172a;
            font-family: monospace, 'Courier New', sans-serif;
            letter-spacing: -0.5px;
        }

        .kpi-lbl {
            font-size: 10.5px;
            font-weight: 800;
            text-transform: uppercase;
            color: #64748b;
            letter-spacing: 0.5px;
            margin-top: 2px;
        }

        /* Main Data Table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
            border: 1.5px solid #0f172a;
        }

        .data-table th {
            background: #0f172a;
            color: #ffffff;
            font-weight: 800;
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 10px 10px;
            border: 1px solid #334155;
            vertical-align: middle;
        }

        .data-table td {
            padding: 9px 10px;
            border: 1px solid #cbd5e1;
            font-size: 12.5px;
            color: #0f172a;
            vertical-align: middle;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .data-table tfoot td {
            background-color: #f1f5f9;
            font-weight: 900;
            font-size: 13.5px;
            border-top: 2px solid #0f172a;
            border-bottom: 3px double #0f172a;
            padding: 10px;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .num-font { font-family: monospace, 'Courier New', sans-serif; font-weight: 800; }

        .product-name {
            font-weight: 800;
            font-size: 13px;
            color: #0f172a;
        }

        .product-code {
            font-size: 11px;
            color: #64748b;
            font-family: monospace;
            margin-top: 1px;
        }

        /* Signatures */
        .signatures {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
            padding-top: 15px;
            page-break-inside: avoid;
        }

        .sig-box {
            text-align: center;
            width: 200px;
        }

        .sig-line {
            border-top: 1.5px solid #0f172a;
            margin-bottom: 6px;
        }

        .sig-title {
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            color: #475569;
            letter-spacing: 0.5px;
        }

        .report-footer-note {
            text-align: center;
            margin-top: 30px;
            font-size: 10.5px;
            color: #94a3b8;
            border-top: 1px dashed #cbd5e1;
            padding-top: 10px;
        }

        @media print {
            body { background: #ffffff !important; padding: 0 !important; }
            .print-btn-bar { display: none !important; }
            .report-sheet {
                border: none !important;
                box-shadow: none !important;
                padding: 0 !important;
                max-width: 100% !important;
                width: 100% !important;
            }
            .data-table th { background: #0f172a !important; color: #ffffff !important; -webkit-print-color-adjust: exact; }
            tfoot { display: table-row-group !important; }
        }
    </style>
</head>
<body>

    @php
        $comPhone = get_setting('com_phone') ?: get_setting('phone') ?: '01888714428';
        $cleanPhone = preg_replace('/[^0-9]/', '', $comPhone);
        if (str_starts_with($cleanPhone, '0')) {
            $cleanPhone = '88' . $cleanPhone;
        }
        
        $companyName = empty(get_setting('com_name')) ? (get_setting('site_title') ?: 'Lotus Bloem') : get_setting('com_name');
        $startDateStr = \Carbon\Carbon::parse($sdate)->format('d M, Y');
        $endDateStr = \Carbon\Carbon::parse($edate)->format('d M, Y');
        $pdfUrl = route('dashboard.product-sales-summary.pdf', ['start_date' => $sdate, 'end_date' => $edate]);

        $waMessage = "📊 *PRODUCT SALES " . (!$isSalesman ? "& PROFIT " : "") . "SUMMARY REPORT*\n";
        $waMessage .= "🏢 *" . $companyName . "*\n";
        $waMessage .= "👤 Generated By: " . ($authUser->name ?? auth()->user()->name) . " (" . ($authUser->role->name ?? auth()->user()->role->name ?? 'User') . ")\n";
        $waMessage .= "📅 Date Range: " . $startDateStr . " to " . $endDateStr . "\n\n";
        $waMessage .= "📦 Total Qty Sold: " . number_format($grandTotalQty, 2) . " Pcs\n";
        $waMessage .= "💰 Total Sale Amount: " . number_format($grandTotalSaleAmount, 2) . "\n";
        $waMessage .= "🏷️ Total Discount: " . number_format($grandTotalDiscount ?? 0, 2) . "\n";
        if (!$isSalesman) {
            $waMessage .= "📈 Total Net Profit: " . number_format($grandTotalProfit, 2) . "\n\n";
        }
        $waMessage .= "📄 Direct PDF Download Link:\n" . $pdfUrl;

        $waUrl = "https://api.whatsapp.com/send?phone=" . $cleanPhone . "&text=" . urlencode($waMessage);
    @endphp

    {{-- Top Action Control Buttons (Hidden on Print) --}}
    <div class="print-btn-bar">
        <a href="{{ route('dashboard.product-sales-summary.pdf', ['start_date' => $sdate, 'end_date' => $edate, 'download' => 1]) }}" class="btn-action btn-pdf">
            <i class="fas fa-file-pdf"></i> {{ __('Download PDF') }}
        </a>
        <a href="{{ $waUrl }}" target="_blank" class="btn-action btn-wa">
            <i class="fab fa-whatsapp"></i> {{ __('Share WhatsApp') }}
        </a>
        <button class="btn-action btn-print" onclick="window.print()">
            <i class="fas fa-print"></i> {{ __('Print Report') }}
        </button>
    </div>

    {{-- Main Report Document Sheet --}}
    <div class="report-sheet">
        
        <!-- Header -->
        <div class="report-header">
            @php
                $sysLogo = get_setting('system_logo');
                $logoPath = $sysLogo ? public_path('uploads/logo/' . $sysLogo) : null;
            @endphp
            @if($sysLogo && file_exists($logoPath))
                <img src="{{ url('uploads/logo/' . $sysLogo) }}" alt="Logo" class="company-logo">
            @endif

            <h1 class="company-title">{{ $companyName }}</h1>
            <div class="company-meta">
                {{ empty(get_setting('com_address')) ? 'Dhaka, Bangladesh' : get_setting('com_address') }}
                @if($comPhone) | {{ __('Phone:') }} {{ $comPhone }} @endif
                @if(get_setting('com_email')) | {{ __('Email:') }} {{ get_setting('com_email') }} @endif
            </div>

            <div class="report-badge">
                {{ $isSalesman ? __('PRODUCT SALES SUMMARY REPORT') : __('SALES & PROFIT AUDIT SUMMARY REPORT') }}
            </div>
        </div>

        <!-- Meta Grid Table -->
        <table class="meta-table">
            <tr>
                <td class="meta-label">{{ __('Date Range') }}:</td>
                <td class="meta-val">{{ $startDateStr }} {{ __('to') }} {{ $endDateStr }}</td>
                <td class="meta-label">{{ __('Branch') }}:</td>
                <td class="meta-val">{{ $branch->name ?? 'Main Branch' }}</td>
            </tr>
            <tr>
                <td class="meta-label">{{ __('Generated By') }}:</td>
                <td class="meta-val">{{ $authUser->name ?? auth()->user()->name }} ({{ $authUser->role->name ?? auth()->user()->role->name ?? 'Admin' }})</td>
                <td class="meta-label">{{ __('Print Time') }}:</td>
                <td class="meta-val">{{ date('d M, Y h:i A') }}</td>
            </tr>
        </table>

        <!-- Executive KPI Matrix -->
        <table class="kpi-table">
            <tr>
                <td>
                    <div class="kpi-val">{{ number_format($grandTotalQty, 2) }}</div>
                    <div class="kpi-lbl">{{ __('Total Units Sold') }}</div>
                </td>
                <td>
                    <div class="kpi-val">{{ number_format($grandTotalSaleAmount, 2) }}</div>
                    <div class="kpi-lbl">{{ __('Total Sales Volume') }}</div>
                </td>
                <td>
                    <div class="kpi-val">{{ number_format($grandTotalDiscount ?? 0, 2) }}</div>
                    <div class="kpi-lbl">{{ __('Discount Allowed') }}</div>
                </td>
                @if(!$isSalesman)
                <td>
                    <div class="kpi-val" style="color: #047857;">{{ number_format($grandTotalProfit, 2) }}</div>
                    <div class="kpi-lbl">{{ __('Net Profit Margin') }}</div>
                </td>
                @else
                <td>
                    <div class="kpi-val">{{ count($summary) }}</div>
                    <div class="kpi-lbl">{{ __('Product Types Sold') }}</div>
                </td>
                @endif
            </tr>
        </table>

        <!-- Itemized Sales Table -->
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 40px;" class="text-center">#</th>
                    <th>{{ __('Product Description & Code') }}</th>
                    <th class="text-center">{{ __('Qty Sold') }}</th>
                    <th class="text-right">{{ __('Gross Sale') }}</th>
                    <th class="text-center">{{ __('Rtn Qty') }}</th>
                    <th class="text-right">{{ __('Rtn Amount') }}</th>
                    @if(!$isSalesman)
                    <th class="text-right">{{ __('Cost Price') }}</th>
                    <th class="text-right">{{ __('Net Profit') }}</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($summary as $key => $item)
                <tr>
                    <td class="text-center num-font" style="color: #64748b;">{{ $key + 1 }}</td>
                    <td>
                        <div class="product-name">{{ $item['name'] }}</div>
                        <div class="product-code">SKU: {{ $item['code'] }}</div>
                    </td>
                    <td class="text-center num-font">{{ number_format($item['total_qty'], 2) }}</td>
                    <td class="text-right num-font">{{ number_format($item['total_sale'], 2) }}</td>
                    <td class="text-center num-font">{{ number_format($item['return_qty'], 2) }}</td>
                    <td class="text-right num-font">{{ number_format($item['return_amount'], 2) }}</td>
                    @if(!$isSalesman)
                    <td class="text-right num-font">{{ number_format($item['total_cost'], 2) }}</td>
                    <td class="text-right num-font" style="color: {{ $item['total_profit'] >= 0 ? '#047857' : '#dc2626' }};">
                        {{ number_format($item['total_profit'], 2) }}
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="{{ $isSalesman ? '6' : '8' }}" class="text-center" style="padding: 30px; font-weight: 700; color: #64748b;">
                        {{ __('No sales records found for this selected period.') }}
                    </td>
                </tr>
                @endforelse
            </tbody>
            @if(count($summary) > 0)
            <tfoot>
                <tr>
                    <td colspan="2" class="text-right" style="font-weight: 900; text-transform: uppercase;">{{ __('Grand Total Summary:') }}</td>
                    <td class="text-center num-font">{{ number_format($grandTotalQty, 2) }}</td>
                    <td class="text-right num-font">{{ number_format($grandTotalSaleAmount, 2) }}</td>
                    <td class="text-center num-font">{{ number_format($grandTotalReturnQty, 2) }}</td>
                    <td class="text-right num-font">{{ number_format($grandTotalReturnAmount, 2) }}</td>
                    @if(!$isSalesman)
                    <td class="text-right num-font">{{ number_format($grandTotalCostAmount, 2) }}</td>
                    <td class="text-right num-font" style="color: #047857;">{{ number_format($grandTotalProfit, 2) }}</td>
                    @endif
                </tr>
            </tfoot>
            @endif
        </table>

        <!-- Signatures Block -->
        <div class="signatures">
            <div class="sig-box">
                <div class="sig-line"></div>
                <div class="sig-title">{{ __('Prepared By') }}</div>
            </div>
            <div class="sig-box">
                <div class="sig-line"></div>
                <div class="sig-title">{{ __('Verified By') }}</div>
            </div>
            <div class="sig-box">
                <div class="sig-line"></div>
                <div class="sig-title">{{ __('Authorized Signature') }}</div>
            </div>
        </div>

        <div class="report-footer-note">
            {{ __('This is an official system generated sales & financial audit report generated by') }} {{ $companyName }} POS & ERP Suite.
        </div>

    </div>

</body>
</html>

<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>Product Sales Summary Report ({{ $sdate }} to {{ $edate }})</title>
    <style>
        @page {
            margin: 15px;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            color: #0f172a;
            font-size: 10px;
            margin: 0;
            padding: 10px;
        }
        .print-container {
            width: 100%;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .company-title {
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
            color: #0f172a;
            margin-bottom: 2px;
        }
        .company-info {
            font-size: 9.5px;
            color: #475569;
            line-height: 1.3;
        }
        .report-title-badge {
            display: inline-block;
            background-color: #0f172a;
            color: #ffffff;
            padding: 4px 14px;
            font-size: 10px;
            font-weight: bold;
            margin-top: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 12px;
            border-collapse: collapse;
            border: 1px solid #cbd5e1;
        }
        .meta-table td {
            padding: 5px 8px;
            border: 1px solid #cbd5e1;
            font-size: 9.5px;
        }
        .meta-label {
            background-color: #f8fafc;
            color: #64748b;
            font-weight: bold;
            width: 18%;
        }
        .meta-val {
            font-weight: bold;
            color: #0f172a;
            width: 32%;
        }
        .stats-table {
            width: 100%;
            margin-bottom: 14px;
            border-collapse: collapse;
            border: 1.5px solid #0f172a;
        }
        .stats-table td {
            padding: 8px 4px;
            border: 1px solid #0f172a;
            text-align: center;
            background-color: #f8fafc;
        }
        .stat-val {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
        }
        .stat-lbl {
            font-size: 8.5px;
            font-weight: bold;
            text-transform: uppercase;
            color: #64748b;
            margin-top: 2px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
            border: 1px solid #0f172a;
        }
        .data-table th {
            background-color: #0f172a;
            color: #ffffff;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 8.5px;
            padding: 6px 6px;
            border: 1px solid #334155;
        }
        .data-table td {
            padding: 5px 6px;
            border: 1px solid #cbd5e1;
            text-align: left;
            font-size: 9.5px;
        }
        .data-table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-bold { font-weight: bold; }

        .signatures {
            margin-top: 35px;
            width: 100%;
        }
        .sig-block {
            width: 30%;
            float: left;
            text-align: center;
        }
        .sig-block-center {
            width: 30%;
            float: left;
            margin-left: 5%;
            text-align: center;
        }
        .sig-block-right {
            width: 30%;
            float: right;
            text-align: center;
        }
        .sig-line {
            border-top: 1.5px solid #0f172a;
            margin-bottom: 4px;
        }
        .sig-title {
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            color: #475569;
        }
        .clear {
            clear: both;
        }
    </style>
</head>
<body>

    @php
        $comPhone = get_setting('com_phone') ?: get_setting('phone') ?: '01721551970, 01575424059';
        preg_match('/01[3-9]\d{8}/', $comPhone, $phoneMatch);
        $cleanPhone = !empty($phoneMatch[0]) ? '88' . $phoneMatch[0] : '8801721551970';
        $startDateStr = \Carbon\Carbon::parse($sdate)->format('d M, Y');
        $endDateStr = \Carbon\Carbon::parse($edate)->format('d M, Y');
    @endphp

    <div class="print-container">
        <!-- Header -->
        <div class="header">
            <div class="company-title">{{ $companyName }}</div>
            <div class="company-info">
                {{ empty(get_setting('com_address')) ? 'Dhaka, Bangladesh' : get_setting('com_address') }}
                @if($comPhone) | Phone: {{ $comPhone }} @endif
                @if(get_setting('com_email')) | Email: {{ get_setting('com_email') }} @endif
            </div>

            <div class="report-title-badge">{{ $isSalesman ? 'PRODUCT SALES SUMMARY REPORT' : 'SALES & PROFIT AUDIT SUMMARY REPORT' }}</div>
        </div>

        <!-- Meta Info Table -->
        <table class="meta-table">
            <tr>
                <td class="meta-label">Date Range:</td>
                <td class="meta-val">{{ $startDateStr }} to {{ $endDateStr }}</td>
                <td class="meta-label">Branch:</td>
                <td class="meta-val">{{ $branch->name ?? 'Main Branch' }}</td>
            </tr>
            <tr>
                <td class="meta-label">Generated By:</td>
                <td class="meta-val">{{ $authUser->name ?? auth()->user()->name }} ({{ $authUser->role->name ?? auth()->user()->role->name ?? 'User' }})</td>
                <td class="meta-label">Print Time:</td>
                <td class="meta-val">{{ date('d M, Y h:i A') }}</td>
            </tr>
        </table>

        <!-- Stats Table -->
        <table class="stats-table">
            <tr>
                <td style="width: {{ $isSalesman ? '33.33%' : '25%' }};">
                    <div class="stat-val">{{ number_format($grandTotalQty, 2) }}</div>
                    <div class="stat-lbl">Total Sold Units</div>
                </td>
                <td style="width: {{ $isSalesman ? '33.33%' : '25%' }};">
                    <div class="stat-val">Tk {{ number_format($grandTotalSaleAmount, 2) }}</div>
                    <div class="stat-lbl">Total Sales Volume</div>
                </td>
                <td style="width: {{ $isSalesman ? '33.33%' : '25%' }};">
                    <div class="stat-val">Tk {{ number_format($grandTotalDiscount ?? 0, 2) }}</div>
                    <div class="stat-lbl">Discount Allowed</div>
                </td>
                @if(!$isSalesman)
                <td style="width: 25%;">
                    <div class="stat-val" style="color: #047857;">Tk {{ number_format($grandTotalProfit, 2) }}</div>
                    <div class="stat-lbl">Net Profit Margin</div>
                </td>
                @endif
            </tr>
        </table>

        <!-- Data Table -->
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 20px;" class="text-center">#</th>
                    <th>Product Name & Code</th>
                    <th class="text-center">Sold Qty</th>
                    <th class="text-right">Total Sale</th>
                    <th class="text-center">Rtn Qty</th>
                    <th class="text-right">Rtn Amount</th>
                    @if(!$isSalesman)
                    <th class="text-right">Cost Price</th>
                    <th class="text-right">Net Profit</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($summary as $key => $item)
                <tr>
                    <td class="text-center text-bold">{{ $key + 1 }}</td>
                    <td>
                        <div class="text-bold">{{ $item['name'] }}</div>
                        <div style="font-size: 8px; color: #64748b;">Code: {{ $item['code'] }}</div>
                    </td>
                    <td class="text-center text-bold">{{ number_format($item['total_qty'], 2) }}</td>
                    <td class="text-right text-bold">{{ number_format($item['total_sale'], 2) }}</td>
                    <td class="text-center text-bold">{{ number_format($item['return_qty'], 2) }}</td>
                    <td class="text-right text-bold">{{ number_format($item['return_amount'], 2) }}</td>
                    @if(!$isSalesman)
                    <td class="text-right text-bold">{{ number_format($item['total_cost'], 2) }}</td>
                    <td class="text-right text-bold" style="color: {{ $item['total_profit'] >= 0 ? '#047857' : '#dc2626' }};">
                        {{ number_format($item['total_profit'], 2) }}
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="{{ $isSalesman ? '6' : '8' }}" class="text-center" style="padding: 15px; color: #64748b;">No sales found in selected date range.</td>
                </tr>
                @endforelse
            </tbody>
            @if(count($summary) > 0)
            <tfoot>
                <tr style="font-weight: bold; background-color: #f1f5f9;">
                    <td colspan="2" class="text-right">Grand Total:</td>
                    <td class="text-center">{{ number_format($grandTotalQty, 2) }}</td>
                    <td class="text-right">{{ number_format($grandTotalSaleAmount, 2) }}</td>
                    <td class="text-center">{{ number_format($grandTotalReturnQty, 2) }}</td>
                    <td class="text-right">{{ number_format($grandTotalReturnAmount, 2) }}</td>
                    @if(!$isSalesman)
                    <td class="text-right">{{ number_format($grandTotalCostAmount, 2) }}</td>
                    <td class="text-right" style="color: #047857;">{{ number_format($grandTotalProfit, 2) }}</td>
                    @endif
                </tr>
            </tfoot>
            @endif
        </table>

        <!-- Signatures -->
        <div class="signatures">
            <div class="sig-block">
                <div class="sig-line"></div>
                <div class="sig-title">Prepared By</div>
            </div>
            <div class="sig-block-center">
                <div class="sig-line"></div>
                <div class="sig-title">Verified By</div>
            </div>
            <div class="sig-block-right">
                <div class="sig-line"></div>
                <div class="sig-title">Authorized Signature</div>
            </div>
            <div class="clear"></div>
        </div>
    </div>

</body>
</html>

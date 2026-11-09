<!-- =========================================================
     UNIVERSAL REPORT EXPORT ENGINE (CSV, EXCEL, PDF)
     Multi-Tenant Merchant Branded Reports
     ========================================================= -->
@php
    $merchantInfo = function_exists('get_current_merchant_info') ? get_current_merchant_info() : [
        'name'    => get_setting('com_name') ?: 'SM Cloud POS',
        'phone'   => get_setting('com_phone') ?: '',
        'address' => get_setting('com_address') ?: '',
        'email'   => get_setting('com_email') ?: '',
        'logo'    => '',
    ];
@endphp

<style>
.report-export-btn-group {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    background: #ffffff;
    padding: 3px;
    border-radius: 8px;
    border: 1px solid #cbd5e1;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
    white-space: nowrap;
    flex-shrink: 0;
}
.report-export-btn {
    padding: 4px 10px;
    font-size: 11px;
    font-weight: 700;
    border-radius: 6px;
    border: 1px solid transparent;
    cursor: pointer;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    text-decoration: none !important;
    white-space: nowrap;
    flex-shrink: 0;
}
.report-export-csv {
    background: #f0fdf4;
    color: #166534;
    border-color: #bbf7d0;
}
.report-export-csv:hover {
    background: #16a34a;
    color: #ffffff;
    border-color: #16a34a;
}
.report-export-excel {
    background: #eff6ff;
    color: #1e40af;
    border-color: #bfdbfe;
}
.report-export-excel:hover {
    background: #2563eb;
    color: #ffffff;
    border-color: #2563eb;
}
.report-export-pdf {
    background: #fff1f2;
    color: #9f1239;
    border-color: #fecdd3;
}
.report-export-pdf:hover {
    background: #e11d48;
    color: #ffffff;
    border-color: #e11d48;
}

/* Dark mode */
body.dark-theme .report-export-btn-group {
    background: #1e293b;
    border-color: #334155;
}
body.dark-theme .report-export-csv {
    background: #14532d;
    color: #86efac;
    border-color: #166534;
}
body.dark-theme .report-export-excel {
    background: #1e3a8a;
    color: #93c5fd;
    border-color: #1e40af;
}
body.dark-theme .report-export-pdf {
    background: #881337;
    color: #fca5a5;
    border-color: #9f1239;
}
</style>

<script>
/**
 * Universal Report Table Export Handler
 * @param {string} format - 'csv' | 'excel' | 'pdf'
 * @param {HTMLElement|string} btnOrSelector - Target button or table selector
 * @param {string} customTitle - Optional custom report title
 */
function exportReportTable(format, btnOrSelector, customTitle) {
    let table = null;

    // 1. Resolve target table
    if (typeof btnOrSelector === 'string' && $(btnOrSelector).is('table')) {
        table = $(btnOrSelector)[0];
    } else if (btnOrSelector && $(btnOrSelector).closest('.report-table-card, .card, .contentbar').find('table').length) {
        table = $(btnOrSelector).closest('.report-table-card, .card, .contentbar').find('table')[0];
    } else {
        table = document.querySelector('.report-table, .table-responsive table, table.table, table');
    }

    if (!table) {
        alert('No data table found on this page to export.');
        return;
    }

    const pageTitle = customTitle || document.title.split('|')[1]?.trim() || document.querySelector('h4, h5, .page-title')?.innerText?.trim() || 'Report';
    const cleanTitle = pageTitle.replace(/[^a-zA-Z0-9_\u0980-\u09FF\s-]/g, '').trim().replace(/\s+/g, '_');
    const timestamp = new Date().toISOString().slice(0, 10);
    const filename = `${cleanTitle}_${timestamp}`;

    if (format === 'csv') {
        downloadTableCSV(table, filename + '.csv');
    } else if (format === 'excel') {
        downloadTableExcel(table, filename + '.xls', pageTitle);
    } else if (format === 'pdf') {
        printTablePDF(table, pageTitle);
    }
}

/**
 * 1. Download Table as Clean UTF-8 CSV
 */
function downloadTableCSV(table, filename) {
    let csv = [];
    const rows = table.querySelectorAll('tr');

    rows.forEach(function(row) {
        if (row.offsetParent === null && !row.classList.contains('export-include')) return;

        let rowData = [];
        const cols = row.querySelectorAll('th, td');

        cols.forEach(function(col) {
            if (col.classList.contains('d-print-none') || col.classList.contains('action') || col.classList.contains('actions')) return;
            
            let text = col.innerText || col.textContent || '';
            text = text.replace(/(\r\n|\n|\r)/gm, ' ').replace(/\s+/g, ' ').trim();
            text = text.replace(/"/g, '""');
            rowData.push('"' + text + '"');
        });

        if (rowData.length > 0) {
            csv.push(rowData.join(','));
        }
    });

    const csvContent = '\uFEFF' + csv.join('\r\n');
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.setAttribute('href', url);
    link.setAttribute('download', filename);
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
}

/**
 * 2. Download Table as Rich HTML/XML Excel (.xls) with Merchant Branding
 */
function downloadTableExcel(table, filename, reportTitle) {
    const storeName = @json($merchantInfo['name'] ?: 'SM Cloud POS');
    const storePhone = @json($merchantInfo['phone'] ?: '');
    const storeAddr = @json($merchantInfo['address'] ?: '');
    const curDate = new Date().toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' });

    const clone = table.cloneNode(true);
    clone.querySelectorAll('.d-print-none, .action, .actions, button, .btn').forEach(el => el.remove());

    const excelHtml = `
        <html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
        <head>
            <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
            <!--[if gte mso 9]>
            <xml>
                <' + 'x:ExcelWorkbook>
                    <' + 'x:ExcelWorksheets>
                        <' + 'x:ExcelWorksheet>
                            <' + 'x:Name>${reportTitle.substring(0, 31)}</' + 'x:Name>
                            <' + 'x:WorksheetOptions><' + 'x:DisplayGridlines/></' + 'x:WorksheetOptions>
                        </' + 'x:ExcelWorksheet>
                    </' + 'x:ExcelWorksheets>
                </' + 'x:ExcelWorkbook>
            </xml>
            <![endif]-->
            <style>
                body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
                .store-title { font-size: 16pt; font-weight: bold; color: #872c00; text-align: center; }
                .report-header { font-size: 13pt; font-weight: bold; color: #0f172a; text-align: center; }
                .meta-header { font-size: 9pt; color: #64748b; text-align: center; margin-bottom: 15px; }
                table { border-collapse: collapse; width: 100%; margin-top: 10px; }
                th { background-color: #0f172a; color: #ffffff; font-weight: bold; text-align: left; padding: 6px 10px; border: 1px solid #cbd5e1; }
                td { padding: 5px 8px; border: 1px solid #e2e8f0; font-size: 10pt; vertical-align: middle; }
                tr:nth-child(even) { background-color: #f8fafc; }
                tfoot tr td { background-color: #f1f5f9; font-weight: bold; border-top: 2px solid #0f172a; }
            </style>
        </head>
        <body>
            <table>
                <tr><td colspan="8" class="store-title">${storeName}</td></tr>
                <tr><td colspan="8" class="report-header">${reportTitle}</td></tr>
                <tr><td colspan="8" class="meta-header">${storeAddr ? storeAddr + ' | ' : ''}Generated on: ${curDate}${storePhone ? ' | Contact: ' + storePhone : ''}</td></tr>
                <tr><td colspan="8"></td></tr>
            </table>
            ${clone.outerHTML}
        </body>
        </html>
    `;

    const blob = new Blob(['\uFEFF' + excelHtml], { type: 'application/vnd.ms-excel;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.setAttribute('href', url);
    link.setAttribute('download', filename);
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
}

/**
 * 3. High-Resolution Branded PDF / Print Generator with Merchant Company Info & Logo
 */
function printTablePDF(table, reportTitle) {
    const storeName = @json($merchantInfo['name'] ?: 'SM Cloud POS');
    const storePhone = @json($merchantInfo['phone'] ?: '');
    const storeAddr = @json($merchantInfo['address'] ?: '');
    const storeEmail = @json($merchantInfo['email'] ?: '');
    const storeLogo = @json($merchantInfo['logo'] ?: '');
    const curDate = new Date().toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });

    const clone = table.cloneNode(true);
    clone.querySelectorAll('.d-print-none, .action, .actions, button, .btn').forEach(el => el.remove());

    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <title>${reportTitle} - ${storeName}</title>
            <style>
                @page { size: auto; margin: 12mm 10mm; }
                * { box-sizing: border-box; }
                body {
                    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
                    color: #0f172a;
                    background: #fff;
                    margin: 0;
                    padding: 10px;
                    font-size: 11px;
                }
                .pdf-header {
                    border-bottom: 2px solid #872c00;
                    padding-bottom: 8px;
                    margin-bottom: 12px;
                    display: flex;
                    justify-content: space-between;
                    align-items: flex-start;
                }
                .store-title {
                    font-size: 18px;
                    font-weight: 800;
                    color: #872c00;
                    margin: 0 0 2px 0;
                }
                .store-sub {
                    font-size: 10px;
                    color: #475569;
                    margin: 0;
                }
                .report-badge {
                    text-align: right;
                }
                .report-name {
                    font-size: 14px;
                    font-weight: 800;
                    color: #0f172a;
                    margin: 0 0 2px 0;
                }
                .gen-time {
                    font-size: 9.5px;
                    color: #64748b;
                }
                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-top: 8px;
                    font-size: 10px;
                }
                th {
                    background: #0f172a !important;
                    color: #ffffff !important;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                    padding: 6px 8px;
                    text-align: left;
                    font-weight: bold;
                    border: 1px solid #334155;
                    font-size: 10px;
                }
                td {
                    padding: 5px 8px;
                    border: 1px solid #cbd5e1;
                    font-size: 9.5px;
                    vertical-align: middle;
                }
                tr:nth-child(even) {
                    background: #f8fafc !important;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }
                tfoot tr td {
                    background: #f1f5f9 !important;
                    font-weight: bold;
                    border-top: 2px solid #0f172a;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }
                .pdf-footer {
                    margin-top: 20px;
                    padding-top: 8px;
                    border-top: 1px dashed #cbd5e1;
                    display: flex;
                    justify-content: space-between;
                    font-size: 9px;
                    color: #64748b;
                }
            </style>
        </head>
        <body onload="window.print()">
            <div class="pdf-header">
                <div style="display: flex; align-items: center; gap: 12px;">
                    ${storeLogo ? `<img src="${storeLogo}" style="max-height: 44px; max-width: 120px; object-fit: contain;">` : ''}
                    <div>
                        <h2 class="store-title">${storeName}</h2>
                        <p class="store-sub">${storeAddr}${storePhone ? ' | 📞 ' + storePhone : ''}${storeEmail ? ' | ✉ ' + storeEmail : ''}</p>
                    </div>
                </div>
                <div class="report-badge">
                    <h3 class="report-name">${reportTitle}</h3>
                    <div class="gen-time">Printed: ${curDate}</div>
                </div>
            </div>
            ${clone.outerHTML}
            <div class="pdf-footer">
                <span>System: ${storeName}</span>
                <span>Authorized Confidential Report</span>
            </div>
        </body>
        </html>
    `);
    printWindow.document.close();
}
</script>

<?php

namespace App\Http\Controllers\Saas;

use App\Http\Controllers\Controller;
use App\Models\SaasTenant;
use App\Models\Branch;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Unit;
use App\Models\BranchProduct;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class SaasProductImportController extends Controller
{
    protected GeminiService $geminiService;

    public function __construct(GeminiService $geminiService)
    {
        $this->geminiService = $geminiService;
    }

    public function index()
    {
        $tenants = SaasTenant::orderBy('company_name', 'asc')->get();
        $apiKey = env('GEMINI_API_KEY', '');

        // Read recent importer logs for SuperAdmin diagnostics
        $recentLogs = [];
        $logFile = storage_path('logs/laravel.log');
        if (file_exists($logFile)) {
            $lines = array_slice(@file($logFile) ?: [], -150);
            foreach ($lines as $line) {
                if (str_contains($line, 'Product Importer') || str_contains($line, 'Gemini') || str_contains($line, 'Analyze Error')) {
                    $recentLogs[] = trim($line);
                }
            }
            $recentLogs = array_slice($recentLogs, -10);
        }

        return view('saas.admin.importer.index', compact('tenants', 'apiKey', 'recentLogs'));
    }

    public function analyze(Request $request)
    {
        if ($request->isMethod('get')) {
            return redirect()->route('saas.product-importer.index');
        }

        @ini_set('max_execution_time', 600);
        @set_time_limit(600);
        @ini_set('memory_limit', '512M');
        if (function_exists('apache_setenv')) {
            @apache_setenv('no-gzip', '1');
            @apache_setenv('noconntimeout', '1');
        }

        try {
            $request->validate([
                'tenant_id' => 'required|exists:saas_tenants,id',
                'excel_file' => 'required|file|max:25600', // up to 25MB
                'prompt' => 'nullable|string|max:2000',
                'gemini_api_key' => 'nullable|string|max:255',
            ]);

            $tenant = SaasTenant::findOrFail($request->tenant_id);

            $customApiKey = $request->filled('gemini_api_key') ? $request->gemini_api_key : null;
            if ($customApiKey) {
                $this->geminiService = new GeminiService($customApiKey);
            }

            $uploadedFile = $request->file('excel_file');
            $ext = strtolower($uploadedFile->getClientOriginalExtension());

            // Handle PDF Files via Gemini Multimodal AI
            if ($ext === 'pdf') {
                $destDir = storage_path('app/temp_imports');
                if (!is_dir($destDir)) {
                    @mkdir($destDir, 0777, true);
                }
                $tempPdfName = Str::random(24) . '.pdf';
                $uploadedFile->move($destDir, $tempPdfName);
                $fullPdfPath = $destDir . DIRECTORY_SEPARATOR . $tempPdfName;

                $extractedProducts = $this->geminiService->extractProductsFromPdf($fullPdfPath, $request->prompt);
                @unlink($fullPdfPath);

                if (empty($extractedProducts)) {
                    $errorMsg = $this->geminiService->getLastError() ?: 'Gemini AI could not extract product records from the uploaded PDF. Please make sure the PDF has readable product tables, or convert it to Excel (.xlsx) and try again.';
                    if ($request->ajax() || $request->wantsJson()) {
                        return response()->json(['success' => false, 'error' => $errorMsg], 422);
                    }
                    return back()->with('error', $errorMsg);
                }

                $headers = ['Product Name', 'Category', 'Brand', 'Purchase Price', 'Selling Price', 'Stock Qty', 'Barcode', 'Unit', 'Description'];
                $sheetData = [];
                foreach ($extractedProducts as $item) {
                    $sheetData[] = [
                        $item['name'] ?? '',
                        $item['category'] ?? '',
                        $item['brand'] ?? '',
                        $item['purchase_price'] ?? 0,
                        $item['selling_price'] ?? 0,
                        $item['main_qty'] ?? 0,
                        $item['barcode'] ?? '',
                        $item['unit'] ?? 'Pcs',
                        $item['description'] ?? '',
                    ];
                }

                // Save as lightweight native CSV (no PhpSpreadsheet dependency!)
                $csvName = 'temp_imports/pdf_converted_' . Str::random(20) . '.csv';
                $csvFullPath = storage_path('app/' . $csvName);
                $fp = fopen($csvFullPath, 'w');
                fputcsv($fp, $headers);
                foreach ($sheetData as $row) {
                    fputcsv($fp, $row);
                }
                fclose($fp);

                $mapping = [
                    'name' => 'Product Name',
                    'category' => 'Category',
                    'brand' => 'Brand',
                    'purchase_price' => 'Purchase Price',
                    'selling_price' => 'Selling Price',
                    'main_qty' => 'Stock Qty',
                    'barcode' => 'Barcode',
                    'unit' => 'Unit',
                    'description' => 'Description',
                ];

                $sampleRows = [];
                foreach (array_slice($sheetData, 0, 5) as $row) {
                    $sampleRows[] = array_combine($headers, $row);
                }

                $pdfViewData = [
                    'tenant' => $tenant,
                    'tempPath' => $csvName,
                    'fileName' => $uploadedFile->getClientOriginalName() . ' (AI Extracted from PDF)',
                    'headers' => $headers,
                    'sampleRows' => $sampleRows,
                    'mapping' => $mapping,
                    'totalDataRows' => count($sheetData),
                    'prompt' => $request->prompt,
                ];

                session(['saas_importer_data' => $pdfViewData]);

                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => true,
                        'redirect_url' => route('saas.product-importer.mapping'),
                    ]);
                }

                return redirect()->route('saas.product-importer.mapping');
            }

            // Store file temporarily in storage/app/temp_imports
            $destDir = storage_path('app/temp_imports');
            if (!is_dir($destDir)) {
                @mkdir($destDir, 0777, true);
            }
            $tempExcelName = Str::random(24) . '.' . ($ext ?: 'xlsx');
            $uploadedFile->move($destDir, $tempExcelName);
            $path = 'temp_imports/' . $tempExcelName;
            $fullPath = $destDir . DIRECTORY_SEPARATOR . $tempExcelName;

            // Read headers & sample rows natively for CSV or with PhpSpreadsheet for Excel
            $rows = [];
            if ($ext === 'csv') {
                if (($handle = fopen($fullPath, 'r')) !== false) {
                    while (($r = fgetcsv($handle, 10000, ',')) !== false) {
                        $rows[] = $r;
                    }
                    fclose($handle);
                }
            } else {
                if (!class_exists('\PhpOffice\PhpSpreadsheet\IOFactory')) {
                    @unlink($fullPath);
                    return back()->with('error', 'Spreadsheet library is not installed on the server. Please run "composer install" on your server, or upload as CSV / PDF.');
                }
                $spreadsheet = IOFactory::load($fullPath);
                $sheet = $spreadsheet->getActiveSheet();
                $rows = $sheet->toArray(null, true, true, false);
            }

            if (empty($rows)) {
                @unlink($fullPath);
                return back()->with('error', 'The uploaded file is empty.');
            }

            // Find header row (first non-empty row)
            $headerRowIndex = 0;
            $headers = [];
            foreach ($rows as $idx => $row) {
                $nonEmpty = array_filter($row, fn($cell) => $cell !== null && trim((string)$cell) !== '');
                if (!empty($nonEmpty)) {
                    $headerRowIndex = $idx;
                    $headers = array_map(fn($cell) => trim(preg_replace('/^\xEF\xBB\xBF/', '', (string)$cell)), $row);
                    break;
                }
            }

            // Clean headers (remove completely empty trailing columns)
            $headers = array_filter($headers, fn($h) => $h !== '');
            $sampleRows = [];
            for ($i = $headerRowIndex + 1; $i < count($rows); $i++) {
                if (count($sampleRows) >= 5) break;
                $row = $rows[$i];
                $sampleAssoc = [];
                foreach ($headers as $colIdx => $headerName) {
                    $sampleAssoc[$headerName] = $row[$colIdx] ?? '';
                }
                if (!empty(array_filter($sampleAssoc, fn($v) => $v !== ''))) {
                    $sampleRows[] = $sampleAssoc;
                }
            }

            $totalDataRows = count($rows) - ($headerRowIndex + 1);

            // Run Gemini AI mapping
            $mapping = $this->geminiService->mapColumns(array_values($headers), $sampleRows, $request->prompt);

            $excelViewData = [
                'tenant' => $tenant,
                'tempPath' => $path,
                'fileName' => $uploadedFile->getClientOriginalName(),
                'headers' => array_values($headers),
                'sampleRows' => $sampleRows,
                'mapping' => $mapping,
                'totalDataRows' => max(0, $totalDataRows),
                'prompt' => $request->prompt,
            ];

            session(['saas_importer_data' => $excelViewData]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'redirect_url' => route('saas.product-importer.mapping'),
                ]);
            }

            return redirect()->route('saas.product-importer.mapping');
        } catch (\Illuminate\Validation\ValidationException $ve) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => implode("\n", $ve->validator->errors()->all()),
                ], 422);
            }
            return back()->withErrors($ve->validator)->withInput();
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error("Product Importer Analyze Error: " . $e->getMessage() . "\n" . $e->getTraceAsString());
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Error analyzing file: ' . $e->getMessage(),
                ], 500);
            }
            return redirect()->route('saas.product-importer.index')->with('error', 'Error analyzing file: ' . $e->getMessage());
        }
    }

    public function mapping()
    {
        $data = session('saas_importer_data');
        if (empty($data) || empty($data['tenant'])) {
            return redirect()->route('saas.product-importer.index')->with('error', 'No active file import session found. Please upload your spreadsheet or PDF file.');
        }

        return view('saas.admin.importer.mapping', $data);
    }

    public function process(Request $request)
    {
        @ini_set('max_execution_time', 600);
        @set_time_limit(600);
        @ini_set('memory_limit', '512M');
        if (function_exists('apache_setenv')) {
            @apache_setenv('no-gzip', '1');
            @apache_setenv('noconntimeout', '1');
        }

        $request->validate([
            'tenant_id' => 'required|exists:saas_tenants,id',
            'temp_path' => 'required|string',
            'mapping' => 'required|array',
            'mapping.name' => 'required|string',
        ]);

        $tenant = SaasTenant::findOrFail($request->tenant_id);
        $fullPath = storage_path('app/' . $request->temp_path);

        if (!file_exists($fullPath)) {
            return redirect()->route('saas.product-importer.index')->with('error', 'Uploaded session file has expired. Please upload again.');
        }

        // Ensure Tenant Branch exists
        $branch = Branch::where('tenant_id', $tenant->id)->first();
        if (!$branch) {
            $branch = Branch::create([
                'name' => $tenant->company_name,
                'phone' => $tenant->phone,
                'email' => $tenant->email,
                'address' => 'Head Office',
                'tenant_id' => $tenant->id,
                'status' => 1,
            ]);
        }

        // Load rows natively for CSV or via PhpSpreadsheet for Excel
        try {
            $rows = [];
            if (str_ends_with(strtolower($fullPath), '.csv')) {
                if (($handle = fopen($fullPath, 'r')) !== false) {
                    while (($r = fgetcsv($handle, 10000, ',')) !== false) {
                        $rows[] = $r;
                    }
                    fclose($handle);
                }
            } else {
                if (!class_exists('\PhpOffice\PhpSpreadsheet\IOFactory')) {
                    return redirect()->route('saas.product-importer.index')->with('error', 'Spreadsheet library is not installed on the server.');
                }
                $spreadsheet = IOFactory::load($fullPath);
                $sheet = $spreadsheet->getActiveSheet();
                $rows = $sheet->toArray(null, true, true, false);
            }
        } catch (\Throwable $e) {
            return redirect()->route('saas.product-importer.index')->with('error', 'Error reading file: ' . $e->getMessage());
        }

        // Find header index
        $headerRowIndex = 0;
        $headers = [];
        foreach ($rows as $idx => $row) {
            $nonEmpty = array_filter($row, fn($cell) => $cell !== null && trim((string)$cell) !== '');
            if (!empty($nonEmpty)) {
                $headerRowIndex = $idx;
                $headers = array_map(fn($cell) => trim(preg_replace('/^\xEF\xBB\xBF/', '', (string)$cell)), $row);
                break;
            }
        }

        // Map column header strings to row indices
        $headerIndexMap = [];
        foreach ($headers as $colIdx => $headerName) {
            $headerIndexMap[trim(preg_replace('/^\xEF\xBB\xBF/', '', (string)$headerName))] = $colIdx;
        }

        $mapping = $request->mapping;
        $defaultUnit = Unit::firstOrCreate(['name' => 'Pcs'], ['status' => 1]);

        $importedCount = 0;
        $categoriesCreated = 0;
        $brandsCreated = 0;
        $skippedCount = 0;

        DB::beginTransaction();
        try {
            for ($i = $headerRowIndex + 1; $i < count($rows); $i++) {
                $row = $rows[$i];

                // Extract product name
                $nameCol = $mapping['name'] ?? null;
                $nameIdx = ($nameCol !== null && isset($headerIndexMap[$nameCol])) ? $headerIndexMap[$nameCol] : null;
                $productName = $nameIdx !== null ? trim((string)($row[$nameIdx] ?? '')) : '';

                if (empty($productName)) {
                    $skippedCount++;
                    continue;
                }

                // Category
                $categoryId = null;
                $catCol = $mapping['category'] ?? null;
                $catIdx = ($catCol !== null && isset($headerIndexMap[$catCol])) ? $headerIndexMap[$catCol] : null;
                $catName = $catIdx !== null ? trim((string)($row[$catIdx] ?? '')) : '';

                if (!empty($catName)) {
                    $category = Category::firstOrCreate(
                        ['name' => $catName]
                    );
                    if ($category->wasRecentlyCreated) {
                        $categoriesCreated++;
                    }
                    $categoryId = $category->id;

                    // Bind category to tenant's branch
                    DB::table('branch_categories')->updateOrInsert(
                        ['branch_id' => $branch->id, 'category_id' => $categoryId],
                        ['created_at' => now(), 'updated_at' => now()]
                    );
                }

                // Brand
                $brandId = null;
                $brandCol = $mapping['brand'] ?? null;
                $brandIdx = ($brandCol !== null && isset($headerIndexMap[$brandCol])) ? $headerIndexMap[$brandCol] : null;
                $brandName = $brandIdx !== null ? trim((string)($row[$brandIdx] ?? '')) : '';

                if (!empty($brandName)) {
                    $brand = Brand::firstOrCreate(
                        ['name' => $brandName],
                        ['slug' => \Illuminate\Support\Str::slug($brandName)]
                    );
                    if ($brand->wasRecentlyCreated) {
                        $brandsCreated++;
                    }
                    $brandId = $brand->id;

                    // Bind brand to tenant's branch
                    DB::table('branch_brands')->updateOrInsert(
                        ['branch_id' => $branch->id, 'brand_id' => $brandId],
                        ['created_at' => now(), 'updated_at' => now()]
                    );
                }

                // Barcode
                $barcodeCol = $mapping['barcode'] ?? null;
                $barcodeIdx = ($barcodeCol !== null && isset($headerIndexMap[$barcodeCol])) ? $headerIndexMap[$barcodeCol] : null;
                $barcode = $barcodeIdx !== null ? trim((string)($row[$barcodeIdx] ?? '')) : '';
                if (empty($barcode)) {
                    $barcode = $this->generateUniqueBarcode();
                } else {
                    // If barcode already exists in DB, append random digit to avoid collision
                    if (Product::where('barcode', $barcode)->exists()) {
                        $barcode = $barcode . '-' . mt_rand(10, 99);
                    }
                }

                // Purchase Price
                $pCol = $mapping['purchase_price'] ?? null;
                $pIdx = ($pCol !== null && isset($headerIndexMap[$pCol])) ? $headerIndexMap[$pCol] : null;
                $purchasePrice = $pIdx !== null ? (float)preg_replace('/[^0-9.]/', '', (string)($row[$pIdx] ?? 0)) : 0;

                // Selling Price
                $sCol = $mapping['selling_price'] ?? null;
                $sIdx = ($sCol !== null && isset($headerIndexMap[$sCol])) ? $headerIndexMap[$sCol] : null;
                $sellingPrice = $sIdx !== null ? (float)preg_replace('/[^0-9.]/', '', (string)($row[$sIdx] ?? 0)) : 0;
                if ($sellingPrice <= 0 && $purchasePrice > 0) {
                    $sellingPrice = $purchasePrice;
                }

                // Opening Stock / Quantity
                $qCol = $mapping['main_qty'] ?? null;
                $qIdx = ($qCol !== null && isset($headerIndexMap[$qCol])) ? $headerIndexMap[$qCol] : null;
                $mainQty = $qIdx !== null ? (float)preg_replace('/[^0-9.]/', '', (string)($row[$qIdx] ?? 0)) : 0;

                // Unit
                $unitCol = $mapping['unit'] ?? null;
                $unitIdx = ($unitCol !== null && isset($headerIndexMap[$unitCol])) ? $headerIndexMap[$unitCol] : null;
                $unitName = $unitIdx !== null ? trim((string)($row[$unitIdx] ?? '')) : '';
                $unitId = $defaultUnit->id;
                if (!empty($unitName)) {
                    $unit = Unit::firstOrCreate(['name' => $unitName], ['status' => 1]);
                    $unitId = $unit->id;
                }

                // Description
                $dCol = $mapping['description'] ?? null;
                $dIdx = ($dCol !== null && isset($headerIndexMap[$dCol])) ? $headerIndexMap[$dCol] : null;
                $description = $dIdx !== null ? trim((string)($row[$dIdx] ?? '')) : null;

                // Create Product
                $product = new Product();
                $product->name = $productName;
                $product->barcode = $barcode;
                $product->date = date('Y-m-d');
                $product->is_service = 0;
                $product->category_id = $categoryId;
                $product->brand_id = $brandId;
                $product->unit_id = $unitId;
                $product->purchase_price = $purchasePrice;
                $product->dis_selling_price = $sellingPrice;
                $product->discount = 0;
                $product->selling_price = $sellingPrice;
                $product->main_qty = $mainQty;
                $product->status = 1;
                $product->description = $description;
                $product->created_by = auth()->id();
                $product->save();

                // STRICT STORE ISOLATION: Bind Product ONLY to the Target Tenant Branch
                BranchProduct::create([
                    'product_id' => $product->id,
                    'branch_id' => $branch->id,
                ]);

                $importedCount++;
            }

            DB::commit();

            // Clean up temp file
            @unlink($fullPath);
            session()->forget('saas_importer_data');

            logActivity('SaaS Product Import', "Imported {$importedCount} products for {$tenant->company_name}", $tenant);

            return redirect()->route('saas.product-importer.index')->with('success', "Import Complete! {$importedCount} products successfully imported and bound exclusively to '{$tenant->company_name}'. ({$categoriesCreated} new categories, {$brandsCreated} new brands created).");
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->route('saas.product-importer.index')->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    public function importViaApi(Request $request)
    {
        @ini_set('max_execution_time', 600);
        @set_time_limit(600);
        @ini_set('memory_limit', '512M');

        $request->validate([
            'tenant_id' => 'required|exists:saas_tenants,id',
            'api_source' => 'nullable|string',
            'api_url' => 'nullable|string',
            'raw_json' => 'nullable|string',
            'cost_price' => 'nullable|numeric|min:0',
        ]);

        $tenant = SaasTenant::findOrFail($request->tenant_id);

        $productsData = [];
        $sourceType = $request->input('api_source', 'marcel_catalog');

        if ($sourceType === 'raw_json' && $request->filled('raw_json')) {
            $decoded = json_decode($request->raw_json, true);
            $productsData = $decoded['data'] ?? $decoded;
        } elseif ($sourceType === 'custom_url' && $request->filled('api_url')) {
            $url = trim($request->api_url);
            try {
                if (str_contains($url, 'marcel_catalog.json') || str_contains($url, 'marcel-catalog')) {
                    $jsonPath = public_path('api/marcel_catalog.json');
                    $raw = file_get_contents($jsonPath);
                } else {
                    $raw = @file_get_contents($url);
                    if ($raw === false) {
                        $client = new \GuzzleHttp\Client(['timeout' => 30, 'verify' => false]);
                        $res = $client->get($url);
                        $raw = $res->getBody()->getContents();
                    }
                }
                $decoded = json_decode($raw, true);
                $productsData = $decoded['data'] ?? $decoded;
            } catch (\Throwable $e) {
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['success' => false, 'error' => 'Failed to fetch from API URL: ' . $e->getMessage()], 422);
                }
                return redirect()->back()->with('error', 'Failed to fetch from API URL: ' . $e->getMessage());
            }
        } else {
            // Default: local Marcel Catalog
            $jsonPath = public_path('api/marcel_catalog.json');
            if (!file_exists($jsonPath)) {
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['success' => false, 'error' => 'Marcel catalog JSON file not found.'], 404);
                }
                return redirect()->back()->with('error', 'Marcel catalog JSON file not found.');
            }
            $decoded = json_decode(file_get_contents($jsonPath), true);
            $productsData = $decoded['data'] ?? [];
        }

        if (!is_array($productsData) || empty($productsData)) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'error' => 'No valid products found in API / JSON data.'], 422);
            }
            return redirect()->back()->with('error', 'No valid products found in API / JSON data.');
        }

        // Branch resolution for Tenant
        $branch = Branch::where('tenant_id', $tenant->id)->first();
        if (!$branch) {
            $branch = Branch::create([
                'name' => $tenant->company_name,
                'phone' => $tenant->phone,
                'email' => $tenant->email,
                'address' => 'Head Office',
                'tenant_id' => $tenant->id,
                'status' => 1,
            ]);
        }

        $defaultUnit = Unit::firstOrCreate(['name' => 'Pcs'], ['status' => 1]);
        $defaultCostPrice = $request->filled('cost_price') ? (float)$request->cost_price : 0;

        $categoryCache = [];
        $brandCache = [];
        $unitCache = ['Pcs' => $defaultUnit->id];

        $importedCount = 0;
        $categoriesCreated = 0;
        $brandsCreated = 0;
        $skippedCount = 0;

        DB::beginTransaction();
        try {
            foreach ($productsData as $item) {
                $name = trim($item['name'] ?? $item['product_name'] ?? $item['model'] ?? '');
                if (empty($name)) {
                    $skippedCount++;
                    continue;
                }

                // Category
                $catName = trim($item['category'] ?? $item['category_name'] ?? '');
                $categoryId = null;
                if (!empty($catName)) {
                    if (!isset($categoryCache[$catName])) {
                        $catObj = Category::firstOrCreate(['name' => $catName]);
                        if ($catObj->wasRecentlyCreated) {
                            $categoriesCreated++;
                        }
                        $categoryCache[$catName] = $catObj->id;
                        DB::table('branch_categories')->updateOrInsert(
                            ['branch_id' => $branch->id, 'category_id' => $catObj->id],
                            ['created_at' => now(), 'updated_at' => now()]
                        );
                    }
                    $categoryId = $categoryCache[$catName];
                }

                // Brand
                $brandName = trim($item['brand'] ?? $item['brand_name'] ?? 'Marcel');
                $brandId = null;
                if (!empty($brandName)) {
                    if (!isset($brandCache[$brandName])) {
                        $brandObj = Brand::firstOrCreate(
                            ['name' => $brandName],
                            ['slug' => Str::slug($brandName)]
                        );
                        if ($brandObj->wasRecentlyCreated) {
                            $brandsCreated++;
                        }
                        $brandCache[$brandName] = $brandObj->id;
                        DB::table('branch_brands')->updateOrInsert(
                            ['branch_id' => $branch->id, 'brand_id' => $brandObj->id],
                            ['created_at' => now(), 'updated_at' => now()]
                        );
                    }
                    $brandId = $brandCache[$brandName];
                }

                // Unit
                $unitName = trim($item['unit'] ?? 'Pcs');
                if (!isset($unitCache[$unitName])) {
                    $unitObj = Unit::firstOrCreate(['name' => $unitName], ['status' => 1]);
                    $unitCache[$unitName] = $unitObj->id;
                }
                $unitId = $unitCache[$unitName] ?? $defaultUnit->id;

                // Prices: user requested cost_price (purchase_price) strictly 0
                $purchasePrice = isset($item['purchase_price']) ? (float)$item['purchase_price'] : (isset($item['cost_price']) ? (float)$item['cost_price'] : $defaultCostPrice);
                $sellingPrice = isset($item['selling_price']) ? (float)$item['selling_price'] : (isset($item['price']) ? (float)$item['price'] : 0);

                // Barcode
                $barcode = trim((string)($item['barcode'] ?? ''));
                if (empty($barcode) || Product::where('barcode', $barcode)->exists()) {
                    $barcode = $this->generateUniqueBarcode();
                }

                // Main Qty
                $mainQty = isset($item['stock_qty']) ? (float)$item['stock_qty'] : (isset($item['quantity']) ? (float)$item['quantity'] : 0);

                // Create Product
                $product = new Product();
                $product->name = $name;
                $product->barcode = $barcode;
                $product->date = date('Y-m-d');
                $product->is_service = 0;
                $product->category_id = $categoryId;
                $product->brand_id = $brandId;
                $product->unit_id = $unitId;
                $product->purchase_price = $purchasePrice;
                $product->dis_selling_price = $sellingPrice;
                $product->discount = 0;
                $product->selling_price = $sellingPrice;
                $product->main_qty = $mainQty;
                $product->status = 1;
                $product->description = $item['description'] ?? null;
                $product->created_by = auth()->id() ?? 1;
                $product->save();

                // Bind strictly to target tenant branch
                BranchProduct::create([
                    'product_id' => $product->id,
                    'branch_id' => $branch->id,
                ]);

                $importedCount++;
            }

            DB::commit();

            if (function_exists('logActivity')) {
                logActivity('SaaS API Product Import', "Imported {$importedCount} products via API for {$tenant->company_name}", $tenant);
            }

            $msg = "Import Complete! {$importedCount} products successfully imported and bound exclusively to '{$tenant->company_name}'. ({$categoriesCreated} new categories, {$brandsCreated} new brands).";

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $msg,
                    'imported_count' => $importedCount,
                    'tenant_name' => $tenant->company_name,
                ]);
            }

            return redirect()->route('saas.product-importer.index')->with('success', $msg);

        } catch (\Throwable $e) {
            DB::rollBack();
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'error' => 'Import failed: ' . $e->getMessage()], 500);
            }
            return redirect()->route('saas.product-importer.index')->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    protected function generateUniqueBarcode(): string
    {
        do {
            $code = mt_rand(10000000, 99999999);
        } while (Product::where('barcode', $code)->exists());

        return (string)$code;
    }
}

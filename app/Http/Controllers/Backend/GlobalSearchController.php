<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Invoice;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class GlobalSearchController extends Controller
{
    /**
     * Handle universal global search query
     */
    public function search(Request $request)
    {
        $query = trim($request->input('q', ''));
        $filterType = $request->input('type', 'all');

        $results = [
            'query' => $query,
            'total_count' => 0,
            'sections' => [],
        ];

        // 1. Navigation / Menu Commands List
        $navigationList = $this->getNavigationCommands();

        if (empty($query)) {
            // Default Suggestions / Quick Actions when search is opened empty
            $results['sections']['shortcuts'] = [
                'title' => __('Quick Shortcuts (শর্টকাট মেনু)'),
                'icon' => 'feather icon-zap',
                'items' => array_slice($navigationList, 0, 8),
            ];

            // Recent Invoices (Latest 4)
            try {
                $recentInvoices = Invoice::with('customer')
                    ->latest('id')
                    ->take(4)
                    ->get()
                    ->map(function ($inv) {
                        return [
                            'id' => $inv->id,
                            'title' => ($inv->invoice_no ?: ('#INV-' . $inv->id)),
                            'subtitle' => ($inv->customer->name ?? __('Unknown Customer')) . ' (' . ($inv->customer->phone ?? 'N/A') . ')',
                            'meta' => number_format((float)$inv->total_amount, 2) . ' Tk • ' . ($inv->date ?? $inv->created_at?->format('d M Y')),
                            'badge' => $inv->total_due > 0 ? __('Due: ') . number_format((float)$inv->total_due, 2) : __('Paid'),
                            'badge_class' => $inv->total_due > 0 ? 'badge-danger' : 'badge-success',
                            'icon' => 'feather icon-file-text',
                            'url' => route('invoice.show', $inv->id),
                            'print_url' => route('invoice.print', $inv->id),
                        ];
                    });

                if ($recentInvoices->isNotEmpty()) {
                    $results['sections']['recent_invoices'] = [
                        'title' => __('Recent Orders & Invoices (সাম্প্রতিক অর্ডার)'),
                        'icon' => 'feather icon-clock',
                        'items' => $recentInvoices,
                    ];
                }
            } catch (\Throwable $e) {}

            return response()->json($results);
        }

        // =========================================================================
        // SEARCH FILTERING
        // =========================================================================

        // 1. Filter Navigation / Menu Links
        if ($filterType === 'all' || $filterType === 'navigation') {
            $matchingNav = array_values(array_filter($navigationList, function ($item) use ($query) {
                $q = mb_strtolower($query);
                return str_contains(mb_strtolower($item['title']), $q)
                    || str_contains(mb_strtolower($item['subtitle'] ?? ''), $q)
                    || str_contains(mb_strtolower($item['keywords'] ?? ''), $q);
            }));

            if (!empty($matchingNav)) {
                $results['sections']['navigation'] = [
                    'title' => __('Pages & Menu Actions (পৃষ্ঠা ও মেনু)'),
                    'icon' => 'feather icon-compass',
                    'items' => array_slice($matchingNav, 0, 8),
                ];
                $results['total_count'] += count($matchingNav);
            }
        }

        // 2. Search Products (Strictly scoped to authorized tenant/branch products)
        if ($filterType === 'all' || $filterType === 'products') {
            try {
                $scopedBranchIds = function_exists('get_scoped_branch_ids') ? get_scoped_branch_ids() : [];
                $filterBranchId = session('branch_filter_id', null);
                $productQuery = Product::query()
                    ->with(['category:id,name', 'brand:id,name'])
                    ->where(function ($q) use ($query) {
                        $q->where('name', 'LIKE', "%{$query}%")
                          ->orWhere('barcode', 'LIKE', "%{$query}%")
                          ->orWhere('barcode_or_qrcode', 'LIKE', "%{$query}%")
                          ->orWhere('model_no', 'LIKE', "%{$query}%")
                          ->orWhere('id', $query);
                    });

                if (!empty($scopedBranchIds) || $filterBranchId) {
                    $validProductIds = function_exists('get_valid_branch_product_ids')
                        ? get_valid_branch_product_ids($filterBranchId ?: null)
                        : [];
                    $productQuery->whereIn('id', !empty($validProductIds) ? $validProductIds : [0]);
                }

                $products = $productQuery->latest('id')->take(8)->get()->map(function ($p) {
                    $img = !empty($p->images) ? asset('public/uploads/products/' . $p->images) : asset('backend/images/no_images.png');
                    $price = $p->dis_selling_price ?: $p->selling_price;
                    return [
                        'id' => $p->id,
                        'title' => $p->name,
                        'subtitle' => ($p->category->name ?? __('No Category')) . ' • ' . ($p->brand->name ?? __('No Brand')),
                        'meta' => 'Price: ' . number_format((float)$price, 2) . ' Tk' . ($p->barcode_or_qrcode ? ' | Barcode: ' . $p->barcode_or_qrcode : ''),
                        'image' => $img,
                        'badge' => isset($p->total_qty) ? __('Stock: ') . $p->total_qty : null,
                        'badge_class' => (isset($p->total_qty) && $p->total_qty <= 0) ? 'badge-danger' : 'badge-info',
                        'icon' => 'feather icon-box',
                        'url' => route('product.edit', $p->id),
                        'action_label' => __('Edit / View'),
                    ];
                });

                if ($products->isNotEmpty()) {
                    $results['sections']['products'] = [
                        'title' => __('Products (পণ্যসমূহ)'),
                        'icon' => 'feather icon-box',
                        'items' => $products,
                    ];
                    $results['total_count'] += $products->count();
                }
            } catch (\Throwable $e) {}
        }

        // 3. Search Invoices / Orders
        if ($filterType === 'all' || $filterType === 'invoices') {
            try {
                $invoiceQuery = Invoice::query()
                    ->with('customer:id,name,phone')
                    ->where(function ($q) use ($query) {
                        $q->where('invoice_no', 'LIKE', "%{$query}%")
                          ->orWhere('id', $query)
                          ->orWhere('unique_id', 'LIKE', "%{$query}%")
                          ->orWhereHas('customer', function ($cq) use ($query) {
                              $cq->where('name', 'LIKE', "%{$query}%")
                                 ->orWhere('phone', 'LIKE', "%{$query}%");
                          });
                    });

                $invoices = $invoiceQuery->latest('id')->take(8)->get()->map(function ($inv) {
                    $custName = $inv->customer->name ?? __('Unknown Customer');
                    $custPhone = $inv->customer->phone ?? '';
                    $invNo = $inv->invoice_no ?: ('#INV-' . $inv->id);

                    return [
                        'id' => $inv->id,
                        'title' => $invNo . ' — ' . $custName,
                        'subtitle' => ($custPhone ? 'Phone: ' . $custPhone . ' • ' : '') . ($inv->date ?? $inv->created_at?->format('d M Y')),
                        'meta' => 'Total: ' . number_format((float)$inv->total_amount, 2) . ' Tk',
                        'badge' => $inv->total_due > 0 ? __('Due: ') . number_format((float)$inv->total_due, 2) : __('Paid'),
                        'badge_class' => $inv->total_due > 0 ? 'badge-danger' : 'badge-success',
                        'icon' => 'feather icon-file-text',
                        'url' => route('invoice.show', $inv->id),
                        'print_url' => route('invoice.print', $inv->id),
                        'action_label' => __('View Invoice'),
                    ];
                });

                if ($invoices->isNotEmpty()) {
                    $results['sections']['invoices'] = [
                        'title' => __('Invoices & Orders (ইনভয়েস ও অর্ডার)'),
                        'icon' => 'feather icon-file-text',
                        'items' => $invoices,
                    ];
                    $results['total_count'] += $invoices->count();
                }
            } catch (\Throwable $e) {}
        }

        // 4. Search Customers
        if ($filterType === 'all' || $filterType === 'customers') {
            try {
                $customerQuery = Customer::query()
                    ->where(function ($q) use ($query) {
                        $q->where('name', 'LIKE', "%{$query}%")
                          ->orWhere('phone', 'LIKE', "%{$query}%")
                          ->orWhere('email', 'LIKE', "%{$query}%")
                          ->orWhere('address', 'LIKE', "%{$query}%")
                          ->orWhere('id', $query);
                    });

                $customers = $customerQuery->latest('id')->take(6)->get()->map(function ($c) {
                    return [
                        'id' => $c->id,
                        'title' => $c->name ?? __('Unnamed Customer'),
                        'subtitle' => 'Phone: ' . ($c->phone ?: 'N/A') . ($c->address ? ' • ' . $c->address : ''),
                        'meta' => 'Points: ' . ($c->total_point ?? 0),
                        'badge' => ($c->due_amount && $c->due_amount > 0) ? __('Due: ') . number_format((float)$c->due_amount, 2) : __('Customer'),
                        'badge_class' => ($c->due_amount && $c->due_amount > 0) ? 'badge-danger' : 'badge-primary',
                        'icon' => 'feather icon-user',
                        'url' => route('customer.index') . '?search=' . urlencode($c->phone ?: $c->name),
                        'action_label' => __('Customer Details'),
                    ];
                });

                if ($customers->isNotEmpty()) {
                    $results['sections']['customers'] = [
                        'title' => __('Customers (গ্রাহক তালিকা)'),
                        'icon' => 'feather icon-users',
                        'items' => $customers,
                    ];
                    $results['total_count'] += $customers->count();
                }
            } catch (\Throwable $e) {}
        }

        // 5. Search Suppliers
        if ($filterType === 'all' || $filterType === 'suppliers') {
            try {
                $supplierQuery = Supplier::query()
                    ->where(function ($q) use ($query) {
                        $q->where('name', 'LIKE', "%{$query}%")
                          ->orWhere('phone', 'LIKE', "%{$query}%")
                          ->orWhere('email', 'LIKE', "%{$query}%")
                          ->orWhere('address', 'LIKE', "%{$query}%")
                          ->orWhere('id', $query);
                    });

                $suppliers = $supplierQuery->latest('id')->take(6)->get()->map(function ($s) {
                    return [
                        'id' => $s->id,
                        'title' => $s->name ?? __('Unnamed Supplier'),
                        'subtitle' => 'Phone: ' . ($s->phone ?: 'N/A') . ($s->address ? ' • ' . $s->address : ''),
                        'meta' => ($s->email ? 'Email: ' . $s->email : ''),
                        'badge' => ($s->due_amount && $s->due_amount > 0) ? __('Payable: ') . number_format((float)$s->due_amount, 2) : __('Supplier'),
                        'badge_class' => ($s->due_amount && $s->due_amount > 0) ? 'badge-warning' : 'badge-secondary',
                        'icon' => 'feather icon-truck',
                        'url' => route('supplier.index') . '?search=' . urlencode($s->phone ?: $s->name),
                        'action_label' => __('Supplier Details'),
                    ];
                });

                if ($suppliers->isNotEmpty()) {
                    $results['sections']['suppliers'] = [
                        'title' => __('Suppliers (সরবরাহকারী)'),
                        'icon' => 'feather icon-truck',
                        'items' => $suppliers,
                    ];
                    $results['total_count'] += $suppliers->count();
                }
            } catch (\Throwable $e) {}
        }

        // 6. Search Purchases
        if ($filterType === 'all' || $filterType === 'purchases') {
            try {
                $purchaseQuery = Purchase::query()
                    ->with('supplier:id,name,phone')
                    ->where(function ($q) use ($query) {
                        $q->where('purchase_no', 'LIKE', "%{$query}%")
                          ->orWhere('id', $query)
                          ->orWhereHas('supplier', function ($sq) use ($query) {
                              $sq->where('name', 'LIKE', "%{$query}%")
                                 ->orWhere('phone', 'LIKE', "%{$query}%");
                          });
                    });

                $purchases = $purchaseQuery->latest('id')->take(6)->get()->map(function ($p) {
                    $suppName = $p->supplier->name ?? __('No Supplier');
                    $pNo = $p->purchase_no ?: ('#PUR-' . $p->id);

                    return [
                        'id' => $p->id,
                        'title' => $pNo . ' — ' . $suppName,
                        'subtitle' => 'Date: ' . ($p->date ?? $p->created_at?->format('d M Y')),
                        'meta' => 'Total: ' . number_format((float)$p->total_amount, 2) . ' Tk',
                        'badge' => $p->total_due > 0 ? __('Due: ') . number_format((float)$p->total_due, 2) : __('Paid'),
                        'badge_class' => $p->total_due > 0 ? 'badge-danger' : 'badge-success',
                        'icon' => 'feather icon-shopping-bag',
                        'url' => route('purchase.show', $p->id),
                        'print_url' => route('purchase.print', $p->id),
                        'action_label' => __('View Purchase'),
                    ];
                });

                if ($purchases->isNotEmpty()) {
                    $results['sections']['purchases'] = [
                        'title' => __('Purchases (ক্রয় বিল)'),
                        'icon' => 'feather icon-shopping-bag',
                        'items' => $purchases,
                    ];
                    $results['total_count'] += $purchases->count();
                }
            } catch (\Throwable $e) {}
        }

        // 7. Search Users / Staff
        if ($filterType === 'all' || $filterType === 'users') {
            try {
                $authUser = auth()->user();
                $tenantId = $authUser?->tenant_id ?? session('saas_active_tenant_id');

                $userQuery = User::query()
                    ->where(function ($q) use ($query) {
                        $q->where('name', 'LIKE', "%{$query}%")
                          ->orWhere('email', 'LIKE', "%{$query}%")
                          ->orWhere('phone', 'LIKE', "%{$query}%")
                          ->orWhere('id', $query);
                    });

                if ($tenantId) {
                    $userQuery->where('tenant_id', $tenantId);
                } elseif ($authUser && !$authUser->isSuperAdmin() && $authUser->branch_id != 1) {
                    $userQuery->where('branch_id', $authUser->branch_id);
                }

                $users = $userQuery->take(4)->get()->map(function ($u) {
                    return [
                        'id' => $u->id,
                        'title' => $u->name,
                        'subtitle' => $u->email . ($u->phone ? ' • ' . $u->phone : ''),
                        'meta' => 'Role: ' . ($u->role_id == 1 ? 'Super Admin' : 'Staff'),
                        'badge' => $u->status == 1 ? __('Active') : __('Inactive'),
                        'badge_class' => $u->status == 1 ? 'badge-success' : 'badge-danger',
                        'icon' => 'feather icon-user-check',
                        'url' => route('user.index'),
                        'action_label' => __('User Management'),
                    ];
                });

                if ($users->isNotEmpty()) {
                    $results['sections']['users'] = [
                        'title' => __('Users & Staff (ব্যবহারকারী ও স্টাফ)'),
                        'icon' => 'feather icon-user-check',
                        'items' => $users,
                    ];
                    $results['total_count'] += $users->count();
                }
            } catch (\Throwable $e) {}
        }

        return response()->json($results);
    }

    /**
     * Pre-indexed list of application navigation routes and command keywords
     */
    protected function getNavigationCommands()
    {
        $commands = [
            [
                'title' => __('POS Billing / New Sale'),
                'subtitle' => __('Create new instant retail or POS sale invoice'),
                'keywords' => 'pos sale new order billing checkout বিক্রয় নতুন চালান কাস্টমার ক্যাশ',
                'icon' => 'feather icon-shopping-cart',
                'url' => route('invoice.create'),
                'badge' => 'POS',
                'badge_class' => 'badge-primary',
            ],
            [
                'title' => __('Product List (পণ্য তালিকা)'),
                'subtitle' => __('View all products, inventory, prices, barcode'),
                'keywords' => 'products stock items list item inventory পণ্য তালিকা মালামাল স্টক',
                'icon' => 'feather icon-box',
                'url' => route('product.index'),
                'badge' => 'Catalog',
                'badge_class' => 'badge-info',
            ],
            [
                'title' => __('Add New Product (নতুন পণ্য যোগ)'),
                'subtitle' => __('Create a new product with variations, prices, images'),
                'keywords' => 'add product create new item entry নতুন পণ্য তৈরি এন্ট্রি আপলোড',
                'icon' => 'feather icon-plus-circle',
                'url' => route('product.create'),
                'badge' => 'Create',
                'badge_class' => 'badge-success',
            ],
            [
                'title' => __('Sales & Invoices List (বিক্রয় চালান তালিকা)'),
                'subtitle' => __('View all sales invoices, due collection, print copies'),
                'keywords' => 'invoice sales orders bills history চালান অর্ডার বিক্রয় রশিদ বিল',
                'icon' => 'feather icon-file-text',
                'url' => route('invoice.index'),
                'badge' => 'Orders',
                'badge_class' => 'badge-secondary',
            ],
            [
                'title' => __('Online Sales & Orders (অনলাইন অর্ডার)'),
                'subtitle' => __('Manage eCommerce, courier bookings, phone orders'),
                'keywords' => 'online sale ecommerce courier parcel order ডেলিভারি পার্সেল কুরিয়ার',
                'icon' => 'feather icon-globe',
                'url' => route('invoice.online.sale'),
                'badge' => 'eCom',
                'badge_class' => 'badge-warning',
            ],
            [
                'title' => __('Quotations (কোটেশন তালিকা)'),
                'subtitle' => __('Create and manage price quotations for clients'),
                'keywords' => 'quotation price estimate quote কোটেশন দর প্রস্তাবনা',
                'icon' => 'feather icon-clipboard',
                'url' => route('quotation.index'),
                'badge' => 'Quotes',
                'badge_class' => 'badge-dark',
            ],
            [
                'title' => __('Sales Return (পণ্য ফেরত)'),
                'subtitle' => __('Process customer product return and refunds'),
                'keywords' => 'return refund sale return বিক্রয় ফেরত টাকা ফেরত রিপ্লেস',
                'icon' => 'feather icon-rotate-ccw',
                'url' => route('return.sale'),
                'badge' => 'Returns',
                'badge_class' => 'badge-danger',
            ],
            [
                'title' => __('Customers (গ্রাহক ব্যবস্থাপনা)'),
                'subtitle' => __('Manage customer database, phone numbers, dues, ledger'),
                'keywords' => 'customer clients ledger due profile কাস্টমার গ্রাহক খতিয়ান দেনা পাওনা',
                'icon' => 'feather icon-users',
                'url' => route('customer.index'),
                'badge' => 'CRM',
                'badge_class' => 'badge-primary',
            ],
            [
                'title' => __('Suppliers (সরবরাহকারী)'),
                'subtitle' => __('Manage suppliers, vendor purchases, payable ledger'),
                'keywords' => 'supplier vendors payable ledger সাপ্লায়ার সরবরাহকারী পাওনাদার মহাজন',
                'icon' => 'feather icon-truck',
                'url' => route('supplier.index'),
                'badge' => 'Vendors',
                'badge_class' => 'badge-secondary',
            ],
            [
                'title' => __('Purchase List (পণ্য ক্রয় তালিকা)'),
                'subtitle' => __('View purchase bills, stock-in history, supplier dues'),
                'keywords' => 'purchase buy stock-in bill vendor ক্রয় কেনাকাটা মালামাল এন্ট্রি',
                'icon' => 'feather icon-shopping-bag',
                'url' => route('purchase.index'),
                'badge' => 'Purchase',
                'badge_class' => 'badge-info',
            ],
            [
                'title' => __('New Purchase Entry (নতুন পণ্য ক্রয়)'),
                'subtitle' => __('Receive new inventory from suppliers'),
                'keywords' => 'new purchase add purchase buy stock নতুন ক্রয় মালামাল ইনপুট',
                'icon' => 'feather icon-plus',
                'url' => route('purchase.create'),
                'badge' => 'Stock-In',
                'badge_class' => 'badge-success',
            ],
            [
                'title' => __('Expenses List (খরচ / ব্যয় তালিকা)'),
                'subtitle' => __('Track office expenses, utility bills, rent, daily costs'),
                'keywords' => 'expense cost bills daily spending খরচ ব্যয় অফিস ভাড়া বিল ভাউচার',
                'icon' => 'feather icon-dollar-sign',
                'url' => route('expense.index'),
                'badge' => 'Expenses',
                'badge_class' => 'badge-danger',
            ],
            [
                'title' => __('Bank Accounts & Cash (ব্যাংক ও ক্যাশ)'),
                'subtitle' => __('Manage bank balances, deposits, withdraws, transfers'),
                'keywords' => 'bank account cash cashbook transfer ব্যালেন্স ব্যাংক হিসাব ক্যাশ জমা উত্তোলন',
                'icon' => 'feather icon-credit-card',
                'url' => route('bank-account.index'),
                'badge' => 'Banking',
                'badge_class' => 'badge-primary',
            ],
            [
                'title' => __('Installments & EMI (কিস্তি ব্যবস্থাপনা)'),
                'subtitle' => __('Track customer installments, due dates, collection receipts'),
                'keywords' => 'installment emi loan schedule কিস্তি ইএমআই ঋণ রসিদ কিস্তির তারিখ',
                'icon' => 'feather icon-calendar',
                'url' => route('installments.index'),
                'badge' => 'EMI',
                'badge_class' => 'badge-warning',
            ],
            [
                'title' => __('Stock Report (স্টক রিপোর্ট)'),
                'subtitle' => __('Complete inventory valuation and current stock report'),
                'keywords' => 'stock report inventory balance valuation মজুদ পণ্য স্টক হিসাব রিপোর্ট',
                'icon' => 'feather icon-pie-chart',
                'url' => route('report.stock'),
                'badge' => 'Report',
                'badge_class' => 'badge-dark',
            ],
            [
                'title' => __('Sales Report (বিক্রয় রিপোর্ট)'),
                'subtitle' => __('Daily, monthly, and yearly sales analysis with profit'),
                'keywords' => 'sales report revenue profit daily report বিক্রয় বিশ্লেষণ আয় লাভ',
                'icon' => 'feather icon-bar-chart-2',
                'url' => route('report.sale'),
                'badge' => 'Report',
                'badge_class' => 'badge-success',
            ],
            [
                'title' => __('Daily Summary Report (দৈনিক সারাংশ রিপোর্ট)'),
                'subtitle' => __('Daily closing summary of sales, expenses, cash, dues'),
                'keywords' => 'daily report closing summary cashbook হিসাব দৈনিক ক্লোজিং সারাংশ',
                'icon' => 'feather icon-trending-up',
                'url' => route('report.daily'),
                'badge' => 'Report',
                'badge_class' => 'badge-info',
            ],
            [
                'title' => __('Profit & Loss Statement (লাভ-ক্ষতি রিপোর্ট)'),
                'subtitle' => __('Comprehensive income statement and net profit calculation'),
                'keywords' => 'profit loss income statement net profit লাভ ক্ষতি লাভ-ক্ষতি স্টেটমেন্ট',
                'icon' => 'feather icon-activity',
                'url' => route('report.profit-loss'),
                'badge' => 'Financial',
                'badge_class' => 'badge-primary',
            ],
            [
                'title' => __('Customer Due Report (কাস্টমার বকেয়া রিপোর্ট)'),
                'subtitle' => __('All outstanding customer credit balances and due list'),
                'keywords' => 'customer due credit outstanding বকেয়া পাওনা বাকি তালিকা কালেকশন',
                'icon' => 'feather icon-alert-circle',
                'url' => route('report.customer-due'),
                'badge' => 'Due',
                'badge_class' => 'badge-danger',
            ],
            [
                'title' => __('Supplier Due Report (সাপ্লায়ার দেনা রিপোর্ট)'),
                'subtitle' => __('All vendor payables and outstanding purchase balances'),
                'keywords' => 'supplier due payable দেনা সাপ্লায়ার বাকি পরিশোধ তালিকা',
                'icon' => 'feather icon-truck',
                'url' => route('report.supplier-due'),
                'badge' => 'Payable',
                'badge_class' => 'badge-warning',
            ],
            [
                'title' => __('General Settings (সফটওয়্যার সেটিংস)'),
                'subtitle' => __('Company profile, invoice designs, courier stickers, currency'),
                'keywords' => 'setting configuration profile sticker invoice template লোগো সেটিংস কনফিগারেশন কোম্পানি',
                'icon' => 'feather icon-settings',
                'url' => route('setting.index'),
                'badge' => 'Config',
                'badge_class' => 'badge-secondary',
            ],
            [
                'title' => __('Super Admin Control Center (সুপার এডমিন প্যানেল)'),
                'subtitle' => __('Environment configurations, mail, backup, database settings'),
                'keywords' => 'super admin env mail database developer superadmin অ্যাডমিন কন্ট্রোল সিস্টেম',
                'icon' => 'feather icon-sliders',
                'url' => route('super-admin.settings'),
                'badge' => 'Admin',
                'badge_class' => 'badge-danger',
            ],
            [
                'title' => __('Roles & Permissions (ইউজার রোল ও পারমিশন)'),
                'subtitle' => __('Control staff access, menu visibility, branch permissions'),
                'keywords' => 'role permission staff access rights পারমিশন ভূমিকা এক্সেস কন্ট্রোল',
                'icon' => 'feather icon-shield',
                'url' => route('roles-permission.index'),
                'badge' => 'Security',
                'badge_class' => 'badge-warning',
            ],
            [
                'title' => __('User & Staff List (ইউজার ও কর্মী তালিকা)'),
                'subtitle' => __('Manage employee accounts, logins, cashier permissions'),
                'keywords' => 'users staff employees accounts ইউজার কর্মী স্টাফ পাসওয়ার্ড একাউন্ট',
                'icon' => 'feather icon-user-check',
                'url' => route('user.index'),
                'badge' => 'Staff',
                'badge_class' => 'badge-primary',
            ],
            [
                'title' => __('Branches & Outlets (শাখা / আউটলেট)'),
                'subtitle' => __('Manage multiple showroom branches and stock warehouses'),
                'keywords' => 'branch outlet store warehouse শাখা আউটলেট শোরুম ওয়্যারহাউজ',
                'icon' => 'feather icon-map-pin',
                'url' => route('branch.index'),
                'badge' => 'Branches',
                'badge_class' => 'badge-info',
            ],
            [
                'title' => __('Categories (ক্যাটাগরি)'),
                'subtitle' => __('Organize products into main categories and subcategories'),
                'keywords' => 'category group product type ক্যাটাগরি শ্রেণি বিভাগ',
                'icon' => 'feather icon-folder',
                'url' => route('category.index'),
                'badge' => 'Catalog',
                'badge_class' => 'badge-secondary',
            ],
            [
                'title' => __('Brands (ব্র্যান্ড)'),
                'subtitle' => __('Manage manufacturer and product brand names'),
                'keywords' => 'brand manufacturer company ব্র্যান্ড কোম্পানি প্রস্তুতকারক',
                'icon' => 'feather icon-award',
                'url' => route('brand.index'),
                'badge' => 'Catalog',
                'badge_class' => 'badge-secondary',
            ],
            [
                'title' => __('Units of Measure (পরিমাপ একক)'),
                'subtitle' => __('Setup units like Pcs, Kg, Box, Dozen, Meter'),
                'keywords' => 'unit measure pcs kg একক পরিমাপ পিস কেজি বক্স',
                'icon' => 'feather icon-grid',
                'url' => route('unit.index'),
                'badge' => 'Catalog',
                'badge_class' => 'badge-secondary',
            ],
            [
                'title' => __('Courier Hub (কুরিয়ার হাব)'),
                'subtitle' => __('Steadfast, Pathao, RedX courier booking and tracking'),
                'keywords' => 'courier steadfast pathao redx tracking parcel বুকিং কুরিয়ার ট্র্যাকিং',
                'icon' => 'feather icon-send',
                'url' => route('ecomdrive.courier.index'),
                'badge' => 'Logistics',
                'badge_class' => 'badge-primary',
            ],
            [
                'title' => __('Fake Order & Fraud Shield (অর্ডার সুরক্ষা)'),
                'subtitle' => __('Detect duplicate customer orders and blacklist fraudsters'),
                'keywords' => 'fraud blacklist fake order protection ব্ল্যাকলিস্ট ভুয়া অর্ডার প্রতারক রোধ',
                'icon' => 'feather icon-alert-octagon',
                'url' => route('ecomdrive.fraud.index'),
                'badge' => 'Security',
                'badge_class' => 'badge-danger',
            ],
        ];

        return $commands;
    }
}
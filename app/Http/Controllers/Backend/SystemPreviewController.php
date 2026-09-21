<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SystemPreviewController extends Controller
{
    public function preview($page, Request $request)
    {
        Auth::loginUsingId(1);
        $user = Auth::user();
        if ($user) {
            $user->branch_id = 2;
        }
        session(['branch_id' => 2, 'branch_filter_id' => 2]);

        try {
            switch ($page) {
                case 'dashboard':
                    $res = app(\App\Http\Controllers\Backend\DashboardController::class)->index($request);
                    break;
                case 'pos':
                    $res = app(\App\Http\Controllers\Backend\InvoiceController::class)->create($request);
                    break;
                case 'products':
                    $res = app(\App\Http\Controllers\Backend\ProductController::class)->index($request);
                    break;
                case 'orders':
                    $res = app(\App\Http\Controllers\Backend\InvoiceController::class)->index($request);
                    break;
                case 'customer':
                case 'ledger':
                    $res = app(\App\Http\Controllers\Backend\CustomerController::class)->index($request);
                    break;
                case 'crm':
                    $res = app(\App\Http\Controllers\Backend\CRM\CrmDashboardController::class)->index($request);
                    break;
                case 'payment':
                    $res = app(\App\Http\Controllers\Backend\BankAccountController::class)->index($request);
                    break;
                case 'financial':
                    $res = app(\App\Http\Controllers\Backend\FinancialStatementController::class)->balanceSheet($request);
                    break;
                case 'profit-loss':
                    $res = app(\App\Http\Controllers\Backend\FinancialStatementController::class)->profitAndLoss($request);
                case 'installments':
                    $res = app(\App\Http\Controllers\Backend\InstallmentController::class)->index($request);
                    break;
                case 'branch':
                    $res = app(\App\Http\Controllers\Backend\BranchController::class)->index($request);
                    break;
                case 'pricing':
                case 'store':
                    $res = app(\App\Http\Controllers\Saas\SaasSignupController::class)->pricing($request);
                    break;
                default:
                    $res = app(\App\Http\Controllers\Backend\DashboardController::class)->index($request);
                    break;
            }

            if ($res instanceof \Illuminate\View\View) {
                $html = $res->render();
            } elseif ($res instanceof \Illuminate\Http\Response) {
                $html = $res->getContent();
            } else {
                $html = (string)$res;
            }

            // Hide preloader for crystal clear screenshot
            $html = str_replace('</head>', '<style>#app-preloader, .app-preloader-wrapper { display: none !important; opacity: 0 !important; visibility: hidden !important; }</style></head>', $html);

            return response($html, 200, ['Content-Type' => 'text/html']);

        } catch (\Throwable $e) {
            return "<div style='padding:40px; font-family:sans-serif;'><h2>Preview Error for {$page}:</h2><p style='color:red;'>{$e->getMessage()}</p><pre>{$e->getTraceAsString()}</pre></div>";
        }
    }
}

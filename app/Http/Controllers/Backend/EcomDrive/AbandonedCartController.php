<?php

namespace App\Http\Controllers\Backend\EcomDrive;

use App\Http\Controllers\Controller;
use App\Models\AbandonedCart;
use App\Models\CartRecoveryLog;
use Illuminate\Http\Request;

class AbandonedCartController extends Controller
{
    use AutoMigratesEcomDrive;

    public function index()
    {
        $this->ensureEcomDriveMigrated();

        $carts = AbandonedCart::with('recoveryLogs.sender')->latest()->paginate(25);
        $totalLost = AbandonedCart::where('status', 'abandoned')->sum('total_amount');
        $recoveredCount = AbandonedCart::where('status', 'recovered')->count();

        return view('backend.pages.ecomdrive.abandoned_cart.index', compact('carts', 'totalLost', 'recoveredCount'));
    }

    public function logAction(Request $request, $id)
    {
        $cart = AbandonedCart::findOrFail($id);

        CartRecoveryLog::create([
            'abandoned_cart_id' => $cart->id,
            'action_type' => $request->action_type ?: 'whatsapp',
            'message_sent' => $request->message_sent,
            'sent_by' => auth()->id(),
        ]);

        if ($request->mark_recovered) {
            $cart->status = 'recovered';
            $cart->recovered_at = now();
            $cart->save();
        }

        return response()->json(['success' => true, 'message' => 'Recovery action logged!']);
    }
}
<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductColor;
use App\Models\ProductSize;
use App\Models\Variation;

class ColorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    private function activeTenantId(): ?int
    {
        $user = auth()->user();
        $tId = $user?->tenant_id ?? session('saas_active_tenant_id');
        return !empty($tId) ? (int) $tId : null;
    }

    public function index()
    {
        $tenantId = $this->activeTenantId();
        $query = ProductColor::orderBy('color', 'ASC');
        if ($tenantId !== null && \Illuminate\Support\Facades\Schema::hasColumn('product_colors', 'tenant_id')) {
            $query->where(function ($q) use ($tenantId) {
                $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
            });
        }
        $product_color = $query->get();
        return view('backend.pages.product-variation.color', compact('product_color'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // $request->validate([
        //     'color' => 'required', 

        // ]);

        $color = new ProductColor();
        $color->color = $request->color_name;
        $tenantId = $this->activeTenantId();
        if ($tenantId !== null && \Illuminate\Support\Facades\Schema::hasColumn('product_colors', 'tenant_id')) {
            $color->tenant_id = $tenantId;
        }
        $color->save();
        $this->generateVariations();
        session()->flash('success', __('Color created successfully'));
        return back();
    }

    public function ajaxStore(Request $request)
    {
        try {
            $request->validate([
                'color_name' => 'required|string|max:255|unique:product_colors,color',
            ]);

            $color = new ProductColor();
            $color->color = $request->color_name;
            $color->save();
            $this->generateVariations();

            // Generate variations
            $this->generateVariations();

            return response()->json([
                'success' => true,
                'message' => 'color created successfully',
                'color' => [
                    'id' => $color->id,
                    'color_name' => $color->color // ✅ Frontend-এ যেভাবে show করবে
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $color = ProductColor::findOrFail($id);
        $tenantId = $this->activeTenantId();
        if ($tenantId !== null && \Illuminate\Support\Facades\Schema::hasColumn('product_colors', 'tenant_id') && (empty($color->tenant_id) || (int) $color->tenant_id !== $tenantId)) {
            session()->flash('error', __('System default colors or other organizations\' colors cannot be deleted.'));
            return back();
        }
        $color->delete();
        session()->flash('success', __('Color deleted successfully'));
        return back();
    }

    function generateVariations()
    {
        // Fetch all sizes and colors
        $sizes = ProductSize::all();
        $colors = ProductColor::all();

        // Clear existing variations
        Variation::truncate();

        // Generate combinations
        foreach ($sizes as $size) {
            foreach ($colors as $color) {
                Variation::create([
                    'size_id' => $size->id,
                    'color_id' => $color->id,
                ]);
            }
        }

        return response()->json(['message' => 'Variations generated successfully.']);
    }
}

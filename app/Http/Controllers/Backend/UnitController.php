<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class UnitController extends Controller
{
    private function activeTenantId(): ?int
    {
        $user = auth()->user();
        $tId = $user?->tenant_id ?? session('saas_active_tenant_id');
        return !empty($tId) ? (int) $tId : null;
    }

    public function index()
    {
        $tenantId = $this->activeTenantId();
        $query = Unit::orderBy('id', 'desc');
        if ($tenantId !== null && Schema::hasColumn('units', 'tenant_id')) {
            $query->where(function ($q) use ($tenantId) {
                $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
            });
        }
        $units = $query->paginate(20);
        return view('backend.pages.unit.index', compact('units'));
    }

    public function store(Request $request)
    {
        $tenantId = $this->activeTenantId();
        $unit = new Unit();
        $unit->name = $request->name;
        $unit->related_unit_id = $request->related_unit_id;
        $unit->related_sign = $request->related_sign;
        $unit->related_value = $request->related_value;
        if ($tenantId !== null && Schema::hasColumn('units', 'tenant_id')) {
            $unit->tenant_id = $tenantId;
        }
        $unit->save();

        session()->flash('success', __('Unit added successfully'));
        return back();
    }

    public function show(string $id) {}
    public function edit(string $id) {}

    public function update(Request $request, string $id)
    {
        $unit = Unit::findOrFail($id);
        $tenantId = $this->activeTenantId();
        if ($tenantId !== null && Schema::hasColumn('units', 'tenant_id') && (empty($unit->tenant_id) || (int) $unit->tenant_id !== $tenantId)) {
            session()->flash('error', __('System default units or other organizations\' units cannot be edited.'));
            return back();
        }

        $unit->name = $request->name;
        $unit->related_unit_id = $request->related_unit_id;
        $unit->related_sign = $request->related_sign;
        $unit->related_value = $request->related_value;
        $unit->save();

        session()->flash('success', __('Unit updated successfully'));
        return back();
    }

    public function destroy(string $id)
    {
        $unit = Unit::findOrFail($id);
        $tenantId = $this->activeTenantId();
        if ($tenantId !== null && Schema::hasColumn('units', 'tenant_id') && (empty($unit->tenant_id) || (int) $unit->tenant_id !== $tenantId)) {
            session()->flash('error', __('System default units or other organizations\' units cannot be deleted.'));
            return back();
        }

        $unit->delete();
        session()->flash('success', __('Unit deleted successfully'));
        return back();
    }
}

<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;

class RolesPermissionController extends Controller
{
    public function index()
    {
        $routeList = get_route_list();
        $authUser = auth()->user();
        $tenantId = $authUser?->tenant_id ?? session('saas_active_tenant_id');

        $roles = Role::where('id', '!=', '2')
            ->withCount(['users' => function ($q) use ($authUser, $tenantId) {
                $q->where('status', 1)->where('id', '!=', 2);
                if ($tenantId) {
                    $q->where('tenant_id', $tenantId);
                } elseif ($authUser && !$authUser->isSuperAdmin() && $authUser->branch_id != 1) {
                    $q->where('branch_id', $authUser->branch_id);
                }
            }])
            ->get();

        return view('backend.pages.roles-permission.index', compact('roles', 'routeList'));
    }

    public function create()
    {
        $routeList = get_route_list();
        return view('backend.pages.roles-permission.create', compact('routeList'));
    }

    public function store(Request $request)
    {
        $authUser = auth()->user();
        $tenantId = $authUser?->tenant_id ?? session('saas_active_tenant_id');

        $routeList = get_route_list();
        $permissions = $request->permission ?? [];
        foreach ($permissions as $key => $value) {
            if (array_key_exists($key, $routeList)) {
                foreach ($routeList[$key] as $k => $route) {
                    if (in_array($k, $value)) {
                        $routeList[$key][$k] = true;
                    } else {
                        $routeList[$key][$k] = false;
                    }
                }
            }
        }
        $userRole = new Role();
        $userRole->tenant_id = $tenantId;
        $userRole->name = $request->name;
        $userRole->slug = slugify($request->name);
        $userRole->permission = json_encode($routeList);
        $userRole->save();

        session()->flash('success', __('Role created successfully'));
        return redirect('roles-permission');
    }

    public function edit($id)
    {
        $authUser = auth()->user();
        $tenantId = $authUser?->tenant_id ?? session('saas_active_tenant_id');
        $role = Role::findOrFail($id);

        if ($tenantId) {
            if (empty($role->tenant_id) || (int)$role->tenant_id !== (int)$tenantId) {
                abort(403, __('System default roles cannot be edited by tenant accounts. Please create a custom role.'));
            }
        } elseif ((int)$id === 2 && !$authUser->isSuperAdmin()) {
            abort(403, __('Unauthorized access.'));
        }

        $routeList = get_route_list();
        $savedPerms = json_decode($role->permission, true) ?: [];

        foreach ($routeList as $key => $value) {
            foreach ($value as $k => $v) {
                if (isset($savedPerms[$key]) && array_key_exists($k, $savedPerms[$key])) {
                    $routeList[$key][$k] = (bool) $savedPerms[$key][$k];
                } else {
                    $routeList[$key][$k] = false;
                }
            }
        }

        return view('backend.pages.roles-permission.edit', compact('role', 'routeList'));
    }

    public function update(Request $request, $id)
    {
        $authUser = auth()->user();
        $tenantId = $authUser?->tenant_id ?? session('saas_active_tenant_id');
        $userRole = Role::findOrFail($id);

        if ($tenantId) {
            if (empty($userRole->tenant_id) || (int)$userRole->tenant_id !== (int)$tenantId) {
                abort(403, __('System default roles cannot be edited by tenant accounts.'));
            }
        } elseif ((int)$id === 2 && !$authUser->isSuperAdmin()) {
            abort(403, __('Unauthorized access.'));
        }

        $routeList = get_route_list();
        $list = $request->permission ?? [];

        foreach ($routeList as $key => $value) {
            foreach ($value as $k => $route) {
                if (isset($list[$key]) && is_array($list[$key]) && in_array($k, $list[$key])) {
                    $routeList[$key][$k] = true;
                } else {
                    $routeList[$key][$k] = false;
                }
            }
        }

        $userRole->name = $request->name;
        $userRole->slug = slugify($request->name);
        $userRole->permission = json_encode($routeList);
        $userRole->save();

        session()->flash('success', __('Role updated successfully'));
        return redirect('roles-permission');
    }
}

<?php

namespace App\Http\Controllers\Backend;

use App\Models\Role;
use App\Models\User;
use App\Models\Branch;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index()
    {
        $authUser = auth()->user();
        $query = User::where('id', '!=', 2)->with('role')->orderBy('id', 'desc');

        if ($authUser->tenant_id) {
            $query->where('tenant_id', $authUser->tenant_id);
        } elseif (!$authUser->isSuperAdmin() && $authUser->branch_id != 1) {
            $query->where('branch_id', $authUser->branch_id);
        }

        $users = $query->paginate(20);
        return view('backend.pages.user.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::where('id', '!=', 2)->get();
        $branchs = Branch::forCurrentTenant()->get();
        return view('backend.pages.user.create', compact('roles', 'branchs'));
    }

    public function store(Request $request)
    {
        if ($request->password != $request->password_confirmation) {
            session()->flash('error', __('Password and confirm password does not match'));
            return back();
        }

        $authUser = auth()->user();
        if ($authUser->tenant_id && (int)$request->role_id === 2) {
            session()->flash('error', __('SuperAdmin role cannot be assigned.'));
            return back();
        }

        $branchId = $request->branch_id;

        // Ensure branch belongs to tenant
        if ($authUser->tenant_id) {
            $allowedBranches = Branch::where('tenant_id', $authUser->tenant_id)->pluck('id')->toArray();
            if ($branchId && !in_array((int)$branchId, array_map('intval', $allowedBranches))) {
                session()->flash('error', __('Invalid branch selected'));
                return back();
            }
            if (!$branchId && !empty($allowedBranches)) {
                $branchId = $allowedBranches[0];
            }
        }

        $user = new User();
        $user->tenant_id = $authUser->tenant_id;
        $user->role_id = $request->role_id;
        $user->name = $request->name;
        $user->branch_id = $branchId ?: ($authUser->branch_id ?: 1);
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->status = $request->status ?? 1;
        $user->fake_sale_percentage = $request->fake_sale_percentage;
        $user->password = Hash::make($request->password);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            if ($image && $image->isValid()) {
                $ext = strtolower($image->getClientOriginalExtension());
                $mime = strtolower((string) $image->getMimeType());
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true) && str_starts_with($mime, 'image/')) {
                    $name = time() . '-' . bin2hex(random_bytes(4)) . '-' . Str::slug($user->name ?: 'user') . '.' . $ext;
                    $destinationPath = public_path('uploads/users');
                    $image->move($destinationPath, $name);
                    $user->image = $name;
                }
            }
        }
        $user->save();
        session()->flash('success', __('User created successfully'));
        logActivity('Create User', "User '{$user->name}' ({$user->email}) created", $user);
        return redirect()->route('user.index');
    }

    public function show($id)
    {
        $authUser = auth()->user();
        $user = User::with('role')->findOrFail($id);
        if ($authUser->tenant_id && (int)$user->tenant_id !== (int)$authUser->tenant_id) {
            abort(403);
        }
        return view('backend.pages.user.show', compact('user'));
    }

    public function edit($id)
    {
        $authUser = auth()->user();
        $user = User::findOrFail($id);
        if ($authUser->tenant_id && (int)$user->tenant_id !== (int)$authUser->tenant_id) {
            abort(403);
        }
        $roles = Role::where('id', '!=', 2)->get();
        $branchs = Branch::forCurrentTenant()->get();
        return view('backend.pages.user.edit', compact('user', 'roles', 'branchs'));
    }

    public function update(Request $request, $id)
    {
        $authUser = auth()->user();
        $user = User::findOrFail($id);
        if ($authUser->tenant_id && (int)$user->tenant_id !== (int)$authUser->tenant_id) {
            abort(403);
        }

        if ($authUser->tenant_id && (int)$request->role_id === 2) {
            session()->flash('error', __('SuperAdmin role cannot be assigned.'));
            return back();
        }

        $branchId = $request->branch_id;
        if ($authUser->tenant_id) {
            $allowedBranches = Branch::where('tenant_id', $authUser->tenant_id)->pluck('id')->toArray();
            if ($branchId && !in_array((int)$branchId, array_map('intval', $allowedBranches))) {
                session()->flash('error', __('Invalid branch selected'));
                return back();
            }
        }

        $user->role_id = $request->role_id;
        $user->name = $request->name;
        $user->branch_id = $branchId ?: $user->branch_id;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->status = $request->status ?? 1;
        $user->fake_sale_percentage = $request->fake_sale_percentage;

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'min:6',
            ]);
            $user->password = Hash::make($request->password);
        }

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            if ($image && $image->isValid()) {
                $ext = strtolower($image->getClientOriginalExtension());
                $mime = strtolower((string) $image->getMimeType());
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true) && str_starts_with($mime, 'image/')) {
                    if ($user->image && $user->image != 'profile.svg') {
                        if (file_exists(public_path('uploads/users/' . $user->image))) {
                            @unlink(public_path('uploads/users/' . $user->image));
                        }
                    }
                    $name = time() . '-' . bin2hex(random_bytes(4)) . '-' . Str::slug($user->name ?: 'user') . '.' . $ext;
                    $destinationPath = public_path('uploads/users');
                    $image->move($destinationPath, $name);
                    $user->image = $name;
                }
            }
        }
        $user->save();
        session()->flash('success', __('User updated successfully'));
        logActivity('Update User', "User '{$user->name}' ({$user->email}) updated", $user);
        return redirect()->route('user.index');
    }

    public function destroy($id)
    {
        $authUser = auth()->user();
        $user = User::findOrFail($id);
        if ($authUser->tenant_id && (int)$user->tenant_id !== (int)$authUser->tenant_id) {
            abort(403);
        }
        if ($user->id == $authUser->id) {
            session()->flash('error', __('You cannot delete your own account'));
            return back();
        }
        logActivity('Delete User', "User '{$user->name}' ({$user->email}) deleted", $user);
        $user->delete();
        session()->flash('success', __('User deleted successfully'));
        return back();
    }

    public function permissions($id)
    {
        $authUser = auth()->user();
        if (!$authUser || (!$authUser->isSuperAdmin() && !$authUser->isAdmin() && $authUser->id != 1 && !check_permission('user.permissions'))) {
            abort(403, __('Unauthorized access. You do not have permission to manage user permissions.'));
        }

        $user = User::with(['role', 'tenant'])->findOrFail($id);
        if ($authUser->tenant_id && (int)$user->tenant_id !== (int)$authUser->tenant_id) {
            abort(403);
        }

        if ($user->isSuperAdmin()) {
            session()->flash('info', __('SuperAdmin accounts have unconditional access to all modules and do not require permission restrictions.'));
            return redirect()->route('user.index');
        }

        $routeList = get_route_list();
        $hasCustom = $user->hasCustomPermissions();
        $savedPerms = $user->getEffectivePermissions();

        foreach ($routeList as $key => $value) {
            foreach ($value as $k => $v) {
                if (isset($savedPerms[$key]) && array_key_exists($k, $savedPerms[$key])) {
                    $routeList[$key][$k] = (bool) $savedPerms[$key][$k];
                } else {
                    $routeList[$key][$k] = false;
                }
            }
        }

        $roles = Role::where('id', '!=', 2)->get();
        return view('backend.pages.user.permissions', compact('user', 'routeList', 'hasCustom', 'roles'));
    }

    public function updatePermissions(Request $request, $id)
    {
        $authUser = auth()->user();
        if (!$authUser || (!$authUser->isSuperAdmin() && !$authUser->isAdmin() && $authUser->id != 1 && !check_permission('user.permissions'))) {
            abort(403, __('Unauthorized access. You do not have permission to manage user permissions.'));
        }

        $user = User::findOrFail($id);
        if ($authUser->tenant_id && (int)$user->tenant_id !== (int)$authUser->tenant_id) {
            abort(403);
        }

        if ($user->isSuperAdmin() && !$authUser->isSuperAdmin()) {
            session()->flash('error', __('Cannot modify SuperAdmin permissions.'));
            return redirect()->route('user.index');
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

        $user->custom_permissions = $routeList;
        $user->save();

        logActivity('Update User Permissions', "Custom permissions configured for user '{$user->name}' ({$user->email})", $user);
        session()->flash('success', __("Custom permissions for {$user->name} updated successfully!"));
        return redirect()->back();
    }

    public function resetPermissions($id)
    {
        $authUser = auth()->user();
        if (!$authUser || (!$authUser->isSuperAdmin() && !$authUser->isAdmin() && $authUser->id != 1 && !check_permission('user.permissions'))) {
            abort(403, __('Unauthorized access. You do not have permission to manage user permissions.'));
        }

        $user = User::findOrFail($id);
        if ($authUser->tenant_id && (int)$user->tenant_id !== (int)$authUser->tenant_id) {
            abort(403);
        }

        if ($user->isSuperAdmin() && !$authUser->isSuperAdmin()) {
            session()->flash('error', __('Cannot modify SuperAdmin permissions.'));
            return redirect()->route('user.index');
        }

        $user->custom_permissions = null;
        $user->save();

        logActivity('Reset User Permissions', "Custom permissions reset for user '{$user->name}', reverted to role defaults", $user);
        session()->flash('success', __("Permissions for {$user->name} have been reset to default role ({$user->role?->name})!"));
        return redirect()->back();
    }
}
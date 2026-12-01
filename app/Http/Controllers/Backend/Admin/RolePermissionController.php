<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionController extends Controller
{
    protected function getPermissionsConfig()
    {
        return config('admin_permissions');
    }

    public function index()
    {
        $modules = $this->getPermissionsConfig();

        // Self-heal/ensure all permissions exist
        foreach ($modules as $moduleName => $permissions) {
            foreach ($permissions as $permissionName => $displayName) {
                Permission::firstOrCreate(['name' => $permissionName]);
            }
        }

        // Fetch roles except superuser
        $roles = Role::where('name', '!=', 'superuser')->get();

        return view('backend.admin.role_permission.index', compact('modules', 'roles'));
    }

    public function update(Request $request)
    {
        $roles = Role::where('name', '!=', 'superuser')->get();
        $inputPermissions = $request->input('permissions', []);

        foreach ($roles as $role) {
            // Retrieve checked permissions for this role, or empty array
            $rolePermissions = $inputPermissions[$role->id] ?? [];
            $role->syncPermissions($rolePermissions);
        }

        // Log manual activity if helper exists
        if (function_exists('activity')) {
            activity()
                ->causedBy(auth()->user())
                ->log('Updated roles and permissions matrix');
        }

        return redirect()->route('admin.role-permission.index')
            ->with('success', 'Roles and permissions updated successfully.');
    }
}

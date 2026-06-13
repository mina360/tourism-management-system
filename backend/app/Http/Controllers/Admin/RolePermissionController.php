<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use App\Http\Controllers\Controller;

class RolePermissionController extends Controller
{
    // List all roles
    public function indexRoles()
    {
        $roles = Role::with('permissions')->get();
        return response()->json(['roles' => $roles]);
    }

    // Create a new role
    public function createRole(Request $request)
    {
        $request->validate(['name' => 'required|string|unique:roles,name']);
        $role = Role::create(['name' => $request->name]);
        return response()->json(['message' => 'Role created', 'role' => $role]);
    }

    // Assign role to a user
    public function assignRole(Request $request, $userId)
    {
        $request->validate(['role' => 'required|string|exists:roles,name']);
        $user = User::findOrFail($userId);
        $user->syncRoles([$request->role]); // replace existing roles
        return response()->json(['message' => 'Role assigned', 'user' => $user->load('roles')]);
    }

    // List permissions
    public function indexPermissions()
    {
        $permissions = Permission::all();
        return response()->json(['permissions' => $permissions]);
    }

    // Create permission
    public function createPermission(Request $request)
    {
        $request->validate(['name' => 'required|string|unique:permissions,name']);
        $permission = Permission::create(['name' => $request->name]);
        return response()->json(['message' => 'Permission created', 'permission' => $permission]);
    }

    // Assign permission to role
    public function assignPermissionToRole(Request $request)
    {
        $request->validate([
            'role' => 'required|string|exists:roles,name',
            'permissions' => 'required|array',
            'permissions.*' => 'string|exists:permissions,name'
        ]);

        $role = Role::findByName($request->role);

        $role->givePermissionTo($request->permissions);

        return response()->json(['message' => 'Permissions assigned to role']);
    }

    public function removePermissionFromRole(Request $request)
    {
        $request->validate([
            'role' => 'required|string|exists:roles,name',
            'permission' => 'required|string|exists:permissions,name'
        ]);

        $role = Role::findByName($request->role);
        $role->revokePermissionTo($request->permission);

        return response()->json(['message' => 'Permission removed from role']);
    }
}

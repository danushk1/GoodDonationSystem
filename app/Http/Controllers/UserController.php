<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with(['roles', 'permissions'])->paginate(10);
        $roles = Role::all();
        $permissions = Permission::all();
        return view('users.index', compact('users', 'roles', 'permissions'));
    }

    public function assignRole(Request $request, User $user)
    {
        $request->validate(['role' => 'required']);
        $user->syncRoles([$request->role]);
        return back()->with('success', 'Role assigned successfully!');
    }

    public function assignPermission(Request $request, User $user)
    {
        $request->validate(['permission' => 'required']);
        $user->givePermissionTo($request->permission);
        return back()->with('success', 'Permission added successfully!');
    }
public function removeRole(User $user, $roleId)
{
    $role = Role::findOrFail($roleId);
    $user->removeRole($role);
    return back()->with('success', 'Role removed successfully!');
}

public function removePermission(User $user, $permissionId)
{
    $permission = Permission::findOrFail($permissionId);
    $user->revokePermissionTo($permission);
    return back()->with('success', 'Permission removed successfully!');
}

    public function create()
    {
   
        return view('users.create', [
            'roles' => Role::all(), // Assign roles while creating
            'permissions' => Permission::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'roles' => 'nullable|array',
            'roles.*' => 'exists:roles,name',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        if ($request->filled('roles')) {
            $user->assignRole($request->roles);
        }

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $roles = Role::with('permissions')->where('name', '!=', 'super-admin');
            if (Auth::user()->hasRole('admin')) {
                $roles->where('name', '!=', 'admin');
            }
            return datatables()->of($roles->latest())
                ->addIndexColumn()
                ->addColumn('permissions', function ($role) {
                    return $role->permissions->map(function ($p) {
                        return '<span class="badge bg-primary fw-bold p-1 m-1">' . $p->name . '</span>';
                    })->implode(' ');
                })
                ->addColumn('created_at', fn($r) => $r->created_at->format('d-M-Y h:i A'))
                ->addColumn('updated_at', fn($r) => $r->updated_at->format('d-M-Y h:i A'))
                ->addColumn('action', function ($c) {
                    $buttons = '';

                    if (Auth::user()->can('roles.edit')) {
                        $buttons .= '<button class="btn btn-info btn-sm editRole" data-id="' . $c->id . '">Edit</button> ';
                    }

                    if (Auth::user()->can('roles.delete')) {
                        $buttons .= '<button class="btn btn-danger btn-sm deleteRole" data-id="' . $c->id . '">Delete</button>';
                    }

                    return $buttons ?: '-';
                })
                ->rawColumns(['permissions', 'action'])
                ->make(true);
        }

        $permissions = Permission::all()->groupBy(function ($perm) {
            return explode('.', $perm->name)[0];
        });

        return view('admin.role-permission', compact('permissions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:2|max:50|unique:roles,name',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name'
        ]);

        $role = Role::create([
            'name' => $validated['name']
        ]);

        $role->syncPermissions($validated['permissions'] ?? []);

        return response()->json([
            'success' => true,
            'message' => 'Role created successfully'
        ]);
    }

    public function edit($id)
    {
        $role = Role::with('permissions')->findOrFail($id);

        return response()->json([
            'role' => $role
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:2|max:50|unique:roles,name,' . $id,
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name'
        ]);

        $role = Role::findOrFail($id);

        $role->update([
            'name' => $validated['name']
        ]);

        $role->syncPermissions($validated['permissions'] ?? []);

        return response()->json([
            'success' => true,
            'message' => 'Role updated successfully'
        ]);
    }

    public function destroy($id)
    {
        $role = Role::findOrFail($id);

        // Optional safety: prevent deleting critical roles
        if (in_array($role->name, ['admin', 'super-admin'])) {
            return response()->json([
                'message' => 'Cannot delete system role'
            ], 403);
        }

        $role->delete();

        return response()->json([
            'success' => true,
            'message' => 'Role deleted successfully'
        ]);
    }
    public function upgradeRole()
    {
        $user = Auth::user();
        $role = Role::where('name', 'advocate')->firstOrFail();

        $user->syncRoles([$role]);
        return back();
    }
}

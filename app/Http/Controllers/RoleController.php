<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class RoleController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $this->authorize('view-roles');

        $search = $request->input('search');

        $roles = Role::query()
            ->when($search, fn($query, $s) => $query->where('name', 'like', "%{$s}%"))
            ->latest()
            ->paginate(10);

        return view('pages.role.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $this->authorize('create-roles');

        // [FIX] Menggunakan logika grouping yang sama persis dengan UserController
        $permissions = Permission::all()->groupBy(function($permission) {
            $parts = explode('-', $permission->name, 2);
            return count($parts) > 1 ? $parts[1] : 'lainnya';
        })->map(function($group) {
            return $group->keyBy(function($item) {
                return explode('-', $item->name, 2)[0];
            });
        });

        return view('pages.role.create', compact('permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create-roles');

        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:'.Role::class],
            'permissions' => ['required', 'array']
        ]);

        $role = Role::create(['name' => $request->name]);
        $role->givePermissionTo($request->permissions);

        return redirect()->route('roles.index')->with('success', 'Peran baru berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role): View
    {
        $this->authorize('view-roles');
        $rolePermissions = $role->permissions->pluck('name')->all();
        return view('pages.role.show', compact('role', 'rolePermissions'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role): View
    {
        $this->authorize('edit-roles');

        if ($role->name === 'Super Admin') {
            abort(403, 'Peran Super Admin tidak dapat diubah.');
        }

        // [FIX] Menggunakan logika grouping yang sama persis dengan UserController
        $permissions = Permission::all()->groupBy(function($permission) {
            $parts = explode('-', $permission->name, 2);
            return count($parts) > 1 ? $parts[1] : 'lainnya';
        })->map(function($group) {
            return $group->keyBy(function($item) {
                return explode('-', $item->name, 2)[0];
            });
        });

        $rolePermissions = $role->permissions->pluck('name')->all();

        return view('pages.role.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Role $role): RedirectResponse
    {
        $this->authorize('edit-roles');

        if ($role->name === 'Super Admin') {
            return redirect()->route('roles.index')->with('error', 'Peran Super Admin tidak dapat diubah.');
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:'.Role::class.',name,'.$role->id],
            'permissions' => ['required', 'array']
        ]);

        $role->update(['name' => $request->name]);
        $role->syncPermissions($request->permissions);

        return redirect()->route('roles.index')->with('success', 'Peran berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role): RedirectResponse
    {
        $this->authorize('delete-roles');

        if ($role->name === 'Super Admin') {
            return redirect()->route('roles.index')->with('error', 'Peran Super Admin tidak dapat dihapus.');
        }

        $role->delete();

        return redirect()->route('roles.index')->with('success', 'Peran berhasil dihapus.');
    }
}
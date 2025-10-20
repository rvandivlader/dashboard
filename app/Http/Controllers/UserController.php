<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rules;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; // <-- TAMBAHKAN BARIS INI

class UserController extends Controller
{
    use AuthorizesRequests; // <-- DAN TAMBAHKAN BARIS INI

    /**
     * Menampilkan daftar semua pengguna dengan pencarian dan paginasi.
     */
    public function index(Request $request): View
    {
        // Pengecekan izin (permission)
        $this->authorize('view-users');

        $search = $request->input('search');

        $users = User::query()
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        return view('pages.user.index', compact('users'));
    }

    /**
     * Menampilkan form untuk membuat pengguna baru.
     */
    public function create(): View
    {
        $this->authorize('create-users');

        // [FIX] Logika grouping yang sudah diperbaiki
        $permissions = Permission::all()->groupBy(function($permission) {
            $parts = explode('-', $permission->name, 2); // Explode menjadi maksimal 2 bagian
            return count($parts) > 1 ? $parts[1] : 'lainnya'; // Bagian kedua adalah modul
        })->map(function($group) {
            return $group->keyBy(function($item) {
                return explode('-', $item->name, 2)[0]; // Bagian pertama adalah aksi
            });
        });

        $roles = Role::all();
        return view('pages.user.create', compact('roles', 'permissions'));
    }

    /**
     * Menyimpan pengguna baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create-users');

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'roles' => ['required', 'array']
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $user->assignRole($request->roles);
        if ($request->has('permissions')) {
            $user->givePermissionTo($request->permissions);
        }

        return redirect()->route('users.index')
                         ->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail spesifik pengguna.
     */
    public function show(User $user): View
    {
        $this->authorize('view-users');
        return view('pages.user.show', compact('user'));
    }

    /**
     * Menampilkan form untuk mengedit data pengguna.
     */
    public function edit(User $user): View
    {
        $this->authorize('edit-users');
        
        // [FIX] Logika grouping yang sudah diperbaiki
        $permissions = Permission::all()->groupBy(function($permission) {
            $parts = explode('-', $permission->name, 2); // Explode menjadi maksimal 2 bagian
            return count($parts) > 1 ? $parts[1] : 'lainnya'; // Bagian kedua adalah modul
        })->map(function($group) {
            return $group->keyBy(function($item) {
                return explode('-', $item->name, 2)[0]; // Bagian pertama adalah aksi
            });
        });

        $roles = Role::all();
        return view('pages.user.edit', compact('user', 'roles', 'permissions'));
    }

    /**
     * Memperbarui data pengguna di database.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $this->authorize('edit-users');

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class.',email,'.$user->id],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'roles' => ['required', 'array']
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);
        
        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        $user->syncRoles($request->roles);

        $user->syncPermissions($request->permissions ?? []);

        return redirect()->route('users.index')
                         ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Menghapus pengguna dari database.
     */
    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete-users');

        if (auth()->id() === $user->id || $user->id === 1) {
            return redirect()->route('users.index')
                             ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri atau Super Admin.');
        }

        $user->delete();

        return redirect()->route('users.index')
                         ->with('success', 'Pengguna berhasil dihapus.');
    }
}
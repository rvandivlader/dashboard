<?php
namespace App\Services;

use App\Models\Menu;
use Illuminate\Support\Facades\Auth;

class MenuService
{
    public function getMenuItems()
    {
        $user = Auth::user();
        if (!$user) {
            return collect(); // Return koleksi kosong jika tidak ada user
        }

        // Ambil semua menu utama (yang tidak punya parent)
        $menus = Menu::whereNull('parent_id')->orderBy('order')->get();

        // Filter menu berdasarkan permission user
        return $menus->filter(function ($menu) use ($user) {
            // Jika menu tidak butuh permission, tampilkan
            if (!$menu->permission_name) {
                return true;
            }
            // Jika user punya permission yang dibutuhkan, tampilkan
            return $user->can($menu->permission_name);
        });
    }
}
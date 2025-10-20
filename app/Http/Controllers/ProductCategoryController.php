<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ProductCategoryController extends Controller
{
    use AuthorizesRequests;

    public function index(): View
    {
        $this->authorize('view-products-categories');
        // Ambil semua kategori, muat relasi parent dan children untuk efisiensi
        $categories = Category::with('parent', 'children')
                          ->withCount('products') // <-- BARIS INI DITAMBAHKAN
                          ->latest()
                          ->paginate(15);
        return view('pages.product-category.index', compact('categories'));
    }

    public function create(): View
    {
        $this->authorize('create-products-categories');
        $parentCategories = Category::whereNull('parent_id')->get(); // Hanya ambil kategori induk
        return view('pages.product-category.create', compact('parentCategories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create-products-categories');
        $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        Category::create($request->all());
        return redirect()->route('product-categories.index')->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function edit(Category $productCategory): View
    {
        $this->authorize('edit-products-categories');
        // Ambil semua kategori KECUALI kategori yang sedang diedit itu sendiri
        $parentCategories = Category::where('id', '!=', $productCategory->id)->whereNull('parent_id')->get();
        return view('pages.product-category.edit', [
            'category' => $productCategory,
            'parentCategories' => $parentCategories,
        ]);
    }

    public function update(Request $request, Category $productCategory): RedirectResponse
    {
        $this->authorize('edit-products-categories');
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $productCategory->id,
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        // Mencegah kategori menjadi parent dari dirinya sendiri
        if ($request->parent_id == $productCategory->id) {
            return back()->with('error', 'Kategori tidak bisa menjadi induk dari dirinya sendiri.');
        }

        $productCategory->update($request->all());
        return redirect()->route('product-categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $productCategory): RedirectResponse
    {
        $this->authorize('delete-products-categories');
        
        // Cek apakah kategori ini memiliki produk
        // Note: Anda perlu menambahkan relasi 'products' di model Category
        // if ($productCategory->products()->count() > 0) {
        //     return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki produk.');
        // }

        $productCategory->delete();
        return redirect()->route('product-categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
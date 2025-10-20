<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    use AuthorizesRequests;

    /**
     * Menampilkan daftar produk dengan filter, pencarian, dan paginasi.
     */
    public function index(Request $request): View
    {
        $this->authorize('view-products');
        
        $query = Product::with('category')->latest();

        // Fitur Pencarian berdasarkan nama
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        // Fitur Filter berdasarkan kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Fitur Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Fitur Filter berdasarkan rentang stok
        if ($request->filled('min_stock_range')) {
            $query->where('stock', '>=', $request->min_stock_range);
        }
        if ($request->filled('max_stock_range')) {
            $query->where('stock', '<=', $request->max_stock_range);
        }

        // Fitur Sorting
        $sort = $request->get('sort', 'created_at');
        $direction = $request->get('direction', 'desc');
        $query->orderBy($sort, $direction);

        $products = $query->paginate(10)->withQueryString(); // withQueryString() agar filter tetap aktif saat pindah halaman
        $categories = Category::all();

        return view('pages.product.index', compact('products', 'categories'));
    }

    /**
     * Menampilkan form untuk membuat produk baru.
     */
    public function create(): View
    {
        $this->authorize('create-products');
        $categories = Category::whereNull('parent_id')->with('children')->get(); // Ambil kategori induk dengan anaknya
        return view('pages.product.create', compact('categories'));
    }

    /**
     * Menyimpan produk baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create-products');
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'min_stock' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048' // Validasi untuk setiap gambar
        ]);

        $product = Product::create($validated);

        // Proses unggah banyak gambar
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('uploads/products', 'public');
                $product->images()->create(['image_path' => $path]);
            }
        }

        // Menetapkan stok awal jika diisi
        if ($request->filled('initial_stock') && $request->initial_stock > 0) {
            $product->adjustStock((int)$request->initial_stock, 'in', 'Stok Awal');
        }

        return redirect()->route('products.index')->with('success', 'Produk baru berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit produk.
     */
    public function edit(Product $product): View
    {
        $this->authorize('edit-products');
        $categories = Category::whereNull('parent_id')->with('children')->get();
        return view('pages.product.edit', compact('product', 'categories'));
    }

    /**
     * Memperbarui data produk di database.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $this->authorize('edit-products');
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'min_stock' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $product->update($validated);

        // Proses unggah gambar baru
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('uploads/products', 'public');
                $product->images()->create(['image_path' => $path]);
            }
        }

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Menghapus produk (soft delete).
     */
    public function destroy(Product $product): RedirectResponse
    {
        $this->authorize('delete-products');
        $product->delete(); // Ini akan melakukan soft delete
        return back()->with('success', 'Produk berhasil dipindahkan ke keranjang sampah.');
    }
    
    /**
     * Fungsi untuk menyesuaikan stok dan mencatat pergerakannya.
     */
    public function adjustStock(Request $request, Product $product): RedirectResponse
    {
        $this->authorize('adjust-stock-products');
        
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'type' => 'required|in:in,out',
            'note' => 'required|string|max:255',
        ]);
        
        if ($request->type === 'out' && $request->quantity > $product->stock) {
            return back()->with('error', 'Stok tidak mencukupi untuk dikurangi.');
        }

        $product->adjustStock((int)$request->quantity, $request->type, $request->note);

        return back()->with('success', 'Stok produk berhasil disesuaikan.');
    }

    public function show(Product $product): View
    {
        $this->authorize('view-products');

        // Muat semua relasi yang dibutuhkan oleh view secara efisien
        $product->load('category', 'images', 'stockMovements.creator'); 

        return view('pages.product.show', compact('product'));
    }

    // Anda bisa menambahkan fungsi restore dan forceDelete di sini jika diperlukan
}
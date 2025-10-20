@extends('layouts.app')

@section('title', 'Manajemen Produk')

@section('content')
<div class="main-content-container overflow-hidden">
    {{-- HEADER HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
        <h3 class="mb-0">Manajemen Produk</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb align-items-center mb-0 lh-1">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Daftar Produk</li>
            </ol>
        </nav>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success')) <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div> @endif
    @if (session('error')) <div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div> @endif

    {{-- KARTU FILTER & PENCARIAN --}}
    <div class="card bg-white rounded-10 border border-white mb-4 p-3">
        <form action="{{ route('products.index') }}" method="GET">
            <div class="row align-items-end">
                <div class="col-md-3">
                    <label for="search" class="form-label">Cari Produk</label>
                    <input type="text" name="search" id="search" class="form-control" placeholder="Nama produk..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <label for="category_id" class="form-label">Filter Kategori</label>
                    <select name="category_id" id="category_id" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="status" class="form-label">Filter Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary">Terapkan Filter</button>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </div>
        </form>
    </div>

    <div class="card bg-white rounded-10 border border-white mb-4">
        <div class="d-flex justify-content-end p-20">
            @can('create-products')
                <a href="{{ route('products.create') }}" class="btn btn-primary text-white">+ Tambah Produk Baru</a>
            @endcan
        </div>
        
        <div class="default-table-area mx-minus-1">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th scope="col" class="fw-medium">SKU</th>
                            <th scope="col" class="fw-medium">Nama Produk</th>
                            <th scope="col" class="fw-medium">Kategori</th>
                            <th scope="col" class="fw-medium">Harga Jual</th>
                            <th scope="col" class="fw-medium">Stok</th>
                            <th scope="col" class="fw-medium">Status</th>
                            <th scope="col" class="fw-medium text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                        <tr>
                            <td>{{ $product->sku }}</td> 
                            <td>
                                {{ $product->name }}
                                @if($product->is_low_stock)
                                    <i class="material-symbols-outlined text-danger fs-16" data-bs-toggle="tooltip" title="Stok rendah! ({{ $product->stock }})">warning</i>
                                @endif
                            </td>
                            <td>{{ $product->category->name ?? '-' }}</td> 
                            <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td>{{ $product->stock }}</td>
                            <td><span class="badge bg-{{ $product->status == 'active' ? 'success' : 'secondary' }}">{{ ucfirst($product->status) }}</span></td>
                            <td>
                                <div class="d-flex justify-content-end" style="gap: 12px;">
                                    {{-- Tombol Lihat Detail (Show) --}}
                                    @can('view-products')
                                        <a href="{{ route('products.show', $product->id) }}" class="bg-transparent p-0 border-0" data-bs-toggle="tooltip" title="Lihat Detail">
                                            <i class="material-symbols-outlined fs-16 fw-normal text-primary">visibility</i>
                                        </a>
                                    @endcan

                                    {{-- Tombol Edit --}}
                                    @can('edit-products')
                                        <a href="{{ route('products.edit', $product->id) }}" class="bg-transparent p-0 border-0" data-bs-toggle="tooltip" title="Edit">
                                            <i class="material-symbols-outlined fs-16 fw-normal text-success">edit</i>
                                        </a>
                                    @endcan
                                    
                                    {{-- Tombol Hapus --}}
                                    @can('delete-products')
                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Anda yakin ingin menghapus produk ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-transparent p-0 border-0" data-bs-toggle="tooltip" title="Hapus">
                                                <i class="material-symbols-outlined fs-16 fw-normal text-danger">delete</i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center text-body py-4">Tidak ada data produk ditemukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-end p-20">{{ $products->withQueryString()->links() }}</div>
        </div>
    </div>
</div>
@endsection
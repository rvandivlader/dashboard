@extends('layouts.app')

@section('title', 'Kategori Produk')

@section('content')
<div class="main-content-container overflow-hidden">
    {{-- HEADER HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
        <h3 class="mb-0">Kategori Produk</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb align-items-center mb-0 lh-1">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Kategori Produk</li>
            </ol>
        </nav>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success')) <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div> @endif
    @if (session('error')) <div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div> @endif

    <div class="card bg-white rounded-10 border border-white mb-4">
        <div class="d-flex justify-content-end p-20">
            @can('create-products-categories')
                <a href="{{ route('product-categories.create') }}" class="btn btn-primary text-white">+ Tambah Kategori Baru</a>
            @endcan
        </div>
        
        <div class="default-table-area mx-minus-1">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th scope="col" class="fw-medium">Nama Kategori</th>
                            <th scope="col" class="fw-medium">Kategori Induk</th>
                            <th scope="col" class="fw-medium">Jumlah Produk</th> {{-- <-- KOLOM BARU DITAMBAHKAN --}}
                            <th scope="col" class="fw-medium">Jumlah Sub-Kategori</th>
                            <th scope="col" class="fw-medium text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                        <tr>
                            <td>{{ $category->name }}</td> 
                            <td>{{ $category->parent->name ?? '-' }}</td> 
                            <td>{{ $category->products_count }}</td> {{-- <-- DATA BARU DITAMPILKAN --}}
                            <td>{{ $category->children->count() }}</td>
                            <td>
                                <div class="d-flex justify-content-end" style="gap: 12px;">
                                    @can('edit-products-categories')
                                        <a href="{{ route('product-categories.edit', $category->id) }}" class="bg-transparent p-0 border-0" data-bs-toggle="tooltip" title="Edit">
                                            <i class="material-symbols-outlined fs-16 fw-normal text-success">edit</i>
                                        </a>
                                    @endcan
                                    @can('delete-products-categories')
                                        <form action="{{ route('product-categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini? Sub-kategori juga akan terpengaruh.');">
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
                        <tr><td colspan="5" class="text-center text-body py-4">Belum ada data kategori.</td></tr> {{-- Colspan diubah menjadi 5 --}}
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-end p-20">{{ $categories->links() }}</div>
        </div>
    </div>
</div>
@endsection
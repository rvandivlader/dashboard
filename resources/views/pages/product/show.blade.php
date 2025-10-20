@extends('layouts.app')

@section('title', 'Detail Produk')

@section('content')
<div class="main-content-container overflow-hidden">
    {{-- HEADER HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
        <h3 class="mb-0">Detail Produk: {{ $product->name }}</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb align-items-center mb-0 lh-1">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="text-decoration-none">Manajemen Produk</a></li>
                <li class="breadcrumb-item active" aria-current="page">Detail Produk</li>
            </ol>
        </nav>
    </div>
    
    {{-- NOTIFIKASI --}}
    @if (session('success')) <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div> @endif
    @if (session('error')) <div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div> @endif

    <div class="row">
        {{-- KOLOM KIRI - INFORMASI UTAMA & GAMBAR --}}
        <div class="col-lg-7">
            <div class="card bg-white rounded-10 border border-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h4 class="mb-1">{{ $product->name }}</h4>
                            <p class="text-muted mb-2">SKU: {{ $product->sku }}</p>
                            <span class="badge bg-{{ $product->status == 'active' ? 'success' : 'secondary' }}">{{ ucfirst($product->status) }}</span>
                        </div>
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-outline-primary">Edit Produk</a>
                    </div>
                    <hr>
                    <div class="row mb-3">
                        <div class="col-md-6"><strong>Kategori:</strong> {{ $product->category->name ?? '-' }}</div>
                        <div class="col-md-6"><strong>Harga Jual:</strong> Rp {{ number_format($product->price) }}</div>
                        <div class="col-md-6"><strong>Harga Modal:</strong> {{ $product->cost_price ? 'Rp ' . number_format($product->cost_price) : '-' }}</div>
                        <div class="col-md-6"><strong>Stok Saat Ini:</strong> {{ $product->stock }}</div>
                    </div>
                    <h5>Deskripsi:</h5>
                    <p>{{ $product->description ?? 'Tidak ada deskripsi.' }}</p>
                    <hr>
                    <h5>Gambar Produk:</h5>
                    <div class="d-flex flex-wrap gap-2">
                        @forelse ($product->images as $image)
                            <a href="{{ asset('storage/' . $image->image_path) }}" target="_blank">
                                <img src="{{ asset('storage/' . $image->image_path) }}" alt="Product Image" class="img-thumbnail" width="120" height="120" style="object-fit: cover;">
                            </a>
                        @empty
                            <p class="text-muted">Belum ada gambar untuk produk ini.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN - PENYESUAIAN STOK & RIWAYAT --}}
        <div class="col-lg-5">
            {{-- KARTU PENYESUAIAN STOK --}}
            @can('adjust-stock-products')
            <div class="card bg-white rounded-10 border border-white mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Penyesuaian Stok</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('products.adjustStock', $product->id) }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="quantity" class="form-label">Jumlah</label>
                                <input type="number" name="quantity" id="quantity" class="form-control" required min="1">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="type" class="form-label">Tipe</label>
                                <select name="type" id="type" class="form-select">
                                    <option value="in">Stok Masuk (In)</option>
                                    <option value="out">Stok Keluar (Out)</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="note" class="form-label">Catatan</label>
                            <input type="text" name="note" id="note" class="form-control" placeholder="Contoh: Stok opname, retur, dll." required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Simpan Penyesuaian</button>
                    </form>
                </div>
            </div>
            @endcan

            {{-- KARTU RIWAYAT PERGERAKAN STOK --}}
            <div class="card bg-white rounded-10 border border-white mb-4">
                <div class="card-header"><h5 class="mb-0">Riwayat Pergerakan Stok</h5></div>
                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-sm mb-0">
                            <tbody>
                                @forelse ($product->stockMovements()->latest()->get() as $movement)
                                    <tr class="border-bottom">
                                        <td>
                                            @if($movement->change_type == 'in')
                                                <i class="material-symbols-outlined text-success fs-16">arrow_upward</i>
                                                <strong class="text-success">+{{ $movement->quantity }}</strong>
                                            @else
                                                <i class="material-symbols-outlined text-danger fs-16">arrow_downward</i>
                                                <strong class="text-danger">-{{ $movement->quantity }}</strong>
                                            @endif
                                            <br>
                                            <small class="text-muted">{{ $movement->note }}</small>
                                        </td>
                                        <td class="text-end text-muted">
                                            <small>{{ $movement->created_at->format('d M Y, H:i') }}</small><br>
                                            <small>oleh {{ $movement->creator->name ?? 'Sistem' }}</small>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td class="text-center p-3 text-muted">Belum ada pergerakan stok.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Tambah Produk Baru')

@section('content')
<div class="main-content-container overflow-hidden">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
        <h3 class="mb-0">Tambah Produk Baru</h3>
        {{-- Breadcrumb --}}
    </div>

    <div class="card bg-white p-20 rounded-10 border border-white mb-4">
        @if ($errors->any())<div class="alert alert-danger"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea name="description" id="description" class="form-control" rows="5">{{ old('description') }}</textarea>
                    </div>
                </div>
                <div class="col-md-4">
                     <div class="mb-3">
                        <label for="category_id" class="form-label">Kategori</label>
                        <select name="category_id" id="category_id" class="form-select">
                            <option value="">Pilih Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                                @if($category->children)
                                    @foreach($category->children as $child)
                                        <option value="{{ $child->id }}" {{ old('category_id') == $child->id ? 'selected' : '' }}>
                                            &nbsp;&nbsp;&nbsp;-- {{ $child->name }}
                                        </option>
                                    @endforeach
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Harga Jual</label>
                        <input type="number" class="form-control" id="price" name="price" value="{{ old('price') }}" required>
                    </div>
                     <div class="mb-3">
                        <label for="cost_price" class="form-label">Harga Modal (Opsional)</label>
                        <input type="number" class="form-control" id="cost_price" name="cost_price" value="{{ old('cost_price') }}">
                    </div>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-4">
                    <label for="initial_stock" class="form-label">Stok Awal</label>
                    <input type="number" class="form-control" id="initial_stock" name="initial_stock" value="{{ old('initial_stock', 0) }}" required>
                </div>
                 <div class="col-md-4">
                    <label for="min_stock" class="form-label">Stok Minimum (Alert)</label>
                    <input type="number" class="form-control" id="min_stock" name="min_stock" value="{{ old('min_stock', 0) }}" required>
                </div>
                <div class="col-md-4">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="active" selected>Aktif</option>
                        <option value="inactive">Tidak Aktif</option>
                    </select>
                </div>
            </div>
            <hr>
            <div class="mb-3">
                <label for="images" class="form-label">Gambar Produk (Bisa lebih dari satu)</label>
                <input type="file" class="form-control" id="images" name="images[]" multiple>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">Simpan Produk</button>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
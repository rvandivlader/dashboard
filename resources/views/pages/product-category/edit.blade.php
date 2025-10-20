@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="main-content-container overflow-hidden">
    {{-- HEADER HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
        <h3 class="mb-0">Edit Kategori: {{ $category->name }}</h3>
        {{-- Breadcrumb --}}
    </div>

    <div class="card bg-white p-20 rounded-10 border border-white mb-4">
        @if ($errors->any())<div class="alert alert-danger"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

        <form action="{{ route('product-categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Nama Kategori</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $category->name) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="parent_id" class="form-label">Kategori Induk (Opsional)</label>
                    <select class="form-select" name="parent_id" id="parent_id">
                        <option value="">-- Tidak Ada Induk --</option>
                        @foreach($parentCategories as $parent)
                            <option value="{{ $parent->id }}" {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>
                                {{ $parent->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('product-categories.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Edit Proyek')

@section('content')
<div class="main-content-container overflow-hidden">
    {{-- Header Halaman --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
        <h3 class="mb-0">Edit Proyek: {{ $project->nama_produk }}</h3>
        {{-- Breadcrumb --}}
    </div>

    <div class="card bg-white p-20 rounded-10 border border-white mb-4">
        @if ($errors->any())
            <div class="alert alert-danger mx-3">
                <ul class="mb-0">@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
            </div>
        @endif
        
        <form action="{{ route('projects.update', $project->id) }}" method="POST" enctype="multipart/form-data" id="project-form">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-lg-8">
                    <div class="row">
                        <div class="col-lg-6 mb-20">
                            <label for="product_id" class="label fs-16 mb-2">Pilih Produk</label>
                            <select name="product_id" id="product_id" class="form-select" required>
                                <option value="">-- Pilih Produk --</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" data-price="{{ $product->price }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }} (Stok: {{ $product->stock }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-6 mb-20">
                            <label for="customer_name" class="label fs-16 mb-2">Nama Customer (Opsional)</label>
                            <input type="text" id="customer_name" name="customer_name" class="form-control" 
                                placeholder="Ketik nama customer baru atau yang sudah ada" 
                                value="{{ old('customer_name', $project->customer->name ?? '') }}">
                        </div>
                        <div class="col-lg-6 mb-20"><label class="label fs-16 mb-2">Sales</label><input type="number" name="harga_jual_costumer" class="form-control" value="{{ old('harga_jual_costumer', $project->harga_jual_costumer) }}" required></div>
                        <div class="col-lg-6 mb-20"><label class="label fs-16 mb-2">Tanggal Mulai</label><input type="date" name="start_date" class="form-control" value="{{ old('start_date', $project->start_date) }}" required></div>
                        <div class="col-lg-6 mb-20"><label class="label fs-16 mb-2">Tanggal Selesai</label><input type="date" name="end_date" class="form-control" value="{{ old('end_date', $project->end_date) }}" required></div>
                        <div class="col-lg-6 mb-20"><label class="label fs-16 mb-2">Prioritas</label><select name="priority_status" class="form-select"><option value="">Pilih Prioritas</option><option value="High" {{ old('priority_status', $project->priority_status) == 'High' ? 'selected' : '' }}>High</option><option value="Medium" {{ old('priority_status', $project->priority_status) == 'Medium' ? 'selected' : '' }}>Medium</option><option value="Low" {{ old('priority_status', $project->priority_status) == 'Low' ? 'selected' : '' }}>Low</option></select></div>
                        <div class="col-lg-6 mb-20"><label class="label fs-16 mb-2">Kategori</label><input type="text" name="categories" class="form-control" value="{{ old('categories', $project->categories) }}"></div>
                        
                        {{-- EDITOR QUILL --}}
                        <div class="col-lg-12">
                            <div class="form-group mb-20">
                                <label class="label fs-16">Deskripsi</label>
                                <input type="hidden" name="description" id="description-input">
                                <div class="bg-transparent rounded-10">
                                    <div id="toolbar-container" class="rounded-top-3 bg-transparent"><span class="ql-formats"><select class="ql-font"></select><select class="ql-size"></select></span><span class="ql-formats"><button class="ql-bold"></button><button class="ql-italic"></button><button class="ql-underline"></button><button class="ql-strike"></button></span><span class="ql-formats"><button class="ql-blockquote"></button><button class="ql-code-block"></button></span><span class="ql-formats"><button class="ql-list" value="ordered"></button><button class="ql-list" value="bullet"></button><button class="ql-indent" value="-1"></button><button class="ql-indent" value="+1"></button></span><span class="ql-formats"><button class="ql-link"></button><button class="ql-image"></button><button class="ql-video"></button></span></div>
                                    <div id="editor-container" style="height: 163px; border-color: #D5D9E2;" class="rounded-bottom-3">{!! old('description', $project->description) !!}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="form-group mb-4 only-file-upload"><label class="label fs-16 text-secondary">Ganti Gambar Pratinjau</label><div class="form-control h-100 text-center position-relative p-4 p-lg-5"><div class="product-upload"><label class="file-upload mb-0"><i class="ri-folder-image-line bg-primary bg-opacity-10 p-2 rounded-1 text-primary"></i><span class="d-block text-body fs-14" data-upload-text>Drag and drop atau <span class="text-primary text-decoration-underline">Pilih File</span></span></label><label class="position-absolute top-0 bottom-0 start-0 end-0 cursor"><input class="form__file bottom-0" type="file" name="preview_image" accept="image/*"></label></div></div>@if($project->preview_image)<div class="mt-2"><small>Gambar saat ini:</small><img src="{{ asset('storage/' . $project->preview_image) }}" alt="Preview" class="img-thumbnail mt-1" width="150"></div>@endif</div>
                    <div class="form-group mb-4 only-file-upload"><label class="label fs-16 text-secondary">Ganti Lampiran</label><div class="form-control h-100 text-center position-relative p-4 p-lg-5"><div class="product-upload"><label class="file-upload mb-0"><i class="ri-folder-image-line bg-primary bg-opacity-10 p-2 rounded-1 text-primary"></i><span class="d-block text-body fs-14" data-upload-text>Drag and drop atau <span class="text-primary text-decoration-underline">Pilih File</span></span></label><label class="position-absolute top-0 bottom-0 start-0 end-0 cursor"><input class="form__file bottom-0" type="file" name="attached_files[]" multiple></label></div></div>@if($project->attached_files && count(json_decode($project->attached_files)) > 0)<div class="mt-2"><small>Lampiran saat ini:</small><ul class="list-unstyled">@foreach (json_decode($project->attached_files) as $file)<li><a href="{{ asset('storage/' . $file) }}" target="_blank">{{ basename($file) }}</a></li>@endforeach</ul></div>@endif</div>
                </div>

                <div class="col-lg-12"><div class="d-flex gap-2"><button type="submit" class="btn btn-primary text-white">Simpan Perubahan</button><a href="{{ route('projects.index') }}" class="btn btn-outline-danger">Batal</a></div></div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var quill = new Quill('#editor-container', { modules: { toolbar: '#toolbar-container' }, theme: 'snow' });
    var form = document.getElementById('project-form');
    var descriptionInput = document.getElementById('description-input');
    form.addEventListener('submit', function(event) {
        descriptionInput.value = quill.root.innerHTML;
    });

    document.querySelectorAll('input[type="file"]').forEach(input => {
        input.addEventListener('change', function(e) {
            const uploadText = this.closest('.product-upload').querySelector('[data-upload-text]');
            if (e.target.files.length > 0) {
                uploadText.textContent = e.target.multiple ? `${e.target.files.length} file dipilih` : e.target.files[0].name;
            } else {
                uploadText.innerHTML = `Drag and drop atau <span class="text-primary text-decoration-underline">Pilih File</span>`;
            }
        });
    });
});
</script>
@endpush
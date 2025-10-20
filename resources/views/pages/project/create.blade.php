@extends('layouts.app')

@section('title', 'Tambah Proyek Baru')

@section('content')
<div class="main-content-container overflow-hidden">
    {{-- HEADER HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
        <h3 class="mb-0">Tambah Proyek Baru</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb align-items-center mb-0 lh-1">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('projects.index') }}" class="text-decoration-none">Manajemen Proyek</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tambah Proyek</li>
            </ol>
        </nav>
    </div>

    <div class="card bg-white p-20 rounded-10 border border-white mb-4">
        @if ($errors->any())
            <div class="alert alert-danger mx-3">
                <ul class="mb-0">@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
            </div>
        @endif

        <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data" id="project-form">
            @csrf
            <div class="row">
                {{-- Kolom Kiri untuk Input Utama --}}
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
                            <label for="customer_name" class="label fs-16 mb-2">Nama Customer</label>
                            <input type="text" id="customer_name" name="customer_name" class="form-control" placeholder="Ketik nama customer..." value="{{ old('customer_name') }}">
                        </div>
                        <div class="col-lg-6 mb-20">
                            <label for="harga_jual_costumer" class="label fs-16 mb-2">Harga Jual (Sales)</label>
                            <input type="number" id="harga_jual_costumer" name="harga_jual_costumer" class="form-control" placeholder="Otomatis terisi setelah memilih produk" value="{{ old('harga_jual_costumer') }}" required>
                        </div>
                        <div class="col-lg-6 mb-20">
                            <label for="start_date" class="label fs-16 mb-2">Tanggal Mulai</label>
                            <input type="date" id="start_date" name="start_date" class="form-control" value="{{ old('start_date') }}" required>
                        </div>
                        <div class="col-lg-6 mb-20">
                            <label for="end_date" class="label fs-16 mb-2">Tanggal Selesai</label>
                            <input type="date" id="end_date" name="end_date" class="form-control" value="{{ old('end_date') }}" required>
                        </div>
                        <div class="col-lg-6 mb-20">
                            <label for="priority_status" class="label fs-16 mb-2">Prioritas</label>
                            <select name="priority_status" id="priority_status" class="form-select">
                                <option value="">Pilih Prioritas</option>
                                <option value="High" {{ old('priority_status') == 'High' ? 'selected' : '' }}>High</option>
                                <option value="Medium" {{ old('priority_status') == 'Medium' ? 'selected' : '' }}>Medium</option>
                                <option value="Low" {{ old('priority_status') == 'Low' ? 'selected' : '' }}>Low</option>
                            </select>
                        </div>
                        <div class="col-lg-12 mb-20">
                            <label for="categories" class="label fs-16 mb-2">Kategori/Label Proyek</label>
                            <input type="text" id="categories" name="categories" class="form-control" placeholder="Contoh: Desain Web, Aplikasi Mobile" value="{{ old('categories') }}">
                        </div>
                        
                        {{-- EDITOR QUILL --}}
                        <div class="col-lg-12">
                            <div class="form-group mb-20">
                                <label class="label fs-16">Deskripsi</label>
                                <input type="hidden" name="description" id="description-input" value="{{ old('description') }}">
                                <div class="bg-transparent rounded-10">
                                    <div id="toolbar-container" class="rounded-top-3 bg-transparent"><span class="ql-formats"><select class="ql-font"></select><select class="ql-size"></select></span><span class="ql-formats"><button class="ql-bold"></button><button class="ql-italic"></button><button class="ql-underline"></button><button class="ql-strike"></button></span><span class="ql-formats"><button class="ql-blockquote"></button><button class="ql-code-block"></button></span><span class="ql-formats"><button class="ql-list" value="ordered"></button><button class="ql-list" value="bullet"></button><button class="ql-indent" value="-1"></button><button class="ql-indent" value="+1"></button></span><span class="ql-formats"><button class="ql-link"></button><button class="ql-image"></button><button class="ql-video"></button></span></div>
                                    <div id="editor-container" style="height: 163px; border-color: #D5D9E2;" class="rounded-bottom-3">{!! old('description') !!}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan untuk Upload File --}}
                <div class="col-lg-4">
                    <div class="form-group mb-4 only-file-upload">
                        <label class="label fs-16 text-secondary">Gambar Pratinjau Proyek</label>
                        <div class="form-control h-100 text-center position-relative p-4 p-lg-5" data-upload-area>
                            <div class="product-upload"><label class="file-upload mb-0"><i class="ri-folder-image-line bg-primary bg-opacity-10 p-2 rounded-1 text-primary"></i><span class="d-block text-body fs-14" data-upload-text>Drag and drop atau <span class="text-primary text-decoration-underline">Pilih File</span></span></label><label class="position-absolute top-0 bottom-0 start-0 end-0 cursor"><input class="form__file bottom-0" type="file" name="preview_image" accept="image/*"></label></div>
                        </div>
                    </div>
                    <div class="form-group mb-4 only-file-upload">
                        <label class="label fs-16 text-secondary">Lampiran File</label>
                        <div class="form-control h-100 text-center position-relative p-4 p-lg-5" data-upload-area>
                            <div class="product-upload"><label class="file-upload mb-0"><i class="ri-folder-image-line bg-primary bg-opacity-10 p-2 rounded-1 text-primary"></i><span class="d-block text-body fs-14" data-upload-text>Drag and drop atau <span class="text-primary text-decoration-underline">Pilih File</span></span></label><label class="position-absolute top-0 bottom-0 start-0 end-0 cursor"><input class="form__file bottom-0" type="file" name="attached_files[]" multiple></label></div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-12"><div class="d-flex gap-2"><button type="submit" class="btn btn-primary text-white">Tambah Proyek</button><a href="{{ route('projects.index') }}" class="btn btn-outline-danger">Batal</a></div></div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Inisialisasi Quill Editor
    var quill = new Quill('#editor-container', { modules: { toolbar: '#toolbar-container' }, theme: 'snow' });
    var form = document.getElementById('project-form');
    var descriptionInput = document.getElementById('description-input');
    form.addEventListener('submit', function(event) {
        descriptionInput.value = quill.root.innerHTML;
    });

    // 2. Logika untuk mengisi harga otomatis
    const productDropdown = document.getElementById('product_id');
    const priceInput = document.getElementById('harga_jual_costumer');

    productDropdown.addEventListener('change', function() {
        // Ambil opsi yang sedang dipilih
        const selectedOption = this.options[this.selectedIndex];
        
        // Ambil nilai dari atribut 'data-price'
        const price = selectedOption.getAttribute('data-price');

        // Jika ada harga, isi input. Jika tidak, kosongkan.
        if (price) {
            priceInput.value = parseFloat(price).toFixed(0); // Hapus desimal .00
        } else {
            priceInput.value = '';
        }
    });

    // 3. Logika Drag and Drop Upload File (Lengkap)
    document.querySelectorAll('[data-upload-area]').forEach(uploadArea => {
        const input = uploadArea.querySelector('input[type="file"]');
        const uploadText = uploadArea.querySelector('[data-upload-text]');
        const defaultText = uploadText.innerHTML;

        // Saat file dipilih via klik
        input.addEventListener('change', () => {
            if (input.files.length > 0) {
                uploadText.textContent = input.multiple ? `${input.files.length} file dipilih` : input.files[0].name;
            } else {
                uploadText.innerHTML = defaultText;
            }
        });

        // Event saat file diseret ke area
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('is-dragover');
        });

        // Event saat file meninggalkan area
        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('is-dragover');
        });

        // Event saat file dilepaskan di area
        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('is-dragover');
            input.files = e.dataTransfer.files;
            input.dispatchEvent(new Event('change'));
        });
    });
});
</script>
@endpush
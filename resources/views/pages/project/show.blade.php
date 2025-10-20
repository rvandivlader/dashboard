@extends('layouts.app')

@section('title', 'Detail Proyek')

@section('content')
<div class="main-content-container overflow-hidden">
    {{-- HEADER HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h3 class="mb-0">Detail Proyek</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb align-items-center mb-0 lh-1">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('projects.index') }}" class="text-decoration-none">Manajemen Proyek</a></li>
                <li class="breadcrumb-item active" aria-current="page">Detail Proyek</li>
            </ol>
        </nav>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        {{-- KOLOM KIRI --}}
        <div class="col-xxl-8">
            {{-- KARTU DETAIL UTAMA --}}
            <div class="card bg-white rounded-10 border border-white p-3 mb-3">
                <h3 class="mb-3">{{ $project->product->name ?? 'Produk Dihapus' }}</h3>
                <div class="card gradient-bg rounded-10 border border-white p-3 mb-3">
                    <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center mb-3">
                        {{-- Klien --}}
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0"><i class="material-symbols-outlined text-white text-center rounded-circle fs-26" style="width: 50px; height: 50px; line-height: 50px; background-color: #857af8;">person</i></div>
                            <div class="flex-grow-1 ms-3">
                                <h3 class="text-white mb-1">Customer</h3>
                                <span class="fs-16 text-white">{{ $project->customer->name ?? 'N/A' }}</span>
                            </div>
                        </div>
                        {{-- Harga --}}
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0"><i class="material-symbols-outlined text-white text-center rounded-circle fs-26" style="width: 50px; height: 50px; line-height: 50px; background-color: #857af8;">attach_money</i></div>
                            <div class="flex-grow-1 ms-3">
                                <h3 class="text-white mb-1">Harga</h3>
                                <span class="fs-16 text-white">Rp {{ number_format($project->harga_jual_costumer) }}</span>
                            </div>
                        </div>
                        {{-- Durasi --}}
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0"><i class="material-symbols-outlined text-white text-center rounded-circle fs-26" style="width: 50px; height: 50px; line-height: 50px; background-color: #857af8;">schedule</i></div>
                            <div class="flex-grow-1 ms-3">
                                <h3 class="text-white mb-1">Durasi</h3>
                                <span class="fs-16 text-white">{{ $project->duration_in_days }} Hari</span>
                            </div>
                        </div>
                    </div>
                    {{-- Progress Bar --}}
                    <div class="progress rounded-0 mb-2" role="progressbar" style="height: 10px; background-color: #594dc3">
                        <div class="progress-bar bg-info rounded-0" style="width: {{ $project->progress }}%; height: 10px;"></div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fs-16 text-white">Progress</span>
                        <span class="fs-16 text-white">{{ $project->progress }}%</span>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
                    <span class="fs-16">Proyek Dimulai: {{ \Carbon\Carbon::parse($project->start_date)->format('d F Y') }}</span>
                    <span class="fs-16">Proyek Deadline: {{ \Carbon\Carbon::parse($project->end_date)->format('d F Y') }}</span>
                </div>
                <h3 class="fw-normal mb-2">Detail Proyek:</h3>
                <div class="lh-1-8 fs-16 quill-content">{!! $project->description !!}</div>
            </div>

            {{-- KARTU DISKUSI (STATIS DARI TEMPLATE) --}}
            <div class="card bg-white rounded-10 border border-white mb-3">
                <div class="p-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-1 mb-3">
                        <h3>Diskusi Proyek</h3>
                    </div>
                </div>
                <div class="chat-body scroll-bar" style="max-height: 402px; padding: 0 !important;">
                    <div class="p-3">
                        <ul class="p-0 mb-0 list-unstyled chat-reverse">
                            <li class="mb-3 ps-0">
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <img src="{{ asset('assets/images/user12.jpg') }}" class="rounded-circle" style="width: 35px; height: 35px;" alt="user">
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <div>
                                            <p class="lh-1-8 bg-light fs-15 d-inline-block" style="padding: 10px 15px; border-radius: 0 10px 10px 10px; margin-bottom: 6px;">
                                                Ini adalah contoh diskusi proyek.
                                            </p>
                                        </div>
                                        <span class="fs-13 d-block">09:31 AM</span>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="p-3 pt-0">
                    <form class="position-relative z-1">
                        <div class="form-floating">
                            <input type="text" class="form-control bg-light border-light" style="height: 42px; min-height: 42px; padding: 10px 15px;" placeholder="Tulis pesan....">
                            <label style="height: 42px; min-height: 42px; padding: 7px 15px;">Tulis pesan....</label>
                        </div>
                        <button class="border-0 btn btn-primary p-0 position-absolute top-0 end-0" style="width: 42px; height: 42px;">
                            <i class="material-symbols-outlined text-white" style="line-height: 42px;">send</i>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN --}}
        <div class="col-xxl-4">
            {{-- KARTU PEMBUAT PROYEK (PENGGANTI TEAM MEMBERS) --}}
            <div class="card bg-white rounded-10 border border-white mb-3">
                <div class="p-3">
                    <h3>Dibuat Oleh</h3>
                </div>
                <div class="default-table-area">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <tbody>
                                <tr>
                                    <td class="border-0">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <img src="{{ asset('assets/images/admin.png') }}" class="rounded-circle" style="width: 45px; height: 45px;" alt="user">
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h3 class="fw-medium fs-16">{{ $project->user->name }}</h3>
                                                <span class="fs-14 text-body fw-normal">{{ $project->user->getRoleNames()->first() }}</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- KARTU GAMBAR PRATINJAU (PENGGANTI PROJECTS ROADMAP) --}}
            <div class="card bg-white rounded-10 border border-white p-3 mb-3">
                <h3 class="mb-3">Gambar Pratinjau</h3>
                @if($project->preview_image)
                    <img src="{{ asset('storage/' . $project->preview_image) }}" class="img-fluid rounded-3" alt="Gambar Pratinjau Proyek">
                @else
                    <p class="text-muted mb-0">Tidak ada gambar pratinjau untuk proyek ini.</p>
                @endif
            </div>

            {{-- KARTU LAMPIRAN (DENGAN FITUR UPLOAD) --}}
            <div class="card bg-white rounded-10 border border-white p-20 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="mb-0">Lampiran File</h3>
                    <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#uploadAttachmentForm" aria-expanded="false" aria-controls="uploadAttachmentForm">
                        + Tambah
                    </button>
                </div>
                
                {{-- Form Upload yang bisa disembunyikan --}}
                <div class="collapse" id="uploadAttachmentForm">
                    <form action="{{ route('projects.attachments.store', $project) }}" method="POST" enctype="multipart/form-data" class="mb-3">
                        @csrf
                        <div class="mb-2">
                            <input type="file" name="attached_files[]" class="form-control" multiple required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm w-100">Unggah Lampiran</button>
                    </form>
                </div>

                {{-- Daftar Lampiran yang Sudah Ada --}}
                @if($project->attached_files && count(json_decode($project->attached_files)) > 0)
                    <div class="list-group">
                        @foreach (json_decode($project->attached_files) as $file)
                        <a href="{{ asset('storage/' . $file) }}" target="_blank" class="list-group-item list-group-item-action d-flex align-items-center">
                            <i class="ri-download-2-line me-2"></i> {{ basename($file) }}
                        </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted mb-0">Tidak ada lampiran.</p>
                @endif
            </div>

            {{-- === KARTU PROGRESS KESELURUHAN (BAGIAN BARU) === --}}
            <div class="card bg-white rounded-10 border border-white p-3 mb-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
                    <h3>Progress Proyek Aktif</h3>
                    {{-- Dropdown filter ini masih statis, bisa diaktifkan di kemudian hari --}}
                    <div class="dropdown select-dropdown without-border">
                        <button class="dropdown-toggle bg-transparent text-secondary fs-15" data-bs-toggle="dropdown" aria-expanded="false">
                            Semua
                        </button>
                    </div>
                </div>
                <div class="text-center">
                    <div id="projects_progress_chart" style="margin-bottom: 18px;"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- BARIS TO-DO LIST (FULL WIDTH) --}}
    <div class="row">
        <div class="col-lg-12">
            <div class="card bg-white rounded-10 border border-white mb-3">
                <div class="p-3">
                    <h3 class="mb-3">Daftar Tugas (To-Do List)</h3>
                    <form action="{{ route('tasks.store', $project) }}" method="POST" class="mb-3">
                        @csrf
                        <div class="input-group">
                            <input type="text" name="name" class="form-control" placeholder="Tulis tugas baru..." required>
                            <button class="btn btn-primary" type="submit">Tambah Tugas</button>
                        </div>
                    </form>
                    <ul class="list-group list-group-flush">
                        @forelse ($project->tasks()->latest()->get() as $task)
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                <div class="d-flex align-items-center">
                                    <form action="{{ route('tasks.update', $task) }}" method="POST" class="me-3">
                                        @csrf @method('PATCH')
                                        <input type="checkbox" name="is_completed" class="form-check-input" {{ $task->is_completed ? 'checked' : '' }} onchange="this.form.submit()">
                                    </form>
                                    <span class="{{ $task->is_completed ? 'text-decoration-line-through text-muted' : '' }}">{{ $task->name }}</span>
                                </div>
                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Hapus tugas ini?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger p-0 px-1 border-0" data-bs-toggle="tooltip" title="Hapus Tugas">
                                        <i class="material-symbols-outlined fs-16">delete</i>
                                    </button>
                                </form>
                            </li>
                        @empty
                            <li class="list-group-item text-muted px-0 py-2">Belum ada tugas untuk proyek ini.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .quill-content p { margin-bottom: 1rem; }
    .quill-content ul, .quill-content ol { padding-left: 1.5rem; }
    
    /* Perbaikan jarak dan tata letak */
    .card { margin-bottom: 1rem !important; }
    .mb-20 { margin-bottom: 1rem !important; }
    .mb-12 { margin-bottom: 0.75rem !important; }
    .p-20 { padding: 1rem !important; }
    
    /* Perbaikan untuk elemen dalam kartu */
    .d-flex .ms-10 { margin-left: 0.75rem !important; }
    .d-flex .ms-12 { margin-left: 0.75rem !important; }
    
    /* Perbaikan untuk list group item */
    .list-group-item { padding: 0.5rem 0; }
</style>
@endpush
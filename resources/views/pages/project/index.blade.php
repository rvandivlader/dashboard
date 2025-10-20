@extends('layouts.app')

@section('title', 'Daftar Proyek')

@section('content')
<div class="main-content-container overflow-hidden">
    {{-- Header Halaman --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
        <h3 class="mb-0">Daftar Proyek</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb align-items-center mb-0 lh-1">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}" class="d-flex align-items-center text-decoration-none">
                        <i class="ri-home-8-line fs-15 text-primary me-1"></i>
                        <span class="text-body fs-14 hover">Dashboard</span>
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    <span class="text-secondary">Manajemen Proyek</span>
                </li>
            </ol>
        </nav>
    </div>

    {{-- Notifikasi Sukses atau Error --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card bg-white rounded-10 border border-white mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-20">
            <h3>Semua Proyek</h3>
            @can('create-projects')
                <a href="{{ route('projects.create') }}" class="btn btn-primary text-white fs-16">+ Tambah Proyek Baru</a>
            @endcan
        </div>
        
        <div class="default-table-area mx-minus-1">
            <div class="table-responsive">
                <table class="table align-middle w-100">
                    <thead>
                        <tr>
                            <th scope="col" class="fw-medium">ID</th>
                            <th scope="col" class="fw-medium">Nama Produk</th>
                            <th scope="col" class="fw-medium">Tanggal Mulai</th>
                            <th scope="col" class="fw-medium">Tanggal Selesai</th>
                            <th scope="col" class="fw-medium">Dibuat Oleh</th>
                            <th scope="col" class="fw-medium">Sales</th>
                            <th scope="col" class="fw-medium">Customer</th>
                            <th scope="col" class="fw-medium">Progress</th>
                            <th scope="col" class="fw-medium">Status</th>
                            <th scope="col" class="fw-medium text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($projects as $project)
                        <tr>
                            <td class="text-body">#{{ $project->id }}</td>
                            <td class="text-body">{{ $project->product->name ?? 'Produk Dihapus' }}</td>
                            <td class="text-body">{{ \Carbon\Carbon::parse($project->start_date)->format('d M, Y') }}</td>
                            <td class="text-body">{{ \Carbon\Carbon::parse($project->end_date)->format('d M, Y') }}</td>
                            <td class="text-secondary">
                                <div class="d-flex align-items-center">
                                    <img src="{{ asset('assets/images/user1.jpg') }}" class="rounded-circle me-2" style="width: 30px; height: 30px;" alt="user">
                                    {{ $project->user->name ?? 'N/A' }}
                                </div>
                            </td>
                            <td class="text-body">Rp {{ number_format($project->harga_jual_costumer, 0, ',', '.') }}</td>
                            <td class="text-body">{{ $project->customer->name ?? '-' }}</td>
                            <td>
                                <div class="d-flex align-items-center" style="width: 130px;">
                                    <div class="flex-shrink-0">
                                        <span class="fs-14 text-body text-start d-block">{{ $project->progress }}%</span>
                                    </div>
                                    <div class="flex-grow-1 ms-12">
                                        <div class="progress bg-light rounded-0" role="progressbar" style="height: 5px;">
                                            <div class="progress-bar bg-success rounded-0" style="width: {{ $project->progress }}%; height: 5px;"></div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @php
                                    $statusClass = '';
                                    switch ($project->status) {
                                        case 'In Progress': $statusClass = 'text-warning bg-warning'; break;
                                        case 'Completed': $statusClass = 'text-primary bg-primary'; break;
                                        case 'Pending': $statusClass = 'text-success bg-success'; break;
                                        case 'Not Started': $statusClass = 'text-danger bg-danger'; break;
                                        default: $statusClass = 'text-secondary bg-secondary'; break;
                                    }
                                @endphp
                                <span class="{{ $statusClass }} bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">{{ $project->status }}</span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-end" style="gap: 12px;">
                                    @can('view-projects')
                                        <a href="{{ route('projects.show', $project->id) }}" class="bg-transparent p-0 border-0" data-bs-toggle="tooltip" title="Lihat">
                                            <i class="material-symbols-outlined fs-16 fw-normal text-primary">visibility</i>
                                        </a>
                                    @endcan
                                    @can('edit-projects')
                                        <a href="{{ route('projects.edit', $project->id) }}" class="bg-transparent p-0 border-0" data-bs-toggle="tooltip" title="Edit">
                                            <i class="material-symbols-outlined fs-16 fw-normal text-success">edit</i>
                                        </a>
                                    @endcan
                                    @can('delete-projects')
                                        <form action="{{ route('projects.destroy', $project->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus proyek ini?');">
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
                        <tr>
                            <td colspan="9" class="text-center text-body py-4">
                                Belum ada data proyek. Silakan <a href="{{ route('projects.create') }}">tambah proyek baru</a>.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Link Pagination --}}
            <div class="d-flex justify-content-end p-20">
                {{ $projects->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
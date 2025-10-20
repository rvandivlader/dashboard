@extends('layouts.app')

@section('title', 'Daftar Pengguna')

@section('content')
<div class="main-content-container overflow-hidden">
    {{-- Header Halaman --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
        <h3 class="mb-0">Manajemen Pengguna</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb align-items-center mb-0 lh-1">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}" class="d-flex align-items-center text-decoration-none">
                        <i class="ri-home-8-line fs-15 text-primary me-1"></i>
                        <span class="text-body fs-14 hover">Dashboard</span>
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    <span class="text-secondary">Daftar Pengguna</span>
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
            {{-- [IMPROVEMENT] Form pencarian dibuat fungsional --}}
            <form action="{{ route('users.index') }}" method="GET" class="table-src-form position-relative m-0">
                <input type="text" name="search" class="form-control w-350" placeholder="Cari berdasarkan nama atau email..." value="{{ request('search') }}">
                <button type="submit" class="src-btn position-absolute top-50 start-0 translate-middle-y bg-transparent p-0 border-0">
                    <span class="material-symbols-outlined">search</span>
                </button>
            </form>
            
            {{-- [SECURITY] Tombol "Tambah Pengguna" hanya muncul jika user memiliki izin --}}
            @can('user-create')
                <a href="{{ route('users.create') }}" class="btn btn-primary text-white">+ Tambah Pengguna Baru</a>
            @endcan
        </div>
        
        <div class="default-table-area mx-minus-1">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th scope="col" class="fw-medium">ID</th>
                            <th scope="col" class="fw-medium">Nama</th>
                            <th scope="col" class="fw-medium">Email</th>
                            <th scope="col" class="fw-medium">Peran (Role)</th>
                            <th scope="col" class="fw-medium">Tanggal Bergabung</th>
                            <th scope="col" class="fw-medium text-end" style="min-width: 100px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                        <tr>
                            <td class="text-body">#{{ $user->id }}</td> 
                            <td>{{ $user->name }}</td> 
                            <td class="text-body">{{ $user->email }}</td> 
                            <td class="text-secondary">
                                {{-- [IMPROVEMENT] Menampilkan semua role yang dimiliki user --}}
                                @forelse ($user->getRoleNames() as $role)
                                    <span class="badge bg-primary">{{ $role }}</span>
                                @empty
                                    <span class="badge bg-secondary">Tidak ada peran</span>
                                @endforelse
                            </td>
                            <td class="text-body">{{ $user->created_at->format('d M, Y') }}</td>
                            <td>
                                <div class="d-flex justify-content-end" style="gap: 12px;">
                                    {{-- [SECURITY] Aksi hanya muncul jika user memiliki izin --}}
                                    @can('user-view')
                                        <a href="{{ route('users.show', $user->id) }}" class="bg-transparent p-0 border-0" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Lihat">
                                            <i class="material-symbols-outlined fs-16 fw-normal text-primary">visibility</i>
                                        </a>
                                    @endcan
                                    
                                    @can('user-edit')
                                        <a href="{{ route('users.edit', $user->id) }}" class="bg-transparent p-0 border-0" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit">
                                            <i class="material-symbols-outlined fs-16 fw-normal text-success">edit</i>
                                        </a>
                                    @endcan
                                    
                                    {{-- [SECURITY & BUSINESS RULE] Tombol hapus hanya muncul jika diizinkan DAN bukan user itu sendiri atau Super Admin (ID 1) --}}
                                    @can('user-delete')
                                        @if (auth()->user()->id !== $user->id && $user->id !== 1)
                                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-transparent p-0 border-0" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Hapus">
                                                    <i class="material-symbols-outlined fs-16 fw-normal text-danger">delete</i>
                                                </button>
                                            </form>
                                        @endif
                                    @endcan
                                </div>
                            </td> 
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-body py-4">
                                @if (request('search'))
                                    Pengguna dengan kata kunci "{{ request('search') }}" tidak ditemukan.
                                @else
                                    Tidak ada data pengguna.
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- [IMPROVEMENT] Menambahkan link pagination --}}
            <div class="d-flex justify-content-end p-20">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
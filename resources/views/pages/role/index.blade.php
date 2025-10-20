@extends('layouts.app')

@section('title', 'Manajemen Peran')

@section('content')
<div class="main-content-container overflow-hidden">
    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
        <h3 class="mb-0">Manajemen Peran (Roles)</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb align-items-center mb-0 lh-1">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Daftar Peran</li>
            </ol>
        </nav>
    </div>

    {{-- Session Notifications --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card bg-white rounded-10 border border-white mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-20">
            <form action="{{ route('roles.index') }}" method="GET" class="table-src-form position-relative m-0">
                <input type="text" name="search" class="form-control w-350" placeholder="Cari berdasarkan nama peran..." value="{{ request('search') }}">
                <button type="submit" class="src-btn position-absolute top-50 start-0 translate-middle-y bg-transparent p-0 border-0">
                    <span class="material-symbols-outlined">search</span>
                </button>
            </form>
            @can('create-roles')
                <a href="{{ route('roles.create') }}" class="btn btn-primary text-white">+ Tambah Peran Baru</a>
            @endcan
        </div>
        
        <div class="default-table-area mx-minus-1">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th scope="col" class="fw-medium">ID</th>
                            <th scope="col" class="fw-medium">Nama Peran</th>
                            <th scope="col" class="fw-medium">Tanggal Dibuat</th>
                            <th scope="col" class="fw-medium text-end" style="min-width: 100px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($roles as $role)
                        <tr>
                            <td>#{{ $role->id }}</td>
                            <td>{{ $role->name }}</td>
                            <td>{{ $role->created_at->format('d M, Y') }}</td>
                            <td>
                                <div class="d-flex justify-content-end" style="gap: 12px;">
                                    @can('edit-roles')
                                        <a href="{{ route('roles.edit', $role->id) }}" data-bs-toggle="tooltip" title="Edit">
                                            <i class="material-symbols-outlined fs-16 fw-normal text-success">edit</i>
                                        </a>
                                    @endcan
                                    @can('delete-roles')
                                        @if ($role->name !== 'Super Admin')
                                            <form action="{{ route('roles.destroy', $role->id) }}" method="POST" onsubmit="return confirm('Anda yakin ingin menghapus peran ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-transparent p-0 border-0" data-bs-toggle="tooltip" title="Hapus">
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
                            <td colspan="4" class="text-center py-4">Tidak ada data peran.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-end p-20">
                {{ $roles->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
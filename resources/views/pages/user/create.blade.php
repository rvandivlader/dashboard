@extends('layouts.app')

@section('title', 'Tambah Pengguna Baru')

@section('content')
<div class="main-content-container overflow-hidden">
    {{-- Header Halaman --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
        <h3 class="mb-0">Tambah Pengguna Baru</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb align-items-center mb-0 lh-1">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}" class="d-flex align-items-center text-decoration-none">
                        <i class="ri-home-8-line fs-15 text-primary me-1"></i>
                        <span class="text-body fs-14 hover">Dashboard</span>
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('users.index') }}" class="text-decoration-none">Manajemen Pengguna</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    <span class="text-secondary">Tambah Pengguna</span>
                </li>
            </ol>
        </nav>
    </div>

    <div class="card bg-white rounded-10 border border-white mb-4">
        {{-- Menampilkan pesan error validasi --}}
        @if ($errors->any())
            <div class="alert alert-danger mx-4 mt-4">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            <div class="card-body">
                <div class="row">
                    {{-- Detail Pengguna --}}
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" name="name" placeholder="Masukkan Nama Lengkap" value="{{ old('name') }}" required>
                        </div>	
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" placeholder="Masukkan Alamat Email" value="{{ old('email') }}" required>
                        </div>	
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" placeholder="Masukkan Password" required>
                        </div>	
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" class="form-control" name="password_confirmation" placeholder="Konfirmasi Password" required>
                        </div>	
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Peran (Roles)</label>
                            {{-- Menggunakan select2 akan lebih baik untuk multi-select --}}
                            <select class="form-select" name="roles[]" multiple required>
                                @foreach($roles as $role)
                                    {{-- Cek jika role dipilih di input sebelumnya (saat validasi gagal) --}}
                                    <option value="{{ $role->name }}" {{ in_array($role->name, old('roles', [])) ? 'selected' : '' }}>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>	
                    </div>

                    <hr class="my-4">
                    
                    {{-- Tabel Izin Tambahan --}}
                    <div class="col-md-12">
                        <h5 class="mb-3">Izin Tambahan (Direct Permissions)</h5>
                        <p class="text-muted">Izin ini diberikan secara langsung ke pengguna, di luar dari izin yang didapat dari perannya.</p>
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Modul</th>
                                        <th>Lihat (View)</th>
                                        <th>Tambah (Create)</th>
                                        <th>Ubah (Edit)</th>
                                        <th>Hapus (Delete)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($permissions as $key => $permissionGroup)
                                    <tr>
                                        <td><strong>{{ ucfirst($key) }}</strong></td>
                                        @foreach (['view', 'create', 'edit', 'delete'] as $action)
                                            <td>
                                                @if (isset($permissionGroup[$action]))
                                                    @php $permission = $permissionGroup[$action]; @endphp
                                                    <div class="form-check form-check-md">
                                                        <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission->name }}" id="perm_{{ $permission->id }}"
                                                        {{ in_array($permission->name, old('permissions', [])) ? 'checked' : '' }}>
                                                    </div>
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer text-end">
                <a href="{{ route('users.index') }}" class="btn btn-white border me-2">Batal</a>
                <button type="submit" class="btn btn-primary">Tambah Pengguna</button>
            </div>
        </form>
    </div>
</div>
@endsection
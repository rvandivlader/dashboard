@extends('layouts.app')

@section('title', 'Edit Peran')

@section('content')
<div class="main-content-container overflow-hidden">
    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
        <h3 class="mb-0">Edit Peran: {{ $role->name }}</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb align-items-center mb-0 lh-1">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('roles.index') }}" class="text-decoration-none">Manajemen Peran</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Peran</li>
            </ol>
        </nav>
    </div>

    <div class="card bg-white rounded-10 border border-white mb-4">
        @if ($errors->any())
            <div class="alert alert-danger mx-4 mt-4">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('roles.update', $role->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                <div class="mb-4">
                    <label for="name" class="form-label">Nama Peran</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $role->name) }}" required>
                </div>

                <h5 class="mb-3">Ubah Izin untuk Peran Ini</h5>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th>Modul</th>
                                <th>Lihat</th>
                                <th>Tambah</th>
                                <th>Ubah</th>
                                <th>Hapus</th>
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
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission->name }}" id="perm_{{ $permission->id }}"
                                                {{ in_array($permission->name, $rolePermissions) ? 'checked' : '' }}>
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
            <div class="card-footer text-end">
                <a href="{{ route('roles.index') }}" class="btn btn-white border me-2">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
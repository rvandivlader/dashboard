@extends('layouts.app')

@section('title', 'Detail Pengguna')

@section('content')
<div class="main-content-container overflow-hidden">
    <div class="card bg-white p-20 rounded-10 border border-white mb-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="modal-title">Detail Pengguna: {{ $user->name }}</h4>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
        </div>
        
        <div class="table-responsive">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th style="width: 200px;">Nama Lengkap</th>
                        <td>{{ $user->name }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $user->email }}</td>
                    </tr>
                    <tr>
                        <th>Peran (Role)</th>
                        <td>
                            @if ($user->roles->isNotEmpty())
                                <span class="badge bg-primary">{{ $user->roles->first()->name }}</span>
                            @else
                                <span class="badge bg-secondary">Tidak ada peran</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Tanggal Bergabung</th>
                        <td>{{ $user->created_at->format('d F Y, H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Terakhir Diperbarui</th>
                        <td>{{ $user->updated_at->format('d F Y, H:i') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

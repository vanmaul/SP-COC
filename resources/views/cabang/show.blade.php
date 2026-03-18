@extends('layouts.app')

@section('title', 'Detail Cabang')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-building"></i> Detail Cabang</h2>
        <div>
            <a href="{{ route('cabang.edit', $cabang) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="{{ route('cabang.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Informasi Cabang -->
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Informasi Cabang</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Kode Cabang</label>
                            <p class="h5">{{ $cabang->kode }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Nama Cabang</label>
                            <p class="h5">{{ $cabang->nama }}</p>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="text-muted small">Alamat</label>
                            <p>{{ $cabang->alamat ?? '-' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Telepon</label>
                            <p>{{ $cabang->telepon ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Daftar User di Cabang -->
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">User di Cabang Ini ({{ $cabang->users->count() }})</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cabang->users as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        @foreach($user->roles as $role)
                                            <span class="badge bg-primary">{{ $role->display_name }}</span>
                                        @endforeach
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">Belum ada user di cabang ini</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistik -->
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Statistik</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small">Total User</label>
                        <p class="h3">{{ $cabang->users->count() }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Total Surat Permintaan</label>
                        <p class="h3">{{ $totalSuratPermintaan }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Dibuat Pada</label>
                        <p>{{ $cabang->created_at->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <label class="text-muted small">Diupdate Pada</label>
                        <p>{{ $cabang->updated_at->format('d/m/Y') }}</p>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Aksi Cepat</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('cabang.edit', $cabang) }}" class="btn btn-warning w-100 mb-2">
                        <i class="bi bi-pencil"></i> Edit Cabang
                    </a>
                    <form action="{{ route('cabang.destroy', $cabang) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100" 
                                onclick="return confirm('Yakin ingin menghapus cabang ini?')">
                            <i class="bi bi-trash"></i> Hapus Cabang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

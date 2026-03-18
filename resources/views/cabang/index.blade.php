@extends('layouts.app')

@section('title', 'Manajemen Cabang')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-building"></i> Manajemen Cabang</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('cabang.map') }}" class="btn btn-outline-primary">
                <i class="bi bi-geo-alt"></i> Peta Cabang
            </a>
            <a href="{{ route('cabang.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Cabang
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>Telepon</th>
                            <th>Koordinat</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($cabangs as $cabang)
                        <tr>
                            <td><strong>{{ $cabang->kode_cabang }}</strong></td>
                            <td>{{ $cabang->nama_cabang }}</td>
                            <td>{{ $cabang->alamat ?? '-' }}</td>
                            <td>{{ $cabang->telepon ?? '-' }}</td>
                            <td>
                                @if($cabang->latitude && $cabang->longitude)
                                    <small class="text-muted">{{ $cabang->latitude }}, {{ $cabang->longitude }}</small>
                                @else
                                    <small class="text-muted">-</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $cabang->is_active ? 'success' : 'secondary' }}">
                                    {{ $cabang->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('cabang.edit', $cabang) }}" class="btn btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('cabang.destroy', $cabang) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">Tidak ada data cabang</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($cabangs->hasPages())
                <div class="mt-3">
                    {{ $cabangs->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

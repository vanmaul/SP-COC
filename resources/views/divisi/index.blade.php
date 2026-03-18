@extends('layouts.app')

@section('title', 'Divisi')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-diagram-3"></i> Divisi</h2>
        <a href="{{ route('divisi.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Divisi
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Divisi</th>
                            <th>Deskripsi</th>
                            <th>Jumlah User</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($divisis as $divisi)
                        <tr>
                            <td><strong>{{ $divisi->kode_divisi }}</strong></td>
                            <td>{{ $divisi->nama_divisi }}</td>
                            <td>{{ $divisi->deskripsi ?? '-' }}</td>
                            <td>
                                <span class="badge bg-info">{{ $divisi->users_count }} User</span>
                            </td>
                            <td>
                                <a href="{{ route('divisi.edit', $divisi) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('divisi.destroy', $divisi) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" 
                                            onclick="return confirm('Yakin ingin menghapus divisi ini?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">Belum ada data divisi</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($divisis->hasPages())
                <div class="mt-3">
                    {{ $divisis->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Satuan')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-calculator"></i> Satuan</h2>
        <a href="{{ route('satuan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Satuan
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Satuan</th>
                            <th>Deskripsi</th>
                            <th>Jumlah Barang</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($satuans as $satuan)
                        <tr>
                            <td><strong>{{ $satuan->kode_satuan }}</strong></td>
                            <td>{{ $satuan->nama_satuan }}</td>
                            <td>{{ $satuan->deskripsi ?? '-' }}</td>
                            <td>
                                <span class="badge bg-info">{{ $satuan->barangs_count }} Barang</span>
                            </td>
                            <td>
                                <a href="{{ route('satuan.edit', $satuan) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('satuan.destroy', $satuan) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" 
                                            onclick="return confirm('Yakin ingin menghapus satuan ini?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">Belum ada data satuan</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($satuans->hasPages())
                <div class="mt-3">
                    {{ $satuans->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Kategori Barang')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-tags"></i> Kategori Barang</h2>
        <a href="{{ route('kategori.create', ['jenis' => $jenis]) }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Kategori
        </a>
    </div>

    @foreach(['success','error','info'] as $type)
        @if(session($type))
            <div class="alert alert-{{ $type === 'error' ? 'danger' : $type }} alert-dismissible fade show">
                <i class="bi bi-{{ $type === 'success' ? 'check-circle-fill' : ($type === 'error' ? 'x-circle-fill' : 'info-circle-fill') }}"></i>
                {{ session($type) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    @endforeach

    {{-- Tabs ATK / Material Promosi --}}
    <ul class="nav nav-tabs mb-0" style="border-bottom: none;">
        <li class="nav-item">
            <a class="nav-link {{ $jenis === 'atk' ? 'active' : '' }}"
               href="{{ route('kategori.index', ['jenis' => 'atk']) }}">
                <i class="bi bi-pencil-fill me-1"></i>ATK
                <span class="badge {{ $jenis === 'atk' ? 'bg-primary' : 'bg-secondary' }} ms-1">{{ $countAtk }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $jenis === 'material_promosi' ? 'active' : '' }}"
               href="{{ route('kategori.index', ['jenis' => 'material_promosi']) }}">
                <i class="bi bi-star-fill me-1"></i>Material Promosi
                <span class="badge {{ $jenis === 'material_promosi' ? 'bg-primary' : 'bg-secondary' }} ms-1">{{ $countMp }}</span>
            </a>
        </li>
    </ul>

    <div class="card shadow-sm" style="border-top-left-radius: 0;">
        <div class="card-body">
            <form method="GET" class="mb-4">
                <input type="hidden" name="jenis" value="{{ $jenis }}">
                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control"
                            placeholder="Cari kode atau nama kategori..."
                            value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Cari
                        </button>
                    </div>
                    @if(request('search'))
                    <div class="col-md-2">
                        <a href="{{ route('kategori.index', ['jenis' => $jenis]) }}" class="btn btn-secondary w-100">Reset</a>
                    </div>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Kategori</th>
                            <th>Jenis</th>
                            <th>Deskripsi</th>
                            <th>Jumlah Barang</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kategoris as $kategori)
                        <tr>
                            <td><strong>{{ $kategori->kode_kategori }}</strong></td>
                            <td>{{ $kategori->nama_kategori }}</td>
                            <td>
                                @if($kategori->jenis === 'material_promosi')
                                    <span class="badge bg-warning text-dark">Material Promosi</span>
                                @else
                                    <span class="badge bg-info text-dark">ATK</span>
                                @endif
                            </td>
                            <td>{{ $kategori->deskripsi ?? '-' }}</td>
                            <td>
                                <span class="badge bg-secondary">{{ $kategori->barangs_count }} Barang</span>
                            </td>
                            <td>
                                <a href="{{ route('kategori.edit', $kategori) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('kategori.destroy', $kategori) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">Belum ada data kategori {{ $jenis === 'atk' ? 'ATK' : 'Material Promosi' }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($kategoris->hasPages())
                <div class="mt-3">
                    {{ $kategoris->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

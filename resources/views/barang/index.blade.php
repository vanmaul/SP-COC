@extends('layouts.app')

@section('title', 'Manajemen Barang')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-box"></i> Manajemen Barang</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('barang.print', array_merge(['jenis' => $jenis], request()->only(['search', 'kategori_id']))) }}"
               class="btn btn-outline-secondary ajax-optout" data-no-ajax target="_blank">
                <i class="bi bi-printer"></i> Print
            </a>
            <a href="{{ route('barang.create', ['jenis' => $jenis]) }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Barang
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Tabs ATK / Material Promosi --}}
    <ul class="nav nav-tabs mb-0" style="border-bottom: none;">
        <li class="nav-item">
            <a class="nav-link {{ $jenis === 'atk' ? 'active' : '' }}"
               href="{{ route('barang.index', ['jenis' => 'atk']) }}">
                <i class="bi bi-pencil-fill me-1"></i>ATK
                <span class="badge {{ $jenis === 'atk' ? 'bg-primary' : 'bg-secondary' }} ms-1">{{ $countAtk }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $jenis === 'material_promosi' ? 'active' : '' }}"
               href="{{ route('barang.index', ['jenis' => 'material_promosi']) }}">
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
                        <input type="text" name="search" class="form-control" placeholder="Cari barang..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="kategori_id" class="form-select">
                            <option value="">Semua Kategori</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Cari
                        </button>
                    </div>
                    @if(request('search') || request('kategori_id'))
                    <div class="col-md-2">
                        <a href="{{ route('barang.index', ['jenis' => $jenis]) }}" class="btn btn-secondary w-100">Reset</a>
                    </div>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Satuan</th>
                            <th>Min. Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($barangs as $barang)
                        <tr>
                            <td><strong>{{ $barang->kode_barang }}</strong></td>
                            <td>{{ $barang->nama_barang }}</td>
                            <td>{{ $barang->kategori->nama_kategori ?? '-' }}</td>
                            <td>
                                @if($barang->stok <= $barang->minimal_stok)
                                    <span class="badge bg-danger">{{ $barang->stok }}</span>
                                @else
                                    {{ $barang->stok }}
                                @endif
                            </td>
                            <td>{{ $barang->satuan->nama_satuan ?? '-' }}</td>
                            <td>{{ $barang->minimal_stok }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('barang.show', $barang) }}"
                                       class="btn btn-sm btn-info text-white"
                                       title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('barang.edit', $barang) }}"
                                       class="btn btn-sm btn-warning"
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('barang.destroy', $barang) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm btn-danger"
                                                title="Hapus"
                                                onclick="return confirm('Yakin ingin menghapus barang ini?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">Tidak ada data barang {{ $jenis === 'atk' ? 'ATK' : 'Material Promosi' }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($barangs->hasPages())
                <div class="mt-3">
                    {{ $barangs->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection


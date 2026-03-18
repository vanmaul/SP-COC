@extends('layouts.app')

@section('title', 'Search Results')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-search"></i> Search Results</h2>
        <a href="{{ url()->previous() }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <div class="alert alert-info">
        Showing results for: <strong>"{{ $query }}"</strong>
        @if($module)
        in <strong>{{ ucwords(str_replace('_', ' ', $module)) }}</strong>
        @endif
    </div>

    @php
        $totalResults = collect($results)->sum(fn($items) => $items->count());
    @endphp

    @if($totalResults == 0)
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle"></i> No results found. Try different keywords or search in all modules.
        </div>
    @else
        <p class="text-muted">Found {{ $totalResults }} result(s)</p>

        {{-- Surat Permintaan Results --}}
        @if(isset($results['surat_permintaan']) && $results['surat_permintaan']->count() > 0)
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-file-earmark-text"></i> Surat Permintaan ({{ $results['surat_permintaan']->count() }})</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Nomor SP</th>
                                <th>Tanggal</th>
                                <th>Cabang</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($results['surat_permintaan'] as $sp)
                            <tr>
                                <td>{{ $sp->nomor_sp }}</td>
                                <td>{{ $sp->tanggal->format('d/m/Y') }}</td>
                                <td>{{ $sp->cabang->nama }}</td>
                                <td><span class="badge bg-info">{{ $sp->status }}</span></td>
                                <td>
                                    <a href="{{ route('surat-permintaan.show', $sp) }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

        {{-- Surat Jalan Results --}}
        @if(isset($results['surat_jalan']) && $results['surat_jalan']->count() > 0)
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-truck"></i> Surat Jalan ({{ $results['surat_jalan']->count() }})</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Nomor SJ</th>
                                <th>Tanggal</th>
                                <th>Pengirim</th>
                                <th>Penerima</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($results['surat_jalan'] as $sj)
                            <tr>
                                <td>{{ $sj->nomor_sj }}</td>
                                <td>{{ $sj->tanggal_kirim->format('d/m/Y') }}</td>
                                <td>{{ $sj->pengirim }}</td>
                                <td>{{ $sj->penerima }}</td>
                                <td>
                                    <a href="{{ route('surat-jalan.show', $sj) }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

        {{-- Barang Results --}}
        @if(isset($results['barang']) && $results['barang']->count() > 0)
        <div class="card mb-4">
            <div class="card-header bg-warning text-white">
                <h5 class="mb-0"><i class="bi bi-box-seam"></i> Barang ({{ $results['barang']->count() }})</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($results['barang'] as $barang)
                            <tr>
                                <td>{{ $barang->kode }}</td>
                                <td>{{ $barang->nama }}</td>
                                <td>{{ $barang->kategori->nama }}</td>
                                <td>{{ $barang->stok }} {{ $barang->satuan->nama }}</td>
                                <td>
                                    <a href="{{ route('barang.show', $barang) }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

        {{-- Users Results --}}
        @if(isset($results['users']) && $results['users']->count() > 0)
        <div class="card mb-4">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0"><i class="bi bi-people"></i> Users ({{ $results['users']->count() }})</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($results['users'] as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td><span class="badge bg-secondary">{{ $user->roles->first()->display_name }}</span></td>
                                <td>
                                    <a href="{{ route('users.show', $user) }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    @endif
</div>
@endsection

@extends('layouts.app')
@section('title', 'TTD Digital')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0 fw-bold"><i class="bi bi-pen me-2 text-primary"></i>Tanda Tangan Digital</h2>
            <small class="text-muted">Upload dokumen dan kelola permintaan tanda tangan digital</small>
        </div>
        <a href="{{ route('ttd.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-upload me-1"></i> Upload Dokumen
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Pending for me --}}
    @if($myPending->count() > 0)
    <div class="alert alert-warning border-0 shadow-sm d-flex align-items-center gap-3 mb-4" style="border-radius:12px;">
        <i class="bi bi-pen-fill fs-4 text-warning"></i>
        <div>
            <strong>{{ $myPending->count() }} dokumen</strong> menunggu tanda tangan Anda.
            @foreach($myPending as $p)
                <a href="{{ route('ttd.show', $p->document) }}" class="badge bg-warning text-dark text-decoration-none ms-1">{{ $p->document->judul }}</a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Filter --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body py-3">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari judul dokumen..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="draft" {{ request('status')=='draft'?'selected':'' }}>Draft</option>
                        <option value="menunggu_ttd" {{ request('status')=='menunggu_ttd'?'selected':'' }}>Menunggu TTD</option>
                        <option value="selesai" {{ request('status')=='selesai'?'selected':'' }}>Selesai</option>
                        <option value="ditolak" {{ request('status')=='ditolak'?'selected':'' }}>Ditolak</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-search me-1"></i>Filter</button>
                </div>
                @if(request()->hasAny(['search','status']))
                <div class="col-md-1">
                    <a href="{{ route('ttd.index') }}" class="btn btn-outline-secondary btn-sm w-100">Reset</a>
                </div>
                @endif
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Judul Dokumen</th>
                            <th>Diunggah Oleh</th>
                            <th>Penanda Tangan</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($documents as $doc)
                        @php
                            $signed  = $doc->requests->where('status','sudah_ttd')->count();
                            $total   = $doc->requests->count();
                            $myReq   = $doc->requests->firstWhere('user_id', auth()->id());
                        @endphp
                        <tr>
                            <td class="ps-4">
                                <div class="fw-semibold">{{ $doc->judul }}</div>
                                <div class="text-muted" style="font-size:.72rem;">
                                    <i class="bi bi-file-earmark me-1"></i>{{ $doc->file_original_name }}
                                    @if($doc->file_size) · {{ round($doc->file_size/1024) }} KB @endif
                                </div>
                            </td>
                            <td>{{ $doc->uploader->name ?? '-' }}</td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($doc->requests->sortBy('urutan') as $req)
                                    <span class="badge" style="font-size:.65rem;background:{{ $req->status==='sudah_ttd'?'#dcfce7':($req->status==='ditolak'?'#fee2e2':'#fef3c7') }};color:{{ $req->status==='sudah_ttd'?'#166534':($req->status==='ditolak'?'#991b1b':'#92400e') }};">
                                        {{ $req->user->name ?? '-' }}
                                        @if($req->status==='sudah_ttd')<i class="bi bi-check-lg ms-1"></i>@elseif($req->status==='ditolak')<i class="bi bi-x-lg ms-1"></i>@else<i class="bi bi-clock ms-1"></i>@endif
                                    </span>
                                    @endforeach
                                </div>
                                <div class="text-muted mt-1" style="font-size:.68rem;">{{ $signed }}/{{ $total }} sudah TTD</div>
                            </td>
                            <td>
                                <span class="badge bg-{{ $doc->status_color }}">{{ $doc->status_label }}</span>
                                @if($myReq && $myReq->status==='menunggu')
                                    <span class="badge bg-danger ms-1 blink-dot">Perlu TTD</span>
                                @endif
                            </td>
                            <td>{{ $doc->created_at->format('d/m/Y') }}</td>
                            <td class="text-end pe-4">
                                <a href="{{ route('ttd.show', $doc) }}" class="btn btn-outline-secondary btn-sm" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="bi bi-pen fs-3 d-block mb-2 opacity-25"></i>Belum ada dokumen TTD
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($documents->hasPages())
            <div class="px-4 py-3 border-top">
                {{ $documents->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
<style>
@keyframes blink { 50%{opacity:0;} }
.blink-dot { animation: blink 1.2s step-start infinite; }
</style>
@endsection

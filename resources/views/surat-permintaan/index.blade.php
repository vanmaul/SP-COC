@extends('layouts.app')

@section('title', 'Daftar Surat Permintaan')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h2 class="flex items-center gap-2 text-2xl font-bold tracking-tight text-slate-900">
                <i class="bi bi-file-earmark-text text-blue-600"></i> Daftar Surat Permintaan
            </h2>
            <p class="mt-1 text-sm text-slate-500">Kelola pengajuan surat permintaan dari seluruh cabang.</p>
        </div>
        <a href="{{ route('surat-permintaan.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">
            <i class="bi bi-plus-circle"></i> Buat Surat Permintaan
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-800">
            <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
        </div>
    @endif

    <div class="rounded-2xl border border-blue-100 bg-white/90 shadow-sm backdrop-blur">
        <div class="p-5">
            <!-- Filter -->
            <form method="GET" action="{{ route('surat-permintaan.index') }}" class="mb-5 rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                <p class="mb-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Filter Data</p>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Status</label>
                        <select name="status" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                            <option value="">Semua Status</option>
                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="diajukan" {{ request('status') == 'diajukan' ? 'selected' : '' }}>Diajukan</option>
                            <option value="dalam_proses_approval" {{ request('status') == 'dalam_proses_approval' ? 'selected' : '' }}>Dalam Proses</option>
                            <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                            <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            <option value="revisi" {{ request('status') == 'revisi' ? 'selected' : '' }}>Revisi</option>
                        </select>
                    </div>
                    @if(auth()->user()->hasRole(['super_admin', 'manager', 'staff_oc']))
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Cabang</label>
                        <select name="cabang_id" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                            <option value="">Semua Cabang</option>
                            @foreach($cabangs as $cabang)
                                <option value="{{ $cabang->id }}" {{ request('cabang_id') == $cabang->id ? 'selected' : '' }}>
                                    {{ $cabang->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Cari</label>
                        <input type="text" name="search" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" placeholder="Nomor SP / Keperluan" value="{{ request('search') }}">
                    </div>
                    <div class="flex items-end gap-2 md:justify-start">
                        <button type="submit" class="inline-flex items-center gap-1 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                            <i class="bi bi-search"></i> Filter
                        </button>
                        <a href="{{ route('surat-permintaan.index') }}" class="inline-flex items-center gap-1 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            <i class="bi bi-x-circle"></i> Reset
                        </a>
                    </div>
                </div>
            </form>

            <!-- Table -->
            <div class="overflow-x-auto rounded-xl border border-slate-200">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">No. SP</th>
                            <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Cabang</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Keperluan</th>
                            <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal Dibutuhkan</th>
                            <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500" style="width: 150px;">Status</th>
                            <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse($suratPermintaans as $sp)
                        <tr class="odd:bg-white even:bg-slate-50/50 hover:bg-slate-100/60">
                            <td class="px-4 py-3 whitespace-nowrap" style="width: 150px;">
                                <strong class="font-semibold text-slate-900">{{ $sp->nomor_sp }}</strong>
                                @if($sp->alasan_penolakan || $sp->catatan_revisi || $sp->catatan_kepala_cabang || $sp->catatan_ra || $sp->catatan_manager)
                                    <span class="ml-1 inline-flex items-center rounded-full border border-amber-300 bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-700" title="Ada catatan / keterangan approval"><i class="bi bi-chat-left-text"></i></span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ \Carbon\Carbon::parse($sp->tanggal)->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ $sp->cabang->nama ?? '-' }}</td>
                            <td class="px-4 py-3 text-slate-700">
                                <p class="max-w-sm leading-relaxed">{{ Str::limit($sp->keperluan, 65) }}</p>
                            </td>
                            <td class="px-4 py-3 text-slate-700">
                                @if($sp->tanggal_dibutuhkan)
                                    {{ \Carbon\Carbon::parse($sp->tanggal_dibutuhkan)->format('d/m/Y') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    $statusClass = match($sp->status) {
                                        'draft' => 'bg-slate-100 text-slate-700 border-slate-200',
                                        'diajukan' => 'bg-cyan-100 text-cyan-700 border-cyan-200',
                                        'disetujui_kepala_cabang' => 'bg-blue-100 text-blue-700 border-blue-200',
                                        'disetujui_ra' => 'bg-indigo-100 text-indigo-700 border-indigo-200',
                                        'disetujui_manager' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                        'dalam_proses_approval' => 'bg-amber-100 text-amber-700 border-amber-200',
                                        'disetujui' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                        'ditolak' => 'bg-rose-100 text-rose-700 border-rose-200',
                                        'revisi' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                                        default => 'bg-slate-100 text-slate-700 border-slate-200'
                                    };
                                    $statusText = match($sp->status) {
                                        'disetujui_kepala_cabang' => 'Disetujui KC',
                                        'disetujui_ra' => 'Disetujui RA',
                                        'disetujui_manager' => 'Disetujui Manager',
                                        'dalam_proses_approval' => 'Dalam Proses',
                                        default => ucwords(str_replace('_', ' ', $sp->status))
                                    };
                                @endphp
                                <span class="inline-flex items-center justify-center rounded-full border px-2.5 py-1 text-xs font-semibold leading-none {{ $statusClass }}" style="min-width: 112px; white-space: nowrap;">{{ $statusText }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-1.5">
                                    <a href="{{ route('surat-permintaan.show', $sp) }}" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-cyan-200 bg-cyan-50 text-cyan-700 hover:bg-cyan-100" title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if($sp->status == 'draft')
                                        <a href="{{ route('surat-permintaan.edit', $sp) }}" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-amber-200 bg-amber-50 text-amber-700 hover:bg-amber-100" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('surat-permintaan.print', $sp) }}" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-slate-200 bg-slate-50 text-slate-700 hover:bg-slate-100 ajax-optout" data-no-ajax target="_blank" title="Print">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center">
                                <i class="bi bi-inbox text-5xl text-slate-300"></i>
                                <p class="mt-2 text-sm text-slate-500">Tidak ada data surat permintaan</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-4 flex flex-col gap-2 text-sm text-slate-600 md:flex-row md:items-center md:justify-between">
                <div>
                    Menampilkan {{ $suratPermintaans->firstItem() ?? 0 }} - {{ $suratPermintaans->lastItem() ?? 0 }} 
                    dari {{ $suratPermintaans->total() }} data
                </div>
                <div class="[&_svg]:w-4 [&_svg]:h-4 [&_.relative]:inline-flex [&_.relative]:items-center [&_.relative]:gap-1 [&_.relative]:text-sm [&_.relative]:text-slate-600">
                    {{ $suratPermintaans->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

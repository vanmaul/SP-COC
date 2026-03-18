@extends('layouts.app')

@section('title', 'Laporan SP Bulanan')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900"><i class="bi bi-calendar3 mr-2 text-blue-600"></i>Laporan Surat Permintaan Bulanan</h2>
            <p class="mt-1 text-sm text-slate-500">Laporan SP per bulan dengan filter cabang dan status.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('laporan.surat-permintaan-bulanan.export', request()->all()) }}" class="ajax-optout inline-flex items-center gap-2 rounded-lg border border-emerald-300 bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-700 hover:bg-emerald-100" data-no-ajax>
                <i class="bi bi-file-earmark-excel"></i> Excel
            </a>
            <a href="{{ route('laporan.surat-permintaan-bulanan.pdf', request()->all()) }}" class="ajax-optout inline-flex items-center gap-2 rounded-lg border border-rose-300 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-100" data-no-ajax>
                <i class="bi bi-file-earmark-pdf"></i> PDF
            </a>
            <a href="{{ route('laporan.surat-permintaan-bulanan.print', request()->all()) }}" target="_blank" class="ajax-optout inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700" data-no-ajax>
                <i class="bi bi-printer"></i> Print
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 xl:grid-cols-4">
        <article class="rounded-xl border border-slate-200 bg-white p-3 shadow-sm">
            <div class="mb-1 flex items-center justify-between text-[11px] font-semibold uppercase tracking-wide text-slate-500">
                <span>Total SP</span>
                <i class="bi bi-collection text-slate-400"></i>
            </div>
            <p class="text-2xl font-bold leading-none text-slate-900">{{ number_format($summary['total']) }}</p>
        </article>

        <article class="rounded-xl border border-cyan-200 bg-cyan-50 p-3 shadow-sm">
            <div class="mb-1 flex items-center justify-between text-[11px] font-semibold uppercase tracking-wide text-cyan-700">
                <span>Diajukan</span>
                <i class="bi bi-send text-cyan-600"></i>
            </div>
            <p class="text-2xl font-bold leading-none text-cyan-700">{{ number_format($summary['diajukan']) }}</p>
        </article>

        <article class="rounded-xl border border-emerald-200 bg-emerald-50 p-3 shadow-sm">
            <div class="mb-1 flex items-center justify-between text-[11px] font-semibold uppercase tracking-wide text-emerald-700">
                <span>Disetujui</span>
                <i class="bi bi-check2-circle text-emerald-600"></i>
            </div>
            <p class="text-2xl font-bold leading-none text-emerald-700">{{ number_format($summary['disetujui']) }}</p>
        </article>

        <article class="rounded-xl border border-rose-200 bg-rose-50 p-3 shadow-sm">
            <div class="mb-1 flex items-center justify-between text-[11px] font-semibold uppercase tracking-wide text-rose-700">
                <span>Ditolak</span>
                <i class="bi bi-x-circle text-rose-600"></i>
            </div>
            <p class="text-2xl font-bold leading-none text-rose-700">{{ number_format($summary['ditolak']) }}</p>
        </article>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <form method="GET" class="grid grid-cols-1 gap-2.5 md:grid-cols-2 xl:grid-cols-5">
            <div>
                <label class="mb-0.5 block text-[11px] font-semibold uppercase tracking-wide text-slate-500">Bulan</label>
                <input type="month" name="month" value="{{ $month }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-0.5 block text-[11px] font-semibold uppercase tracking-wide text-slate-500">Status</label>
                <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Semua</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="diajukan" {{ request('status') === 'diajukan' ? 'selected' : '' }}>Diajukan</option>
                    <option value="dalam_proses_approval" {{ request('status') === 'dalam_proses_approval' ? 'selected' : '' }}>Dalam Proses</option>
                    <option value="disetujui_kepala_cabang" {{ request('status') === 'disetujui_kepala_cabang' ? 'selected' : '' }}>Disetujui KC</option>
                    <option value="disetujui_ra" {{ request('status') === 'disetujui_ra' ? 'selected' : '' }}>Disetujui RA</option>
                    <option value="disetujui_manager" {{ request('status') === 'disetujui_manager' ? 'selected' : '' }}>Disetujui Manager</option>
                    <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    <option value="revisi" {{ request('status') === 'revisi' ? 'selected' : '' }}>Revisi</option>
                    <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            <div>
                <label class="mb-0.5 block text-[11px] font-semibold uppercase tracking-wide text-slate-500">Cabang</label>
                <select name="cabang_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Semua</option>
                    @foreach($cabangs as $cabang)
                        <option value="{{ $cabang->id }}" {{ (string)request('cabang_id') === (string)$cabang->id ? 'selected' : '' }}>{{ $cabang->nama_cabang }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-0.5 block text-[11px] font-semibold uppercase tracking-wide text-slate-500">Cari</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="No SP / Keperluan" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="inline-flex items-center gap-1 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700"><i class="bi bi-search"></i> Filter</button>
                <a href="{{ route('laporan.surat-permintaan-bulanan') }}" class="inline-flex items-center gap-1 rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"><i class="bi bi-arrow-clockwise"></i> Reset</a>
            </div>
        </form>
    </div>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">No. SP</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Cabang</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Pembuat</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Keperluan</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($suratPermintaans as $sp)
                <tr>
                    <td class="px-4 py-3 font-semibold"><a href="{{ route('surat-permintaan.show', $sp) }}">{{ $sp->nomor_sp }}</a></td>
                    <td class="px-4 py-3">{{ \Carbon\Carbon::parse($sp->tanggal)->format('d/m/Y') }}</td>
                    <td class="px-4 py-3">{{ $sp->cabang->nama_cabang ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $sp->user->name ?? '-' }}</td>
                    <td class="px-4 py-3">{{ \Illuminate\Support\Str::limit($sp->keperluan, 60) }}</td>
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
                                'selesai' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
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
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Tidak ada data SP pada filter ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($suratPermintaans->hasPages())
    <div>{{ $suratPermintaans->links() }}</div>
    @endif
</div>
@endsection

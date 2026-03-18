@extends('layouts.app')

@section('title', 'Laporan Kartu Stok')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900"><i class="bi bi-card-list mr-2 text-blue-600"></i>Laporan Kartu Stok</h2>
            <p class="mt-1 text-sm text-slate-500">Monitoring stok barang ATK dan MATPROM.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('laporan.kartu-stok.export', request()->all()) }}" class="ajax-optout inline-flex items-center gap-2 rounded-lg border border-emerald-300 bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-700 hover:bg-emerald-100" data-no-ajax>
                <i class="bi bi-file-earmark-excel"></i> Excel
            </a>
            <a href="{{ route('laporan.kartu-stok.pdf', request()->all()) }}" class="ajax-optout inline-flex items-center gap-2 rounded-lg border border-rose-300 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-100" data-no-ajax>
                <i class="bi bi-file-earmark-pdf"></i> PDF
            </a>
            <a href="{{ route('laporan.kartu-stok.print', request()->all()) }}" target="_blank" class="ajax-optout inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700" data-no-ajax>
                <i class="bi bi-printer"></i> Print
            </a>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <form method="GET" class="grid grid-cols-1 gap-2.5 md:grid-cols-2 xl:grid-cols-5">
            <div>
                <label class="mb-0.5 block text-[11px] font-semibold uppercase tracking-wide text-slate-500">Jenis</label>
                <select name="jenis" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Semua</option>
                    <option value="atk" {{ request('jenis') === 'atk' ? 'selected' : '' }}>ATK</option>
                    <option value="material_promosi" {{ request('jenis') === 'material_promosi' ? 'selected' : '' }}>MATPROM</option>
                </select>
            </div>
            <div>
                <label class="mb-0.5 block text-[11px] font-semibold uppercase tracking-wide text-slate-500">Status Stok</label>
                <select name="stock_status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Semua</option>
                    <option value="low" {{ request('stock_status') === 'low' ? 'selected' : '' }}>Perlu Restok</option>
                    <option value="normal" {{ request('stock_status') === 'normal' ? 'selected' : '' }}>Aman</option>
                </select>
            </div>
            <div class="xl:col-span-2">
                <label class="mb-0.5 block text-[11px] font-semibold uppercase tracking-wide text-slate-500">Cari</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Kode / Nama Barang" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="inline-flex items-center gap-1 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700"><i class="bi bi-search"></i> Filter</button>
                <a href="{{ route('laporan.kartu-stok') }}" class="inline-flex items-center gap-1 rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"><i class="bi bi-arrow-clockwise"></i> Reset</a>
            </div>
        </form>
    </div>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Kode</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Nama Barang</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Jenis</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Kategori</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Stok</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Minimal</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($barangs as $barang)
                @php $isLow = $barang->stok <= $barang->minimal_stok; @endphp
                <tr>
                    <td class="px-4 py-3 font-semibold text-slate-800">{{ $barang->kode_barang }}</td>
                    <td class="px-4 py-3">{{ $barang->nama_barang }}</td>
                    <td class="px-4 py-3">{{ $barang->jenis === 'atk' ? 'ATK' : 'MATPROM' }}</td>
                    <td class="px-4 py-3">{{ $barang->kategori->nama_kategori ?? '-' }}</td>
                    <td class="px-4 py-3 text-right font-semibold">{{ number_format($barang->stok) }}</td>
                    <td class="px-4 py-3 text-right">{{ number_format($barang->minimal_stok) }}</td>
                    <td class="px-4 py-3">
                        @if($isLow)
                            <span class="inline-flex rounded-full border border-rose-200 bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700">Perlu Restok</span>
                        @else
                            <span class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Aman</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-slate-500">Tidak ada data barang.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($barangs->hasPages())
    <div>{{ $barangs->links() }}</div>
    @endif
</div>
@endsection

@extends('layouts.app')

@section('title', 'History Stok - ' . $barang->nama_barang)

@push('styles')
<style>
@media print {
    @page {
        margin: 12mm;
        size: A4 portrait;
    }

    body {
        background: #ffffff !important;
    }

    .app-topbar,
    .app-sidebar,
    #appSidebar,
    .site-footer,
    #sidebarOpenBtn {
        display: none !important;
    }

    .app-main {
        margin-left: 0 !important;
        width: 100% !important;
    }

    .app-content {
        padding: 0 !important;
    }

    .app-content > * {
        animation: none !important;
    }

    .rounded-xl,
    .rounded-2xl {
        border-radius: 0 !important;
    }

    .shadow-sm {
        box-shadow: none !important;
    }

    table {
        width: 100% !important;
        border-collapse: collapse !important;
    }

    th,
    td {
        border-color: #d1d5db !important;
    }

    tr,
    td,
    th {
        page-break-inside: avoid;
    }

    .history-stock-actions {
        display: none !important;
    }
}
</style>
@endpush

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">
                <i class="bi bi-clock-history mr-2 text-cyan-600"></i>History Stok
            </h2>
            <p class="mt-1 text-sm text-slate-500">Riwayat perubahan stok untuk {{ $barang->nama_barang }}</p>
        </div>
        <div class="history-stock-actions flex items-center gap-2">
            <a href="{{ route('stok.history-print', $barang->id) }}" target="_blank" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 ajax-optout" data-no-ajax>
                <i class="bi bi-printer"></i> Print
            </a>
            <a href="{{ route('stok.index') }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    {{-- Info Card --}}
    <div class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">Kode Barang</div>
            <div class="mt-1 text-lg font-bold text-slate-900">{{ $barang->kode_barang }}</div>
            <div class="mt-1 text-xs text-slate-500">{{ $barang->nama_barang }}</div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">Stok Saat Ini</div>
            <div class="mt-1 flex items-end gap-2">
                <span class="text-3xl font-extrabold {{ $barang->isLowStock() ? 'text-rose-600' : 'text-emerald-600' }}">{{ number_format($barang->stok) }}</span>
                <span class="pb-1 text-sm text-slate-500">{{ $barang->satuan->nama_satuan ?? '' }}</span>
            </div>
            @if($barang->isLowStock())
                <span class="mt-2 inline-flex rounded-full border border-rose-200 bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700">Stok Menipis</span>
            @else
                <span class="mt-2 inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Stok Aman</span>
            @endif
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">Minimal Stok</div>
            <div class="mt-1 text-2xl font-bold text-slate-900">{{ number_format($barang->minimal_stok) }}</div>
            <div class="mt-1 text-xs text-slate-500">Batas minimum persediaan</div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">Kategori</div>
            <div class="mt-1 text-lg font-bold text-slate-900">{{ $barang->kategori->nama_kategori ?? '-' }}</div>
            <div class="mt-1 text-xs text-slate-500">Klasifikasi barang</div>
        </div>
    </div>

    {{-- History Table --}}
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 bg-slate-50 px-5 py-3">
            <span class="text-sm font-semibold text-blue-700"><i class="bi bi-list-ul mr-2"></i>Riwayat Perubahan Stok</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Tipe</th>
                        <th class="px-3 py-2 text-center text-xs font-semibold uppercase tracking-wide text-slate-500">Jumlah</th>
                        <th class="px-3 py-2 text-center text-xs font-semibold uppercase tracking-wide text-slate-500">Sebelum</th>
                        <th class="px-3 py-2 text-center text-xs font-semibold uppercase tracking-wide text-slate-500">Sesudah</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">User</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($logs as $log)
                    <tr class="hover:bg-slate-50">
                        <td class="px-3 py-2">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-3 py-2">
                            @php
                                $tipeBadge = match($log->tipe) {
                                    'masuk'      => 'success',
                                    'keluar'     => 'danger',
                                    'adjustment' => 'primary',
                                    'opname'     => 'warning',
                                    default      => 'secondary',
                                };
                                $tipeLabel = match($log->tipe) {
                                    'masuk'      => 'Masuk',
                                    'keluar'     => 'Keluar',
                                    'adjustment' => 'Adjustment',
                                    'opname'     => 'Opname',
                                    default      => ucfirst($log->tipe),
                                };
                            @endphp
                            <span class="badge bg-{{ $tipeBadge }}">{{ $tipeLabel }}</span>
                        </td>
                        <td class="px-3 py-2 text-center">
                            @if($log->qty_change > 0)
                                <span class="font-bold text-emerald-600">+{{ $log->qty_change }}</span>
                            @else
                                <span class="font-bold text-rose-600">{{ $log->qty_change }}</span>
                            @endif
                        </td>
                        <td class="px-3 py-2 text-center text-slate-500">{{ $log->qty_before }}</td>
                        <td class="px-3 py-2 text-center font-semibold text-slate-900">{{ $log->qty_after }}</td>
                        <td class="px-3 py-2">{{ $log->user->name ?? 'System' }}</td>
                        <td class="px-3 py-2">{{ $log->keterangan ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-3 py-8 text-center text-slate-500">
                            <i class="bi bi-inbox mb-2 block text-2xl"></i>Belum ada riwayat perubahan stok
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
        <div class="border-t border-slate-200 bg-white px-4 py-3">
            {{ $logs->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

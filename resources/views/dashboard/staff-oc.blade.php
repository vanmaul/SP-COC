@extends('layouts.app')

@section('title', 'Dashboard Staff OC')

@section('content')
<style>
.oc-panel {
	border: 1px solid #e2e8f0;
	border-radius: 1rem;
	background: #fff;
	overflow: hidden;
}

.oc-panel-header {
	padding: .875rem 1rem;
	border-bottom: 1px solid #e2e8f0;
}

.oc-panel-body {
	padding: 1rem;
}

.oc-grid-wrap {
	overflow-x: auto;
}

.oc-grid {
	width: 100%;
	border-collapse: separate;
	border-spacing: 0;
	font-size: .82rem;
}

.oc-grid thead th {
	background: #f8fafc;
	color: #64748b;
	font-size: .7rem;
	text-transform: uppercase;
	letter-spacing: .05em;
	padding: .65rem .75rem;
	border-bottom: 1px solid #e2e8f0;
}

.oc-grid tbody td {
	padding: .68rem .75rem;
	border-bottom: 1px solid #f1f5f9;
	color: #0f172a;
}

.oc-grid-hover tbody tr:hover td {
	background: #f8fafc;
}

.oc-small {
	font-size: .8rem;
}

.oc-action {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	gap: .35rem;
	border-radius: .6rem;
	padding: .44rem .7rem;
	font-size: .78rem;
	font-weight: 600;
	border: 1px solid transparent;
	text-decoration: none;
	transition: all .15s ease;
}

.oc-action-sm {
	padding: .38rem .62rem;
	font-size: .74rem;
}

.oc-action-primary {
	background: #2563eb;
	border-color: #2563eb;
	color: #fff;
}

.oc-action-success {
	background: #059669;
	border-color: #059669;
	color: #fff;
}

.oc-action-warning {
	background: #d97706;
	border-color: #d97706;
	color: #fff;
}

.oc-action-light {
	background: #fff;
	border-color: #fff;
	color: #1e3a8a;
}

.oc-action-outline-light {
	background: transparent;
	border-color: #dbeafe;
	color: #fff;
}

.oc-action-outline-secondary {
	background: #fff;
	border-color: #cbd5e1;
	color: #475569;
}

.oc-action-outline-primary {
	background: #fff;
	border-color: #bfdbfe;
	color: #1d4ed8;
}

.oc-action-outline-success {
	background: #fff;
	border-color: #86efac;
	color: #047857;
}

.oc-action-outline-warning {
	background: #fff;
	border-color: #fcd34d;
	color: #b45309;
}

.oc-action-outline-info {
	background: #fff;
	border-color: #67e8f9;
	color: #0e7490;
}

.oc-action-outline-danger {
	background: #fff;
	border-color: #fca5a5;
	color: #b91c1c;
}

.oc-pill {
	display: inline-flex;
	align-items: center;
	border-radius: 999px;
	padding: .2rem .55rem;
	font-size: .68rem;
	font-weight: 600;
	line-height: 1.1;
}

.oc-pill-secondary {
	background: #e2e8f0;
	color: #475569;
}

.oc-pill-primary {
	background: #dbeafe;
	color: #1d4ed8;
}

.oc-pill-success {
	background: #dcfce7;
	color: #166534;
}

.oc-pill-warning {
	background: #fef3c7;
	color: #92400e;
}

.oc-pill-info {
	background: #cffafe;
	color: #155e75;
}

.oc-pill-dark {
	background: #1f2937;
	color: #f9fafb;
}

.oc-pill-danger {
	background: #fee2e2;
	color: #b91c1c;
}

.rounded-xl {
	border-radius: .7rem;
}

.inline {
	display: inline;
}
</style>
<div class="space-y-4"> {{-- Header --}} <div class="flex justify-between items-center mb-4">
<div>
<h2 class="mb-0 font-bold"><i class="bi bi-speedometer2 mr-2 text-blue-600"></i>Dashboard Staff Operational Commercial</h2>
<small class="text-slate-500">{{ now()->translatedFormat('l, d F Y') }} &mdash; Selamat datang, {{ Auth::user()->name }}</small>
</div>
<div class="flex gap-2">
<a href="{{ route('surat-permintaan.index') }}" class="oc-action oc-action-outline-primary oc-action-sm">
<i class="bi bi-file-earmark-text mr-1"></i> Surat Permintaan </a>
<a href="{{ route('surat-jalan.index') }}" class="oc-action oc-action-outline-success oc-action-sm">
<i class="bi bi-truck mr-1"></i> Surat Jalan </a>
</div>
</div> {{-- ===== STAT CARDS ROW 1 ===== --}} <div class="mb-4 grid grid-cols-1 gap-3 xl:grid-cols-12">
<div class="sm:col-span-6 md:col-span-3 xl:col-span-3">
<div class="oc-panel h-full dashboard-click-tile" data-href="{{ route('surat-permintaan.index', ['status' => 'disetujui_manager']) }}" style="border-left:4px solid #0d6efd !important;">
<div class="oc-panel-body flex items-center gap-3">
<div class="rounded-xl flex items-center justify-center flex-shrink-0" style="width:50px;height:50px;background:rgba(13,110,253,.1);">
<i class="bi bi-file-earmark-plus text-blue-600 text-2xl"></i>
</div>
<div>
<div class="text-slate-500 font-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.05em;">SP Siap Buat SJ</div>
<div class="font-bold text-3xl leading-none">{{ $sp_siap_sj }}</div>
<div class="text-slate-500" style="font-size:.75rem;">Menunggu dibuat Surat Jalan</div>
</div>
</div>
</div>
</div>
<div class="sm:col-span-6 md:col-span-3 xl:col-span-3">
<div class="oc-panel h-full dashboard-click-tile" data-href="{{ route('surat-permintaan.index', ['status' => 'disetujui_ra']) }}" style="border-left:4px solid #fd7e14 !important;">
<div class="oc-panel-body flex items-center gap-3">
<div class="rounded-xl flex items-center justify-center flex-shrink-0" style="width:50px;height:50px;background:rgba(253,126,20,.1);">
<i class="bi bi-send-check text-amber-500 text-2xl"></i>
</div>
<div>
<div class="text-slate-500 font-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.05em;">SP Ke Manager</div>
<div class="font-bold text-3xl leading-none {{ $sp_waiting_manager > 0 ? 'text-amber-500' : '' }}">{{ $sp_waiting_manager }}</div>
<div class="text-slate-500" style="font-size:.75rem;">Perlu diteruskan ke Manager</div>
</div>
</div>
</div>
</div>
<div class="sm:col-span-6 md:col-span-3 xl:col-span-3">
<div class="oc-panel h-full dashboard-click-tile" data-href="{{ route('surat-jalan.index', ['status' => 'disetujui_manager']) }}" style="border-left:4px solid #198754 !important;">
<div class="oc-panel-body flex items-center gap-3">
<div class="rounded-xl flex items-center justify-center flex-shrink-0" style="width:50px;height:50px;background:rgba(25,135,84,.1);">
<i class="bi bi-truck text-emerald-600 text-2xl"></i>
</div>
<div>
<div class="text-slate-500 font-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.05em;">SJ Siap Kirim</div>
<div class="font-bold text-3xl leading-none">{{ $sj_siap_kirim }}</div>
<div class="text-slate-500" style="font-size:.75rem;">Disetujui, siap dikirim</div>
</div>
</div>
</div>
</div>
<div class="sm:col-span-6 md:col-span-3 xl:col-span-3">
<div class="oc-panel h-full dashboard-click-tile" data-href="{{ route('surat-jalan.index', ['status' => 'dikirim']) }}" style="border-left:4px solid #0dcaf0 !important;">
<div class="oc-panel-body flex items-center gap-3">
<div class="rounded-xl flex items-center justify-center flex-shrink-0" style="width:50px;height:50px;background:rgba(13,202,240,.1);">
<i class="bi bi-send text-cyan-500 text-2xl"></i>
</div>
<div>
<div class="text-slate-500 font-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.05em;">SJ Dikirim</div>
<div class="font-bold text-3xl leading-none">{{ $sj_dikirim }}</div>
<div class="text-slate-500" style="font-size:.75rem;">Sedang dalam perjalanan</div>
</div>
</div>
</div>
</div>
</div> {{-- STAT CARDS ROW 2 --}} <div class="mb-4 grid grid-cols-1 gap-3 xl:grid-cols-12">
<div class="sm:col-span-6 md:col-span-3 xl:col-span-3">
<div class="oc-panel h-full dashboard-click-tile" data-href="{{ route('stok.index') }}" style="border-left:4px solid #dc3545 !important;">
<div class="oc-panel-body flex items-center gap-3">
<div class="rounded-xl flex items-center justify-center flex-shrink-0" style="width:50px;height:50px;background:rgba(220,53,69,.1);">
<i class="bi bi-exclamation-triangle text-red-600 text-2xl"></i>
</div>
<div>
<div class="text-slate-500 font-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.05em;">Stok Rendah</div>
<div class="font-bold text-3xl leading-none {{ $stok_rendah > 0 ? 'text-red-600' : '' }}">{{ $stok_rendah }}</div>
<div class="text-slate-500" style="font-size:.75rem;">Barang perlu restok</div>
</div>
</div>
</div>
</div>
<div class="sm:col-span-6 md:col-span-3 xl:col-span-3">
<div class="oc-panel h-full dashboard-click-tile" data-href="{{ route('surat-permintaan.index', ['status' => 'selesai']) }}" style="border-left:4px solid #6f42c1 !important;">
<div class="oc-panel-body flex items-center gap-3">
<div class="rounded-xl flex items-center justify-center flex-shrink-0" style="width:50px;height:50px;background:rgba(111,66,193,.1);">
<i class="bi bi-check-circle text-2xl" style="color:#6f42c1"></i>
</div>
<div>
<div class="text-slate-500 font-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.05em;">Selesai Bulan Ini</div>
<div class="font-bold text-3xl leading-none">{{ $sp_selesai_bulan_ini }}</div>
<div class="text-slate-500" style="font-size:.75rem;">{{ now()->translatedFormat('F Y') }}</div>
</div>
</div>
</div>
</div>
<div class="sm:col-span-6 md:col-span-3 xl:col-span-3">
<div class="oc-panel h-full dashboard-click-tile" data-href="{{ route('surat-permintaan.index') }}" style="border-left:4px solid #6c757d !important;">
<div class="oc-panel-body flex items-center gap-3">
<div class="rounded-xl flex items-center justify-center flex-shrink-0" style="width:50px;height:50px;background:rgba(108,117,125,.1);">
<i class="bi bi-calendar-check text-slate-600 text-2xl"></i>
</div>
<div>
<div class="text-slate-500 font-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.05em;">SP Bulan Ini</div>
<div class="font-bold text-3xl leading-none">{{ $total_sp_bulan_ini }}</div>
<div class="text-slate-500" style="font-size:.75rem;">Total masuk bulan ini</div>
</div>
</div>
</div>
</div>
<div class="sm:col-span-6 md:col-span-3 xl:col-span-3">
<div class="oc-panel h-full bg-blue-600 text-white">
<div class="oc-panel-body flex flex-col justify-center gap-2">
<a href="{{ route('surat-jalan.create') }}" class="oc-action oc-action-light oc-action-sm font-semibold">
<i class="bi bi-plus-circle mr-1"></i> Buat Surat Jalan </a>
<a href="{{ route('stok.index') }}" class="oc-action oc-action-outline-light oc-action-sm font-semibold">
<i class="bi bi-box-seam mr-1"></i> Manajemen Stok </a>
</div>
</div>
</div>
</div> {{-- ===== CHART ANALYTICS ===== --}} <h5 class="font-semibold text-slate-500 text-uppercase mb-3" style="font-size:.8rem;letter-spacing:.08em;">
<i class="bi bi-bar-chart mr-1 text-blue-600"></i> Analisis Grafik </h5>
<div class="mb-4 grid grid-cols-1 gap-3 xl:grid-cols-12">
<div class="xl:col-span-8">
<div class="oc-panel h-full">
<div class="oc-panel-header py-3 flex justify-between items-center" style="background:#f8f9fa;">
<span class="font-semibold"><i class="bi bi-graph-up-arrow mr-2 text-blue-600"></i>Trend Operasional 6 Bulan</span>
<small class="text-slate-500">SP vs SJ</small>
</div>
<div class="oc-panel-body">
<canvas id="ocTrendChart" height="88"></canvas>
</div>
</div>
</div>
<div class="xl:col-span-4">
<div class="oc-panel h-full">
<div class="oc-panel-header py-3" style="background:#f8f9fa;">
<span class="font-semibold"><i class="bi bi-pie-chart mr-2 text-slate-600"></i>Distribusi Status SP</span>
</div>
<div class="oc-panel-body flex items-center justify-center">
<canvas id="ocSpStatusChart"></canvas>
</div>
</div>
</div>
</div> {{-- ===== AKSI DIPERLUKAN ===== --}} <h5 class="font-semibold text-slate-500 text-uppercase mb-3" style="font-size:.8rem;letter-spacing:.08em;">
<i class="bi bi-lightning-charge mr-1 text-amber-500"></i> Aksi Diperlukan </h5>
<div class="mb-4 grid grid-cols-1 gap-3 xl:grid-cols-12"> {{-- SP Menunggu Diteruskan ke Manager --}} <div class="xl:col-span-12">
<div class="oc-panel ">
<div class="oc-panel-header flex justify-between items-center py-3" style="background:#fff8ed;border-bottom:1px solid #ffe5b0;">
<span class="font-semibold" style="color:#d97706;">
<i class="bi bi-send-check mr-1"></i> SP Menunggu Approval Manager </span>
<span class="oc-pill rounded-full" style="background:#d97706;">{{ $sp_forward_list->count() }}</span>
</div>
<div class="oc-panel-body p-0">
<div class="oc-grid-wrap">
<table class="oc-grid oc-grid-hover mb-0 oc-small">
<thead class="oc-grid-head">
<tr>
<th class="pl-3">No. SP</th>
<th>Cabang</th>
<th>Keperluan</th>
<th>Tgl Disetujui RA</th>
<th class="pr-3 text-right">Aksi</th>
</tr>
</thead>
<tbody>
@forelse($sp_forward_list as $sp) <tr>
<td class="pl-3">
<a href="{{ route('surat-permintaan.show', $sp) }}" class="no-underline font-semibold">{{ $sp->nomor_sp }}</a>
</td>
<td>{{ $sp->cabang->nama_cabang ?? '-' }}</td>
<td>{{ Str::limit($sp->keperluan, 35) }}</td>
<td>{{ $sp->approved_at_ra ? \Carbon\Carbon::parse($sp->approved_at_ra)->format('d/m/Y H:i') : '-' }}</td>
<td class="pr-3 text-right">
<form id="forward-form-{{ $sp->id }}" action="{{ route('surat-permintaan.forward-to-manager', $sp) }}" method="POST" class="inline"> @csrf </form>
<button type="button" class="oc-action oc-action-sm oc-action-warning text-white" onclick="openForwardModal('{{ $sp->id }}', '{{ $sp->nomor_sp }}', '{{ addslashes($sp->cabang->nama_cabang ?? '-') }}')">
<i class="bi bi-send mr-1"></i>Teruskan </button>
<a href="{{ route('surat-permintaan.show', $sp) }}" class="oc-action oc-action-sm oc-action-outline-secondary ml-1">
<i class="bi bi-eye"></i>
</a>
</td>
</tr>
@empty
<tr>
<td colspan="5" class="text-center text-slate-500 py-4">
<i class="bi bi-check-circle text-emerald-600 mr-2"></i>Tidak ada SP menunggu diteruskan ke Manager </td>
</tr>
@endforelse
</tbody>
</table>
</div>
</div>
</div>
</div>
</div>
<div class="mb-4 grid grid-cols-1 gap-3 xl:grid-cols-12"> {{-- SP Siap Dibuatkan Surat Jalan --}} <div class="xl:col-span-6">
<div class="oc-panel h-full">
<div class="oc-panel-header flex justify-between items-center py-3" style="background:#e8f4fd;border-bottom:1px solid #d0e8f8;">
<span class="font-semibold text-blue-600">
<i class="bi bi-file-earmark-plus mr-1"></i> SP Siap Dibuatkan Surat Jalan </span>
<span class="oc-pill bg-blue-600 rounded-full">{{ $sp_ready_list->count() }}</span>
</div>
<div class="oc-panel-body p-0">
<div class="oc-grid-wrap">
<table class="oc-grid oc-grid-hover mb-0 oc-small">
<thead class="oc-grid-head">
<tr>
<th class="pl-3">No. SP</th>
<th>Cabang</th>
<th>Keperluan</th>
<th>Tanggal</th>
<th class="pr-3 text-right">Aksi</th>
</tr>
</thead>
<tbody>
@forelse($sp_ready_list as $sp) <tr>
<td class="pl-3">
<a href="{{ route('surat-permintaan.show', $sp) }}" class="no-underline font-semibold"> {{ $sp->nomor_sp }} </a>
</td>
<td>{{ $sp->cabang->nama_cabang ?? '-' }}</td>
<td>{{ Str::limit($sp->keperluan, 35) }}</td>
<td>{{ \Carbon\Carbon::parse($sp->tanggal)->format('d/m/Y') }}</td>
<td class="pr-3 text-right">
<a href="{{ route('surat-jalan.create', ['sp_id' => $sp->id]) }}" class="oc-action oc-action-primary oc-action-sm">
<i class="bi bi-plus-circle mr-1"></i>Buat SJ </a>
</td>
</tr>
@empty
<tr>
<td colspan="5" class="text-center text-slate-500 py-4">
<i class="bi bi-check-circle text-emerald-600 mr-2"></i>Tidak ada SP menunggu </td>
</tr>
@endforelse
</tbody>
</table>
</div>
</div>
</div>
</div> {{-- SJ Siap Dikirim --}} <div class="xl:col-span-6">
<div class="oc-panel h-full">
<div class="oc-panel-header flex justify-between items-center py-3" style="background:#eaf7ef;border-bottom:1px solid #c3e6d0;">
<span class="font-semibold text-emerald-600">
<i class="bi bi-truck mr-1"></i> Surat Jalan Siap Dikirim </span>
<span class="oc-pill bg-emerald-600 rounded-full">{{ $sj_approved_list->count() }}</span>
</div>
<div class="oc-panel-body p-0">
<div class="oc-grid-wrap">
<table class="oc-grid oc-grid-hover mb-0 oc-small">
<thead class="oc-grid-head">
<tr>
<th class="pl-3">No. SJ</th>
<th>Cabang</th>
<th>No. SP</th>
<th>Tanggal</th>
<th class="pr-3 text-right">Aksi</th>
</tr>
</thead>
<tbody>
@forelse($sj_approved_list as $sj) <tr>
<td class="pl-3">
<a href="{{ route('surat-jalan.show', $sj) }}" class="no-underline font-semibold"> {{ $sj->nomor_sj }} </a>
</td>
<td>{{ $sj->cabang->nama_cabang ?? '-' }}</td>
<td>{{ $sj->suratPermintaan->nomor_sp ?? '-' }}</td>
<td>{{ \Carbon\Carbon::parse($sj->tanggal)->format('d/m/Y') }}</td>
<td class="pr-3 text-right">
<a href="{{ route('surat-jalan.show', $sj) }}" class="oc-action oc-action-success oc-action-sm">
<i class="bi bi-truck mr-1"></i>Kirim </a>
</td>
</tr>
@empty
<tr>
<td colspan="5" class="text-center text-slate-500 py-4">
<i class="bi bi-inbox mr-2"></i>Tidak ada SJ siap kirim </td>
</tr>
@endforelse
</tbody>
</table>
</div>
</div>
</div>
</div>
</div> {{-- ===== MONITORING ===== --}} <h5 class="font-semibold text-slate-500 text-uppercase mb-3" style="font-size:.8rem;letter-spacing:.08em;">
<i class="bi bi-eye mr-1 text-cyan-500"></i> Monitoring </h5>
<div class="mb-4 grid grid-cols-1 gap-3 xl:grid-cols-12"> {{-- SJ Menunggu Approval Manager --}} <div class="xl:col-span-4">
<div class="oc-panel h-full">
<div class="oc-panel-header flex justify-between items-center py-3" style="background:#fffbea;border-bottom:1px solid #ffedb0;">
<span class="font-semibold text-amber-500">
<i class="bi bi-hourglass-split mr-1"></i> SJ Menunggu Approval Manager </span>
<span class="oc-pill bg-amber-400 text-slate-900 rounded-full">{{ $sj_pending_approval_list->count() }}</span>
</div>
<div class="oc-panel-body p-0">
<div class="oc-grid-wrap">
<table class="oc-grid oc-grid-hover mb-0 oc-small">
<thead class="oc-grid-head">
<tr>
<th class="pl-3">No. SJ</th>
<th>Cabang</th>
<th class="pr-3 text-right">Lihat</th>
</tr>
</thead>
<tbody>
@forelse($sj_pending_approval_list as $sj) <tr>
<td class="pl-3">
<a href="{{ route('surat-jalan.show', $sj) }}" class="no-underline font-semibold">{{ $sj->nomor_sj }}</a>
<div class="text-slate-500" style="font-size:.72rem;">{{ \Carbon\Carbon::parse($sj->tanggal)->format('d/m/Y') }}</div>
</td>
<td>{{ $sj->cabang->nama_cabang ?? '-' }}</td>
<td class="pr-3 text-right">
<a href="{{ route('surat-jalan.show', $sj) }}" class="oc-action oc-action-outline-warning oc-action-sm"><i class="bi bi-eye"></i></a>
</td>
</tr>
@empty
<tr>
<td colspan="3" class="text-center text-slate-500 py-4">
<i class="bi bi-check-circle text-emerald-600 mr-2"></i>Tidak ada </td>
</tr>
@endforelse
</tbody>
</table>
</div>
</div>
</div>
</div> {{-- SJ Sedang Dikirim --}} <div class="xl:col-span-4">
<div class="oc-panel h-full">
<div class="oc-panel-header flex justify-between items-center py-3" style="background:#e8f8fd;border-bottom:1px solid #b6eaf6;">
<span class="font-semibold text-cyan-500">
<i class="bi bi-send mr-1"></i> SJ Sedang Dikirim </span>
<span class="oc-pill bg-cyan-400 text-slate-900 rounded-full">{{ $sj_on_delivery_list->count() }}</span>
</div>
<div class="oc-panel-body p-0">
<div class="oc-grid-wrap">
<table class="oc-grid oc-grid-hover mb-0 oc-small">
<thead class="oc-grid-head">
<tr>
<th class="pl-3">No. SJ</th>
<th>Tujuan Cabang</th>
<th class="pr-3 text-right">Lihat</th>
</tr>
</thead>
<tbody>
@forelse($sj_on_delivery_list as $sj) <tr>
<td class="pl-3">
<a href="{{ route('surat-jalan.show', $sj) }}" class="no-underline font-semibold">{{ $sj->nomor_sj }}</a>
<div class="text-slate-500" style="font-size:.72rem;">{{ \Carbon\Carbon::parse($sj->tanggal)->format('d/m/Y') }}</div>
</td>
<td>{{ $sj->cabang->nama_cabang ?? '-' }}</td>
<td class="pr-3 text-right">
<a href="{{ route('surat-jalan.show', $sj) }}" class="oc-action oc-action-outline-info oc-action-sm"><i class="bi bi-eye"></i></a>
</td>
</tr>
@empty
<tr>
<td colspan="3" class="text-center text-slate-500 py-4">
<i class="bi bi-inbox mr-2"></i>Tidak ada SJ dikirim </td>
</tr>
@endforelse
</tbody>
</table>
</div>
</div>
</div>
</div> {{-- Stok Rendah --}} <div class="xl:col-span-4">
<div class="oc-panel h-full">
<div class="oc-panel-header flex justify-between items-center py-3" style="background:#fef0f0;border-bottom:1px solid #f8d0d0;">
<span class="font-semibold text-red-600">
<i class="bi bi-exclamation-triangle mr-1"></i> Stok Rendah / Habis </span>
<span class="oc-pill bg-red-600 rounded-full">{{ $stok_rendah }}</span>
</div>
<div class="oc-panel-body p-0">
<div class="oc-grid-wrap">
<table class="oc-grid oc-grid-hover mb-0 oc-small">
<thead class="oc-grid-head">
<tr>
<th class="pl-3">Barang</th>
<th class="text-center">Stok</th>
<th class="pr-3 text-right">Min</th>
</tr>
</thead>
<tbody>
@forelse($low_stock_items as $barang) <tr>
<td class="pl-3">
<span class="font-semibold">{{ $barang->nama_barang }}</span>
<div class="text-slate-500" style="font-size:.72rem;">{{ $barang->kategori->nama_kategori ?? '-' }}</div>
</td>
<td class="text-center">
<span class="oc-pill {{ $barang->stok == 0 ? 'bg-red-600' : 'bg-amber-400 text-slate-900' }}"> {{ $barang->stok }} {{ $barang->satuan->nama_satuan ?? '' }} </span>
</td>
<td class="pr-3 text-right text-slate-500">{{ $barang->minimal_stok }}</td>
</tr>
@empty
<tr>
<td colspan="3" class="text-center text-slate-500 py-4">
<i class="bi bi-check-circle text-emerald-600 mr-2"></i>Semua stok aman </td>
</tr>
@endforelse
</tbody>
</table>
</div> @if($stok_rendah > 0) <div class="p-2 border-t text-right">
<a href="{{ route('stok.index') }}" class="oc-action oc-action-outline-danger oc-action-sm">
<i class="bi bi-box-seam mr-1"></i>Lihat Semua Stok </a>
</div> @endif </div>
</div>
</div>
</div> {{-- ===== RIWAYAT ===== --}} <h5 class="font-semibold text-slate-500 text-uppercase mb-3" style="font-size:.8rem;letter-spacing:.08em;">
<i class="bi bi-clock-history mr-1 text-slate-600"></i> Riwayat Terbaru </h5>
<div class="mb-4 grid grid-cols-1 gap-3 xl:grid-cols-12"> {{-- Riwayat SJ --}} <div class="xl:col-span-7">
<div class="oc-panel ">
<div class="oc-panel-header py-3 flex justify-between items-center" style="background:#f8f9fa;">
<span class="font-semibold"><i class="bi bi-truck mr-2 text-slate-600"></i>Surat Jalan Terbaru</span>
<a href="{{ route('surat-jalan.index') }}" class="oc-action oc-action-outline-secondary oc-action-sm">Lihat Semua</a>
</div>
<div class="oc-panel-body p-0">
<div class="oc-grid-wrap">
<table class="oc-grid oc-grid-hover mb-0 oc-small" id="tbl-sj">
<thead class="oc-grid-head">
<tr>
<th class="pl-3">No. SJ</th>
<th>Cabang</th>
<th>No. SP</th>
<th>Status</th>
<th>Tanggal</th>
<th class="pr-3 text-right">Aksi</th>
</tr>
</thead>
<tbody id="tbody-sj">
@forelse($sj_recent as $sj)
@php
$sjBadge = match($sj->status) {
	'draft' => 'secondary',
	'menunggu_approval' => 'warning',
	'disetujui_manager' => 'success',
	'dikirim' => 'info',
	'diterima' => 'primary',
	'selesai' => 'dark',
	'ditolak' => 'danger',
	default => 'secondary',
};

$sjLabel = match($sj->status) {
	'draft' => 'Draft',
	'menunggu_approval' => 'Menunggu Manager',
	'disetujui_manager' => 'Disetujui',
	'dikirim' => 'Dikirim',
	'diterima' => 'Diterima',
	'selesai' => 'Selesai',
	'ditolak' => 'Ditolak',
	default => ucfirst($sj->status),
};
@endphp
<tr class="sj-row">
<td class="pl-3 font-semibold">{{ $sj->nomor_sj }}</td>
<td>{{ $sj->cabang->nama_cabang ?? '-' }}</td>
<td>{{ $sj->suratPermintaan->nomor_sp ?? '-' }}</td>
<td><span class="oc-pill bg-{{ $sjBadge }}">{{ $sjLabel }}</span></td>
<td>{{ \Carbon\Carbon::parse($sj->tanggal)->format('d/m/Y') }}</td>
<td class="pr-3 text-right">
<a href="{{ route('surat-jalan.show', $sj) }}" class="oc-action oc-action-outline-secondary oc-action-sm">
<i class="bi bi-eye"></i>
</a>
</td>
</tr>
@empty
<tr>
<td colspan="6" class="text-center text-slate-500 py-4">Belum ada Surat Jalan</td>
</tr>
@endforelse
</tbody>
</table>
</div>
<div class="flex justify-center items-center gap-1 py-2 px-3" id="pag-sj"></div>
</div>
</div>
</div> {{-- Riwayat SP --}} <div class="xl:col-span-5">
<div class="oc-panel ">
<div class="oc-panel-header py-3 flex justify-between items-center" style="background:#f8f9fa;">
<span class="font-semibold"><i class="bi bi-file-earmark-text mr-2 text-slate-600"></i>SP Aktif Terbaru</span>
<a href="{{ route('surat-permintaan.index') }}" class="oc-action oc-action-outline-secondary oc-action-sm">Lihat Semua</a>
</div>
<div class="oc-panel-body p-0">
<div class="oc-grid-wrap">
<table class="oc-grid oc-grid-hover mb-0 oc-small" id="tbl-sp">
<thead class="oc-grid-head">
<tr>
<th class="pl-3">No. SP</th>
<th>Cabang</th>
<th>Status</th>
<th class="pr-3 text-right">Aksi</th>
</tr>
</thead>
<tbody id="tbody-sp">
@forelse($sp_recent as $sp)
@php
$spBadge = match($sp->status) {
	'disetujui_ra' => 'primary',
	'disetujui_manager' => 'success',
	'diproses_oc' => 'info',
	'selesai' => 'dark',
	default => 'secondary',
};

$spLabel = match($sp->status) {
	'disetujui_ra' => 'Disetujui RA',
	'disetujui_manager' => 'Disetujui Manager',
	'diproses_oc' => 'Diproses OC',
	'selesai' => 'Selesai',
	default => ucfirst($sp->status),
};
@endphp
<tr class="sp-row">
<td class="pl-3">
<a href="{{ route('surat-permintaan.show', $sp) }}" class="no-underline font-semibold"> {{ $sp->nomor_sp }} </a>
<div class="text-slate-500" style="font-size:.72rem;">{{ \Carbon\Carbon::parse($sp->tanggal)->format('d/m/Y') }}</div>
</td>
<td>{{ $sp->cabang->nama_cabang ?? '-' }}</td>
<td><span class="oc-pill bg-{{ $spBadge }}">{{ $spLabel }}</span></td>
<td class="pr-3 text-right">
<a href="{{ route('surat-permintaan.show', $sp) }}" class="oc-action oc-action-outline-secondary oc-action-sm">
<i class="bi bi-eye"></i>
</a>
</td>
</tr>
@empty
<tr>
<td colspan="4" class="text-center text-slate-500 py-4">Tidak ada data</td>
</tr>
@endforelse
</tbody>
</table>
</div>
<div class="flex justify-center items-center gap-1 py-2 px-3" id="pag-sp"></div>
</div>
</div>
</div>
</div>
<script>
var ocStatusLabels = {
	ditolak: 'Ditolak',
	diajukan: 'Diajukan',
	draft: 'Draft'
};

var ocStatusColors = {
	ditolak: '#ef4444',
	diajukan: '#14b8a6',
	draft: '#6366f1'
};

var ocLegendStyle = {
	position: 'bottom',
	labels: {
		boxWidth: 11,
		usePointStyle: true,
		pointStyle: 'circle',
		padding: 14,
		color: '#64748b',
		font: {
			size: 11,
			family: 'Manrope, Segoe UI, sans-serif'
		}
	}
};

var ocTooltipStyle = {
	backgroundColor: 'rgba(15,23,42,.92)',
	titleColor: '#f8fafc',
	bodyColor: '#e2e8f0',
	borderColor: 'rgba(148,163,184,.35)',
	borderWidth: 1,
	padding: 10,
	cornerRadius: 8,
	displayColors: true
};

function initOcCharts() {
	if (typeof Chart === 'undefined') {
		return;
	}

	Chart.defaults.font.family = 'Manrope, Segoe UI, sans-serif';
	Chart.defaults.color = '#64748b';

	const trendEl = document.getElementById('ocTrendChart');
	if (trendEl) {
		if (trendEl._chart) {
			trendEl._chart.destroy();
		}

		const trendCtx = trendEl.getContext('2d');
		trendEl._chart = new Chart(trendCtx, {
			type: 'line',
			data: {
				labels: @json($chart_month_labels),
				datasets: [
					{
						label: 'Surat Permintaan',
						data: @json($chart_sp_trend),
						borderColor: '#3b82f6',
						backgroundColor: 'rgba(59,130,246,.14)',
						pointBackgroundColor: '#3b82f6',
						pointRadius: 3.5,
						pointHoverRadius: 4.5,
						borderWidth: 2.4,
						tension: 0.35,
						fill: true
					},
					{
						label: 'Surat Jalan',
						data: @json($chart_sj_trend),
						borderColor: '#10b981',
						backgroundColor: 'rgba(16,185,129,.08)',
						pointBackgroundColor: '#10b981',
						pointRadius: 3.2,
						pointHoverRadius: 4.4,
						borderWidth: 2.2,
						tension: 0.35,
						fill: false
					}
				]
			},
			options: {
				responsive: true,
				maintainAspectRatio: true,
				plugins: {
					legend: ocLegendStyle,
					tooltip: ocTooltipStyle
				},
				scales: {
					y: {
						beginAtZero: true,
						ticks: { precision: 0 },
						grid: { color: 'rgba(148,163,184,.15)' },
						border: { display: false }
					},
					x: {
						grid: { display: false },
						border: { display: false }
					}
				}
			}
		});
	}

	const spStatusEl = document.getElementById('ocSpStatusChart');
	if (spStatusEl) {
		if (spStatusEl._chart) {
			spStatusEl._chart.destroy();
		}

		const rawStatusData = @json($chart_sp_by_status);
		const statusFocusKeys = ['ditolak', 'diajukan', 'draft'];
		const statusData = statusFocusKeys.map(function (status) {
			const found = rawStatusData.find(function (item) {
				return item.status === status;
			});

			return {
				status: status,
				total: found ? Number(found.total) : 0
			};
		});

		spStatusEl._chart = new Chart(spStatusEl.getContext('2d'), {
			type: 'doughnut',
			data: {
				labels: statusData.map(d => ocStatusLabels[d.status] || d.status),
				datasets: [
					{
						data: statusData.map(d => d.total),
						backgroundColor: statusData.map(d => ocStatusColors[d.status] || '#94a3b8'),
						borderColor: '#ffffff',
						borderWidth: 3,
						hoverOffset: 6
					}
				]
			},
			options: {
				responsive: true,
				maintainAspectRatio: true,
				cutout: '64%',
				plugins: {
					legend: ocLegendStyle,
					tooltip: ocTooltipStyle
				}
			}
		});
	}
}

function scheduleOcChartsInit(attempt) {
	var currentAttempt = attempt || 0;
	if (typeof Chart === 'undefined') {
		if (currentAttempt < 30) {
			setTimeout(function () {
				scheduleOcChartsInit(currentAttempt + 1);
			}, 120);
		}
		return;
	}

	initOcCharts();
}

function bindDashboardClickCards() {
	document.querySelectorAll('.dashboard-click-tile[data-href]').forEach(function (card) {
		if (card.dataset.boundClick === '1') {
			return;
		}

		card.dataset.boundClick = '1';
		card.addEventListener('click', function () {
			var href = card.getAttribute('data-href');
			if (href) {
				window.location.href = href;
			}
		});
	});
}

function ocPaginate(rowSelector, pagId, perPage) {
	const rows = Array.from(document.querySelectorAll(rowSelector));
	if (rows.length === 0) return;

	const total = rows.length;
	const totalPages = Math.ceil(total / perPage);
	let cur = 1;

	function render() {
		rows.forEach((r, i) => {
			r.style.display = (i >= (cur - 1) * perPage && i < cur * perPage) ? '' : 'none';
		});

		const pag = document.getElementById(pagId);
		pag.innerHTML = '';

		const prev = document.createElement('button');
		prev.className = 'oc-action oc-action-sm oc-action-outline-secondary' + (cur === 1 ? ' disabled' : '');
		prev.style.cssText = 'padding:2px 8px;font-size:.75rem;';
		prev.innerHTML = '<i class="bi bi-chevron-left"></i>';
		prev.onclick = () => {
			if (cur > 1) {
				cur--;
				render();
			}
		};
		pag.appendChild(prev);

		for (let p = 1; p <= totalPages; p++) {
			const btn = document.createElement('button');
			btn.className = 'oc-action oc-action-sm ' + (p === cur ? 'oc-action-primary' : 'oc-action-outline-secondary');
			btn.style.cssText = 'padding:2px 9px;font-size:.75rem;min-width:30px;';
			btn.textContent = p;
			btn.onclick = ((_p) => () => {
				cur = _p;
				render();
			})(p);
			pag.appendChild(btn);
		}

		const next = document.createElement('button');
		next.className = 'oc-action oc-action-sm oc-action-outline-secondary' + (cur === totalPages ? ' disabled' : '');
		next.style.cssText = 'padding:2px 8px;font-size:.75rem;';
		next.innerHTML = '<i class="bi bi-chevron-right"></i>';
		next.onclick = () => {
			if (cur < totalPages) {
				cur++;
				render();
			}
		};
		pag.appendChild(next);
	}

	render();
}

// Run directly — tables are already rendered above
ocPaginate('#tbody-sj .sj-row', 'pag-sj', 5);
ocPaginate('#tbody-sp .sp-row', 'pag-sp', 5);
bindDashboardClickCards();
scheduleOcChartsInit();
</script>

</div>

{{-- Modal Konfirmasi Teruskan ke Manager --}}
<div id="forwardModal" style="display:none;position:fixed;inset:0;z-index:9999;">
{{-- backdrop --}}
<div onclick="closeForwardModal()" style="position:absolute;inset:0;background:rgba(15,23,42,.45);backdrop-filter:blur(3px);"></div>

{{-- panel --}}
<div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:100%;max-width:420px;padding:0 16px;">
<div style="background:#fff;border-radius:18px;box-shadow:0 24px 60px rgba(0,0,0,.18);overflow:hidden;animation:fmSlideUp .22s cubic-bezier(.4,0,.2,1);"> {{-- header strip --}} <div style="height:4px;background:linear-gradient(90deg,#f59e0b,#ef4444);"></div> {{-- body --}} <div style="padding:28px 28px 8px;">
<div style="display:flex;align-items:center;gap:14px;margin-bottom:16px;">
<div style="width:44px;height:44px;border-radius:12px;background:#fff8ed;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#d97706" viewBox="0 0 16 16">
<path d="M15.854.146a.5.5 0 0 1 .11.54l-5.819 14.547a.75.75 0 0 1-1.329.124l-3.178-4.995L.643 7.184a.75.75 0 0 1 .124-1.33L15.314.037a.5.5 0 0 1 .54.11ZM6.636 10.07l2.761 4.338L14.13 2.576zm6.787-8.201L2.033 6.565l4.338 2.761z"/>
</svg>
</div>
<div>
<div style="font-size:.72rem;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:#94a3b8;margin-bottom:2px;">Konfirmasi Tindakan</div>
<div style="font-size:1.05rem;font-weight:700;color:#0f172a;">Teruskan ke Manager?</div>
</div>
</div>
<div style="background:#f8fafc;border-radius:10px;padding:14px 16px;margin-bottom:20px;">
<div style="font-size:.75rem;color:#64748b;margin-bottom:4px;">Surat Permintaan</div>
<div id="fmNomor" style="font-size:.95rem;font-weight:700;color:#d97706;"></div>
<div id="fmCabang" style="font-size:.8rem;color:#475569;margin-top:2px;"></div>
</div>
<p style="font-size:.85rem;color:#475569;margin:0 0 24px;line-height:1.6;"> SP ini akan diteruskan ke <strong>Manager</strong> untuk mendapatkan approval. Pastikan data sudah benar sebelum melanjutkan. </p>
</div> {{-- footer --}} <div style="padding:0 28px 24px;display:flex;gap:10px;">
<button onclick="closeForwardModal()" style="flex:1;padding:11px;border:1.5px solid #e2e8f0;border-radius:10px;background:#fff;color:#64748b;font-size:.875rem;font-weight:600;cursor:pointer;transition:all .15s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#fff'"> Batal </button>
<button id="fmConfirmBtn" onclick="submitForwardForm()" style="flex:2;padding:11px;border:none;border-radius:10px;background:linear-gradient(135deg,#f59e0b,#d97706);color:#fff;font-size:.875rem;font-weight:600;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:all .15s;box-shadow:0 4px 14px rgba(217,119,6,.35);" onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 6px 20px rgba(217,119,6,.45)'" onmouseout="this.style.transform='';this.style.boxShadow='0 4px 14px rgba(217,119,6,.35)'">
<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" viewBox="0 0 16 16">
<path d="M15.854.146a.5.5 0 0 1 .11.54l-5.819 14.547a.75.75 0 0 1-1.329.124l-3.178-4.995L.643 7.184a.75.75 0 0 1 .124-1.33L15.314.037a.5.5 0 0 1 .54.11ZM6.636 10.07l2.761 4.338L14.13 2.576zm6.787-8.201L2.033 6.565l4.338 2.761z"/>
</svg> Ya, Teruskan ke Manager </button>
</div>
</div>
</div>
</div>
<style>
@keyframes fmSlideUp {
	from {
		opacity: 0;
		transform: translateY(18px) scale(.97);
	}

	to {
		opacity: 1;
		transform: translateY(0) scale(1);
	}
}

@keyframes spin {
	to {
		transform: rotate(360deg);
	}
}

.dashboard-click-tile {
	cursor: pointer;
	transition: transform .16s ease, box-shadow .16s ease;
}

.dashboard-click-tile:hover {
	transform: translateY(-2px);
	box-shadow: 0 12px 26px rgba(15, 23, 42, .14) !important;
}
</style>

<script>
var _fmFormId = null;

function openForwardModal(id, nomor, cabang) {
	_fmFormId = id;
	document.getElementById('fmNomor').textContent = nomor;
	document.getElementById('fmCabang').textContent = cabang;
	document.getElementById('forwardModal').style.display = 'block';
	document.body.style.overflow = 'hidden';
}

function closeForwardModal() {
	document.getElementById('forwardModal').style.display = 'none';
	document.body.style.overflow = '';
	_fmFormId = null;
}

function submitForwardForm() {
	if (!_fmFormId) return;

	var btn = document.getElementById('fmConfirmBtn');
	btn.disabled = true;
	btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" viewBox="0 0 16 16" style="animation:spin .7s linear infinite"><path d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z"/></svg> Memproses...';
	document.getElementById('forward-form-' + _fmFormId).submit();
}

document.addEventListener('keydown', function (e) {
	if (e.key === 'Escape') closeForwardModal();
});
</script>

@endsection








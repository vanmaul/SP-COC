@extends('layouts.app')

@section('title', 'Detail Surat Permintaan')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <h2 class="text-2xl font-bold tracking-tight text-slate-900"><i class="bi bi-file-earmark-text text-blue-600"></i> Detail Surat Permintaan</h2>
        <a href="{{ route('surat-permintaan.index') }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div class="lg:col-span-8 space-y-6">
            <div class="rounded-2xl border border-blue-100 bg-white/90 shadow-sm">
                <div class="border-b border-blue-100 bg-blue-600 px-5 py-3 text-white">
                    <h5 class="mb-0 text-sm font-semibold uppercase tracking-wide">Informasi Surat Permintaan</h5>
                </div>
                <div class="p-5">
                    <div class="mb-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <strong class="block text-sm font-semibold text-slate-700">Nomor SP:</strong>
                            <p class="mt-1 text-slate-900">{{ $suratPermintaan->nomor_sp }}</p>
                        </div>
                        <div>
                            <strong class="block text-sm font-semibold text-slate-700">Status:</strong>
                            <p class="mt-1">
                                @php
                                    $statusClass = match($suratPermintaan->status) {
                                        'draft' => 'bg-slate-100 text-slate-700 border-slate-200',
                                        'diajukan' => 'bg-cyan-100 text-cyan-700 border-cyan-200',
                                        'disetujui_kepala_cabang' => 'bg-blue-100 text-blue-700 border-blue-200',
                                        'disetujui_ra' => 'bg-blue-100 text-blue-700 border-blue-200',
                                        'disetujui_manager' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                        'diproses_oc' => 'bg-cyan-100 text-cyan-700 border-cyan-200',
                                        'selesai' => 'bg-slate-800 text-white border-slate-800',
                                        'dalam_proses_approval' => 'bg-amber-100 text-amber-700 border-amber-200',
                                        'disetujui' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                        'ditolak' => 'bg-rose-100 text-rose-700 border-rose-200',
                                        'revisi' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                                        'dibatalkan' => 'bg-slate-800 text-white border-slate-800',
                                        default => 'bg-slate-100 text-slate-700 border-slate-200'
                                    };
                                    $statusLabel = match($suratPermintaan->status) {
                                        'disetujui_kepala_cabang' => 'Disetujui Kepala Cabang',
                                        'disetujui_ra'            => 'Disetujui SPV Report Analyst',
                                        'disetujui_manager'       => 'Disetujui Manager',
                                        'diproses_oc'             => 'Diproses OC',
                                        default                   => ucwords(str_replace('_', ' ', $suratPermintaan->status))
                                    };
                                @endphp
                                <span class="inline-flex items-center rounded-full border px-2.5 py-1 text-xs font-semibold {{ $statusClass }}">{{ $statusLabel }}</span>
                            </p>
                        </div>
                    </div>
                    
                    <div class="mb-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <strong class="block text-sm font-semibold text-slate-700">Tanggal:</strong>
                            <p class="mt-1 text-slate-900">{{ \Carbon\Carbon::parse($suratPermintaan->tanggal)->format('d F Y') }}</p>
                        </div>
                        <div>
                            <strong class="block text-sm font-semibold text-slate-700">Tanggal Dibutuhkan:</strong>
                            <p class="mt-1 text-slate-900">{{ $suratPermintaan->tanggal_dibutuhkan ? \Carbon\Carbon::parse($suratPermintaan->tanggal_dibutuhkan)->format('d F Y') : '-' }}</p>
                        </div>
                    </div>

                    <div class="mb-4">
                        <strong class="block text-sm font-semibold text-slate-700">Cabang:</strong>
                        <p class="mt-1 text-slate-900">{{ $suratPermintaan->cabang?->nama_cabang ?? '-' }}</p>
                    </div>

                    <div class="mb-4">
                        <strong class="block text-sm font-semibold text-slate-700">Keperluan:</strong>
                        <p class="mt-1 text-slate-900">{{ $suratPermintaan->keperluan ?? '-' }}</p>
                    </div>

                    <div class="mb-4">
                        <strong class="block text-sm font-semibold text-slate-700">Catatan:</strong>
                        <p class="mt-1 text-slate-900">{{ $suratPermintaan->catatan ?? '-' }}</p>
                    </div>

                    {{-- Catatan dari proses approval --}}
                    @if($suratPermintaan->alasan_penolakan || $suratPermintaan->catatan_revisi || $suratPermintaan->catatan_kepala_cabang || $suratPermintaan->catatan_ra || $suratPermintaan->catatan_manager)
                    <hr class="my-4 border-slate-200">
                    <h6 class="mb-3 text-xs font-semibold uppercase tracking-wide text-slate-500"><i class="bi bi-chat-left-text me-1"></i> Catatan Proses Approval</h6>

                    @if($suratPermintaan->alasan_penolakan)
                    <div class="mb-2 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-800">
                        <strong class="small"><i class="bi bi-x-circle me-1"></i>Alasan Penolakan:</strong>
                        <div class="mt-1">{{ $suratPermintaan->alasan_penolakan }}</div>
                    </div>
                    @endif

                    @if($suratPermintaan->catatan_revisi)
                    <div class="mb-2 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-800">
                        <strong class="small"><i class="bi bi-arrow-counterclockwise me-1"></i>Catatan Revisi:</strong>
                        <div class="mt-1">{{ $suratPermintaan->catatan_revisi }}</div>
                    </div>
                    @endif

                    @if($suratPermintaan->catatan_kepala_cabang)
                    <div class="mb-2 rounded-lg border border-cyan-200 bg-cyan-50 px-3 py-2 text-sm text-cyan-800">
                        <strong class="small"><i class="bi bi-person-badge me-1"></i>Catatan Kepala Cabang:</strong>
                        <div class="mt-1">{{ $suratPermintaan->catatan_kepala_cabang }}</div>
                    </div>
                    @endif

                    @if($suratPermintaan->catatan_ra)
                    <div class="mb-2 rounded-lg border border-cyan-200 bg-cyan-50 px-3 py-2 text-sm text-cyan-800">
                        <strong class="small"><i class="bi bi-clipboard-check me-1"></i>Catatan SPV Report Analyst:</strong>
                        <div class="mt-1">{{ $suratPermintaan->catatan_ra }}</div>
                    </div>
                    @endif

                    @if($suratPermintaan->catatan_manager)
                    <div class="mb-2 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-sm text-emerald-800">
                        <strong class="small"><i class="bi bi-person-check me-1"></i>Catatan Manager:</strong>
                        <div class="mt-1">{{ $suratPermintaan->catatan_manager }}</div>
                    </div>
                    @endif
                    @endif
                </div>
            </div>

            <div class="rounded-2xl border border-cyan-100 bg-white/90 shadow-sm">
                <div class="border-b border-cyan-100 bg-cyan-600 px-5 py-3 text-white">
                    <h5 class="mb-0 text-sm font-semibold uppercase tracking-wide">Detail Barang</h5>
                </div>
                <div class="p-5">
                    <div class="overflow-x-auto rounded-xl border border-slate-200">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">No</th>
                                    <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Kode Barang</th>
                                    <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Nama Barang</th>
                                    <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Jenis</th>
                                    <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Jumlah</th>
                                    <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Satuan</th>
                                    <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @foreach($suratPermintaan->details as $index => $detail)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-3 py-2">{{ $index + 1 }}</td>
                                    <td class="px-3 py-2">{{ $detail->barang->kode_barang ?? '-' }}</td>
                                    <td class="px-3 py-2">{{ $detail->barang->nama_barang ?? '-' }}</td>
                                    <td class="px-3 py-2">
                                        @if(($detail->barang->jenis ?? '') === 'material_promosi')
                                            <span class="inline-flex rounded-full border border-violet-200 bg-violet-100 px-2 py-0.5 text-xs font-medium text-violet-700">Material Promosi</span>
                                        @else
                                            <span class="inline-flex rounded-full border border-slate-200 bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-700">ATK</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2">{{ number_format($detail->qty_diminta, 0, ',', '.') }}</td>
                                    <td class="px-3 py-2">{{ $detail->barang->satuan->nama_satuan ?? '-' }}</td>
                                    <td class="px-3 py-2">{{ $detail->keterangan ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-4">
            <div class="rounded-2xl border border-slate-200 bg-white/90 shadow-sm mb-4">
                <div class="border-b border-slate-200 bg-slate-700 px-5 py-3 text-white">
                    <h5 class="mb-0 text-sm font-semibold uppercase tracking-wide">Aksi</h5>
                </div>
                <div class="p-5">
                    <div class="grid gap-2">
                        <a href="{{ route('surat-permintaan.print', $suratPermintaan) }}" target="_blank" class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 ajax-optout" data-no-ajax>
                            <i class="bi bi-printer"></i> Print
                        </a>
                        
                        @if($suratPermintaan->status == 'draft')
                            <a href="{{ route('surat-permintaan.edit', $suratPermintaan) }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-amber-200 bg-amber-50 px-4 py-2 text-sm font-semibold text-amber-700 hover:bg-amber-100">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <button type="button" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700" data-bs-toggle="modal" data-bs-target="#submitModal">
                                <i class="bi bi-send"></i> Ajukan
                            </button>
                            <button type="button" class="mt-1 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        @endif

                        @if(in_array($suratPermintaan->status, ['diajukan', 'dalam_proses_approval']) && ($suratPermintaan->user_id == Auth::id() || Auth::user()->isSuperAdmin()))
                            <button type="button" class="inline-flex items-center justify-center gap-2 rounded-lg border border-amber-200 bg-amber-50 px-4 py-2 text-sm font-semibold text-amber-700 hover:bg-amber-100" data-bs-toggle="modal" data-bs-target="#revisiModal">
                                <i class="bi bi-arrow-counterclockwise"></i> Tarik untuk Revisi
                            </button>
                            <button type="button" class="inline-flex items-center justify-center gap-2 rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700" data-bs-toggle="modal" data-bs-target="#cancelModal">
                                <i class="bi bi-x-circle"></i> Batalkan
                            </button>
                        @endif

                        @if($suratPermintaan->status == 'revisi' && ($suratPermintaan->user_id == Auth::id() || Auth::user()->isSuperAdmin()))
                            <a href="{{ route('surat-permintaan.edit', $suratPermintaan) }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-amber-200 bg-amber-50 px-4 py-2 text-sm font-semibold text-amber-700 hover:bg-amber-100">
                                <i class="bi bi-pencil"></i> Edit & Ajukan Kembali
                            </a>
                        @endif

                        {{-- Super Admin: Edit any SP --}}
                        @if(Auth::user()->isSuperAdmin() && !in_array($suratPermintaan->status, ['draft', 'revisi']))
                            <a href="{{ route('surat-permintaan.edit', $suratPermintaan) }}" class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-amber-300 bg-white px-4 py-2 text-sm font-semibold text-amber-700 hover:bg-amber-50">
                                <i class="bi bi-pencil-square me-1"></i> Edit (Admin)
                            </a>
                        @endif

                        {{-- Approval Buttons for Kepala Cabang --}}
                        @if(Auth::user()->hasRole(['super_admin', 'kepala_cabang']) && in_array($suratPermintaan->status, ['diajukan']))
                            <div class="mt-2 border-t border-slate-200 pt-3">
                                <h6 class="mb-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Approval Kepala Cabang</h6>
                                <button type="button" class="mb-2 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700" data-bs-toggle="modal" data-bs-target="#approveKepalaCabangModal">
                                    <i class="bi bi-check-circle"></i> Setujui
                                </button>
                                <button type="button" class="mb-2 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600" data-bs-toggle="modal" data-bs-target="#reviseKepalaCabangModal">
                                    <i class="bi bi-arrow-counterclockwise"></i> Minta Revisi
                                </button>
                                <button type="button" class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-rose-300 bg-white px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50" data-bs-toggle="modal" data-bs-target="#rejectKepalaCabangModal">
                                    <i class="bi bi-x-circle"></i> Tolak
                                </button>
                            </div>
                        @endif

                        {{-- Approval Buttons for SPV Report Analyst --}}
                        @if(Auth::user()->hasRole(['super_admin', 'kepala_report_analyst']) && $suratPermintaan->status == 'disetujui_kepala_cabang')
                            <div class="mt-2 border-t border-slate-200 pt-3">
                                <h6 class="mb-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Approval SPV Report Analyst</h6>
                                <button type="button" class="mb-2 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700" data-bs-toggle="modal" data-bs-target="#approveRAModal">
                                    <i class="bi bi-check-circle"></i> Setujui
                                </button>
                                <button type="button" class="mb-2 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600" data-bs-toggle="modal" data-bs-target="#reviseRAModal">
                                    <i class="bi bi-arrow-counterclockwise"></i> Minta Revisi
                                </button>
                                <button type="button" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700" data-bs-toggle="modal" data-bs-target="#rejectRAModal">
                                    <i class="bi bi-x-circle"></i> Tolak
                                </button>
                            </div>
                        @endif

                        {{-- Approval Buttons for Manager --}}
                        @if(Auth::user()->hasRole(['super_admin', 'manager']) && $suratPermintaan->status == 'disetujui_ra')
                            <div class="mt-2 border-t border-slate-200 pt-3">
                                <h6 class="mb-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Approval Manager</h6>
                                @if($suratPermintaan->forwarded_to_manager_at)
                                    <div class="mb-2 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs text-emerald-800">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Diteruskan oleh Staff OC pada {{ \Carbon\Carbon::parse($suratPermintaan->forwarded_to_manager_at)->isoFormat('D MMM Y, HH:mm') }}
                                    </div>
                                    <button type="button" class="mb-2 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700" data-bs-toggle="modal" data-bs-target="#approveManagerModal">
                                        <i class="bi bi-check-circle"></i> Setujui
                                    </button>
                                    <button type="button" class="mb-2 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600" data-bs-toggle="modal" data-bs-target="#reviseManagerModal">
                                        <i class="bi bi-arrow-counterclockwise"></i> Minta Revisi
                                    </button>
                                    <button type="button" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700" data-bs-toggle="modal" data-bs-target="#rejectManagerModal">
                                        <i class="bi bi-x-circle"></i> Tolak
                                    </button>
                                @else
                                    <div class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-800">
                                        <i class="bi bi-hourglass-split me-1"></i>
                                        Menunggu Staff OC meneruskan SP ini ke Manager.
                                    </div>
                                @endif
                            </div>
                        @endif

                        {{-- Staff OC Actions --}}
                        @if(Auth::user()->hasRole(['super_admin', 'staff_oc']))
                            @if($suratPermintaan->status == 'disetujui_ra')
                                <div class="mt-2 border-t border-slate-200 pt-3">
                                    <h6 class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Aksi Staff OC</h6>
                                    @if($suratPermintaan->forwarded_to_manager_at)
                                        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs text-emerald-800">
                                            <i class="bi bi-check-circle me-1"></i>
                                            Sudah diteruskan ke Manager pada {{ \Carbon\Carbon::parse($suratPermintaan->forwarded_to_manager_at)->isoFormat('D MMM Y, HH:mm') }}
                                        </div>
                                    @else
                                        <p class="mb-2 text-xs text-slate-500">SP telah disetujui SPV Report Analyst, teruskan ke Manager untuk approval.</p>
                                        <button type="button" class="mb-2 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-700" data-bs-toggle="modal" data-bs-target="#forwardToManagerModal">
                                            <i class="bi bi-arrow-right-circle"></i> Teruskan ke Manager
                                        </button>
                                        <button type="button" class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-rose-300 bg-white px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50" data-bs-toggle="modal" data-bs-target="#rejectStaffOCModal">
                                            <i class="bi bi-x-circle"></i> Tolak
                                        </button>
                                    @endif
                                </div>
                            @elseif(in_array($suratPermintaan->status, ['disetujui', 'disetujui_manager', 'diproses_oc']))
                                <div class="mt-2 border-t border-slate-200 pt-3">
                                    <h6 class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Aksi Staff OC</h6>
                                    <p class="mb-2 text-xs text-slate-500">SP telah disetujui Manager, buat Surat Jalan.</p>
                                    <a href="{{ route('surat-jalan.create') }}?sp_id={{ $suratPermintaan->id }}" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                                        <i class="bi bi-truck"></i> Buat Surat Jalan
                                    </a>
                                </div>
                            @endif
                        @endif

                        {{-- Super Admin: Delete Anytime --}}
                        @if(Auth::user()->hasRole('super_admin') && $suratPermintaan->status != 'draft')
                            <div class="mt-2 border-t border-slate-200 pt-3">
                                <button type="button" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700" data-bs-toggle="modal" data-bs-target="#deleteAdminModal">
                                    <i class="bi bi-trash"></i> Hapus (Admin)
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white/90 shadow-sm">
                <div class="border-b border-slate-200 bg-slate-50 px-5 py-3">
                    <h5 class="mb-0 text-sm font-semibold text-slate-700"><i class="bi bi-paperclip mr-2"></i>Attachments</h5>
                </div>
                <div class="p-4">
                    @include('components.attachments', [
                        'attachments' => $suratPermintaan->attachments,
                        'attachableType' => 'App\Models\SuratPermintaan',
                        'attachableId' => $suratPermintaan->id,
                        'canUpload' => in_array($suratPermintaan->status, ['draft', 'diajukan']),
                        'canDelete' => in_array($suratPermintaan->status, ['draft', 'diajukan'])
                    ])
                </div>
            </div>

            @if($signatures->count() > 0)
            <div class="rounded-2xl border border-slate-200 bg-white/90 shadow-sm">
                <div class="border-b border-slate-200 bg-slate-800 px-5 py-3 text-white">
                    <h5 class="mb-0 text-sm font-semibold"><i class="bi bi-shield-check mr-2"></i>Tanda Tangan Digital</h5>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach($signatures as $sig)
                    <div class="flex gap-3 p-4">
                        <div class="shrink-0">
                            {!! QrCode::size(64)->generate($sig->verify_url) !!}
                        </div>
                        <div class="min-w-0 text-xs leading-relaxed">
                            <div class="font-semibold text-slate-900">{{ $sig->role_display }}</div>
                            <div class="text-slate-700">{{ $sig->user?->name ?? 'Pengguna tidak ditemukan' }}</div>
                            <div class="text-slate-500">{{ $sig->signed_at->isoFormat('D MMM Y, HH:mm') }}</div>
                            <div class="mt-1">
                                @if($sig->action === 'signed')
                                <span class="inline-flex rounded-full border border-blue-200 bg-blue-50 px-2 py-0.5 text-[11px] font-semibold text-blue-700">Ditandatangani</span>
                                @else
                                <span class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">Disetujui</span>
                                @endif
                            </div>
                            <div class="mt-1">
                                <a class="ajax-optout text-[11px] text-slate-500 hover:text-slate-700" data-no-ajax href="{{ $sig->verify_url }}" target="_blank"><i class="bi bi-box-arrow-up-right"></i> Verifikasi</a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Approve RA Modal --}}
<div class="modal fade" id="approveRAModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('surat-permintaan.approve-ra', $suratPermintaan) }}" method="POST">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Setujui Surat Permintaan (SPV Report Analyst)</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Anda yakin ingin menyetujui Surat Permintaan ini sebagai SPV Report Analyst?</p>
                    <div class="mb-3">
                        <label class="form-label">Catatan (Opsional)</label>
                        <textarea name="catatan" class="form-control" rows="3" placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Setujui
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Revise RA Modal --}}
<div class="modal fade" id="reviseRAModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('surat-permintaan.revise', $suratPermintaan) }}" method="POST">
                @csrf
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title">Minta Revisi (SPV Report Analyst)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Surat Permintaan akan dikembalikan ke pembuat untuk direvisi.</p>
                    <div class="mb-3">
                        <label class="form-label">Catatan Revisi <span class="text-danger">*</span></label>
                        <textarea name="catatan_revisi" class="form-control" rows="3" required placeholder="Jelaskan apa yang perlu direvisi..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-arrow-counterclockwise"></i> Minta Revisi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Reject RA Modal --}}
<div class="modal fade" id="rejectRAModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('surat-permintaan.reject', $suratPermintaan) }}" method="POST">
                @csrf
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Tolak Surat Permintaan (SPV Report Analyst)</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-danger"><strong>Peringatan!</strong></p>
                    <p>Anda yakin ingin menolak Surat Permintaan ini?</p>
                    <div class="mb-3">
                        <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea name="alasan_penolakan" class="form-control" rows="3" required placeholder="Jelaskan alasan penolakan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-circle"></i> Tolak
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Approve Manager Modal --}}
<div class="modal fade" id="approveManagerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('surat-permintaan.approve-manager', $suratPermintaan) }}" method="POST">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Setujui Surat Permintaan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Anda yakin ingin menyetujui Surat Permintaan ini?</p>
                    <div class="mb-3">
                        <label class="form-label">Catatan (Opsional)</label>
                        <textarea name="catatan" class="form-control" rows="3" placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Setujui
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Revise Manager Modal --}}
<div class="modal fade" id="reviseManagerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('surat-permintaan.revise', $suratPermintaan) }}" method="POST">
                @csrf
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title">Minta Revisi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Surat Permintaan akan dikembalikan ke pembuat untuk direvisi.</p>
                    <div class="mb-3">
                        <label class="form-label">Catatan Revisi <span class="text-danger">*</span></label>
                        <textarea name="catatan_revisi" class="form-control" rows="3" required placeholder="Jelaskan apa yang perlu direvisi..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-arrow-counterclockwise"></i> Minta Revisi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Reject Manager Modal --}}
<div class="modal fade" id="rejectManagerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('surat-permintaan.reject', $suratPermintaan) }}" method="POST">
                @csrf
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Tolak Surat Permintaan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-danger"><strong>Peringatan!</strong></p>
                    <p>Anda yakin ingin menolak Surat Permintaan ini?</p>
                    <div class="mb-3">
                        <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea name="alasan_penolakan" class="form-control" rows="3" required placeholder="Jelaskan alasan penolakan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-circle"></i> Tolak
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Revisi Modal --}}
<div class="modal fade" id="revisiModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('surat-permintaan.cancel-for-revision', $suratPermintaan) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tarik untuk Revisi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Anda yakin ingin menarik Surat Permintaan ini untuk dilakukan revisi?</p>
                    <p class="text-muted">Status akan berubah menjadi <strong>Revisi</strong> dan Anda dapat mengedit kembali.</p>
                    <div class="mb-3">
                        <label class="form-label">Alasan Revisi <span class="text-danger">*</span></label>
                        <textarea name="alasan" class="form-control" rows="3" required placeholder="Jelaskan alasan revisi..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-arrow-counterclockwise"></i> Tarik untuk Revisi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Cancel Modal --}}
<div class="modal fade" id="cancelModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('surat-permintaan.cancel', $suratPermintaan) }}" method="POST">
                @csrf
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Batalkan Surat Permintaan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-danger"><strong>Peringatan!</strong></p>
                    <p>Anda yakin ingin membatalkan Surat Permintaan ini? Tindakan ini tidak dapat dibatalkan.</p>
                    <p class="text-muted">Status akan berubah menjadi <strong>Dibatalkan</strong>.</p>
                    <div class="mb-3">
                        <label class="form-label">Alasan Pembatalan <span class="text-danger">*</span></label>
                        <textarea name="alasan" class="form-control" rows="3" required placeholder="Jelaskan alasan pembatalan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-circle"></i> Ya, Batalkan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Reject Staff OC Modal --}}
<div class="modal fade" id="rejectStaffOCModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('surat-permintaan.reject', $suratPermintaan) }}" method="POST">
                @csrf
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Tolak Surat Permintaan (Staff OC)</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-danger"><strong>Peringatan!</strong></p>
                    <p>Anda yakin ingin menolak Surat Permintaan ini?</p>
                    <div class="mb-3">
                        <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea name="alasan_penolakan" class="form-control" rows="3" required placeholder="Jelaskan alasan penolakan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-circle"></i> Tolak
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Forward to Manager Modal --}}
<div class="modal fade" id="forwardToManagerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('surat-permintaan.forward-to-manager', $suratPermintaan) }}" method="POST">
                @csrf
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-arrow-right-circle"></i> Teruskan ke Manager
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> 
                        <strong>Informasi</strong>
                    </div>
                    <p>SP <strong>{{ $suratPermintaan->nomor_sp }}</strong> telah disetujui oleh:</p>
                    <ul class="mb-3">
                        <li>✓ Kepala Cabang</li>
                        <li>✓ SPV Report Analyst</li>
                    </ul>
                    <p>Dengan meneruskan SP ini, Manager akan menerima notifikasi untuk melakukan approval.</p>
                    <p class="mb-0"><strong>Yakin ingin meneruskan ke Manager?</strong></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-info">
                        <i class="bi bi-arrow-right-circle"></i> Ya, Teruskan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Submit Modal --}}
<div class="modal fade" id="submitModal" tabindex="-1" aria-labelledby="submitModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-semibold" id="submitModalLabel">
                    <i class="bi bi-send-check text-success me-2"></i> Konfirmasi Pengajuan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('surat-permintaan.submit', $suratPermintaan) }}" method="POST">
                @csrf
                <div class="modal-body px-4">
                    <p class="text-muted mb-3">Yakin ingin mengajukan surat permintaan ini?</p>
                    
                    <div class="bg-light rounded p-3 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <small class="text-muted d-block">No. SP</small>
                                <strong>{{ $suratPermintaan->nomor_sp }}</strong>
                            </div>
                        </div>
                    </div>

                    <div class="small text-muted">
                        <p class="mb-1"><i class="bi bi-info-circle me-1"></i> Surat akan masuk ke alur approval</p>
                        <p class="mb-1"><i class="bi bi-lock me-1"></i> Tidak dapat diedit setelah diajukan</p>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-send-check me-1"></i> Ya, Ajukan Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Delete Modal (Draft) --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-semibold" id="deleteModalLabel">
                    <i class="bi bi-trash text-danger me-2"></i> Konfirmasi Penghapusan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('surat-permintaan.destroy', $suratPermintaan) }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body px-4">
                    <p class="text-muted mb-3">Yakin ingin menghapus surat permintaan ini?</p>
                    
                    <div class="bg-light rounded p-3 mb-3">
                        <div class="mb-2">
                            <small class="text-muted d-block">No. SP</small>
                            <strong>{{ $suratPermintaan->nomor_sp }}</strong>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted d-block">Tanggal</small>
                            <span>{{ $suratPermintaan->tanggal->format('d/m/Y') }}</span>
                        </div>
                        <div>
                            <small class="text-muted d-block">Keperluan</small>
                            <span>{{ Str::limit($suratPermintaan->keperluan, 60) }}</span>
                        </div>
                    </div>

                    <div class="alert alert-warning border-0 bg-warning bg-opacity-10 py-2 px-3 mb-0">
                        <small class="text-warning-emphasis">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            Data yang dihapus tidak dapat dikembalikan
                        </small>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i> Ya, Hapus
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Delete Admin Modal --}}
<div class="modal fade" id="deleteAdminModal" tabindex="-1" aria-labelledby="deleteAdminModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-semibold" id="deleteAdminModalLabel">
                    <i class="bi bi-shield-exclamation text-danger me-2"></i> Hapus Surat Permintaan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('surat-permintaan.destroy', $suratPermintaan) }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body px-4">
                    <div class="alert alert-danger border-0 bg-danger bg-opacity-10 py-3 px-3 mb-3">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-exclamation-octagon text-danger me-2 mt-1"></i>
                            <div>
                                <strong class="text-danger-emphasis d-block mb-1">Peringatan Super Admin</strong>
                                <small class="text-danger-emphasis">Menghapus surat yang sudah diproses dapat mengganggu integritas data. Tindakan ini tidak dapat dibatalkan.</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-light rounded p-3 mb-3">
                        <div class="row g-2">
                            <div class="col-6">
                                <small class="text-muted d-block">No. SP</small>
                                <strong>{{ $suratPermintaan->nomor_sp }}</strong>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block">Status</small>
                                <span class="badge bg-secondary">{{ $suratPermintaan->status }}</span>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block">Cabang</small>
                                <span>{{ $suratPermintaan->cabang?->nama_cabang ?? '-' }}</span>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block">Tanggal</small>
                                <span>{{ $suratPermintaan->tanggal->format('d/m/Y') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="form-check mb-0">
                        <input class="form-check-input" type="checkbox" id="confirmDeleteAdmin" required>
                        <label class="form-check-label small" for="confirmDeleteAdmin">
                            Saya memahami dan bertanggung jawab atas penghapusan data ini
                        </label>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i> Hapus Permanen
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- Approve Kepala Cabang Modal --}}
<div class="modal fade" id="approveKepalaCabangModal" tabindex="-1" aria-labelledby="approveKepalaCabangModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-semibold" id="approveKepalaCabangModalLabel">
                    <i class="bi bi-check-circle text-success me-2"></i> Setujui Surat Permintaan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('surat-permintaan.approve-kepala-cabang', $suratPermintaan) }}" method="POST">
                @csrf
                <div class="modal-body px-4">
                    <p class="text-muted mb-3">Yakin ingin menyetujui surat permintaan ini?</p>
                    <div class="bg-light rounded p-3 mb-3">
                        <div class="row g-2">
                            <div class="col-6">
                                <small class="text-muted d-block">No. SP</small>
                                <strong>{{ $suratPermintaan->nomor_sp }}</strong>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block">Cabang</small>
                                <span>{{ $suratPermintaan->cabang?->nama_cabang ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="small text-muted">
                        <p class="mb-1"><i class="bi bi-info-circle me-1"></i> Surat akan diteruskan ke SPV Report Analyst untuk approval selanjutnya</p>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle me-1"></i> Ya, Setujui
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Revise Kepala Cabang Modal --}}
<div class="modal fade" id="reviseKepalaCabangModal" tabindex="-1" aria-labelledby="reviseKepalaCabangModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-semibold" id="reviseKepalaCabangModalLabel">
                    <i class="bi bi-arrow-counterclockwise text-warning me-2"></i> Minta Revisi
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('surat-permintaan.revise-kepala-cabang', $suratPermintaan) }}" method="POST">
                @csrf
                <div class="modal-body px-4">
                    <p class="text-muted mb-3">Berikan catatan revisi untuk surat permintaan ini.</p>
                    <div class="mb-3">
                        <label for="catatanRevisiKC" class="form-label fw-semibold small">Catatan Revisi <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="catatanRevisiKC" name="catatan_revisi" rows="4" placeholder="Tuliskan catatan atau perbaikan yang diperlukan..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Kirim Revisi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Reject Kepala Cabang Modal --}}
<div class="modal fade" id="rejectKepalaCabangModal" tabindex="-1" aria-labelledby="rejectKepalaCabangModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-semibold" id="rejectKepalaCabangModalLabel">
                    <i class="bi bi-x-circle text-danger me-2"></i> Tolak Surat Permintaan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('surat-permintaan.reject-kepala-cabang', $suratPermintaan) }}" method="POST">
                @csrf
                <div class="modal-body px-4">
                    <div class="alert alert-danger border-0 bg-danger bg-opacity-10 py-2 px-3 mb-3">
                        <small class="text-danger-emphasis">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            Surat yang ditolak tidak dapat dilanjutkan ke proses approval berikutnya
                        </small>
                    </div>
                    <div class="mb-3">
                        <label for="alasanPenolakanKC" class="form-label fw-semibold small">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="alasanPenolakanKC" name="alasan_penolakan" rows="4" placeholder="Tuliskan alasan penolakan surat permintaan ini..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-circle me-1"></i> Ya, Tolak
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    /* Modern Modal Styling */
    .modal-content {
        border: 1px solid rgba(0, 0, 0, 0.08);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        border-radius: 8px;
    }

    .modal-header {
        padding: 1.25rem 1.5rem;
    }

    .modal-body {
        padding: 1.5rem;
    }

    .modal-footer {
        padding: 1rem 1.5rem;
        background-color: #fafafa;
    }

    .modal-title {
        font-size: 1.125rem;
        color: #1a1a1a;
    }

    /* Clean Typography */
    .modal-body p {
        line-height: 1.6;
        color: #6c757d;
    }

    .modal-body strong {
        color: #212529;
        font-weight: 600;
    }

    .modal-body small {
        font-size: 0.8125rem;
    }

    /* Subtle Buttons */
    .modal-footer .btn {
        padding: 0.5rem 1.25rem;
        font-size: 0.9375rem;
        font-weight: 500;
        border-radius: 6px;
        transition: all 0.15s ease;
    }

    .modal-footer .btn-light {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        color: #6c757d;
    }

    .modal-footer .btn-light:hover {
        background-color: #e9ecef;
        border-color: #dee2e6;
    }

    .modal-footer .btn-success {
        background-color: #198754;
        border: none;
    }

    .modal-footer .btn-success:hover {
        background-color: #157347;
    }

    .modal-footer .btn-danger {
        background-color: #dc3545;
        border: none;
    }

    .modal-footer .btn-danger:hover {
        background-color: #bb2d3b;
    }

    /* Alert Boxes - Subtle */
    .modal-body .alert {
        border: none;
        border-radius: 6px;
        padding: 0.75rem 1rem;
        font-size: 0.875rem;
    }

    .modal-body .alert-warning {
        background-color: rgba(255, 193, 7, 0.08);
        color: #856404;
    }

    .modal-body .alert-danger {
        background-color: rgba(220, 53, 69, 0.08);
        color: #842029;
    }

    /* Info Box */
    .modal-body .bg-light {
        background-color: #f8f9fa !important;
        border: 1px solid #e9ecef;
    }

    /* Checkbox Styling */
    .form-check-input {
        width: 1.125rem;
        height: 1.125rem;
        border: 2px solid #dee2e6;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .form-check-input:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.1);
    }

    .form-check-input:checked {
        background-color: #dc3545;
        border-color: #dc3545;
    }

    .form-check-label {
        cursor: pointer;
        user-select: none;
        color: #495057;
        font-weight: 500;
    }

    /* Backdrop */
    .modal-backdrop.show {
        opacity: 0.5;
    }

    /* Badge */
    .badge {
        font-weight: 500;
        padding: 0.35em 0.65em;
        font-size: 0.8125rem;
    }

    /* Remove default border-top on modal-footer */
    .modal-footer.border-0 {
        border-top: 0 !important;
    }

    /* Icon Styling */
    .modal-title i {
        font-size: 1.125rem;
    }
</style>
@endpush

@push('scripts')
<script>
    function initSuratPermintaanShowPage() {
        // Validate admin delete checkbox
        const deleteAdminModal = document.getElementById('deleteAdminModal');
        if (deleteAdminModal) {
            const adminDeleteForm = deleteAdminModal.querySelector('form');
            if (adminDeleteForm && adminDeleteForm.dataset.bound !== '1') {
                adminDeleteForm.addEventListener('submit', function(e) {
                    const checkbox = document.getElementById('confirmDeleteAdmin');
                    if (!checkbox || !checkbox.checked) {
                        e.preventDefault();
                        alert('Mohon centang kotak konfirmasi terlebih dahulu');
                    }
                });
                adminDeleteForm.dataset.bound = '1';
            }
        }
    }

    document.addEventListener('DOMContentLoaded', initSuratPermintaanShowPage);
    document.addEventListener('cocms:page-loaded', initSuratPermintaanShowPage);
</script>
@endpush


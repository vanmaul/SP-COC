@extends('layouts.app')

@section('title', 'Manajemen Stok')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0 fw-bold"><i class="bi bi-boxes me-2 text-info"></i>Manajemen Stok</h2>
            <small class="text-muted">Kelola stok barang — tambah, kurangi, adjustment</small>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#bulkInputModal">
                <i class="bi bi-plus-square me-1"></i> Input Barang
            </button>
            <a href="{{ route('stok.print', request()->only(['jenis', 'search', 'kategori_id', 'low_stock'])) }}" class="btn btn-outline-secondary btn-sm ajax-optout" data-no-ajax target="_blank">
                <i class="bi bi-printer me-1"></i> Print
            </a>
            <a href="{{ route('laporan.stok.export') }}" class="btn btn-success btn-sm ajax-optout" data-no-ajax>
                <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
            </a>
        </div>
    </div>

    {{-- Tabs ATK / Material Promosi --}}
    <ul class="nav nav-tabs mb-3">
        <li class="nav-item">
            <a class="nav-link {{ $jenis=='atk' ? 'active fw-semibold' : 'text-muted' }}"
               href="{{ route('stok.index') }}?jenis=atk">
                <i class="bi bi-pen me-1"></i> ATK
                <span class="badge {{ $jenis=='atk' ? 'bg-primary' : 'bg-secondary' }} ms-1">{{ $countAtk }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $jenis=='material_promosi' ? 'active fw-semibold' : 'text-muted' }}"
               href="{{ route('stok.index') }}?jenis=material_promosi">
                <i class="bi bi-megaphone me-1"></i> Material Promosi
                <span class="badge {{ $jenis=='material_promosi' ? 'bg-primary' : 'bg-secondary' }} ms-1">{{ $countMp }}</span>
            </a>
        </li>
    </ul>

    {{-- Alert Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Filter Card --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('stok.index') }}">
                <input type="hidden" name="jenis" value="{{ $jenis }}">
                <div class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-muted mb-1">Cari Barang</label>
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Kode / nama barang..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold text-muted mb-1">Kategori</label>
                        <select name="kategori_id" class="form-select form-select-sm">
                            <option value="">Semua</option>
                            @foreach($kategoris as $kat)
                                <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <div class="form-check mt-4">
                            <input class="form-check-input" type="checkbox" name="low_stock" id="lowStock" value="1" {{ request('low_stock') ? 'checked' : '' }}>
                            <label class="form-check-label small" for="lowStock">Stok rendah saja</label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary btn-sm w-100">
                            <i class="bi bi-search me-1"></i> Filter
                        </button>
                    </div>
                    @if(request()->hasAny(['search', 'kategori_id', 'low_stock']))
                    <div class="col-md-1">
                        <a href="{{ route('stok.index') }}?jenis={{ $jenis }}" class="btn btn-outline-secondary btn-sm w-100">Reset</a>
                    </div>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 small align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Min. Stok</th>
                            <th>Satuan</th>
                            <th class="text-center">Status</th>
                            <th class="pe-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($barangs as $barang)
                        <tr class="{{ $barang->isLowStock() ? 'table-warning' : '' }}">
                            <td class="ps-3"><span class="fw-semibold text-primary">{{ $barang->kode_barang }}</span></td>
                            <td>
                                <div class="fw-semibold">{{ $barang->nama_barang }}</div>
                                @if($barang->lokasi_gudang)
                                    <small class="text-muted"><i class="bi bi-geo-alt"></i> {{ $barang->lokasi_gudang }}</small>
                                @endif
                            </td>
                            <td>{{ $barang->kategori->nama_kategori ?? '-' }}</td>
                            <td class="text-center">
                                <span class="fw-bold {{ $barang->stok == 0 ? 'text-danger' : ($barang->isLowStock() ? 'text-warning' : 'text-success') }}">
                                    {{ number_format($barang->stok) }}
                                </span>
                            </td>
                            <td class="text-center text-muted">{{ $barang->minimal_stok }}</td>
                            <td>{{ $barang->satuan->nama_satuan ?? '-' }}</td>
                            <td class="text-center">
                                @if($barang->stok == 0)
                                    <span class="badge bg-danger">Habis</span>
                                @elseif($barang->isLowStock())
                                    <span class="badge bg-warning text-dark">Rendah</span>
                                @else
                                    <span class="badge bg-success">Normal</span>
                                @endif
                            </td>
                            <td class="pe-3 text-end">
                                <div class="btn-group btn-group-sm">
                                    {{-- Stok Masuk --}}
                                    <button type="button" class="btn btn-outline-success" title="Stok Masuk"
                                            data-bs-toggle="modal" data-bs-target="#addStokModal"
                                            onclick="setStokModal('add', {{ $barang->id }}, '{{ addslashes($barang->nama_barang) }}', {{ $barang->stok }}, '{{ $barang->satuan->nama_satuan ?? '' }}')">
                                        <i class="bi bi-plus-circle"></i>
                                    </button>
                                    {{-- Stok Keluar --}}
                                    <button type="button" class="btn btn-outline-danger" title="Stok Keluar"
                                            data-bs-toggle="modal" data-bs-target="#reduceStokModal"
                                            onclick="setStokModal('reduce', {{ $barang->id }}, '{{ addslashes($barang->nama_barang) }}', {{ $barang->stok }}, '{{ $barang->satuan->nama_satuan ?? '' }}')">
                                        <i class="bi bi-dash-circle"></i>
                                    </button>
                                    {{-- Adjustment --}}
                                    <button type="button" class="btn btn-outline-primary" title="Adjustment"
                                            data-bs-toggle="modal" data-bs-target="#adjustStokModal"
                                            onclick="setStokModal('adjust', {{ $barang->id }}, '{{ addslashes($barang->nama_barang) }}', {{ $barang->stok }}, '{{ $barang->satuan->nama_satuan ?? '' }}')">
                                        <i class="bi bi-sliders"></i>
                                    </button>
                                    {{-- Edit --}}
                                    <button type="button" class="btn btn-outline-warning" title="Edit Barang"
                                            data-bs-toggle="modal" data-bs-target="#editBarangModal"
                                            onclick="setEditModal({{ $barang->toJson() }})">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    {{-- History --}}
                                    <a href="{{ route('stok.history', $barang->id) }}" class="btn btn-outline-info" title="History">
                                        <i class="bi bi-clock-history"></i>
                                    </a>
                                    {{-- Delete --}}
                                    @if(Auth::user()->isSuperAdmin())
                                    <button type="button" class="btn btn-outline-danger" title="Nonaktifkan"
                                            data-bs-toggle="modal" data-bs-target="#deleteBarangModal"
                                            onclick="setDeleteModal({{ $barang->id }}, '{{ addslashes($barang->nama_barang) }}')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>Tidak ada data barang
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($barangs->hasPages())
        <div class="card-footer bg-white border-top">
            {{ $barangs->links() }}
        </div>
        @endif
    </div>
</div>

{{-- ======================== MODALS ======================== --}}

{{-- Modal: Stok Masuk --}}
<div class="modal fade" id="addStokModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="addStokForm" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Stok Masuk</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-light border mb-3">
                        <strong id="addNamaBarang"></strong><br>
                        <small class="text-muted">Stok saat ini: <span id="addStokSaatIni" class="fw-bold"></span> <span id="addSatuan"></span></small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jumlah Masuk <span class="text-danger">*</span></label>
                        <input type="number" name="qty" class="form-control" min="1" required placeholder="Masukkan jumlah...">
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Keterangan <span class="text-danger">*</span></label>
                        <textarea name="keterangan" class="form-control" rows="2" required placeholder="Alasan / referensi pembelian..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success"><i class="bi bi-plus-circle me-1"></i> Tambah Stok</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Stok Keluar --}}
<div class="modal fade" id="reduceStokModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="reduceStokForm" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="bi bi-dash-circle me-2"></i>Stok Keluar</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-light border mb-3">
                        <strong id="reduceNamaBarang"></strong><br>
                        <small class="text-muted">Stok saat ini: <span id="reduceStokSaatIni" class="fw-bold"></span> <span id="reduceSatuan"></span></small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jumlah Keluar <span class="text-danger">*</span></label>
                        <input type="number" name="qty" id="reduceQtyInput" class="form-control" min="1" required placeholder="Masukkan jumlah...">
                        <div class="form-text text-danger" id="reduceMaxInfo"></div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Keterangan <span class="text-danger">*</span></label>
                        <textarea name="keterangan" class="form-control" rows="2" required placeholder="Alasan pengurangan stok..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger"><i class="bi bi-dash-circle me-1"></i> Kurangi Stok</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Adjustment --}}
<div class="modal fade" id="adjustStokModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="adjustStokForm" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-sliders me-2"></i>Adjustment Stok</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-light border mb-3">
                        <strong id="adjustNamaBarang"></strong><br>
                        <small class="text-muted">Stok saat ini: <span id="adjustStokSaatIni" class="fw-bold"></span> <span id="adjustSatuan"></span></small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Stok Baru (Aktual) <span class="text-danger">*</span></label>
                        <input type="number" name="new_qty" id="adjustNewQty" class="form-control" min="0" required placeholder="Masukkan jumlah stok fisik...">
                        <div class="form-text" id="adjustDiff"></div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Keterangan <span class="text-danger">*</span></label>
                        <textarea name="keterangan" class="form-control" rows="2" required placeholder="Alasan adjustment / stock opname..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-sliders me-1"></i> Simpan Adjustment</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Edit Barang --}}
<div class="modal fade" id="editBarangModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form id="editBarangForm" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>Edit Data Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kode Barang</label>
                            <input type="text" id="editKodeBarang" class="form-control" disabled>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Nama Barang <span class="text-danger">*</span></label>
                            <input type="text" name="nama_barang" id="editNamaBarang" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select name="kategori_id" id="editKategoriId" class="form-select" required>
                                @foreach($kategoris as $kat)
                                    <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Satuan <span class="text-danger">*</span></label>
                            <select name="satuan_id" id="editSatuanId" class="form-select" required>
                                @foreach($satuans as $sat)
                                    <option value="{{ $sat->id }}">{{ $sat->nama_satuan }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Minimal Stok <span class="text-danger">*</span></label>
                            <input type="number" name="minimal_stok" id="editMinimalStok" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Lokasi Gudang</label>
                            <input type="text" name="lokasi_gudang" id="editLokasiGudang" class="form-control" placeholder="Opsional...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <input type="text" name="deskripsi" id="editDeskripsi" class="form-control" placeholder="Opsional...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jenis <span class="text-danger">*</span></label>
                            <select name="jenis" id="editJenis" class="form-select" required>
                                <option value="atk">ATK</option>
                                <option value="material_promosi">Material Promosi</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning"><i class="bi bi-check-lg me-1"></i> Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Delete / Nonaktifkan --}}
<div class="modal fade" id="deleteBarangModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <form id="deleteBarangForm" method="POST">
            @csrf
            @method('DELETE')
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="bi bi-trash me-2"></i>Nonaktifkan Barang</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <i class="bi bi-exclamation-triangle text-danger" style="font-size:3rem;"></i>
                    <p class="mt-2">Yakin ingin menonaktifkan:<br><strong id="deleteNamaBarang"></strong>?</p>
                    <small class="text-muted">Barang tidak akan muncul di daftar stok.</small>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger"><i class="bi bi-trash me-1"></i> Ya, Nonaktifkan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    let currentStok = 0;

    function setStokModal(type, id, nama, stok, satuan) {
        currentStok = stok;

        if (type === 'add') {
            document.getElementById('addStokForm').action = `/stok/${id}/add`;
            document.getElementById('addNamaBarang').textContent = nama;
            document.getElementById('addStokSaatIni').textContent = stok;
            document.getElementById('addSatuan').textContent = satuan;
        } else if (type === 'reduce') {
            document.getElementById('reduceStokForm').action = `/stok/${id}/reduce`;
            document.getElementById('reduceNamaBarang').textContent = nama;
            document.getElementById('reduceStokSaatIni').textContent = stok;
            document.getElementById('reduceSatuan').textContent = satuan;
            document.getElementById('reduceQtyInput').max = stok;
            document.getElementById('reduceMaxInfo').textContent = `Maksimal: ${stok} ${satuan}`;
        } else if (type === 'adjust') {
            document.getElementById('adjustStokForm').action = `/stok/${id}/adjust`;
            document.getElementById('adjustNamaBarang').textContent = nama;
            document.getElementById('adjustStokSaatIni').textContent = stok;
            document.getElementById('adjustSatuan').textContent = satuan;
            document.getElementById('adjustNewQty').value = stok;
            document.getElementById('adjustDiff').textContent = '';
        }
    }

    // Show difference in adjustment
    document.getElementById('adjustNewQty')?.addEventListener('input', function() {
        const diff = this.value - currentStok;
        const el = document.getElementById('adjustDiff');
        if (diff > 0) {
            el.textContent = `+${diff} (bertambah)`;
            el.className = 'form-text text-success fw-semibold';
        } else if (diff < 0) {
            el.textContent = `${diff} (berkurang)`;
            el.className = 'form-text text-danger fw-semibold';
        } else {
            el.textContent = 'Tidak ada perubahan';
            el.className = 'form-text text-muted';
        }
    });

    function setEditModal(barang) {
        document.getElementById('editBarangForm').action = `/stok/${barang.id}/update`;
        document.getElementById('editKodeBarang').value = barang.kode_barang;
        document.getElementById('editNamaBarang').value = barang.nama_barang;
        document.getElementById('editKategoriId').value = barang.kategori_id;
        document.getElementById('editSatuanId').value = barang.satuan_id;
        document.getElementById('editMinimalStok').value = barang.minimal_stok;
        document.getElementById('editLokasiGudang').value = barang.lokasi_gudang || '';
        document.getElementById('editDeskripsi').value = barang.deskripsi || '';
        document.getElementById('editJenis').value = barang.jenis || 'atk';
    }

    function setDeleteModal(id, nama) {
        document.getElementById('deleteBarangForm').action = `/stok/${id}/destroy`;
        document.getElementById('deleteNamaBarang').textContent = nama;
    }

    // Reset modal forms on close
    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('hidden.bs.modal', function () {
            const form = this.querySelector('form');
            if (form) {
                form.querySelectorAll('input[type="number"], textarea').forEach(el => {
                    if (!el.disabled && el.id !== 'adjustNewQty') el.value = '';
                });
            }
        });
    });

    // ===== BULK INPUT BARANG =====
    const kategorisData = @json($kategoris);
    const satuansData   = @json($satuans);
    let rowCount = 0;

    function buildJenisSelect(idx) {
        return `<select class="form-select form-select-sm" name="items[${idx}][jenis]">
                    <option value="atk" {{ $jenis == 'atk' ? 'selected' : '' }}>ATK</option>
                    <option value="material_promosi" {{ $jenis == 'material_promosi' ? 'selected' : '' }}>Mat. Promosi</option>
                </select>`;
    }

    function buildKategoriSelect(name, idx) {
        let opts = '<option value="">-- Pilih --</option>';
        kategorisData.forEach(k => { opts += `<option value="${k.id}">${k.nama_kategori}</option>`; });
        opts += '<option value="__baru__">+ Tambah Baru...</option>';
        return `<select class="form-select form-select-sm" name="items[${idx}][kategori_id]" onchange="toggleKatBaru(this,${idx})">${opts}</select>
                <input type="text" class="form-control form-control-sm mt-1 d-none" name="items[${idx}][kategori_baru]" placeholder="Nama kategori baru" id="kat_baru_${idx}">`;
    }

    function buildSatuanSelect(name, idx) {
        let opts = '<option value="">-- Pilih --</option>';
        satuansData.forEach(s => { opts += `<option value="${s.id}">${s.nama_satuan}</option>`; });
        opts += '<option value="__baru__">+ Tambah Baru...</option>';
        return `<select class="form-select form-select-sm" name="items[${idx}][satuan_id]" onchange="toggleSatBaru(this,${idx})">${opts}</select>
                <input type="text" class="form-control form-control-sm mt-1 d-none" name="items[${idx}][satuan_baru]" placeholder="Nama satuan baru" id="sat_baru_${idx}">`;
    }

    function toggleKatBaru(sel, idx) {
        const inp = document.getElementById('kat_baru_' + idx);
        if (sel.value === '__baru__') {
            inp.classList.remove('d-none'); inp.required = true;
            sel.value = '';
        } else {
            inp.classList.add('d-none'); inp.required = false; inp.value = '';
        }
    }

    function toggleSatBaru(sel, idx) {
        const inp = document.getElementById('sat_baru_' + idx);
        if (sel.value === '__baru__') {
            inp.classList.remove('d-none'); inp.required = true;
            sel.value = '';
        } else {
            inp.classList.add('d-none'); inp.required = false; inp.value = '';
        }
    }

    function addBulkRow() {
        const idx = rowCount++;
        const tbody = document.getElementById('bulkTbody');
        const tr = document.createElement('tr');
        tr.id = 'bulk-row-' + idx;
        tr.innerHTML = `
            <td style="vertical-align:top;padding:6px 4px;">
                <input type="text" class="form-control form-control-sm" name="items[${idx}][nama_barang]" placeholder="Nama barang" required style="min-width:160px;">
            </td>
            <td style="vertical-align:top;padding:6px 4px;min-width:100px;">
                ${buildJenisSelect(idx)}
            </td>
            <td style="vertical-align:top;padding:6px 4px;min-width:160px;">
                ${buildKategoriSelect('kategori_id', idx)}
            </td>
            <td style="vertical-align:top;padding:6px 4px;min-width:130px;">
                ${buildSatuanSelect('satuan_id', idx)}
            </td>
            <td style="vertical-align:top;padding:6px 4px;">
                <input type="number" class="form-control form-control-sm" name="items[${idx}][stok]" value="0" min="0" required style="min-width:70px;">
            </td>
            <td style="vertical-align:top;padding:6px 4px;">
                <input type="number" class="form-control form-control-sm" name="items[${idx}][minimal_stok]" value="0" min="0" style="min-width:70px;">
            </td>
            <td style="vertical-align:top;padding:6px 4px;">
                <input type="text" class="form-control form-control-sm" name="items[${idx}][lokasi_gudang]" placeholder="Rak A1" style="min-width:90px;">
            </td>
            <td style="vertical-align:top;padding:6px 4px;">
                <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeBulkRow(${idx})" title="Hapus baris">
                    <i class="bi bi-trash"></i>
                </button>
            </td>`;
        tbody.appendChild(tr);
        updateBulkCount();
    }

    function removeBulkRow(idx) {
        const row = document.getElementById('bulk-row-' + idx);
        if (row) row.remove();
        updateBulkCount();
    }

    function updateBulkCount() {
        const count = document.querySelectorAll('#bulkTbody tr').length;
        document.getElementById('bulkRowCount').textContent = count + ' barang';
    }

    function initBulkModal() {
        const bulkModal = document.getElementById('bulkInputModal');
        if (!bulkModal || bulkModal.dataset.bound === '1') {
            return;
        }

        bulkModal.addEventListener('show.bs.modal', function() {
            if (document.querySelectorAll('#bulkTbody tr').length === 0) {
                addBulkRow();
            }
        });

        bulkModal.dataset.bound = '1';
    }

    initBulkModal();
    setTimeout(initBulkModal, 0);
    document.addEventListener('DOMContentLoaded', initBulkModal);
    document.addEventListener('cocms:page-loaded', initBulkModal);
</script>

{{-- ======================== BULK INPUT MODAL ======================== --}}
<div class="modal fade" id="bulkInputModal" tabindex="-1" aria-labelledby="bulkInputModalLabel">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header" style="background:linear-gradient(135deg,#0d6efd,#0a58ca);color:#fff;">
                <h5 class="modal-title" id="bulkInputModalLabel">
                    <i class="bi bi-plus-square me-2"></i>Input Barang Massal
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('stok.bulk-input') }}">
                @csrf
                <div class="modal-body p-0">
                    <div class="px-4 pt-3 pb-2 border-bottom d-flex align-items-center justify-content-between">
                        <div>
                            <span class="fw-semibold">Daftar Barang</span>
                            <span class="text-muted ms-2" style="font-size:.82rem;">(<span id="bulkRowCount">0 barang</span>)</span>
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="addBulkRow()">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Baris
                        </button>
                    </div>
                    <div style="overflow-x:auto;">
                        <table class="table table-bordered mb-0" style="min-width:900px;font-size:.82rem;">
                            <thead class="table-light">
                                <tr>
                                    <th style="min-width:180px;">Nama Barang <span class="text-danger">*</span></th>
                                    <th style="min-width:110px;">Jenis</th>
                                    <th style="min-width:170px;">Kategori</th>
                                    <th style="min-width:140px;">Satuan</th>
                                    <th style="min-width:80px;">Stok Awal <span class="text-danger">*</span></th>
                                    <th style="min-width:80px;">Min. Stok</th>
                                    <th style="min-width:100px;">Lokasi</th>
                                    <th style="width:46px;"></th>
                                </tr>
                            </thead>
                            <tbody id="bulkTbody">
                            </tbody>
                        </table>
                    </div>
                    <div class="px-4 py-2">
                        <small class="text-muted">
                            <i class="bi bi-info-circle me-1"></i>
                            Pilih <strong>+ Tambah Baru...</strong> di dropdown untuk menambah kategori/satuan baru yang langsung tersimpan.
                            Kode barang dibuat otomatis.
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Semua Barang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

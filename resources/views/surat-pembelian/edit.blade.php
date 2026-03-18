@extends('layouts.app')

@section('title', 'Edit Surat Pembelian')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-pencil-square"></i> Edit Surat Pembelian</h2>
        <a href="{{ route('surat-pembelian.show', $suratPembelian) }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    @if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    <form action="{{ route('surat-pembelian.update', $suratPembelian) }}" method="POST" id="formSPB">
        @csrf
        @method('PUT')

        {{-- Informasi Umum --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Informasi Umum</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror"
                               value="{{ old('tanggal', $suratPembelian->tanggal?->format('Y-m-d')) }}" required>
                        @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tanggal Dibutuhkan</label>
                        <input type="date" name="tanggal_dibutuhkan" class="form-control"
                               value="{{ old('tanggal_dibutuhkan', $suratPembelian->tanggal_dibutuhkan?->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Keperluan</label>
                        <input type="text" name="keperluan" class="form-control"
                               value="{{ old('keperluan', $suratPembelian->keperluan) }}" placeholder="Tujuan/keperluan pembelian...">
                    </div>
                </div>
            </div>
        </div>

        {{-- Data Supplier --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0"><i class="bi bi-building"></i> Data Supplier</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Nama Supplier <span class="text-danger">*</span></label>
                        <input type="text" name="supplier_nama" class="form-control @error('supplier_nama') is-invalid @enderror"
                               value="{{ old('supplier_nama', $suratPembelian->supplier_nama) }}" required placeholder="Nama perusahaan/supplier">
                        @error('supplier_nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Telepon Supplier</label>
                        <input type="text" name="supplier_telepon" class="form-control"
                               value="{{ old('supplier_telepon', $suratPembelian->supplier_telepon) }}" placeholder="No. telepon...">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Alamat Supplier</label>
                        <input type="text" name="supplier_alamat" class="form-control"
                               value="{{ old('supplier_alamat', $suratPembelian->supplier_alamat) }}" placeholder="Alamat lengkap...">
                    </div>
                </div>
            </div>
        </div>

        {{-- Daftar Barang --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-box-seam"></i> Daftar Barang yang Dibeli</h5>
                <button type="button" class="btn btn-light btn-sm" onclick="tambahBaris()">
                    <i class="bi bi-plus-circle"></i> Tambah Barang
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0" id="tabelBarang">
                        <thead class="table-light">
                            <tr>
                                <th style="width:30px">#</th>
                                <th>Nama Barang</th>
                                <th style="width:100px">Satuan</th>
                                <th style="width:90px">Qty</th>
                                <th style="width:160px">Harga Estimasi (Rp)</th>
                                <th style="width:150px">Subtotal</th>
                                <th>Keterangan</th>
                                <th style="width:50px"></th>
                            </tr>
                        </thead>
                        <tbody id="bodyBarang">
                            @foreach($suratPembelian->details as $i => $detail)
                            <tr>
                                <td class="text-center nomor-baris">{{ $i + 1 }}</td>
                                <td><input type="text" name="items[{{ $i }}][nama_barang]" class="form-control form-control-sm"
                                           value="{{ $detail->nama_barang }}" placeholder="Nama barang..." required></td>
                                <td><input type="text" name="items[{{ $i }}][satuan]" class="form-control form-control-sm"
                                           value="{{ $detail->satuan }}" placeholder="pcs, kg..."></td>
                                <td><input type="number" name="items[{{ $i }}][qty]" class="form-control form-control-sm input-qty"
                                           min="1" value="{{ $detail->qty }}" required onchange="hitungSubtotal(this)"></td>
                                <td><input type="number" name="items[{{ $i }}][harga_estimasi]" class="form-control form-control-sm input-harga"
                                           min="0" step="0.01" value="{{ $detail->harga_estimasi }}" required onchange="hitungSubtotal(this)"></td>
                                <td class="text-end fw-semibold cell-subtotal">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                <td><input type="text" name="items[{{ $i }}][keterangan]" class="form-control form-control-sm"
                                           value="{{ $detail->keterangan }}" placeholder="Opsional..."></td>
                                <td class="text-center"><button type="button" class="btn btn-danger btn-sm" onclick="hapusBaris(this)"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-light fw-bold">
                                <td colspan="5" class="text-end">Total Estimasi:</td>
                                <td id="totalEstimasi">Rp {{ number_format($suratPembelian->total_estimasi, 0, ',', '.') }}</td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        {{-- Catatan --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-chat-left-text"></i> Catatan</h5>
            </div>
            <div class="card-body">
                <textarea name="catatan" class="form-control" rows="3" placeholder="Catatan tambahan (opsional)">{{ old('catatan', $suratPembelian->catatan) }}</textarea>
            </div>
        </div>

        <div class="d-flex gap-2 mb-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan Perubahan
            </button>
            <a href="{{ route('surat-pembelian.show', $suratPembelian) }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

{{-- Template baris kosong --}}
<template id="templateBaris">
    <tr>
        <td class="text-center nomor-baris"></td>
        <td><input type="text" name="items[IDX][nama_barang]" class="form-control form-control-sm" placeholder="Nama barang..." required></td>
        <td><input type="text" name="items[IDX][satuan]" class="form-control form-control-sm" placeholder="pcs, kg, dll..."></td>
        <td><input type="number" name="items[IDX][qty]" class="form-control form-control-sm input-qty" min="1" value="1" required onchange="hitungSubtotal(this)"></td>
        <td><input type="number" name="items[IDX][harga_estimasi]" class="form-control form-control-sm input-harga" min="0" step="0.01" value="0" required onchange="hitungSubtotal(this)"></td>
        <td class="text-end fw-semibold cell-subtotal">Rp 0</td>
        <td><input type="text" name="items[IDX][keterangan]" class="form-control form-control-sm" placeholder="Opsional..."></td>
        <td class="text-center"><button type="button" class="btn btn-danger btn-sm" onclick="hapusBaris(this)"><i class="bi bi-trash"></i></button></td>
    </tr>
</template>

<script>
(function () {
    let rowCount = {{ $suratPembelian->details->count() }};

    function renumberBaris() {
        document.querySelectorAll('#bodyBarang .nomor-baris').forEach((el, i) => {
            el.textContent = i + 1;
        });
    }

    function hitungTotal() {
        let total = 0;
        document.querySelectorAll('#bodyBarang .cell-subtotal').forEach(cell => {
            const val = cell.textContent.replace('Rp ', '').replace(/\./g, '').replace(',', '.');
            total += parseFloat(val) || 0;
        });
        const totalEl = document.getElementById('totalEstimasi');
        if (totalEl) {
            totalEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }
    }

    function hitungSubtotal(input) {
        const row = input.closest('tr');
        const qty = parseFloat(row.querySelector('.input-qty').value) || 0;
        const harga = parseFloat(row.querySelector('.input-harga').value) || 0;
        const subtotal = qty * harga;
        row.querySelector('.cell-subtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
        hitungTotal();
    }

    function tambahBaris() {
        const tpl = document.getElementById('templateBaris');
        const body = document.getElementById('bodyBarang');
        if (!tpl || !body) return;

        const template = tpl.content.cloneNode(true);
        const row = template.querySelector('tr');
        row.innerHTML = row.innerHTML.replaceAll('IDX', rowCount);
        rowCount++;
        body.appendChild(row);
        renumberBaris();
    }

    function hapusBaris(btn) {
        btn.closest('tr').remove();
        renumberBaris();
        hitungTotal();
    }

    window.tambahBaris = tambahBaris;
    window.hapusBaris = hapusBaris;
    window.hitungSubtotal = hitungSubtotal;

    const form = document.getElementById('formSPB');
    if (!form) return;

    form.addEventListener('submit', function (e) {
        if (document.querySelectorAll('#bodyBarang tr').length === 0) {
            e.preventDefault();
            alert('Tambahkan minimal 1 barang yang akan dibeli!');
        }
    });

    renumberBaris();
    hitungTotal();
})();
</script>
@endsection

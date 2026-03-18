@extends('layouts.app')

@section('title', 'Buat Surat Jalan')

@section('content')
<div class="container-fluid" style="max-width:960px;">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0"><i class="bi bi-plus-circle me-2 text-primary"></i>Buat Surat Jalan Baru</h4>
        <a href="{{ route('surat-jalan.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    {{-- Validation errors --}}
    @if($errors->any())
    <div class="alert alert-danger mb-3">
        <strong><i class="bi bi-exclamation-triangle me-1"></i>Ada kesalahan:</strong>
        <ul class="mb-0 mt-1 ps-3">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('surat-jalan.store') }}" method="POST" id="sjForm">
        @csrf

        {{--  1. Pilih Surat Permintaan  --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header d-flex align-items-center gap-2" style="background:#f8fafc;border-bottom:1px solid #e2e8f0;">
                <i class="bi bi-file-earmark-text text-primary"></i>
                <span class="fw-semibold">Surat Permintaan <span class="text-danger">*</span></span>
            </div>
            <div class="card-body pb-2">
                @if($suratPermintaan)
                    <input type="hidden" name="surat_permintaan_id" value="{{ $suratPermintaan->id }}">
                    <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background:#eff6ff;border:1.5px solid #bfdbfe;">
                        <i class="bi bi-file-earmark-check-fill text-primary fs-5"></i>
                        <div>
                            <div class="fw-semibold text-primary">{{ $suratPermintaan->nomor_sp }}</div>
                            <div class="text-muted small">{{ $suratPermintaan->cabang->nama_cabang ?? '-' }} &mdash; {{ $suratPermintaan->keperluan ?? '-' }}</div>
                        </div>
                        <a href="{{ route('surat-jalan.create') }}" class="btn btn-sm btn-outline-secondary ms-auto">
                            <i class="bi bi-x"></i> Ganti SP
                        </a>
                    </div>
                @else
                    <select name="surat_permintaan_id" id="sp_select"
                            class="form-select @error('surat_permintaan_id') is-invalid @enderror"
                            onchange="if(this.value){ window.location='{{ route('surat-jalan.create') }}?sp_id='+this.value; }" required>
                        <option value="">-- Pilih Surat Permintaan --</option>
                        @foreach($eligibleSPs as $sp)
                            <option value="{{ $sp->id }}"
                                data-cabang="{{ $sp->cabang->nama_cabang ?? '' }}"
                                data-alamat="{{ $sp->cabang->alamat ?? '' }}"
                                data-nomor="{{ $sp->nomor_sp }}"
                                {{ old('surat_permintaan_id') == $sp->id ? 'selected' : '' }}>
                                {{ $sp->nomor_sp }}  {{ $sp->cabang->nama_cabang ?? '-' }}
                                ({{ ucfirst(str_replace('_', ' ', $sp->status)) }})
                            </option>
                        @endforeach
                    </select>
                    @error('surat_permintaan_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @if($eligibleSPs->isEmpty())
                        <div class="text-muted small mt-2">
                            <i class="bi bi-info-circle me-1"></i>Belum ada Surat Permintaan yang siap diproses.
                        </div>
                    @endif
                    <div id="sp_info" class="d-none mt-2 p-2 rounded" style="background:#f0fdf4;border:1px solid #bbf7d0;">
                        <span class="text-success small"><i class="bi bi-check-circle me-1"></i></span>
                        <span id="sp_info_text" class="small fw-semibold"></span>
                    </div>
                @endif
            </div>
        </div>

        {{--  2. Informasi Pengiriman  --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header d-flex align-items-center gap-2" style="background:#f8fafc;border-bottom:1px solid #e2e8f0;">
                <i class="bi bi-info-circle text-primary"></i>
                <span class="fw-semibold">Informasi Pengiriman</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nomor SJ</label>
                        <input type="text" name="nomor_sj" class="form-control"
                               value="{{ old('nomor_sj', $nextNomorSJ) }}"
                               placeholder="Otomatis jika kosong">
                        <div class="form-text">Kosongkan untuk generate otomatis</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal"
                               class="form-control @error('tanggal') is-invalid @enderror"
                               value="{{ old('tanggal', date('Y-m-d')) }}" required>
                        @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{--  3. Pengirim & Penerima  --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header d-flex align-items-center gap-2" style="background:#f8fafc;border-bottom:1px solid #e2e8f0;">
                <i class="bi bi-people text-primary"></i>
                <span class="fw-semibold">Pengirim &amp; Penerima</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Nama Pengirim <span class="text-danger">*</span></label>
                        <input type="text" name="pengirim_nama"
                               class="form-control @error('pengirim_nama') is-invalid @enderror"
                               value="{{ old('pengirim_nama', auth()->user()->name) }}" required>
                        @error('pengirim_nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Alamat Pengirim <span class="text-danger">*</span></label>
                        <textarea name="pengirim_alamat" rows="2"
                                  class="form-control @error('pengirim_alamat') is-invalid @enderror"
                                  required>{{ old('pengirim_alamat', \App\Models\Setting::get('alamat_perusahaan', '')) }}</textarea>
                        @error('pengirim_alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Nama Penerima <span class="text-danger">*</span></label>
                        <input type="text" name="penerima_nama" id="penerima_nama"
                               class="form-control @error('penerima_nama') is-invalid @enderror"
                               value="{{ old('penerima_nama', $suratPermintaan?->penerima ?? '') }}" required>
                        @error('penerima_nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Alamat Penerima <span class="text-danger">*</span></label>
                        <textarea name="penerima_alamat" id="penerima_alamat" rows="2"
                                  class="form-control @error('penerima_alamat') is-invalid @enderror"
                                  required>{{ old('penerima_alamat', $suratPermintaan?->cabang?->alamat ?? '') }}</textarea>
                        @error('penerima_alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{--  4. Daftar Barang dari SP  --}}
        @if($suratPermintaan)
        <div class="card shadow-sm mb-4">
            <div class="card-header d-flex align-items-center gap-2" style="background:#f8fafc;border-bottom:1px solid #e2e8f0;">
                <i class="bi bi-box-seam text-primary"></i>
                <span class="fw-semibold">Daftar Barang</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead style="background:#f1f5f9;">
                            <tr>
                                <th class="ps-3">#</th>
                                <th>Barang</th>
                                <th class="text-center">Qty</th>
                                <th>Satuan</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($suratPermintaan->details as $i => $detail)
                            <tr>
                                <td class="ps-3 text-muted">{{ $i+1 }}</td>
                                <td class="fw-semibold">{{ $detail->barang->nama_barang ?? '-' }}</td>
                                <td class="text-center">{{ $detail->qty }}</td>
                                <td>{{ $detail->barang->satuan->nama_satuan ?? '-' }}</td>
                                <td class="text-muted small">{{ $detail->keterangan ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

        {{-- Submit --}}
        <div class="d-flex justify-content-end gap-2 mb-5">
            <a href="{{ route('surat-jalan.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-x-circle me-1"></i> Batal
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-send me-1"></i> Simpan Surat Jalan
            </button>
        </div>
    </form>
</div>
@endsection

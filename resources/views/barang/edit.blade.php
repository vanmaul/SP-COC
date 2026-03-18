@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-pencil"></i> Edit Barang — <span class="text-primary">{{ $barang->kode_barang }}</span></h2>
        <div class="d-flex gap-2">
            <a href="{{ route('stok.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-box-seam"></i> Kelola Stok
            </a>
            <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    @foreach(['success','error','info'] as $s)
        @if(session($s))
            <div class="alert alert-{{ $s === 'error' ? 'danger' : $s }} alert-dismissible fade show">
                {{ session($s) }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    @endforeach

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('barang.update', $barang) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Kode <span class="text-danger">*</span></label>
                        <input type="text" name="kode_barang" class="form-control @error('kode_barang') is-invalid @enderror"
                            value="{{ old('kode_barang', $barang->kode_barang) }}" required>
                        @error('kode_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nama Barang <span class="text-danger">*</span></label>
                        <input type="text" name="nama_barang" class="form-control @error('nama_barang') is-invalid @enderror"
                            value="{{ old('nama_barang', $barang->nama_barang) }}" required>
                        @error('nama_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                        <select id="edit_kategori" name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ old('kategori_id', $barang->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Jenis <span class="text-danger">*</span></label>
                        <select name="jenis" class="form-select @error('jenis') is-invalid @enderror" required>
                            <option value="atk" {{ old('jenis', $barang->jenis) === 'atk' ? 'selected' : '' }}>ATK</option>
                            <option value="material_promosi" {{ old('jenis', $barang->jenis) === 'material_promosi' ? 'selected' : '' }}>Material Promosi</option>
                        </select>
                        @error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Satuan <span class="text-danger">*</span></label>
                        <select id="edit_satuan" name="satuan_id" class="form-select @error('satuan_id') is-invalid @enderror" required>
                            <option value="">Pilih Satuan</option>
                            @foreach($satuans as $satuan)
                                <option value="{{ $satuan->id }}" {{ old('satuan_id', $barang->satuan_id) == $satuan->id ? 'selected' : '' }}>
                                    {{ $satuan->nama_satuan }}
                                </option>
                            @endforeach
                        </select>
                        @error('satuan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Merk / Brand</label>
                        <input type="text" name="merk" class="form-control"
                            value="{{ old('merk', $barang->merk) }}" placeholder="Opsional">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Lokasi Gudang</label>
                        <input type="text" name="lokasi_gudang" class="form-control"
                            value="{{ old('lokasi_gudang', $barang->lokasi_gudang) }}"
                            placeholder="Contoh: Rak A1, Gudang B">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Minimal Stok</label>
                        <input type="number" name="minimal_stok" class="form-control"
                            value="{{ old('minimal_stok', $barang->minimal_stok) }}" min="0">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Stok Saat Ini</label>
                        <input type="number" class="form-control bg-light" value="{{ $barang->stok }}" readonly>
                        <div class="form-text text-muted">
                            <i class="bi bi-info-circle"></i>
                            Stok dikelola melalui <a href="{{ route('stok.index') }}">Manajemen Stok</a>.
                        </div>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">Deskripsi / Spesifikasi</label>
                        <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $barang->deskripsi) }}</textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('barang.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    new TomSelect('#edit_kategori', { allowEmptyOption: true, create: false });
    new TomSelect('#edit_satuan',   { allowEmptyOption: true, create: false });
</script>
@endpush
@endsection

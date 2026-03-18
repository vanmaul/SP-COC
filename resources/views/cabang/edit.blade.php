@extends('layouts.app')

@section('title', 'Edit Cabang')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-pencil"></i> Edit Cabang</h2>
        <a href="{{ route('cabang.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('cabang.update', $cabang) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kode <span class="text-danger">*</span></label>
                        <input type="text" name="kode_cabang" class="form-control @error('kode_cabang') is-invalid @enderror" value="{{ old('kode_cabang', $cabang->kode_cabang) }}" required>
                        @error('kode_cabang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Cabang <span class="text-danger">*</span></label>
                        <input type="text" name="nama_cabang" class="form-control @error('nama_cabang') is-invalid @enderror" value="{{ old('nama_cabang', $cabang->nama_cabang) }}" required>
                        @error('nama_cabang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $cabang->alamat) }}</textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Telepon</label>
                        <input type="text" name="telepon" class="form-control" value="{{ old('telepon', $cabang->telepon) }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Latitude</label>
                        <input type="number" step="0.0000001" min="-90" max="90" name="latitude" class="form-control @error('latitude') is-invalid @enderror" value="{{ old('latitude', $cabang->latitude) }}" placeholder="-6.2000000">
                        @error('latitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Longitude</label>
                        <input type="number" step="0.0000001" min="-180" max="180" name="longitude" class="form-control @error('longitude') is-invalid @enderror" value="{{ old('longitude', $cabang->longitude) }}" placeholder="106.8166667">
                        @error('longitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('cabang.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

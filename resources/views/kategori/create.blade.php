@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-plus-circle"></i> Tambah Kategori</h2>
        <a href="{{ route('kategori.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('kategori.store') }}" method="POST">
                @csrf
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kode Kategori <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" id="kode_kategori" name="kode_kategori"
                                class="form-control @error('kode_kategori') is-invalid @enderror"
                                value="{{ old('kode_kategori') }}"
                                placeholder="Ketik atau pilih kode kategori..."
                                list="kode-kat-datalist"
                                autocomplete="off" required>
                            <span class="input-group-text" id="kode-status"><i class="bi bi-search"></i></span>
                        </div>
                        <datalist id="kode-kat-datalist">
                            @foreach($kodeList as $kode)
                                <option value="{{ $kode }}">{{ $kode }}</option>
                            @endforeach
                        </datalist>
                        <div id="kode-info" class="form-text"></div>
                        <small class="text-muted">Contoh: KAT-001</small>
                        @error('kode_kategori')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" id="nama_kategori" name="nama_kategori"
                            class="form-control @error('nama_kategori') is-invalid @enderror"
                            value="{{ old('nama_kategori') }}" required>
                        @error('nama_kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jenis <span class="text-danger">*</span></label>
                        <select name="jenis" class="form-select @error('jenis') is-invalid @enderror" required>
                            <option value="atk" {{ old('jenis', request('jenis', 'atk')) === 'atk' ? 'selected' : '' }}>ATK</option>
                            <option value="material_promosi" {{ old('jenis', request('jenis')) === 'material_promosi' ? 'selected' : '' }}>Material Promosi</option>
                        </select>
                        @error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3">{{ old('deskripsi') }}</textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const kodeInput  = document.getElementById('kode_kategori');
    const statusIcon = document.getElementById('kode-status');
    const kodeInfo   = document.getElementById('kode-info');
    const namaInput  = document.getElementById('nama_kategori');
    const descInput  = document.getElementById('deskripsi');

    let debounceTimer;

    function setReadonly(state) {
        [namaInput, descInput].forEach(el => {
            if (state) el.setAttribute('readonly', true);
            else el.removeAttribute('readonly');
        });
    }

    function resetForm() {
        namaInput.value = '';
        descInput.value = '';
        setReadonly(false);
        statusIcon.innerHTML = '<i class="bi bi-search"></i>';
        statusIcon.className = 'input-group-text';
        kodeInfo.textContent = '';
        kodeInfo.className   = 'form-text';
        document.getElementById('existing_id')?.remove();
    }

    function lookupKode(kode) {
        if (!kode) { resetForm(); return; }

        statusIcon.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

        fetch(`{{ route('kategori.lookup') }}?kode=${encodeURIComponent(kode)}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(data => {
            if (data.found) {
                namaInput.value = data.nama_kategori;
                descInput.value = data.deskripsi ?? '';
                setReadonly(true);

                statusIcon.innerHTML = '<i class="bi bi-check-circle-fill text-success"></i>';
                statusIcon.className = 'input-group-text bg-success-subtle';
                kodeInfo.textContent = 'Kategori ditemukan — field diisi otomatis.';
                kodeInfo.className   = 'form-text text-success';

                let hidden = document.getElementById('existing_id');
                if (!hidden) {
                    hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = 'existing_id';
                    hidden.id   = 'existing_id';
                    kodeInput.closest('form').appendChild(hidden);
                }
                hidden.value = data.id;
            } else {
                setReadonly(false);
                statusIcon.innerHTML = '<i class="bi bi-pencil-square text-warning"></i>';
                statusIcon.className = 'input-group-text bg-warning-subtle';
                kodeInfo.textContent = 'Kode belum ada — isi data secara manual.';
                kodeInfo.className   = 'form-text text-warning';
                document.getElementById('existing_id')?.remove();
            }
        })
        .catch(() => {
            setReadonly(false);
            statusIcon.innerHTML = '<i class="bi bi-search"></i>';
            statusIcon.className = 'input-group-text';
            kodeInfo.textContent = '';
        });
    }

    kodeInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => lookupKode(this.value.trim()), 500);
    });

    kodeInput.addEventListener('blur', function () {
        clearTimeout(debounceTimer);
        lookupKode(this.value.trim());
    });
})();
</script>
@endpush
@endsection

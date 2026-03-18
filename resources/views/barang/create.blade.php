@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-plus-circle"></i> Tambah Barang</h2>
        <a href="{{ route('barang.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- Panduan singkat --}}
    <div class="alert alert-info py-2 d-flex align-items-center gap-2 mb-3">
        <i class="bi bi-lightbulb-fill fs-5 flex-shrink-0"></i>
        <span>Ketik <strong>kode baru</strong> untuk menambah barang baru.
        Ketik <strong>kode yang sudah ada</strong> untuk melihat datanya — lalu gunakan tombol <strong>Edit</strong> atau <strong>Kelola Stok</strong>.</span>
    </div>

    @foreach(['success','error','info'] as $s)
        @if(session($s))
            <div class="alert alert-{{ $s === 'error' ? 'danger' : $s }} alert-dismissible fade show">
                {{ session($s) }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    @endforeach

    {{-- Panel barang ditemukan --}}
    <div id="found-panel" class="card border-success mb-3 d-none">
        <div class="card-body d-flex flex-wrap align-items-center gap-3">
            <div class="flex-grow-1">
                <h6 class="mb-0 text-success"><i class="bi bi-check-circle-fill"></i> Barang sudah ada di database</h6>
                <small class="text-muted">Gunakan tombol di samping untuk mengedit data atau mengelola stok barang ini.</small>
            </div>
            <a id="btn-go-edit" href="#" class="btn btn-warning">
                <i class="bi bi-pencil-square"></i> Edit Data Barang
            </a>
            <a href="{{ route('stok.index') }}" class="btn btn-primary">
                <i class="bi bi-box-seam"></i> Kelola Stok
            </a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('barang.store') }}" method="POST" id="form-barang">
                @csrf

                <div class="row">
                    {{-- KODE --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Kode Barang <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" id="kode_barang" name="kode_barang"
                                class="form-control @error('kode_barang') is-invalid @enderror"
                                value="{{ old('kode_barang') }}"
                                placeholder="Contoh: BRG-008"
                                list="kode-datalist"
                                autocomplete="off" required>
                            <span class="input-group-text" id="kode-status"><i class="bi bi-search"></i></span>
                        </div>
                        <datalist id="kode-datalist">
                            @foreach($kodeList as $kode)
                                <option value="{{ $kode }}">{{ $kode }}</option>
                            @endforeach
                        </datalist>
                        <div id="kode-info" class="form-text mt-1"></div>
                        @error('kode_barang')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>

                    {{-- NAMA BARANG --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nama Barang <span class="text-danger">*</span></label>
                        <input type="text" id="f_nama" name="nama_barang"
                            class="form-control @error('nama_barang') is-invalid @enderror"
                            value="{{ old('nama_barang') }}"
                            placeholder="Nama lengkap barang" required>
                        @error('nama_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- KATEGORI --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                        <select id="f_kategori" name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- JENIS --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Jenis <span class="text-danger">*</span></label>
                        <select name="jenis" class="form-select @error('jenis') is-invalid @enderror" required>
                            <option value="atk" {{ old('jenis', request('jenis', 'atk')) === 'atk' ? 'selected' : '' }}>ATK</option>
                            <option value="material_promosi" {{ old('jenis', request('jenis')) === 'material_promosi' ? 'selected' : '' }}>Material Promosi</option>
                        </select>
                        @error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Satuan <span class="text-danger">*</span></label>
                        <select id="f_satuan" name="satuan_id" class="form-select @error('satuan_id') is-invalid @enderror" required>
                            <option value="">Pilih Satuan</option>
                            @foreach($satuans as $satuan)
                                <option value="{{ $satuan->id }}" {{ old('satuan_id') == $satuan->id ? 'selected' : '' }}>
                                    {{ $satuan->nama_satuan }}
                                </option>
                            @endforeach
                        </select>
                        @error('satuan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- MERK --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Merk / Brand</label>
                        <input type="text" id="f_merk" name="merk" class="form-control"
                            value="{{ old('merk') }}" placeholder="Opsional">
                    </div>

                    {{-- LOKASI GUDANG --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Lokasi Gudang</label>
                        <input type="text" id="f_lokasi" name="lokasi_gudang" class="form-control"
                            value="{{ old('lokasi_gudang') }}" placeholder="Contoh: Rak A1, Gudang B">
                    </div>

                    {{-- STOK AWAL --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Stok Awal</label>
                        <input type="number" id="f_stok" name="stok" class="form-control"
                            value="{{ old('stok', 0) }}" min="0">
                        <div class="form-text text-muted">
                            <i class="bi bi-info-circle"></i>
                            Untuk ubah stok setelah barang terdaftar gunakan
                            <a href="{{ route('stok.index') }}">Manajemen Stok</a>.
                        </div>
                    </div>

                    {{-- MINIMAL STOK --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Minimal Stok</label>
                        <input type="number" id="f_min_stok" name="minimal_stok" class="form-control"
                            value="{{ old('minimal_stok', 0) }}" min="0">
                    </div>

                    {{-- DESKRIPSI --}}
                    <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">Deskripsi / Spesifikasi</label>
                        <textarea id="f_deskripsi" name="deskripsi" class="form-control" rows="3"
                            placeholder="Opsional">{{ old('deskripsi') }}</textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('barang.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary" id="btn-simpan">
                        <i class="bi bi-save"></i> Simpan Barang Baru
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const kodeInput  = document.getElementById('kode_barang');
    const statusIcon = document.getElementById('kode-status');
    const kodeInfo   = document.getElementById('kode-info');
    const foundPanel = document.getElementById('found-panel');
    const btnGoEdit  = document.getElementById('btn-go-edit');
    const btnSimpan  = document.getElementById('btn-simpan');

    const fNama      = document.getElementById('f_nama');
    const fMerk      = document.getElementById('f_merk');
    const fLokasi    = document.getElementById('f_lokasi');
    const fStok      = document.getElementById('f_stok');
    const fMinStok   = document.getElementById('f_min_stok');
    const fDeskripsi = document.getElementById('f_deskripsi');

    /* Tom Select */
    const tsKategori = new TomSelect('#f_kategori', {
        placeholder: 'Ketik atau pilih kategori...',
        allowEmptyOption: true,
        create: false,
    });
    const tsSatuan = new TomSelect('#f_satuan', {
        placeholder: 'Ketik atau pilih satuan...',
        allowEmptyOption: true,
        create: false,
    });

    let debounceTimer;

    function lockFields(lock) {
        [fNama, fMerk, fLokasi, fStok, fMinStok, fDeskripsi].forEach(el => {
            lock ? el.setAttribute('readonly', true) : el.removeAttribute('readonly');
        });
        lock ? tsKategori.disable() : tsKategori.enable();
        lock ? tsSatuan.disable()   : tsSatuan.enable();
    }

    function showFound(data) {
        fNama.value      = data.nama_barang    ?? '';
        fMerk.value      = data.merk           ?? '';
        fLokasi.value    = data.lokasi_gudang  ?? '';
        fStok.value      = data.stok           ?? 0;
        fMinStok.value   = data.minimal_stok   ?? 0;
        fDeskripsi.value = data.deskripsi      ?? '';
        tsKategori.setValue(String(data.kategori_id ?? ''));
        tsSatuan.setValue(String(data.satuan_id ?? ''));

        lockFields(true);
        statusIcon.innerHTML = '<i class="bi bi-check-circle-fill text-success"></i>';
        statusIcon.className = 'input-group-text bg-success-subtle';
        kodeInfo.innerHTML   = '<span class="text-success fw-semibold">Barang ditemukan — gunakan tombol di atas untuk edit atau kelola stok.</span>';

        btnGoEdit.href = '{{ url("/barang") }}/' + data.id + '/edit';
        foundPanel.classList.remove('d-none');
        btnSimpan.classList.add('d-none');

        document.getElementById('existing_id')?.remove();
        const hidden = Object.assign(document.createElement('input'), {
            type: 'hidden', name: 'existing_id', id: 'existing_id', value: data.id
        });
        document.getElementById('form-barang').appendChild(hidden);
    }

    function showNew() {
        lockFields(false);
        statusIcon.innerHTML = '<i class="bi bi-pencil-square text-warning"></i>';
        statusIcon.className = 'input-group-text bg-warning-subtle';
        kodeInfo.innerHTML   = '<span class="text-warning fw-semibold"><i class="bi bi-plus-circle"></i> Kode baru — silakan isi data barang di bawah.</span>';
        foundPanel.classList.add('d-none');
        btnSimpan.classList.remove('d-none');
        document.getElementById('existing_id')?.remove();
    }

    function resetAll() {
        lockFields(false);
        fNama.value = ''; fMerk.value = ''; fLokasi.value = '';
        fStok.value = 0; fMinStok.value = 0; fDeskripsi.value = '';
        tsKategori.setValue('');
        tsSatuan.setValue('');
        statusIcon.innerHTML = '<i class="bi bi-search"></i>';
        statusIcon.className = 'input-group-text';
        kodeInfo.innerHTML   = '';
        foundPanel.classList.add('d-none');
        btnSimpan.classList.remove('d-none');
        document.getElementById('existing_id')?.remove();
    }

    function lookup(kode) {
        if (!kode) { resetAll(); return; }
        statusIcon.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
        fetch('{{ route("barang.lookup") }}?kode=' + encodeURIComponent(kode), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(data => data.found ? showFound(data) : showNew())
        .catch(() => {
            statusIcon.innerHTML = '<i class="bi bi-exclamation-circle text-danger"></i>';
            statusIcon.className = 'input-group-text bg-danger-subtle';
        });
    }

    kodeInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => lookup(this.value.trim()), 500);
    });
    kodeInput.addEventListener('blur', function () {
        clearTimeout(debounceTimer);
        lookup(this.value.trim());
    });
})();
</script>
@endpush
@endsection

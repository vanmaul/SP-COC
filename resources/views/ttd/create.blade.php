@extends('layouts.app')
@section('title', 'Upload Dokumen TTD')

@section('content')
<div class="container-fluid">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('ttd.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
        <div>
            <h2 class="mb-0 fw-bold"><i class="bi bi-upload me-2 text-primary"></i>Upload Dokumen TTD</h2>
            <small class="text-muted">Unggah dokumen dan tentukan penanda tangan</small>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <ul class="mb-0 ps-3 mt-1">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('ttd.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-4">
            {{-- Left: doc info --}}
            <div class="col-md-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white fw-semibold border-bottom">
                        <i class="bi bi-file-earmark-text me-2 text-primary"></i>Informasi Dokumen
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Judul Dokumen <span class="text-danger">*</span></label>
                            <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror"
                                placeholder="Contoh: Surat Persetujuan Anggaran Q1" value="{{ old('judul') }}" required>
                            @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Deskripsi</label>
                            <textarea name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror"
                                placeholder="Keterangan singkat tentang dokumen ini...">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">File Dokumen <span class="text-danger">*</span></label>
                            <div class="drop-zone border border-2 border-dashed rounded p-4 text-center" id="dropZone"
                                style="cursor:pointer;transition:background .2s;" onclick="document.getElementById('fileInput').click()">
                                <i class="bi bi-cloud-upload fs-2 text-muted d-block mb-2"></i>
                                <div class="text-muted small" id="dropLabel">Klik atau seret file ke sini</div>
                                <div class="text-muted" style="font-size:.72rem;">PDF, DOC, DOCX, JPG, PNG – maks. 10 MB</div>
                            </div>
                            <input type="file" id="fileInput" name="file" class="d-none @error('file') is-invalid @enderror"
                                accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" onchange="previewFile(this)">
                            @error('file')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right: signers --}}
            <div class="col-md-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white fw-semibold border-bottom d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-people me-2 text-primary"></i>Penanda Tangan</span>
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="addSigner()">
                            <i class="bi bi-plus-circle me-1"></i>Tambah
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="small text-muted mb-3">
                            <i class="bi bi-info-circle me-1"></i>Urutan TTD sesuai nomor urutan. Semua pihak wajib menandatangani.
                        </div>
                        <div id="signersContainer">
                            {{-- rows inserted by JS --}}
                        </div>
                        <div id="emptyMsg" class="text-center text-muted py-4 small">
                            <i class="bi bi-person-plus fs-3 d-block mb-2 opacity-25"></i>
                            Belum ada penanda tangan. Klik "+ Tambah" untuk menambahkan.
                        </div>
                    </div>
                </div>

                <div class="text-end mt-4 d-flex gap-2 justify-content-end">
                    <a href="{{ route('ttd.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-send me-1"></i>Upload & Kirim
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
const allUsers = @json($users->map(fn($u)=>['id'=>$u->id,'name'=>$u->name,'role'=>optional($u->roles->first())->name ?? '']));
let signerCount = 0;
let signerRowIndex = 0;

function roleBadge(role) {
    const map = {
        super_admin:'Super Admin', manager:'Manager', staff_oc:'Staff OC',
        kepala_cabang:'Ka. Cabang',
        kepala_report_analyst:'SPV RA', cabang:'Cabang'
    };
    return map[role] || role;
}

function addSigner() {
    signerCount++;
    const display = signerCount;
    const ri = signerRowIndex++;
    document.getElementById('emptyMsg').style.display = 'none';

    const opts = allUsers.map(u =>
        `<option value="${u.id}">${u.name} (${roleBadge(u.role)})</option>`
    ).join('');

    const row = document.createElement('div');
    row.id = `signer_${ri}`;
    row.className = 'border rounded p-3 mb-3 bg-light position-relative';
    row.innerHTML = `
        <button type="button" class="btn btn-sm btn-link text-danger position-absolute end-0 top-0 mt-1 me-1 p-0"
            onclick="removeSigner(${ri})" title="Hapus"><i class="bi bi-x-circle fs-5"></i></button>
        <div class="row g-2">
            <div class="col-1 d-flex align-items-center justify-content-center">
                <span class="badge bg-primary rounded-circle" style="width:28px;height:28px;font-size:13px;">${display}</span>
            </div>
            <div class="col-7">
                <label class="form-label small fw-semibold mb-1">Penanda Tangan ${display}</label>
                <select name="signers[${ri}][user_id]" class="form-select form-select-sm" required>
                    <option value="">-- Pilih Pengguna --</option>
                    ${opts}
                </select>
            </div>
            <div class="col-3">
                <label class="form-label small fw-semibold mb-1">Urutan</label>
                <input type="number" name="signers[${ri}][urutan]" class="form-control form-control-sm" value="${display}" min="1" required>
            </div>
        </div>`;
    document.getElementById('signersContainer').appendChild(row);
}

function removeSigner(idx) {
    document.getElementById(`signer_${idx}`).remove();
    if (!document.getElementById('signersContainer').querySelector('[id^=signer_]')) {
        document.getElementById('emptyMsg').style.display = '';
    }
}

function previewFile(input) {
    const lbl = document.getElementById('dropLabel');
    const dz  = document.getElementById('dropZone');
    if (input.files[0]) {
        lbl.innerHTML = `<strong>${input.files[0].name}</strong> <span class="text-success ms-1"><i class="bi bi-check-circle"></i></span>`;
        dz.style.background = '#f0fdf4';
        dz.style.borderColor = '#16a34a';
    }
}

// Drag & drop
const dz = document.getElementById('dropZone');
dz.addEventListener('dragover', e => { e.preventDefault(); dz.style.background='#eff6ff'; });
dz.addEventListener('dragleave', () => { dz.style.background=''; });
dz.addEventListener('drop', e => {
    e.preventDefault();
    dz.style.background = '';
    const fi = document.getElementById('fileInput');
    fi.files = e.dataTransfer.files;
    previewFile(fi);
});

// Add first signer automatically
addSigner();
</script>
@endsection

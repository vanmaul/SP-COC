@extends('layouts.app')
@section('title', 'Detail Dokumen TTD')

@section('content')
<div class="container-fluid">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('ttd.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
        <div class="flex-grow-1">
            <h2 class="mb-0 fw-bold"><i class="bi bi-file-earmark-check me-2 text-primary"></i>{{ $ttd->judul }}</h2>
            <small class="text-muted">Diunggah oleh <strong>{{ $ttd->uploader->name ?? '-' }}</strong> · {{ $ttd->created_at->format('d M Y, H:i') }}</small>
        </div>
        <span class="badge bg-{{ $ttd->status_color }} fs-6">{{ $ttd->status_label }}</span>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        {{-- Left: info + actions --}}
        <div class="col-md-4">
            {{-- Document info --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">
                    <i class="bi bi-info-circle me-2 text-primary"></i>Info Dokumen
                </div>
                <div class="card-body small">
                    @if($ttd->deskripsi)
                    <div class="mb-3">
                        <div class="text-muted mb-1">Deskripsi</div>
                        <div>{{ $ttd->deskripsi }}</div>
                    </div>
                    @endif
                    <div class="mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-file-earmark text-muted"></i>
                        <div>
                            <div class="fw-semibold">{{ $ttd->file_original_name }}</div>
                            @if($ttd->file_size)<div class="text-muted" style="font-size:.72rem;">{{ round($ttd->file_size/1024) }} KB</div>@endif
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-3 flex-wrap">
                        <a href="{{ route('ttd.download', $ttd) }}" class="btn btn-outline-primary btn-sm flex-fill ajax-optout" data-no-ajax>
                            <i class="bi bi-download me-1"></i>Download Asli
                        </a>
                        @if($ttd->isFileViewable())
                        <button type="button" class="btn btn-outline-secondary btn-sm flex-fill"
                            data-bs-toggle="modal" data-bs-target="#fileViewModal">
                            <i class="bi bi-eye me-1"></i>Lihat
                        </button>
                        @endif
                    </div>
                    @if($ttd->requests->where('status','sudah_ttd')->count() > 0)
                    <div class="mt-2">
                        <a href="{{ route('ttd.download.sertifikat', $ttd) }}" class="btn btn-success btn-sm w-100 ajax-optout" data-no-ajax>
                            <i class="bi bi-qr-code me-1"></i>Download PDF + QR TTD
                        </a>
                        <div class="text-muted mt-1" style="font-size:.7rem;">
                            <i class="bi bi-info-circle me-1"></i>Dokumen dengan sertifikat QR tanda tangan digital dilampirkan
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Sign action --}}
            @if($canSign)
            <div class="card border-0 shadow-sm border-start border-4 border-warning mb-4" style="border-left-color:#f59e0b!important;">
                <div class="card-header bg-warning bg-opacity-10 fw-semibold">
                    <i class="bi bi-pen-fill me-2 text-warning"></i>Tanda Tangan Anda Diperlukan
                </div>
                <div class="card-body">
                    <p class="small text-muted mb-3">Dokumen ini menunggu tanda tangan Anda. Pastikan Anda telah membaca dan memahami isi dokumen sebelum menandatangani.</p>
                    <form action="{{ route('ttd.sign', $ttd) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Catatan (opsional)</label>
                            <textarea name="catatan" rows="2" class="form-control form-control-sm" placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" name="aksi" value="ttd" class="btn btn-success flex-fill"
                                onclick="return confirm('Anda yakin ingin menandatangani dokumen ini?')">
                                <i class="bi bi-check2-circle me-1"></i>Tanda Tangani
                            </button>
                            <button type="submit" name="aksi" value="tolak" class="btn btn-danger flex-fill"
                                onclick="return confirm('Anda yakin ingin menolak dokumen ini?')">
                                <i class="bi bi-x-circle me-1"></i>Tolak
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @endif

            {{-- Delete --}}
            @if(auth()->id() === $ttd->uploaded_by || auth()->user()->isSuperAdmin())
            <form action="{{ route('ttd.destroy', $ttd) }}" method="POST"
                onsubmit="return confirm('Hapus dokumen ini secara permanen?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                    <i class="bi bi-trash me-1"></i>Hapus Dokumen
                </button>
            </form>
            @endif
        </div>

        {{-- Right: signature timeline --}}
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold border-bottom">
                    <i class="bi bi-list-check me-2 text-primary"></i>Alur Tanda Tangan
                    <span class="badge bg-secondary ms-2">{{ $ttd->requests->where('status','sudah_ttd')->count() }}/{{ $ttd->requests->count() }}</span>
                </div>
                <div class="card-body">
                    @php $sorted = $ttd->requests->sortBy('urutan'); @endphp
                    @foreach($sorted as $i => $req)
                    @php
                        $isLast  = $sorted->last()->id === $req->id;
                        $isSigned = $req->status === 'sudah_ttd';
                        $isRejected = $req->status === 'ditolak';
                        $isPending = $req->status === 'menunggu';
                    @endphp
                    <div class="d-flex gap-3 {{ !$isLast ? 'mb-4' : '' }}">
                        {{-- Step indicator --}}
                        <div class="d-flex flex-column align-items-center" style="width:32px;flex-shrink:0;">
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                                style="width:32px;height:32px;font-size:.8rem;background:{{ $isSigned?'#16a34a':($isRejected?'#dc2626':'#d1d5db') }};">
                                @if($isSigned)<i class="bi bi-check-lg"></i>@elseif($isRejected)<i class="bi bi-x-lg"></i>@else{{ $req->urutan }}@endif
                            </div>
                            @if(!$isLast)
                            <div style="width:2px;flex:1;margin-top:4px;background:{{ $isSigned?'#16a34a':'#e5e7eb' }};min-height:32px;"></div>
                            @endif
                        </div>
                        {{-- Info --}}
                        <div class="flex-grow-1 pb-2">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fw-semibold">{{ $req->user->name ?? '(Pengguna dihapus)' }}</div>
                                    <div class="text-muted small">{{ $req->role_display }}</div>
                                </div>
                                <div class="text-end">
                                    @if($isSigned)
                                        <span class="badge bg-success">Sudah TTD</span>
                                        @if($req->signed_at)
                                        <div class="text-muted mt-1" style="font-size:.7rem;">{{ \Carbon\Carbon::parse($req->signed_at)->format('d/m/Y H:i') }}</div>
                                        @endif
                                    @elseif($isRejected)
                                        <span class="badge bg-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    @endif
                                </div>
                            </div>

                            @if($req->catatan)
                            <div class="mt-2 p-2 rounded small text-muted" style="background:#f8fafc;border-left:3px solid #94a3b8;">
                                <i class="bi bi-chat-left-quote me-1"></i>{{ $req->catatan }}
                            </div>
                            @endif

                            @if($isSigned && $req->token)
                            <div class="mt-2">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <div class="text-muted flex-grow-1 text-truncate font-monospace" style="font-size:.65rem;max-width:200px;">{{ $req->token }}</div>
                                    <a class="ajax-optout" data-no-ajax href="{{ $req->verify_url }}" target="_blank" class="btn btn-outline-success btn-sm py-0 px-2 ajax-optout" data-no-ajax style="font-size:.72rem;">
                                        <i class="bi bi-shield-check me-1"></i>Verifikasi
                                    </a>
                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" style="font-size:.72rem;"
                                        data-bs-toggle="modal" data-bs-target="#qrModal{{ $req->id }}"
                                        onclick="renderQR({{ $req->id }}, '{{ $req->verify_url }}')">
                                        <i class="bi bi-qr-code"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- QR Modal --}}
                            <div class="modal fade" id="qrModal{{ $req->id }}" tabindex="-1">
                                <div class="modal-dialog modal-sm modal-dialog-centered">
                                    <div class="modal-content border-0 shadow">
                                        <div class="modal-header border-0 pb-0">
                                            <h6 class="modal-title fw-semibold"><i class="bi bi-qr-code me-2"></i>QR Verifikasi TTD</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body text-center">
                                            <div id="qr_{{ $req->id }}" class="d-inline-block mb-3" style="min-height:140px;"></div>
                                            <div class="small fw-semibold">{{ $req->user->name ?? '-' }}</div>
                                            <div class="text-muted" style="font-size:.72rem;">{{ $req->role_display }}</div>
                                            @if($req->signed_at)
                                            <div class="text-muted mt-1" style="font-size:.7rem;">{{ \Carbon\Carbon::parse($req->signed_at)->format('d M Y, H:i') }}</div>
                                            @endif
                                            <div class="mt-3">
                                                <a class="ajax-optout" data-no-ajax href="{{ $req->verify_url }}" target="_blank" class="btn btn-success btn-sm w-100 ajax-optout" data-no-ajax>
                                                    <i class="bi bi-box-arrow-up-right me-1"></i>Buka Halaman Verifikasi
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach

                    @if($ttd->requests->isEmpty())
                    <div class="text-center text-muted py-4 small">
                        <i class="bi bi-people fs-3 d-block mb-2 opacity-25"></i>Belum ada penanda tangan
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- File Viewer Modal --}}
@if($ttd->isFileViewable())
<div class="modal fade" id="fileViewModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width:920px;">
        <div class="modal-content border-0 shadow-lg" style="height:92vh;display:flex;flex-direction:column;">
            <div class="modal-header border-bottom py-2 px-3 flex-shrink-0">
                <span class="fw-semibold small"><i class="bi bi-file-earmark me-2"></i>{{ $ttd->file_original_name }}</span>
                <div class="d-flex gap-2 ms-auto align-items-center">
                    @php $isPdf = str_contains(strtolower($ttd->file_mime ?? ''), 'pdf'); @endphp
                    @if($isPdf)
                    <button class="btn btn-outline-secondary btn-sm" id="btnPrevPage"><i class="bi bi-chevron-left"></i></button>
                    <span class="small" id="pageInfo" style="white-space:nowrap;">Hal 1</span>
                    <button class="btn btn-outline-secondary btn-sm" id="btnNextPage"><i class="bi bi-chevron-right"></i></button>
                    @endif
                    <a href="{{ route('ttd.download', $ttd) }}" class="btn btn-outline-primary btn-sm ajax-optout" data-no-ajax>
                        <i class="bi bi-download me-1"></i>Download
                    </a>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
            </div>
            <div class="modal-body p-0 flex-grow-1 overflow-auto d-flex align-items-start justify-content-center bg-secondary bg-opacity-10">
                @if($isPdf)
                <div id="pdfContainer" style="width:100%;padding:16px;box-sizing:border-box;">
                    <div id="pdfLoadMsg" class="text-center text-muted py-5">
                        <div class="spinner-border spinner-border-sm me-2"></div>Memuat dokumen...
                    </div>
                </div>
                @elseif(str_contains(strtolower($ttd->file_mime ?? ''), 'image'))
                <img src="{{ route('ttd.view', $ttd) }}"
                    style="max-width:100%;object-fit:contain;display:block;margin:auto;padding:16px;"
                    alt="{{ $ttd->file_original_name }}">
                @else
                <div class="d-flex align-items-center justify-content-center h-100 text-muted flex-column gap-3 py-5">
                    <i class="bi bi-file-earmark fs-1 opacity-25"></i>
                    <p class="small">Pratinjau tidak tersedia untuk jenis file ini.</p>
                    <a href="{{ route('ttd.download', $ttd) }}" class="btn btn-primary btn-sm ajax-optout" data-no-ajax>
                        <i class="bi bi-download me-1"></i>Download File
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@if($isPdf)
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
const PDF_URL   = '{{ route('ttd.view', $ttd) }}';
const PDF_WORKER = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
pdfjsLib.GlobalWorkerOptions.workerSrc = PDF_WORKER;

let pdfDoc     = null;
let currentPage = 1;
let totalPages  = 1;
let rendering  = false;

async function renderPage(num) {
    if (rendering) return;
    rendering = true;
    const container = document.getElementById('pdfContainer');
    const page = await pdfDoc.getPage(num);
    const viewport = page.getViewport({ scale: Math.min((container.clientWidth - 32) / page.getViewport({scale:1}).width, 2) });

    // Remove old canvas
    const old = container.querySelector('canvas');
    if (old) old.remove();
    document.getElementById('pdfLoadMsg')?.remove();

    const canvas = document.createElement('canvas');
    canvas.style.cssText = 'display:block;margin:0 auto;box-shadow:0 2px 12px rgba(0,0,0,.15);border-radius:4px;';
    canvas.width  = viewport.width;
    canvas.height = viewport.height;
    container.appendChild(canvas);

    await page.render({ canvasContext: canvas.getContext('2d'), viewport }).promise;
    document.getElementById('pageInfo').textContent = `Hal ${num} / ${totalPages}`;
    rendering = false;
}

document.getElementById('fileViewModal').addEventListener('show.bs.modal', async () => {
    if (pdfDoc) return;
    try {
        pdfDoc = await pdfjsLib.getDocument(PDF_URL).promise;
        totalPages = pdfDoc.numPages;
        await renderPage(1);
    } catch(e) {
        document.getElementById('pdfContainer').innerHTML =
            '<div class="text-center text-danger py-5"><i class="bi bi-exclamation-triangle me-2"></i>Gagal memuat PDF.</div>';
    }
});

document.getElementById('btnPrevPage').addEventListener('click', () => {
    if (currentPage > 1) { currentPage--; renderPage(currentPage); }
});
document.getElementById('btnNextPage').addEventListener('click', () => {
    if (currentPage < totalPages) { currentPage++; renderPage(currentPage); }
});
</script>
@endif
@endif

<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
const qrRendered = {};
function renderQR(id, url) {
    if (qrRendered[id]) return;
    qrRendered[id] = true;
    const el = document.getElementById('qr_' + id);
    if (!el) return;
    el.innerHTML = '';
    new QRCode(el, {
        text: url,
        width: 150,
        height: 150,
        colorDark: '#1e3a5f',
        colorLight: '#ffffff',
        correctLevel: QRCode.CorrectLevel.M
    });
}
</script>
@endsection


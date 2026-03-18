@extends('layouts.app')

@section('title', 'Detail Surat Jalan')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-truck"></i> Detail Surat Jalan</h2>
        <a href="{{ route('surat-jalan.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Informasi Surat Jalan</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Nomor SJ:</strong>
                            <p>{{ $suratJalan->nomor_sj }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Status:</strong>
                            <p>
                                @php
                                    $statusClass = match($suratJalan->status) {
                                        'draft'            => 'secondary',
                                        'menunggu_approval'=> 'warning',
                                        'disetujui_manager'=> 'success',
                                        'dikirim'          => 'info',
                                        'diterima'         => 'primary',
                                        'selesai'          => 'dark',
                                        'ditolak'          => 'danger',
                                        default            => 'secondary'
                                    };
                                    $statusLabel = match($suratJalan->status) {
                                        'draft'            => 'Draft',
                                        'menunggu_approval'=> 'Menunggu Approval Manager',
                                        'disetujui_manager'=> 'Disetujui Manager',
                                        'dikirim'          => 'Sedang Dikirim',
                                        'diterima'         => 'Diterima',
                                        'selesai'          => 'Selesai',
                                        'ditolak'          => 'Ditolak',
                                        default            => ucfirst($suratJalan->status)
                                    };
                                @endphp
                                <span class="badge bg-{{ $statusClass }}">{{ $statusLabel }}</span>
                            </p>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Tanggal:</strong>
                            <p>{{ \Carbon\Carbon::parse($suratJalan->tanggal)->format('d F Y') }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>QR Code:</strong>
                            <p style="margin-top:6px;">
                                {!! QrCode::size(100)->generate($suratJalan->qr_code_url) !!}
                            </p>
                            <div style="font-size:.7rem;color:#6b7280;">Scan untuk verifikasi keaslian SJ</div>
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Pengirim:</strong>
                            <p>{{ $suratJalan->pengirim_nama }}<br>
                            {{ $suratJalan->pengirim_alamat }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Penerima:</strong>
                            <p>{{ $suratJalan->penerima_nama }}<br>
                            {{ $suratJalan->penerima_alamat }}</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <strong>Catatan:</strong>
                        <p>{{ $suratJalan->catatan ?? '-' }}</p>
                    </div>

                    {{-- Catatan dari proses approval / penerimaan --}}
                    @if($suratJalan->catatan_approval_manager || $suratJalan->catatan_penerima)
                    <hr>
                    <h6 class="fw-semibold text-muted small text-uppercase mb-3"><i class="bi bi-chat-left-text me-1"></i> Catatan Proses</h6>

                    @if($suratJalan->catatan_approval_manager)
                    <div class="alert {{ $suratJalan->status === 'ditolak' ? 'alert-danger' : 'alert-success' }} py-2 mb-2">
                        <strong class="small"><i class="bi bi-person-check me-1"></i>Catatan Manager:</strong>
                        <div class="mt-1">{{ $suratJalan->catatan_approval_manager }}</div>
                    </div>
                    @endif

                    @if($suratJalan->catatan_penerima)
                    <div class="alert alert-info py-2 mb-2">
                        <strong class="small"><i class="bi bi-check2-all me-1"></i>Catatan Penerima:</strong>
                        <div class="mt-1">{{ $suratJalan->catatan_penerima }}</div>
                    </div>
                    @endif
                    @endif
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Detail Barang</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Barang</th>
                                    <th>Jumlah</th>
                                    <th>Satuan</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($suratJalan->details as $index => $detail)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $detail->barang->nama_barang ?? '-' }}</td>
                                    <td>{{ number_format($detail->qty, 0, ',', '.') }}</td>
                                    <td>{{ $detail->barang->satuan->nama_satuan ?? '-' }}</td>
                                    <td>{{ $detail->keterangan ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">Aksi</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('surat-jalan.print', $suratJalan) }}" target="_blank" class="btn btn-primary ajax-optout" data-no-ajax>
                            <i class="bi bi-printer"></i> Print
                        </a>
                        <a href="{{ route('surat-jalan.pdf', $suratJalan) }}" class="btn btn-outline-danger ajax-optout" data-no-ajax>
                            <i class="bi bi-file-earmark-pdf"></i> Download PDF
                        </a>

                        {{-- Staff OC: Ajukan ke Manager (only on draft) --}}
                        @if(Auth::user()->hasAnyRole(['super_admin', 'staff_oc']) && $suratJalan->status == 'draft')
                            <hr class="my-1">
                            <h6 class="fw-semibold small text-muted text-uppercase mb-2">Approval</h6>
                            <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#submitToManagerModal">
                                <i class="bi bi-send me-1"></i> Ajukan ke Manager
                            </button>
                        @endif

                        {{-- Manager: Setujui / Tolak (only on menunggu_approval) --}}
                        @if(Auth::user()->hasAnyRole(['super_admin', 'manager']) && $suratJalan->status == 'menunggu_approval')
                            <hr class="my-1">
                            <h6 class="fw-semibold small text-muted text-uppercase mb-2">Approval Manager</h6>
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#approveManagerSJModal">
                                <i class="bi bi-check-circle me-1"></i> Setujui
                            </button>
                            <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#rejectManagerSJModal">
                                <i class="bi bi-x-circle me-1"></i> Tolak
                            </button>
                        @endif

                        {{-- Staff OC: Kirim (only after manager approved) --}}
                        @if(Auth::user()->hasAnyRole(['super_admin', 'staff_oc']) && $suratJalan->status == 'disetujui_manager')
                            <hr class="my-1">
                            <h6 class="fw-semibold small text-muted text-uppercase mb-2">Pengiriman</h6>
                            <button type="button" class="btn btn-info text-white" data-bs-toggle="modal" data-bs-target="#markSentModal">
                                <i class="bi bi-truck me-1"></i> Tandai Dikirim
                            </button>
                        @endif

                        {{-- Penerima / Cabang: Konfirmasi Diterima --}}
                        @if(Auth::user()->hasAnyRole(['super_admin', 'cabang']) && $suratJalan->status == 'dikirim')
                            <hr class="my-1">
                            <h6 class="fw-semibold small text-muted text-uppercase mb-2">Konfirmasi</h6>
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#receivedModal">
                                <i class="bi bi-check2-all me-1"></i> Konfirmasi Diterima
                            </button>
                        @endif

                        {{-- Info status --}}
                        @if($suratJalan->status == 'menunggu_approval')
                            <div class="alert alert-warning border-0 small py-2 px-3 mb-0 mt-1">
                                <i class="bi bi-hourglass-split me-1"></i> Menunggu persetujuan Manager
                            </div>
                        @elseif($suratJalan->status == 'disetujui_manager')
                            <div class="alert alert-success border-0 small py-2 px-3 mb-0 mt-1">
                                <i class="bi bi-check-circle me-1"></i> Disetujui Manager — siap dikirim
                            </div>
                        @elseif($suratJalan->status == 'ditolak')
                            <div class="alert alert-danger border-0 small py-2 px-3 mb-0 mt-1">
                                <i class="bi bi-x-circle me-1"></i> Ditolak Manager
                                @if($suratJalan->catatan_approval_manager)
                                    <div class="mt-1 text-danger-emphasis">{{ $suratJalan->catatan_approval_manager }}</div>
                                @endif
                            </div>
                        @elseif($suratJalan->status == 'dikirim')
                            <div class="alert alert-info border-0 small py-2 px-3 mb-0 mt-1">
                                <i class="bi bi-truck me-1"></i> Sedang dalam perjalanan
                            </div>
                        @elseif(in_array($suratJalan->status, ['diterima', 'selesai']))
                            @if($suratJalan->kondisi_penerimaan == 'sesuai')
                            <div class="alert alert-success border-0 py-2 px-3 mb-0 mt-1">
                                <i class="bi bi-check-circle-fill me-1"></i>
                                <strong>Barang Diterima — Sesuai</strong>
                                <div class="small mt-1 text-success-emphasis">Semua barang yang dikirim cocok dengan yang diterima.</div>
                                @if($suratJalan->catatan_penerima)
                                    <div class="small mt-1"><em>Catatan: {{ $suratJalan->catatan_penerima }}</em></div>
                                @endif
                            </div>
                            @elseif($suratJalan->kondisi_penerimaan == 'tidak_sesuai')
                            <div class="alert alert-warning border-0 py-2 px-3 mb-0 mt-1">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                <strong>Barang Diterima — Ada Ketidaksesuaian</strong>
                                @if($suratJalan->detail_ketidaksesuaian)
                                    <div class="small mt-1 text-warning-emphasis">{{ $suratJalan->detail_ketidaksesuaian }}</div>
                                @endif
                                @if($suratJalan->catatan_penerima)
                                    <div class="small mt-1"><em>Catatan: {{ $suratJalan->catatan_penerima }}</em></div>
                                @endif
                            </div>
                            @else
                            <div class="alert alert-primary border-0 small py-2 px-3 mb-0 mt-1">
                                <i class="bi bi-check2-all me-1"></i> Barang telah diterima
                            </div>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal: Ajukan ke Manager --}}
<div class="modal fade" id="submitToManagerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-semibold">
                    <i class="bi bi-send text-warning me-2"></i> Ajukan ke Manager
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('surat-jalan.submit-to-manager', $suratJalan) }}" method="POST">
                @csrf
                <div class="modal-body px-4">
                    <p class="text-muted mb-3">Yakin ingin mengajukan Surat Jalan ini ke Manager untuk disetujui?</p>
                    <div class="bg-light rounded p-3">
                        <small class="text-muted d-block">No. SJ</small>
                        <strong>{{ $suratJalan->nomor_sj }}</strong>
                    </div>
                    <p class="small text-muted mt-3 mb-0">
                        <i class="bi bi-info-circle me-1"></i> Setelah diajukan, Manager akan menerima notifikasi untuk memberikan persetujuan.
                    </p>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-send me-1"></i> Ya, Ajukan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal: Manager Setujui --}}
<div class="modal fade" id="approveManagerSJModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-semibold">
                    <i class="bi bi-check-circle text-success me-2"></i> Setujui Surat Jalan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('surat-jalan.approve-manager', $suratJalan) }}" method="POST">
                @csrf
                <div class="modal-body px-4">
                    <p class="text-muted mb-3">Setujui Surat Jalan ini? Staff OC akan segera dapat mengirimkan barang.</p>
                    <div class="bg-light rounded p-3 mb-3">
                        <small class="text-muted d-block">No. SJ</small>
                        <strong>{{ $suratJalan->nomor_sj }}</strong>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Catatan (Opsional)</label>
                        <textarea name="catatan" class="form-control" rows="3" placeholder="Tambahkan catatan jika diperlukan..."></textarea>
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

{{-- Modal: Manager Tolak --}}
<div class="modal fade" id="rejectManagerSJModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-semibold">
                    <i class="bi bi-x-circle text-danger me-2"></i> Tolak Surat Jalan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('surat-jalan.reject-manager', $suratJalan) }}" method="POST">
                @csrf
                <div class="modal-body px-4">
                    <div class="alert alert-danger border-0 bg-danger bg-opacity-10 py-2 px-3 mb-3 small">
                        <i class="bi bi-exclamation-triangle me-1"></i> Surat Jalan yang ditolak harus diperbaiki oleh Staff OC.
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea name="alasan_penolakan" class="form-control" rows="4" required placeholder="Tuliskan alasan penolakan..."></textarea>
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

{{-- Modal: Tandai Dikirim --}}
<div class="modal fade" id="markSentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-semibold">
                    <i class="bi bi-truck text-info me-2"></i> Tandai Dikirim
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('surat-jalan.mark-sent', $suratJalan) }}" method="POST">
                @csrf
                <div class="modal-body px-4">
                    <p class="text-muted mb-3">Konfirmasi bahwa barang untuk Surat Jalan ini sudah dikirim?</p>
                    <div class="bg-light rounded p-3">
                        <small class="text-muted d-block">No. SJ</small>
                        <strong>{{ $suratJalan->nomor_sj }}</strong>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info text-white">
                        <i class="bi bi-truck me-1"></i> Ya, Tandai Dikirim
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal: Konfirmasi Diterima --}}
<div class="modal fade" id="receivedModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background:#eaf7ef;border-bottom:1px solid #c3e6d0;">
                <h5 class="modal-title fw-semibold">
                    <i class="bi bi-check2-all text-success me-2"></i> Konfirmasi Penerimaan Barang
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('surat-jalan.mark-received', $suratJalan) }}" method="POST">
                @csrf
                <div class="modal-body px-4 py-3">

                    {{-- Daftar Barang --}}
                    <p class="fw-semibold mb-2">Daftar Barang yang Dikirim:</p>
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center" style="width:40px">No</th>
                                    <th>Nama Barang</th>
                                    <th class="text-center">Jml Dikirim</th>
                                    <th class="text-center">Satuan</th>
                                    <th>Keterangan SP</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($suratJalan->details as $i => $detail)
                                <tr>
                                    <td class="text-center">{{ $i + 1 }}</td>
                                    <td class="fw-semibold">{{ $detail->barang->nama_barang ?? '-' }}</td>
                                    <td class="text-center">{{ $detail->qty }}</td>
                                    <td class="text-center">{{ $detail->barang->satuan->nama_satuan ?? '-' }}</td>
                                    <td class="text-muted small">{{ $detail->keterangan ?: '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Kondisi Penerimaan --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kondisi Penerimaan <span class="text-danger">*</span></label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="kondisi_penerimaan"
                                       id="kondisiSesuai" value="sesuai" required
                                       onchange="toggleKetidaksesuaian(this.value)">
                                <label class="form-check-label text-success fw-semibold" for="kondisiSesuai">
                                    <i class="bi bi-check-circle-fill me-1"></i> Sesuai — Semua barang cocok dengan yang dikirim
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="kondisi_penerimaan"
                                       id="kondisiTidakSesuai" value="tidak_sesuai"
                                       onchange="toggleKetidaksesuaian(this.value)">
                                <label class="form-check-label text-danger fw-semibold" for="kondisiTidakSesuai">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Tidak Sesuai — Ada perbedaan
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- Detail Ketidaksesuaian (tampil jika tidak sesuai) --}}
                    <div id="boxKetidaksesuaian" class="mb-3 d-none">
                        <label class="form-label fw-semibold text-danger">Detail Ketidaksesuaian <span class="text-danger">*</span></label>
                        <textarea name="detail_ketidaksesuaian" id="detailKetidaksesuaian" class="form-control border-danger" rows="3"
                                  placeholder="Contoh: Kertas A4 dikirim 20 rim, diterima hanya 18 rim. Toner tidak ada."></textarea>
                        <div class="form-text text-danger">Jelaskan barang mana yang tidak sesuai, kurang, atau rusak.</div>
                    </div>

                    {{-- Catatan Penerima --}}
                    <div class="mb-1">
                        <label class="form-label fw-semibold small">Catatan Tambahan Penerima (Opsional)</label>
                        <textarea name="catatan_penerima" class="form-control" rows="2" placeholder="Kondisi kemasan, waktu penerimaan, dsb..."></textarea>
                    </div>

                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success" id="btnKonfirmasiDiterima" disabled>
                        <i class="bi bi-check2-all me-1"></i> Konfirmasi Diterima
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleKetidaksesuaian(val) {
    const box = document.getElementById('boxKetidaksesuaian');
    const detailInput = document.getElementById('detailKetidaksesuaian');
    const btn = document.getElementById('btnKonfirmasiDiterima');
    if (val === 'tidak_sesuai') {
        box.classList.remove('d-none');
        detailInput.required = true;
    } else {
        box.classList.add('d-none');
        detailInput.required = false;
        detailInput.value = '';
    }
    btn.disabled = false;
}
</script>

@endsection

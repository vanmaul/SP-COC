<?php

namespace App\Http\Controllers;

use App\Models\SuratJalan;
use App\Models\SuratPermintaan;
use App\Models\DigitalSignature;
use App\Services\SuratJalanService;
use App\Http\Requests\SuratJalanRequest;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class SuratJalanController extends Controller
{
    public function __construct(
        protected SuratJalanService $service
    ) {}

    public function index(Request $request)
    {
        $user  = auth()->user();
        $query = SuratJalan::with(['cabang', 'suratPermintaan', 'createdBy']);

        // Kepala cabang hanya melihat SJ untuk cabangnya sendiri
        if ($user->isKepalaCabang() && $user->cabang_id) {
            $query->where('cabang_id', $user->cabang_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_sj', 'like', "%{$search}%")
                  ->orWhere('penerima_nama', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $suratJalans = $query->latest('tanggal')->paginate(15);

        return view('surat-jalan.index', compact('suratJalans'));
    }

    public function create(Request $request)
    {
        $spId = $request->query('sp_id');

        if ($spId) {
            $suratPermintaan = SuratPermintaan::with(['details.barang.satuan', 'cabang'])
                ->findOrFail($spId);
        } else {
            $suratPermintaan = null;
        }

        // SP yang sudah disetujui dan belum punya SJ
        $eligibleSPs = SuratPermintaan::with('cabang')
            ->whereIn('status', ['disetujui', 'disetujui_manager', 'diproses_oc'])
            ->whereDoesntHave('suratJalan')
            ->latest('tanggal')
            ->get();

        $nextNomorSJ = \App\Models\SuratJalan::generateNomorSJ();

        return view('surat-jalan.create', compact('suratPermintaan', 'eligibleSPs', 'nextNomorSJ'));
    }

    public function store(SuratJalanRequest $request)
    {
        try {
            $suratPermintaan = SuratPermintaan::findOrFail($request->surat_permintaan_id);
            $suratJalan = $this->service->createFromSuratPermintaan($suratPermintaan, $request->validated());

            return redirect()
                ->route('surat-jalan.show', $suratJalan->id)
                ->with('success', 'Surat Jalan berhasil dibuat');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal membuat Surat Jalan: ' . $e->getMessage());
        }
    }

    public function show(SuratJalan $suratJalan)
    {
        // Kepala cabang hanya boleh melihat SJ untuk cabangnya sendiri
        $user = auth()->user();
        if ($user->isKepalaCabang() && $user->cabang_id) {
            abort_if(
                $suratJalan->cabang_id != $user->cabang_id,
                403,
                'Anda tidak memiliki akses ke Surat Jalan ini.'
            );
        }

        $suratJalan->load([
            'details.barang.satuan',
            'cabang',
            'suratPermintaan',
            'createdBy',
            'signedByOc',
            'signedByManager',
            'signedByPenerima'
        ]);

        return view('surat-jalan.show', compact('suratJalan'));
    }

    public function markAsSent(SuratJalan $suratJalan)
    {
        try {
            $this->service->markAsSent($suratJalan);

            return back()->with('success', 'Surat Jalan ditandai sedang dikirim');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memperbarui status: ' . $e->getMessage());
        }
    }

    public function submitToManager(SuratJalan $suratJalan)
    {
        try {
            $this->service->submitToManager($suratJalan);

            return back()->with('success', 'Surat Jalan berhasil diajukan ke Manager untuk persetujuan');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengajukan: ' . $e->getMessage());
        }
    }

    public function approveByManager(Request $request, SuratJalan $suratJalan)
    {
        try {
            $this->service->approveByManager($suratJalan, $request->catatan);

            return back()->with('success', 'Surat Jalan berhasil disetujui');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyetujui: ' . $e->getMessage());
        }
    }

    public function rejectByManager(Request $request, SuratJalan $suratJalan)
    {
        $request->validate(['alasan_penolakan' => 'required|string|min:5']);

        try {
            $this->service->rejectByManager($suratJalan, $request->alasan_penolakan);

            return back()->with('success', 'Surat Jalan ditolak');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menolak: ' . $e->getMessage());
        }
    }

    public function markAsReceived(Request $request, SuratJalan $suratJalan)
    {
        // Kepala cabang hanya boleh konfirmasi penerimaan untuk cabangnya sendiri
        $user = auth()->user();
        if ($user->isKepalaCabang()) {
            abort_if(
                $user->cabang_id != $suratJalan->cabang_id,
                403,
                'Anda hanya dapat menerima barang untuk cabang Anda sendiri.'
            );
        }

        $request->validate([
            'kondisi_penerimaan'      => 'required|in:sesuai,tidak_sesuai',
            'detail_ketidaksesuaian'  => 'required_if:kondisi_penerimaan,tidak_sesuai|nullable|string|min:5',
            'catatan_penerima'        => 'nullable|string',
        ]);

        try {
            $this->service->markAsReceived($suratJalan, $request->catatan_penerima);

            // Simpan data kondisi penerimaan
            $suratJalan->update([
                'kondisi_penerimaan'     => $request->kondisi_penerimaan,
                'detail_ketidaksesuaian' => $request->kondisi_penerimaan === 'tidak_sesuai'
                                            ? $request->detail_ketidaksesuaian
                                            : null,
            ]);

            $msg = $request->kondisi_penerimaan === 'sesuai'
                ? 'Barang telah dikonfirmasi diterima dan sesuai.'
                : 'Barang diterima dengan catatan ketidaksesuaian.';

            return back()->with('success', $msg);
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengonfirmasi penerimaan: ' . $e->getMessage());
        }
    }

    public function signByOC(SuratJalan $suratJalan)
    {
        try {
            $this->service->signByOC($suratJalan);

            return back()->with('success', 'Surat Jalan berhasil ditandatangani');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menandatangani: ' . $e->getMessage());
        }
    }

    public function signByManager(SuratJalan $suratJalan)
    {
        try {
            $this->service->signByManager($suratJalan);

            return back()->with('success', 'Surat Jalan berhasil ditandatangani');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menandatangani: ' . $e->getMessage());
        }
    }

    public function verify(string $qrCode)
    {
        $suratJalan = $this->service->verifyByQrCode($qrCode);

        if (!$suratJalan) {
            return view('surat-jalan.verify-invalid');
        }

        return view('surat-jalan.verify', compact('suratJalan'));
    }

    public function print(SuratJalan $suratJalan)
    {
        $suratJalan->load([
            'details.barang.satuan',
            'cabang',
            'suratPermintaan',
            'signedByOc',
            'signedByManager'
        ]);
        $signatures = DigitalSignature::with('user')->forDocument($suratJalan)->get();

        return view('surat-jalan.pdf', compact('suratJalan', 'signatures'));
    }

    public function downloadPdf(SuratJalan $suratJalan)
    {
        $suratJalan->load([
            'details.barang.satuan',
            'cabang',
            'suratPermintaan',
            'signedByOc',
            'signedByManager'
        ]);
        $signatures = DigitalSignature::with('user')->forDocument($suratJalan)->get();

        $pdf = Pdf::loadView('surat-jalan.pdf', compact('suratJalan', 'signatures'))
            ->setPaper('a4', 'landscape');

        $filename = 'SuratJalan-' . ($suratJalan->nomor_sj ?? $suratJalan->id) . '.pdf';

        return $pdf->download($filename);
    }
}

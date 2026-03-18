<?php

namespace App\Http\Controllers;

use App\Models\SuratPermintaan;
use App\Models\Cabang;
use App\Models\Barang;
use App\Models\DigitalSignature;
use App\Services\SuratPermintaanService;
use App\Http\Requests\SuratPermintaanRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuratPermintaanController extends Controller
{
    public function __construct(
        protected SuratPermintaanService $service
    ) {}

    public function index(Request $request)
    {
        $query = SuratPermintaan::with(['cabang', 'user']);

        // Filter by role
        $user = Auth::user();
        if ($user->isCabang()) {
            $query->where('user_id', $user->id);
        } elseif ($user->isKepalaCabang()) {
            // Kepala Cabang melihat SP dari cabangnnya: diajukan s/d selesai
            $query->where('cabang_id', $user->cabang_id)
                  ->whereIn('status', ['diajukan', 'disetujui_kepala_cabang', 'disetujui_ra', 'disetujui_manager', 'diproses_oc', 'selesai', 'revisi', 'ditolak', 'dibatalkan']);
        } elseif ($user->isKepalaReportAnalyst()) {
            $query->whereIn('status', ['disetujui_kepala_cabang', 'disetujui_ra', 'disetujui_manager', 'diproses_oc', 'selesai']);
        } elseif ($user->isManager()) {
            // Manager melihat semua SP tanpa filter status
        } elseif ($user->isStaffOC()) {
            // Staff OC hanya melihat SP yang sudah disetujui ke atas
            $query->whereIn('status', ['disetujui_kepala_cabang', 'disetujui_ra', 'disetujui', 'disetujui_manager', 'diproses_oc', 'selesai']);
        }

        // Search & filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_sp', 'like', "%{$search}%")
                  ->orWhere('keperluan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('cabang_id')) {
            $query->where('cabang_id', $request->cabang_id);
        }

        $suratPermintaans = $query->latest('tanggal')->paginate(25);
        $cabangs = Cabang::where('is_active', true)->get();

        return view('surat-permintaan.index', compact('suratPermintaans', 'cabangs'));
    }

    public function create()
    {
        $cabangs = Cabang::where('is_active', true)->orderBy('nama_cabang')->get();
        $barangs  = Barang::where('is_active', true)->with(['kategori', 'satuan'])->get();
        $nextNomorSP = \App\Models\SuratPermintaan::generateNomorSP();
        $barangsJson = $barangs->map(function ($b) {
            return [
                'id'          => $b->id,
                'kode_barang' => $b->kode_barang,
                'nama_barang' => $b->nama_barang,
                'jenis'       => $b->jenis,
                'satuan'      => ['nama_satuan' => $b->satuan->nama_satuan],
            ];
        })->values();

        return view('surat-permintaan.create', compact('cabangs', 'barangs', 'nextNomorSP', 'barangsJson'));
    }


    public function store(SuratPermintaanRequest $request)
    {
        try {
            $data = collect($request->validated())->except('_action')->toArray();
            $suratPermintaan = $this->service->create($data);

            if (Auth::user()->isStaffOC()) {
                $this->service->submitDirectToManager($suratPermintaan);

                return redirect()
                    ->route('surat-permintaan.show', $suratPermintaan->id)
                    ->with('success', 'Surat Permintaan berhasil dibuat dan diajukan ke Manager.');
            }

            // Staff OC: langsung ajukan ke Manager (skip approval chain)
            if ($request->input('_action') === 'submit_manager') {
                $this->service->submitDirectToManager($suratPermintaan);
                return redirect()
                    ->route('surat-permintaan.show', $suratPermintaan->id)
                    ->with('success', 'Surat Permintaan berhasil dibuat dan diajukan ke Manager.');
            }

            return redirect()
                ->route('surat-permintaan.show', $suratPermintaan->id)
                ->with('success', 'Surat Permintaan berhasil dibuat');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal membuat Surat Permintaan: ' . $e->getMessage());
        }
    }

    public function show(SuratPermintaan $suratPermintaan)
    {
        $suratPermintaan->load(['details.barang.satuan', 'cabang', 'user', 'suratJalan']);
        $signatures = DigitalSignature::with('user')
            ->forDocument($suratPermintaan)
            ->where('signed_at', '>=', $suratPermintaan->created_at)
            ->get();

        return view('surat-permintaan.show', compact('suratPermintaan', 'signatures'));
    }

    public function edit(SuratPermintaan $suratPermintaan)
    {
        if (!Auth::user()->isSuperAdmin() && !$suratPermintaan->canEdit()) {
            return back()->with('error', 'Surat Permintaan tidak dapat diedit');
        }

        $cabangs = Cabang::where('is_active', true)->get();
        $barangs = Barang::where('is_active', true)->with(['kategori', 'satuan'])->get();
        $suratPermintaan->load('details.barang');

        return view('surat-permintaan.edit', compact('suratPermintaan', 'cabangs', 'barangs'));
    }

    public function update(SuratPermintaanRequest $request, SuratPermintaan $suratPermintaan)
    {
        try {
            $this->service->update($suratPermintaan, $request->validated());

            return redirect()
                ->route('surat-permintaan.show', $suratPermintaan->id)
                ->with('success', 'Surat Permintaan berhasil diupdate');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal mengupdate Surat Permintaan: ' . $e->getMessage());
        }
    }

    public function destroy(SuratPermintaan $suratPermintaan)
    {
        try {
            $this->service->delete($suratPermintaan);

            return redirect()
                ->route('surat-permintaan.index')
                ->with('success', 'Surat Permintaan berhasil dihapus');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus Surat Permintaan: ' . $e->getMessage());
        }
    }

    public function submit(SuratPermintaan $suratPermintaan)
    {
        try {
            $this->service->submit($suratPermintaan);

            return back()->with('success', 'Surat Permintaan berhasil diajukan');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengajukan Surat Permintaan: ' . $e->getMessage());
        }
    }

    public function approveKepalaCabang(Request $request, SuratPermintaan $suratPermintaan)
    {
        try {
            $this->service->approveByKepalaCabang($suratPermintaan, $request->catatan);

            return back()->with('success', 'Surat Permintaan berhasil disetujui oleh Kepala Cabang');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyetujui Surat Permintaan: ' . $e->getMessage());
        }
    }

    public function reviseKepalaCabang(Request $request, SuratPermintaan $suratPermintaan)
    {
        $request->validate([
            'catatan_revisi' => 'required|string|max:1000',
        ]);

        try {
            $this->service->reviseByKepalaCabang($suratPermintaan, $request->catatan_revisi);

            return back()->with('success', 'Surat Permintaan dikembalikan untuk revisi');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal melakukan revisi: ' . $e->getMessage());
        }
    }

    public function rejectKepalaCabang(Request $request, SuratPermintaan $suratPermintaan)
    {
        $request->validate([
            'alasan_penolakan' => 'required|string|max:1000',
        ]);

        try {
            $this->service->rejectByKepalaCabang($suratPermintaan, $request->alasan_penolakan);

            return back()->with('success', 'Surat Permintaan telah ditolak');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menolak Surat Permintaan: ' . $e->getMessage());
        }
    }

    public function approveRA(Request $request, SuratPermintaan $suratPermintaan)
    {
        try {
            $this->service->approveByRA($suratPermintaan, $request->catatan);

            return back()->with('success', 'Surat Permintaan berhasil disetujui oleh SPV Report Analyst');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyetujui Surat Permintaan: ' . $e->getMessage());
        }
    }

    public function approveManager(Request $request, SuratPermintaan $suratPermintaan)
    {
        try {
            $this->service->approveByManager(
                $suratPermintaan,
                $request->catatan,
                $request->approved_qty
            );

            return back()->with('success', 'Surat Permintaan berhasil disetujui');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyetujui Surat Permintaan: ' . $e->getMessage());
        }
    }

    public function revise(Request $request, SuratPermintaan $suratPermintaan)
    {
        $request->validate([
            'catatan_revisi' => 'required|string|max:1000',
        ]);

        try {
            $this->service->revise($suratPermintaan, $request->catatan_revisi);

            return back()->with('success', 'Surat Permintaan dikembalikan untuk revisi');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal melakukan revisi: ' . $e->getMessage());
        }
    }

    public function reject(Request $request, SuratPermintaan $suratPermintaan)
    {
        $request->validate([
            'alasan_penolakan' => 'required|string|max:1000',
        ]);

        try {
            if (Auth::user()->hasRole(['super_admin', 'staff_oc']) && $suratPermintaan->status === 'disetujui_ra') {
                $this->service->rejectByStaffOC($suratPermintaan, $request->alasan_penolakan);

                return back()->with('success', 'Surat Permintaan telah ditolak');
            }

            $this->service->reject($suratPermintaan, $request->alasan_penolakan);

            return back()->with('success', 'Surat Permintaan telah ditolak');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menolak Surat Permintaan: ' . $e->getMessage());
        }
    }

    public function print(SuratPermintaan $suratPermintaan)
    {
        $suratPermintaan->load(['details.barang.satuan', 'cabang', 'user']);
        $signatures = DigitalSignature::with('user')
            ->forDocument($suratPermintaan)
            ->where('signed_at', '>=', $suratPermintaan->created_at)
            ->get();

        return view('surat-permintaan.print', compact('suratPermintaan', 'signatures'));
    }

    public function cancel(Request $request, SuratPermintaan $suratPermintaan)
    {
        $request->validate([
            'alasan' => 'required|string|max:1000',
        ]);

        try {
            $this->service->cancel($suratPermintaan, $request->alasan);

            return redirect()
                ->route('surat-permintaan.show', $suratPermintaan)
                ->with('success', 'Surat Permintaan berhasil dibatalkan');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal membatalkan Surat Permintaan: ' . $e->getMessage());
        }
    }

    public function cancelForRevision(Request $request, SuratPermintaan $suratPermintaan)
    {
        $request->validate([
            'alasan' => 'required|string|max:1000',
        ]);

        try {
            $this->service->cancelForRevision($suratPermintaan, $request->alasan);

            return redirect()
                ->route('surat-permintaan.edit', $suratPermintaan)
                ->with('success', 'Surat Permintaan ditarik untuk revisi. Silakan edit dan ajukan kembali.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menarik Surat Permintaan: ' . $e->getMessage());
        }
    }

    public function forwardToManager(SuratPermintaan $suratPermintaan)
    {
        try {
            // Pastikan status adalah disetujui_ra (sudah disetujui SPV Report Analyst)
            if ($suratPermintaan->status !== 'disetujui_ra') {
                return back()->with('error', 'SP ini tidak dapat diteruskan ke Manager. SP harus sudah disetujui SPV Report Analyst. Status saat ini: ' . $suratPermintaan->status);
            }

            $this->service->forwardToManager($suratPermintaan);

            return redirect()
                ->route('dashboard')
                ->with('success', 'SP ' . $suratPermintaan->nomor_sp . ' berhasil diteruskan ke Manager untuk approval');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal meneruskan SP ke Manager: ' . $e->getMessage());
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\SuratPembelian;
use App\Models\SuratPembelianDetail;
use App\Models\DigitalSignature;
use App\Services\DigitalSignatureService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuratPembelianController extends Controller
{
    public function __construct(
        protected DigitalSignatureService $signatureService
    ) {}

    public function index()
    {
        $suratPembelians = SuratPembelian::with(['createdBy'])
            ->latest()
            ->paginate(15);

        return view('surat-pembelian.index', compact('suratPembelians'));
    }

    public function show(SuratPembelian $suratPembelian)
    {
        $suratPembelian->load(['details', 'createdBy', 'approvedBy']);
        return view('surat-pembelian.show', compact('suratPembelian'));
    }

    public function create()
    {
        $nextNomorSPB = \App\Models\SuratPembelian::generateNomorSPB();
        return view('surat-pembelian.create', compact('nextNomorSPB'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal'            => 'required|date',
            'supplier_nama'      => 'required|string',
            'supplier_alamat'    => 'nullable|string',
            'supplier_telepon'   => 'nullable|string',
            'keperluan'          => 'nullable|string',
            'tanggal_dibutuhkan' => 'nullable|date',
            'catatan'            => 'nullable|string',
            'items'              => 'required|array|min:1',
            'items.*.nama_barang'    => 'required|string',
            'items.*.satuan'         => 'nullable|string',
            'items.*.qty'            => 'required|integer|min:1',
            'items.*.harga_estimasi' => 'required|numeric|min:0',
            'items.*.keterangan'     => 'nullable|string',
        ]);

        $totalEstimasi = collect($validated['items'])->sum(fn($i) => $i['qty'] * $i['harga_estimasi']);

        $suratPembelian = SuratPembelian::create(array_merge(
            collect($validated)->except(['items', 'nomor_spb'])->toArray(),
            [
                'created_by'     => Auth::id(),
                'total_estimasi' => $totalEstimasi,
                'nomor_spb'      => $request->input('nomor_spb') ?: \App\Models\SuratPembelian::generateNomorSPB(),
            ]
        ));

        foreach ($validated['items'] as $item) {
            SuratPembelianDetail::create([
                'surat_pembelian_id' => $suratPembelian->id,
                'nama_barang'        => $item['nama_barang'],
                'satuan'             => $item['satuan'] ?? null,
                'qty'                => $item['qty'],
                'harga_estimasi'     => $item['harga_estimasi'],
                'subtotal'           => $item['qty'] * $item['harga_estimasi'],
                'keterangan'         => $item['keterangan'] ?? null,
            ]);
        }

        return redirect()->route('surat-pembelian.show', $suratPembelian)
            ->with('success', 'Surat Pembelian berhasil dibuat');
    }

    public function edit(SuratPembelian $suratPembelian)
    {
        $user = Auth::user();
        if (!$suratPembelian->canEdit() && !$user->hasRole('super_admin')) {
            return back()->with('error', 'SPB ini tidak dapat diedit karena statusnya sudah ' . $suratPembelian->status_text);
        }
        $suratPembelian->load('details');
        return view('surat-pembelian.edit', compact('suratPembelian'));
    }

    public function update(Request $request, SuratPembelian $suratPembelian)
    {
        $user = Auth::user();
        if (!$suratPembelian->canEdit() && !$user->hasRole('super_admin')) {
            return back()->with('error', 'SPB ini tidak dapat diedit');
        }

        $validated = $request->validate([
            'tanggal'            => 'required|date',
            'supplier_nama'      => 'required|string',
            'supplier_alamat'    => 'nullable|string',
            'supplier_telepon'   => 'nullable|string',
            'keperluan'          => 'nullable|string',
            'tanggal_dibutuhkan' => 'nullable|date',
            'catatan'            => 'nullable|string',
            'items'              => 'required|array|min:1',
            'items.*.nama_barang'    => 'required|string',
            'items.*.satuan'         => 'nullable|string',
            'items.*.qty'            => 'required|integer|min:1',
            'items.*.harga_estimasi' => 'required|numeric|min:0',
            'items.*.keterangan'     => 'nullable|string',
        ]);

        $totalEstimasi = collect($validated['items'])->sum(fn($i) => $i['qty'] * $i['harga_estimasi']);

        $suratPembelian->update(array_merge(
            collect($validated)->except('items')->toArray(),
            ['total_estimasi' => $totalEstimasi]
        ));

        // Replace all details
        $suratPembelian->details()->delete();
        foreach ($validated['items'] as $item) {
            SuratPembelianDetail::create([
                'surat_pembelian_id' => $suratPembelian->id,
                'nama_barang'        => $item['nama_barang'],
                'satuan'             => $item['satuan'] ?? null,
                'qty'                => $item['qty'],
                'harga_estimasi'     => $item['harga_estimasi'],
                'subtotal'           => $item['qty'] * $item['harga_estimasi'],
                'keterangan'         => $item['keterangan'] ?? null,
            ]);
        }

        return redirect()->route('surat-pembelian.show', $suratPembelian)
            ->with('success', 'Surat Pembelian berhasil diperbarui');
    }

    public function destroy(SuratPembelian $suratPembelian)
    {
        $user = Auth::user();
        if (!$suratPembelian->canEdit() && !$user->hasRole('super_admin')) {
            return back()->with('error', 'SPB ini tidak dapat dihapus');
        }
        $suratPembelian->details()->delete();
        $suratPembelian->delete();
        return redirect()->route('surat-pembelian.index')
            ->with('success', 'Surat Pembelian berhasil dihapus');
    }

    public function ajukan(SuratPembelian $suratPembelian)
    {
        if (!$suratPembelian->canSubmit()) {
            return back()->with('error', 'SPB tidak dapat diajukan. Pastikan statusnya Draft dan memiliki minimal 1 item.');
        }
        $suratPembelian->update(['status' => 'diajukan']);

        $user = Auth::user();
        $roleName = $user->roles->first()?->name ?? 'pengaju';
        $roleDisplay = $user->roles->first()?->display_name ?? 'Pembuat';

        $existingCreatorSig = DigitalSignature::forDocument($suratPembelian)
            ->where('user_id', $user->id)
            ->where('action', 'signed')
            ->exists();

        if (!$existingCreatorSig) {
            $this->signatureService->sign(
                $suratPembelian,
                $user,
                $roleDisplay,
                $roleName,
                'signed'
            );
        }

        return back()->with('success', 'SPB berhasil diajukan ke Manager untuk persetujuan');
    }

    public function approve(Request $request, SuratPembelian $suratPembelian)
    {
        $user = Auth::user();
        if (!$user->hasRole('manager') && !$user->hasRole('super_admin')) {
            return back()->with('error', 'Hanya Manager yang dapat menyetujui SPB');
        }
        if (!$suratPembelian->canApprove()) {
            return back()->with('error', 'SPB ini tidak dapat disetujui');
        }
        $suratPembelian->update([
            'status'      => 'disetujui',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'catatan_approval' => $request->catatan_approval,
        ]);

        $existingManagerSig = DigitalSignature::forDocument($suratPembelian)
            ->where('role_name', 'manager')
            ->where('action', 'approved')
            ->exists();

        if (!$existingManagerSig) {
            $this->signatureService->sign(
                $suratPembelian,
                Auth::user(),
                'Manager Operational',
                'manager',
                'approved'
            );
        }

        return back()->with('success', 'SPB berhasil disetujui');
    }

    public function reject(Request $request, SuratPembelian $suratPembelian)
    {
        $user = Auth::user();
        if (!$user->hasRole('manager') && !$user->hasRole('super_admin')) {
            return back()->with('error', 'Hanya Manager yang dapat menolak SPB');
        }
        if (!$suratPembelian->canApprove()) {
            return back()->with('error', 'SPB ini tidak dapat ditolak');
        }
        $request->validate(['alasan_penolakan' => 'required|string']);
        $suratPembelian->update([
            'status'           => 'ditolak',
            'rejected_by'      => Auth::id(),
            'rejected_at'      => now(),
            'alasan_penolakan' => $request->alasan_penolakan,
        ]);
        return back()->with('success', 'SPB ditolak');
    }

    public function print(SuratPembelian $suratPembelian)
    {
        if (!in_array($suratPembelian->status, ['disetujui', 'selesai'])) {
            return back()->with('error', 'SPB hanya dapat dicetak setelah disetujui');
        }
        $suratPembelian->load(['details', 'createdBy', 'approvedBy']);
        $signatures = DigitalSignature::with('user')
            ->forDocument($suratPembelian)
            ->where('signed_at', '>=', $suratPembelian->created_at)
            ->get();
        return view('surat-pembelian.print', compact('suratPembelian', 'signatures'));
    }
}

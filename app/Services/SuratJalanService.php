<?php

namespace App\Services;

use App\Models\SuratJalan;
use App\Models\SuratJalanDetail;
use App\Models\SuratPermintaan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SuratJalanService
{
    public function __construct(
        protected StockService $stockService,
        protected ActivityLogService $activityLogService,
        protected NotificationService $notificationService,
        protected SuratPermintaanService $suratPermintaanService,
        protected DigitalSignatureService $signatureService
    ) {}

    public function createFromSuratPermintaan(SuratPermintaan $suratPermintaan, array $data): SuratJalan
    {
        if (!$suratPermintaan->canProcessByOC()) {
            throw new \Exception("Surat Permintaan belum dapat diproses menjadi Surat Jalan");
        }

        if ($suratPermintaan->suratJalan) {
            throw new \Exception("Surat Jalan untuk SP ini sudah dibuat");
        }

        return DB::transaction(function () use ($suratPermintaan, $data) {
            // Create Surat Jalan
            $suratJalan = SuratJalan::create([
                'nomor_sj' => !empty($data['nomor_sj']) ? $data['nomor_sj'] : null,
                'tanggal' => $data['tanggal'] ?? now(),
                'surat_permintaan_id' => $suratPermintaan->id,
                'cabang_id' => $suratPermintaan->cabang_id,
                'created_by' => Auth::id(),
                'pengirim_nama' => $data['pengirim_nama'] ?? Auth::user()->name,
                'pengirim_jabatan' => $data['pengirim_jabatan'] ?? 'Staff OC',
                'pengirim_alamat' => $data['pengirim_alamat'] ?? 'Kantor Pusat',
                'penerima_nama' => $data['penerima_nama'],
                'penerima_jabatan' => $data['penerima_jabatan'] ?? null,
                'penerima_alamat' => $data['penerima_alamat'] ?? $suratPermintaan->cabang->full_address,
                'alamat_tujuan' => $data['alamat_tujuan'] ?? $suratPermintaan->cabang->full_address,
                'kendaraan' => $data['kendaraan'] ?? null,
                'no_polisi' => $data['no_polisi'] ?? null,
                'supir' => $data['supir'] ?? null,
                'catatan' => $data['catatan'] ?? null,
                'status' => 'draft',
            ]);

            // Create details from SP details
            foreach ($suratPermintaan->details as $spDetail) {
                $qtyFinal = $spDetail->qty_disetujui ?? $spDetail->qty_diminta;
                
                $suratJalan->details()->create([
                    'barang_id' => $spDetail->barang_id,
                    'qty' => $qtyFinal,
                    'keterangan' => $spDetail->keterangan,
                ]);

                // Reduce stock
                $this->stockService->reduceStock(
                    $spDetail->barang,
                    $qtyFinal,
                    "Distribusi untuk SP {$suratPermintaan->nomor_sp}",
                    SuratJalan::class,
                    $suratJalan->id
                );
            }

            // Update SP status
            $this->suratPermintaanService->markAsProcessed($suratPermintaan);

            $this->activityLogService->logCreated(
                'surat_jalan',
                $suratJalan,
                "Membuat Surat Jalan {$suratJalan->nomor_sj} dari SP {$suratPermintaan->nomor_sp}"
            );

            $this->notificationService->notifySuratJalanDibuat($suratJalan);

            return $suratJalan->load(['details.barang', 'cabang', 'suratPermintaan']);
        });
    }

    /**
     * Buat SJ tanpa SP (mandiri).
     */
    public function createStandalone(array $data): SuratJalan
    {
        return DB::transaction(function () use ($data) {
            $suratJalan = SuratJalan::create([
                'nomor_sj'          => !empty($data['nomor_sj']) ? $data['nomor_sj'] : null,
                'tanggal'           => $data['tanggal'] ?? now(),
                'surat_permintaan_id' => null,
                'cabang_id'         => $data['cabang_id'],
                'created_by'        => Auth::id(),
                'pengirim_nama'     => $data['pengirim_nama'] ?? Auth::user()->name,
                'pengirim_jabatan'  => $data['pengirim_jabatan'] ?? 'Staff OC',
                'pengirim_alamat'   => $data['pengirim_alamat'] ?? 'Kantor Pusat',
                'penerima_nama'     => $data['penerima_nama'],
                'penerima_jabatan'  => $data['penerima_jabatan'] ?? null,
                'penerima_alamat'   => $data['penerima_alamat'],
                'alamat_tujuan'     => $data['alamat_tujuan'] ?? $data['penerima_alamat'],
                'kendaraan'         => $data['kendaraan'] ?? null,
                'no_polisi'         => $data['no_polisi'] ?? null,
                'supir'             => $data['supir'] ?? null,
                'catatan'           => $data['catatan'] ?? null,
                'status'            => 'draft',
            ]);

            foreach ($data['items'] ?? [] as $item) {
                $barang = \App\Models\Barang::findOrFail($item['barang_id']);

                $suratJalan->details()->create([
                    'barang_id'   => $barang->id,
                    'qty'         => $item['qty'],
                    'keterangan'  => $item['keterangan'] ?? null,
                ]);

                $this->stockService->reduceStock(
                    $barang,
                    (int) $item['qty'],
                    "Distribusi SJ {$suratJalan->nomor_sj} (mandiri)",
                    SuratJalan::class,
                    $suratJalan->id
                );
            }

            $this->activityLogService->logCreated(
                'surat_jalan',
                $suratJalan,
                "Membuat Surat Jalan {$suratJalan->nomor_sj} (tanpa SP)"
            );

            $this->notificationService->notifySuratJalanDibuat($suratJalan);

            return $suratJalan->load(['details.barang', 'cabang']);
        });
    }

    public function markAsSent(SuratJalan $suratJalan): SuratJalan
    {
        if ($suratJalan->status !== 'disetujui_manager') {
            throw new \Exception("Surat Jalan harus disetujui Manager terlebih dahulu sebelum dikirim");
        }

        return DB::transaction(function () use ($suratJalan) {
            $suratJalan->update([
                'status' => 'dikirim',
            ]);

            $this->activityLogService->log(
                'updated',
                'surat_jalan',
                "Surat Jalan {$suratJalan->nomor_sj} sedang dikirim",
                $suratJalan
            );

            return $suratJalan->fresh();
        });
    }

    public function markAsReceived(SuratJalan $suratJalan, ?string $catatan = null): SuratJalan
    {
        return DB::transaction(function () use ($suratJalan, $catatan) {
            $suratJalan->update([
                'status' => 'diterima',
                'signed_by_penerima' => Auth::id(),
                'signed_at_penerima' => now(),
                'catatan_penerima' => $catatan,
            ]);

            // Digital signature by Penerima (cabang user receiving)
            $role        = Auth::user()->roles->first();
            $roleName    = $role?->name ?? 'cabang';
            $roleDisplay = match ($roleName) {
                'cabang'          => 'Penerima',
                'kepala_cabang'   => 'Kepala Cabang',
                'staff_oc'        => 'Staff OC',
                'manager'         => 'Manager Operational',
                default           => Auth::user()->name,
            };
            $this->signatureService->sign(
                $suratJalan,
                Auth::user(),
                $roleDisplay,
                'penerima',
                'signed'
            );

            // Mark SP as completed
            if ($suratJalan->suratPermintaan) {
                $this->suratPermintaanService->complete($suratJalan->suratPermintaan);
            }

            $this->activityLogService->log(
                'updated',
                'surat_jalan',
                "Surat Jalan {$suratJalan->nomor_sj} telah diterima",
                $suratJalan
            );

            return $suratJalan->fresh();
        });
    }

    public function signByOC(SuratJalan $suratJalan): SuratJalan
    {
        return DB::transaction(function () use ($suratJalan) {
            $suratJalan->update([
                'signed_by_oc' => Auth::id(),
                'signed_at_oc' => now(),
            ]);

            $this->signatureService->sign(
                $suratJalan,
                Auth::user(),
                'Staff OC',
                'staff_oc',
                'signed'
            );

            $this->activityLogService->log(
                'updated',
                'surat_jalan',
                "Staff OC menandatangani Surat Jalan {$suratJalan->nomor_sj}",
                $suratJalan
            );

            return $suratJalan->fresh();
        });
    }

    public function signByManager(SuratJalan $suratJalan): SuratJalan
    {
        return DB::transaction(function () use ($suratJalan) {
            $suratJalan->update([
                'signed_by_manager' => Auth::id(),
                'signed_at_manager' => now(),
            ]);

            $this->signatureService->sign(
                $suratJalan,
                Auth::user(),
                'Manager Operational',
                'manager',
                'signed'
            );

            $this->activityLogService->log(
                'updated',
                'surat_jalan',
                "Manager menandatangani Surat Jalan {$suratJalan->nomor_sj}",
                $suratJalan
            );

            return $suratJalan->fresh();
        });
    }

    public function submitToManager(SuratJalan $suratJalan): SuratJalan
    {
        if ($suratJalan->status !== 'draft') {
            throw new \Exception("Surat Jalan hanya bisa diajukan ke Manager dalam status draft");
        }

        return DB::transaction(function () use ($suratJalan) {
            $suratJalan->update(['status' => 'menunggu_approval']);

            // Digital signature by Staff OC who is submitting
            $role        = Auth::user()->roles->first();
            $roleName    = $role?->name ?? 'staff_oc';
            $roleDisplay = match ($roleName) {
                'staff_oc'    => 'Staff OC',
                'manager'     => 'Manager Operational',
                'super_admin' => 'Super Admin',
                default       => Auth::user()->name,
            };
            $this->signatureService->sign(
                $suratJalan,
                Auth::user(),
                $roleDisplay,
                $roleName,
                'signed'
            );

            $this->activityLogService->log(
                'updated',
                'surat_jalan',
                "Surat Jalan {$suratJalan->nomor_sj} diajukan ke Manager untuk persetujuan",
                $suratJalan
            );

            // Notify manager
            $managers = \App\Models\User::whereHas('roles', fn($q) => $q->where('name', 'manager'))->get();
            $this->notificationService->createForMultiple(
                $managers,
                'surat_jalan',
                'Surat Jalan Menunggu Persetujuan',
                "SJ {$suratJalan->nomor_sj} menunggu persetujuan Anda",
                route('surat-jalan.show', $suratJalan->id)
            );

            return $suratJalan->fresh();
        });
    }

    public function approveByManager(SuratJalan $suratJalan, ?string $catatan = null): SuratJalan
    {
        if ($suratJalan->status !== 'menunggu_approval') {
            throw new \Exception("Surat Jalan tidak dalam status menunggu approval");
        }

        return DB::transaction(function () use ($suratJalan, $catatan) {
            $suratJalan->update([
                'status'                   => 'disetujui_manager',
                'approved_by_manager'      => Auth::id(),
                'approved_at_manager'      => now(),
                'catatan_approval_manager' => $catatan,
            ]);

            $this->signatureService->sign(
                $suratJalan,
                Auth::user(),
                'Manager Operational',
                'manager'
            );

            $this->activityLogService->log(
                'approved',
                'surat_jalan',
                "Manager menyetujui Surat Jalan {$suratJalan->nomor_sj}",
                $suratJalan
            );

            // Notify Staff OC
            $staffOCs = \App\Models\User::whereHas('roles', fn($q) => $q->where('name', 'staff_oc'))->get();
            $this->notificationService->createForMultiple(
                $staffOCs,
                'surat_jalan',
                'Surat Jalan Disetujui',
                "SJ {$suratJalan->nomor_sj} telah disetujui Manager dan siap dikirim",
                route('surat-jalan.show', $suratJalan->id)
            );

            return $suratJalan->fresh();
        });
    }

    public function rejectByManager(SuratJalan $suratJalan, string $alasan): SuratJalan
    {
        if ($suratJalan->status !== 'menunggu_approval') {
            throw new \Exception("Surat Jalan tidak dalam status menunggu approval");
        }

        return DB::transaction(function () use ($suratJalan, $alasan) {
            $suratJalan->update([
                'status'                   => 'ditolak',
                'catatan_approval_manager' => $alasan,
            ]);

            $this->activityLogService->log(
                'rejected',
                'surat_jalan',
                "Manager menolak Surat Jalan {$suratJalan->nomor_sj}: {$alasan}",
                $suratJalan
            );

            return $suratJalan->fresh();
        });
    }

    public function verifyByQrCode(string $qrCode): ?SuratJalan
    {
        return SuratJalan::where('qr_code', $qrCode)
            ->with(['details.barang', 'cabang', 'suratPermintaan'])
            ->first();
    }
}

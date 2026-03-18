<?php

namespace App\Services;

use App\Models\SuratPembelian;
use App\Models\SuratPembelianDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SuratPembelianService
{
    public function __construct(
        protected StockService $stockService,
        protected ActivityLogService $activityLogService,
        protected NotificationService $notificationService,
        protected DigitalSignatureService $signatureService
    ) {}

    public function create(array $data): SuratPembelian
    {
        return DB::transaction(function () use ($data) {
            $suratPembelian = SuratPembelian::create([
                'tanggal' => $data['tanggal'] ?? now(),
                'created_by' => Auth::id(),
                'status' => 'draft',
                'supplier_nama' => $data['supplier_nama'] ?? null,
                'supplier_alamat' => $data['supplier_alamat'] ?? null,
                'supplier_telepon' => $data['supplier_telepon'] ?? null,
                'keperluan' => $data['keperluan'] ?? null,
                'tanggal_dibutuhkan' => $data['tanggal_dibutuhkan'] ?? null,
                'catatan' => $data['catatan'] ?? null,
            ]);

            if (isset($data['details']) && is_array($data['details'])) {
                foreach ($data['details'] as $detail) {
                    $this->addDetail($suratPembelian, $detail);
                }
                $suratPembelian->calculateTotal();
            }

            $this->activityLogService->logCreated(
                'surat_pembelian',
                $suratPembelian,
                "Membuat Surat Pembelian {$suratPembelian->nomor_spb}"
            );

            return $suratPembelian->load(['details.barang']);
        });
    }

    public function update(SuratPembelian $suratPembelian, array $data): SuratPembelian
    {
        if (!$suratPembelian->canEdit()) {
            throw new \Exception("Surat Pembelian tidak dapat diedit");
        }

        return DB::transaction(function () use ($suratPembelian, $data) {
            $oldData = $suratPembelian->toArray();

            $suratPembelian->update([
                'supplier_nama' => $data['supplier_nama'] ?? $suratPembelian->supplier_nama,
                'supplier_alamat' => $data['supplier_alamat'] ?? $suratPembelian->supplier_alamat,
                'supplier_telepon' => $data['supplier_telepon'] ?? $suratPembelian->supplier_telepon,
                'keperluan' => $data['keperluan'] ?? $suratPembelian->keperluan,
                'tanggal_dibutuhkan' => $data['tanggal_dibutuhkan'] ?? $suratPembelian->tanggal_dibutuhkan,
                'catatan' => $data['catatan'] ?? $suratPembelian->catatan,
            ]);

            if (isset($data['details'])) {
                $suratPembelian->details()->delete();
                foreach ($data['details'] as $detail) {
                    $this->addDetail($suratPembelian, $detail);
                }
                $suratPembelian->calculateTotal();
            }

            $this->activityLogService->logUpdated(
                'surat_pembelian',
                $suratPembelian,
                $oldData,
                "Mengupdate Surat Pembelian {$suratPembelian->nomor_spb}"
            );

            return $suratPembelian->fresh(['details.barang']);
        });
    }

    public function addDetail(SuratPembelian $suratPembelian, array $data): SuratPembelianDetail
    {
        return $suratPembelian->details()->create([
            'barang_id' => $data['barang_id'],
            'qty' => $data['qty'],
            'harga_estimasi' => $data['harga_estimasi'] ?? 0,
            'keterangan' => $data['keterangan'] ?? null,
        ]);
    }

    public function submit(SuratPembelian $suratPembelian): SuratPembelian
    {
        if (!$suratPembelian->canSubmit()) {
            throw new \Exception("Surat Pembelian tidak dapat diajukan");
        }

        return DB::transaction(function () use ($suratPembelian) {
            $suratPembelian->update([
                'status' => 'diajukan',
            ]);

            // Digital signature by submitter
            $role        = Auth::user()->roles->first();
            $roleName    = $role?->name ?? 'staff_oc';
            $roleDisplay = match ($roleName) {
                'staff_oc'    => 'Staff OC',
                'manager'     => 'Manager Operational',
                'super_admin' => 'Super Admin',
                default       => Auth::user()->name,
            };
            $this->signatureService->sign(
                $suratPembelian,
                Auth::user(),
                $roleDisplay,
                $roleName,
                'signed'
            );

            $this->activityLogService->log(
                'submitted',
                'surat_pembelian',
                "Mengajukan Surat Pembelian {$suratPembelian->nomor_spb}",
                $suratPembelian
            );

            $this->notificationService->notifySuratPembelianDiajukan($suratPembelian);

            return $suratPembelian->fresh();
        });
    }

    public function approve(SuratPembelian $suratPembelian, ?string $catatan = null, ?string $noPO = null): SuratPembelian
    {
        if (!$suratPembelian->canApprove()) {
            throw new \Exception("Surat Pembelian tidak dapat disetujui");
        }

        return DB::transaction(function () use ($suratPembelian, $catatan, $noPO) {
            $suratPembelian->update([
                'status' => 'disetujui',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
                'catatan_approval' => $catatan,
                'no_po' => $noPO,
                'tanggal_po' => $noPO ? now() : null,
            ]);

            $this->signatureService->sign(
                $suratPembelian,
                Auth::user(),
                'Manager Operational',
                'manager'
            );

            $this->activityLogService->logApproved(
                'surat_pembelian',
                $suratPembelian,
                'Manager',
                "Manager menyetujui Surat Pembelian {$suratPembelian->nomor_spb}"
            );

            $this->notificationService->notifySuratPembelianDisetujui($suratPembelian);

            return $suratPembelian->fresh();
        });
    }

    public function reject(SuratPembelian $suratPembelian, string $alasan): SuratPembelian
    {
        if (!$suratPembelian->canApprove()) {
            throw new \Exception("Surat Pembelian tidak dapat ditolak");
        }

        return DB::transaction(function () use ($suratPembelian, $alasan) {
            $suratPembelian->update([
                'status' => 'ditolak',
                'rejected_by' => Auth::id(),
                'rejected_at' => now(),
                'alasan_penolakan' => $alasan,
            ]);

            $this->activityLogService->logRejected(
                'surat_pembelian',
                $suratPembelian,
                $alasan,
                "Manager menolak Surat Pembelian {$suratPembelian->nomor_spb}"
            );

            return $suratPembelian->fresh();
        });
    }

    public function receiveItems(SuratPembelian $suratPembelian, array $receivedItems, ?string $catatan = null): SuratPembelian
    {
        if (!$suratPembelian->canReceive()) {
            throw new \Exception("Surat Pembelian belum disetujui atau sudah selesai");
        }

        return DB::transaction(function () use ($suratPembelian, $receivedItems, $catatan) {
            foreach ($receivedItems as $item) {
                $detail = $suratPembelian->details()->find($item['detail_id']);
                
                if ($detail) {
                    $qtyReceived = $item['qty_diterima'];
                    $detail->update([
                        'qty_diterima' => $detail->qty_diterima + $qtyReceived,
                    ]);

                    // Add stock
                    $this->stockService->addStock(
                        $detail->barang,
                        $qtyReceived,
                        "Pembelian dari SPB {$suratPembelian->nomor_spb}",
                        SuratPembelian::class,
                        $suratPembelian->id
                    );
                }
            }

            $suratPembelian->update([
                'status' => 'selesai',
                'received_by' => Auth::id(),
                'received_at' => now(),
                'catatan_penerimaan' => $catatan,
            ]);

            $this->activityLogService->log(
                'updated',
                'surat_pembelian',
                "Barang dari SPB {$suratPembelian->nomor_spb} telah diterima",
                $suratPembelian
            );

            return $suratPembelian->fresh();
        });
    }

    public function delete(SuratPembelian $suratPembelian): bool
    {
        if (!$suratPembelian->canEdit()) {
            throw new \Exception("Surat Pembelian tidak dapat dihapus");
        }

        return DB::transaction(function () use ($suratPembelian) {
            $nomor = $suratPembelian->nomor_spb;
            
            $suratPembelian->details()->delete();
            $suratPembelian->delete();

            $this->activityLogService->log(
                'deleted',
                'surat_pembelian',
                "Menghapus Surat Pembelian {$nomor}"
            );

            return true;
        });
    }
}

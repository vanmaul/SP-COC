<?php

namespace App\Services;

use App\Models\SuratPermintaan;
use App\Models\SuratPermintaanDetail;
use App\Models\DigitalSignature;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SuratPermintaanService
{
    public function __construct(
        protected ActivityLogService $activityLogService,
        protected NotificationService $notificationService,
        protected ApprovalService $approvalService,
        protected DigitalSignatureService $signatureService
    ) {}

    public function create(array $data): SuratPermintaan
    {
        return DB::transaction(function () use ($data) {
            $cabangId = $data['cabang_id'] ?? Auth::user()->cabang_id;
            $divisiId = $data['divisi_id']
                ?? Auth::user()->divisi_id
                ?? optional(\App\Models\Cabang::find($cabangId))->divisi_id;

            $suratPermintaan = SuratPermintaan::create([
                'nomor_sp' => !empty($data['nomor_sp']) ? $data['nomor_sp'] : null,
                'tanggal' => $data['tanggal'] ?? now(),
                'cabang_id' => $cabangId,
                'divisi_id' => $divisiId,
                'user_id' => Auth::id(),
                'status' => 'draft',
                'keperluan' => $data['keperluan'] ?? null,
                'catatan' => $data['catatan'] ?? null,
                'tanggal_dibutuhkan' => $data['tanggal_dibutuhkan'] ?? null,
            ]);

            if (isset($data['details']) && is_array($data['details'])) {
                foreach ($data['details'] as $detail) {
                    $this->addDetail($suratPermintaan, $detail);
                }
            }

            $this->activityLogService->logCreated(
                'surat_permintaan',
                $suratPermintaan,
                "Membuat Surat Permintaan {$suratPermintaan->nomor_sp}"
            );

            return $suratPermintaan->load(['details.barang', 'cabang']);
        });
    }

    public function update(SuratPermintaan $suratPermintaan, array $data): SuratPermintaan
    {
        // Super Admin can edit anytime
        if (!Auth::user()->hasRole('super_admin') && !$suratPermintaan->canEdit()) {
            throw new \Exception("Surat Permintaan tidak dapat diedit karena status: {$suratPermintaan->status_text}");
        }

        return DB::transaction(function () use ($suratPermintaan, $data) {
            $oldData = $suratPermintaan->toArray();

            $suratPermintaan->update([
                'keperluan' => $data['keperluan'] ?? $suratPermintaan->keperluan,
                'catatan' => $data['catatan'] ?? $suratPermintaan->catatan,
                'tanggal_dibutuhkan' => $data['tanggal_dibutuhkan'] ?? $suratPermintaan->tanggal_dibutuhkan,
            ]);

            if (isset($data['details'])) {
                // Delete existing details
                $suratPermintaan->details()->delete();
                
                // Add new details
                foreach ($data['details'] as $detail) {
                    $this->addDetail($suratPermintaan, $detail);
                }
            }

            $this->activityLogService->logUpdated(
                'surat_permintaan',
                $suratPermintaan,
                $oldData,
                "Mengupdate Surat Permintaan {$suratPermintaan->nomor_sp}"
            );

            return $suratPermintaan->fresh(['details.barang', 'cabang']);
        });
    }

    public function addDetail(SuratPermintaan $suratPermintaan, array $data): SuratPermintaanDetail
    {
        return $suratPermintaan->details()->create([
            'barang_id' => $data['barang_id'],
            'qty_diminta' => $data['qty_diminta'],
            'keterangan' => $data['keterangan'] ?? null,
        ]);
    }

    public function submit(SuratPermintaan $suratPermintaan): SuratPermintaan
    {
        if (!$suratPermintaan->canSubmit()) {
            throw new \Exception("Surat Permintaan tidak dapat diajukan");
        }

        return DB::transaction(function () use ($suratPermintaan) {
            $suratPermintaan->update([
                'status' => 'diajukan',
            ]);

            // Digital signature by submitter
            $role        = Auth::user()->roles->first();
            $roleName    = $role?->name ?? 'pengaju';
            $roleDisplay = match ($roleName) {
                'cabang'                   => 'User Cabang',
                'kepala_cabang'            => 'Kepala Cabang',
                'kepala_report_analyst'    => 'SPV Report Analyst',
                'staff_oc'                 => 'Staff OC',
                'manager'                  => 'Manager Operational',
                'super_admin'              => 'Super Admin',
                default                    => Auth::user()->name,
            };
            $this->signatureService->sign(
                $suratPermintaan,
                Auth::user(),
                $roleDisplay,
                $roleName,
                'signed'
            );

            // Initialize dynamic approval flow
            $this->approvalService->initializeApprovalFlow(
                transactionUuid: $suratPermintaan->uuid,
                moduleName: 'surat_permintaan',
                submitter: Auth::user()
            );

            // Send notification to approvers
            $this->notificationService->notifySuratPermintaanDiajukan($suratPermintaan);

            $this->activityLogService->log(
                'submitted',
                'surat_permintaan',
                "Mengajukan Surat Permintaan {$suratPermintaan->nomor_sp}",
                $suratPermintaan
            );

            return $suratPermintaan->fresh();
        });
    }

    /**
     * Staff OC: submit SP langsung ke Manager (skip approval chain Kadiv/KC/RA).
     * Status diset ke disetujui_manager agar Manager bisa langsung memproses.
     */
    public function submitDirectToManager(SuratPermintaan $suratPermintaan): SuratPermintaan
    {
        return DB::transaction(function () use ($suratPermintaan) {
            $suratPermintaan->update([
                'status' => 'disetujui_manager',
            ]);

            // Digital signature oleh Staff OC
            $this->signatureService->sign(
                $suratPermintaan,
                Auth::user(),
                'Staff OC',
                'staff_oc',
                'signed'
            );

            $this->notificationService->notifySuratPermintaanDiajukan($suratPermintaan);

            $this->activityLogService->log(
                'submitted',
                'surat_permintaan',
                "Staff OC mengajukan SP {$suratPermintaan->nomor_sp} langsung ke Manager",
                $suratPermintaan
            );

            return $suratPermintaan->fresh();
        });
    }

    /**
     * Approve using dynamic approval service
     */
    public function approve(SuratPermintaan $suratPermintaan, ?string $note = null, ?array $approvedQty = null): array
    {
        return DB::transaction(function () use ($suratPermintaan, $note, $approvedQty) {
            // Update approved qty if provided (for manager level)
            if ($approvedQty && is_array($approvedQty)) {
                foreach ($approvedQty as $detailId => $qty) {
                    $detail = $suratPermintaan->details()->find($detailId);
                    if ($detail) {
                        $detail->update(['qty_disetujui' => $qty]);
                    }
                }
            }

            // Use dynamic approval service
            $result = $this->approvalService->approve(
                transactionUuid: $suratPermintaan->uuid,
                approver: Auth::user(),
                note: $note
            );

            // Update SP status based on approval result
            if ($result['is_final']) {
                $suratPermintaan->update(['status' => 'disetujui']);
            } else {
                // Update to intermediate status
                $currentLevel = $this->approvalService->getCurrentLevel($suratPermintaan->uuid);
                $suratPermintaan->update([
                    'status' => 'dalam_proses_approval',
                    'current_approval_level' => $currentLevel?->level_order ?? 1
                ]);
            }

            return $result;
        });
    }

    /**
     * Reject using dynamic approval service  
     */
    public function reject(SuratPermintaan $suratPermintaan, string $note): array
    {
        return DB::transaction(function () use ($suratPermintaan, $note) {
            $result = $this->approvalService->reject(
                transactionUuid: $suratPermintaan->uuid,
                rejector: Auth::user(),
                note: $note
            );

            $suratPermintaan->update(['status' => 'ditolak']);

            return $result;
        });
    }

    /**
     * Request revision using dynamic approval service
     */
    public function revise(SuratPermintaan $suratPermintaan, string $note): array
    {
        return DB::transaction(function () use ($suratPermintaan, $note) {
            $result = $this->approvalService->requestRevision(
                transactionUuid: $suratPermintaan->uuid,
                requester: Auth::user(),
                note: $note
            );

            $suratPermintaan->update(['status' => 'revisi']);

            return $result;
        });
    }

    /**
     * Approve by Kepala Cabang
     */
    public function approveByKepalaCabang(SuratPermintaan $suratPermintaan, ?string $catatan = null): SuratPermintaan
    {
        if (!$suratPermintaan->canApproveByKepalaCabang()) {
            throw new \Exception("Surat Permintaan tidak dalam status yang tepat untuk approval Kepala Cabang");
        }

        return DB::transaction(function () use ($suratPermintaan, $catatan) {
            $suratPermintaan->update([
                'status' => 'disetujui_kepala_cabang',
                'approved_by_kepala_cabang' => Auth::id(),
                'approved_at_kepala_cabang' => now(),
                'catatan_kepala_cabang' => $catatan,
            ]);

            $this->signatureService->sign(
                $suratPermintaan,
                Auth::user(),
                'Kepala Cabang',
                'kepala_cabang'
            );

            $this->activityLogService->logApproved(
                'surat_permintaan',
                $suratPermintaan,
                'Kepala Cabang',
                "Kepala Cabang menyetujui SP {$suratPermintaan->nomor_sp}"
            );

            $this->notificationService->notifySuratPermintaanDisetujuiKepalaCabang($suratPermintaan); // Notify RA

            return $suratPermintaan->fresh();
        });
    }

    /**
     * Revise by Kepala Cabang
     */
    public function reviseByKepalaCabang(SuratPermintaan $suratPermintaan, string $catatan): SuratPermintaan
    {
        if ($suratPermintaan->status !== 'diajukan') {
            throw new \Exception("Surat Permintaan tidak dalam status yang tepat untuk revisi");
        }

        return DB::transaction(function () use ($suratPermintaan, $catatan) {
            $suratPermintaan->update([
                'status' => 'revisi',
                'catatan_revisi' => $catatan,
            ]);

            $this->activityLogService->logRevised(
                'surat_permintaan',
                $suratPermintaan,
                "Kepala Cabang meminta revisi SP {$suratPermintaan->nomor_sp}: {$catatan}"
            );

            $this->notificationService->notifySuratPermintaanDirevisi($suratPermintaan, 'Kepala Cabang');

            return $suratPermintaan->fresh();
        });
    }

    /**
     * Reject by Kepala Cabang
     */
    public function rejectByKepalaCabang(SuratPermintaan $suratPermintaan, string $alasan): SuratPermintaan
    {
        if ($suratPermintaan->status !== 'diajukan') {
            throw new \Exception("Surat Permintaan tidak dalam status yang tepat untuk ditolak");
        }

        return DB::transaction(function () use ($suratPermintaan, $alasan, $actorLabel) {
            $suratPermintaan->update([
                'status' => 'ditolak',
                'alasan_penolakan' => $alasan,
                'rejected_by' => Auth::id(),
                'rejected_at' => now(),
            ]);

            $this->activityLogService->logRejected(
                'surat_permintaan',
                $suratPermintaan,
                $alasan,
                "Kepala Cabang menolak SP {$suratPermintaan->nomor_sp}: {$alasan}"
            );

            $this->notificationService->notifySuratPermintaanDitolak($suratPermintaan, 'Kepala Cabang');

            return $suratPermintaan->fresh();
        });
    }

    /**
     * Reject by Staff OC before forwarding to Manager
     */
    public function rejectByStaffOC(SuratPermintaan $suratPermintaan, string $alasan): SuratPermintaan
    {
        if ($suratPermintaan->status !== 'disetujui_ra') {
            throw new \Exception("Surat Permintaan tidak dalam status yang tepat untuk ditolak oleh Staff OC");
        }

        $actorLabel = Auth::user()->roles->first()?->display_name ?? Auth::user()->name;

        return DB::transaction(function () use ($suratPermintaan, $alasan) {
            $suratPermintaan->update([
                'status' => 'ditolak',
                'alasan_penolakan' => $alasan,
                'rejected_by' => Auth::id(),
                'rejected_at' => now(),
            ]);

            $this->activityLogService->logRejected(
                'surat_permintaan',
                $suratPermintaan,
                $alasan,
                "{$actorLabel} menolak SP {$suratPermintaan->nomor_sp}: {$alasan}"
            );

            $this->notificationService->notifySuratPermintaanDitolak($suratPermintaan, $actorLabel);

            return $suratPermintaan->fresh();
        });
    }

    /**
     * Approve by SPV Report Analyst
     */
    public function approveByRA(SuratPermintaan $suratPermintaan, ?string $catatan = null): SuratPermintaan
    {
        if (!$suratPermintaan->canApproveByRA()) {
            throw new \Exception("Surat Permintaan tidak dalam status yang tepat untuk approval SPV Report Analyst");
        }

        return DB::transaction(function () use ($suratPermintaan, $catatan) {
            $suratPermintaan->update([
                'status' => 'disetujui_ra',
                'approved_by_ra' => Auth::id(),
                'approved_at_ra' => now(),
                'catatan_ra' => $catatan,
            ]);

            $this->signatureService->sign(
                $suratPermintaan,
                Auth::user(),
                'SPV Report Analyst',
                'kepala_report_analyst'
            );

            $this->activityLogService->logApproved(
                'surat_permintaan',
                $suratPermintaan,
                'SPV Report Analyst',
                "SPV Report Analyst menyetujui SP {$suratPermintaan->nomor_sp}"
            );

            $this->notificationService->notifySuratPermintaanDisetujuiRA($suratPermintaan);

            return $suratPermintaan->fresh();
        });
    }

    /**
     * @deprecated Use approve() method instead
     */
    public function approveByManager(SuratPermintaan $suratPermintaan, ?string $catatan = null, ?array $approvedQty = null): SuratPermintaan
    {
        if (!$suratPermintaan->canApproveByManager()) {
            throw new \Exception("Surat Permintaan tidak dalam status yang tepat untuk approval Manager");
        }

        return DB::transaction(function () use ($suratPermintaan, $catatan, $approvedQty) {
            // Update approved qty if provided
            if ($approvedQty && is_array($approvedQty)) {
                foreach ($approvedQty as $detailId => $qty) {
                    $detail = $suratPermintaan->details()->find($detailId);
                    if ($detail) {
                        $detail->update(['qty_disetujui' => $qty]);
                    }
                }
            }

            $suratPermintaan->update([
                'status' => 'disetujui_manager',
                'approved_by_manager' => Auth::id(),
                'approved_at_manager' => now(),
                'catatan_manager' => $catatan,
            ]);

            $this->signatureService->sign(
                $suratPermintaan,
                Auth::user(),
                'Manager Operational',
                'manager'
            );

            $this->activityLogService->logApproved(
                'surat_permintaan',
                $suratPermintaan,
                'Manager',
                "Manager menyetujui SP {$suratPermintaan->nomor_sp}"
            );

            $this->notificationService->notifySuratPermintaanDisetujuiManager($suratPermintaan);

            return $suratPermintaan->fresh();
        });
    }

    /**
     * Check if user can approve this surat permintaan
     */
    public function canUserApprove(SuratPermintaan $suratPermintaan, User $user): bool
    {
        if ($suratPermintaan->status !== 'diajukan' && $suratPermintaan->status !== 'dalam_proses_approval') {
            return false;
        }

        return $this->approvalService->canUserApprove($suratPermintaan->uuid, $user);
    }

    /**
     * Get approval progress for surat permintaan
     */
    public function getApprovalProgress(SuratPermintaan $suratPermintaan): array
    {
        return $this->approvalService->getApprovalProgress($suratPermintaan->uuid);
    }

    public function markAsProcessed(SuratPermintaan $suratPermintaan): SuratPermintaan
    {
        return DB::transaction(function () use ($suratPermintaan) {
            $suratPermintaan->update([
                'status' => 'diproses_oc',
                'processed_by_oc' => Auth::id(),
                'processed_at_oc' => now(),
            ]);

            $this->activityLogService->log(
                'updated',
                'surat_permintaan',
                "Staff OC memproses SP {$suratPermintaan->nomor_sp}",
                $suratPermintaan
            );

            return $suratPermintaan->fresh();
        });
    }

    public function complete(SuratPermintaan $suratPermintaan): SuratPermintaan
    {
        return DB::transaction(function () use ($suratPermintaan) {
            $suratPermintaan->update([
                'status' => 'selesai',
            ]);

            $this->activityLogService->log(
                'updated',
                'surat_permintaan',
                "SP {$suratPermintaan->nomor_sp} telah selesai diproses",
                $suratPermintaan
            );

            return $suratPermintaan->fresh();
        });
    }

    public function delete(SuratPermintaan $suratPermintaan): bool
    {
        // Super Admin can delete anytime
        if (!Auth::user()->hasRole('super_admin') && !$suratPermintaan->canEdit()) {
            throw new \Exception("Surat Permintaan tidak dapat dihapus karena sudah diajukan");
        }

        return DB::transaction(function () use ($suratPermintaan) {
            $nomor = $suratPermintaan->nomor_sp;
            DigitalSignature::forDocument($suratPermintaan)->delete();
            
            $suratPermintaan->details()->delete();
            $suratPermintaan->delete();

            $this->activityLogService->log(
                'deleted',
                'surat_permintaan',
                "Menghapus Surat Permintaan {$nomor}"
            );

            return true;
        });
    }

    public function cancel(SuratPermintaan $suratPermintaan, string $alasan): SuratPermintaan
    {
        $isSuperAdmin = Auth::user()->hasRole('super_admin');

        if (!$isSuperAdmin && !in_array($suratPermintaan->status, ['draft', 'diajukan', 'dalam_proses_approval'])) {
            throw new \Exception("Surat Permintaan tidak dapat dibatalkan karena status: {$suratPermintaan->status}");
        }

        if (!$isSuperAdmin && $suratPermintaan->user_id !== Auth::id()) {
            throw new \Exception("Anda tidak memiliki izin untuk membatalkan Surat Permintaan ini");
        }

        return DB::transaction(function () use ($suratPermintaan, $alasan) {
            $suratPermintaan->update([
                'status' => 'dibatalkan',
                'catatan' => ($suratPermintaan->catatan ? $suratPermintaan->catatan . "\n\n" : '') . 
                            "DIBATALKAN: {$alasan} (oleh " . Auth::user()->name . " pada " . now()->format('d/m/Y H:i') . ")"
            ]);

            $this->activityLogService->log(
                'cancelled',
                'surat_permintaan',
                "Membatalkan Surat Permintaan {$suratPermintaan->nomor_sp}. Alasan: {$alasan}",
                $suratPermintaan
            );

            return $suratPermintaan->fresh();
        });
    }

    public function cancelForRevision(SuratPermintaan $suratPermintaan, string $alasan): SuratPermintaan
    {
        $isSuperAdmin = Auth::user()->hasRole('super_admin');

        if (!$isSuperAdmin && !in_array($suratPermintaan->status, ['diajukan', 'dalam_proses_approval'])) {
            throw new \Exception("Surat Permintaan tidak dapat ditarik untuk revisi karena status: {$suratPermintaan->status}");
        }

        if (!$isSuperAdmin && $suratPermintaan->user_id !== Auth::id()) {
            throw new \Exception("Anda tidak memiliki izin untuk menarik Surat Permintaan ini");
        }

        return DB::transaction(function () use ($suratPermintaan, $alasan) {
            $suratPermintaan->update([
                'status' => 'revisi',
                'catatan' => ($suratPermintaan->catatan ? $suratPermintaan->catatan . "\n\n" : '') . 
                            "DITARIK UNTUK REVISI: {$alasan} (oleh " . Auth::user()->name . " pada " . now()->format('d/m/Y H:i') . ")"
            ]);

            $this->activityLogService->log(
                'revision_requested_by_user',
                'surat_permintaan',
                "Menarik Surat Permintaan {$suratPermintaan->nomor_sp} untuk revisi. Alasan: {$alasan}",
                $suratPermintaan
            );

            return $suratPermintaan->fresh();
        });
    }

    public function forwardToManager(SuratPermintaan $suratPermintaan): SuratPermintaan
    {
        if ($suratPermintaan->status !== 'disetujui_ra') {
            throw new \Exception("SP harus dalam status 'disetujui_ra' (disetujui SPV Report Analyst) untuk diteruskan ke Manager");
        }

        return DB::transaction(function () use ($suratPermintaan) {
            // Tandai sebagai sudah diteruskan ke Manager
            $suratPermintaan->update([
                'forwarded_to_manager_at' => now(),
            ]);

            $this->activityLogService->log(
                'forwarded_to_manager',
                'surat_permintaan',
                "Staff OC meneruskan SP {$suratPermintaan->nomor_sp} ke Manager untuk approval",
                $suratPermintaan
            );

            // Kirim notifikasi ke Manager
            $this->notificationService->notifySuratPermintaanForwardedToManager($suratPermintaan);

            return $suratPermintaan->fresh();
        });
    }
}

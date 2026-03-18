<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Collection;

class NotificationService
{
    public function create(
        User $user,
        string $type,
        string $title,
        string $message,
        ?string $link = null
    ): Notification {
        return Notification::create([
            'user_id' => $user->id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'link' => $link,
        ]);
    }

    public function createForMultiple(
        Collection $users,
        string $type,
        string $title,
        string $message,
        ?string $link = null
    ): void {
        foreach ($users as $user) {
            $this->create($user, $type, $title, $message, $link);
        }
    }

    public function notifySuratPermintaanDiajukan($suratPermintaan): void
    {
        // Notifikasi ke Kepala Cabang yang bersangkutan
        $kepalaCabang = User::whereHas('roles', function ($query) {
            $query->where('name', 'kepala_cabang');
        })
        ->where('cabang_id', $suratPermintaan->cabang_id)
        ->get();

        $this->createForMultiple(
            $kepalaCabang,
            'approval',
            'Surat Permintaan Baru',
            "SP {$suratPermintaan->nomor_sp} dari {$suratPermintaan->cabang->nama_cabang} menunggu approval Anda",
            route('surat-permintaan.show', $suratPermintaan->id)
        );
    }

    public function notifySuratPermintaanDisetujuiKepalaCabang($suratPermintaan): void
    {
        // Notifikasi ke SPV Report Analyst untuk approval
        $kepalaRA = User::whereHas('roles', function ($query) {
            $query->where('name', 'kepala_report_analyst');
        })->get();

        $this->createForMultiple(
            $kepalaRA,
            'approval',
            'SP Menunggu Approval Anda',
            "SP {$suratPermintaan->nomor_sp} telah disetujui Kepala Cabang dan menunggu approval SPV Report Analyst",
            route('surat-permintaan.show', $suratPermintaan->id)
        );

        // Notifikasi ke Staff OC untuk informasi
        $staffOC = User::whereHas('roles', function ($query) {
            $query->where('name', 'staff_oc');
        })->get();

        $this->createForMultiple(
            $staffOC,
            'info',
            'SP Disetujui Kepala Cabang',
            "SP {$suratPermintaan->nomor_sp} telah disetujui Kepala Cabang. Menunggu approval SPV Report Analyst.",
            route('surat-permintaan.show', $suratPermintaan->id)
        );
    }

    public function notifySuratPermintaanDisetujuiRA($suratPermintaan): void
    {
        // Notifikasi ke Staff OC untuk meneruskan ke Manager
        $staffOC = User::whereHas('roles', function ($query) {
            $query->where('name', 'staff_oc');
        })->get();

        $this->createForMultiple(
            $staffOC,
            'info',
            'SP Disetujui SPV Report Analyst',
            "SP {$suratPermintaan->nomor_sp} telah disetujui SPV Report Analyst. Teruskan ke Manager untuk approval.",
            route('surat-permintaan.show', $suratPermintaan->id)
        );
    }

    public function notifySuratPermintaanForwardedToManager($suratPermintaan): void
    {
        // Notifikasi ke Manager
        $managers = User::whereHas('roles', function ($query) {
            $query->where('name', 'manager');
        })->get();

        $this->createForMultiple(
            $managers,
            'approval',
            'SP Menunggu Approval Manager',
            "SP {$suratPermintaan->nomor_sp} telah diteruskan oleh Staff OC dan menunggu approval Anda",
            route('surat-permintaan.show', $suratPermintaan->id)
        );    }

    public function notifySuratPermintaanDisetujuiManager($suratPermintaan): void
    {
        // Notifikasi ke Staff OC
        $staffOC = User::whereHas('roles', function ($query) {
            $query->where('name', 'staff_oc');
        })->get();

        $this->createForMultiple(
            $staffOC,
            'success',
            'SP Disetujui Manager',
            "SP {$suratPermintaan->nomor_sp} telah disetujui Manager, siap untuk diproses",
            route('surat-permintaan.show', $suratPermintaan->id)
        );

        // Notifikasi ke Cabang pembuat
        $this->create(
            $suratPermintaan->user,
            'success',
            'SP Disetujui',
            "SP Anda {$suratPermintaan->nomor_sp} telah disetujui dan sedang diproses oleh Staff OC",
            route('surat-permintaan.show', $suratPermintaan->id)
        );
    }

    public function notifySuratPermintaanDirevisi($suratPermintaan, string $revisedBy): void
    {
        $this->create(
            $suratPermintaan->user,
            'warning',
            'SP Perlu Revisi',
            "SP {$suratPermintaan->nomor_sp} perlu direvisi oleh {$revisedBy}. Catatan: {$suratPermintaan->catatan_revisi}",
            route('surat-permintaan.edit', $suratPermintaan->id)
        );
    }

    public function notifySuratPermintaanDitolak($suratPermintaan, string $rejectedBy): void
    {
        $this->create(
            $suratPermintaan->user,
            'danger',
            'SP Ditolak',
            "SP {$suratPermintaan->nomor_sp} ditolak oleh {$rejectedBy}. Alasan: {$suratPermintaan->alasan_penolakan}",
            route('surat-permintaan.show', $suratPermintaan->id)
        );
    }

    public function notifySuratJalanDibuat($suratJalan): void
    {
        // Notifikasi ke cabang penerima
        $usersCabang = User::where('cabang_id', $suratJalan->cabang_id)->get();

        $this->createForMultiple(
            $usersCabang,
            'info',
            'Surat Jalan Dikirim',
            "Surat Jalan {$suratJalan->nomor_sj} sedang dalam perjalanan ke cabang Anda",
            route('surat-jalan.show', $suratJalan->id)
        );
    }

    public function notifyStokRendah($barang): void
    {
        $staffOC = User::whereHas('roles', function ($query) {
            $query->where('name', 'staff_oc');
        })->get();

        $this->createForMultiple(
            $staffOC,
            'warning',
            'Stok Barang Rendah',
            "Stok {$barang->nama_barang} rendah ({$barang->stok} {$barang->satuan->nama_satuan}). Minimal stok: {$barang->minimal_stok}",
            route('barang.show', $barang->id)
        );
    }

    public function notifySuratPembelianDiajukan($suratPembelian): void
    {
        $managers = User::whereHas('roles', function ($query) {
            $query->where('name', 'manager');
        })->get();

        $this->createForMultiple(
            $managers,
            'info',
            'Surat Pembelian Baru',
            "Surat Pembelian {$suratPembelian->nomor_spb} menunggu approval Anda",
            route('surat-pembelian.show', $suratPembelian->id)
        );
    }

    public function notifySuratPembelianDisetujui($suratPembelian): void
    {
        $this->create(
            $suratPembelian->createdBy,
            'success',
            'Surat Pembelian Disetujui',
            "Surat Pembelian {$suratPembelian->nomor_spb} telah disetujui Manager",
            route('surat-pembelian.show', $suratPembelian->id)
        );
    }

    public function markAsRead(Notification $notification): void
    {
        $notification->markAsRead();
    }

    public function markAllAsRead(User $user): void
    {
        $user->notifications()->unread()->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    public function getUserNotifications(User $user, int $limit = 20)
    {
        return $user->notifications()
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function getUnreadCount(User $user): int
    {
        return $user->notifications()->unread()->count();
    }

    public function deleteOldNotifications(int $days = 90): int
    {
        return Notification::where('created_at', '<', now()->subDays($days))->delete();
    }
}

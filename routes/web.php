<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SuratPermintaanController;
use App\Http\Controllers\SuratJalanController;
use App\Http\Controllers\SuratPembelianController;
use App\Http\Controllers\ApprovalFlowController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\CabangController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\SignatureDocumentController;
use App\Http\Controllers\SignatureVerificationController;
use App\Http\Controllers\ImpersonationController;
use App\Http\Controllers\LandingPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingPageController::class, 'index'])->name('landing');

// Public route for QR verification
Route::get('/surat-jalan/verify/{qr_code}', [SuratJalanController::class, 'verify'])
    ->name('surat-jalan.verify');

// Public route for Digital Signature verification (via QR code scan)
Route::get('/qr-verify/{token}', [SignatureVerificationController::class, 'verify'])
    ->name('signature.verify');

// Impersonation routes (auth only, no role restriction so stop works while impersonating)
// NOTE: 'stop' must be registered before '{user}' to avoid route model binding conflict
Route::middleware(['auth'])->group(function () {
    Route::post('/impersonate/stop',   [ImpersonationController::class, 'stop'])->name('impersonate.stop');
    Route::post('/impersonate/{user}', [ImpersonationController::class, 'start'])->name('impersonate.start');
});

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Surat Permintaan Routes
    Route::middleware(['role:super_admin,manager,kepala_report_analyst,kepala_cabang,staff_oc,cabang'])->group(function () {
        Route::resource('surat-permintaan', SuratPermintaanController::class);
        Route::post('surat-permintaan/{suratPermintaan}/submit', [SuratPermintaanController::class, 'submit'])
            ->name('surat-permintaan.submit');
        Route::get('surat-permintaan/{suratPermintaan}/print', [SuratPermintaanController::class, 'print'])
            ->name('surat-permintaan.print');
        Route::post('surat-permintaan/{suratPermintaan}/cancel', [SuratPermintaanController::class, 'cancel'])
            ->name('surat-permintaan.cancel');
        Route::post('surat-permintaan/{suratPermintaan}/cancel-for-revision', [SuratPermintaanController::class, 'cancelForRevision'])
            ->name('surat-permintaan.cancel-for-revision');
        Route::post('surat-permintaan/{suratPermintaan}/revise', [SuratPermintaanController::class, 'revise'])
            ->name('surat-permintaan.revise');
        Route::post('surat-permintaan/{suratPermintaan}/reject', [SuratPermintaanController::class, 'reject'])
            ->name('surat-permintaan.reject');

        // Peta Cabang (read-only, tersedia untuk role operasional)
        Route::get('cabang/map', [CabangController::class, 'map'])->name('cabang.map');
    });

    // Approval Routes - Kepala Cabang
    Route::middleware(['role:super_admin,kepala_cabang'])->group(function () {
        Route::post('surat-permintaan/{suratPermintaan}/approve-kepala-cabang', [SuratPermintaanController::class, 'approveKepalaCabang'])
            ->name('surat-permintaan.approve-kepala-cabang');
        Route::post('surat-permintaan/{suratPermintaan}/revise-kepala-cabang', [SuratPermintaanController::class, 'reviseKepalaCabang'])
            ->name('surat-permintaan.revise-kepala-cabang');
        Route::post('surat-permintaan/{suratPermintaan}/reject-kepala-cabang', [SuratPermintaanController::class, 'rejectKepalaCabang'])
            ->name('surat-permintaan.reject-kepala-cabang');
    });

    // Approval Routes - Kepala Report Analyst
    Route::middleware(['role:super_admin,kepala_report_analyst'])->group(function () {
        Route::post('surat-permintaan/{suratPermintaan}/approve-ra', [SuratPermintaanController::class, 'approveRA'])
            ->name('surat-permintaan.approve-ra');
    });

    // Approval Routes - Manager
    Route::middleware(['role:super_admin,manager'])->group(function () {
        Route::post('surat-permintaan/{suratPermintaan}/approve-manager', [SuratPermintaanController::class, 'approveManager'])
            ->name('surat-permintaan.approve-manager');
    });

    // Staff OC Actions
    Route::middleware(['role:super_admin,staff_oc'])->group(function () {
        Route::post('surat-permintaan/{suratPermintaan}/forward-to-manager', [SuratPermintaanController::class, 'forwardToManager'])
            ->name('surat-permintaan.forward-to-manager');
    });

    // Surat Jalan Routes - Staff OC, Manager, Cabang (view only)
    Route::middleware(['role:super_admin,staff_oc,manager,cabang'])->group(function () {
        Route::resource('surat-jalan', SuratJalanController::class);
        Route::post('surat-jalan/{suratJalan}/mark-sent', [SuratJalanController::class, 'markAsSent'])
            ->name('surat-jalan.mark-sent');
        Route::post('surat-jalan/{suratJalan}/mark-received', [SuratJalanController::class, 'markAsReceived'])
            ->name('surat-jalan.mark-received');
        Route::post('surat-jalan/{suratJalan}/sign-oc', [SuratJalanController::class, 'signByOC'])
            ->name('surat-jalan.sign-oc');
        Route::post('surat-jalan/{suratJalan}/sign-manager', [SuratJalanController::class, 'signByManager'])
            ->name('surat-jalan.sign-manager');
        Route::get('surat-jalan/{suratJalan}/print', [SuratJalanController::class, 'print'])
            ->name('surat-jalan.print');
        Route::get('surat-jalan/{suratJalan}/pdf', [SuratJalanController::class, 'downloadPdf'])
            ->name('surat-jalan.pdf');
        Route::post('surat-jalan/{suratJalan}/submit-to-manager', [SuratJalanController::class, 'submitToManager'])
            ->name('surat-jalan.submit-to-manager');
        Route::post('surat-jalan/{suratJalan}/approve-manager', [SuratJalanController::class, 'approveByManager'])
            ->name('surat-jalan.approve-manager');
        Route::post('surat-jalan/{suratJalan}/reject-manager', [SuratJalanController::class, 'rejectByManager'])
            ->name('surat-jalan.reject-manager');
    });

    // Surat Pembelian Routes
    Route::middleware(['role:super_admin,staff_oc,manager'])->group(function () {
        Route::resource('surat-pembelian', SuratPembelianController::class);
        Route::post('surat-pembelian/{suratPembelian}/ajukan',  [SuratPembelianController::class, 'ajukan'])->name('surat-pembelian.ajukan');
        Route::post('surat-pembelian/{suratPembelian}/approve', [SuratPembelianController::class, 'approve'])->name('surat-pembelian.approve');
        Route::post('surat-pembelian/{suratPembelian}/reject',  [SuratPembelianController::class, 'reject'])->name('surat-pembelian.reject');
        Route::get('surat-pembelian/{suratPembelian}/print',    [SuratPembelianController::class, 'print'])->name('surat-pembelian.print');
    });

    // Manajemen Stok
    Route::middleware(['role:super_admin,staff_oc,manager'])->group(function () {
        Route::get('/stok', [StokController::class, 'index'])->name('stok.index');
        Route::get('/stok/print', [StokController::class, 'print'])->name('stok.print');
        Route::post('/stok/bulk-input', [StokController::class, 'bulkInput'])->name('stok.bulk-input');
        Route::get('/stok/{barang}/history', [StokController::class, 'history'])->name('stok.history');
        Route::get('/stok/{barang}/history/print', [StokController::class, 'historyPrint'])->name('stok.history-print');
        Route::post('/stok/{barang}/add', [StokController::class, 'addStock'])->name('stok.add');
        Route::post('/stok/{barang}/reduce', [StokController::class, 'reduceStock'])->name('stok.reduce');
        Route::post('/stok/{barang}/adjust', [StokController::class, 'adjustStock'])->name('stok.adjust');
        Route::put('/stok/{barang}/update', [StokController::class, 'update'])->name('stok.update');
        Route::delete('/stok/{barang}/destroy', [StokController::class, 'destroy'])->name('stok.destroy');
    });


    // Master Data Routes (Super Admin Only)
    Route::middleware(['role:super_admin'])->group(function () {
        Route::get('/barang/lookup', [BarangController::class, 'lookup'])->name('barang.lookup');
        Route::get('/barang/print', [BarangController::class, 'print'])->name('barang.print');
        Route::resource('barang', BarangController::class);
        Route::get('/kategori/lookup', [KategoriController::class, 'lookup'])->name('kategori.lookup');
        Route::resource('kategori', KategoriController::class);
        Route::resource('satuan', SatuanController::class);
        Route::resource('cabang', CabangController::class);
        Route::resource('users', UserController::class);
    });

    // Laporan Routes
    Route::middleware(['role:super_admin,manager,staff_oc'])->prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/surat-permintaan', [LaporanController::class, 'suratPermintaan'])->name('surat-permintaan');
        Route::get('/surat-permintaan/export', [LaporanController::class, 'exportSuratPermintaan'])->name('surat-permintaan.export');
        Route::get('/surat-permintaan/pdf', [LaporanController::class, 'pdfSuratPermintaan'])->name('surat-permintaan.pdf');
        Route::get('/surat-permintaan-bulanan', [LaporanController::class, 'suratPermintaanBulanan'])->name('surat-permintaan-bulanan');
        Route::get('/surat-permintaan-bulanan/print', [LaporanController::class, 'printSuratPermintaanBulanan'])->name('surat-permintaan-bulanan.print');
        Route::get('/surat-permintaan-bulanan/export', [LaporanController::class, 'exportSuratPermintaanBulanan'])->name('surat-permintaan-bulanan.export');
        Route::get('/surat-permintaan-bulanan/pdf', [LaporanController::class, 'pdfSuratPermintaanBulanan'])->name('surat-permintaan-bulanan.pdf');
        Route::get('/kartu-stok', [LaporanController::class, 'kartuStok'])->name('kartu-stok');
        Route::get('/kartu-stok/print', [LaporanController::class, 'printKartuStok'])->name('kartu-stok.print');
        Route::get('/kartu-stok/export', [LaporanController::class, 'exportKartuStok'])->name('kartu-stok.export');
        Route::get('/kartu-stok/pdf', [LaporanController::class, 'pdfKartuStok'])->name('kartu-stok.pdf');
        Route::get('/stok/export', [LaporanController::class, 'exportStok'])->name('stok.export');
        Route::middleware(['role:super_admin,manager'])->group(function () {
            Route::get('/activity-log', [ActivityLogController::class, 'index'])->name('activity-log');
            Route::get('/activity-log/export', [ActivityLogController::class, 'export'])->name('activity-log.export');
        });
    });

    // Profile & Notifications
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');

    // Approval Flow Configuration (Super Admin Only)
    Route::middleware(['role:super_admin'])->prefix('approval-flows')->name('approval-flows.')->group(function () {
        Route::get('/', [ApprovalFlowController::class, 'index'])->name('index');
        Route::get('/statistics', [ApprovalFlowController::class, 'statistics'])->name('statistics');
        Route::get('/{moduleName}/edit', [ApprovalFlowController::class, 'edit'])->name('edit');
        Route::put('/{moduleName}', [ApprovalFlowController::class, 'update'])->name('update');
        Route::post('/{moduleName}/reorder', [ApprovalFlowController::class, 'reorder'])->name('reorder');
        Route::post('/{approvalFlow}/toggle', [ApprovalFlowController::class, 'toggleStatus'])->name('toggle');
        Route::delete('/{approvalFlow}', [ApprovalFlowController::class, 'destroy'])->name('destroy');
    });

    // System Settings (Super Admin Only)
    Route::middleware(['role:super_admin'])->prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [\App\Http\Controllers\SettingController::class, 'index'])->name('index');
        Route::put('/', [\App\Http\Controllers\SettingController::class, 'update'])->name('update');
    });

    // Attachments
    Route::post('/attachments/upload', [\App\Http\Controllers\AttachmentController::class, 'upload'])->name('attachments.upload');
    Route::get('/attachments/{attachment}/download', [\App\Http\Controllers\AttachmentController::class, 'download'])->name('attachments.download');
    Route::delete('/attachments/{attachment}', [\App\Http\Controllers\AttachmentController::class, 'destroy'])->name('attachments.destroy');

    // Notifications
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::post('/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::get('/notifications/count', [\App\Http\Controllers\NotificationController::class, 'getCount'])->name('notifications.count');
    Route::delete('/notifications/{id}', [\App\Http\Controllers\NotificationController::class, 'destroy'])->name('notifications.destroy');

    // Global Search
    Route::get('/search', [\App\Http\Controllers\SearchController::class, 'globalSearch'])->name('search.global');

    // Backup Management (Super Admin Only)
    Route::middleware(['role:super_admin'])->prefix('backup')->name('backup.')->group(function () {
        Route::get('/', [\App\Http\Controllers\BackupController::class, 'index'])->name('index');
        Route::post('/create', [\App\Http\Controllers\BackupController::class, 'create'])->name('create');
        Route::get('/download/{filename}', [\App\Http\Controllers\BackupController::class, 'download'])->name('download');
        Route::delete('/{filename}', [\App\Http\Controllers\BackupController::class, 'destroy'])->name('destroy');
    });

    // TTD Digital — semua role bisa akses
    Route::prefix('ttd')->name('ttd.')->group(function () {
        Route::get('/',                         [SignatureDocumentController::class, 'index'])->name('index');
        Route::get('/create',                   [SignatureDocumentController::class, 'create'])->name('create');
        Route::post('/',                        [SignatureDocumentController::class, 'store'])->name('store');
        Route::get('/{ttd}',                    [SignatureDocumentController::class, 'show'])->name('show');
        Route::post('/{ttd}/sign',              [SignatureDocumentController::class, 'sign'])->name('sign');
        Route::get('/{ttd}/download',           [SignatureDocumentController::class, 'download'])->name('download');
        Route::get('/{ttd}/view',               [SignatureDocumentController::class, 'viewFile'])->name('view');
        Route::get('/{ttd}/download-sertifikat',[SignatureDocumentController::class, 'downloadCertificate'])->name('download.sertifikat');
        Route::delete('/{ttd}',                 [SignatureDocumentController::class, 'destroy'])->name('destroy');
    });
    Route::get('/ttd-verify/{token}',           [SignatureDocumentController::class, 'verify'])->name('ttd.verify');
});

require __DIR__.'/auth.php';

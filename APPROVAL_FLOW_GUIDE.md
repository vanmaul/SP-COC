# APPROVAL FLOW CONFIGURATION GUIDE

## 🎯 Overview

OCMS sekarang memiliki **Dynamic Approval Flow System** yang memungkinkan Super Admin untuk mengatur alur approval secara fleksibel tanpa perlu mengubah kode program.

## 🏗️ Arsitektur

```
Transaction (SP/Surat Pembelian) 
    ↓
Submit
    ↓
Approval Flow (Configurable)
    ↓
Level 1 → Level 2 → Level 3 → ... → Approved
    ↓
Approval History (Tracking)
```

## 📊 Tabel Database

### 1. `approval_flows`
Menyimpan konfigurasi alur approval untuk setiap modul.

**Kolom:**
- `id` - Primary key
- `module_name` - Nama modul (surat_permintaan, surat_pembelian, surat_jalan)
- `module_label` - Label display
- `level_order` - Urutan level (1, 2, 3, dst)
- `role_id` - Foreign key ke tabel roles
- `is_active` - Status aktif/nonaktif
- `is_optional` - Approval opsional (bisa di-skip)
- `sla_hours` - Target waktu approval (jam)
- `description` - Keterangan level
- `timestamps`

**Contoh Data:**
```sql
| module_name      | level_order | role_id | is_active | sla_hours |
|------------------|-------------|---------|-----------|-----------|
| surat_permintaan | 1           | 3       | true      | 24        |
| surat_permintaan | 2           | 2       | true      | 48        |
| surat_permintaan | 3           | 4       | true      | 24        |
```

### 2. `approval_histories`
Menyimpan history approval untuk setiap transaksi.

**Kolom:**
- `id` - Primary key
- `transaction_uuid` - UUID transaksi
- `module_name` - Nama modul
- `approval_flow_id` - Foreign key ke approval_flows
- `level_order` - Level approval saat ini
- `approved_by` - User yang approve
- `role_id` - Role yang approve
- `status` - Status (pending, approved, rejected, revision)
- `note` - Catatan approval/rejection
- `approved_at` - Timestamp approval
- `rejected_at` - Timestamp rejection
- `timestamps`

## 🔧 Cara Menggunakan (Super Admin)

### 1. Akses Konfigurasi Approval Flow

```
Dashboard → Approval Configuration (Menu Sidebar)
```

Atau URL langsung:
```
/approval-flows
```

### 2. Pilih Modul yang Akan Dikonfigurasi

Tersedia 3 modul:
- **Surat Permintaan** - Default: 3 levels (Kadiv → Manager → Staff OC)
- **Surat Pembelian** - Default: 2 levels (Manager → Staff OC)
- **Surat Jalan** - Default: Tidak ada approval (opsional)

### 3. Edit Approval Flow

Klik tombol **"Konfigurasi"** pada modul yang ingin diubah.

**Fitur yang tersedia:**
- ✅ Tambah level approval
- ✅ Hapus level approval
- ✅ Ubah role pada setiap level
- ✅ Set SLA (target waktu) per level
- ✅ Tandai level sebagai opsional
- ✅ Tambah keterangan per level

### 4. Atur Level Approval

**Contoh: Mengubah Surat Permintaan**

**Before:**
```
Level 1: Kepala Divisi (24 jam)
Level 2: Manager (48 jam)
Level 3: Staff OC (24 jam)
```

**After (Custom):**
```
Level 1: Manager (24 jam)
Level 2: Direktur (48 jam)
Level 3: Staff OC (12 jam)
Level 4: Finance (24 jam)
```

### 5. Validasi

Sistem akan melakukan validasi:
- ❌ Role tidak boleh duplikat dalam satu modul
- ❌ Minimal harus ada 1 level approval
- ❌ Level order tidak boleh sama
- ✅ SLA boleh kosong (optional)

### 6. Simpan Konfigurasi

Klik **"Simpan Konfigurasi"** untuk apply changes.

⚠️ **PENTING:** 
- Perubahan **HANYA berlaku untuk transaksi BARU**
- Transaksi yang sudah berjalan **TIDAK terpengaruh**

## 💻 Cara Kerja di Backend

### 1. Ketika User Submit Transaksi

```php
// Di SuratPermintaanService::submit()
$this->approvalService->initializeApprovalFlow(
    transactionUuid: $suratPermintaan->uuid,
    moduleName: 'surat_permintaan',
    submitter: Auth::user()
);
```

**Yang terjadi:**
1. Sistem membaca konfigurasi approval flow untuk modul `surat_permintaan`
2. Create approval history untuk setiap level
3. Set level 1 sebagai `pending`
4. Kirim notifikasi ke role level 1

### 2. Ketika User Approve

```php
// Di SuratPermintaanService::approve()
$result = $this->approvalService->approve(
    transactionUuid: $suratPermintaan->uuid,
    approver: Auth::user(),
    note: $note
);
```

**Yang terjadi:**
1. Verify user memiliki role yang sesuai untuk level saat ini
2. Update status current level menjadi `approved`
3. Log activity
4. Cek apakah ada level berikutnya:
   - **Jika ADA:** Set level berikutnya menjadi `pending` dan kirim notifikasi
   - **Jika TIDAK:** Transaksi fully approved

### 3. Ketika User Reject

```php
$result = $this->approvalService->reject(
    transactionUuid: $suratPermintaan->uuid,
    rejector: Auth::user(),
    note: $note
);
```

**Yang terjadi:**
1. Update status current level menjadi `rejected`
2. Mark semua level pending lainnya sebagai `rejected`
3. Update status transaksi menjadi `ditolak`
4. Kirim notifikasi ke submitter

### 4. Ketika User Request Revision

```php
$result = $this->approvalService->requestRevision(
    transactionUuid: $suratPermintaan->uuid,
    requester: Auth::user(),
    note: $note
);
```

**Yang terjadi:**
1. Update status current level menjadi `revision`
2. Reset semua approval histories menjadi `pending`
3. Set level 1 kembali menjadi `pending`
4. Update status transaksi menjadi `revisi`

## 📈 Monitoring & Statistik

### 1. Dashboard Statistik Approval

```
Approval Configuration → Lihat Statistik
```

**Informasi yang ditampilkan:**
- Total transaksi per modul
- Jumlah approved, pending, rejected
- Rata-rata waktu approval (per modul & per role)
- Chart visualisasi

### 2. Approval Progress per Transaksi

```php
$progress = $approvalService->getApprovalProgress($transaksi->uuid);

// Returns:
[
    'total_levels' => 3,
    'approved_levels' => 1,
    'pending_levels' => 1,
    'rejected_levels' => 0,
    'percentage' => 33.33,
    'current_level' => 2,
    'is_completed' => false,
    'is_rejected' => false,
    'histories' => Collection
]
```

### 3. Check User Permission

```php
if ($approvalService->canUserApprove($transaksi->uuid, $user)) {
    // User dapat approve
}
```

### 4. Get Pending Approvals for User

```php
$pendingApprovals = $approvalService->getPendingApprovalsForUser($user, 'surat_permintaan');
```

## 🔐 Security & Permission

### Role-Based Access Control

**Super Admin:**
- ✅ Dapat mengakses semua menu
- ✅ Dapat mengonfigurasi approval flow
- ✅ Dapat melihat statistik
- ✅ Dapat approve di semua level

**Manager/Kepala Divisi/Staff OC:**
- ✅ Hanya dapat approve jika sesuai dengan level mereka
- ❌ Tidak dapat mengakses konfigurasi
- ✅ Dapat melihat approval progress

**Cabang:**
- ✅ Dapat submit transaksi
- ❌ Tidak dapat approve
- ✅ Dapat melihat status approval

## 📝 API Reference

### ApprovalService Methods

```php
// Initialize approval flow
initializeApprovalFlow(string $transactionUuid, string $moduleName, User $submitter): bool

// Get current pending level
getCurrentLevel(string $transactionUuid): ?ApprovalHistory

// Approve current level
approve(string $transactionUuid, User $approver, ?string $note = null): array

// Reject
reject(string $transactionUuid, User $rejector, string $note): array

// Request revision
requestRevision(string $transactionUuid, User $requester, string $note): array

// Get progress
getApprovalProgress(string $transactionUuid): array

// Check permission
canUserApprove(string $transactionUuid, User $user): bool

// Get pending for user
getPendingApprovalsForUser(User $user, ?string $moduleName = null): Collection

// Get statistics
getApprovalStatistics(?int $roleId = null, ?string $moduleName = null): array
```

## 🎨 UI Components

### 1. Approval Flow Index
- Card per modul dengan visual flow
- Statistik ringkas
- Tombol konfigurasi

### 2. Approval Flow Editor
- Drag & drop level (coming soon)
- Form add/remove level
- Dropdown role selection
- Input SLA hours
- Toggle optional flag

### 3. Statistics Dashboard
- Chart doughnut (status approval)
- Chart bar (avg time per role)
- Tabel detail per role

## ⚙️ Configuration File

Update `config/ocms.php` untuk menambah module:

```php
'approval_modules' => [
    'surat_permintaan' => [
        'label' => 'Surat Permintaan',
        'default_sla_hours' => 24,
        'allow_optional' => false,
    ],
    'surat_pembelian' => [
        'label' => 'Surat Pembelian',
        'default_sla_hours' => 48,
        'allow_optional' => false,
    ],
    'surat_jalan' => [
        'label' => 'Surat Jalan',
        'default_sla_hours' => 12,
        'allow_optional' => true,
    ],
],
```

## 🚀 Best Practices

### 1. Planning Approval Flow
- Tentukan siapa yang harus approve di setiap level
- Set SLA realistis berdasarkan pengalaman
- Jangan terlalu banyak level (3-4 level optimal)

### 2. Testing
- Test flow baru dengan transaksi dummy dulu
- Pastikan notifikasi terkirim ke role yang tepat
- Monitor rata-rata waktu approval

### 3. Maintenance
- Review approval flow setiap 3-6 bulan
- Analisis bottleneck dari statistik
- Adjust SLA jika perlu

### 4. Documentation
- Dokumentasikan perubahan approval flow
- Informasikan ke semua user terkait
- Buat SOP untuk setiap role

## 🐛 Troubleshooting

### Error: "Tidak ada approval flow yang dikonfigurasi"
**Solusi:** Pastikan approval flow sudah disetup di menu Approval Configuration

### Error: "User does not have permission to approve"
**Solusi:** Cek apakah user memiliki role yang sesuai untuk level saat ini

### Approval stuck di level tertentu
**Solusi:** 
1. Cek apakah ada user dengan role yang sesuai
2. Cek notifikasi sudah terkirim
3. Review SLA dan reminder

### Perubahan flow tidak berlaku
**Solusi:** Perubahan hanya berlaku untuk transaksi BARU, bukan yang sudah berjalan

## 📚 Related Documentation

- [WORKFLOW.md](WORKFLOW.md) - Business process flow
- [API.md](API.md) - API documentation
- [README.md](README.md) - General overview

---

**Version:** 2.0.0 (with Dynamic Approval Flow)  
**Last Updated:** 2026-02-26  
**Author:** OCMS Development Team

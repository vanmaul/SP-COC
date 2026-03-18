# WORKFLOW APPROVAL DIAGRAM - OCMS

## 📋 ALUR WORKFLOW SURAT PERMINTAAN

```
┌─────────────────────────────────────────────────────────────────────┐
│                        WORKFLOW SURAT PERMINTAAN                     │
└─────────────────────────────────────────────────────────────────────┘

┌───────────┐
│  CABANG   │
│  (START)  │
└─────┬─────┘
      │
      │ 1. Buat SP & Input Detail Barang
      │ 2. Submit SP
      ▼
┌─────────────┐
│   STATUS:   │
│  DIAJUKAN   │
└──────┬──────┘
       │
       │ Notifikasi ke Kepala Divisi
       ▼
┌──────────────────┐
│  KEPALA DIVISI   │
│   (APPROVAL 1)   │
└────────┬─────────┘
         │
         ├──[ACC]──────────────────────┐
         │                              │
         ├──[REVISI]──┐                │
         │             │                │
         └──[TOLAK]──┐ │                │
                     │ │                │
┌────────────────┐  │ │  ┌────────────┴─────────┐
│    STATUS:     │  │ │  │       STATUS:         │
│    DITOLAK     │◄─┘ │  │  DISETUJUI KADIV     │
└────────────────┘    │  └──────────┬───────────┘
                      │             │
┌────────────────┐    │             │ Notifikasi ke Manager
│    STATUS:     │◄───┘             ▼
│    REVISI      │            ┌────────────────┐
└───────┬────────┘            │    MANAGER     │
        │                     │  (APPROVAL 2)  │
        │ Kembali ke Cabang   └────────┬───────┘
        │ untuk perbaikan              │
        └────────────┐                 ├──[ACC]───────────────┐
                     │                 │                       │
                     │                 ├──[REVISI]──┐         │
                     │                 │             │         │
                     ▼                 └──[TOLAK]──┐ │         │
             ┌───────────┐                         │ │         │
             │   CABANG  │           ┌─────────────┘ │         │
             │  (REVISI) │           │               │         │
             └─────┬─────┘           ▼               │         │
                   │           ┌──────────┐          │         │
                   └──────────►│ DITOLAK  │          │         │
                               └──────────┘          │         │
                                                     │         │
                               ┌──────────┐          │         │
                               │  REVISI  │◄─────────┘         │
                               └────┬─────┘                    │
                                    │                          │
                                    └──► Kembali ke Cabang     │
                                                               │
                          ┌────────────────────────────────────┘
                          │
                          ▼
                ┌──────────────────────┐
                │       STATUS:        │
                │  DISETUJUI MANAGER   │
                └──────────┬───────────┘
                           │
                           │ Notifikasi ke Staff OC
                           ▼
                  ┌─────────────────┐
                  │    STAFF OC     │
                  │  (PROCESSING)   │
                  └────────┬────────┘
                           │
                           │ 1. Generate Surat Jalan
                           │ 2. Cek Stok Barang
                           │ 3. Kurangi Stok
                           ▼
                  ┌─────────────────┐
                  │     STATUS:     │
                  │  DIPROSES OC    │
                  └────────┬────────┘
                           │
                           │ Distribusi Barang
                           ▼
                  ┌─────────────────┐
                  │  SURAT JALAN    │
                  │   DIKIRIM       │
                  └────────┬────────┘
                           │
                           │ Barang diterima Cabang
                           ▼
                  ┌─────────────────┐
                  │     STATUS:     │
                  │    SELESAI      │
                  └─────────────────┘
                           │
                           ▼
                      [END]
```

## 🔄 STATUS DETAIL

### 1. DRAFT
- **Deskripsi:** SP baru dibuat, belum disubmit
- **Aksi:** Edit, Delete, Submit
- **Notifikasi:** Tidak ada

### 2. DIAJUKAN
- **Deskripsi:** SP sudah disubmit ke Kepala Divisi
- **Menunggu:** Approval Kepala Divisi
- **Aksi:** View only
- **Notifikasi:** Kepala Divisi menerima notifikasi

### 3. REVISI
- **Deskripsi:** Dikembalikan untuk perbaikan
- **Aksi:** Edit & resubmit
- **Catatan:** Alasan revisi tersimpan
- **Notifikasi:** Cabang menerima notifikasi

### 4. DISETUJUI KADIV
- **Deskripsi:** Kepala Divisi menyetujui
- **Menunggu:** Approval Manager
- **Aksi:** View only
- **Notifikasi:** Manager menerima notifikasi

### 5. DISETUJUI MANAGER
- **Deskripsi:** Manager menyetujui (final approval)
- **Menunggu:** Processing oleh Staff OC
- **Aksi:** View only
- **Notifikasi:** Staff OC & Cabang menerima notifikasi

### 6. DIPROSES OC
- **Deskripsi:** Staff OC sedang memproses
- **Proses:** Generate Surat Jalan, Update Stok
- **Aksi:** View, Create Surat Jalan
- **Notifikasi:** Tidak ada

### 7. SELESAI
- **Deskripsi:** Barang sudah diterima
- **Aksi:** View, Print
- **Notifikasi:** Tidak ada

### 8. DITOLAK
- **Deskripsi:** Ditolak oleh approver
- **Alasan:** Tersimpan dalam database
- **Aksi:** View only
- **Notifikasi:** Cabang menerima notifikasi

## ⚙️ BUSINESS RULES

### Rule 1: Approval Hierarchy
```
Cabang → Kepala Divisi → Manager → Staff OC
```
- Tidak bisa skip level approval
- Setiap level harus approve secara berurutan

### Rule 2: Revisi
- Bisa dilakukan oleh Kepala Divisi atau Manager
- Catatan revisi WAJIB diisi
- SP kembali ke status REVISI
- Cabang bisa edit dan resubmit

### Rule 3: Reject
- Bisa dilakukan oleh Kepala Divisi atau Manager
- Alasan penolakan WAJIB diisi
- SP tidak bisa diproses lagi
- Cabang harus buat SP baru

### Rule 4: Quantity Adjustment
- Manager bisa mengurangi qty yang disetujui
- Qty disetujui tidak bisa lebih dari qty diminta
- Jika qty dikurangi, Staff OC gunakan qty disetujui

### Rule 5: Stock Validation
- Staff OC cek stok sebelum generate Surat Jalan
- Jika stok tidak cukup:
  - Alert ke Manager
  - Buat Surat Pembelian
  - Tunda distribusi

## 🔔 NOTIFICATION TRIGGERS

| Event | Recipient | Type | Message |
|-------|-----------|------|---------|
| SP Diajukan | Kepala Divisi | Info | SP baru menunggu approval |
| SP Disetujui Kadiv | Manager | Info | SP menunggu approval Anda |
| SP Disetujui Manager | Staff OC, Cabang | Success | SP disetujui, siap diproses |
| SP Direvisi | Cabang | Warning | SP perlu revisi |
| SP Ditolak | Cabang | Danger | SP ditolak |
| Stok Rendah | Staff OC | Warning | Stok barang rendah |
| Surat Jalan Dibuat | Cabang | Info | Barang sedang dikirim |

## 📊 APPROVAL SLA (Service Level Agreement)

| Level | Target Response Time | Escalation After |
|-------|---------------------|------------------|
| Kepala Divisi | 1 hari kerja | 2 hari kerja |
| Manager | 2 hari kerja | 3 hari kerja |
| Staff OC | 3 hari kerja | 5 hari kerja |

## 🔐 PERMISSION MATRIX

| Action | Super Admin | Manager | Kepala Divisi | Staff OC | Cabang |
|--------|-------------|---------|---------------|----------|--------|
| Create SP | ✅ | ✅ | ✅ | ✅ | ✅ |
| Edit SP (Draft) | ✅ | ✅ | ✅ | ✅ | ✅ |
| Submit SP | ✅ | ✅ | ✅ | ✅ | ✅ |
| Approve Kadiv | ✅ | ❌ | ✅ | ❌ | ❌ |
| Approve Manager | ✅ | ✅ | ❌ | ❌ | ❌ |
| Revise SP | ✅ | ✅ | ✅ | ❌ | ❌ |
| Reject SP | ✅ | ✅ | ✅ | ❌ | ❌ |
| Process SP | ✅ | ✅ | ❌ | ✅ | ❌ |
| View All SP | ✅ | ✅ | ❌ | ❌ | ❌ |
| View Own SP | ✅ | ✅ | ✅ | ✅ | ✅ |

## 🎯 WORKFLOW SURAT PEMBELIAN

```
┌──────────────┐
│  STAFF OC    │
│  (Stok < 0)  │
└──────┬───────┘
       │
       │ Create Surat Pembelian
       ▼
┌──────────────┐
│   STATUS:    │
│   DIAJUKAN   │
└──────┬───────┘
       │
       │ Notifikasi Manager
       ▼
┌──────────────┐
│   MANAGER    │
│  (APPROVAL)  │
└──────┬───────┘
       │
       ├──[ACC]──────┐
       │              │
       └──[TOLAK]──┐  │
                   │  │
       ┌───────────┘  │
       │              │
       ▼              ▼
  ┌─────────┐   ┌──────────┐
  │ DITOLAK │   │ DISETUJUI│
  └─────────┘   └────┬─────┘
                     │
                     │ Purchase Order
                     ▼
               ┌──────────────┐
               │  BARANG      │
               │  DITERIMA    │
               └──────┬───────┘
                      │
                      │ Staff OC Input Stok
                      ▼
               ┌──────────────┐
               │  SELESAI     │
               │ (Stok Update)│
               └──────────────┘
```

## 📝 NOTES

1. **Timeline Tracking:** Semua perubahan status tercatat dengan timestamp
2. **Audit Trail:** Activity log menyimpan semua action user
3. **Email Notification:** Optional, bisa diaktifkan di config
4. **WhatsApp Integration:** Planned untuk future development
5. **Auto Escalation:** Planned untuk SLA monitoring

---
**Last Updated:** February 2026

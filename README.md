# OPERATIONAL COMMERCIAL MANAGEMENT SYSTEM (OCMS)

Sistem manajemen operasional komersial berbasis Laravel 11 dengan approval workflow multi-level, manajemen stok, dan distribusi barang yang scalable dan production-ready.

## 📋 FITUR UTAMA

- ✅ **Role Based Access Control (RBAC)** - 5 role dengan hak akses berbeda
- ✅ **Approval Workflow Multi Level** - Cabang → Kepala Divisi → Manager → Staff OC
- ✅ **Manajemen Stok** - Track in/out, alert stok rendah, history lengkap
- ✅ **Surat Permintaan (SP)** - Request barang dengan approval berjenjang
- ✅ **Surat Jalan 4 Ply** - Generate otomatis dengan QR code validation
- ✅ **Surat Pembelian** - Request pembelian jika stok habis
- ✅ **Activity Log System** - Tracking semua aktivitas user
- ✅ **Notification System** - Real-time notification untuk approval
- ✅ **Dashboard Per Role** - Dashboard customized sesuai role user
- ✅ **PDF Generator** - Cetak dokumen professional
- ✅ **Clean Architecture** - Service Layer Pattern & Repository

## 🛠️ TECH STACK

- **Framework:** Laravel 11
- **PHP:** 8.3
- **Database:** MySQL 8.0
- **Frontend:** Blade Template + Bootstrap 5
- **PDF:** DomPDF
- **QR Code:** SimpleSoftware QRCode
- **Dev Environment:** Laragon (Windows)

## 📁 STRUKTUR PROJECT

```
OCMS/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── DashboardController.php
│   │   │   ├── SuratPermintaanController.php
│   │   │   └── SuratJalanController.php
│   │   ├── Middleware/
│   │   │   └── RoleMiddleware.php
│   │   └── Requests/
│   │       ├── SuratPermintaanRequest.php
│   │       └── SuratJalanRequest.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Role.php
│   │   ├── Cabang.php
│   │   ├── Barang.php
│   │   ├── SuratPermintaan.php
│   │   ├── SuratJalan.php
│   │   └── (14 models lainnya)
│   └── Services/
│       ├── ActivityLogService.php
│       ├── NotificationService.php
│       ├── StockService.php
│       ├── SuratPermintaanService.php
│       ├── SuratJalanService.php
│       └── SuratPembelianService.php
├── database/
│   ├── migrations/
│   └── seeders/
├── config/
│   └── ocms.php
└── routes/
    └── web.php
```

## 🚀 INSTALASI DI LARAGON (WINDOWS)

### 1️⃣ PERSIAPAN

Pastikan Laragon sudah terinstall dengan:
- PHP 8.3
- MySQL 8.0
- Composer

### 2️⃣ SETUP PROJECT

```powershell
# 1. Clone/Copy project ke folder Laragon
# Letakkan di: C:\laragon\www\ocms

# 2. Masuk ke direktori project
cd C:\laragon\www\ocms

# 3. Install dependencies
composer install

# 4. Copy .env
copy .env.example .env

# 5. Generate application key
php artisan key:generate
```

### 3️⃣ KONFIGURASI DATABASE

Edit file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ocms_db
DB_USERNAME=root
DB_PASSWORD=
```

Buat database di MySQL:

```sql
CREATE DATABASE ocms_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4️⃣ MIGRASI & SEEDING

```powershell
# Jalankan migration
php artisan migrate

# Jalankan seeder (data master dan user demo)
php artisan db:seed
```

### 5️⃣ INSTALL DEPENDENCIES TAMBAHAN

```powershell
composer require barryvdh/laravel-dompdf
composer require simplesoftwareio/simple-qrcode
composer require maatwebsite/excel
```

### 6️⃣ JALANKAN APLIKASI

```powershell
# Start development server
php artisan serve

# Atau gunakan Laragon virtual host
# Akses: http://ocms.test
```

## 👥 USER DEFAULT (SEEDER)

Setelah seeding, login dengan:

| Role | Username | Password | Akses |
|------|----------|----------|-------|
| Super Admin | superadmin | password | Full access |
| Manager | manager | password | Approval level 2 |
| Kepala Divisi | kadiv_jakarta | password | Approval level 1 |
| Staff OC | staffoc | password | Proses distribusi |
| Cabang | cabang_jktpusat | password | Buat SP |

## 🔐 ROLE & HAK AKSES

### 1. Super Admin
- Full akses seluruh sistem
- CRUD master data (cabang, barang, user, role)
- Lihat semua laporan dan dashboard global
- Reset approval workflow
- Akses audit log lengkap

### 2. Manager
- Approve/Reject SP dari Kepala Divisi
- Approve/Reject Surat Pembelian
- Tanda tangan Surat Jalan
- Lihat laporan dan grafik per cabang
- Dashboard manager

### 3. Kepala Divisi
- Approve/Reject/Revisi SP dari cabang
- Kirim ke Manager jika disetujui
- Tambah catatan revisi
- Lihat laporan divisinya
- Dashboard kepala divisi

### 4. Staff OC
- Terima SP yang sudah di-approve Manager
- Generate Surat Jalan 4 Ply
- Kelola stok (in/out)
- Buat Surat Pembelian jika stok habis
- Monitoring semua cabang
- Dashboard staff OC

### 5. Cabang
- CRUD Surat Permintaan (SP)
- Submit SP ke Kepala Divisi
- Revisi jika dikembalikan
- Lihat status approval real-time
- Dashboard cabang

## 🔄 WORKFLOW APPROVAL

```
[Cabang]
   ↓ Submit SP
[Kepala Divisi]
   ↓ ACC → Manager / Revisi → Cabang / Tolak
[Manager]
   ↓ ACC → Staff OC / Revisi → Cabang / Tolak
[Staff OC]
   ↓ Proses & Generate Surat Jalan
[Distribusi]
   ↓ Kirim Barang + Update Stok
[Selesai]
```

### Status SP:
1. **Draft** - Belum disubmit
2. **Diajukan** - Menunggu Kepala Divisi
3. **Revisi** - Dikembalikan untuk perbaikan
4. **Disetujui Kadiv** - Menunggu Manager
5. **Disetujui Manager** - Menunggu Staff OC
6. **Diproses OC** - Sedang diproses distribusi
7. **Selesai** - Barang sudah diterima
8. **Ditolak** - Ditolak oleh approver

## 📦 DATABASE STRUCTURE

### Core Tables:
- `roles` - Master role sistem
- `users` - User dan authentication
- `role_user` - Pivot table user-role
- `divisis` - Master divisi
- `cabangs` - Master cabang
- `kategoris` - Kategori barang
- `satuans` - Satuan barang
- `barangs` - Master barang

### Transaction Tables:
- `stock_logs` - History perubahan stok
- `surat_permintaans` - Header SP
- `surat_permintaan_details` - Detail item SP
- `surat_jalans` - Header Surat Jalan
- `surat_jalan_details` - Detail item Surat Jalan
- `surat_pembelians` - Header Surat Pembelian
- `surat_pembelian_details` - Detail item pembelian

### System Tables:
- `activity_logs` - Log semua aktivitas
- `notifications` - Notifikasi user

## 🎨 FITUR LENGKAP

### 1. Manajemen Stok
- ✅ Stok masuk (dari pembelian)
- ✅ Stok keluar (dari distribusi)
- ✅ Stock adjustment
- ✅ Stock opname
- ✅ Alert stok rendah (email/notif)
- ✅ History per barang
- ✅ Laporan pergerakan stok

### 2. Surat Permintaan
- ✅ Multi item dalam 1 SP
- ✅ Nomor otomatis: SP/OC/2026/0001
- ✅ Upload attachment (opsional)
- ✅ Timeline tracking approval
- ✅ Catatan revisi tersimpan lengkap
- ✅ Print PDF professional

### 3. Surat Jalan 4 Ply
- ✅ Generate otomatis dari SP
- ✅ Nomor otomatis: SJ/OC/2026/0001
- ✅ QR Code untuk validasi
- ✅ Tanda tangan digital (Staff OC, Manager, Penerima)
- ✅ Format cetak F4 landscape
- ✅ Track status pengiriman

### 4. Activity Log
- ✅ Track semua CRUD operation
- ✅ Track approval/rejection
- ✅ Record IP address & user agent
- ✅ Store before/after data
- ✅ Filter by user, module, action
- ✅ Export to Excel

### 5. Notification
- ✅ Real-time notification
- ✅ Email notification (optional)
- ✅ Badge counter unread
- ✅ Mark as read
- ✅ Auto cleanup old notifications

### 6. Dashboard
- ✅ Dashboard per role (customized)
- ✅ Grafik dan chart interaktif
- ✅ Quick stats dan summary
- ✅ Recent activities
- ✅ Alert dan reminder

### 7. Laporan
- ✅ Laporan SP per periode
- ✅ Laporan distribusi per cabang
- ✅ Laporan penggunaan barang
- ✅ Laporan stok (real-time)
- ✅ Export Excel & PDF

## 🔒 SECURITY

- ✅ CSRF Protection (built-in Laravel)
- ✅ SQL Injection Prevention (Eloquent ORM)
- ✅ XSS Protection (Blade escaping)
- ✅ Password Hashing (Bcrypt)
- ✅ Role-based Authorization
- ✅ Soft Delete (audit trail)
- ✅ Activity Logging
- ✅ UUID for transactions

## 🧪 TESTING

```powershell
# Run unit tests
php artisan test

# Run specific test
php artisan test --filter=SuratPermintaanTest
```

## 📝 BEST PRACTICES PRODUCTION

### 1. Environment
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
```

### 2. Cache Optimization
```powershell
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

### 3. Database Optimization
- Gunakan indexing di migration
- Eager loading untuk relasi
- Query optimization dengan `select()`
- Database connection pooling

### 4. Security
- Gunakan HTTPS (SSL)
- Update dependencies secara berkala
- Backup database rutin
- Monitor activity logs

### 5. Performance
- Enable opcache
- Use Redis untuk cache & session
- CDN untuk assets
- Database read replica

## 🆘 TROUBLESHOOTING

### Error: Class "DOMDocument" not found
```powershell
# Enable extension di php.ini
extension=dom
extension=mbstring
```

### Error: Storage link tidak berfungsi
```powershell
php artisan storage:link
```

### Error: Permission denied
```powershell
# Set permission (di Laragon biasanya tidak perlu)
chmod -R 775 storage bootstrap/cache
```

### Error: Migration failed
```powershell
# Drop semua table dan migrate ulang
php artisan migrate:fresh --seed
```

## 📞 SUPPORT & DOKUMENTASI

- **Email:** support@ocms.com
- **Documentation:** `/docs` folder
- **API Documentation:** `/api/documentation`

## 📄 LICENSE

Proprietary - All Rights Reserved

---

**🎯 NEXT DEVELOPMENT:**
- [ ] Mobile App (Flutter/React Native)
- [ ] REST API untuk integrasi
- [ ] Barcode scanning
- [ ] Advanced reporting
- [ ] Multi-warehouse support
- [ ] E-signature integration
- [ ] WhatsApp notification
- [ ] Real-time dashboard (WebSocket)

**Dibuat dengan ❤️ menggunakan Laravel 11**

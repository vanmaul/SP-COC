# CHANGELOG - OCMS

All notable changes to this project will be documented in this file.

## [2.0.0] - 2026-02-26

### 🎉 Major Feature Added: Dynamic Approval Flow System

#### Added
- ✅ **Approval Flow Configuration** - Super Admin dapat mengatur alur approval secara dinamis
  - Menu baru: Approval Configuration
  - CRUD approval flow per modul
  - Drag & drop level ordering (UI ready)
  - Set SLA per level approval
  - Toggle optional approval
  - Active/inactive flow management

- ✅ **New Database Tables**
  - `approval_flows` - Konfigurasi approval flow
  - `approval_histories` - Tracking history approval
  - Migration: Add UUID to all transaction tables

- ✅ **New Models**
  - `ApprovalFlow` - Model untuk approval flow
  - `ApprovalHistory` - Model untuk history tracking

- ✅ **New Service Layer**
  - `ApprovalService` - Handle semua logic approval dinamis
    - `initializeApprovalFlow()` - Init flow saat submit
    - `approve()` - Approve dan move to next level
    - `reject()` - Reject transaksi
    - `requestRevision()` - Request revision
    - `getApprovalProgress()` - Get progress percentage
    - `canUserApprove()` - Check permission
    - `getPendingApprovalsForUser()` - Get pending list
    - `getApprovalStatistics()` - Get statistics

- ✅ **New Controller**
  - `ApprovalFlowController` - Manage approval flow configuration
    - index() - View all flows
    - edit() - Edit flow for module
    - update() - Save configuration
    - statistics() - View approval statistics
    - reorder() - Reorder levels
    - toggleStatus() - Enable/disable flow
    - destroy() - Delete flow level

- ✅ **New Views**
  - `approval-flows/index.blade.php` - Dashboard konfigurasi
  - `approval-flows/edit.blade.php` - Editor approval flow
  - `approval-flows/statistics.blade.php` - Dashboard statistik

- ✅ **New Routes**
  - `/approval-flows` - Index
  - `/approval-flows/{module}/edit` - Edit
  - `/approval-flows/statistics` - Statistics
  - `/approval-flows/{module}/reorder` - Reorder (AJAX)

- ✅ **New Seeder**
  - `ApprovalFlowSeeder` - Default approval flows
    - Surat Permintaan: 3 levels (Kadiv → Manager → Staff OC)
    - Surat Pembelian: 2 levels (Manager → Staff OC)
    - Surat Jalan: 1 level (Manager - Optional, Disabled)

- ✅ **Documentation**
  - `APPROVAL_FLOW_GUIDE.md` - Comprehensive guide

#### Changed
- 🔄 **Refactored SuratPermintaanService**
  - Menggunakan `ApprovalService` untuk approval logic
  - Method `approve()` sekarang dinamis berdasarkan konfigurasi
  - Deprecated: `approveByKadiv()`, `approveByManager()` (backward compatibility)
  - New methods: `approve()`, `reject()`, `revise()`, `canUserApprove()`, `getApprovalProgress()`

- 🔄 **Updated Models**
  - `SuratPermintaan` - Add UUID auto-generation
  - `SuratPembelian` - Add UUID auto-generation
  - `SuratJalan` - Add UUID auto-generation

#### Technical
- Architecture: Service Layer Pattern for approval logic
- Database: UUID tracking for transactions
- Validation: Role uniqueness per level
- Security: Role-based approval authorization
- Performance: Indexed UUID columns

#### Breaking Changes
- ⚠️ Controllers using old approval methods should migrate to new `approve()` method
- ⚠️ Database migration required: Run `php artisan migrate`
- ⚠️ Seed required: Run `php artisan db:seed --class=ApprovalFlowSeeder`

---

## [1.0.0] - 2026-02-26

### Added
- ✅ Initial release
- ✅ Role Based Access Control (5 roles)
- ✅ Surat Permintaan module with multi-level approval
- ✅ Surat Jalan module with QR code
- ✅ Stock management system
- ✅ Activity log system
- ✅ Notification system
- ✅ Dashboard per role
- ✅ PDF generation for documents
- ✅ Complete database migrations
- ✅ Seeders for demo data
- ✅ Service layer architecture
- ✅ Form request validation
- ✅ Comprehensive documentation

### Features
- Multi-level approval workflow (Cabang → Kepala Divisi → Manager → Staff OC)
- Real-time stock tracking
- Low stock alerts
- Document printing (SP, Surat Jalan)
- QR code verification for Surat Jalan
- Activity logging for audit trail
- Bootstrap 5 responsive UI
- Role-based dashboard views

### Security
- CSRF protection
- Password hashing with Bcrypt
- SQL injection prevention (Eloquent ORM)
- XSS protection (Blade escaping)
- Soft delete for audit trail
- Role-based authorization

### Technical
- Laravel 11
- PHP 8.3
- MySQL 8.0
- Bootstrap 5
- DomPDF for PDF generation
- SimpleSoftware QR Code
- Clean architecture with Service Layer Pattern

---

## [Unreleased]

### Planned Features
- [ ] REST API with Sanctum authentication
- [ ] Mobile app (Flutter/React Native)
- [ ] WhatsApp notification integration
- [ ] Email notification
- [ ] Advanced reporting with charts
- [ ] Export to Excel
- [ ] Barcode scanning
- [ ] E-signature integration
- [ ] Real-time dashboard (WebSocket)
- [ ] Multi-warehouse support
- [ ] Approval delegation
- [ ] Bulk operations
- [ ] Advanced search and filters
- [ ] Document attachment upload
- [ ] Automated tests (PHPUnit, Pest)

### Known Issues
- None reported yet

---

## Version History

### Version Numbering
Format: MAJOR.MINOR.PATCH

- **MAJOR**: Breaking changes
- **MINOR**: New features, backward compatible
- **PATCH**: Bug fixes, backward compatible

### Support
- **Current version**: 1.0.0
- **Support period**: 12 months
- **Security updates**: 18 months

---

**For detailed changes, see commit history on Git repository.**

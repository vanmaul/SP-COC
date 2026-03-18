# OCMS Project Structure

```
ocms/
├── app/
│   ├── Console/                 # Artisan commands
│   ├── Exceptions/              # Exception handlers
│   ├── Helpers/                 # Helper classes
│   │   ├── DateHelper.php
│   │   ├── NumberHelper.php
│   │   ├── PdfHelper.php
│   │   └── helpers.php         # Global functions
│   ├── Http/
│   │   ├── Controllers/        # Controllers
│   │   │   ├── DashboardController.php
│   │   │   ├── SuratPermintaanController.php
│   │   │   ├── SuratJalanController.php
│   │   │   └── (other controllers...)
│   │   ├── Middleware/         # Middleware
│   │   │   └── RoleMiddleware.php
│   │   └── Requests/           # Form Requests
│   │       ├── SuratPermintaanRequest.php
│   │       └── SuratJalanRequest.php
│   ├── Models/                 # Eloquent Models
│   │   ├── Role.php
│   │   ├── User.php
│   │   ├── Divisi.php
│   │   ├── Cabang.php
│   │   ├── Barang.php
│   │   ├── SuratPermintaan.php
│   │   ├── SuratJalan.php
│   │   └── (other models...)
│   ├── Providers/              # Service Providers
│   │   └── AppServiceProvider.php
│   └── Services/               # Business Logic Layer
│       ├── ActivityLogService.php
│       ├── NotificationService.php
│       ├── StockService.php
│       ├── SuratPermintaanService.php
│       ├── SuratJalanService.php
│       └── SuratPembelianService.php
│
├── bootstrap/                   # Bootstrap files
│   └── app.php
│
├── config/                      # Configuration files
│   ├── app.php
│   ├── database.php
│   ├── ocms.php                # OCMS custom config
│   └── (other configs...)
│
├── database/
│   ├── factories/              # Model factories
│   │   ├── UserFactory.php
│   │   ├── RoleFactory.php
│   │   └── SuratPermintaanFactory.php
│   ├── migrations/             # Database migrations
│   │   ├── 2024_01_01_000000_create_roles_users_table.php
│   │   ├── 2024_01_01_000001_create_divisis_cabangs_table.php
│   │   ├── 2024_01_01_000002_create_kategoris_barangs_table.php
│   │   ├── 2024_01_01_000003_create_stock_logs_table.php
│   │   ├── 2024_01_01_000004_create_surat_permintaans_table.php
│   │   ├── 2024_01_01_000005_create_surat_jalans_table.php
│   │   ├── 2024_01_01_000006_create_surat_pembelians_table.php
│   │   └── 2024_01_01_000007_create_activity_logs_notifications_table.php
│   └── seeders/                # Database seeders
│       ├── DatabaseSeeder.php
│       ├── RoleSeeder.php
│       ├── DivisiSeeder.php
│       ├── CabangSeeder.php
│       ├── UserSeeder.php
│       ├── KategoriSeeder.php
│       ├── SatuanSeeder.php
│       └── BarangSeeder.php
│
├── public/                      # Public assets
│   ├── index.php
│   ├── css/
│   └── js/
│
├── resources/
│   ├── css/
│   │   └── app.css             # Main CSS
│   ├── js/
│   │   ├── app.js              # Main JS
│   │   └── bootstrap.js        # Bootstrap JS
│   └── views/                  # Blade templates
│       ├── layouts/
│       │   └── app.blade.php   # Main layout
│       ├── dashboard/
│       │   └── super-admin.blade.php
│       ├── surat-permintaan/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── show.blade.php
│       │   └── print.blade.php
│       └── (other views...)
│
├── routes/
│   ├── web.php                 # Web routes
│   ├── api.php                 # API routes (future)
│   └── console.php             # Console routes
│
├── storage/
│   ├── app/                    # Application files
│   ├── framework/              # Framework files
│   └── logs/                   # Log files
│
├── tests/
│   ├── Feature/                # Feature tests
│   │   ├── AuthTest.php
│   │   └── SuratPermintaanTest.php
│   ├── Unit/                   # Unit tests
│   │   └── UserTest.php
│   ├── CreatesApplication.php
│   └── TestCase.php
│
├── vendor/                      # Composer dependencies
│
├── .env.example                # Environment example
├── .gitignore                  # Git ignore
├── artisan                     # Artisan CLI
├── composer.json               # Composer config
├── package.json                # NPM config
├── phpunit.xml                 # PHPUnit config
├── vite.config.js              # Vite config
├── Makefile                    # Make commands
│
└── Documentation/
    ├── README.md               # Main documentation
    ├── INSTALLATION.md         # Installation guide
    ├── WORKFLOW.md             # Workflow documentation
    ├── API.md                  # API documentation
    ├── CHANGELOG.md            # Change log
    ├── CONTRIBUTING.md         # Contribution guide
    ├── SECURITY.md             # Security policy
    ├── QUICKSTART.md           # Quick start guide
    └── LICENSE                 # License file
```

## 📁 Directory Descriptions

### `/app`
Core application code including models, controllers, services, and helpers.

### `/config`
All configuration files. Custom config in `ocms.php`.

### `/database`
Database-related files: migrations, seeders, and factories.

### `/resources`
Frontend resources: views (Blade), CSS, and JavaScript.

### `/routes`
Application routes definition (web, API, console).

### `/tests`
Automated tests (PHPUnit).

### `/public`
Publicly accessible files (entry point, compiled assets).

### `/storage`
Application storage (uploads, logs, cache, sessions).

## 🏗️ Architecture Pattern

```
Request → Routes → Middleware → Controller → Service → Model → Database
                                    ↓
                                Response
```

### Layers:
1. **Routes**: Define endpoints
2. **Middleware**: Authentication, authorization
3. **Controllers**: Handle HTTP requests
4. **Form Requests**: Validate input
5. **Services**: Business logic
6. **Models**: Data access
7. **Database**: Data storage

## 📦 Key Components

### Service Layer
Handles complex business logic:
- SuratPermintaanService
- SuratJalanService
- StockService
- NotificationService
- ActivityLogService

### Helpers
Utility functions:
- DateHelper: Date formatting
- NumberHelper: Number/currency formatting
- PdfHelper: PDF generation
- Global helpers: Shortcuts

### Middleware
- RoleMiddleware: Role-based access control

### Form Requests
- Input validation
- Authorization logic

## 🔄 Data Flow

```
User Action
    ↓
Route (web.php)
    ↓
Middleware (auth, role)
    ↓
Controller
    ↓
Form Request (validation)
    ↓
Service (business logic)
    ↓
Model (database)
    ↓
View (Blade template)
    ↓
Response to User
```

## 🎨 View Structure

```
layouts/
    app.blade.php           # Master layout
        ↓
    @yield('content')
        ↓
    dashboard/              # Dashboard views
    surat-permintaan/       # SP module views
    surat-jalan/            # SJ module views
    ...
```

## 📊 Database Schema

See [WORKFLOW.md](WORKFLOW.md) for detailed schema and relationships.

---

**Total Files:** 80+  
**Lines of Code:** ~15,000+  
**Last Updated:** 2026-02-26

# PANDUAN INSTALASI LENGKAP - OCMS

## PERSIAPAN ENVIRONMENT

### 1. Install Laragon
Download dan install Laragon dari: https://laragon.org/download/

Pastikan Laragon memiliki:
- PHP 8.3
- MySQL 8.0
- Apache/Nginx
- Composer

### 2. Konfigurasi PHP

Buka `php.ini` (via Laragon menu) dan pastikan extension ini aktif:

```ini
extension=pdo_mysql
extension=mbstring
extension=openssl
extension=zip
extension=fileinfo
extension=gd
extension=dom
extension=xml
```

## LANGKAH INSTALASI

### STEP 1: Clone Project

```powershell
# Masuk ke folder Laragon
cd C:\laragon\www

# Copy project ke folder ini
# Atau clone dari repository
git clone [repository-url] ocms
cd ocms
```

### STEP 2: Install Dependencies

```powershell
# Install Composer packages
composer install

# Install Node modules (jika ada)
npm install
```

### STEP 3: Setup Environment

```powershell
# Copy .env.example
copy .env.example .env

# Generate application key
php artisan key:generate
```

Edit `.env`:

```env
APP_NAME="OCMS"
APP_ENV=local
APP_DEBUG=true
APP_TIMEZONE=Asia/Jakarta
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ocms_db
DB_USERNAME=root
DB_PASSWORD=
```

### STEP 4: Create Database

Buka MySQL via Laragon atau HeidiSQL:

```sql
CREATE DATABASE ocms_db 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;
```

### STEP 5: Run Migrations & Seeders

```powershell
# Jalankan migrasi database
php artisan migrate

# Jalankan seeder (data sample)
php artisan db:seed

# Atau sekaligus (fresh install):
php artisan migrate:fresh --seed
```

### STEP 6: Install Additional Packages

```powershell
# PDF Generator
composer require barryvdh/laravel-dompdf

# QR Code
composer require simplesoftwareio/simple-qrcode

# Excel Export
composer require maatwebsite/excel

# Publish config
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```

### STEP 7: Storage Setup

```powershell
# Create symbolic link
php artisan storage:link

# Set permissions (jika perlu)
# Di Windows biasanya tidak perlu
```

### STEP 8: Register Middleware

Edit `bootstrap/app.php`, tambahkan:

```php
use App\Http\Middleware\RoleMiddleware;

->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'role' => RoleMiddleware::class,
    ]);
})
```

### STEP 9: Run Application

**Opsi 1: Artisan Serve**
```powershell
php artisan serve
# Akses: http://localhost:8000
```

**Opsi 2: Laragon Virtual Host**
```powershell
# Menu Laragon > Apache > Add Virtual Host
# Hostname: ocms.test
# Root: C:\laragon\www\ocms\public

# Akses: http://ocms.test
```

## VERIFIKASI INSTALASI

### 1. Test Login

Buka browser dan akses aplikasi:
```
http://localhost:8000
atau
http://ocms.test
```

Login dengan user default:
- Username: `superadmin`
- Password: `password`

### 2. Test Database

```powershell
php artisan tinker

# Test query
>>> App\Models\User::count();
=> 5

>>> App\Models\Barang::count();
=> 7
```

### 3. Test Services

```powershell
php artisan tinker

>>> $service = app(App\Services\StockService::class);
>>> $lowStock = $service->getLowStockItems();
>>> $lowStock->count();
```

## KONFIGURASI TAMBAHAN

### 1. Email Configuration

Edit `.env` untuk email notification:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@ocms.com
MAIL_FROM_NAME="${APP_NAME}"
```

### 2. Queue Configuration

Untuk production, gunakan queue untuk notifikasi:

```env
QUEUE_CONNECTION=database
```

```powershell
# Run queue worker
php artisan queue:work
```

### 3. Cache Configuration

```powershell
# Cache config
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache
```

### 4. Optimize Autoloader

```powershell
composer dump-autoload -o
php artisan optimize
```

## DATA SEEDER

Setelah `php artisan db:seed`, data berikut akan tersedia:

### Users:
- superadmin / password
- manager / password
- kadiv_jakarta / password
- staffoc / password
- cabang_jktpusat / password

### Master Data:
- 3 Divisi (Jakarta, Surabaya, Bandung)
- 4 Cabang
- 5 Kategori Barang
- 7 Satuan
- 7 Barang Sample

### Roles:
- Super Admin
- Manager
- Kepala Divisi
- Staff OC
- Cabang

## TROUBLESHOOTING

### Error: Composer install gagal

```powershell
# Update composer
composer self-update

# Clear cache
composer clear-cache

# Install ulang
composer install --no-cache
```

### Error: Migration failed

```powershell
# Drop database dan buat ulang
DROP DATABASE ocms_db;
CREATE DATABASE ocms_db;

# Migrate ulang
php artisan migrate:fresh --seed
```

### Error: Class not found

```powershell
# Regenerate autoload
composer dump-autoload

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Error: Permission denied (Storage)

```powershell
# Di Windows, check folder permissions
# Klik kanan folder storage > Properties > Security
# Pastikan user memiliki full control
```

### Error: SQLSTATE Connection refused

```powershell
# Start MySQL via Laragon
# Menu Laragon > MySQL > Start

# Test koneksi
php artisan tinker
>>> DB::connection()->getPdo();
```

### Error: 404 Not Found

```powershell
# Pastikan .htaccess ada di folder public
# Restart Apache
# Clear route cache
php artisan route:clear
```

## TESTING

```powershell
# Run all tests
php artisan test

# Run dengan coverage
php artisan test --coverage

# Run specific test file
php artisan test tests/Feature/SuratPermintaanTest.php
```

## BACKUP & RESTORE

### Backup Database

```powershell
# Via Laragon menu > MySQL > Export Database
# Atau via command:
mysqldump -u root ocms_db > backup.sql
```

### Restore Database

```powershell
mysql -u root ocms_db < backup.sql
```

## DEPLOYMENT KE PRODUCTION

### 1. Server Requirements
- PHP 8.3+
- MySQL 8.0+
- Composer
- Apache/Nginx dengan mod_rewrite
- SSL Certificate

### 2. Deployment Steps

```bash
# 1. Clone project
git clone [repo] /var/www/ocms
cd /var/www/ocms

# 2. Install dependencies
composer install --optimize-autoloader --no-dev

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Set permissions
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# 5. Run migrations
php artisan migrate --force

# 6. Optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# 7. Setup supervisor untuk queue
php artisan queue:work --daemon
```

### 3. Nginx Configuration

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/ocms/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

## MAINTENANCE MODE

```powershell
# Enable maintenance
php artisan down

# Enable with secret
php artisan down --secret="secret-token"
# Akses: yourdomain.com/secret-token

# Disable maintenance
php artisan up
```

## MONITORING

### Check Log Files

```powershell
# Laravel log
tail -f storage/logs/laravel.log

# Apache/Nginx log
# Sesuaikan dengan lokasi log server
```

### Database Health Check

```powershell
php artisan tinker
>>> DB::connection()->getDatabaseName();
>>> DB::connection()->getPdo()->getAttribute(PDO::ATTR_SERVER_VERSION);
```

---

**📞 SUPPORT**
Jika mengalami kendala, hubungi tim support atau buka issue di repository.

**✅ CHECKLIST SETELAH INSTALASI**
- [ ] Database terkoneksi
- [ ] Migration berhasil
- [ ] Seeder berjalan
- [ ] Login berhasil
- [ ] Dashboard muncul
- [ ] Create SP berhasil
- [ ] Approval workflow berjalan
- [ ] Print PDF berhasil
- [ ] QR Code tergenerate
- [ ] Notifikasi berfungsi

Selamat! OCMS siap digunakan! 🎉

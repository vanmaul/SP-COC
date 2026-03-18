# OCMS - Operational Commercial Management System

## 🚀 Quick Start Guide

### Prerequisites
- Laragon (with PHP 8.3 & MySQL 8.0)
- Composer
- Node.js & NPM

### Installation Steps

1. **Clone or Extract Project**
   ```bash
   # Extract ke folder: C:\laragon\www\ocms
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment Setup**
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

4. **Configure Database**
   Edit `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ocms
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Create Database**
   - Buka phpMyAdmin: http://localhost/phpmyadmin
   - Buat database baru: `ocms`

6. **Run Migrations & Seeders**
   ```bash
   php artisan migrate:fresh --seed
   ```

7. **Build Assets**
   ```bash
   npm run build
   ```

8. **Start Server**
   ```bash
   php artisan serve
   ```

9. **Access Application**
   - URL: http://localhost:8000
   - Login dengan kredensial di README.md

### Troubleshooting

**Error: Class not found**
```bash
composer dump-autoload
```

**Error: Permission denied (storage)**
```bash
chmod -R 775 storage bootstrap/cache
```

**Error: Mix manifest not found**
```bash
npm run build
```

**Database connection error**
- Pastikan MySQL running di Laragon
- Check kredensial di .env
- Pastikan database 'ocms' sudah dibuat

### Development Commands

```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Run tests
php artisan test

# Generate IDE helper (optional)
composer require --dev barryvdh/laravel-ide-helper
php artisan ide-helper:generate
php artisan ide-helper:models
```

### Production Deployment

1. Set environment:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   ```

2. Optimize:
   ```bash
   composer install --optimize-autoloader --no-dev
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   npm run build
   ```

3. Set permissions:
   ```bash
   chmod -R 755 storage bootstrap/cache
   ```

4. Setup cron job (optional):
   ```bash
   * * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
   ```

---

**Need Help?** Baca dokumentasi lengkap di:
- [README.md](README.md) - Overview & Features
- [INSTALLATION.md](INSTALLATION.md) - Detailed Installation
- [WORKFLOW.md](WORKFLOW.md) - Business Process
- [API.md](API.md) - API Documentation

**Version:** 1.0.0  
**Last Updated:** 2026-02-26

# Installation & Setup Guide

## Complete Step-by-Step Installation

### Step 1: Prerequisites

Ensure you have the following installed on your Windows system:

- **PHP 8.1 or higher** - Download from [php.net](https://www.php.net/downloads)
- **MySQL/MariaDB** - Download from [mysql.com](https://www.mysql.com/downloads/) or [mariadb.org](https://mariadb.org/download/)
- **Composer** - Download from [getcomposer.org](https://getcomposer.org/)
- **Git** (optional) - Download from [git-scm.com](https://git-scm.com/)

### Step 2: Install PHP Extensions

Open Command Prompt and verify PHP extensions:

```bash
php -m
```

Required extensions:
- php-mysql
- php-json
- php-mbstring
- php-curl
- php-tokenizer
- php-xml

In PHP `php.ini`, uncomment:
```
extension=mysql
extension=json
extension=mbstring
extension=curl
extension=tokenizer
extension=xml
```

### Step 3: Clone or Create Project

Navigate to your project directory:

```bash
cd c:\physio-fit
```

### Step 4: Install Laravel via Composer

```bash
composer install
```

If you don't have a Laravel project yet, create one:

```bash
composer create-project laravel/laravel c:\physio-fit
```

### Step 5: Copy Environment File

```bash
copy .env.example .env
```

Or manually create `.env` file with these settings:

```bash
APP_NAME="Physio Fit"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=physio_fit
DB_USERNAME=root
DB_PASSWORD=

CACHE_DRIVER=file
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
```

### Step 6: Generate Application Key

```bash
php artisan key:generate
```

### Step 7: Create Database

Open MySQL/MariaDB client and create database:

```sql
CREATE DATABASE physio_fit;
```

Or using command line:

```bash
mysql -u root -p -e "CREATE DATABASE physio_fit;"
```

### Step 8: Run Migrations

```bash
php artisan migrate
```

### Step 9: Seed Database

Run all seeders to populate roles, users, and wards:

```bash
php artisan db:seed
```

Or specific seeder:

```bash
php artisan db:seed --class=RoleSeeder
php artisan db:seed --class=UserSeeder
php artisan db:seed --class=WardSeeder
```

### Step 10: Create Storage Link

```bash
php artisan storage:link
```

This creates symbolic link for patient profile pictures.

### Step 11: Start Development Server

```bash
php artisan serve
```

Application will run at: **http://localhost:8000**

### Step 12: Access Application

Open browser and navigate to: `http://localhost:8000`

## Default Test Accounts

After seeding, use these credentials:

### Super Admin
- **Email**: superadmin@physiofit.com
- **Password**: password123
- **Access**: Everything

### Admin
- **Email**: admin@physiofit.com
- **Password**: password123
- **Access**: User management, Ward setup, All reports

### Care Staff
- **Email**: care@physiofit.com
- **Password**: password123
- **Access**: Patient registration and management

### Cashier
- **Email**: cashier@physiofit.com
- **Password**: password123
- **Access**: Payment processing and wallet management

### Account
- **Email**: account@physiofit.com
- **Password**: password123
- **Access**: Financial reports and accounting

## Directory Structure Setup

Create the following directories if they don't exist:

```
physio-fit/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   │   └── Policies/
│   └── Models/
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
├── resources/
│   ├── views/
│   │   ├── auth/
│   │   ├── care/
│   │   ├── cashier/
│   │   ├── account/
│   │   ├── users/
│   │   ├── wards/
│   │   └── layouts/
│   └── css/
├── routes/
├── storage/
│   └── app/
│       └── public/
└── config/
```

## Post-Installation Configuration

### 1. Update .env for your environment

```bash
APP_NAME=PhysioFit
APP_ENV=production (for live) or local (for dev)
DB_HOST=your_host
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 2. Clear caches

```bash
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear
```

### 3. Optimize for production

```bash
php artisan optimize
php artisan route:cache
php artisan config:cache
```

## Adding New Users

### Via Command Line

```bash
php artisan tinker
```

Then in Tinker:

```php
$user = new \App\Models\User();
$user->name = 'New User';
$user->email = 'newuser@example.com';
$user->password = \Illuminate\Support\Facades\Hash::make('password');
$user->phone_number = '555-1234';
$user->role_id = 1; // 1=super_admin, 2=admin, 3=care, 4=cashier, 5=account
$user->is_active = true;
$user->save();
```

### Via Application UI

As Super Admin or Admin:
1. Go to Users menu
2. Click "Create New User"
3. Fill form with user details
4. Select appropriate role
5. Set password
6. Click "Create"

## Troubleshooting

### Issue: "SQLSTATE[HY000]: General error"

**Solution**: 
- Clear cache: `php artisan cache:clear`
- Rebuild autoloader: `composer dump-autoload`

### Issue: "Class not found" errors

**Solution**:
```bash
composer dump-autoload
php artisan optimize:clear
```

### Issue: "Access denied for user 'root'@'localhost'"

**Solution**:
- Update DB_USERNAME and DB_PASSWORD in .env
- Ensure MySQL/MariaDB is running
- Create the database user with proper permissions

### Issue: 404 errors on routes

**Solution**:
```bash
php artisan route:clear
php artisan cache:clear
```

### Issue: Storage link not working

**Solution**:
```bash
# Remove existing symlink
rmdir public\storage

# Create new symlink
php artisan storage:link
```

### Issue: Permission denied errors

**Solution** (Windows):
- Run Command Prompt as Administrator
- Or adjust folder permissions via Properties

## Performance Optimization

### Enable Query Caching

In `.env`:
```
CACHE_DRIVER=redis
```

### Enable Route Caching

```bash
php artisan route:cache
```

### Enable Config Caching

```bash
php artisan config:cache
```

### Monitor Logs

Check for errors:
```bash
tail -f storage/logs/laravel.log
```

## Backup & Maintenance

### Database Backup

```bash
mysqldump -u root -p physio_fit > backup_physio_fit.sql
```

### Application Backup

```bash
# Backup entire application
xcopy c:\physio-fit c:\physio-fit-backup /E /I
```

### Restore from Backup

```bash
mysql -u root -p physio_fit < backup_physio_fit.sql
```

## Deployment to Production

### 1. Update Environment Variables

```bash
APP_ENV=production
APP_DEBUG=false
DB_HOST=production_host
DB_USERNAME=prod_user
DB_PASSWORD=strong_password
```

### 2. Run Production Mode

```bash
php artisan optimize
php artisan route:cache
php artisan config:cache
```

### 3. Set Proper Permissions

```bash
# For Linux/Unix
chmod -R 755 c:\physio-fit
chmod -R 777 c:\physio-fit\storage
chmod -R 777 c:\physio-fit\bootstrap\cache
```

### 4. Configure Web Server

Use Apache or Nginx with appropriate DocumentRoot pointing to `/public` directory.

## Additional Resources

- [Laravel Documentation](https://laravel.com/docs)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [Composer Documentation](https://getcomposer.org/doc/)

## Support

For technical issues or questions, contact your system administrator.

---

Last Updated: March 27, 2026

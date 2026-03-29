# Quick Start Guide

## 🚀 Get Started in 5 Minutes

### Step 1: Install Dependencies
```bash
cd c:\physio-fit
composer install
```

### Step 2: Setup Environment
```bash
copy .env.example .env
php artisan key:generate
```

### Step 3: Configure Database
Edit `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=physio_fit
DB_USERNAME=root
DB_PASSWORD=
```

Create database:
```bash
mysql -u root -e "CREATE DATABASE physio_fit;"
```

### Step 4: Run Migrations & Seeders
```bash
php artisan migrate --seed
```

### Step 5: Start Server
```bash
php artisan serve
```

**Access**: http://localhost:8000

---

## 👤 Login with Test Accounts

### Super Admin (Full Access)
```
Email: superadmin@physiofit.com
Password: password123
```

### Admin
```
Email: admin@physiofit.com
Password: password123
```

### Care Staff (Patient Management)
```
Email: care@physiofit.com
Password: password123
```

### Cashier (Payment Processing)
```
Email: cashier@physiofit.com
Password: password123
```

### Account (Financial Reports)
```
Email: account@physiofit.com
Password: password123
```

---

## 📋 What's Included

### Database
- ✅ 10 Migration files
- ✅ Role, User, Patient, Ward, Admission, Payment, Journal, Expense tables
- ✅ 4 Seeder files with test data

### Backend
- ✅ 10 Models with relationships
- ✅ 9 Controllers with full functionality
- ✅ 2 Middleware for security
- ✅ 1 Policy for authorization
- ✅ 50+ Routes

### Features
- ✅ User Management (Create, Edit, Delete, Deactivate)
- ✅ Patient Registration & Management
- ✅ Ward Setup with Charges & Discounts
- ✅ Payment Processing (Cash & Bank)
- ✅ Financial Accounting (Journal, Expenses)
- ✅ Comprehensive Reports
- ✅ Audit Trail Logging
- ✅ Role-Based Access Control

### Documentation
- ✅ README.md - Project overview
- ✅ INSTALLATION.md - Detailed setup
- ✅ API_DOCUMENTATION.md - API reference
- ✅ FEATURE_GUIDE.md - Complete feature walkthrough
- ✅ PROJECT_SUMMARY.md - Full implementation details

---

## 🎯 Key Features By Role

### Super Admin
- Create/delete users and assign roles
- Setup wards with charges and discounts
- View audit trail of all activities
- Access all system features

### Admin
- Manage users (except super admin)
- Manage wards
- View audit trails
- Access all reports

### Care Staff
- Register new patients
- Update patient information
- View admission history
- Generate patient reports

### Cashier
- Process payments (cash & bank)
- Manage patient wallets
- View payment reports
- Track patients owing money

### Account
- Post journal entries
- Record expenses
- Generate balance sheet
- Generate P&L, cash flow, trial balance reports

---

## 📁 File Structure

```
c:\physio-fit\
├── app\
│   ├── Models\
│   ├── Http\Controllers\
│   ├── Http\Middleware\
│   └── Policies\
├── database\
│   ├── migrations\
│   └── seeders\
├── config\
├── routes\
│   └── web.php
├── README.md
├── INSTALLATION.md
├── API_DOCUMENTATION.md
├── FEATURE_GUIDE.md
├── PROJECT_SUMMARY.md
└── composer.json
```

---

## 🔧 Common Commands

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
```

### Fresh Installation
```bash
php artisan migrate:fresh --seed
```

### Create New User (via Tinker)
```bash
php artisan tinker
>>> $user = new \App\Models\User();
>>> $user->name = 'John Doe';
>>> $user->email = 'john@example.com';
>>> $user->password = Hash::make('password');
>>> $user->role_id = 3;
>>> $user->save();
```

### View Logs
```bash
tail -f storage/logs/laravel.log
```

---

## 📊 Database Schema Overview

| Table | Purpose |
|-------|---------|
| users | User accounts with roles |
| roles | 5 user roles |
| patients | Patient information |
| patient_wallets | Cash & bank balances |
| wards | Department setup |
| admissions | Patient admissions |
| payments | Payment transactions |
| journal_entries | Accounting entries |
| expenses | Expense tracking |
| audit_trails | Activity logging |

---

## 🔐 Security Features

- ✅ Role-based access control
- ✅ User status management (active/inactive)
- ✅ Password hashing (bcrypt)
- ✅ Complete audit trail
- ✅ IP address tracking
- ✅ Session management

---

## ⚠️ Troubleshooting

### Issue: "Class not found"
```bash
composer dump-autoload
```

### Issue: Migration fails
- Ensure database exists
- Check MySQL is running
- Verify .env credentials

### Issue: Cannot login
- Verify user is active
- Check database was seeded
- Ensure .env APP_KEY is set

### Issue: 404 on routes
```bash
php artisan route:clear
```

---

## 📚 Learn More

- **API Reference**: See `API_DOCUMENTATION.md`
- **Complete Features**: See `FEATURE_GUIDE.md`
- **Installation Help**: See `INSTALLATION.md`
- **Project Details**: See `PROJECT_SUMMARY.md`

---

## 💡 Next Steps

1. ✅ Install and run the system
2. ✅ Test login with provided credentials
3. ✅ Explore each role's features
4. ✅ Create sample data
5. ✅ Generate reports
6. ✅ Review audit trail
7. ✅ Create view templates (Blade files)
8. ✅ Add CSS styling
9. ✅ Deploy to production

---

## 📧 Support

For detailed documentation, see the included markdown files.

---

**Version**: 1.0.0  
**Last Updated**: March 27, 2026  
**Status**: Ready for testing

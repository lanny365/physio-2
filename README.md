# Physiotherapy Organization Management System

A comprehensive Laravel-based management system for physiotherapy organizations with role-based access control, patient management, financial tracking, and comprehensive reporting.

## Features

### 1. **User Management with Role-Based Access Control**
- **Super Admin**: Full system access - create/delete users, manage roles, access setup features, view audit trails
- **Admin**: System administration without super admin privileges
- **Care Staff**: Patient registration and management
- **Cashier**: Payment processing and wallet management  
- **Account**: Financial reporting and accounting operations

### 2. **Patient Management (Care Staff)**
- Register new patients with complete details
- Track patient information: name, age, sex, address, phone, email
- Store diagnosis and next of kin information
- Upload patient profile pictures
- View patient admission history
- Generate patient reports by date opened

### 3. **Ward Setup (Super Admin/Admin)**
- Create and manage wards/departments
- Set inward and outward charges per ward
- Configure discount rates for specific wards
- Track ward capacity and available beds
- Monitor ward occupancy in real-time

### 4. **Payment Processing (Cashier)**
- Process cash and bank transfer payments
- Create patient wallet accounts (split between cash and bank balance)
- Generate payment receipts
- Track payment history by date and type
- View occupied wards and current admissions
- Monitor patients owing money
- Generate reports on discounted wards

### 5. **Financial Management (Account Staff)**
- Post journal entries with debit/credit tracking
- Record and track expenses by category
- Generate comprehensive financial reports:
  - Balance Sheet
  - Trial Balance
  - Profit & Loss statement
  - Cash Flow analysis
- Monitor cash transactions isolated from bank transfers
- View all financial transactions with user audit trail

### 6. **Audit Trail System**
- Log all user actions with timestamps and IP addresses
- Track create, update, delete, view operations
- Filter audit trails by user and date range
- Monitor all system activities for compliance

## Project Structure

```
physio-fit/
├── app/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Role.php
│   │   ├── Patient.php
│   │   ├── PatientWallet.php
│   │   ├── Ward.php
│   │   ├── Admission.php
│   │   ├── Payment.php
│   │   ├── AuditTrail.php
│   │   ├── JournalEntry.php
│   │   └── Expense.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── UserManagementController.php
│   │   │   ├── WardManagementController.php
│   │   │   ├── CareStaffController.php
│   │   │   ├── CashierController.php
│   │   │   └── AccountController.php
│   │   ├── Middleware/
│   │   │   ├── CheckRole.php
│   │   │   └── CheckActive.php
│   │   └── Policies/
│   │       └── UserPolicy.php
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000001_create_users_table.php
│   │   ├── 2024_01_01_000002_create_roles_table.php
│   │   ├── 2024_01_01_000003_create_audit_trails_table.php
│   │   ├── 2024_01_01_000004_create_patients_table.php
│   │   ├── 2024_01_01_000005_create_wards_table.php
│   │   ├── 2024_01_01_000006_create_patient_wallets_table.php
│   │   ├── 2024_01_01_000007_create_payments_table.php
│   │   ├── 2024_01_01_000008_create_admissions_table.php
│   │   ├── 2024_01_01_000009_create_journal_entries_table.php
│   │   └── 2024_01_01_000010_create_expenses_table.php
│   └── seeders/
│       ├── RoleSeeder.php
│       ├── UserSeeder.php
│       ├── WardSeeder.php
│       └── DatabaseSeeder.php
├── routes/
│   └── web.php
└── composer.json
```

## Installation

### Prerequisites
- PHP 8.1+
- MySQL/MariaDB
- Composer

### Steps

1. **Clone or navigate to the project**
   ```bash
   cd c:\physio-fit
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Create .env file**
   ```bash
   cp .env.example .env
   ```

4. **Configure database**
   Edit `.env` file:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=physio_fit
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Generate application key**
   ```bash
   php artisan key:generate
   ```

6. **Run migrations and seeders**
   ```bash
   php artisan migrate --seed
   ```

7. **Start development server**
   ```bash
   php artisan serve
   ```

8. **Access the application**
   Navigate to `http://localhost:8000`

## Default Credentials (After Seeding)

| Role | Email | Password |
|------|-------|----------|
| Super Admin | superadmin@physiofit.com | password123 |
| Admin | admin@physiofit.com | password123 |
| Care Staff | care@physiofit.com | password123 |
| Cashier | cashier@physiofit.com | password123 |
| Account | account@physiofit.com | password123 |

## User Roles & Permissions

### Super Admin
✅ Create and assign roles to users  
✅ Deactivate and delete users  
✅ Set up wards with charges and discounts  
✅ View audit trail of all users  
✅ Access all system features  

### Admin
✅ Create and manage users (except super admin)  
✅ Deactivate/activate users  
✅ Manage wards  
✅ View audit trails  
✅ Access all staff features  

### Care Staff
✅ Register and manage patients  
✅ Update patient information  
✅ View patient admission history  
✅ Generate patient reports  

### Cashier
✅ Process payments (cash & bank)  
✅ Manage patient wallets  
✅ Generate payment reports  
✅ View occupied wards  
✅ Monitor patients owing money  

### Account
✅ Post journal entries  
✅ Record expenses  
✅ Generate balance sheet  
✅ Generate trial balance  
✅ Generate P&L reports  
✅ View cash flow  

## Database Schema

### Users Table
- Stores user information with role assignment
- Tracks active/inactive status
- Records last login timestamp

### Roles Table
- Defines 5 user roles
- Associates permissions with roles

### Patients Table
- Complete patient demographics
- Diagnosis and next of kin information
- Profile picture storage

### Patient Wallets Table
- Cash balance (for cash payments)
- Bank balance (for bank transfers)

### Wards Table
- Ward configuration
- Inward and outward rates
- Discount rates applied

### Payments Table
- Payment records with type (cash/bank)
- Links cashier to transaction
- Payment status tracking

### Admissions Table
- Patient admission records
- Admission type (inward/outward)
- Automatic charge calculation with discounts

### Journal Entries Table
- Accounting journal with debit/credit
- Account type classification
- Posted status tracking

### Expenses Table
- Expense tracking by category
- Payment method recording
- Posted status management

### Audit Trails Table
- Complete action logging
- User identification
- IP address and user agent tracking
- Change tracking for updates

## API Response Examples

### Login
```json
POST /login
{
  "email": "superadmin@physiofit.com",
  "password": "password123"
}
```

### Create Patient
```json
POST /care/patients
{
  "patient_name": "John Doe",
  "age": 45,
  "sex": "M",
  "address": "123 Main Street",
  "phone_number": "555-1234",
  "diagnosis": "Back pain",
  "next_of_kin_name": "Jane Doe",
  "next_of_kin_phone": "555-5678"
}
```

### Process Payment
```json
POST /cashier/make-payment
{
  "patient_id": 1,
  "amount": 5000,
  "payment_type": "cash",
  "payment_reference": "PAY-001"
}
```

### Post Journal Entry
```json
POST /account/journal
{
  "entry_date": "2024-03-27",
  "reference": "JE-001",
  "description": "Patient payment received",
  "debit": 5000,
  "credit": 0,
  "account_type": "asset"
}
```

## Key Features Implementation

### Audit Trail
Every critical action is logged including:
- User who performed the action
- Timestamp with date and time
- Type of action (create, update, delete, view)
- IP address for security tracking
- Changes made for updates

### Patient Owing Calculation
Automatically calculates patient balances:
- Total charges from admissions
- Apply ward discounts if applicable
- Sum all payments received
- Show amount owed

### Wallet Management
Separates cash and bank transactions:
- Cash payments → cash_balance
- Bank transfers → bank_balance
- Total wallet balance calculation

### Discount Application
Applies discounts at admission level:
- Configured per ward
- Applied to both inward and outward rates
- Automatically calculated on charge computation

## Customization

### Adding New Expense Categories
Edit the expense form in your view and add categories to the `category` field.

### Modifying Role Permissions
Update the Policies in `app/Policies/` to define role-specific permissions.

### Changing Ward Pricing
Edit the ward through the admin interface to update inward/outward charges and discount rates.

## Security Features

1. **Role-Based Access Control (RBAC)**
   - Middleware enforces role requirements
   - Policies authorize specific actions

2. **Audit Trail**
   - All actions logged for compliance
   - Date/time stamping for accountability

3. **User Status**
   - Deactivated users cannot login
   - Active status checked on each request

4. **Password Security**
   - Passwords hashed with bcrypt
   - Confirmed on creation

## Support & Troubleshooting

### Common Issues

**Issue**: Migrations fail
- Ensure database is created
- Check database credentials in .env

**Issue**: Cannot login
- Verify user is active (`is_active` = true)
- Check database was seeded

**Issue**: Missing models or controllers
- Run `composer dump-autoload`
- Clear configuration cache: `php artisan config:clear`

## Future Enhancements

- SMS/Email notifications for payments
- Invoice generation
- Staff scheduling system
- Patient appointment scheduling
- Medical records storage
- Insurance integration
- Mobile app for staff

## License

This project is proprietary to the Physiotherapy Organization.

## Support

For technical support or feature requests, contact the development team.

---

**Last Updated**: March 27, 2026

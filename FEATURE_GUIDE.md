# Complete Feature Guide

## Overview
This document provides a comprehensive guide to all features of the Physiotherapy Organization Management System.

---

## 1. SUPER ADMIN FEATURES

### 1.1 User Management
**Path**: `Menu → Users Management`

#### Create User
- Navigate to Users → Create New User
- Fill in user details:
  - Name
  - Email (unique)
  - Phone Number
  - Address
  - Role (Select from dropdown)
  - Password (system will generate or accept custom)
- Click "Create User"
- User can now login with provided credentials

#### View All Users
- Navigate to Users → List
- View all active and inactive users
- See user details including:
  - Name
  - Email
  - Role
  - Active Status
  - Last Login

#### Edit User
- Click on user in list or "Edit" button
- Modify user details
- Change assigned role
- Update contact information
- Click "Save Changes"

#### Deactivate User
- Click on user
- Click "Deactivate" button
- User cannot login until reactivated
- Account remains in system (not deleted)

#### Delete User
- Click on user
- Click "Delete" button
- Confirm deletion
- User is permanently removed (hard delete)
- All user records remain for audit purposes

### 1.2 Role Assignment
- Each user must have one role assigned
- Roles determine what data user can access
- Cannot change role of Super Admin (except to another Super Admin)
- Can have multiple users with same role

### 1.3 Ward Setup
**Path**: `Menu → Wards → Setup`

#### Create Ward
- Navigate to Wards → Create New Ward
- Enter Ward Details:
  - Ward Name (e.g., "General Ward", "ICU Ward")
  - Description
  - Bed Capacity (number of beds)
  - Inward Charge (daily rate for admitted patients)
  - Outward Charge (rate for outpatient visits)
  - Discount Rate (percentage discount if applicable)
- Click "Save Ward"

#### Configure Charges
- Inward Charge: Amount charged per day for inpatient stay
- Outward Charge: Amount charged for outpatient visit
- Discount Rate: Percentage (0-100) applied to charges
  - Example: 10% discount on inward charge of 5000 = 4500 charged

#### View Ward Capacity
- In ward list, see:
  - Total capacity
  - Currently occupied beds
  - Available beds
  - Occupancy rate (%)

### 1.4 Audit Trail Review
**Path**: `Menu → Audit Trails`

#### View All Activity
- See all actions performed by all users
- Filter by:
  - User
  - Date Range
  - Action Type (Create, Update, Delete, View)
- Information available:
  - Who performed action
  - What was changed
  - When (Date & Time)
  - IP Address (for security tracking)
  - User Agent

#### Track User Activity
- Click on specific user
- See that user's complete activity history
- Export audit trail if needed

### 1.5 System Oversight
- Super Admin has visibility to all data
- Can view reports from other departments
- Receive alerts on critical operations
- Can access any feature in system

---

## 2. ADMIN FEATURES

### 2.1 User Management (Limited)
Same as Super Admin except:
- Cannot manage Super Admin accounts
- Cannot delete other admins
- Can manage: Care Staff, Cashiers, Account Officers

### 2.2 Ward Management
Same full access as Super Admin for:
- Create, Read, Update, Delete wards
- Configure charges and discounts
- View occupancy status

### 2.3 Access to All Reports
- Can view Care Staff reports
- Can view Cashier reports
- Can view Account reports
- Can generate custom date-range reports

### 2.4 Dashboard Overview
- View system-wide statistics
- Monitor all departments
- See transactions summary

---

## 3. CARE STAFF FEATURES

### 3.1 Patient Registration
**Path**: `Menu → Patients → Register New Patient`

#### Register Patient
- Enter Patient Information:
  - Full Name
  - Age
  - Sex (M/F/Other)
  - Address
  - Phone Number
  - Email
  - Birthday
  - Card Number (optional, for identification)
  
- Enter Medical Information:
  - Diagnosis
  
- Enter Next of Kin Information:
  - Next of Kin Name
  - Next of Kin Address
  - Next of Kin Phone
  - Next of Kin Email (optional)

#### Upload Profile Picture
- Upload patient photo (JPG, PNG, GIF)
- Used for patient identification
- Stored securely in system

#### System Auto-Actions
- Patient wallet automatically created
- Cash balance: $0
- Bank balance: $0
- Date Opened: Set to current date

### 3.2 Patient Management
**Path**: `Menu → Patients → View All`

#### View All Patients
- See list of all registered patients
- Search by name or phone number
- Filter by status (active/inactive)
- View patient summary

#### View Patient Details
- Click on patient name
- See complete patient profile:
  - Demographic information
  - Medical history
  - Admission history
  - Payment history
  - Current balance owed

#### Edit Patient Information
- Click "Edit" on patient profile
- Update any patient information
- Changes are logged in audit trail
- Cannot change date opened once registered

### 3.3 Patient Reports
**Path**: `Menu → Reports → Patient Report`

#### Generate Patient Report
- Filter by:
  - Date Opened (range)
  - Patient Name / ID
  - Active status

- Report includes:
  - Patient Name
  - Date Registered
  - Contact Information
  - Current Status

#### Export Reports
- Export to Excel
- Export to PDF
- Print report

---

## 4. CASHIER FEATURES

### 4.1 Payment Processing
**Path**: `Menu → Payments → Make Payment`

#### Process Payment
1. Select Patient from dropdown
2. Enter Payment Amount
3. Select Payment Type:
   - **Cash**: Added to patient's cash wallet
   - **Bank Transfer**: Added to bank wallet balance
4. Enter Payment Reference (optional)
5. Add Notes (optional)
6. Click "Process Payment"

#### Payment Confirmation
- System displays receipt showing:
  - Patient Name
  - Amount Received
  - Payment Type
  - Payment Reference
  - Date & Time
  - Current wallet balance

#### Payment Receipt
- Generate receipt for patient
- Print or email receipt
- Receipt logged in system

### 4.2 Patient Wallet Management
**Path**: `Menu → Wallets → Patient Wallet`

#### View Patient Wallet
- Select patient
- See wallet details:
  - Cash Balance: Money received as cash
  - Bank Balance: Money received via bank transfer
  - Total Balance: Cash + Bank
  - Payment History

#### Payment History
- See all payments received from patient
- Filter by date range
- See payment type for each transaction

### 4.3 Reporting

#### Payment Report
**Path**: `Menu → Reports → Payments`
- Filter by date range
- Filter by payment type (cash/bank)
- Filter by patient
- Totals shown:
  - Total payments received
  - Cash payments total
  - Bank transfers total

#### Occupied Wards Report
**Path**: `Menu → Reports → Occupied Wards`
- See all currently occupied wards
- View:
  - Patient name
  - Ward name
  - Admission date
  - Admission type (Inward/Outward)
  - Daily charge rate
  - Days admitted so far

#### Patients Owing Money
**Path**: `Menu → Reports → Patient Owing**
- List of patients with outstanding balances
- Shows:
  - Patient name
  - Total amount owed
  - Admissions number
  - Last admission date

#### Discounted Wards Report
**Path**: `Menu → Reports → Discounted Wards**
- View all admissions in discounted wards
- Shows discount applied
- View calculated charges with discounts

---

## 5. ACCOUNT OFFICER FEATURES

### 5.1 Journal Entry Management
**Path**: `Menu → Journal → Post Entry`

#### Post Journal Entry
- Entry Date: When transaction occurred
- Reference: Unique identifier (e.g., JE-001)
- Description: Transaction description
- Account Type:
  - Asset
  - Liability
  - Equity
  - Income
  - Expense
- Debit Amount: Amount to debit
- Credit Amount: Amount to credit
- Note: Either debit OR credit, not both

#### Journal Entry Rules
- Each entry must have debit = credit (balanced)
- Double-entry bookkeeping applied
- Posted entries cannot be modified
- All entries logged with user who posted

### 5.2 Expense Management
**Path**: `Menu → Expenses → Record Expense`

#### Record Expense
- Expense Name: What was purchased
- Description: Details of expense
- Amount: Expense amount
- Category:
  - Medical Supplies
  - Utilities & Maintenance
  - Staff Salaries
  - Transport
  - Equipment
  - Administration
  - Training
  - Other
- Expense Date: When expense occurred
- Payment Method:
  - Cash
  - Bank
  - Check
- Reference Number (optional)

#### Expense Tracking
- All expenses tracked by category
- Can be filtered by date and category
- Used in P&L calculations

### 5.3 Financial Reporting

#### Balance Sheet
**Path**: `Menu → Reports → Balance Sheet`
- As of specific date
- Shows:
  - **Assets**:
    - Cash balance
    - Bank balance
  - **Liabilities**:
    - Calculated from expenses
  - **Equity**:
    - Net position

#### Trial Balance
**Path**: `Menu → Reports → Trial Balance**
- Verify accounting accuracy
- Shows:
  - All transactions
  - Total Debits
  - Total Credits
  - Balanced status (must be equal)

#### Profit & Loss Report
**Path**: `Menu → Reports → Profit & Loss**
- Income Analysis:
  - All patient payments
  - Total income
- Expense Analysis:
  - Expenses by category
  - Total expenses
- Profit Calculation:
  - Income - Expenses = Net Profit/Loss

#### Cash Flow Report
**Path**: `Menu → Reports → Cash Flow**
- Cash Inflows:
  - All payments received
  - Daily breakdown optional
- Cash Outflows:
  - All expenses paid
  - Daily breakdown optional
- Net Cash Flow:
  - Inflows - Outflows
  - Shows positive or negative flow

### 5.4 Cash Management
**Path**: `Menu → Cash → View Cash Transactions`

#### View Cash Transactions
- See all cash payments received
- Filter by date
- Filter by patient
- Shows:
  - Payment amount
  - Cashier who received
  - Patient
  - Date/Time

#### Cash Reconciliation
- Total cash balance in system
- Compare with physical cash count
- Identify discrepancies

---

## 6. COMMON FEATURES ACROSS ALL ROLES

### 6.1 Dashboard
**Path**: `Home / Dashboard`

#### Dashboard Elements
Each role sees relevant information:
- Active patients/admissions
- Recent transactions
- Quick action buttons
- System alerts

### 6.2 Profile Management
**Path**: `Menu → My Profile`

#### Update Profile
- Update personal information
- Change password
- View account status
- Update contact details

### 6.3 Logout
**Path**: `Menu → Logout`

#### Secure Logout
- Ends user session
- Clears authentication tokens
- Returns to login page

### 6.4 Audit Trail Review
**Path**: `Menu → My Activity*

#### View Personal Activity
- See own actions
- See when changes were made
- IP address tracking

---

## 7. SYSTEM-WIDE FEATURES

### 7.1 Auto-Generated IDs
- Patient ID: Auto-incremented
- Admission ID: Auto-incremented
- Payment ID: Auto-incremented
- Journal Entry ID: Auto-incremented

### 7.2 Automatic Calculations
- **Admission Charges**:
  - Rate × Days = Total Charge
  - Discounts applied automatically
  
- **Patient Owing**:
  - Total Admissions Charges - Total Payments = Owed
  
- **Wallet Balance**:
  - Cash Payments + Bank Payments = Total
  
- **P&L**:
  - Income - Expenses = Net Profit

### 7.3 Audit Logging
- Every action logged:
  - Create: New patient, admission, etc.
  - Update: Any modification
  - Delete: Deletion (if enabled)
  - View: Access to data
- Includes:
  - User who performed action
  - Exact date and time
  - IP address
  - Changes made (for updates)

### 7.4 User Status Management
- **Active**: Can login and use system
- **Inactive**: Cannot login, account suspended
- **Deactivated**: Disabled by admin but retained for audit
- **Deleted**: Permanently removed (only Super Admin)

---

## 8. WORKFLOW EXAMPLES

### Workflow 1: New Patient to Payment
1. **Care Staff**: Registers new patient
   - System creates patient record
   - Wallet automatically created
   
2. **Cashier**: Receives payment
   - Processes payment (cash/bank)
   - Wallet balance updated
   
3. **Account**: Records in journal
   - Posts journal entry for income
   - Generates reports
   
4. **Admin/Super Admin**: Reviews audit trail
   - Verifies all actions
   - Generates compliance report

### Workflow 2: Ward Admission
1. **Care Staff**: Creates admission record
   - Selects patient
   - Selects ward
   - Notes admission type (Inward/Outward)
   
2. **System**: Calculates charges
   - Applies ward rate
   - Applies discount if applicable
   - Tracks bed occupancy
   
3. **Cashier**: Collects payment when due
   - Patient pays balance
   - System deducts from admission charge
   
4. **Account**: Reconciles finances
   - Journal entries posted
   - Includes in profit/loss report

---

## 9. TIPS & BEST PRACTICES

### For Administrators
- Regularly review audit trails for compliance
- Keep user list current (deactivate unused accounts)
- Review ward charges periodically
- Monitor system access patterns

### For Care Staff
- Keep patient information up to date
- Upload clear patient photos for identification
- Document diagnosis clearly for reference
- Update next of kin information

### For Cashiers
- Verify patient before processing payment
- Always enter payment reference for tracking
- Reconcile daily collections
- Monitor accounts for discrepancies

### For Account Officers
- Post journal entries daily for accuracy
- Keep expense receipts for verification
- Review P&L monthly for budgeting
- Monitor cash flow for liquidity

---

## 10. TROUBLESHOOTING

### Login Issues
- Ensure email is correct
- Check if account is active
- Verify password is correct
- Clear browser cache

### Missing Patient Data
- Check patient is marked as active
- Search by different criteria
- Check date filters in reports

### Payment Not Recorded
- Verify patient exists
- Check payment amount is positive
- Ensure payment type is selected
- Check for duplicate payment

### Report Not Generating
- Verify date range is valid
- Check at least one filter is applied
- Ensure data exists for period
- Try different report format

---

Last Updated: March 27, 2026

# API Documentation

## Authentication

### Login
Authenticate user and create session.

```
POST /login
Content-Type: application/x-www-form-urlencoded

email=superadmin@physiofit.com&password=password123
```

**Response:**
```json
{
  "message": "Login successful",
  "user": {
    "id": 1,
    "name": "Super Admin",
    "email": "superadmin@physiofit.com",
    "role": "super_admin"
  }
}
```

### Logout
End user session.

```
GET /logout
```

---

## User Management (Super Admin/Admin Only)

### List All Users
```
GET /users
```

**Query Parameters:**
- `page` - Page number (default: 1)

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "name": "Super Admin",
      "email": "superadmin@physiofit.com",
      "phone_number": "+1234567890",
      "role": "super_admin",
      "is_active": true,
      "last_login": "2024-03-27T10:30:00Z"
    }
  ],
  "pagination": {
    "total": 5,
    "per_page": 15,
    "current_page": 1
  }
}
```

### Create User
```
POST /users
Content-Type: application/json

{
  "name": "New User",
  "email": "newuser@physiofit.com",
  "password": "SecurePassword123",
  "password_confirmation": "SecurePassword123",
  "phone_number": "+1234567895",
  "address": "128 New Street",
  "role_id": 3
}
```

**Response:**
```json
{
  "id": 6,
  "name": "New User",
  "email": "newuser@physiofit.com",
  "role": "care",
  "is_active": true,
  "message": "User created successfully"
}
```

### Update User
```
PUT /users/{user_id}
Content-Type: application/json

{
  "name": "Updated Name",
  "phone_number": "+1234567896",
  "role_id": 4
}
```

### Deactivate User
```
POST /users/{user_id}/deactivate
```

### Activate User
```
POST /users/{user_id}/activate
```

### Delete User
```
DELETE /users/{user_id}
```

---

## Ward Management (Super Admin/Admin Only)

### List All Wards
```
GET /wards
```

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "ward_name": "General Ward",
      "description": "General physiotherapy ward",
      "capacity": 20,
      "inward_charge": 5000,
      "outward_charge": 2000,
      "discount_rate": 0,
      "is_active": true,
      "available_beds": 18
    }
  ]
}
```

### Create Ward
```
POST /wards
Content-Type: application/json

{
  "ward_name": "Specialized Ward",
  "description": "Specialized treatment ward",
  "capacity": 12,
  "inward_charge": 8000,
  "outward_charge": 3000,
  "discount_rate": 5
}
```

### Update Ward
```
PUT /wards/{ward_id}
Content-Type: application/json

{
  "inward_charge": 8500,
  "discount_rate": 7
}
```

---

## Patient Management (Care Staff)

### List All Patients
```
GET /care/patients
```

**Query Parameters:**
- `page` - Page number
- `search` - Search by name or phone

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "patient_name": "John Doe",
      "age": 45,
      "sex": "M",
      "card_number": "CARD001",
      "phone_number": "555-1234",
      "email": "john@example.com",
      "diagnosis": "Back pain",
      "date_opened": "2024-03-20",
      "birthday": "1978-06-15",
      "next_of_kin_name": "Jane Doe",
      "next_of_kin_phone": "555-5678",
      "wallet": {
        "balance": 5000,
        "bank_balance": 10000,
        "total_balance": 15000
      }
    }
  ]
}
```

### Create Patient
```
POST /care/patients
Content-Type: application/json

{
  "patient_name": "John Doe",
  "age": 45,
  "sex": "M",
  "address": "123 Patient Street",
  "phone_number": "555-1234",
  "email": "john@example.com",
  "birthday": "1978-06-15",
  "diagnosis": "Back pain",
  "next_of_kin_name": "Jane Doe",
  "next_of_kin_address": "124 Patient Street",
  "next_of_kin_phone": "555-5678",
  "card_number": "CARD001"
}
```

### Get Patient Details
```
GET /care/patients/{patient_id}
```

### Update Patient
```
PUT /care/patients/{patient_id}
Content-Type: application/json

{
  "phone_number": "555-9999",
  "diagnosis": "Updated diagnosis"
}
```

---

## Payment Processing (Cashier)

### Process Payment
```
POST /cashier/make-payment
Content-Type: application/json

{
  "patient_id": 1,
  "amount": 5000,
  "payment_type": "cash",
  "payment_reference": "PAY-001",
  "notes": "Payment for services"
}
```

**Response:**
```json
{
  "id": 1,
  "patient_id": 1,
  "amount": 5000,
  "payment_type": "cash",
  "status": "completed",
  "created_at": "2024-03-27T10:00:00Z",
  "message": "Payment recorded successfully"
}
```

### View Patient Wallet
```
GET /cashier/wallet/{patient_id}
```

**Response:**
```json
{
  "patient": {
    "id": 1,
    "patient_name": "John Doe"
  },
  "wallet": {
    "balance": 5000,
    "bank_balance": 10000,
    "total_balance": 15000
  },
  "recent_payments": [
    {
      "id": 1,
      "amount": 5000,
      "payment_type": "cash",
      "created_at": "2024-03-27T10:00:00Z"
    }
  ]
}
```

---

## Reports

### Payment Report
```
GET /cashier/reports/payments
```

**Query Parameters:**
- `start_date` - Start date (YYYY-MM-DD)
- `end_date` - End date (YYYY-MM-DD)
- `payment_type` - cash or bank_transfer
- `patient_id` - Filter by patient

### Occupied Wards Report
```
GET /cashier/reports/occupied-wards
```

### Patients Owing Money
```
GET /cashier/reports/patient-owing
```

### Discounted Wards Report
```
GET /cashier/reports/discounted-wards
```

---

## Financial Management (Account)

### Post Journal Entry
```
POST /account/journal
Content-Type: application/json

{
  "entry_date": "2024-03-27",
  "reference": "JE-001",
  "description": "Patient payment received",
  "debit": 5000,
  "credit": 0,
  "account_type": "asset"
}
```

### Get Journal Entries
```
GET /account/journal
```

**Query Parameters:**
- `start_date` - Start date filter
- `end_date` - End date filter

### Post Expense
```
POST /account/expenses
Content-Type: application/json

{
  "expense_name": "Medical Supplies",
  "description": "Purchase of medical equipment",
  "amount": 2500,
  "category": "medical",
  "expense_date": "2024-03-27",
  "payment_method": "bank"
}
```

### Get Expenses
```
GET /account/expenses
```

**Query Parameters:**
- `start_date` - Start date filter
- `end_date` - End date filter
- `category` - Expense category

### Balance Sheet
```
GET /account/reports/balance-sheet
```

**Query Parameters:**
- `as_of_date` - As of date (YYYY-MM-DD)

### Trial Balance
```
GET /account/reports/trial-balance
```

### Profit & Loss Report
```
GET /account/reports/profit-loss
```

**Query Parameters:**
- `start_date` - Period start
- `end_date` - Period end

### Cash Flow Report
```
GET /account/reports/cash-flow
```

---

## Audit Trail

### View User Audit Trail
```
GET /users/{user_id}/audit-trail
```

### View All Audit Trails
```
GET /audit-trails
```

**Query Parameters:**
- `user_id` - Filter by user
- `start_date` - Start date
- `end_date` - End date

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "user": {
        "id": 1,
        "name": "Super Admin"
      },
      "action": "created",
      "model": "Patient",
      "model_id": 1,
      "ip_address": "192.168.1.1",
      "created_at": "2024-03-27T10:05:00Z"
    }
  ]
}
```

---

## Response Status Codes

| Code | Meaning |
|------|---------|
| 200 | OK - Request successful |
| 201 | Created - Resource created |
| 204 | No Content - Success with no data |
| 400 | Bad Request - Invalid parameters |
| 401 | Unauthorized - Authentication required |
| 403 | Forbidden - Permission denied |
| 404 | Not Found - Resource not found |
| 422 | Unprocessable Entity - Validation error |
| 500 | Server Error - Internal error |

---

## Error Response Format

```json
{
  "message": "Error message",
  "errors": {
    "field_name": ["Error description"]
  }
}
```

---

## Rate Limiting

- No rate limits implemented in development
- Production should implement rate limiting via middleware

---

## Timestamps

All timestamps are in UTC format (ISO 8601):
```
2024-03-27T10:30:00Z
```

---

Last Updated: March 27, 2026

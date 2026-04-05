<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Application Configuration
    |--------------------------------------------------------------------------
    */

    'app_name' => env('APP_NAME', 'Physio Fit'),
    'app_version' => '1.0.0',

    /*
    |--------------------------------------------------------------------------
    | System Roles
    |--------------------------------------------------------------------------
    */

    'roles' => [
        'super_admin' => [
            'id' => 1,
            'name' => 'super_admin',
            'label' => 'Super Administrator',
            'description' => 'Full system access',
        ],
        'admin' => [
            'id' => 2,
            'name' => 'admin',
            'label' => 'Administrator',
            'description' => 'System management',
        ],
        'care' => [
            'id' => 3,
            'name' => 'care',
            'label' => 'Care Staff',
            'description' => 'Patient management',
        ],
        'cashier' => [
            'id' => 4,
            'name' => 'cashier',
            'label' => 'Cashier',
            'description' => 'Payment processing',
        ],
        'account' => [
            'id' => 5,
            'name' => 'account',
            'label' => 'Account Officer',
            'description' => 'Financial reporting',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Admission Types
    |--------------------------------------------------------------------------
    */

    'admission_types' => [
        'inward' => 'Inpatient',
        'outward' => 'Outpatient',
    ],

    /*
    |--------------------------------------------------------------------------
    | Payment Types
    |--------------------------------------------------------------------------
    */

    'payment_types' => [
        'cash' => 'Cash Payment',
        'bank_transfer' => 'Bank Transfer',
    ],

    /*
    |--------------------------------------------------------------------------
    | Account Types (For Journal Entries)
    |--------------------------------------------------------------------------
    */

    'account_types' => [
        'asset' => 'Asset',
        'liability' => 'Liability',
        'equity' => 'Equity',
        'income' => 'Income',
        'expense' => 'Expense',
    ],

    /*
    |--------------------------------------------------------------------------
    | Expense Categories
    |--------------------------------------------------------------------------
    */

    'expense_categories' => [
        'medical' => 'Medical Supplies',
        'utilities' => 'Utilities & Maintenance',
        'staff' => 'Staff Salaries & Benefits',
        'transport' => 'Transport & Logistics',
        'equipment' => 'Equipment & Furniture',
        'administration' => 'Administration',
        'training' => 'Staff Training',
        'other' => 'Other',
    ],

    /*
    |--------------------------------------------------------------------------
    | Payment Methods
    |--------------------------------------------------------------------------
    */

    'payment_methods' => [
        'cash' => 'Cash',
        'bank' => 'Bank Transfer',
        'check' => 'Check',
    ],

    /*
    |--------------------------------------------------------------------------
    | Patient Status
    |--------------------------------------------------------------------------
    */

    'patient_status' => [
        'active' => 'Active',
        'inactive' => 'Inactive',
        'discharged' => 'Discharged',
    ],

    /*
    |--------------------------------------------------------------------------
    | Admission Status
    |--------------------------------------------------------------------------
    */

    'admission_status' => [
        'active' => 'Active',
        'discharged' => 'Discharged',
        'cancelled' => 'Cancelled',
    ],

    /*
    |--------------------------------------------------------------------------
    | Pagination Settings
    |--------------------------------------------------------------------------
    */

    'pagination' => [
        'per_page' => 15,
        'options' => [10, 15, 25, 50],
    ],

    /*
    |--------------------------------------------------------------------------
    | Audit Trail Settings
    |--------------------------------------------------------------------------
    */

    'audit_trail' => [
        'enabled' => true,
        'track_views' => true,
        'retention_days' => 365, // Keep audit trails for 1 year
    ],

    /*
    |--------------------------------------------------------------------------
    | File Upload Settings
    |--------------------------------------------------------------------------
    */

    'uploads' => [
        'patient_picture' => [
            'path' => 'patients',
            'max_size' => 5242880, // 5MB in bytes
            'allowed_mimes' => ['image/jpeg', 'image/png', 'image/gif'],
            'allowed_extensions' => ['jpg', 'jpeg', 'png', 'gif'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Business Rules
    |--------------------------------------------------------------------------
    */

    'business_rules' => [
        'min_patient_age' => 1,
        'max_patient_age' => 150,
        'min_ward_capacity' => 1,
        'min_charge' => 0,
        'max_discount_rate' => 100,
        'min_payment_amount' => 0.01,
    ],

    /*
    |--------------------------------------------------------------------------
    | Report Settings
    |--------------------------------------------------------------------------
    */

    'reports' => [
        'export_formats' => ['pdf', 'excel', 'csv'],
        'default_format' => 'pdf',
        'records_per_page' => 20,
    ],

    /*
    |--------------------------------------------------------------------------
    | SMS Gateway Settings
    |--------------------------------------------------------------------------
    */

    'sms' => [
        'kudisms' => [
            'token' => env('KUDISMS_TOKEN'),
            'endpoint' => env('KUDISMS_ENDPOINT', 'https://my.kudisms.net/api/sms'),
            'gateway' => env('KUDISMS_GATEWAY', '2'),
            'sender_id' => env('KUDISMS_SENDER_ID'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | System Settings
    |--------------------------------------------------------------------------
    */

    'settings' => [
        'currency' => 'USD',
        'currency_symbol' => '$',
        'date_format' => 'Y-m-d',
        'time_format' => 'H:i:s',
        'datetime_format' => 'Y-m-d H:i:s',
    ],
];



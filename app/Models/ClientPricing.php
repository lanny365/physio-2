<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientPricing extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'patient_type',
        'price',
        'billing_cycle_days',
        'expires_after_cycle',
        'description',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'expires_after_cycle' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}

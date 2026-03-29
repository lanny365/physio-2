<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommunicationSetup extends Model
{
    use HasFactory;

    protected $fillable = [
        'channel_type',
        'provider_name',
        'sender_name',
        'configuration',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}

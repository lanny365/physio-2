<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommunicationDispatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'communication_setup_id',
        'patient_id',
        'channel_type',
        'message_type',
        'recipient_name',
        'recipient_contact',
        'subject',
        'message',
        'status',
        'error_message',
        'sent_at',
        'payload',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'payload' => 'array',
    ];

    public function communicationSetup()
    {
        return $this->belongsTo(CommunicationSetup::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}

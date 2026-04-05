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
        'birthday_subject',
        'birthday_message',
        'referral_subject',
        'referral_message',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public static function defaultBirthdaySubject(): string
    {
        return 'Happy Birthday from Physio Fit';
    }

    public static function defaultBirthdayMessage(): string
    {
        return 'Happy Birthday, {patient_name}. Everyone at {branch_name} wishes you a joyful year ahead. Thank you for trusting {app_name}.';
    }

    public static function defaultReferralSubject(): string
    {
        return 'Thank You for Your Referral';
    }

    public static function defaultReferralMessage(): string
    {
        return 'Dear {referrer_name}, thank you for referring {patient_name} to {app_name}. We appreciate your trust and support. Regards, {sender_name}.';
    }
}

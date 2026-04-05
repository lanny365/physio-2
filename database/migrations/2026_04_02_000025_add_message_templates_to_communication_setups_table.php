<?php

use App\Models\CommunicationSetup;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('communication_setups', function (Blueprint $table) {
            $table->string('birthday_subject')->nullable()->after('configuration');
            $table->text('birthday_message')->nullable()->after('birthday_subject');
            $table->string('referral_subject')->nullable()->after('birthday_message');
            $table->text('referral_message')->nullable()->after('referral_subject');
        });

        DB::table('communication_setups')->update([
            'birthday_subject' => CommunicationSetup::defaultBirthdaySubject(),
            'birthday_message' => CommunicationSetup::defaultBirthdayMessage(),
            'referral_subject' => CommunicationSetup::defaultReferralSubject(),
            'referral_message' => CommunicationSetup::defaultReferralMessage(),
        ]);
    }

    public function down(): void
    {
        Schema::table('communication_setups', function (Blueprint $table) {
            $table->dropColumn([
                'birthday_subject',
                'birthday_message',
                'referral_subject',
                'referral_message',
            ]);
        });
    }
};

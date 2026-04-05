<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gl_accounts', function (Blueprint $table) {
            $table->foreignId('parent_id')
                ->nullable()
                ->after('branch_id')
                ->constrained('gl_accounts')
                ->nullOnDelete();
        });

        $parents = DB::table('gl_accounts')
            ->select('id', 'account_code')
            ->whereRaw('LENGTH(account_code) = 5')
            ->get()
            ->keyBy('account_code');

        DB::table('gl_accounts')
            ->select('id', 'account_code')
            ->whereNull('parent_id')
            ->whereRaw('LENGTH(account_code) = 7')
            ->orderBy('account_code')
            ->get()
            ->each(function ($account) use ($parents) {
                $parentCode = substr((string) $account->account_code, 0, 5);
                $parent = $parents->get($parentCode);

                if ($parent) {
                    DB::table('gl_accounts')
                        ->where('id', $account->id)
                        ->update(['parent_id' => $parent->id]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('gl_accounts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('parent_id');
        });
    }
};

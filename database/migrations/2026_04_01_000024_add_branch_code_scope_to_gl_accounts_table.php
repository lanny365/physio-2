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
            $table->string('branch_code', 50)->nullable()->after('branch_id');
        });

        $branchCodes = DB::table('branches')->pluck('branch_code', 'id');

        DB::table('gl_accounts')
            ->select('id', 'branch_id')
            ->orderBy('id')
            ->get()
            ->each(function ($account) use ($branchCodes) {
                DB::table('gl_accounts')
                    ->where('id', $account->id)
                    ->update([
                        'branch_code' => $account->branch_id ? ($branchCodes[$account->branch_id] ?? null) : null,
                    ]);
            });

        Schema::table('gl_accounts', function (Blueprint $table) {
            $table->dropUnique('gl_accounts_account_code_unique');
            $table->unique(['account_code', 'branch_code'], 'gl_accounts_account_code_branch_code_unique');
        });
    }

    public function down(): void
    {
        Schema::table('gl_accounts', function (Blueprint $table) {
            $table->dropUnique('gl_accounts_account_code_branch_code_unique');
            $table->unique('account_code');
        });

        Schema::table('gl_accounts', function (Blueprint $table) {
            $table->dropColumn('branch_code');
        });
    }
};

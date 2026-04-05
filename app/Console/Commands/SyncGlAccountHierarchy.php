<?php

namespace App\Console\Commands;

use App\Models\GlAccount;
use Illuminate\Console\Command;

class SyncGlAccountHierarchy extends Command
{
    protected $signature = 'account:sync-gl-hierarchy';

    protected $description = 'Create and repair Account ID, Account Category, Sub Account, and Account Detail hierarchy for GL accounts.';

    public function handle(): int
    {
        $classNames = [
            '1' => ['name' => 'Assets', 'type' => 'asset'],
            '2' => ['name' => 'Liabilities & Equity', 'type' => 'liability'],
            '4' => ['name' => 'Income', 'type' => 'income'],
            '5' => ['name' => 'Expenses', 'type' => 'expense'],
        ];

        $categoryNames = [
            '101' => ['name' => 'Property, Plant & Equipment', 'type' => 'asset'],
            '102' => ['name' => 'Current Assets', 'type' => 'asset'],
            '201' => ['name' => 'Current Liabilities', 'type' => 'liability'],
            '202' => ['name' => 'Long Term Liabilities', 'type' => 'liability'],
            '203' => ['name' => 'Capital', 'type' => 'equity'],
            '204' => ['name' => 'Reserves', 'type' => 'equity'],
            '401' => ['name' => 'Interest & Similar Income', 'type' => 'income'],
            '402' => ['name' => 'Fees & Commission Income', 'type' => 'income'],
            '501' => ['name' => 'Interest & Similar Expenses', 'type' => 'expense'],
            '502' => ['name' => 'General / Other Operating & Administrative', 'type' => 'expense'],
        ];

        $missingSubNames = [
            '10101' => 'Land',
            '10215' => 'General',
            '20104' => 'Interest Payable On Savings',
            '20202' => 'Depreciation : Plant & Machinery',
            '20203' => 'Depreciation : Office Equipment',
            '20212' => 'Interest - In - Suspense',
            '20213' => 'Other Provisions',
            '20302' => 'Deposit For Shares',
            '20303' => 'Share Premium',
            '20402' => 'Statutory Reserve',
            '20403' => 'Property, Plant & Equipment Revaluation Reserve',
            '40103' => 'Income On Placements with Other Banks',
            '40202' => 'Commission',
            '40203' => 'Bank Charges',
            '40204' => 'Other Commission Income',
            '50202' => 'Administrative Costs',
            '50203' => 'Establishment Costs',
            '50212' => 'Management Expenses',
            '50213' => 'Repair and Maintenance',
            '50217' => 'Interest on Loan Paid',
        ];

        $numericAccounts = GlAccount::query()
            ->whereRaw("account_code REGEXP '^[0-9]+$'")
            ->orderByRaw('LENGTH(account_code)')
            ->orderBy('account_code')
            ->get();

        $created = 0;
        $updated = 0;

        $numericAccounts->filter(fn ($account) => strlen((string) $account->account_code) >= 3)
            ->each(function ($account) use ($classNames, &$created, &$updated) {
                $classCode = substr((string) $account->account_code, 0, 1);
                if (!isset($classNames[$classCode])) {
                    return;
                }

                $class = GlAccount::updateOrCreate(
                    ['account_code' => $classCode],
                    [
                        'branch_id' => null,
                        'parent_id' => null,
                        'account_name' => $classNames[$classCode]['name'],
                        'account_type' => $classNames[$classCode]['type'],
                        'description' => 'Auto-generated Account ID for GL hierarchy.',
                        'is_active' => true,
                    ]
                );

                if ($class->wasRecentlyCreated) {
                    $created++;
                } else {
                    $updated++;
                }
            });

        $numericAccounts->filter(fn ($account) => strlen((string) $account->account_code) >= 5)
            ->each(function ($account) use ($categoryNames, &$created, &$updated) {
                $categoryCode = substr((string) $account->account_code, 0, 3);
                $parentCode = substr($categoryCode, 0, 1);
                $meta = $categoryNames[$categoryCode] ?? [
                    'name' => 'Account Category ' . $categoryCode,
                    'type' => $this->inferTypeByCode($categoryCode),
                ];

                $parentId = GlAccount::query()->where('account_code', $parentCode)->value('id');
                $category = GlAccount::updateOrCreate(
                    ['account_code' => $categoryCode],
                    [
                        'branch_id' => null,
                        'parent_id' => $parentId,
                        'account_name' => $meta['name'],
                        'account_type' => $meta['type'],
                        'description' => 'Auto-generated Account Category for GL hierarchy.',
                        'is_active' => true,
                    ]
                );

                if ($category->wasRecentlyCreated) {
                    $created++;
                } else {
                    $updated++;
                }
            });

        $detailAccounts = GlAccount::query()
            ->whereRaw("account_code REGEXP '^[0-9]+$'")
            ->whereRaw('LENGTH(account_code) = 7')
            ->orderBy('account_code')
            ->get();

        $detailAccounts->groupBy(fn ($account) => substr((string) $account->account_code, 0, 5))
            ->each(function ($children, $subCode) use ($missingSubNames, &$created, &$updated) {
                $subAccount = GlAccount::query()->where('account_code', $subCode)->first();

                if (!$subAccount) {
                    $firstChild = $children->first();
                    $subAccount = GlAccount::create([
                        'branch_id' => null,
                        'parent_id' => GlAccount::query()->where('account_code', substr((string) $subCode, 0, 3))->value('id'),
                        'account_code' => $subCode,
                        'account_name' => $missingSubNames[$subCode] ?? ('Sub Account ' . $subCode),
                        'account_type' => $firstChild?->account_type ?? $this->inferTypeByCode((string) $subCode),
                        'description' => 'Auto-generated Sub Account for GL hierarchy.',
                        'is_active' => true,
                    ]);

                    $created++;
                }
            });

        GlAccount::query()
            ->whereRaw("account_code REGEXP '^[0-9]+$'")
            ->get()
            ->each(function ($account) use (&$updated) {
                $code = (string) $account->account_code;
                $length = strlen($code);
                $targetParentCode = match ($length) {
                    3 => substr($code, 0, 1),
                    5 => substr($code, 0, 3),
                    7 => substr($code, 0, 5),
                    default => null,
                };

                if ($targetParentCode === null) {
                    if ($account->parent_id !== null) {
                        $account->parent_id = null;
                        $account->save();
                        $updated++;
                    }
                    return;
                }

                $targetParentId = GlAccount::query()->where('account_code', $targetParentCode)->value('id');
                if ((int) $account->parent_id !== (int) $targetParentId) {
                    $account->parent_id = $targetParentId;
                    $account->save();
                    $updated++;
                }
            });

        $this->table(
            ['Created', 'Updated'],
            [[number_format($created), number_format($updated)]]
        );

        return self::SUCCESS;
    }

    protected function inferTypeByCode(string $code): string
    {
        return match (true) {
            str_starts_with($code, '1') => 'asset',
            str_starts_with($code, '201'), str_starts_with($code, '202'), $code === '2' => 'liability',
            str_starts_with($code, '203'), str_starts_with($code, '204') => 'equity',
            str_starts_with($code, '4') => 'income',
            default => 'expense',
        };
    }
}

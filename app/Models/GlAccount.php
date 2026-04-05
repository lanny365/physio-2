<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GlAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'branch_code',
        'parent_id',
        'account_code',
        'account_name',
        'account_type',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('account_code');
    }

    public function getAccountLevelAttribute(): int
    {
        return $this->parent_id ? 2 : 1;
    }

    public function getAccountClassAttribute(): string
    {
        return match ($this->account_type) {
            'asset' => 'assets',
            'liability', 'equity' => 'liabilities',
            'income' => 'income',
            default => 'expenses',
        };
    }

    public function getAccountClassLabelAttribute(): string
    {
        return match ($this->account_class) {
            'assets' => 'Assets',
            'liabilities' => 'Liabilities',
            'income' => 'Income',
            default => 'Expenses',
        };
    }

    public function getAccountClassIdAttribute(): int
    {
        return match ($this->account_class) {
            'assets' => 1,
            'liabilities' => 2,
            'income' => 4,
            default => 5,
        };
    }

    public function getControlAccountKeyAttribute(): string
    {
        $code = strtoupper((string) $this->account_code);

        return match (true) {
            str_starts_with($code, '101') => 'property_plant_equipment',
            str_starts_with($code, '102') => 'current_assets',
            str_starts_with($code, '201') => 'current_liabilities',
            str_starts_with($code, '202'), str_starts_with($code, '203'), str_starts_with($code, '204') => 'long_term_liabilities',
            str_starts_with($code, '401') => 'interest_similar_income',
            str_starts_with($code, '402') => 'fees_commission_income',
            str_starts_with($code, '501') => 'interest_similar_expenses',
            str_starts_with($code, '502') => 'general_other_operating_administrative',
            default => 'unclassified',
        };
    }

    public function getControlAccountIdAttribute(): string
    {
        return match ($this->control_account_key) {
            'property_plant_equipment' => '101',
            'current_assets' => '102',
            'current_liabilities' => '201',
            'long_term_liabilities' => '202',
            'interest_similar_income' => '401',
            'fees_commission_income' => '402',
            'interest_similar_expenses' => '501',
            'general_other_operating_administrative' => '502',
            default => '000',
        };
    }

    public function getControlAccountLabelAttribute(): string
    {
        return match ($this->control_account_key) {
            'property_plant_equipment' => 'Property, Plant & Equipment',
            'current_assets' => 'Current Assets',
            'current_liabilities' => 'Current Liabilities',
            'long_term_liabilities' => 'Long Term Liabilities',
            'interest_similar_income' => 'Interest & Similar Income',
            'fees_commission_income' => 'Fees & Commission Income',
            'interest_similar_expenses' => 'Interest & Similar Expenses',
            'general_other_operating_administrative' => 'General / Other Operating & Administrative',
            default => 'Unclassified',
        };
    }

    public function getHierarchyLevelAttribute(): int
    {
        return match (strlen((string) $this->account_code)) {
            1 => 1,
            3 => 2,
            5 => 3,
            7 => 4,
            default => 0,
        };
    }

    public function getHierarchyLabelAttribute(): string
    {
        return match ($this->hierarchy_level) {
            1 => 'Account ID',
            2 => 'Account Category',
            3 => 'Sub Account',
            4 => 'Account Detail',
            default => 'General Account',
        };
    }

    public static function normalBalanceSideForType(?string $accountType): string
    {
        return in_array($accountType, ['asset', 'expense'], true) ? 'debit' : 'credit';
    }

    public function getNormalBalanceSideAttribute(): string
    {
        return static::normalBalanceSideForType($this->account_type);
    }
}

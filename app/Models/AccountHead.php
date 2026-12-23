<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccountHead extends Model
{
    public const GROUPS = [
        'Cash', 'Bank', 'Debtor', 'Creditor', 'Loan', 'Capital',
        'Duty & Tax', 'Fixed Asset', 'Current Asset', 'Sales', 'Purchase',
        'Other Income', 'Direct Expense', 'Fixed Expense', 'Variable Expense',
    ];

    protected $fillable = [
        'company_id', 'code', 'name', 'group', 'mobile', 'gstin',
        'address', 'pincode', 'opening_balance', 'opening_type',
        'credit_limit', 'credit_days', 'status',
    ];

    protected function casts(): array
    {
        return [
            'opening_balance' => 'decimal:2',
            'credit_limit' => 'decimal:2',
            'credit_days' => 'integer',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}

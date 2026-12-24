<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Voucher extends Model
{
    protected $fillable = [
        'company_id', 'voucher_no', 'type', 'voucher_date', 'narration',
        'total_amount', 'is_reconciled', 'reconciled_at', 'bank_ref', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'voucher_date' => 'date',
            'reconciled_at' => 'date',
            'total_amount' => 'decimal:2',
            'is_reconciled' => 'boolean',
        ];
    }

    public function entries(): HasMany
    {
        return $this->hasMany(VoucherEntry::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}

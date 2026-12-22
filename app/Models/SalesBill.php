<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalesBill extends Model
{
    protected $fillable = [
        'company_id', 'bill_no', 'bill_date', 'customer_name', 'customer_gstin',
        'subtotal', 'gst_total', 'grand_total',
        'pay_cash', 'pay_bank', 'pay_credit', 'pay_discount',
        'notes', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'bill_date' => 'date',
            'subtotal' => 'decimal:2',
            'gst_total' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'pay_cash' => 'decimal:2',
            'pay_bank' => 'decimal:2',
            'pay_credit' => 'decimal:2',
            'pay_discount' => 'decimal:2',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(SalesBillItem::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PurchaseBill extends Model
{
    protected $fillable = [
        'company_id', 'bill_no', 'bill_date', 'supplier_name', 'supplier_gstin',
        'subtotal', 'gst_total', 'cgst_total', 'sgst_total', 'igst_total', 'grand_total',
        'pay_cash', 'pay_bank', 'bank_splits', 'pay_credit', 'pay_discount',
        'notes', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'bill_date' => 'date',
            'subtotal' => 'decimal:2',
            'gst_total' => 'decimal:2',
            'cgst_total' => 'decimal:2',
            'sgst_total' => 'decimal:2',
            'igst_total' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'pay_cash' => 'decimal:2',
            'pay_bank' => 'decimal:2',
            'bank_splits' => 'array',
            'pay_credit' => 'decimal:2',
            'pay_discount' => 'decimal:2',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(PurchaseBillItem::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}

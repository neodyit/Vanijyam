<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'company_id',
        'code',
        'name',
        'category',
        'hsn_sac',
        'unit',
        'gst_rate',
        'purchase_rate',
        'sale_rate',
        'opening_stock',
        'opening_godown_id',
        'min_stock',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'gst_rate' => 'decimal:2',
            'purchase_rate' => 'decimal:2',
            'sale_rate' => 'decimal:2',
            'opening_stock' => 'decimal:3',
            'min_stock' => 'decimal:3',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function openingGodown(): BelongsTo
    {
        return $this->belongsTo(Godown::class, 'opening_godown_id');
    }
}

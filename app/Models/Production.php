<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Production extends Model
{
    protected $fillable = [
        'company_id',
        'production_no',
        'production_date',
        'finished_product_id',
        'output_godown_id',
        'output_qty',
        'notes',
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'production_date' => 'date',
            'output_qty' => 'decimal:3',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function finishedProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'finished_product_id');
    }

    public function outputGodown(): BelongsTo
    {
        return $this->belongsTo(Godown::class, 'output_godown_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ProductionItem::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

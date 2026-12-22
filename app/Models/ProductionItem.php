<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductionItem extends Model
{
    protected $fillable = [
        'production_id',
        'raw_material_id',
        'godown_id',
        'qty_used',
    ];

    protected function casts(): array
    {
        return [
            'qty_used' => 'decimal:3',
        ];
    }

    public function production(): BelongsTo
    {
        return $this->belongsTo(Production::class);
    }

    public function rawMaterial(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'raw_material_id');
    }

    public function godown(): BelongsTo
    {
        return $this->belongsTo(Godown::class, 'godown_id');
    }
}

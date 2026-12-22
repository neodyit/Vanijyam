<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BomItem extends Model
{
    protected $fillable = ['bom_id', 'raw_material_id', 'godown_id', 'qty_per_base'];

    protected function casts(): array
    {
        return ['qty_per_base' => 'decimal:3'];
    }

    public function bom(): BelongsTo
    {
        return $this->belongsTo(Bom::class);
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

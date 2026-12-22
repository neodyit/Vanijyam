<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bom extends Model
{
    protected $fillable = ['company_id', 'finished_product_id', 'base_qty'];

    protected function casts(): array
    {
        return ['base_qty' => 'decimal:3'];
    }

    public function finishedProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'finished_product_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(BomItem::class);
    }
}

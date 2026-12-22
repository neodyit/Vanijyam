<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $fillable = [
        'code', 'name', 'nature', 'gstin', 'pan', 'state', 'address', 'phone', 'email', 'status',
        'bill_prefix', 'bill_padding', 'bill_include_fy', 'bill_terms', 'bill_footer_note',
        'pur_prefix', 'pur_padding', 'pur_include_fy',
    ];

    protected function casts(): array
    {
        return [
            'bill_padding' => 'integer',
            'bill_include_fy' => 'boolean',
            'pur_padding' => 'integer',
            'pur_include_fy' => 'boolean',
        ];
    }

    public function formatBillNo(int $seq, ?string $fyCode = null): string
    {
        $prefix = $this->bill_prefix ?: 'SAL';
        $pad = max(1, min(8, (int) ($this->bill_padding ?: 4)));
        $num = str_pad((string) $seq, $pad, '0', STR_PAD_LEFT);

        if ($this->bill_include_fy && $fyCode) {
            return "{$prefix}/{$fyCode}/{$num}";
        }

        return "{$prefix}{$num}";
    }

    public function formatPurchaseBillNo(int $seq, ?string $fyCode = null): string
    {
        $prefix = $this->pur_prefix ?: 'PUR';
        $pad = max(1, min(8, (int) ($this->pur_padding ?: 4)));
        $num = str_pad((string) $seq, $pad, '0', STR_PAD_LEFT);

        if ($this->pur_include_fy && $fyCode) {
            return "{$prefix}/{$fyCode}/{$num}";
        }

        return "{$prefix}{$num}";
    }

    public function units(): HasMany
    {
        return $this->hasMany(Unit::class);
    }

    public function godowns(): HasMany
    {
        return $this->hasMany(Godown::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function hasBoundData(): bool
    {
        return $this->units()->exists()
            || $this->godowns()->exists()
            || $this->products()->exists();
    }
}

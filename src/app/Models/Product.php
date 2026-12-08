<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable(['code', 'name', 'brand', 'purchase_date', 'warranty_months', 'qr_token', 'qr_correction_level', 'is_active', 'activated_at'])]
class Product extends Model
{
    protected static function booted(): void
    {
        // Token QR dibuat otomatis sekali saat produk dibuat; token inilah
        // identitas permanen produk untuk scan customer (Fase 3.2).
        static::creating(function (Product $product): void {
            if (empty($product->qr_token)) {
                $product->qr_token = Str::random(48);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'purchase_date' => 'date',
            'warranty_months' => 'integer',
            'is_active' => 'boolean',
            'activated_at' => 'datetime',
        ];
    }

    public function claims(): HasMany
    {
        return $this->hasMany(ServiceClaim::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    /**
     * Tanggal berakhirnya masa garansi produk ini.
     */
    public function warrantyEndsAt(): ?CarbonInterface
    {
        // Produk yang belum diaktifkan belum punya tanggal pembelian.
        if ($this->purchase_date === null) {
            return null;
        }

        return $this->purchase_date->copy()->addMonths($this->warranty_months);
    }

    /**
     * Apakah garansi masih aktif pada waktu tertentu (bawaan: sekarang).
     */
    public function warrantyIsActive(?CarbonInterface $at = null): bool
    {
        $endsAt = $this->warrantyEndsAt();

        if ($endsAt === null) {
            return false;
        }

        return ($at ?? now())->lessThanOrEqualTo($endsAt);
    }
}

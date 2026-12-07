<?php

namespace App\Models;

use App\Models\Service;
use App\Models\ServiceClaim;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable(['code', 'name', 'brand', 'purchase_date', 'warranty_months', 'qr_token', 'qr_correction_level'])]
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
    public function warrantyEndsAt(): CarbonInterface
    {
        return $this->purchase_date->copy()->addMonths($this->warranty_months);
    }

    /**
     * Apakah garansi masih aktif pada waktu tertentu (bawaan: sekarang).
     */
    public function warrantyIsActive(?CarbonInterface $at = null): bool
    {
        return ($at ?? now())->lessThanOrEqualTo($this->warrantyEndsAt());
    }
}

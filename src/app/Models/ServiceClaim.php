<?php

namespace App\Models;

use App\Enums\ClaimStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'customer_id', 'product_id', 'issue_description', 'order_id',
    'purchase_proof_path', 'unboxing_video_path', 'status',
    'rejection_reason', 'validated_by', 'validated_at',
])]
class ServiceClaim extends Model
{
    protected function casts(): array
    {
        return [
            'status' => ClaimStatus::class,
            'validated_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function service(): HasOne
    {
        return $this->hasOne(Service::class);
    }
}

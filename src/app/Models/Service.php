<?php

namespace App\Models;

use App\Enums\ServiceStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'service_claim_id', 'product_id', 'customer_id', 'technician_id',
    'queue_number', 'received_at', 'status', 'notes',
    'completed_at', 'pickup_method', 'picked_at',
])]
class Service extends Model
{
    protected function casts(): array
    {
        return [
            'status' => ServiceStatus::class,
            'received_at' => 'datetime',
            'completed_at' => 'datetime',
            'picked_at' => 'datetime',
        ];
    }

    public function claim(): BelongsTo
    {
        return $this->belongsTo(ServiceClaim::class, 'service_claim_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(ServiceStatusHistory::class)->latest();
    }
}

<?php

namespace App\Models;

use App\Enums\ServiceStatus;
use App\Models\Service;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['service_id', 'from_status', 'to_status', 'changed_by', 'on_behalf_of', 'notes'])]
class ServiceStatusHistory extends Model
{
    protected function casts(): array
    {
        return [
            'from_status' => ServiceStatus::class,
            'to_status' => ServiceStatus::class,
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function changer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    public function onBehalfOf(): BelongsTo
    {
        return $this->belongsTo(User::class, 'on_behalf_of');
    }
}

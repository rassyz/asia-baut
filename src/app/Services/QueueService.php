<?php

namespace App\Services;

use App\Enums\ServiceStatus;
use App\Models\Service;
use App\Models\ServiceStatusHistory;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class QueueService
{
    /**
     * Konfirmasi penerimaan barang secara fisik di toko.
     *
     * Inilah titik mulai antrean FCFS (dokumen Bab 3.7): nomor antrean
     * diberikan urut waktu penerimaan pada hari yang sama (reset per
     * hari), BUKAN urut waktu klaim diajukan atau disetujui.
     */
    public function receive(Service $service, User $actor): Service
    {
        return DB::transaction(function () use ($service, $actor) {
            $nextNumber = (int) Service::query()
                ->whereDate('received_at', today())
                ->max('queue_number') + 1;

            $service->update([
                'received_at' => now(),
                'queue_number' => $nextNumber,
            ]);

            ServiceStatusHistory::create([
                'service_id' => $service->id,
                'from_status' => null,
                'to_status' => ServiceStatus::Waiting,
                'changed_by' => $actor->id,
                'on_behalf_of' => null,
                'notes' => 'Barang diterima di toko; masuk antrean nomor '.$nextNumber.'.',
            ]);

            return $service;
        });
    }
}

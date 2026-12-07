<?php

namespace App\Services;

use App\Enums\ServiceStatus;
use App\Models\Service;
use App\Models\ServiceStatusHistory;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ServiceStatusService
{
    /**
     * Peta transisi status yang sah (dokumen Bab 3.7):
     * Waiting → Progress → On-Hold → Progress → Done.
     * Done → Picked ditangani Fase 3.7 (pengambilan barang).
     */
    private const TRANSITIONS = [
        'waiting' => ['progress'],
        'progress' => ['on_hold', 'done'],
        'on_hold' => ['progress', 'done'],
        'done' => ['picked'],
    ];

    /** Metode pengambilan barang yang sah setelah service selesai. */
    public const PICKUP_METHODS = ['toko', 'ekspedisi'];

    public static function allowedFrom(ServiceStatus $from): array
    {
        return collect(self::TRANSITIONS[$from->value] ?? [])
            ->map(fn(string $value) => ServiceStatus::from($value))
            ->all();
    }

    /**
     * Ubah status service dan catat ke riwayat.
     *
     * $actor = orang yang benar-benar menekan tombol (changed_by).
     * $onBehalfOf = teknisi yang diwakilkan saat Admin menekan tombol
     * atas nama teknisi (proxy) — null bila teknisi menekan sendiri.
     *
     * Saat pengerjaan pertama dimulai (→ Progress) dan teknisi belum
     * terisi, teknisi pengambil pekerjaan ini yang dicatat.
     */
    public function transition(Service $service, ServiceStatus $to, User $actor, ?User $onBehalfOf = null, ?string $notes = null): Service
    {
        if ($service->received_at === null) {
            throw new InvalidArgumentException('Barang belum diterima; service belum masuk antrean.');
        }

        $from = $service->status;

        if (! in_array($to->value, self::TRANSITIONS[$from->value] ?? [], true)) {
            throw new InvalidArgumentException("Transisi {$from->value} → {$to->value} tidak sah.");
        }

        return DB::transaction(function () use ($service, $from, $to, $actor, $onBehalfOf, $notes) {
            $updates = ['status' => $to];

            if ($to === ServiceStatus::Progress && $service->technician_id === null) {
                $worker = $onBehalfOf ?? ($actor->isTeknisi() ? $actor : null);
                if ($worker !== null) {
                    $updates['technician_id'] = $worker->id;
                }
            }

            if ($to === ServiceStatus::Done) {
                $updates['completed_at'] = now();
            }

            $service->update($updates);

            ServiceStatusHistory::create([
                'service_id' => $service->id,
                'from_status' => $from,
                'to_status' => $to,
                'changed_by' => $actor->id,
                'on_behalf_of' => $onBehalfOf?->id,
                'notes' => $notes,
            ]);

            return $service;
        });
    }

    /**
     * Serah terima barang ke customer: Done → Picked.
     *
     * Metode pengambilan wajib salah satu dari PICKUP_METHODS
     * ('toko' = diambil langsung di toko, 'ekspedisi' = dikirim).
     * Mengisi pickup_method + picked_at dan mencatat riwayat.
     */
    public function markPicked(Service $service, string $method, User $actor, ?string $notes = null): Service
    {
        if (! in_array($method, self::PICKUP_METHODS, true)) {
            throw new InvalidArgumentException("Metode pengambilan '{$method}' tidak dikenal.");
        }

        if ($service->status !== ServiceStatus::Done) {
            throw new InvalidArgumentException('Hanya service berstatus Done yang bisa diserahterimakan.');
        }

        return DB::transaction(function () use ($service, $method, $actor, $notes) {
            $service->update([
                'status' => ServiceStatus::Picked,
                'pickup_method' => $method,
                'picked_at' => now(),
            ]);

            ServiceStatusHistory::create([
                'service_id' => $service->id,
                'from_status' => ServiceStatus::Done,
                'to_status' => ServiceStatus::Picked,
                'changed_by' => $actor->id,
                'on_behalf_of' => null,
                'notes' => $notes ?? ($method === 'toko'
                    ? 'Barang diambil customer di toko.'
                    : 'Barang dikirim ke customer via ekspedisi.'),
            ]);

            return $service;
        });
    }
}

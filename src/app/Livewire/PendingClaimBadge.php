<?php

namespace App\Livewire;

use App\Enums\ClaimStatus;
use App\Models\ServiceClaim;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

/**
 * Lencana jumlah klaim berstatus Menunggu Validasi pada menu Klaim.
 *
 * Hanya dirender di dalam item menu Klaim (khusus Admin). Komponen
 * menghitung sendiri dari database dan menyegarkan diri lewat
 * polling ringan, karena layout tidak ikut ter-render ulang saat
 * navigasi wire:navigate berpindah halaman.
 */
class PendingClaimBadge extends Component
{
    /** pill = di kanan label sidebar desktop; overlay = menempel di ikon bottom bar mobile. */
    public string $variant = 'pill';

    public function render()
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        $count = $user?->isAdmin()
            ? ServiceClaim::query()->where('status', ClaimStatus::Menunggu)->count()
            : 0;

        return view('livewire.pending-claim-badge', [
            'count' => $count,
        ]);
    }
}

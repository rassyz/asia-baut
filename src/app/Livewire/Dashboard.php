<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\Service;
use App\Models\ServiceClaim;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Dashboard')]
class Dashboard extends Component
{
    public function render()
    {
        // Auth::user() bertipe kontrak Authenticatable, jadi Intelephense
        // tidak mengenal method milik model kita (isAdmin, dst.).
        // Anotasi @var ini menegaskan tipenya App\Models\User.
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->isAdmin()) {
            return view('livewire.dashboard', [
                'user' => $user,
                'stats' => [
                    'klaim_menunggu' => ServiceClaim::where('status', 'menunggu')->count(),
                    'menunggu_penerimaan' => Service::whereNull('received_at')->count(),
                    'dalam_antrean' => Service::whereNotNull('received_at')
                        ->whereIn('status', ['waiting', 'progress', 'on_hold'])->count(),
                    'menunggu_pengambilan' => Service::where('status', 'done')->count(),
                    'tuntas_bulan_ini' => Service::where('status', 'picked')
                        ->whereMonth('picked_at', now()->month)
                        ->whereYear('picked_at', now()->year)->count(),
                    'total_produk' => Product::count(),
                ],
                'pendingClaims' => ServiceClaim::with(['customer', 'product'])
                    ->where('status', 'menunggu')
                    ->latest()
                    ->limit(5)
                    ->get(),
                'queueNow' => Service::with(['product', 'customer'])
                    ->whereNotNull('received_at')
                    ->whereIn('status', ['waiting', 'progress', 'on_hold'])
                    ->orderBy('received_at')
                    ->limit(5)
                    ->get(),
            ]);
        }

        return view('livewire.dashboard', [
            'user' => $user,
            'stats' => [
                'sedang_saya_kerjakan' => Service::where('technician_id', $user->id)
                    ->whereIn('status', ['progress', 'on_hold'])->count(),
                'antrean_menunggu' => Service::where('status', 'waiting')
                    ->whereNotNull('received_at')->count(),
                'selesai_oleh_saya_bulan_ini' => Service::where('technician_id', $user->id)
                    ->whereNotNull('completed_at')
                    ->whereMonth('completed_at', now()->month)
                    ->whereYear('completed_at', now()->year)->count(),
            ],
            'myWork' => Service::with(['product', 'customer'])
                ->where('technician_id', $user->id)
                ->whereIn('status', ['progress', 'on_hold'])
                ->orderBy('received_at')
                ->get(),
            'nextInQueue' => Service::with(['product', 'customer'])
                ->where('status', 'waiting')
                ->whereNotNull('received_at')
                ->orderBy('received_at')
                ->first(),
        ]);
    }
}

<?php

namespace App\Livewire;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Service;
use App\Models\ServiceClaim;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class GlobalSearch extends Component
{
    public string $query = '';

    public function render()
    {
        $q = trim($this->query);
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        $isAdmin = $user?->isAdmin() ?? false;

        $products = collect();
        $customers = collect();
        $claims = collect();
        $services = collect();

        if (mb_strlen($q) >= 2) {
            $like = '%' . $q . '%';

            if ($isAdmin) {
                $products = Product::query()
                    ->where('name', 'ilike', $like)
                    ->orWhere('code', 'ilike', $like)
                    ->orderBy('name')
                    ->limit(5)
                    ->get();

                $customers = Customer::query()
                    ->where('name', 'ilike', $like)
                    ->orWhere('phone', 'ilike', $like)
                    ->orderBy('name')
                    ->limit(5)
                    ->get();

                $claims = ServiceClaim::with(['product', 'customer'])
                    ->whereHas('customer', fn($c) => $c->where('name', 'ilike', $like))
                    ->orWhereHas('product', fn($p) => $p->where('name', 'ilike', $like))
                    ->latest()
                    ->limit(5)
                    ->get();
            }

            $services = Service::with(['product', 'customer'])
                ->when(! $isAdmin, fn($s) => $s->whereNotNull('received_at'))
                ->where(function ($s) use ($like, $q) {
                    $s->whereHas('product', fn($p) => $p->where('name', 'ilike', $like))
                        ->orWhereHas('customer', fn($c) => $c->where('name', 'ilike', $like));

                    if (ctype_digit($q)) {
                        $s->orWhere('queue_number', (int) $q);
                    }
                })
                ->latest()
                ->limit(5)
                ->get();
        }

        return view('livewire.global-search', [
            'products' => $products,
            'customers' => $customers,
            'claims' => $claims,
            'services' => $services,
            'isAdmin' => $isAdmin,
            'aktif' => mb_strlen($q) >= 2,
        ]);
    }
}

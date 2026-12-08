<?php

namespace App\Livewire\Admin;

use App\Models\Customer;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Customer')]
class CustomerIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $customers = Customer::query()
            ->withCount(['claims', 'services'])
            ->when($this->search !== '', fn ($query) => $query->where(
                fn ($sub) => $sub
                    ->where('name', 'ilike', "%{$this->search}%")
                    ->orWhere('phone', 'ilike', "%{$this->search}%")
                    ->orWhere('email', 'ilike', "%{$this->search}%")
            ))
            ->latest()
            ->paginate(10);

        return view('livewire.admin.customer-index', [
            'customers' => $customers,
            'totalCustomers' => Customer::count(),
        ]);
    }
}

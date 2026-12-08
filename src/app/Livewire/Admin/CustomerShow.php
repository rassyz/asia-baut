<?php

namespace App\Livewire\Admin;

use App\Models\Customer;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Detail Customer')]
class CustomerShow extends Component
{
    public Customer $customer;

    public string $name = '';

    public string $phone = '';

    public ?string $email = null;

    public ?string $address = null;

    public function mount(Customer $customer): void
    {
        $this->customer = $customer;
        $this->name = $customer->name;
        $this->phone = $customer->phone;
        $this->email = $customer->email;
        $this->address = $customer->address;
    }

    public function resetForm(): void
    {
        $this->resetValidation();
        $this->name = $this->customer->name;
        $this->phone = $this->customer->phone;
        $this->email = $this->customer->email;
        $this->address = $this->customer->address;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20', Rule::unique('customers', 'phone')->ignore($this->customer)],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $this->customer->update($validated);

        session()->flash('status', __('Data customer berhasil diperbarui.'));
    }

    public function render()
    {
        $claims = $this->customer->claims()->with('product')->latest()->limit(10)->get();
        $services = $this->customer->services()->with('product')->latest()->limit(10)->get();

        return view('livewire.admin.customer-show', [
            'claims' => $claims,
            'services' => $services,
            'claimsCount' => $this->customer->claims()->count(),
            'servicesCount' => $this->customer->services()->count(),
        ]);
    }
}

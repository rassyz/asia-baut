<?php

namespace App\Livewire\Admin;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Form Staf')]
class StaffForm extends Component
{
    public ?User $user = null;

    public string $name = '';

    public string $email = '';

    public string $role = 'teknisi';

    public string $password = '';

    public string $password_confirmation = '';

    public function mount(?User $user = null): void
    {
        if ($user?->exists) {
            $this->user = $user;
            $this->name = $user->name;
            $this->email = $user->email;
            $this->role = $user->role->value;
        }
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->user)],
            'role' => ['required', Rule::in(array_column(UserRole::cases(), 'value'))],
            // Saat ubah data, kata sandi boleh dikosongkan (tidak berubah).
            'password' => $this->user
                ? ['nullable', 'string', Password::default(), 'confirmed']
                : ['required', 'string', Password::default(), 'confirmed'],
        ];
    }

    public function save(): void
    {
        $data = $this->validate();

        if ($this->user) {
            /** @var User $actor */
            $actor = Auth::user();

            if ($this->user->is($actor) && $data['role'] !== $actor->role->value) {
                $this->addError('role', 'Anda tidak dapat mengubah role akun Anda sendiri.');

                return;
            }

            if ($this->user->isAdmin() && $data['role'] !== UserRole::Admin->value
                && User::where('role', UserRole::Admin->value)->where('is_active', true)->count() <= 1) {
                $this->addError('role', 'Admin aktif terakhir tidak dapat diturunkan role-nya.');

                return;
            }

            $this->user->name = $data['name'];
            $this->user->email = $data['email'];
            $this->user->role = $data['role'];

            if (! empty($data['password'])) {
                $this->user->password = $data['password'];
            }

            $this->user->save();
            session()->flash('status', 'Data staf '.$this->user->name.' diperbarui.');
        } else {
            $newUser = new User;
            $newUser->name = $data['name'];
            $newUser->email = $data['email'];
            $newUser->role = $data['role'];
            $newUser->password = $data['password'];
            // Dibuatkan Admin, jadi email langsung dianggap terverifikasi
            // dan akun langsung aktif — staf dapat login saat itu juga.
            $newUser->email_verified_at = now();
            $newUser->is_active = true;
            $newUser->save();

            session()->flash('status', 'Akun staf '.$data['name'].' dibuat.');
        }

        $this->redirectRoute('admin.staf.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.staff-form', [
            'roles' => UserRole::cases(),
        ]);
    }
}

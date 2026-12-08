<?php

namespace App\Livewire\Public;

use App\Enums\ClaimStatus;
use App\Models\Customer;
use App\Models\Product;
use App\Models\ServiceClaim;
use App\Services\QrCodeService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\WithFileUploads;

#[Layout('layouts.public')]
#[Title('Ajukan Klaim Garansi')]
class ClaimForm extends Component
{
    use WithFileUploads;

    public Product $product;

    public string $name = '';

    public string $phone = '';

    public string $email = '';

    public string $address = '';

    public string $issue_description = '';

    public string $order_id = '';

    public ?TemporaryUploadedFile $purchase_proof = null;

    public ?TemporaryUploadedFile $unboxing_video = null;

    public bool $submitted = false;

    public function mount(string $token): void
    {
        $this->product = Product::query()
            ->where('qr_token', $token)
            ->firstOrFail();
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'issue_description' => ['required', 'string', 'min:10', 'max:2000'],
            'order_id' => ['nullable', 'string', 'max:255'],
            'purchase_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'unboxing_video' => ['nullable', 'file', 'mimes:mp4,mov,webm', 'max:20480'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'phone.required' => 'Nomor HP / WhatsApp wajib diisi.',
            'issue_description.required' => 'Ceritakan keluhan produk Anda.',
            'issue_description.min' => 'Keluhan minimal 10 karakter agar admin paham masalahnya.',
            'purchase_proof.required' => 'Bukti pembelian wajib diunggah (foto nota / invoice).',
            'purchase_proof.mimes' => 'Bukti pembelian harus berupa gambar (JPG/PNG/WebP) atau PDF.',
            'purchase_proof.max' => 'Bukti pembelian maksimal 5 MB.',
            'unboxing_video.mimes' => 'Video unboxing harus berformat MP4, MOV, atau WebM.',
            'unboxing_video.max' => 'Video unboxing maksimal 20 MB.',
        ];
    }

    public function submit(): void
    {
        // Batas pengajuan per IP + produk: 5 klaim berhasil per jam.
        // Mencegah spam klaim & penumpukan berkas dari satu token QR.
        $throttleKey = 'klaim:' . request()->ip() . ':' . $this->product->qr_token;

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $menit = (int) ceil(RateLimiter::availableIn($throttleKey) / 60);
            $this->addError('product', 'Terlalu banyak pengajuan klaim untuk produk ini. Silakan coba lagi dalam ' . $menit . ' menit.');

            return;
        }

        // QR yang belum diaktifkan (produk belum terjual) tidak bisa diklaim.
        if (! $this->product->is_active) {
            $this->addError('product', 'QR produk ini belum diaktifkan. Aktivasi dilakukan toko saat produk dibeli.');

            return;
        }

        // Klaim hanya untuk produk yang garansinya masih aktif.
        if (! $this->product->warrantyIsActive()) {
            $this->addError('product', 'Masa garansi produk ini sudah berakhir.');

            return;
        }

        // Satu produk hanya boleh punya satu proses berjalan: klaim yang
        // menunggu validasi, atau service yang belum selesai/diambil.
        $hasPendingClaim = $this->product->claims()
            ->where('status', ClaimStatus::Menunggu->value)
            ->exists();
        $hasActiveService = $this->product->services()
            ->whereNotIn('status', ['done', 'picked'])
            ->exists();

        if ($hasPendingClaim || $hasActiveService) {
            $this->addError('product', 'Produk ini masih memiliki klaim atau service yang sedang berjalan. Pantau statusnya di halaman produk.');

            return;
        }

        $data = $this->validate();

        // Customer dikenali dari nomor HP: data lama dipakai lagi,
        // data kontak diperbarui mengikuti isian terbaru.
        $customer = Customer::firstOrNew(['phone' => $data['phone']]);
        $customer->fill([
            'name' => $data['name'],
            'email' => $data['email'] === '' ? $customer->email : $data['email'],
            'address' => $data['address'] === '' ? $customer->address : $data['address'],
        ]);
        $customer->save();

        ServiceClaim::create([
            'customer_id' => $customer->id,
            'product_id' => $this->product->id,
            'issue_description' => $data['issue_description'],
            'order_id' => $data['order_id'] === '' ? null : $data['order_id'],
            'purchase_proof_path' => $this->purchase_proof->store('klaim/bukti', 'public'),
            'unboxing_video_path' => $this->unboxing_video?->store('klaim/unboxing', 'public'),
            // status mengikuti bawaan DB: menunggu
        ]);

        RateLimiter::hit($throttleKey, 3600);

        $this->submitted = true;
    }

    public function render(QrCodeService $qr)
    {
        return view('livewire.public.claim-form', [
            'qrSvg' => $qr->productSvg($this->product),
            'product' => $this->product,
            'warrantyActive' => $this->product->warrantyIsActive(),
        ]);
    }
}

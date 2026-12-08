<?php

use App\Livewire\Admin\ClaimIndex;
use App\Livewire\Admin\ClaimShow;
use App\Livewire\Admin\CustomerIndex;
use App\Livewire\Admin\CustomerShow;
use App\Livewire\Admin\ProductForm;
use App\Livewire\Admin\StaffForm;
use App\Livewire\Admin\StaffIndex;
use App\Livewire\Admin\ServiceHistory;
use App\Livewire\Admin\ServiceIndex;
use App\Livewire\Admin\ServiceShow;
use App\Livewire\Dashboard;
use App\Livewire\Admin\ProductIndex;
use App\Livewire\Admin\ProductShow;
use App\Livewire\Public\ClaimForm;
use App\Livewire\Teknisi\QueueBoard;
use App\Livewire\Teknisi\ServiceWork;
use App\Livewire\Public\ProductPage;
use App\Models\Product;
use App\Models\ServiceClaim;
use App\Services\QrCodeService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::view('/', 'welcome')->name('home');

// Halaman publik customer hasil scan QR produk (tanpa login).
// Token QR pada URL adalah satu-satunya kunci aksesnya.
Route::livewire('p/{token}', ProductPage::class)->name('produk.show');
Route::livewire('p/{token}/klaim', ClaimForm::class)->name('produk.klaim');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::livewire('dashboard', Dashboard::class)->name('dashboard');
});

Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::livewire('riwayat', ServiceHistory::class)->name('history');

    Route::livewire('services', ServiceIndex::class)->name('services.index');
    Route::livewire('services/{service}', ServiceShow::class)->name('services.show');

    Route::livewire('claims', ClaimIndex::class)->name('claims.index');
    Route::livewire('claims/{claim}', ClaimShow::class)->name('claims.show');

    Route::get('claims/{claim}/berkas/{jenis}', function (ServiceClaim $claim, string $jenis) {
        $path = match ($jenis) {
            'bukti' => $claim->purchase_proof_path,
            'unboxing' => $claim->unboxing_video_path,
            default => null,
        };

        if (! $path || ! Storage::exists($path)) {
            abort(404);
        }

        return response()->file(Storage::path($path));
    })->name('claims.berkas');

    Route::livewire('customers', CustomerIndex::class)->name('customers.index');
    Route::livewire('customers/{customer}', CustomerShow::class)->name('customers.show');

    Route::livewire('staf', StaffIndex::class)->name('staf.index');
    Route::livewire('staf/buat', StaffForm::class)->name('staf.create');
    Route::livewire('staf/{user}/edit', StaffForm::class)->name('staf.edit');

    Route::livewire('products', ProductIndex::class)->name('products.index');
    Route::livewire('products/create', ProductForm::class)->name('products.create');
    Route::livewire('products/{product}', ProductShow::class)->name('products.show');
    Route::livewire('products/{product}/edit', ProductForm::class)->name('products.edit');

    Route::get('products/{product}/qr.png', function (Product $product, QrCodeService $qr) {
        return response($qr->productPng($product), 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'attachment; filename="qr-' . $product->code . '.png"',
        ]);
    })->name('products.qr-png');

    Route::get('products/{product}/print', function (Product $product, QrCodeService $qr) {
        return view('products.print', [
            'product' => $product,
            'svg' => $qr->productSvg($product, 400),
        ]);
    })->name('products.print');
});

Route::middleware(['auth', 'verified', 'role:teknisi'])->prefix('teknisi')->name('teknisi.')->group(function () {
    Route::livewire('antrean', QueueBoard::class)->name('queue');
    Route::livewire('service/{service}', ServiceWork::class)->name('work');
});

require __DIR__ . '/settings.php';

<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Services\QrCodeService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Imagick;
use ImagickDraw;

class UjiQrCode extends Command
{
    protected $signature = 'qr:uji {kode? : Kode produk yang QR-nya dipakai (bawaan: produk pertama)}';

    protected $description = 'Buat bahan uji kerusakan QR Code level L/M/Q/H untuk pengujian Reed-Solomon (Bab 4).';

    /** Persentase luas area QR yang ditutup blok hitam. */
    private const DAMAGE_PERCENTS = [10, 20, 30, 40];

    /** Posisi blok penutup: tengah dan sudut kiri atas. */
    private const POSITIONS = ['tengah', 'sudut'];

    public function handle(QrCodeService $qr): int
    {
        if (! extension_loaded('imagick')) {
            $this->error('Ekstensi Imagick tidak tersedia di container PHP.');

            return self::FAILURE;
        }

        $product = $this->argument('kode')
            ? Product::where('code', $this->argument('kode'))->first()
            : Product::query()->oldest('id')->first();

        if ($product === null) {
            $this->error('Produk tidak ditemukan. Buat produk dulu atau berikan kode yang benar.');

            return self::FAILURE;
        }

        $payload = url('/p/'.$product->qr_token);
        $dir = 'uji-qr';
        Storage::disk('public')->makeDirectory($dir);

        $rows = [];
        $this->info("Produk: {$product->name} ({$product->code})");
        $this->info("Payload: {$payload}");

        foreach (['L', 'M', 'Q', 'H'] as $level) {
            $original = $qr->png($payload, $level, 640);
            $base = "{$dir}/level-{$level}";
            Storage::disk('public')->put("{$base}-utuh.png", $original);
            $rows[] = [$level, 0, '-', '', ''];

            foreach (self::DAMAGE_PERCENTS as $pct) {
                foreach (self::POSITIONS as $pos) {
                    $damaged = $this->damage($original, $pct, $pos);
                    Storage::disk('public')->put("{$base}-rusak-{$pct}-{$pos}.png", $damaged);
                    $rows[] = [$level, $pct, $pos, '', ''];
                }
            }

            $this->line("Level {$level}: 1 utuh + ".(count(self::DAMAGE_PERCENTS) * count(self::POSITIONS)).' rusak dibuat.');
        }

        // Lembar catat hasil scan (CSV) — kolom Hasil & Catatan diisi manual
        // saat pengujian dengan pemindai HP, menjadi tabel bahan Bab 4.
        $csv = "Level,Persen Kerusakan,Posisi,Hasil Scan (Berhasil/Gagal),Catatan\n";
        foreach ($rows as $row) {
            $csv .= implode(',', $row)."\n";
        }
        Storage::disk('public')->put("{$dir}/lembar-catat.csv", $csv);

        $this->newLine();
        $this->info('Selesai. Berkas ada di storage/app/public/uji-qr/ dan dapat dibuka lewat /storage/uji-qr/.');
        $this->info('Cetak semua PNG pada ukuran sama, scan dengan HP, isi lembar-catat.csv.');

        return self::SUCCESS;
    }

    /**
     * Tutup sebagian area QR dengan blok hitam persegi.
     * Persentase adalah luas area: sisi blok = akar(persen) x sisi QR.
     */
    private function damage(string $pngBlob, int $percent, string $position): string
    {
        $img = new Imagick;
        $img->readImageBlob($pngBlob);

        $w = $img->getImageWidth();
        $h = $img->getImageHeight();
        $side = (int) round(sqrt($percent / 100) * $w);

        if ($position === 'tengah') {
            $x = intdiv($w - $side, 2);
            $y = intdiv($h - $side, 2);
        } else { // sudut kiri atas — menimpa finder pattern
            $x = 0;
            $y = 0;
        }

        $draw = new ImagickDraw;
        $draw->setFillColor('black');
        $draw->rectangle($x, $y, $x + $side, $y + $side);
        $img->drawImage($draw);

        return $img->getImageBlob();
    }
}

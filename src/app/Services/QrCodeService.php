<?php

namespace App\Services;

use App\Models\Product;
use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Renderer\Image\ImagickImageBackEnd;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

/**
 * Pembuat QR Code di atas bacon/bacon-qr-code v3 (sudah terpasang).
 *
 * Inti penerapan Reed-Solomon pada proyek ini: QR Code memang memakai
 * Reed-Solomon sebagai error correction bawaannya. Level yang dipakai
 * produk adalah H (±30% area kode boleh rusak dan kode tetap terbaca),
 * sesuai kolom qr_correction_level pada produk. Method svg()/png()
 * menerima level lain (L/M/Q/H) karena Fase 4.3 membandingkan keempat
 * level itu dalam uji kerusakan.
 */
class QrCodeService
{
    /**
     * Isi QR produk: URL halaman publik produk (Fase 3.2) berdasarkan token.
     */
    public function payload(Product $product): string
    {
        return url('/p/' . $product->qr_token);
    }

    public function svg(string $data, string $level = 'H', int $size = 320): string
    {
        $writer = new Writer(new ImageRenderer(new RendererStyle($size), new SvgImageBackEnd));

        return $writer->writeString($data, 'ISO-8859-1', $this->level($level));
    }

    public function png(string $data, string $level = 'H', int $size = 640): string
    {
        $writer = new Writer(new ImageRenderer(new RendererStyle($size), new ImagickImageBackEnd));

        return $writer->writeString($data, 'ISO-8859-1', $this->level($level));
    }

    public function productSvg(Product $product, int $size = 320): string
    {
        return $this->svg($this->payload($product), $product->qr_correction_level, $size);
    }

    public function productPng(Product $product, int $size = 640): string
    {
        return $this->png($this->payload($product), $product->qr_correction_level, $size);
    }

    private function level(string $level): ErrorCorrectionLevel
    {
        return match (strtoupper($level)) {
            'L' => ErrorCorrectionLevel::L(),
            'M' => ErrorCorrectionLevel::M(),
            'Q' => ErrorCorrectionLevel::Q(),
            default => ErrorCorrectionLevel::H(),
        };
    }
}

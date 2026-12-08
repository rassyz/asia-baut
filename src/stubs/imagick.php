<?php

/*
 * Stub Imagick KHUSUS untuk Intelephense (editor).
 *
 * File ini TIDAK PERNAH dijalankan Laravel: ia berada di luar
 * jalur autoload Composer (bukan di app/, bukan PSR-4), jadi tidak
 * ada risiko bentrok dengan ekstensi Imagick asli di container.
 * Tujuannya hanya memberi tahu editor bahwa class Imagick dan
 * ImagickDraw itu ada, supaya diagnostik "Undefined type" hilang.
 *
 * Hapus file ini bila suatu saat PHP di lingkungan editor sudah
 * memasang ekstensi imagick beneran.
 */

class Imagick
{
    public function readImageBlob(string $image): bool
    {
        return true;
    }

    public function getImageWidth(): int
    {
        return 0;
    }

    public function getImageHeight(): int
    {
        return 0;
    }

    public function drawImage(ImagickDraw $draw): bool
    {
        return true;
    }

    public function getImageBlob(): string
    {
        return '';
    }
}

class ImagickDraw
{
    public function setFillColor(mixed $color): bool
    {
        return true;
    }

    public function rectangle(float $x1, float $y1, float $x2, float $y2): bool
    {
        return true;
    }
}

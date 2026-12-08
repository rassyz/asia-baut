<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\Service;
use App\Models\ServiceClaim;
use App\Models\ServiceStatusHistory;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Dashboard')]
class Dashboard extends Component
{
    public function render()
    {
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
                'aktivitas' => $this->aktivitasTerbaru(),
                'grafik' => $this->grafikBulanIni(),
                'donat' => $this->donatHariIni(),
            ]);
        }

        $heroJob = Service::with(['product', 'customer'])
            ->where('technician_id', $user->id)
            ->where('status', 'progress')
            ->orderBy('received_at')
            ->first()
            ?? Service::with(['product', 'customer'])
            ->where('technician_id', $user->id)
            ->where('status', 'on_hold')
            ->orderBy('received_at')
            ->first();

        $heroWaktu = null;
        $heroWaktuLabel = null;
        if ($heroJob) {
            $statusHero = $heroJob->status instanceof \BackedEnum ? $heroJob->status->value : $heroJob->status;
            $statusDicari = $statusHero === 'progress' ? 'progress' : 'on_hold';
            $heroWaktuLabel = $statusHero === 'progress' ? 'Mulai dikerjakan' : 'Ditahan';
            $heroWaktu = ServiceStatusHistory::where('service_id', $heroJob->id)
                ->where('to_status', $statusDicari)
                ->latest()
                ->first()?->created_at ?? $heroJob->updated_at;
        }

        $antreanAktif = Service::with(['product', 'customer'])
            ->whereNotNull('received_at')
            ->whereIn('status', ['waiting', 'progress', 'on_hold'])
            ->orderBy('received_at');

        return view('livewire.dashboard', [
            'user' => $user,
            'stats' => [
                'sedang_saya_kerjakan' => Service::where('technician_id', $user->id)
                    ->whereIn('status', ['progress', 'on_hold'])->count(),
                'antrean_menunggu' => Service::where('status', 'waiting')
                    ->whereNotNull('received_at')->count(),
                'ditahan' => Service::where('technician_id', $user->id)
                    ->where('status', 'on_hold')->count(),
                'selesai_oleh_saya_bulan_ini' => Service::where('technician_id', $user->id)
                    ->whereNotNull('completed_at')
                    ->whereMonth('completed_at', now()->month)
                    ->whereYear('completed_at', now()->year)->count(),
            ],
            'heroJob' => $heroJob,
            'heroWaktu' => $heroWaktu,
            'heroWaktuLabel' => $heroWaktuLabel,
            'antreanSaya' => (clone $antreanAktif)->limit(4)->get(),
            'antreanAktifTotal' => (clone $antreanAktif)->count(),
            'nextInQueue' => Service::with(['product', 'customer'])
                ->where('status', 'waiting')
                ->whereNotNull('received_at')
                ->orderBy('received_at')
                ->first(),
            'aktivitas' => $this->aktivitasTerbaru($user->id),
        ]);
    }

    /**
     * Lima riwayat status terakhir sebagai daftar aktivitas dashboard.
     * Bila $olehUser diisi, hanya perubahan yang dilakukan user itu.
     */
    private function aktivitasTerbaru(?int $olehUser = null): array
    {
        $query = ServiceStatusHistory::with(['service.product'])->latest()->limit(5);
        if ($olehUser !== null) {
            $query->where('changed_by', $olehUser);
        }

        return $query->get()->map(function (ServiceStatusHistory $h) {
            $ke = $h->to_status instanceof \BackedEnum ? $h->to_status->value : $h->to_status;
            $dari = $h->from_status instanceof \BackedEnum ? $h->from_status->value : $h->from_status;
            $produk = $h->service?->product?->name ?? '-';

            [$ikon, $tint, $teks] = match ($ke) {
                'waiting' => ['qr_code_scanner', 'ib-orange-tint', 'Barang diterima — ' . $produk],
                'progress' => $dari === 'on_hold'
                    ? ['play_circle', 'ib-orange-tint', 'Pengerjaan dilanjutkan — ' . $produk]
                    : ['handyman', 'ib-amber-tint', 'Mulai dikerjakan — ' . $produk],
                'on_hold' => ['pause_circle', 'ib-amber-tint', 'Pengerjaan ditahan — ' . $produk],
                'done' => ['check_circle', 'ib-green-tint', 'Pengerjaan selesai — ' . $produk],
                'picked' => ['check_circle', 'ib-green-tint', 'Barang diambil customer — ' . $produk],
                default => ['history', 'ib-dark', 'Status berubah — ' . $produk],
            };

            return [
                'ikon' => $ikon,
                'tint' => $tint,
                'teks' => $teks,
                'waktu' => $h->created_at?->diffForHumans(),
            ];
        })->all();
    }

    /**
     * Seri harian bulan berjalan (dihitung sampai hari ini):
     * Masuk = barang diterima fisik (received_at), Selesai = completed_at.
     * Mengembalikan path SVG siap gambar untuk viewBox 560x150.
     */
    private function grafikBulanIni(): array
    {
        $now = now();
        $awal = $now->copy()->startOfMonth();
        $hariBerjalan = (int) $now->format('j');

        $hitungPerHari = function ($kolom) use ($awal, $now, $hariBerjalan) {
            $perHari = array_fill(1, $hariBerjalan, 0);
            Service::whereNotNull($kolom)
                ->whereBetween($kolom, [$awal, $now])
                ->pluck($kolom)
                ->each(function ($waktu) use (&$perHari) {
                    $perHari[(int) $waktu->format('j')]++;
                });

            return $perHari;
        };

        $masuk = $hitungPerHari('received_at');
        $selesai = $hitungPerHari('completed_at');

        $tertinggi = max(1, max($masuk), max($selesai));
        $maks = max(10, (int) (ceil($tertinggi / 10) * 10));

        $titik = function (array $perHari) use ($maks, $hariBerjalan) {
            $hasil = [];
            foreach ($perHari as $hari => $nilai) {
                $x = $hariBerjalan <= 1 ? 0.0 : ($hari - 1) / ($hariBerjalan - 1) * 560;
                $y = 148 - ($nilai / $maks) * 136;
                $hasil[] = [$x, $y];
            }
            if (count($hasil) === 1) {
                $hasil[] = [$hasil[0][0] + 12, $hasil[0][1]];
            }

            return $hasil;
        };

        $titikMasuk = $titik($masuk);
        $jalurMasuk = $this->jalurHalus($titikMasuk);
        $jalurSelesai = $this->jalurHalus($titik($selesai));
        $areaMasuk = $jalurMasuk . ' L' . $this->angka(end($titikMasuk)[0]) . ',150 L0,150 Z';

        $hariPuncak = array_search(max($masuk), $masuk);
        $puncak = null;
        if (max($masuk) > 0) {
            [$px, $py] = $titikMasuk[$hariPuncak - 1];
            $puncak = [
                'nilai' => max($masuk),
                'kiri' => round($px / 560 * 100, 1),
                'atas' => round($py / 150 * 100, 1),
                'x' => $this->angka($px),
                'y' => $this->angka($py),
            ];
        }

        $labelHari = [];
        foreach (array_unique([1, 8, 15, 22, $hariBerjalan]) as $d) {
            if ($d <= $hariBerjalan) {
                $labelHari[] = $now->copy()->setDay($d)->format('M j');
            }
        }

        return [
            'jalurMasuk' => $jalurMasuk,
            'jalurSelesai' => $jalurSelesai,
            'areaMasuk' => $areaMasuk,
            'puncak' => $puncak,
            'tiks' => [round($maks), round($maks * 0.75), round($maks * 0.5), round($maks * 0.25), 0],
            'labelHari' => $labelHari,
        ];
    }

    /** Path SVG halus (Catmull-Rom -> Bezier) dari daftar titik [x, y]. */
    private function jalurHalus(array $titik): string
    {
        $n = count($titik);
        $d = 'M' . $this->angka($titik[0][0]) . ',' . $this->angka($titik[0][1]);
        for ($i = 0; $i < $n - 1; $i++) {
            $p0 = $titik[$i - 1] ?? $titik[$i];
            $p1 = $titik[$i];
            $p2 = $titik[$i + 1];
            $p3 = $titik[$i + 2] ?? $p2;
            $c1x = $p1[0] + ($p2[0] - $p0[0]) / 6;
            $c1y = $p1[1] + ($p2[1] - $p0[1]) / 6;
            $c2x = $p2[0] - ($p3[0] - $p1[0]) / 6;
            $c2y = $p2[1] - ($p3[1] - $p1[1]) / 6;
            $d .= ' C' . $this->angka($c1x) . ',' . $this->angka($c1y) . ' ' . $this->angka($c2x) . ',' . $this->angka($c2y) . ' ' . $this->angka($p2[0]) . ',' . $this->angka($p2[1]);
        }

        return $d;
    }

    private function angka(float $v): string
    {
        return number_format($v, 1, '.', '');
    }

    /**
     * Donat antrean hari ini: service yang diterima fisik hari ini,
     * dipecah Selesai (done+picked) / Proses (progress+on_hold) / Sisa (waiting).
     * Angka tengah = nomor antrean yang sedang berjalan.
     */
    private function donatHariIni(): array
    {
        $dasar = Service::whereNotNull('received_at')->whereDate('received_at', today());
        $selesai = (clone $dasar)->whereIn('status', ['done', 'picked'])->count();
        $proses = (clone $dasar)->whereIn('status', ['progress', 'on_hold'])->count();
        $sisa = (clone $dasar)->where('status', 'waiting')->count();
        $total = $selesai + $proses + $sisa;

        $berjalan = (clone $dasar)->where('status', 'progress')->orderBy('received_at')->first()
            ?? (clone $dasar)->where('status', 'waiting')->orderBy('received_at')->first();

        $keliling = 402.12;
        $lenSelesai = $total > 0 ? $selesai / $total * $keliling : 0.0;
        $lenProses = $total > 0 ? $proses / $total * $keliling : 0.0;

        return [
            'total' => $total,
            'selesai' => $selesai,
            'proses' => $proses,
            'sisa' => $sisa,
            'lenSelesai' => round($lenSelesai, 1),
            'lenProses' => round($lenProses, 1),
            'offProses' => round(-$lenSelesai, 1),
            'keliling' => $keliling,
            'pusat' => $berjalan ? str_pad($berjalan->queue_number, 3, '0', STR_PAD_LEFT) : '—',
        ];
    }
}

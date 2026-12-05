<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Playstation;
use App\Models\Transaksi;
use App\Support\Branding;

class LandingController extends Controller
{
    /** Landing page publik: membaca unit dan menu terbaru dari database. */
    public function index()
    {
        $units = Playstation::orderBy('Type')->orderBy('no_seri')->get();
        $menus = Menu::tersedia()->orderBy('kategori')->orderBy('nama')->get();

        $grouped = $units->groupBy(fn ($unit) => $this->categoryKey($unit->Type));

        // Gunakan array biasa agar modifikasi per kategori tersimpan dengan benar,
        // lalu dibungkus Collection saat dikirim ke view.
        $categories = [
            [
                'key' => 'ps4',
                'label' => 'PlayStation 4',
                'short' => 'PS4',
                'description' => 'Pilihan hemat untuk main bareng teman. Koleksi game seru dengan unit yang nyaman.',
            ],
            [
                'key' => 'ps5',
                'label' => 'PlayStation 5',
                'short' => 'PS5',
                'description' => 'Grafis next-gen, loading cepat, dan pengalaman bermain premium di ruang yang nyaman.',
            ],
        ];

        foreach ($categories as $index => $category) {
            $categoryUnits = $grouped->get($category['key'], collect());
            $categories[$index]['units'] = $categoryUnits;
            $categories[$index]['min_harga'] = $categoryUnits->min('harga_sewa');
            $categories[$index]['paket'] = $this->pricingFor($categoryUnits->min('harga_sewa'));
        }

        // Tipe unit lain (jika ada) tetap ditampilkan agar data dashboard tidak tersembunyi.
        foreach ($grouped as $key => $group) {
            if (in_array($key, ['ps4', 'ps5'], true)) {
                continue;
            }

            $categories[] = [
                'key' => $key,
                'label' => $group->first()->Type,
                'short' => strtoupper($group->first()->Type),
                'description' => 'Unit PlayStation yang tersedia di Ronda Game House.',
                'units' => $group,
                'min_harga' => $group->min('harga_sewa'),
                'paket' => $this->pricingFor($group->min('harga_sewa')),
            ];
        }

        $categories = collect($categories);

        $waKasir = preg_replace('/\D/', '', (string) config('psone.wa_kasir'));
        $waUrl = $waKasir
            ? 'https://wa.me/' . $waKasir . '?text=' . rawurlencode('Halo ' . config('psone.nama_usaha') . ', saya ingin bertanya tentang rental PlayStation.')
            : null;

        $alamat = (string) config('psone.alamat');

        return view('landing.index', [
            'logoUrl' => Branding::logoUrl(),
            'categories' => $categories,
            'menus' => $menus,
            'menuGroups' => $menus->groupBy('kategori'),
            'totalUnits' => $units->count(),
            'totalMenus' => $menus->count(),
            'waKasir' => $waKasir,
            'waUrl' => $waUrl,
            'alamat' => $alamat,
            'mapsUrl' => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($alamat),
            'instagram' => (string) config('psone.instagram'),
            'jamOperasional' => config('psone.jam_buka_label') . ' – ' . config('psone.jam_tutup_label') . ' WIB',
            'jamBooking' => config('psone.jam_buka_label') . ' – 24.00 WIB',
        ]);
    }

    /** Harga paket dihitung memakai logika yang sama dengan TransaksiComponent. */
    private function pricingFor(?int $tarif): array
    {
        if (!$tarif) {
            return [];
        }

        $jamHemat = (int) config('psone.paket_hemat_jam', 3);
        $diskon = (int) config('psone.paket_hemat_diskon', 15);
        $hargaHemat = Transaksi::hargaSewa('paket_3_jam', $jamHemat, $tarif);

        return [
            [
                'label' => 'Reguler',
                'price' => 'Rp ' . number_format($tarif, 0, ',', '.') . ' / jam',
                'note' => 'Bayar sesuai durasi main.',
            ],
            [
                'label' => 'Paket Hemat',
                'price' => 'Rp ' . number_format($hargaHemat, 0, ',', '.') . ' / ' . $jamHemat . ' jam',
                'note' => 'Hemat ' . $diskon . '% untuk sesi lebih lama.',
            ],
            [
                'label' => 'Open Time',
                'price' => 'Rp ' . number_format($tarif, 0, ',', '.') . ' / jam',
                'note' => 'Dihitung saat sesi selesai.',
            ],
        ];
    }

    private function categoryKey(string $type): string
    {
        $normalized = strtoupper(preg_replace('/[^a-z0-9]/i', '', $type));

        if (str_contains($normalized, 'PS5') || str_contains($normalized, 'PLAYSTATION5')) {
            return 'ps5';
        }

        if (str_contains($normalized, 'PS4') || str_contains($normalized, 'PLAYSTATION4')) {
            return 'ps4';
        }

        return 'other-' . (strtolower(preg_replace('/[^a-z0-9]+/i', '-', $type)) ?: 'unit');
    }
}

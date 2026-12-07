<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class MenuSeeder extends Seeder
{
    /**
     * Menu default yang tersedia saat aplikasi di-seed.
     * Aman dijalankan berulang kali: nama menu dipakai sebagai kunci,
     * sehingga data yang sudah ada (termasuk perubahan kasir) tidak ditimpa.
     */
    public function run(): void
    {
        foreach (self::defaultMenus() as $menu) {
            $this->buatFotoMenu($menu['foto'], $menu['nama'], $menu['warna']);
            unset($menu['warna']);

            Menu::firstOrCreate(['nama' => $menu['nama']], $menu);
        }
    }

    /**
     * Kategori mengikuti enum tabel menu (makanan/minuman); "Snack"
     * pada data contoh dipetakan ke "makanan" agar sesuai skema lama.
     */
    private static function defaultMenus(): array
    {
        return [
            [
                'foto' => 'default-nasi-goreng.svg',
                'nama' => 'Nasi Goreng',
                'kategori' => 'makanan',
                'deskripsi' => 'Nasi goreng spesial dengan telur dan bumbu pilihan',
                'harga' => 18000,
                'stok' => 20,
                'status' => true,
                'warna' => '#8a5a2b',
            ],
            [
                'foto' => 'default-mie-goreng.svg',
                'nama' => 'Mie Goreng',
                'kategori' => 'makanan',
                'deskripsi' => 'Mie goreng dengan telur dan sayuran',
                'harga' => 15000,
                'stok' => 20,
                'status' => true,
                'warna' => '#b45309',
            ],
            [
                'foto' => 'default-kentang-goreng.svg',
                'nama' => 'Kentang Goreng',
                'kategori' => 'makanan',
                'deskripsi' => 'Kentang goreng renyah',
                'harga' => 12000,
                'stok' => 25,
                'status' => true,
                'warna' => '#ca8a04',
            ],
            [
                'foto' => 'default-kopi-susu.svg',
                'nama' => 'Kopi Susu',
                'kategori' => 'minuman',
                'deskripsi' => 'Kopi susu dengan rasa creamy',
                'harga' => 12000,
                'stok' => 20,
                'status' => true,
                'warna' => '#6b4f3a',
            ],
            [
                'foto' => 'default-es-teh.svg',
                'nama' => 'Es Teh',
                'kategori' => 'minuman',
                'deskripsi' => 'Teh manis dingin menyegarkan',
                'harga' => 5000,
                'stok' => 30,
                'status' => true,
                'warna' => '#0f766e',
            ],
        ];
    }

    /** Foto default (SVG) disimpan di disk public, sama seperti seeder PlayStation. */
    private function buatFotoMenu(string $file, string $nama, string $warna): void
    {
        $label = htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');
        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="600" height="400" viewBox="0 0 600 400">
  <rect width="600" height="400" fill="{$warna}"/>
  <circle cx="300" cy="150" r="74" fill="#ffffff" fill-opacity="0.14"/>
  <text x="300" y="128" font-family="Arial, Helvetica, sans-serif" font-size="54" font-weight="bold" fill="#ffffff" text-anchor="middle">RGH</text>
  <text x="300" y="245" font-family="Arial, Helvetica, sans-serif" font-size="40" font-weight="bold" fill="#ffffff" text-anchor="middle">{$label}</text>
  <text x="300" y="292" font-family="Arial, Helvetica, sans-serif" font-size="24" fill="#ffffff" fill-opacity="0.8" text-anchor="middle">Menu</text>
</svg>
SVG;
        Storage::disk('public')->put('menu/' . $file, $svg);
    }
}

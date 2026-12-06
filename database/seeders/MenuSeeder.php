<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class MenuSeeder extends Seeder
{
    /**
     * Menu makanan & minuman default (6 menu).
     * Aman dijalankan berulang kali: menu dengan nama yang sama tidak dibuat ganda
     * dan tidak ditimpa. Harga & stok bisa diubah kasir lewat menu Menu.
     */
    public function run(): void
    {
        $daftar = [
            ['nama' => 'Indomie Goreng Telur', 'kategori' => 'makanan', 'deskripsi' => 'Mi goreng dengan telur mata sapi.', 'harga' => 12000, 'stok' => 50, 'warna' => '#d97706', 'label' => 'Indomie'],
            ['nama' => 'Nasi Goreng Spesial', 'kategori' => 'makanan', 'deskripsi' => 'Nasi goreng dengan telur dan ayam suwir.', 'harga' => 15000, 'stok' => 30, 'warna' => '#b45309', 'label' => 'Nasi Goreng'],
            ['nama' => 'Kentang Goreng', 'kategori' => 'makanan', 'deskripsi' => 'Kentang goreng renyah dengan saus sambal.', 'harga' => 10000, 'stok' => 40, 'warna' => '#ca8a04', 'label' => 'Kentang'],
            ['nama' => 'Es Teh Manis', 'kategori' => 'minuman', 'deskripsi' => 'Teh manis dingin.', 'harga' => 5000, 'stok' => 100, 'warna' => '#92400e', 'label' => 'Es Teh'],
            ['nama' => 'Kopi Susu', 'kategori' => 'minuman', 'deskripsi' => 'Kopi susu dingin.', 'harga' => 10000, 'stok' => 60, 'warna' => '#78350f', 'label' => 'Kopi Susu'],
            ['nama' => 'Air Mineral', 'kategori' => 'minuman', 'deskripsi' => 'Air mineral botol 600 ml.', 'harga' => 4000, 'stok' => 120, 'warna' => '#0284c7', 'label' => 'Air Mineral'],
        ];

        foreach ($daftar as $d) {
            if (Menu::where('nama', $d['nama'])->exists()) {
                continue;
            }

            $warna = $d['warna'];
            $label = $d['label'];
            unset($d['warna'], $d['label']);

            Menu::create($d + [
                'status' => true,
                'foto' => $this->buatFotoPlaceholder($label, $warna),
            ]);
        }
    }

    /** Foto placeholder (SVG); kasir bisa menggantinya lewat Edit. */
    private function buatFotoPlaceholder(string $label, string $warna): string
    {
        $nama = 'default-' . strtolower(str_replace(' ', '-', $label)) . '.svg';
        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="600" height="400" viewBox="0 0 600 400">
  <rect width="600" height="400" fill="{$warna}"/>
  <text x="300" y="225" font-family="Arial, Helvetica, sans-serif" font-size="64" font-weight="bold" fill="#ffffff" text-anchor="middle">{$label}</text>
</svg>
SVG;
        Storage::disk('public')->put('menu/' . $nama, $svg);

        return $nama;
    }
}

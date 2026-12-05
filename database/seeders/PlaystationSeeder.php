<?php

namespace Database\Seeders;

use App\Models\Playstation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PlaystationSeeder extends Seeder
{
    /**
     * Jenis Playstation default yang tersedia (minimal 4).
     * Aman dijalankan berulang kali (tidak membuat data ganda).
     * Harga & fasilitas bisa diubah kasir lewat menu Playstation.
     */
    public function run(): void
    {
        $kasir = User::firstOrCreate(
            ['email' => 'kasir@psone.test'],
            [
                'name' => 'Kasir PS ONE',
                'password' => Hash::make('kasir12345'),
                'alamat' => '-',
                'no_telp' => '-',
                'role' => 'kasir',
                'status' => 1,
            ]
        );

        $daftar = [
            [
                'Type' => 'PS3',
                'no_seri' => '01',
                'harga_sewa' => 5000,
                'fasilitas' => 'Ruang AC, TV 32 Inch, 2 Stik',
                'daftar_game' => 'FIFA 14, PES 2014, GTA V, God of War 3',
                'warna' => '#4b5563',
            ],
            [
                'Type' => 'PS4',
                'no_seri' => '01',
                'harga_sewa' => 7000,
                'fasilitas' => 'Ruang AC, TV 43 Inch, 2 Stik',
                'daftar_game' => 'FC 25, eFootball, GTA V, Tekken 7',
                'warna' => '#2563eb',
            ],
            [
                'Type' => 'PS4 Pro',
                'no_seri' => '01',
                'harga_sewa' => 9000,
                'fasilitas' => 'Ruang AC, TV 50 Inch 4K, 2 Stik',
                'daftar_game' => 'FC 25, eFootball, God of War, Spider-Man',
                'warna' => '#7c3aed',
            ],
            [
                'Type' => 'PS5',
                'no_seri' => '01',
                'harga_sewa' => 12000,
                'fasilitas' => 'Ruang AC VIP, TV 55 Inch 4K, 2 Stik DualSense',
                'daftar_game' => 'FC 26, eFootball, Tekken 8, Mortal Kombat 1',
                'warna' => '#0f172a',
            ],
        ];

        foreach ($daftar as $d) {
            $warna = $d['warna'];
            unset($d['warna']);

            $unit = Playstation::where('Type', $d['Type'])->where('no_seri', $d['no_seri'])->first();
            if ($unit) {
                continue; // sudah ada, jangan ditimpa (kasir mungkin sudah mengubah datanya)
            }

            Playstation::create($d + [
                'user_id' => $kasir->id,
                'foto' => $this->buatFotoPlaceholder($d['Type'], $warna),
            ]);
        }
    }

    /** Foto placeholder (SVG) supaya tampilan unit tidak kosong; kasir bisa menggantinya lewat Edit. */
    private function buatFotoPlaceholder(string $type, string $warna): string
    {
        $nama = 'default-' . strtolower(str_replace(' ', '-', $type)) . '.svg';
        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="600" height="400" viewBox="0 0 600 400">
  <rect width="600" height="400" fill="{$warna}"/>
  <text x="300" y="215" font-family="Arial, Helvetica, sans-serif" font-size="96" font-weight="bold" fill="#ffffff" text-anchor="middle">{$type}</text>
  <text x="300" y="275" font-family="Arial, Helvetica, sans-serif" font-size="28" fill="#ffffff" fill-opacity="0.8" text-anchor="middle">PlayStation</text>
</svg>
SVG;
        Storage::disk('public')->put('playstation/' . $nama, $svg);

        return $nama;
    }
}

<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Playstation;
use Database\Seeders\MenuSeeder;
use Database\Seeders\PlaystationSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DefaultDataSeederTest extends TestCase
{
    use DatabaseTransactions;

    public function test_playstation_seeder_is_repeatable_and_exposes_default_types(): void
    {
        $types = PlaystationSeeder::types();

        $this->assertSame(['PS3', 'PS4', 'PS4 Pro', 'PS5'], $types);

        $this->seed(PlaystationSeeder::class);
        $this->seed(PlaystationSeeder::class);

        foreach ($types as $type) {
            $this->assertSame(
                1,
                Playstation::where('Type', $type)->where('no_seri', '01')->count()
            );
        }

        $this->assertTrue(Storage::disk('public')->exists('playstation/default-ps5.svg'));
    }

    public function test_menu_seeder_creates_photos_and_does_not_duplicate_on_rerun(): void
    {
        $defaults = [
            ['nama' => 'Nasi Goreng', 'kategori' => 'makanan', 'deskripsi' => 'Nasi goreng spesial dengan telur dan bumbu pilihan', 'harga' => 18000, 'stok' => 20, 'status' => 1, 'foto' => 'default-nasi-goreng.svg'],
            ['nama' => 'Mie Goreng', 'kategori' => 'makanan', 'deskripsi' => 'Mie goreng dengan telur dan sayuran', 'harga' => 15000, 'stok' => 20, 'status' => 1, 'foto' => 'default-mie-goreng.svg'],
            ['nama' => 'Kentang Goreng', 'kategori' => 'makanan', 'deskripsi' => 'Kentang goreng renyah', 'harga' => 12000, 'stok' => 25, 'status' => 1, 'foto' => 'default-kentang-goreng.svg'],
            ['nama' => 'Kopi Susu', 'kategori' => 'minuman', 'deskripsi' => 'Kopi susu dengan rasa creamy', 'harga' => 12000, 'stok' => 20, 'status' => 1, 'foto' => 'default-kopi-susu.svg'],
            ['nama' => 'Es Teh', 'kategori' => 'minuman', 'deskripsi' => 'Teh manis dingin menyegarkan', 'harga' => 5000, 'stok' => 30, 'status' => 1, 'foto' => 'default-es-teh.svg'],
        ];

        $this->seed(MenuSeeder::class);
        $this->seed(MenuSeeder::class);

        foreach ($defaults as $default) {
            $this->assertDatabaseHas('menu', $default);
            $this->assertTrue(Storage::disk('public')->exists('menu/' . $default['foto']));
        }

        $this->assertSame(
            count($defaults),
            Menu::whereIn('nama', array_column($defaults, 'nama'))->count()
        );

        $this->get('/')
            ->assertOk()
            ->assertSee(Storage::url('menu/default-nasi-goreng.svg'), false);
    }
}

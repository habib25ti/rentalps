<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class LandingSmokeTest extends TestCase
{
    public function test_guest_can_open_landing_page(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee(config('psone.nama_usaha'), false);
    }

    public function test_guest_is_redirected_from_protected_pages(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/transaksi')->assertRedirect('/login');
        $this->get('/playstation')->assertRedirect('/login');
        $this->get('/pengaturan')->assertRedirect('/login');
    }

    public function test_public_pages_are_reachable_without_login(): void
    {
        $this->get('/jadwal')->assertStatus(200);
        $this->get('/katalog')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
        $this->get('/register')->assertStatus(200);
    }

    public function test_cashier_can_open_dashboard_and_brand_settings(): void
    {
        $kasir = User::where('role', 'kasir')->first();

        if (!$kasir) {
            $this->markTestSkipped('Tidak ada user kasir pada database.');
        }

        $this->actingAs($kasir)->get('/dashboard')->assertStatus(200);
        $this->actingAs($kasir)->get('/pengaturan')->assertStatus(200);
        $this->actingAs($kasir)->get('/playstation')->assertStatus(200);
        $this->actingAs($kasir)->get('/menu')->assertStatus(200);
        $this->actingAs($kasir)->get('/transaksi')->assertStatus(200);
        $this->actingAs($kasir)->get('/laporan')->assertStatus(200);
    }

    public function test_customer_can_open_dashboard(): void
    {
        $pelanggan = User::where('role', 'pelanggan')->first();

        if (!$pelanggan) {
            $this->markTestSkipped('Tidak ada user pelanggan pada database.');
        }

        $this->actingAs($pelanggan)->get('/dashboard')->assertStatus(200);
    }
}

<?php

namespace Tests\Feature;

use App\Livewire\LihatComponent;
use App\Livewire\PlaystationComponent;
use App\Livewire\TransaksiComponent;
use App\Models\Playstation;
use App\Models\Transaksi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class CustomerRentalFlowTest extends TestCase
{
    use DatabaseTransactions;

    private function pelanggan(string $label = 'QA Pelanggan'): User
    {
        return User::create([
            'name' => $label,
            'email' => 'qa-customer-' . uniqid() . '@example.test',
            'password' => Hash::make('rahasia123'),
            'alamat' => 'Jl. QA',
            'no_telp' => '0812' . random_int(100000, 999999),
            'role' => 'pelanggan',
            'status' => '1',
        ]);
    }

    private function kasir(): User
    {
        $kasir = User::where('role', 'kasir')->first();

        if ($kasir) {
            return $kasir;
        }

        return User::create([
            'name' => 'QA Kasir',
            'email' => 'qa-kasir-' . uniqid() . '@example.test',
            'password' => Hash::make('rahasia123'),
            'alamat' => '-',
            'no_telp' => '-',
            'role' => 'kasir',
            'status' => '1',
        ]);
    }

    private function unit(string $type = 'PS5', int $harga = 15000): Playstation
    {
        return Playstation::create([
            'user_id' => $this->kasir()->id,
            'Type' => $type,
            'no_seri' => 'QA-' . uniqid(),
            'foto' => 'qa.jpg',
            'harga_sewa' => $harga,
            'fasilitas' => 'AC, TV',
            'daftar_game' => 'FC26',
        ]);
    }

    private function booking(User $user, Playstation $unit, array $attributes = []): Transaksi
    {
        $mulai = isset($attributes['waktu_mulai'])
            ? Carbon::parse($attributes['waktu_mulai'])
            : today()->addDay()->setTime(10, 0);
        $selesai = isset($attributes['waktu_selesai'])
            ? Carbon::parse($attributes['waktu_selesai'])
            : $mulai->copy()->addHour();

        return Transaksi::create(array_merge([
            'user_id' => $user->id,
            'playstation_id' => $unit->id,
            'paket' => 'reguler',
            'nama' => $user->name,
            'no_telp' => $user->no_telp,
            'tanggal_Pemesanan' => $mulai->toDateString(),
            'waktu_mulai' => $mulai->toDateTimeString(),
            'waktu_selesai' => $selesai->toDateTimeString(),
            'durasi_jam' => 1,
            'Total_harga' => (int) $unit->harga_sewa,
            'total_addon' => 0,
            'status' => 'proses',
        ], $attributes));
    }

    public function test_customer_dashboard_is_personal_and_does_not_render_the_slot_board(): void
    {
        $pelanggan = $this->pelanggan();
        $unit = $this->unit();

        $this->booking($pelanggan, $unit, ['status' => 'proses']);
        $this->booking($pelanggan, $unit, ['status' => 'selesai', 'waktu_mulai' => today()->subDay()->setTime(10, 0), 'waktu_selesai' => today()->subDay()->setTime(11, 0)]);
        $this->booking($pelanggan, $unit, ['status' => 'batal']);

        $response = $this->actingAs($pelanggan)->get('/dashboard');

        $response->assertOk()
            ->assertSee('Halo, ' . $pelanggan->name)
            ->assertSee('Jelajahi PlayStation')
            ->assertSee('Total Rental')
            ->assertSee('Booking Aktif')
            ->assertSee('Rental Selesai')
            ->assertSee('Lihat Semua Riwayat')
            ->assertDontSee('Live Slot Board');

        $response->assertViewHas('totalRental', 2);
        $response->assertViewHas('bookingAktif', 1);
        $response->assertViewHas('rentalSelesai', 1);
        $response->assertViewHas('recentRentals', fn($recent) => $recent->count() === 3);
    }

    public function test_customer_dashboard_empty_state_links_to_playstation(): void
    {
        $pelanggan = $this->pelanggan();

        $this->actingAs($pelanggan)->get('/dashboard')
            ->assertOk()
            ->assertSee('Belum ada riwayat rental')
            ->assertSee(route('playstation'), false);
    }

    public function test_customer_playstation_page_shows_cards_including_unavailable_units(): void
    {
        $pelanggan = $this->pelanggan();
        $tersedia = $this->unit('PS5');
        $terpakai = $this->unit('PS4');

        $this->booking($pelanggan, $terpakai, [
            'status' => 'main',
            'waktu_mulai' => now()->subHour()->toDateTimeString(),
            'waktu_selesai' => now()->addHour()->toDateTimeString(),
        ]);

        $this->actingAs($pelanggan)->get('/playstation')
            ->assertOk()
            ->assertSee($tersedia->no_seri)
            ->assertSee($terpakai->no_seri)
            ->assertSee('Booking Sekarang')
            ->assertSee('Sedang Dipakai')
            ->assertSee('Fasilitas');
    }

    public function test_customer_booking_modal_is_preselected_from_a_playstation_card(): void
    {
        $pelanggan = $this->pelanggan();
        $unit = $this->unit();

        $this->actingAs($pelanggan);

        Livewire::test(PlaystationComponent::class)
            ->call('bukaBooking', $unit->id)
            ->assertDispatched('buka-booking');

        Livewire::test(TransaksiComponent::class)
            ->call('bukaBooking', $unit->id)
            ->assertSet('addPage', true)
            ->assertSet('playstation_id', $unit->id)
            ->assertSet('langkah', 1)
            ->assertSee('Formulir Booking')
            ->assertSee($unit->no_seri);
    }

    public function test_booking_uses_existing_price_logic_and_belongs_to_the_authenticated_customer(): void
    {
        $pelanggan = $this->pelanggan();
        $unit = $this->unit('PS5', 15000);
        $buka = (int) config('psone.jam_buka', 10);

        $this->actingAs($pelanggan);

        Livewire::test(TransaksiComponent::class)
            ->call('bukaBooking', $unit->id)
            ->set('tanggal_Pemesanan', today()->addDay()->toDateString())
            ->set('jam_mulai', $buka)
            ->set('durasi_jam', 2)
            ->call('lanjut')
            ->assertSet('langkah', 2)
            ->assertHasNoErrors()
            ->set('nama', 'Nama Pemesan')
            ->set('no_telp', '081234567890')
            ->call('store')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('transaksi', [
            'user_id' => $pelanggan->id,
            'playstation_id' => $unit->id,
            'status' => 'proses',
            'paket' => 'reguler',
            'durasi_jam' => 2,
            'Total_harga' => 2 * 15000,
        ]);
        $this->assertSame(1, Transaksi::where('user_id', $pelanggan->id)->count());
    }

    public function test_booking_is_rejected_when_the_slot_overlaps_an_existing_booking(): void
    {
        $pelanggan = $this->pelanggan();
        $lain = $this->pelanggan('QA Lain');
        $unit = $this->unit('PS5', 15000);
        $buka = (int) config('psone.jam_buka', 10);
        $mulai = today()->addDay()->setTime($buka, 0);

        $this->booking($lain, $unit, [
            'status' => 'dikonfirmasi',
            'waktu_mulai' => $mulai->toDateTimeString(),
            'waktu_selesai' => $mulai->copy()->addHours(2)->toDateTimeString(),
        ]);

        $this->actingAs($pelanggan);

        Livewire::test(TransaksiComponent::class)
            ->call('bukaBooking', $unit->id)
            ->set('tanggal_Pemesanan', $mulai->toDateString())
            ->set('jam_mulai', $buka)
            ->set('durasi_jam', 1)
            ->set('paket', 'reguler')
            ->set('nama', 'Nama Pemesan')
            ->set('no_telp', '081234567890')
            ->call('store');

        $this->assertSame(0, Transaksi::where('user_id', $pelanggan->id)->count());
    }

    public function test_booking_is_rejected_when_the_unit_is_currently_in_use(): void
    {
        $pelanggan = $this->pelanggan();
        $lain = $this->pelanggan('QA Lain');
        $unit = $this->unit('PS5');

        $this->booking($lain, $unit, [
            'status' => 'main',
            'waktu_mulai' => now()->subHour()->toDateTimeString(),
            'waktu_selesai' => now()->addHour()->toDateTimeString(),
        ]);

        $this->actingAs($pelanggan);

        Livewire::test(TransaksiComponent::class)
            ->call('bukaBooking', $unit->id)
            ->assertSet('addPage', false)
            ->assertSee('Unit sedang dipakai');
    }

    public function test_customer_transaction_page_is_history_only_and_isolated_per_account(): void
    {
        $pelanggan = $this->pelanggan();
        $lain = $this->pelanggan('QA Lain');
        $unit = $this->unit();

        $milikSendiri = $this->booking($pelanggan, $unit, ['status' => 'selesai']);
        $milikOrangLain = $this->booking($lain, $unit, ['status' => 'proses']);

        $this->actingAs($pelanggan)->get('/transaksi')
            ->assertOk()
            ->assertSee('Riwayat Rental')
            ->assertSee($milikSendiri->nomor())
            ->assertDontSee($milikOrangLain->nomor())
            ->assertDontSee('Formulir Booking');

        Livewire::test(LihatComponent::class)
            ->set('statusFilter', 'selesai')
            ->assertSee($milikSendiri->nomor())
            ->assertDontSee($milikOrangLain->nomor());
    }

    public function test_customer_cannot_open_menu_or_order_pages(): void
    {
        $pelanggan = $this->pelanggan();

        $this->actingAs($pelanggan)->get('/menu')->assertForbidden();
        $this->actingAs($pelanggan)->get('/pesanan')->assertForbidden();
    }

    public function test_cashier_still_manages_menu_and_orders(): void
    {
        $kasir = $this->kasir();

        $this->actingAs($kasir)->get('/menu')->assertOk();
        $this->actingAs($kasir)->get('/pesanan')->assertOk();
        $this->actingAs($kasir)->get('/transaksi')->assertOk()->assertSee('Data Booking');
    }

    public function test_customer_navigation_keeps_schedule_catalog_and_history_but_not_menu_orders(): void
    {
        $pelanggan = $this->pelanggan();

        $this->actingAs($pelanggan)->get('/dashboard')
            ->assertOk()
            ->assertSee('Jadwal Unit')
            ->assertSee('Katalog')
            ->assertSee('Riwayat Rental')
            ->assertDontSee(route('menu'), false)
            ->assertDontSee(route('pesanan'), false)
            ->assertDontSee('Keranjang')
            ->assertDontSee('Pesanan Menu');
    }

    public function test_landing_menu_is_promotional_only_and_does_not_offer_ordering(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Menu tersedia untuk menemani pengalaman bermain Anda.')
            ->assertDontSee('Tambahkan ke booking')
            ->assertDontSee('Keranjang');
    }
}

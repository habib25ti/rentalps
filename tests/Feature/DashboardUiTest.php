<?php

namespace Tests\Feature;

use App\Livewire\MenuComponent;
use App\Livewire\PlaystationComponent;
use App\Livewire\UsersComponent;
use App\Models\Menu;
use App\Models\Playstation;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardUiTest extends TestCase
{
    use DatabaseTransactions;

    private function kasir(): User
    {
        $kasir = User::where('role', 'kasir')->first();

        if (!$kasir) {
            $kasir = User::create([
                'name' => 'QA Kasir',
                'email' => 'qa-kasir-' . uniqid() . '@example.test',
                'password' => Hash::make('rahasia123'),
                'alamat' => '-',
                'no_telp' => '-',
                'role' => 'kasir',
                'status' => '1',
            ]);
        }

        return $kasir;
    }

    public function test_login_page_uses_the_new_auth_shell(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('auth-shell', false);
        $response->assertSee('auth-aside', false);
        $response->assertSee('auth-main', false);
        $response->assertSee('data-password-toggle="floatingPassword"', false);
        $response->assertSee('name="email"', false);
        $response->assertSee('name="password"', false);
        $response->assertSee('action="' . route('login.proses') . '"', false);
    }

    public function test_register_page_uses_the_new_auth_shell(): void
    {
        $response = $this->get('/register');

        $response->assertOk();
        $response->assertSee('auth-shell', false);
        $response->assertSee('name="name"', false);
        $response->assertSee('name="email"', false);
        $response->assertSee('name="password"', false);
        $response->assertSee('action="' . route('register.store') . '"', false);
    }

    public function test_login_rejects_invalid_credentials_and_accepts_valid_ones(): void
    {
        $email = 'qa-login-' . uniqid() . '@example.test';
        $user = User::create([
            'name' => 'QA Login',
            'email' => $email,
            'password' => Hash::make('rahasia123'),
            'alamat' => '-',
            'no_telp' => '-',
            'role' => 'pelanggan',
            'status' => '1',
        ]);

        $this->post('/login', ['email' => 'bukan-email', 'password' => ''])
            ->assertSessionHasErrors(['email', 'password']);

        $this->post('/login', ['email' => $email, 'password' => 'salah'])
            ->assertSessionHasErrors(['email', 'password']);

        $this->post('/login', ['email' => $email, 'password' => 'rahasia123'])
            ->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
        $this->assertTrue(session()->has('login_success'));
    }

    public function test_logout_clears_the_authenticated_session(): void
    {
        $this->actingAs($this->kasir())
            ->get('/login/keluar')
            ->assertRedirect('/dashboard');

        $this->assertGuest();

        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_dashboard_crud_pages_render_the_new_panel_markup(): void
    {
        $kasir = $this->kasir();

        $this->actingAs($kasir)->get('/users')
            ->assertOk()
            ->assertSee('app-panel', false)
            ->assertSee('Tambah User');

        $this->actingAs($kasir)->get('/playstation')
            ->assertOk()
            ->assertSee('app-panel', false)
            ->assertSee('Tambah Playstation');

        $this->actingAs($kasir)->get('/menu')
            ->assertOk()
            ->assertSee('app-panel', false)
            ->assertSee('Tambah Menu');
    }

    public function test_user_drawer_validates_and_stores_a_new_account(): void
    {
        $this->actingAs($this->kasir());
        $email = 'qa-user-' . uniqid() . '@example.test';

        Livewire::test(UsersComponent::class)
            ->call('create')
            ->assertSet('addPage', true)
            ->assertSeeHtml('userCreateDrawer')
            ->call('store')
            ->assertHasErrors(['name', 'email', 'alamat', 'no_telp', 'password', 'role'])
            ->set('name', 'QA User')
            ->set('email', $email)
            ->set('alamat', 'Jl. QA')
            ->set('no_telp', '08123456789')
            ->set('password', 'rahasia123')
            ->set('role', 'pelanggan')
            ->call('store')
            ->assertHasNoErrors()
            ->assertSet('addPage', null)
            ->assertSee('Berhasil didaftarkan!');

        $this->assertDatabaseHas('users', ['email' => $email, 'role' => 'pelanggan']);
    }

    public function test_playstation_create_drawer_and_right_edit_drawer_are_wired(): void
    {
        $this->actingAs($this->kasir());

        Livewire::test(PlaystationComponent::class)
            ->call('create')
            ->assertSet('addPage', true)
            ->assertSeeHtml('playstationCreateDrawer')
            ->call('store')
            ->assertHasErrors(['Type', 'no_seri', 'foto', 'harga_sewa']);

        $playstation = Playstation::create([
            'user_id' => $this->kasir()->id,
            'Type' => 'PS5',
            'no_seri' => 'QA-' . uniqid(),
            'foto' => 'qa.jpg',
            'harga_sewa' => 15000,
            'fasilitas' => 'AC, TV',
            'daftar_game' => 'FC26',
        ]);

        Livewire::test(PlaystationComponent::class)
            ->call('edit', $playstation->id)
            ->assertSet('editPage', true)
            ->assertSet('id', $playstation->id)
            ->assertSet('Type', $playstation->Type)
            ->assertSeeHtml('playstationEditDrawer')
            ->assertSeeHtml('app-drawer--right')
            ->assertDontSeeHtml('playstationEditPopover')
            ->set('harga_sewa', 16000)
            ->set('fasilitas', 'AC, TV 55 Inch')
            ->call('update')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('playstation', [
            'id' => $playstation->id,
            'Type' => 'PS5',
            'no_seri' => $playstation->no_seri,
            'harga_sewa' => 16000,
            'fasilitas' => 'AC, TV 55 Inch',
            'daftar_game' => 'FC26',
        ]);
    }

    public function test_menu_create_drawer_and_right_edit_drawer_are_wired(): void
    {
        $this->actingAs($this->kasir());

        Livewire::test(MenuComponent::class)
            ->call('create')
            ->assertSet('addPage', true)
            ->assertSeeHtml('menuCreateDrawer')
            ->call('store')
            ->assertHasErrors(['nama', 'kategori', 'foto', 'harga', 'stok'])
            ->call('batal')
            ->assertSet('addPage', false);

        $menu = Menu::create([
            'nama' => 'QA Menu',
            'kategori' => 'makanan',
            'deskripsi' => 'Menu pengujian',
            'foto' => 'qa.jpg',
            'harga' => 12000,
            'stok' => 10,
            'status' => true,
        ]);

        Livewire::test(MenuComponent::class)
            ->call('edit', $menu->id)
            ->assertSet('editPage', true)
            ->assertSet('menu_id', $menu->id)
            ->assertSet('nama', $menu->nama)
            ->assertSet('fotoLama', $menu->foto)
            ->assertSeeHtml('menuEditDrawer')
            ->assertSeeHtml('app-drawer--right')
            ->assertDontSeeHtml('menuEditPopover')
            ->call('batal')
            ->assertSet('editPage', false);
    }
}

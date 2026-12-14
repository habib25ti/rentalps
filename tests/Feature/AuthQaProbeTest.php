<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthQaProbeTest extends TestCase
{
    use DatabaseTransactions;

    public function test_login_page_initial_state_is_login_mode(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('data-auth-mode="login"', false);
        $response->assertSee('auth-form-panel--login', false);
        $response->assertSee('auth-form-panel--register" data-auth-panel="register"', false);

        // inactive register panel must be hidden/inert server-side
        $html = $response->getContent();
        $this->assertMatchesRegularExpression(
            '/data-auth-panel="register"\s+aria-hidden="true"\s+inert/s',
            $html
        );
        $this->assertMatchesRegularExpression(
            '/data-auth-content="register"\s+aria-hidden="true"\s+inert/s',
            $html
        );
    }

    public function test_register_page_initial_state_is_register_mode(): void
    {
        $response = $this->get('/register');

        $response->assertOk();
        $response->assertSee('data-auth-mode="register"', false);
        $response->assertSee('auth-shell is-register', false);

        $html = $response->getContent();
        $this->assertMatchesRegularExpression(
            '/data-auth-panel="login"\s+aria-hidden="true"\s+inert/s',
            $html
        );
        $this->assertMatchesRegularExpression(
            '/data-auth-content="login"\s+aria-hidden="true"\s+inert/s',
            $html
        );
    }

    public function test_register_validation_duplicate_email_hashing_and_role(): void
    {
        $this->post('/register', [])
            ->assertSessionHasErrors(['name', 'email', 'password']);

        $email = 'qa-register-' . uniqid() . '@example.test';

        $this->post('/register', [
            'name' => 'QA Register',
            'email' => $email,
            'password' => 'rahasia123',
        ])->assertRedirect('/register')->assertSessionHas('success');

        $user = User::where('email', $email)->first();
        $this->assertNotNull($user);
        $this->assertSame('pelanggan', $user->role);
        $this->assertSame(1, (int) $user->status);
        $this->assertNotSame('rahasia123', $user->password);
        $this->assertTrue(Hash::check('rahasia123', $user->password));

        $countBefore = User::where('email', $email)->count();

        $this->post('/register', [
            'name' => 'QA Duplicate',
            'email' => $email,
            'password' => 'rahasia123',
        ])->assertSessionHasErrors(['email']);

        $this->assertSame($countBefore, User::where('email', $email)->count());
    }

    public function test_cashier_login_redirects_to_dashboard(): void
    {
        $email = 'qa-cashier-' . uniqid() . '@example.test';

        $user = User::create([
            'name' => 'QA Cashier',
            'email' => $email,
            'password' => Hash::make('rahasia123'),
            'alamat' => '-',
            'no_telp' => '-',
            'role' => 'kasir',
            'status' => '1',
        ]);

        $this->post('/login', ['email' => $email, 'password' => 'rahasia123'])
            ->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
    }
}

<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_registration_stores_a_pending_hashed_cashier_and_rejects_login(): void
    {
        $credentials = [
            'name' => 'Test Cashier',
            'email' => 'cashier-registration@example.test',
            'password' => 'cashier-password',
            'password_confirmation' => 'cashier-password',
        ];

        $this->post('/register', $credentials)
            ->assertRedirect('/login');

        $this->assertDatabaseHas('users', [
            'name' => 'Test Cashier',
            'email' => 'cashier-registration@example.test',
            'role' => 'kasir',
            'is_active' => false,
            'status' => 'pending',
        ]);

        $cashier = User::where('email', $credentials['email'])->firstOrFail();
        $this->assertTrue(Hash::check($credentials['password'], $cashier->password));

        $this->from('/login')
            ->post('/login', [
                'email' => $credentials['email'],
                'password' => $credentials['password'],
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors([
                'email' => 'Akun Kasir Anda masih menunggu persetujuan Admin.',
            ]);

        $this->assertGuest();
    }

    public function test_duplicate_email_registration_is_rejected(): void
    {
        User::factory()->create([
            'email' => 'duplicate-cashier@example.test',
        ]);

        $this->from('/register')
            ->post('/register', [
                'name' => 'Duplicate Cashier',
                'email' => 'duplicate-cashier@example.test',
                'password' => 'cashier-password',
                'password_confirmation' => 'cashier-password',
            ])
            ->assertRedirect('/register')
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('users', 1);
    }

    public function test_unknown_email_shows_a_generic_credentials_error(): void
    {
        $this->from('/login')
            ->post('/login', [
                'email' => 'unknown-cashier@example.test',
                'password' => 'wrong-password',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors([
                'email' => 'Email atau password tidak sesuai.',
            ]);

        $this->assertGuest();
    }

    public function test_approved_cashier_can_log_in_and_reach_the_cashier_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
            'status' => 'pending',
        ]);
        $cashier = User::factory()->create([
            'role' => 'kasir',
            'is_active' => false,
            'status' => 'pending',
            'password' => Hash::make('cashier-password'),
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.akun.approve', $cashier))
            ->assertRedirect(route('admin.akun'));

        $this->assertDatabaseHas('users', [
            'id' => $cashier->id,
            'status' => 'active',
            'is_active' => true,
        ]);

        $this->post('/logout')->assertRedirect('/login');
        $this->get('/login')->assertOk();
        $sessionIdBeforeLogin = $this->app['session']->getId();

        $this->post('/login', [
            'email' => $cashier->email,
            'password' => 'cashier-password',
        ])->assertRedirect('/kasir/dashboard');

        $this->assertNotSame(
            $sessionIdBeforeLogin,
            $this->app['session']->getId()
        );

        $this->get('/kasir/dashboard')->assertOk();
    }

    public function test_deactivated_cashier_cannot_log_in(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
            'status' => 'pending',
        ]);
        $cashier = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
            'status' => 'active',
            'password' => Hash::make('cashier-password'),
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.akun.toggle', $cashier))
            ->assertRedirect(route('admin.akun'));

        $this->assertDatabaseHas('users', [
            'id' => $cashier->id,
            'status' => 'inactive',
            'is_active' => false,
        ]);

        $this->post('/logout')->assertRedirect('/login');

        $this->from('/login')
            ->post('/login', [
                'email' => $cashier->email,
                'password' => 'cashier-password',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors([
                'email' => 'Akun Anda sedang dinonaktifkan oleh Admin.',
            ]);

        $this->assertGuest();
    }

    public function test_deactivated_cashier_loses_access_to_an_existing_session(): void
    {
        $cashier = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
            'status' => 'active',
        ]);

        $this->actingAs($cashier)
            ->get(route('kasir.dashboard'))
            ->assertOk();

        $cashier->update([
            'is_active' => false,
            'status' => 'inactive',
        ]);

        $this->get(route('kasir.dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'email' => 'Akun Anda sedang dinonaktifkan oleh Admin.',
            ]);

        $this->assertGuest();
    }

    public function test_admin_with_pending_status_can_log_in_and_reach_admin_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
            'status' => 'pending',
            'password' => Hash::make('admin-password'),
        ]);

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'admin-password',
        ])->assertRedirect('/admin/dashboard');

        $this->get('/admin/dashboard')->assertOk();
    }

    public function test_role_middleware_protects_admin_and_cashier_dashboards(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/kasir/dashboard')->assertRedirect('/login');

        $cashier = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
            'status' => 'active',
        ]);

        $this->actingAs($cashier)
            ->get('/admin/dashboard')
            ->assertForbidden();

        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->get('/kasir/dashboard')
            ->assertForbidden();
    }
}

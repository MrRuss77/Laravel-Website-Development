<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    private function form(array $changes = []): array
    {
        return array_merge([
            'name' => 'Sita Sharma',
            'email' => 'sita@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'role' => 'donor',
        ], $changes);
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->make();
        $user->role = UserRole::from($role);
        $user->save();

        return $user;
    }

    /** @return array<string, array<int, string>> */
    public static function publicRoles(): array
    {
        return ['donor' => ['donor'], 'seeker' => ['seeker']];
    }

    /** @return array<string, array<int, string>> */
    public static function allRoles(): array
    {
        return [...self::publicRoles(), 'admin' => ['admin']];
    }

    public function test_register_and_login_pages_open(): void
    {
        $this->get('/register')->assertOk()->assertSee('Donor')->assertSee('Seeker')->assertDontSee('value="admin"', false);
        $this->get('/login')->assertOk();
    }

    #[DataProvider('publicRoles')]
    public function test_a_visitor_can_register_log_out_and_log_in(string $role): void
    {
        $this->post('/register', $this->form(['role' => $role]))->assertRedirect("/{$role}/dashboard");
        $this->assertAuthenticated();

        $user = User::sole();
        $this->assertSame($role, $user->role->value);
        $this->assertNotSame('secret123', $user->password);
        $this->assertTrue(Hash::check('secret123', $user->password));

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        $this->post('/login', ['email' => 'Sita@Example.com', 'password' => 'secret123'])->assertRedirect("/{$role}/dashboard");
        $this->assertAuthenticatedAs($user);
    }

    public function test_nobody_can_register_as_admin(): void
    {
        $this->post('/register', $this->form(['role' => 'admin']))
            ->assertSessionHasErrors(['role' => 'Please choose Donor or Seeker.']);

        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_shows_an_error_for_every_empty_field(): void
    {
        $this->post('/register')->assertSessionHasErrors(['name', 'email', 'password', 'role']);
    }

    public function test_passwords_must_match_and_be_strong_enough(): void
    {
        $this->post('/register', $this->form(['password_confirmation' => 'different1']))
            ->assertSessionHasErrors(['password' => 'The two passwords do not match.']);

        $this->post('/register', $this->form(['password' => 'short1', 'password_confirmation' => 'short1']))
            ->assertSessionHasErrors('password');
    }

    public function test_an_email_can_only_be_registered_once(): void
    {
        User::factory()->create(['email' => 'sita@example.com']);

        $this->post('/register', $this->form(['email' => 'SITA@example.com']))
            ->assertSessionHasErrors(['email' => 'This email is already registered. Please log in instead.']);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_a_wrong_password_is_rejected(): void
    {
        $user = $this->userWithRole('donor');

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])
            ->assertSessionHasErrors(['email' => 'The email or password is incorrect.']);

        $this->assertGuest();
    }

    public function test_login_is_paused_after_five_wrong_passwords(): void
    {
        $user = $this->userWithRole('donor');

        foreach (range(1, 5) as $try) {
            $this->post('/login', ['email' => $user->email, 'password' => 'wrong']);
        }

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertStringContainsString('Too many login attempts', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_the_seeder_creates_an_admin_who_can_log_in(): void
    {
        config(['admin.email' => 'admin@example.com', 'admin.password' => 'adminpass1']);

        $this->seed(AdminUserSeeder::class);
        $this->seed(AdminUserSeeder::class);

        $this->assertSame(UserRole::Admin, User::sole()->role);
        $this->post('/login', ['email' => 'admin@example.com', 'password' => 'adminpass1'])->assertRedirect('/admin/dashboard');
    }

    public function test_the_seeder_does_nothing_without_a_password(): void
    {
        config(['admin.email' => 'admin@example.com', 'admin.password' => null]);

        $this->seed(AdminUserSeeder::class);

        $this->assertDatabaseCount('users', 0);
    }

    #[DataProvider('allRoles')]
    public function test_a_user_can_only_open_their_own_dashboard(string $role): void
    {
        $this->actingAs($this->userWithRole($role));

        foreach (['admin', 'donor', 'seeker'] as $dashboard) {
            $response = $this->get("/{$dashboard}/dashboard");

            $dashboard === $role
                ? $response->assertOk()->assertSee(ucfirst($role).' Dashboard')
                : $response->assertForbidden()->assertSee('Access denied');
        }

        $this->get('/dashboard')->assertRedirect("/{$role}/dashboard");
        $this->get('/login')->assertRedirect('/dashboard');
        $this->get('/register')->assertRedirect('/dashboard');
    }

    public function test_guests_are_sent_to_the_login_page(): void
    {
        foreach (['/dashboard', '/admin/dashboard', '/donor/dashboard', '/seeker/dashboard'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }
}

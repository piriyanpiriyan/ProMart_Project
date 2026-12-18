<?php

namespace Tests\Feature;

use App\Models\User;
use App\Mail\CompanyRegistered;
use App\Mail\CustomerRegistered;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_dashboard_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_login_and_register_pages_render(): void
    {
        $this->get('/login')->assertOk()->assertSee('Welcome Back');
        $this->get('/register')->assertOk()->assertSee('Create Your Account');
    }

    public function test_customer_can_register_and_is_logged_in(): void
    {
        $response = $this->post('/register', [
            'name' => 'Nimal Perera',
            'email' => 'nimal@example.test',
            'phone' => '0771234567',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
            'role' => 'customer',
            'consent' => '1',
        ]);

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('success');

        $user = User::where('email', 'nimal@example.test')->first();
        $this->assertNotNull($user);
        $this->assertSame('customer', $user->role);
        $this->assertSame('Nimal Perera', $user->name);
        $this->assertNotNull($user->consented_at);
        $this->assertAuthenticatedAs($user);

        // password is hashed, not stored in plain text
        $this->assertNotSame('secret-password', $user->password);
        $this->assertTrue(Hash::check('secret-password', $user->password));

        $this->get('/dashboard')->assertOk()->assertSee('Customer Menu');
    }

    public function test_company_can_register_and_sees_onboarding_dashboard(): void
    {
        $response = $this->post('/register', [
            'name' => 'Builder Owner',
            'email' => 'builder@example.test',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
            'role' => 'company',
            'consent' => '1',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'builder@example.test')->first();
        $this->assertSame('company', $user->role);

        $this->get('/dashboard')->assertOk()->assertSee('Create Your Company Profile');
    }

    public function test_company_registration_sends_welcome_email(): void
    {
        Mail::fake();

        $this->post('/register', [
            'name' => 'Builder Owner',
            'email' => 'builder@example.test',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
            'role' => 'company',
            'consent' => '1',
        ])->assertRedirect(route('dashboard'));

        Mail::assertSent(CompanyRegistered::class, function ($mail) {
            return $mail->user->email === 'builder@example.test'
                && $mail->user->role === 'company';
        });
    }

    public function test_customer_registration_sends_welcome_email(): void
    {
        Mail::fake();

        $this->post('/register', [
            'name' => 'Nimal Perera',
            'email' => 'nimal@example.test',
            'phone' => '0771234567',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
            'role' => 'customer',
            'consent' => '1',
        ])->assertRedirect(route('dashboard'));

        Mail::assertSent(CustomerRegistered::class, function ($mail) {
            return $mail->user->email === 'nimal@example.test'
                && $mail->user->role === 'customer';
        });
    }

    public function test_registration_rejects_admin_role_and_validation_errors(): void
    {
        $response = $this->post('/register', [
            'name' => 'Sneaky User',
            'email' => 'sneaky@example.test',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
            'role' => 'admin',
            'consent' => '1',
        ]);

        $response->assertSessionHasErrors('role');
        $response->assertSessionDoesntHaveErrors('consent');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'sneaky@example.test']);
    }

    public function test_registration_requires_privacy_consent(): void
    {
        $this->post('/register', [
            'name' => 'No Consent',
            'email' => 'noconsent@example.test',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
            'role' => 'customer',
        ])->assertSessionHasErrors('consent');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'noconsent@example.test']);
    }

    public function test_privacy_notice_is_public_and_linked_from_registration(): void
    {
        $this->get('/privacy')
            ->assertOk()
            ->assertSee('Privacy Notice')
            ->assertSee('Information we collect');

        $this->get('/register')
            ->assertOk()
            ->assertSee('Privacy Notice')
            ->assertSee('name="consent"', false)
            ->assertSee(route('privacy'), false);
    }

    public function test_registration_validates_required_fields_email_and_password_confirmation(): void
    {
        $this->post('/register', [])
            ->assertSessionHasErrors(['name', 'email', 'password', 'role', 'consent']);

        $this->post('/register', [
            'name' => 'Bad Email',
            'email' => 'not-an-email',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
            'role' => 'customer',
            'consent' => '1',
        ])->assertSessionHasErrors('email');

        $this->post('/register', [
            'name' => 'Mismatch',
            'email' => 'mismatch@example.test',
            'password' => 'secret-password',
            'password_confirmation' => 'different-password',
            'role' => 'customer',
            'consent' => '1',
        ])->assertSessionHasErrors('password');

        $this->post('/register', [
            'name' => 'Short',
            'email' => 'short@example.test',
            'password' => 'short',
            'password_confirmation' => 'short',
            'role' => 'customer',
            'consent' => '1',
        ])->assertSessionHasErrors('password');

        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_rejects_duplicate_email(): void
    {
        $this->user('customer', ['email' => 'taken@example.test']);

        $this->post('/register', [
            'name' => 'Duplicate',
            'email' => 'taken@example.test',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
            'role' => 'customer',
            'consent' => '1',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseCount('users', 1);
    }

    public function test_user_can_login_with_correct_credentials(): void
    {
        $user = $this->user('customer', ['email' => 'login@example.test', 'password' => 'secret-password']);

        $this->get('/login')->assertOk();
        $oldSessionId = session()->getId();

        $response = $this->post('/login', [
            'email' => 'login@example.test',
            'password' => 'secret-password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        // session id is regenerated on login (session fixation protection)
        $this->assertNotSame($oldSessionId, session()->getId());
    }

    public function test_login_fails_with_wrong_credentials(): void
    {
        $user = $this->user('customer', ['email' => 'login@example.test', 'password' => 'secret-password']);

        $this->from('/login')->post('/login', [
            'email' => 'login@example.test',
            'password' => 'wrong-password',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_validates_input(): void
    {
        $this->post('/login', [])->assertSessionHasErrors(['email', 'password']);
        $this->post('/login', ['email' => 'not-an-email', 'password' => 'x'])->assertSessionHasErrors('email');
    }

    public function test_authenticated_user_is_redirected_away_from_guest_pages(): void
    {
        $user = $this->user('customer');

        $this->actingAs($user)->get('/login')->assertRedirect();
        $this->actingAs($user)->get('/register')->AssertRedirect();
    }

    public function test_login_attempts_are_throttled(): void
    {
        $this->user('customer', ['email' => 'throttle@example.test', 'password' => 'secret-password']);

        for ($i = 0; $i < 5; $i++) {
            $this->from('/login')->post('/login', [
                'email' => 'throttle@example.test',
                'password' => 'wrong-password',
            ])->assertRedirect('/login');
        }

        $this->post('/login', [
            'email' => 'throttle@example.test',
            'password' => 'secret-password',
        ])->assertStatus(429);

        $this->assertGuest();
    }

    public function test_user_can_logout(): void
    {
        $user = $this->user('customer');

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect('/');
        $this->assertGuest();
    }
}
<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        // Seed roles as they are needed for registration
        $this->seed(\Database\Seeders\RolesSeeder::class);

        $response = $this->post('/register', [
            'full_name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '0600000000',
            'city' => 'Casablanca',
            'password' => 'password',
            'password_confirmation' => 'password',
            'otp' => '123456',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));

        $user = User::where('email', 'test@example.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals('Test User', $user->profile->full_name);
    }
}

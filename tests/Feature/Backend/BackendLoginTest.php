<?php

namespace Tests\Feature\Backend;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BackendLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_backend_login_page_is_accessible(): void
    {
        $this->get('/backend/login')
            ->assertOk()
            ->assertSee('Dang nhap he thong quan tri.');
    }

    public function test_user_can_login_to_backend_dashboard(): void
    {
        $user = User::factory()->create([
            'password' => 'password',
        ]);

        $this->post('/backend/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('backend.dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->get('/backend/dashboard')
            ->assertOk()
            ->assertSee($user->email);
    }

    public function test_invalid_credentials_redirect_back_to_login(): void
    {
        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $this->from('/backend/login')
            ->post('/backend/login', [
                'email' => 'admin@example.com',
                'password' => 'wrong-password',
            ])
            ->assertRedirect('/backend/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}

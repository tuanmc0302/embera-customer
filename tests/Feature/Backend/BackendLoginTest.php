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
        $this->get('/admin')
            ->assertOk()
            ->assertSee('Đăng nhập quản trị');
    }

    public function test_user_can_login_to_backend_dashboard(): void
    {
        $user = User::factory()->create([
            'username' => 'sondev03',
            'password' => 'password',
        ]);

        $this->post('/admin/login', [
            'username' => $user->username,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->get('/admin/dashboard')
            ->assertOk()
            ->assertSee($user->username);
    }

    public function test_invalid_credentials_redirect_back_to_login(): void
    {
        User::factory()->create([
            'username' => 'adminroot',
            'password' => 'password',
        ]);

        $this->from('/admin')
            ->post('/admin/login', [
                'username' => 'adminroot',
                'password' => 'wrong-password',
            ])
            ->assertRedirect('/admin')
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }
}

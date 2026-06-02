<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RedirectAuthenticatedUserTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function authenticated_user_is_redirected_from_login_page()
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get(route('user.login'))
            ->assertRedirect(route('user.dashboard'));
    }

    /** @test */
    public function authenticated_admin_is_redirected_from_admin_login_page()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.login'))
            ->assertRedirect(route('admin.dashboard'));
    }

    /** @test */
    public function guest_can_access_login_page()
    {
        $this->get(route('user.login'))
            ->assertStatus(200);
    }

    /** @test */
    public function guest_can_access_landing_page()
    {
        $this->get(route('landing'))
            ->assertStatus(200);
    }

    /** @test */
    public function authenticated_user_can_access_landing_page()
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get(route('landing'))
            ->assertStatus(200);
    }
}

<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\OtpCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use App\Livewire\Auth\AdminLogin;
use App\Livewire\Auth\UserLogin;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function admin_login_page_can_render()
    {
        Livewire::test(AdminLogin::class)
            ->assertStatus(200);
    }

    /** @test */
    public function user_login_page_can_render()
    {
        Livewire::test(UserLogin::class)
            ->assertStatus(200);
    }

    /** @test */
    public function admin_can_login_with_credentials()
    {
        $admin = User::factory()->create([
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        Livewire::test(AdminLogin::class)
            ->set('email', 'admin@test.com')
            ->set('password', 'password')
            ->call('login')
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    /** @test */
    public function non_admin_cannot_login_to_admin_panel()
    {
        $user = User::factory()->create([
            'email' => 'user@test.com',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        Livewire::test(AdminLogin::class)
            ->set('email', 'user@test.com')
            ->set('password', 'password')
            ->call('login')
            ->assertHasErrors('email');

        $this->assertGuest();
    }

    /** @test */
    public function otp_code_can_be_generated()
    {
        $phone = '09123456789';
        $code = OtpCode::generate($phone);

        $this->assertNotEmpty($code);
        $this->assertEquals(6, strlen($code));
        
        $this->assertDatabaseHas('otp_codes', [
            'phone' => $phone,
            'code' => $code,
            'used' => false,
        ]);
    }

    /** @test */
    public function otp_code_can_be_verified()
    {
        $phone = '09123456789';
        $code = OtpCode::generate($phone);

        $this->assertTrue(OtpCode::verify($phone, $code));
        
        // Code should be marked as used
        $this->assertDatabaseHas('otp_codes', [
            'phone' => $phone,
            'code' => $code,
            'used' => true,
        ]);
    }

    /** @test */
    public function invalid_otp_code_cannot_be_verified()
    {
        $phone = '09123456789';
        OtpCode::generate($phone);

        $this->assertFalse(OtpCode::verify($phone, '000000'));
    }

    /** @test */
    public function expired_otp_code_cannot_be_verified()
    {
        $phone = '09123456789';
        $code = OtpCode::generate($phone);

        // Manually expire the code
        OtpCode::where('phone', $phone)->update([
            'expires_at' => now()->subMinutes(10)
        ]);

        $this->assertFalse(OtpCode::verify($phone, $code));
    }

    /** @test */
    public function old_otp_codes_are_deleted_when_generating_new_one()
    {
        $phone = '09123456789';
        
        $code1 = OtpCode::generate($phone);
        $code2 = OtpCode::generate($phone);

        $this->assertDatabaseMissing('otp_codes', [
            'phone' => $phone,
            'code' => $code1,
            'used' => false,
        ]);

        $this->assertDatabaseHas('otp_codes', [
            'phone' => $phone,
            'code' => $code2,
            'used' => false,
        ]);
    }
}

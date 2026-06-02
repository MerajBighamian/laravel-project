<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use App\Livewire\Admin\Settings as SettingsComponent;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function settings_component_can_render()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $this->actingAs($admin);
        
        Livewire::test(SettingsComponent::class)
            ->assertStatus(200);
    }

    /** @test */
    public function settings_loads_from_database()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        Setting::set('site_name', 'تست سیستم');
        Setting::set('site_email', 'test@example.com');
        
        $this->actingAs($admin);
        
        Livewire::test(SettingsComponent::class)
            ->assertSet('siteName', 'تست سیستم')
            ->assertSet('siteEmail', 'test@example.com');
    }

    /** @test */
    public function can_save_settings()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $this->actingAs($admin);
        
        Livewire::test(SettingsComponent::class)
            ->set('siteName', 'سیستم جدید')
            ->set('siteEmail', 'new@example.com')
            ->set('sitePhone', '021-99999999')
            ->set('siteAddress', 'تهران، میدان آزادی')
            ->call('save');
        
        $this->assertEquals('سیستم جدید', Setting::get('site_name'));
        $this->assertEquals('new@example.com', Setting::get('site_email'));
        $this->assertEquals('021-99999999', Setting::get('site_phone'));
        $this->assertEquals('تهران، میدان آزادی', Setting::get('site_address'));
    }

    /** @test */
    public function validates_required_fields()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $this->actingAs($admin);
        
        Livewire::test(SettingsComponent::class)
            ->set('siteName', '')
            ->set('siteEmail', 'invalid-email')
            ->call('save')
            ->assertHasErrors(['siteName', 'siteEmail']);
    }
}

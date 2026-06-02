<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Course;
use App\Models\CourseUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use App\Livewire\Admin\CourseAccess\Create;

class CourseAccessCreateTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function component_can_render()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $this->actingAs($admin);
        
        Livewire::test(Create::class)
            ->assertStatus(200);
    }

    /** @test */
    public function user_search_returns_results_with_minimum_2_characters()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['name' => 'احمد', 'family' => 'محمدی']);
        
        $this->actingAs($admin);
        
        Livewire::test(Create::class)
            ->set('userSearch', 'احمد')
            ->assertSet('showUserDropdown', true)
            ->assertCount('userResults', 1);
    }

    /** @test */
    public function user_search_does_not_search_with_less_than_2_characters()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['name' => 'احمد']);
        
        $this->actingAs($admin);
        
        Livewire::test(Create::class)
            ->set('userSearch', 'ا')
            ->assertCount('userResults', 0);
    }

    /** @test */
    public function course_search_returns_results_with_minimum_2_characters()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $course = Course::factory()->create(['name' => 'دوره لاراول']);
        
        $this->actingAs($admin);
        
        Livewire::test(Create::class)
            ->set('courseSearch', 'لاراول')
            ->assertSet('showCourseDropdown', true)
            ->assertCount('courseResults', 1);
    }

    /** @test */
    public function can_select_user_from_search_results()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['name' => 'احمد', 'family' => 'محمدی']);
        
        $this->actingAs($admin);
        
        Livewire::test(Create::class)
            ->call('selectUser', $user->id, $user->full_name)
            ->assertSet('selectedUserId', $user->id)
            ->assertSet('selectedUserName', $user->full_name)
            ->assertSet('showUserDropdown', false);
    }

    /** @test */
    public function can_select_course_from_search_results()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $course = Course::factory()->create(['name' => 'دوره لاراول']);
        
        $this->actingAs($admin);
        
        Livewire::test(Create::class)
            ->call('selectCourse', $course->id, $course->name)
            ->assertSet('selectedCourseId', $course->id)
            ->assertSet('selectedCourseName', $course->name)
            ->assertSet('showCourseDropdown', false);
    }

    /** @test */
    public function can_grant_access_to_user()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();
        $course = Course::factory()->create();
        
        $this->actingAs($admin);
        
        Livewire::test(Create::class)
            ->set('selectedUserId', $user->id)
            ->set('selectedCourseId', $course->id)
            ->call('grantAccess');
        
        $this->assertDatabaseHas('course_user', [
            'user_id' => $user->id,
            'course_id' => $course->id,
            'status' => 'active',
        ]);
    }

    /** @test */
    public function cannot_grant_duplicate_access()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();
        $course = Course::factory()->create();
        
        // Create existing access
        CourseUser::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'status' => 'active',
        ]);
        
        $this->actingAs($admin);
        
        Livewire::test(Create::class)
            ->set('selectedUserId', $user->id)
            ->set('selectedCourseId', $course->id)
            ->call('grantAccess');
        
        // Verify no duplicate was created
        $this->assertEquals(1, CourseUser::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->count());
    }

    /** @test */
    public function form_resets_after_successful_grant()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();
        $course = Course::factory()->create();
        
        $this->actingAs($admin);
        
        Livewire::test(Create::class)
            ->set('selectedUserId', $user->id)
            ->set('selectedCourseId', $course->id)
            ->call('grantAccess')
            ->assertSet('selectedUserId', null)
            ->assertSet('selectedCourseId', null)
            ->assertSet('userSearch', '')
            ->assertSet('courseSearch', '');
    }

    /** @test */
    public function cannot_grant_access_without_user_selection()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $course = Course::factory()->create();
        
        $this->actingAs($admin);
        
        Livewire::test(Create::class)
            ->set('selectedCourseId', $course->id)
            ->call('grantAccess');
        
        // Verify no access was created
        $this->assertEquals(0, CourseUser::count());
    }

    /** @test */
    public function cannot_grant_access_without_course_selection()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();
        
        $this->actingAs($admin);
        
        Livewire::test(Create::class)
            ->set('selectedUserId', $user->id)
            ->call('grantAccess');
        
        // Verify no access was created
        $this->assertEquals(0, CourseUser::count());
    }
}

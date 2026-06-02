<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Course;
use App\Models\CourseUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use App\Livewire\Admin\Settings;

class BulkCourseAccessTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_grants_course_access_to_all_wordpress_users()
    {
        // Create a course
        $course = Course::factory()->create(['name' => 'Test Course']);

        // Create WordPress users (role = 'user')
        $wpUser1 = User::factory()->create(['role' => 'user', 'email' => 'wp1@example.com']);
        $wpUser2 = User::factory()->create(['role' => 'user', 'email' => 'wp2@example.com']);
        
        // Create an admin user (should not get access)
        $adminUser = User::factory()->create(['role' => 'admin', 'email' => 'admin@example.com']);

        // Grant bulk access
        Livewire::actingAs($adminUser)
            ->test(Settings::class)
            ->set('selectedCourseId', $course->id)
            ->call('grantBulkCourseAccess')
            ->assertHasNoErrors();

        // Assert WordPress users have access
        $this->assertDatabaseHas('course_user', [
            'user_id' => $wpUser1->id,
            'course_id' => $course->id,
            'status' => 'active',
        ]);

        $this->assertDatabaseHas('course_user', [
            'user_id' => $wpUser2->id,
            'course_id' => $course->id,
            'status' => 'active',
        ]);

        // Assert admin user does not have access
        $this->assertDatabaseMissing('course_user', [
            'user_id' => $adminUser->id,
            'course_id' => $course->id,
        ]);
    }

    /** @test */
    public function it_skips_users_who_already_have_access()
    {
        $course = Course::factory()->create();
        $wpUser = User::factory()->create(['role' => 'user']);
        $adminUser = User::factory()->create(['role' => 'admin']);

        // Give user existing access
        CourseUser::create([
            'user_id' => $wpUser->id,
            'course_id' => $course->id,
            'status' => 'active',
        ]);

        // Grant bulk access
        Livewire::actingAs($adminUser)
            ->test(Settings::class)
            ->set('selectedCourseId', $course->id)
            ->call('grantBulkCourseAccess');

        // Assert only one record exists (not duplicated)
        $this->assertEquals(1, CourseUser::where('user_id', $wpUser->id)
            ->where('course_id', $course->id)
            ->count());
    }

    /** @test */
    public function it_validates_course_selection()
    {
        $adminUser = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($adminUser)
            ->test(Settings::class)
            ->set('selectedCourseId', null)
            ->call('grantBulkCourseAccess')
            ->assertHasErrors(['selectedCourseId']);
    }

    /** @test */
    public function it_activates_inactive_access()
    {
        $course = Course::factory()->create();
        $wpUser = User::factory()->create(['role' => 'user']);
        $adminUser = User::factory()->create(['role' => 'admin']);

        // Give user inactive access
        $access = CourseUser::create([
            'user_id' => $wpUser->id,
            'course_id' => $course->id,
            'status' => 'inactive',
        ]);

        // Grant bulk access
        Livewire::actingAs($adminUser)
            ->test(Settings::class)
            ->set('selectedCourseId', $course->id)
            ->call('grantBulkCourseAccess');

        // Assert access is now active
        $this->assertDatabaseHas('course_user', [
            'user_id' => $wpUser->id,
            'course_id' => $course->id,
            'status' => 'active',
        ]);
    }
}

<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Course;
use App\Models\Lesson;
use App\Livewire\Admin\Dashboard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

/**
 * Feature: dashboard-dynamic-data-fix, Property 1: Stats accuracy
 * 
 * For any dashboard state, the displayed counts for users, courses, and lessons 
 * should exactly match the actual counts in the database
 * 
 * Validates: Requirements 1.1, 1.2, 1.3
 */
class DashboardStatsPropertyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Property Test: Stats accuracy across random database states
     * 
     * This test runs 100 iterations with different random counts of users,
     * courses, and lessons to verify that the dashboard always displays
     * accurate counts matching the database.
     * 
     * @dataProvider randomDatabaseStatesProvider
     */
    public function test_property_dashboard_stats_match_database_counts(
        int $userCount,
        int $courseCount,
        int $lessonCount
    ): void {
        // Arrange: Create random number of records in database
        User::factory()->count($userCount)->create();
        
        // Create courses - if we need lessons, ensure we have at least one course
        $actualCourseCount = max($courseCount, ($lessonCount > 0 ? 1 : 0));
        if ($actualCourseCount > 0) {
            $courses = Course::factory()->count($actualCourseCount)->create();
            
            // Create lessons distributed across courses
            if ($lessonCount > 0) {
                foreach (range(1, $lessonCount) as $i) {
                    Lesson::factory()->create([
                        'course_id' => $courses->random()->id
                    ]);
                }
            }
        }

        // Act: Create dashboard component and call mount to load stats
        $dashboard = new Dashboard();
        $dashboard->mount();

        // Assert: Verify counts match database exactly
        // The key property is that dashboard stats ALWAYS match actual database counts
        $actualUserCount = User::count();
        $actualCourseCount = Course::count();
        $actualLessonCount = Lesson::count();

        $this->assertEquals(
            $actualUserCount,
            $dashboard->userCount,
            "User count mismatch: database has {$actualUserCount}, dashboard shows {$dashboard->userCount}"
        );

        $this->assertEquals(
            $actualCourseCount,
            $dashboard->courseCount,
            "Course count mismatch: database has {$actualCourseCount}, dashboard shows {$dashboard->courseCount}"
        );

        $this->assertEquals(
            $actualLessonCount,
            $dashboard->lessonCount,
            "Lesson count mismatch: database has {$actualLessonCount}, dashboard shows {$dashboard->lessonCount}"
        );
    }

    /**
     * Data provider for property-based testing
     * Generates 100 random database states to test the property
     * 
     * @return array<int, array<int, int>>
     */
    public static function randomDatabaseStatesProvider(): array
    {
        $states = [];
        
        // Generate 100 random test cases
        for ($i = 0; $i < 100; $i++) {
            $states[] = [
                'userCount' => rand(0, 50),      // Random users: 0-50
                'courseCount' => rand(0, 30),    // Random courses: 0-30
                'lessonCount' => rand(0, 100),   // Random lessons: 0-100
            ];
        }
        
        // Add specific edge cases
        $states[] = [0, 0, 0];           // Empty database
        $states[] = [1, 0, 0];           // Only users
        $states[] = [0, 1, 0];           // Only courses (no lessons)
        $states[] = [0, 1, 1];           // Only courses with lessons (no users)
        $states[] = [100, 100, 500];     // Large numbers
        
        return $states;
    }
}

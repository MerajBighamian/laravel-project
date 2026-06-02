<?php

namespace App\Livewire\User;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    public function render()
    {
        $user = Auth::user();
        
        // Get user's courses with active access and eager load progress data
        $courses = $user->courses()
            ->wherePivot('status', 'active')
            ->withCount('lessons')
            ->with(['lessons' => function($query) use ($user) {
                $query->with(['progress' => function($q) use ($user) {
                    $q->where('user_id', $user->id);
                }]);
            }])
            ->get();

        // Calculate overall course completion percentage for each course
        $courses->each(function($course) {
            $totalLessons = $course->lessons->count();
            
            if ($totalLessons > 0) {
                $completedLessons = $course->lessons->filter(function($lesson) {
                    return $lesson->progress->isNotEmpty() && $lesson->progress->first()->completed;
                })->count();
                
                $course->completion_percentage = round(($completedLessons / $totalLessons) * 100);
                
                // Determine if course has been started
                $course->has_progress = $course->lessons->some(function($lesson) {
                    return $lesson->progress->isNotEmpty();
                });
            } else {
                $course->completion_percentage = 0;
                $course->has_progress = false;
            }
        });

        return view('livewire.user.dashboard', [
            'courses' => $courses
        ])->layout('components.layouts.user', ['title' => 'دوره‌های من']);
    }
}

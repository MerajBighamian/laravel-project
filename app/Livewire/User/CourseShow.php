<?php

namespace App\Livewire\User;

use Livewire\Component;
use App\Models\Course;
use App\Models\LessonProgress;
use Illuminate\Support\Facades\Auth;

class CourseShow extends Component
{
    public $courseId;
    public $selectedLessonId;
    public $lastPosition = 0;

    protected $listeners = ['updateProgress', 'markComplete'];

    public function mount($courseId)
    {
        $this->courseId = $courseId;
        
        // Check if user has access to this course
        $hasAccess = Auth::user()->courses()
            ->where('course_id', $courseId)
            ->wherePivot('status', 'active')
            ->exists();

        if (!$hasAccess) {
            abort(403, 'شما به این دوره دسترسی ندارید');
        }

        // Load last watched lesson for the course
        $lastProgress = LessonProgress::where('user_id', Auth::id())
            ->where('course_id', $courseId)
            ->orderBy('updated_at', 'desc')
            ->first();

        if ($lastProgress) {
            $this->selectedLessonId = $lastProgress->lesson_id;
            $this->lastPosition = $lastProgress->last_position;
        } else {
            // Select first lesson by default if no progress exists
            $course = Course::with('lessons')->findOrFail($courseId);
            if ($course->lessons->count() > 0) {
                $this->selectedLessonId = $course->lessons->first()->id;
            }
        }
    }

    public function selectLesson($lessonId)
    {
        $this->selectedLessonId = $lessonId;
        
        // Load lesson progress data
        $progress = LessonProgress::where('user_id', Auth::id())
            ->where('lesson_id', $lessonId)
            ->first();

        if ($progress) {
            $this->lastPosition = $progress->last_position;
        } else {
            $this->lastPosition = 0;
        }

        // Emit event to JavaScript with last position
        $this->dispatch('lessonSelected', [
            'lessonId' => $lessonId,
            'lastPosition' => $this->lastPosition
        ]);
    }

    /**
     * Update lesson progress
     * Requirements: 3.5, 5.3
     */
    public function updateProgress($lessonId, $position, $percentage)
    {
        $progress = LessonProgress::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'lesson_id' => $lessonId,
                'course_id' => $this->courseId,
            ],
            [
                'last_position' => $position,
                'progress_percentage' => $percentage,
            ]
        );

        // Auto-complete when progress >= 90%
        if ($percentage >= 90 && !$progress->completed) {
            $progress->update([
                'completed' => true,
                'completed_at' => now(),
            ]);
        }
        
        // Don't re-render the component
        $this->skipRender();
    }

    /**
     * Mark lesson as complete
     * Requirements: 3.5, 5.3
     */
    public function markComplete($lessonId)
    {
        LessonProgress::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'lesson_id' => $lessonId,
                'course_id' => $this->courseId,
            ],
            [
                'completed' => true,
                'completed_at' => now(),
                'progress_percentage' => 100,
            ]
        );
        
        // Don't re-render the component
        $this->skipRender();
    }

    public function render()
    {
        $course = Course::with(['lessons' => function($query) {
            $query->orderBy('sort')
                ->with(['userProgress' => function($q) {
                    $q->where('user_id', Auth::id());
                }]);
        }])->findOrFail($this->courseId);

        $selectedLesson = null;
        if ($this->selectedLessonId) {
            $selectedLesson = $course->lessons->firstWhere('id', $this->selectedLessonId);
        }

        return view('livewire.user.course-show', [
            'course' => $course,
            'selectedLesson' => $selectedLesson
        ])->layout('components.layouts.user', ['title' => $course->name]);
    }
}

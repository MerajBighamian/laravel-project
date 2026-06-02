<?php

namespace App\Livewire\Admin\Lessons;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Lesson;
use App\Models\Course;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $courseFilter = '';

    protected $queryString = ['search', 'courseFilter'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingCourseFilter()
    {
        $this->resetPage();
    }

    public function delete($lessonId)
    {
        $lesson = Lesson::findOrFail($lessonId);
        $lesson->delete();
        
        session()->flash('message', 'درس با موفقیت حذف شد.');
    }

    public function render()
    {
        $lessons = Lesson::query()
            ->with('course')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->courseFilter, function ($query) {
                $query->where('course_id', $this->courseFilter);
            })
            ->orderBy('sort')
            ->paginate(15);

        $courses = Course::orderBy('name')->get();

        return view('livewire.admin.lessons.index', [
            'lessons' => $lessons,
            'courses' => $courses
        ])->layout('components.layouts.admin', ['title' => 'مدیریت دروس']);
    }
}

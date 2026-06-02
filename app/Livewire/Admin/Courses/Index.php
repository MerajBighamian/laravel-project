<?php

namespace App\Livewire\Admin\Courses;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Course;

class Index extends Component
{
    use WithPagination;

    public $search = '';

    protected $queryString = ['search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function delete($courseId)
    {
        $course = Course::findOrFail($courseId);
        
        // حذف دوره (درس‌های مرتبط به صورت خودکار حذف می‌شوند اگر cascade تنظیم شده باشد)
        $course->delete();
        
        session()->flash('message', 'دوره با موفقیت حذف شد.');
    }

    public function render()
    {
        $courses = Course::query()
            ->withCount('lessons')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%');
                });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.courses.index', [
            'courses' => $courses
        ])->layout('components.layouts.admin', ['title' => 'مدیریت دوره‌ها']);
    }
}

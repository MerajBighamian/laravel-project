<?php

namespace App\Livewire\Admin\CourseAccess;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\CourseUser;
use App\Models\User;
use App\Models\Course;
use Illuminate\Support\Facades\DB;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public int $perPage = 10;

    protected $queryString = ['search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function toggleStatus(int $userId, int $courseId)
    {
        $access = CourseUser::where('user_id', $userId)
            ->where('course_id', $courseId)
            ->firstOrFail();

        $newStatus = $access->status === 'active' ? 'inactive' : 'active';
        $access->status = $newStatus;
        $access->save();

        session()->flash('message', 'وضعیت دسترسی با موفقیت تغییر کرد');
    }

    public function deleteAccess(int $userId, int $courseId)
    {
        try {
            CourseUser::where('user_id', $userId)
                ->where('course_id', $courseId)
                ->delete();

            session()->flash('message', 'دسترسی با موفقیت حذف شد');
        } catch (\Exception $e) {
            session()->flash('error', 'خطا در حذف دسترسی. لطفاً دوباره تلاش کنید');
        }
    }

    public function render()
    {
        $accesses = CourseUser::query()
            ->with(['user', 'course'])
            ->when($this->search, function ($query) {
                $query->whereHas('user', function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('family', 'like', '%' . $this->search . '%');
                })
                ->orWhereHas('course', function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%');
                });
            })
            ->latest()
            ->paginate($this->perPage);

        return view('livewire.admin.course-access.index', [
            'accesses' => $accesses
        ])->layout('components.layouts.admin', ['title' => 'مدیریت دسترسی‌ها']);
    }
}

<?php

namespace App\Livewire\Admin\CourseAccess;

use Livewire\Component;
use App\Models\User;
use App\Models\Course;

class Manage extends Component
{
    public $userSearch = '';
    public $courseSearch = '';
    public $selectedUser = null;
    public $selectedCourse = null;
    public $status = 'active';
    
    public $searchResults = [];
    public $courseResults = [];
    public $showUserResults = false;
    public $showCourseResults = false;

    public function updatedUserSearch()
    {
        if (strlen($this->userSearch) >= 2) {
            $this->searchResults = User::where(function($query) {
                $query->where('name', 'like', '%' . $this->userSearch . '%')
                      ->orWhere('family', 'like', '%' . $this->userSearch . '%')
                      ->orWhere('email', 'like', '%' . $this->userSearch . '%');
            })
            ->limit(10)
            ->get();
            $this->showUserResults = true;
        } else {
            $this->searchResults = [];
            $this->showUserResults = false;
        }
    }

    public function selectUser($userId)
    {
        $this->selectedUser = User::find($userId);
        $this->userSearch = $this->selectedUser->full_name;
        $this->showUserResults = false;
    }

    public function clearUser()
    {
        $this->selectedUser = null;
        $this->userSearch = '';
        $this->searchResults = [];
    }

    public function updatedCourseSearch()
    {
        if (strlen($this->courseSearch) >= 2) {
            $this->courseResults = Course::where(function($query) {
                $query->where('name', 'like', '%' . $this->courseSearch . '%')
                      ->orWhere('description', 'like', '%' . $this->courseSearch . '%');
            })
            ->limit(10)
            ->get();
            $this->showCourseResults = true;
        } else {
            $this->courseResults = [];
            $this->showCourseResults = false;
        }
    }

    public function selectCourse($courseId)
    {
        $this->selectedCourse = Course::find($courseId);
        $this->courseSearch = $this->selectedCourse->name;
        $this->showCourseResults = false;
    }

    public function clearCourse()
    {
        $this->selectedCourse = null;
        $this->courseSearch = '';
        $this->courseResults = [];
    }

    public function grantAccess()
    {
        if (!$this->selectedUser || !$this->selectedCourse) {
            session()->flash('error', 'لطفاً کاربر و دوره را انتخاب کنید.');
            return;
        }

        // بررسی اینکه آیا قبلاً دسترسی دارد
        if ($this->selectedUser->courses()->where('course_id', $this->selectedCourse->id)->exists()) {
            session()->flash('error', 'این کاربر قبلاً به این دوره دسترسی دارد.');
            return;
        }

        // اضافه کردن دسترسی
        $this->selectedUser->courses()->attach($this->selectedCourse->id, [
            'status' => $this->status,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        session()->flash('message', 'دسترسی با موفقیت اضافه شد.');

        // پاک کردن فرم
        $this->clearUser();
        $this->clearCourse();
        $this->status = 'active';
    }

    public function render()
    {
        // لیست دسترسی‌های اخیر
        $recentAccess = \DB::table('course_user')
            ->join('users', 'course_user.user_id', '=', 'users.id')
            ->join('courses', 'course_user.course_id', '=', 'courses.id')
            ->select(
                'course_user.*',
                'users.name as user_name',
                'users.family as user_family',
                'users.email as user_email',
                'courses.name as course_name'
            )
            ->orderBy('course_user.created_at', 'desc')
            ->limit(10)
            ->get();

        return view('livewire.admin.course-access.manage', [
            'recentAccess' => $recentAccess
        ])->layout('components.layouts.admin', ['title' => 'مدیریت دسترسی دوره‌ها']);
    }
}

<?php

namespace App\Livewire\Admin\CourseAccess;

use Livewire\Component;
use App\Models\User;
use App\Models\Course;
use App\Models\CourseUser;

class Create extends Component
{
    public string $userSearch = '';
    public string $courseSearch = '';
    public ?int $selectedUserId = null;
    public ?int $selectedCourseId = null;
    public string $selectedUserName = '';
    public string $selectedCourseName = '';
    public array $userResults = [];
    public array $courseResults = [];
    public bool $showUserDropdown = false;
    public bool $showCourseDropdown = false;

    public function updatedUserSearch()
    {
        $this->showUserDropdown = false;
        $this->userResults = [];
        
        if (mb_strlen($this->userSearch) < 2) {
            return;
        }

        $this->userResults = User::query()
            ->where(function ($query) {
                $query->where('name', 'like', '%' . $this->userSearch . '%')
                      ->orWhere('family', 'like', '%' . $this->userSearch . '%');
            })
            ->limit(10)
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'family' => $user->family,
                    'full_name' => $user->full_name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                ];
            })
            ->toArray();

        $this->showUserDropdown = count($this->userResults) > 0;
    }

    public function updatedCourseSearch()
    {
        $this->showCourseDropdown = false;
        $this->courseResults = [];
        
        if (mb_strlen($this->courseSearch) < 2) {
            return;
        }

        $this->courseResults = Course::query()
            ->where('name', 'like', '%' . $this->courseSearch . '%')
            ->limit(10)
            ->get()
            ->map(function ($course) {
                return [
                    'id' => $course->id,
                    'name' => $course->name,
                    'price' => $course->price,
                    'formatted_price' => $course->formatted_price,
                ];
            })
            ->toArray();

        $this->showCourseDropdown = count($this->courseResults) > 0;
    }

    public function selectUser(int $userId, string $userName)
    {
        $this->selectedUserId = $userId;
        $this->selectedUserName = $userName;
        $this->userSearch = $userName;
        $this->showUserDropdown = false;
        $this->userResults = [];
    }

    public function selectCourse(int $courseId, string $courseName)
    {
        $this->selectedCourseId = $courseId;
        $this->selectedCourseName = $courseName;
        $this->courseSearch = $courseName;
        $this->showCourseDropdown = false;
        $this->courseResults = [];
    }

    public function grantAccess()
    {
        // Validation
        if (!$this->selectedUserId || !$this->selectedCourseId) {
            session()->flash('error', 'لطفاً کاربر و دوره را انتخاب کنید');
            return;
        }

        // Check if user and course exist
        $user = User::find($this->selectedUserId);
        $course = Course::find($this->selectedCourseId);

        if (!$user || !$course) {
            session()->flash('error', 'کاربر یا دوره انتخاب شده معتبر نیست');
            return;
        }

        // Check for duplicate access
        $existingAccess = CourseUser::where('user_id', $this->selectedUserId)
            ->where('course_id', $this->selectedCourseId)
            ->first();

        if ($existingAccess) {
            session()->flash('error', 'این کاربر قبلاً به این دوره دسترسی دارد');
            return;
        }

        // Create access
        try {
            CourseUser::create([
                'user_id' => $this->selectedUserId,
                'course_id' => $this->selectedCourseId,
                'status' => 'active',
            ]);

            session()->flash('message', 'دسترسی با موفقیت ایجاد شد');
            $this->resetForm();
        } catch (\Exception $e) {
            session()->flash('error', 'خطا در ایجاد دسترسی. لطفاً دوباره تلاش کنید');
        }
    }

    public function resetForm()
    {
        $this->userSearch = '';
        $this->courseSearch = '';
        $this->selectedUserId = null;
        $this->selectedCourseId = null;
        $this->selectedUserName = '';
        $this->selectedCourseName = '';
        $this->userResults = [];
        $this->courseResults = [];
        $this->showUserDropdown = false;
        $this->showCourseDropdown = false;
    }

    public function render()
    {
        return view('livewire.admin.course-access.create')
            ->layout('components.layouts.admin', ['title' => 'افزودن دسترسی به دوره']);
    }
}

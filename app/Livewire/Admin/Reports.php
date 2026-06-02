<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Support\Facades\DB;

class Reports extends Component
{
    public function render()
    {
        // آمار کلی
        $totalUsers = User::count();
        $totalCourses = Course::count();
        $totalLessons = Lesson::count();
        $totalRevenue = Course::sum('price');

        // آمار نقش‌ها
        $adminCount = User::where('role', 'admin')->count();
        $userCount = User::where('role', 'user')->count();

        // آخرین ثبت‌نام‌ها (30 روز اخیر)
        $recentRegistrations = User::where('created_at', '>=', now()->subDays(30))->count();

        // دوره‌های پرطرفدار
        $popularCourses = Course::withCount('users')
            ->orderBy('users_count', 'desc')
            ->take(5)
            ->get();

        return view('livewire.admin.reports', [
            'totalUsers' => $totalUsers,
            'totalCourses' => $totalCourses,
            'totalLessons' => $totalLessons,
            'totalRevenue' => $totalRevenue,
            'adminCount' => $adminCount,
            'userCount' => $userCount,
            'recentRegistrations' => $recentRegistrations,
            'popularCourses' => $popularCourses,
        ])->layout('components.layouts.admin', ['title' => 'گزارشات']);
    }
}

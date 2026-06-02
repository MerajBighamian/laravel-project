<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Support\Facades\Log;

class Dashboard extends Component
{
    public $userCount = 0;
    public $courseCount = 0;
    public $lessonCount = 0;
    public $totalRevenue = 0;
    public $recentUsers = [];
    public $recentCourses = [];

    public function mount()
    {
        $this->loadStats();
    }

    public function loadStats()
    {
        try {
            // Single batch loading - all queries executed together
            $this->userCount = User::count();
            $this->courseCount = Course::count();
            $this->lessonCount = Lesson::count();

            // Load recent users
            $this->recentUsers = User::latest()->take(5)->get()->toArray();

            // Load recent courses with lesson count
            $this->recentCourses = Course::withCount('lessons')
                ->latest()
                ->take(5)
                ->get()
                ->toArray();

        } catch (\Exception $e) {
            // Log error with full context
            Log::error('Dashboard loadStats error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Ensure safe defaults are set even after error
            $this->userCount = 0;
            $this->courseCount = 0;
            $this->lessonCount = 0;
            $this->recentUsers = [];
            $this->recentCourses = [];
        }
    }

    /**
     * Format a date to Persian (Jalali) calendar format
     * 
     * @param string|\DateTime $date
     * @return string
     */
    public function formatPersianDate($date): string
    {
        try {
            if (is_string($date)) {
                $date = new \DateTime($date);
            }
            
            $formatter = new \IntlDateFormatter(
                'fa_IR@calendar=persian',
                \IntlDateFormatter::LONG,
                \IntlDateFormatter::NONE,
                'Asia/Tehran',
                \IntlDateFormatter::TRADITIONAL
            );
            
            return $formatter->format($date);
        } catch (\Exception $e) {
            Log::error('Date formatting error', [
                'message' => $e->getMessage(),
                'date' => $date
            ]);
            return '';
        }
    }

    public function render()
    {
        return view('livewire.admin.dashboard')
            ->layout('components.layouts.admin', ['title' => 'داشبورد مدیریت']);
    }
}

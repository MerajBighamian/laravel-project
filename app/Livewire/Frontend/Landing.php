<?php

namespace App\Livewire\Frontend;

use Livewire\Component;
use App\Models\Course;

class Landing extends Component
{
    public function render()
    {

        // Get featured courses (you can add a 'featured' column later)
        $courses = Course::withCount('lessons')
            ->latest()
            ->take(6)
            ->get();

        return view('livewire.frontend.home', [
            'courses' => $courses,
        ])->layout('components.layouts.landing', ['title' => 'لیکا پیستری - آموزش شیرینی‌پزی از صفر تا صد']);
    }
}

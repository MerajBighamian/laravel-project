<?php

namespace App\Livewire\Admin\Lessons;

use Livewire\Component;
use App\Models\Lesson;
use App\Models\Course;

class Create extends Component
{
    public $name = '';
    public $course_id = '';
    public $video_link = '';
    public $description = '';
    public $sort = 1;

    protected function rules()
    {
        return [
            'name' => 'required|min:3|max:255',
            'course_id' => 'required|exists:courses,id',
            'video_link' => 'nullable|url',
            'description' => 'required|min:10',
            'sort' => 'required|integer|min:1',
        ];
    }

    protected $messages = [
        'name.required' => 'نام درس الزامی است',
        'name.min' => 'نام درس باید حداقل 3 کاراکتر باشد',
        'course_id.required' => 'انتخاب دوره الزامی است',
        'course_id.exists' => 'دوره انتخاب شده معتبر نیست',
        'video_link.url' => 'فرمت لینک ویدیو صحیح نیست',
        'description.required' => 'توضیحات الزامی است',
        'description.min' => 'توضیحات باید حداقل 10 کاراکتر باشد',
        'sort.required' => 'ترتیب نمایش الزامی است',
        'sort.integer' => 'ترتیب نمایش باید عدد باشد',
        'sort.min' => 'ترتیب نمایش باید حداقل 1 باشد',
    ];

    public function mount()
    {
        // تنظیم ترتیب پیش‌فرض به آخرین درس + 1
        $lastLesson = Lesson::orderBy('sort', 'desc')->first();
        $this->sort = $lastLesson ? $lastLesson->sort + 1 : 1;
    }

    public function save()
    {
        $this->validate();

        Lesson::create([
            'name' => $this->name,
            'course_id' => $this->course_id,
            'video_link' => $this->video_link,
            'description' => $this->description,
            'sort' => $this->sort,
        ]);

        session()->flash('message', 'درس با موفقیت ایجاد شد.');

        return redirect()->route('admin.lessons.index');
    }

    public function render()
    {
        $courses = Course::orderBy('name')->get();

        return view('livewire.admin.lessons.create', [
            'courses' => $courses
        ])->layout('components.layouts.admin', ['title' => 'افزودن درس جدید']);
    }
}

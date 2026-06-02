<?php

namespace App\Livewire\Admin\Courses;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Course;
use Illuminate\Support\Str;

class Create extends Component
{
    use WithFileUploads;

    public $name = '';
    public $slug = '';
    public $description = '';
    public $price = '';
    public $cover_image;

    protected function rules()
    {
        return [
            'name' => 'required|min:3|max:255',
            'slug' => 'required|unique:courses,slug|alpha_dash',
            'description' => 'required|min:10',
            'price' => 'required|numeric|min:0',
            'cover_image' => 'nullable|image|max:2048', // 2MB max
        ];
    }

    protected $messages = [
        'name.required' => 'نام دوره الزامی است',
        'name.min' => 'نام دوره باید حداقل 3 کاراکتر باشد',
        'slug.required' => 'نامک (Slug) الزامی است',
        'slug.unique' => 'این نامک قبلاً استفاده شده است',
        'slug.alpha_dash' => 'نامک فقط می‌تواند شامل حروف، اعداد، خط تیره و زیرخط باشد',
        'description.required' => 'توضیحات الزامی است',
        'description.min' => 'توضیحات باید حداقل 10 کاراکتر باشد',
        'price.required' => 'قیمت الزامی است',
        'price.numeric' => 'قیمت باید عدد باشد',
        'price.min' => 'قیمت نمی‌تواند منفی باشد',
        'cover_image.image' => 'فایل باید تصویر باشد',
        'cover_image.max' => 'حجم تصویر نباید بیشتر از 2 مگابایت باشد',
    ];

    public function updatedName($value)
    {
        // تولید خودکار slug از نام
        $this->slug = Str::slug($value);
    }

    public function save()
    {
        $this->validate();

        $coverImagePath = null;
        if ($this->cover_image) {
            $coverImagePath = $this->cover_image->store('courses/covers', 'public');
        }

        Course::create([
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'cover_image' => $coverImagePath,
            'price' => $this->price,
        ]);

        session()->flash('message', 'دوره با موفقیت ایجاد شد.');

        return redirect()->route('admin.courses.index');
    }

    public function render()
    {
        return view('livewire.admin.courses.create')
            ->layout('components.layouts.admin', ['title' => 'افزودن دوره جدید']);
    }
}

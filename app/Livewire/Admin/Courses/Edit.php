<?php

namespace App\Livewire\Admin\Courses;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Course;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class Edit extends Component
{
    use WithFileUploads;

    public Course $course;
    public $name = '';
    public $slug = '';
    public $description = '';
    public $price = '';
    public $cover_image;
    public $existing_cover;

    public function mount(Course $course)
    {
        $this->course = $course;
        $this->name = $course->name;
        $this->slug = $course->slug;
        $this->description = $course->description;
        $this->price = $course->price;
        $this->existing_cover = $course->cover_image;
    }

    protected function rules()
    {
        return [
            'name' => 'required|min:3|max:255',
            'slug' => ['required', 'alpha_dash', Rule::unique('courses')->ignore($this->course->id)],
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

    public function removeCover()
    {
        if ($this->existing_cover) {
            Storage::disk('public')->delete($this->existing_cover);
            $this->course->update(['cover_image' => null]);
            $this->existing_cover = null;
            session()->flash('message', 'تصویر کاور با موفقیت حذف شد.');
        }
    }

    public function update()
    {
        $this->validate();

        $coverImagePath = $this->existing_cover;
        
        if ($this->cover_image) {
            // Delete old cover if exists
            if ($this->existing_cover) {
                Storage::disk('public')->delete($this->existing_cover);
            }
            $coverImagePath = $this->cover_image->store('courses/covers', 'public');
        }

        $this->course->update([
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'cover_image' => $coverImagePath,
            'price' => $this->price,
        ]);

        session()->flash('message', 'دوره با موفقیت به‌روزرسانی شد.');

        return redirect()->route('admin.courses.index');
    }

    public function render()
    {
        return view('livewire.admin.courses.edit')
            ->layout('components.layouts.admin', ['title' => 'ویرایش دوره']);
    }
}

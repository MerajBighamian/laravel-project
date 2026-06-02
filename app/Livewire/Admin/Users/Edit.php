<?php

namespace App\Livewire\Admin\Users;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class Edit extends Component
{
    public User $user;
    public $name = '';
    public $family = '';
    public $email = '';
    public $phone = '';
    public $password = '';
    public $password_confirmation = '';
    public $role = 'user';

    public function mount(User $user)
    {
        $this->user = $user;
        $this->name = $user->name;
        $this->family = $user->family;
        $this->email = $user->email;
        $this->phone = $user->phone;
        $this->role = $user->role;
    }

    protected function rules()
    {
        return [
            'name' => 'required|min:2|max:255',
            'family' => 'required|min:2|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($this->user->id)],
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|min:8|confirmed',
            'role' => 'required|in:user,admin',
        ];
    }

    protected $messages = [
        'name.required' => 'نام الزامی است',
        'name.min' => 'نام باید حداقل 2 کاراکتر باشد',
        'family.required' => 'نام خانوادگی الزامی است',
        'family.min' => 'نام خانوادگی باید حداقل 2 کاراکتر باشد',
        'email.required' => 'ایمیل الزامی است',
        'email.email' => 'فرمت ایمیل صحیح نیست',
        'email.unique' => 'این ایمیل قبلاً ثبت شده است',
        'password.min' => 'رمز عبور باید حداقل 8 کاراکتر باشد',
        'password.confirmed' => 'تکرار رمز عبور مطابقت ندارد',
        'role.required' => 'نقش کاربر الزامی است',
    ];

    public function update()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'family' => $this->family,
            'email' => $this->email,
            'phone' => $this->phone,
            'role' => $this->role,
        ];

        // اگر رمز عبور وارد شده باشد، آن را هم به‌روزرسانی کن
        if (!empty($this->password)) {
            $data['password'] = Hash::make($this->password);
        }

        $this->user->update($data);

        session()->flash('message', 'کاربر با موفقیت به‌روزرسانی شد.');

        return redirect()->route('admin.users.index');
    }

    public function render()
    {
        return view('livewire.admin.users.edit')
            ->layout('components.layouts.admin', ['title' => 'ویرایش کاربر']);
    }
}

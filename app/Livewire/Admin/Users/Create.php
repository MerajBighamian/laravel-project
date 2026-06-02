<?php

namespace App\Livewire\Admin\Users;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class Create extends Component
{
    public $name = '';
    public $family = '';
    public $email = '';
    public $phone = '';
    public $password = '';
    public $password_confirmation = '';
    public $role = 'user';

    protected function rules()
    {
        return [
            'name' => 'required|min:2|max:255',
            'family' => 'required|min:2|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|min:8|confirmed',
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
        'password.required' => 'رمز عبور الزامی است',
        'password.min' => 'رمز عبور باید حداقل 8 کاراکتر باشد',
        'password.confirmed' => 'تکرار رمز عبور مطابقت ندارد',
        'role.required' => 'نقش کاربر الزامی است',
    ];

    public function save()
    {
        $this->validate();

        User::create([
            'name' => $this->name,
            'family' => $this->family,
            'email' => $this->email,
            'phone' => $this->phone,
            'password' => Hash::make($this->password),
            'role' => $this->role,
        ]);

        session()->flash('message', 'کاربر با موفقیت ایجاد شد.');

        return redirect()->route('admin.users.index');
    }

    public function render()
    {
        return view('livewire.admin.users.create')
            ->layout('components.layouts.admin', ['title' => 'افزودن کاربر جدید']);
    }
}

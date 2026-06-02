<?php

namespace App\Livewire\User;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class Profile extends Component
{
    use WithFileUploads;
    public $name;
    public $family;
    public $email;
    public $phone;
    public $avatar;

    public function mount()
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->family = $user->family;
        $this->email = $user->email;
        $this->phone = $user->phone;
        $this->avatar = null;
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'family' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore(Auth::id())],
            'phone' => ['nullable', 'string', 'max:20'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ];
    }

    public function updateProfile()
    {
        $this->validate();

        $user = Auth::user();

        $emailChanged = $this->email !== $user->email;

        // Handle avatar upload
        if ($this->avatar instanceof \Livewire\TemporaryUploadedFile) {
            // remove previous avatar
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            $path = $this->avatar->store('avatars', 'public');
            $user->avatar = $path;
        }

        $user->name = $this->name;
        $user->family = $this->family;
        $user->phone = $this->phone;

        if ($emailChanged) {
            $user->email = $this->email;
            $user->email_verified_at = null;
        }

        $user->save();

        if ($emailChanged) {
            // send verification email
            $user->sendEmailVerificationNotification();
            session()->flash('success', 'اطلاعات ذخیره شد — ایمیل تایید به ایمیل جدید ارسال شد.');
        } else {
            session()->flash('success', 'اطلاعات پروفایل با موفقیت ذخیره شد');
        }
    }

    public function render()
    {
        return view('livewire.user.profile')
            ->layout('components.layouts.user', ['title' => 'پروفایل']);
    }
}

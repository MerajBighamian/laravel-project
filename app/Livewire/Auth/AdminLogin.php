<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class AdminLogin extends Component
{
    public string $email = '';
    public string $password = '';
    public bool $remember = false;

    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // Rate limiting
        $key = 'admin-login:' . request()->ip();
        
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            
            throw ValidationException::withMessages([
                'email' => "تعداد تلاش‌های شما بیش از حد مجاز است. لطفاً {$seconds} ثانیه دیگر تلاش کنید.",
            ]);
        }

        // Attempt login
        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            // Check if user is admin
            if (Auth::user()->isAdmin()) {
                RateLimiter::clear($key);
                session()->regenerate();
                return redirect()->intended(route('admin.dashboard'));
            } else {
                Auth::logout();
                RateLimiter::hit($key, 60);
                
                throw ValidationException::withMessages([
                    'email' => 'شما دسترسی ادمین ندارید.',
                ]);
            }
        }

        RateLimiter::hit($key, 60);

        throw ValidationException::withMessages([
            'email' => 'اطلاعات ورود صحیح نیست.',
        ]);
    }

    public function render()
    {
        return view('livewire.auth.admin-login')
            ->layout('components.layouts.guest', ['title' => 'ورود ادمین']);
    }
}

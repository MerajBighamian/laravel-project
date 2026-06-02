<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use App\Models\User;
use App\Models\OtpCode;
use App\Services\SmsService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class UserLogin extends Component
{
    public string $loginMethod = 'otp'; // 'otp' or 'password'
    public string $phone = '';
    public string $email = '';
    public string $password = '';
    public string $code = '';
    public bool $codeSent = false;
    public int $resendTimer = 0;

    protected $smsService;

    public function boot(SmsService $smsService)
    {
        $this->smsService = $smsService;
    }

    public function switchMethod()
    {
        $this->loginMethod = $this->loginMethod === 'otp' ? 'password' : 'otp';
        $this->reset(['phone', 'email', 'password', 'code', 'codeSent']);
    }

    public function loginWithPassword()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email.required' => 'ایمیل الزامی است',
            'email.email' => 'ایمیل معتبر نیست',
            'password.required' => 'رمز عبور الزامی است',
            'password.min' => 'رمز عبور باید حداقل 6 کاراکتر باشد',
        ]);

        // Rate limiting
        $key = 'user-login:' . request()->ip();
        
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            
            throw ValidationException::withMessages([
                'email' => "تعداد تلاش‌های شما بیش از حد مجاز است. لطفاً {$seconds} ثانیه دیگر تلاش کنید.",
            ]);
        }

        // Attempt login
        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], true)) {
            $user = Auth::user();
            
            // Check if user is not admin
            if (!$user->isAdmin()) {
                // Check device limit
                if (!\App\Models\UserDevice::canLogin($user->id)) {
                    Auth::logout();
                    
                    throw ValidationException::withMessages([
                        'email' => 'شما قبلاً از دستگاه دیگری وارد شده‌اید. لطفاً ابتدا از آن دستگاه خارج شوید.',
                    ]);
                }

                // Register device
                $device = \App\Models\UserDevice::registerDevice($user->id);
                \App\Models\UserDevice::deactivateOtherDevices($user->id, $device->device_id);

                RateLimiter::clear($key);
                session()->regenerate();
                return redirect()->intended(route('user.dashboard'));
            } else {
                Auth::logout();
                RateLimiter::hit($key, 60);
                
                throw ValidationException::withMessages([
                    'email' => 'لطفاً از صفحه ورود ادمین استفاده کنید.',
                ]);
            }
        }

        RateLimiter::hit($key, 60);

        throw ValidationException::withMessages([
            'email' => 'اطلاعات ورود صحیح نیست.',
        ]);
    }

    public function sendCode()
    {
        $this->validate([
            'phone' => 'required|regex:/^09[0-9]{9}$/',
        ], [
            'phone.required' => 'شماره موبایل الزامی است',
            'phone.regex' => 'شماره موبایل معتبر نیست',
        ]);

        // Rate limiting
        $key = 'otp-send:' . $this->phone;
        
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            
            throw ValidationException::withMessages([
                'phone' => "لطفاً {$seconds} ثانیه دیگر تلاش کنید.",
            ]);
        }

        // Check if user exists
        $user = User::where('phone', $this->phone)->first();
        
        $isNewUser = false;
        if (!$user) {
            // Create new user (auto-registration)
            $user = User::create([
                'phone' => $this->phone,
                'email' => $this->phone . '@likapastry.com', // Generate email from phone
                'name' => 'کاربر',
                'family' => substr($this->phone, -4),
                'role' => 'user',
                'password' => bcrypt(str()->random(16)), // Random password
            ]);
            $isNewUser = true;
        }

        // Generate OTP
        $code = OtpCode::generate($this->phone);

        // Send SMS
        $result = $this->smsService->sendByPattern($this->phone, $code );

        if ($this->smsService->isSuccessful($result)) {
            $this->codeSent = true;
            $this->resendTimer = 120; // 2 minutes
            RateLimiter::hit($key, 120);
            
            if ($isNewUser) {
                session()->flash('message', 'خوش آمدید! کد تأیید برای ثبت‌نام به شماره موبایل شما ارسال شد.');
            } else {
                session()->flash('message', 'کد تأیید به شماره موبایل شما ارسال شد.');
            }
        } else {
            $errorMessage = $this->smsService->getErrorMessage($result);
            
            throw ValidationException::withMessages([
                'phone' => 'خطا در ارسال پیامک: ' . $errorMessage,
            ]);
        }
    }

    public function verifyCode()
    {
        $this->validate([
            'code' => 'required|digits:6',
        ], [
            'code.required' => 'کد تأیید الزامی است',
            'code.digits' => 'کد تأیید باید 6 رقم باشد',
        ]);

        // Rate limiting
        $key = 'otp-verify:' . $this->phone;
        
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            
            throw ValidationException::withMessages([
                'code' => "تعداد تلاش‌های شما بیش از حد مجاز است. لطفاً {$seconds} ثانیه دیگر تلاش کنید.",
            ]);
        }

        // Verify OTP
        if (OtpCode::verify($this->phone, $this->code)) {
            $user = User::where('phone', $this->phone)->first();
            
            if ($user) {
                // Check device limit
                if (!\App\Models\UserDevice::canLogin($user->id)) {
                    throw ValidationException::withMessages([
                        'code' => 'شما قبلاً از دستگاه دیگری وارد شده‌اید. لطفاً ابتدا از آن دستگاه خارج شوید.',
                    ]);
                }

                Auth::login($user);
                
                // Register device
                $device = \App\Models\UserDevice::registerDevice($user->id);
                \App\Models\UserDevice::deactivateOtherDevices($user->id, $device->device_id);

                RateLimiter::clear($key);
                session()->regenerate();
                
                return redirect()->intended(route('user.dashboard'));
            }
        }

        RateLimiter::hit($key, 60);

        throw ValidationException::withMessages([
            'code' => 'کد تأیید نامعتبر یا منقضی شده است.',
        ]);
    }

    public function resendCode()
    {
        $this->codeSent = false;
        $this->code = '';
        $this->sendCode();
    }

    public function render()
    {
        return view('livewire.auth.user-login')
            ->layout('components.layouts.guest', ['title' => 'ورود کاربر']);
    }
}

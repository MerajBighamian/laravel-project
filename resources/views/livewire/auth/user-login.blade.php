<div class="auth-card">


    <div class="auth-body">
        @if (session()->has('message'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('message') }}
            </div>
        @endif

        @if($loginMethod === 'password')
            <!-- Email/Password Login Form -->
            <form wire:submit.prevent="loginWithPassword">
            @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">
                        <i class="bi bi-envelope me-1"></i>
                        ایمیل
                    </label>
                    <input 
                        type="email" 
                        id="email"
                        wire:model="email"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="user@example.com"
                        required
                    >
                    @error('email')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">
                        <i class="bi bi-lock me-1"></i>
                        رمز عبور
                    </label>
                    <input 
                        type="password" 
                        id="password"
                        wire:model="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="••••••••"
                        required
                    >
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <button 
                    type="submit"
                    class="btn btn-primary"
                    wire:loading.attr="disabled"
                >
                    <span wire:loading.remove>
                        <i class="bi bi-box-arrow-in-left me-2"></i>
                        ورود
                    </span>
                    <span wire:loading>
                        <span class="spinner-border spinner-border-sm me-2"></span>
                        در حال ورود...
                    </span>
                </button>

                <div class="divider">
                    <span>یا</span>
                </div>

                <button 
                    type="button"
                    wire:click="switchMethod"
                    class="btn btn-secondary w-100"
                >
                    <i class="bi bi-phone me-2"></i>
                    ورود با کد یکبار مصرف
                </button>
            </form>
        @elseif(!$codeSent)
            <!-- Phone Number Form -->
            <form wire:submit.prevent="sendCode">
            @csrf
                <div class="alert alert-info mb-4" style="background: #e3f2fd; color: #1976d2; border: none;">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>ورود یا ثبت‌نام</strong>
                    <p class="mb-0 mt-2" style="font-size: 14px;">
                        اگر قبلاً ثبت‌نام کرده‌اید، وارد می‌شوید. در غیر این صورت، حساب کاربری شما ایجاد می‌شود.
                    </p>
                </div>

                <div class="mb-4">
                    <label for="phone" class="form-label">
                        <i class="bi bi-phone me-1"></i>
                        شماره موبایل
                    </label>
                    <input 
                        type="text" 
                        id="phone"
                        wire:model="phone"
                        class="form-control @error('phone') is-invalid @enderror"
                        placeholder="09123456789"
                        maxlength="11"
                        required
                        dir="ltr"
                        style="text-align: left;"
                    >
                    @error('phone')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    <small class="text-muted d-block mt-2">
                        <i class="bi bi-info-circle me-1"></i>
                        شماره موبایل خود را با 09 شروع کنید
                    </small>
                </div>

                <button 
                    type="submit"
                    class="btn btn-primary"
                    wire:loading.attr="disabled"
                >
                    <span wire:loading.remove>
                        <i class="bi bi-send me-2"></i>
                        ورود / ثبت‌نام
                    </span>
                    <span wire:loading>
                        <span class="spinner-border spinner-border-sm me-2"></span>
                        در حال ارسال کد...
                    </span>
                </button>

                <div class="divider">
                    <span>یا</span>
                </div>

                <button 
                    type="button"
                    wire:click="switchMethod"
                    class="btn btn-secondary w-100"
                >
                    <i class="bi bi-envelope me-2"></i>
                    ورود با ایمیل و رمز عبور
                </button>
            </form>
        @else
            <!-- OTP Verification Form -->
            <form wire:submit.prevent="verifyCode">
                <div class="alert alert-success mb-4" style="background: #e8f5e9; color: #2e7d32; border: none;">
                    <i class="bi bi-check-circle me-2"></i>
                    کد تأیید به شماره <strong dir="ltr">{{ $phone }}</strong> ارسال شد
                </div>

                <div class="mb-4">
                    <label for="code" class="form-label">
                        <i class="bi bi-shield-check me-1"></i>
                        کد تأیید
                    </label>
                    <input 
                        type="text" 
                        id="code"
                        wire:model="code"
                        class="form-control otp-input @error('code') is-invalid @enderror"
                        placeholder="- - - - - -"
                        maxlength="6"
                        required
                        dir="ltr"
                        autofocus
                    >
                    @error('code')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    <small class="text-muted d-block mt-2 text-center">
                        <i class="bi bi-clock me-1"></i>
                        کد تأیید 5 دقیقه اعتبار دارد
                    </small>
                </div>

                <button 
                    type="submit"
                    class="btn btn-primary mb-3"
                    wire:loading.attr="disabled"
                >
                    <span wire:loading.remove>
                        <i class="bi bi-check-circle me-2"></i>
                        تأیید و ورود
                    </span>
                    <span wire:loading>
                        <span class="spinner-border spinner-border-sm me-2"></span>
                        در حال بررسی...
                    </span>
                </button>

                <div class="divider">
                    <span>یا</span>
                </div>

                <div class="d-flex gap-2 justify-content-center">
                    <button 
                        type="button"
                        wire:click="resendCode"
                        class="btn btn-secondary flex-fill"
                        wire:loading.attr="disabled"
                    >
                        <i class="bi bi-arrow-clockwise me-1"></i>
                        ارسال مجدد
                    </button>
                    <button 
                        type="button"
                        wire:click="$set('codeSent', false)"
                        class="btn btn-secondary flex-fill"
                    >
                        <i class="bi bi-pencil me-1"></i>
                        تغییر شماره
                    </button>
                </div>
            </form>
        @endif
    </div>


</div>

@script
<script>
    // Auto-submit when 6 digits entered
    const initOtpInput = () => {
        const codeInput = document.getElementById('code');
        if (codeInput) {
            codeInput.addEventListener('input', (e) => {
                // Remove non-numeric characters
                e.target.value = e.target.value.replace(/[^0-9]/g, '');
                
                // Auto-submit when 6 digits entered
                if (e.target.value.length === 6) {
                    @this.verifyCode();
                }
            });
        }
    };

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', initOtpInput);
    
    // Re-initialize after Livewire updates
    document.addEventListener('livewire:navigated', initOtpInput);
</script>
@endscript

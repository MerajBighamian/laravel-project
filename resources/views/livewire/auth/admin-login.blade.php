<div class="auth-card">


    <div class="auth-body">
        <form wire:submit.prevent="login">
        @csrf
            <!-- Email -->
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
                    placeholder="admin@example.com"
                    required
                >
                @error('email')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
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

            <!-- Remember Me -->
            <div class="mb-4">
                <div class="form-check">
                    <input 
                        type="checkbox" 
                        wire:model="remember"
                        class="form-check-input"
                        id="remember"
                    >
                    <label class="form-check-label" for="remember">
                        مرا به خاطر بسپار
                    </label>
                </div>
            </div>

            <!-- Submit Button -->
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
        </form>
    </div>

    <div class="auth-footer">
        <a href="{{ route('user.login') }}" class="auth-link">
            <i class="bi bi-person me-1"></i>
            ورود به عنوان کاربر عادی
        </a>
    </div>
</div>

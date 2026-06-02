<div>
    <!-- Page Header -->
    <div class="mb-4">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
            <a href="{{ route('admin.users.index') }}" wire:navigate style="color: var(--text-color); text-decoration: none;">
                <i class="bi bi-arrow-right" style="font-size: 24px;"></i>
            </a>
            <h1 style="color: var(--secondary-color); font-size: 24px; margin: 0;">افزودن کاربر جدید</h1>
        </div>
        <p style="color: var(--text-color); font-size: 14px; margin-right: 36px;">ایجاد کاربر جدید در سیستم</p>
    </div>

    <!-- Form -->
    <div class="table-container mb-4">
        <div class="table-header">
            <h3 class="table-title">اطلاعات کاربر</h3>
        </div>
        <div style="padding: 24px;">
            <form wire:submit.prevent="save">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                    <!-- Name -->
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--secondary-color);">
                            نام <span style="color: #dc3545;">*</span>
                        </label>
                        <input 
                            type="text" 
                            wire:model="name"
                            style="width: 100%; padding: 12px 16px; border: 1px solid {{ $errors->has('name') ? '#dc3545' : '#ddd' }}; border-radius: 8px; font-family: 'Vazirmatn', sans-serif;"
                            placeholder="نام کاربر را وارد کنید"
                        >
                        @error('name') 
                            <span style="color: #dc3545; font-size: 13px; margin-top: 4px; display: block;">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <!-- Family -->
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--secondary-color);">
                            نام خانوادگی <span style="color: #dc3545;">*</span>
                        </label>
                        <input 
                            type="text" 
                            wire:model="family"
                            style="width: 100%; padding: 12px 16px; border: 1px solid {{ $errors->has('family') ? '#dc3545' : '#ddd' }}; border-radius: 8px; font-family: 'Vazirmatn', sans-serif;"
                            placeholder="نام خانوادگی را وارد کنید"
                        >
                        @error('family') 
                            <span style="color: #dc3545; font-size: 13px; margin-top: 4px; display: block;">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--secondary-color);">
                            ایمیل <span style="color: #dc3545;">*</span>
                        </label>
                        <input 
                            type="email" 
                            wire:model="email"
                            style="width: 100%; padding: 12px 16px; border: 1px solid {{ $errors->has('email') ? '#dc3545' : '#ddd' }}; border-radius: 8px; font-family: 'Vazirmatn', sans-serif;"
                            placeholder="example@domain.com"
                            dir="ltr"
                        >
                        @error('email') 
                            <span style="color: #dc3545; font-size: 13px; margin-top: 4px; display: block;">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--secondary-color);">
                            تلفن
                        </label>
                        <input 
                            type="text" 
                            wire:model="phone"
                            style="width: 100%; padding: 12px 16px; border: 1px solid #ddd; border-radius: 8px; font-family: 'Vazirmatn', sans-serif;"
                            placeholder="09123456789"
                            dir="ltr"
                        >
                        @error('phone') 
                            <span style="color: #dc3545; font-size: 13px; margin-top: 4px; display: block;">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--secondary-color);">
                            رمز عبور <span style="color: #dc3545;">*</span>
                        </label>
                        <input 
                            type="password" 
                            wire:model="password"
                            style="width: 100%; padding: 12px 16px; border: 1px solid {{ $errors->has('password') ? '#dc3545' : '#ddd' }}; border-radius: 8px; font-family: 'Vazirmatn', sans-serif;"
                            placeholder="حداقل 8 کاراکتر"
                        >
                        @error('password') 
                            <span style="color: #dc3545; font-size: 13px; margin-top: 4px; display: block;">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <!-- Password Confirmation -->
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--secondary-color);">
                            تکرار رمز عبور <span style="color: #dc3545;">*</span>
                        </label>
                        <input 
                            type="password" 
                            wire:model="password_confirmation"
                            style="width: 100%; padding: 12px 16px; border: 1px solid #ddd; border-radius: 8px; font-family: 'Vazirmatn', sans-serif;"
                            placeholder="تکرار رمز عبور"
                        >
                    </div>

                    <!-- Role -->
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--secondary-color);">
                            نقش کاربر <span style="color: #dc3545;">*</span>
                        </label>
                        <select 
                            wire:model="role"
                            style="width: 100%; padding: 12px 16px; border: 1px solid #ddd; border-radius: 8px; font-family: 'Vazirmatn', sans-serif;"
                        >
                            <option value="user">کاربر عادی</option>
                            <option value="admin">مدیر سیستم</option>
                        </select>
                        @error('role') 
                            <span style="color: #dc3545; font-size: 13px; margin-top: 4px; display: block;">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>

                <!-- Actions -->
                <div style="display: flex; gap: 12px; margin-top: 32px; padding-top: 24px; border-top: 1px solid #eee;">
                    <button type="submit" class="btn-primary">
                        <i class="bi bi-check-circle"></i>
                        ذخیره کاربر
                    </button>
                    <a href="{{ route('admin.users.index') }}" wire:navigate class="btn-outline">
                        <i class="bi bi-x-circle"></i>
                        انصراف
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Help Card -->
    <div class="table-container">
        <div style="padding: 20px; background: rgba(219, 127, 70, 0.05); border-right: 4px solid var(--primary-color);">
            <h4 style="color: var(--secondary-color); font-size: 16px; margin-bottom: 12px;">
                <i class="bi bi-info-circle"></i>
                راهنما
            </h4>
            <ul style="margin: 0; padding-right: 20px; color: var(--text-color); font-size: 14px; line-height: 1.8;">
                <li>تمام فیلدهای دارای علامت * الزامی هستند</li>
                <li>رمز عبور باید حداقل 8 کاراکتر باشد</li>
                <li>ایمیل باید یکتا باشد و قبلاً ثبت نشده باشد</li>
                <li>نقش مدیر دسترسی کامل به سیستم دارد</li>
            </ul>
        </div>
    </div>
</div>

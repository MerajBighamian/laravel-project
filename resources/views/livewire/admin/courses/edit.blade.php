<div>
    <!-- Page Header -->
    <div class="mb-4">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
            <a href="{{ route('admin.courses.index') }}" wire:navigate style="color: var(--text-color); text-decoration: none;">
                <i class="bi bi-arrow-right" style="font-size: 24px;"></i>
            </a>
            <h1 style="color: var(--secondary-color); font-size: 24px; margin: 0;">ویرایش دوره</h1>
        </div>
        <p style="color: var(--text-color); font-size: 14px; margin-right: 36px;">ویرایش اطلاعات {{ $course->name }}</p>
    </div>

    <!-- Course Info Card -->
    <div class="table-container mb-4">
        <div style="padding: 20px; background: rgba(219, 127, 70, 0.05); border-right: 4px solid var(--primary-color);">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                <div>
                    <div style="color: var(--text-color); font-size: 13px; margin-bottom: 4px;">تعداد درس‌ها</div>
                    <div style="color: var(--secondary-color); font-size: 20px; font-weight: 600;">
                        {{ number_format($course->lessons->count()) }} درس
                    </div>
                </div>
                <div>
                    <div style="color: var(--text-color); font-size: 13px; margin-bottom: 4px;">تعداد دانشجو</div>
                    <div style="color: var(--secondary-color); font-size: 20px; font-weight: 600;">
                        {{ number_format($course->users->count()) }} نفر
                    </div>
                </div>
                <div>
                    <div style="color: var(--text-color); font-size: 13px; margin-bottom: 4px;">تاریخ ایجاد</div>
                    <div style="color: var(--secondary-color); font-size: 20px; font-weight: 600;">
                        {{ \Morilog\Jalali\Jalalian::fromDateTime($course->created_at)->format('Y/m/d') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="table-container mb-4">
        <div class="table-header">
            <h3 class="table-title">ویرایش اطلاعات</h3>
        </div>
        <div style="padding: 24px;">
            <form wire:submit.prevent="update">
                <div style="display: grid; gap: 20px;">
                    <!-- Name -->
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--secondary-color);">
                            نام دوره <span style="color: #dc3545;">*</span>
                        </label>
                        <input 
                            type="text" 
                            wire:model.live="name"
                            style="width: 100%; padding: 12px 16px; border: 1px solid {{ $errors->has('name') ? '#dc3545' : '#ddd' }}; border-radius: 8px; font-family: 'Vazirmatn', sans-serif;"
                            placeholder="مثال: دوره جامع لاراول"
                        >
                        @error('name') 
                            <span style="color: #dc3545; font-size: 13px; margin-top: 4px; display: block;">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <!-- Slug -->
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--secondary-color);">
                            نامک (Slug) <span style="color: #dc3545;">*</span>
                            <span style="color: var(--text-color); font-weight: 400; font-size: 13px;">(به صورت خودکار از نام تولید می‌شود)</span>
                        </label>
                        <input 
                            type="text" 
                            wire:model="slug"
                            style="width: 100%; padding: 12px 16px; border: 1px solid {{ $errors->has('slug') ? '#dc3545' : '#ddd' }}; border-radius: 8px; font-family: 'Vazirmatn', sans-serif;"
                            placeholder="laravel-course"
                            dir="ltr"
                        >
                        @error('slug') 
                            <span style="color: #dc3545; font-size: 13px; margin-top: 4px; display: block;">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </span>
                        @enderror
                        <small style="color: var(--text-color); font-size: 12px; margin-top: 4px; display: block;">
                            نامک در URL دوره استفاده می‌شود و باید یکتا باشد
                        </small>
                    </div>

                    <!-- Description -->
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--secondary-color);">
                            توضیحات دوره <span style="color: #dc3545;">*</span>
                        </label>
                        <textarea 
                            wire:model="description"
                            rows="6"
                            style="width: 100%; padding: 12px 16px; border: 1px solid {{ $errors->has('description') ? '#dc3545' : '#ddd' }}; border-radius: 8px; font-family: 'Vazirmatn', sans-serif; resize: vertical;"
                            placeholder="توضیحات کامل درباره دوره، محتوای آن و مخاطبان هدف..."
                        ></textarea>
                        @error('description') 
                            <span style="color: #dc3545; font-size: 13px; margin-top: 4px; display: block;">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <!-- Cover Image -->
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--secondary-color);">
                            تصویر کاور دوره
                        </label>
                        
                        @if ($existing_cover)
                            <div style="margin-bottom: 12px;">
                                <img src="{{ asset('storage/' . $existing_cover) }}" style="max-width: 200px; border-radius: 8px; border: 2px solid #ddd;">
                                <button 
                                    type="button" 
                                    wire:click="removeCover" 
                                    wire:confirm="آیا مطمئن هستید که می‌خواهید تصویر کاور را حذف کنید؟"
                                    style="display: block; margin-top: 8px; padding: 6px 12px; background: #dc3545; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 13px;"
                                >
                                    <i class="bi bi-trash"></i> حذف تصویر
                                </button>
                            </div>
                        @endif

                        <input 
                            type="file" 
                            wire:model="cover_image"
                            accept="image/*"
                            style="width: 100%; padding: 12px 16px; border: 1px solid {{ $errors->has('cover_image') ? '#dc3545' : '#ddd' }}; border-radius: 8px; font-family: 'Vazirmatn', sans-serif;"
                        >
                        @error('cover_image') 
                            <span style="color: #dc3545; font-size: 13px; margin-top: 4px; display: block;">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </span>
                        @enderror
                        <small style="color: var(--text-color); font-size: 12px; margin-top: 4px; display: block;">
                            فرمت‌های مجاز: JPG, PNG, GIF - حداکثر حجم: 2 مگابایت
                        </small>
                        @if ($cover_image)
                            <div style="margin-top: 12px;">
                                <p style="color: var(--primary-color); font-size: 13px; font-weight: 500;">پیش‌نمایش تصویر جدید:</p>
                                <img src="{{ $cover_image->temporaryUrl() }}" style="max-width: 200px; border-radius: 8px; border: 2px solid #ddd;">
                            </div>
                        @endif
                    </div>

                    <!-- Price -->
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--secondary-color);">
                            قیمت (تومان) <span style="color: #dc3545;">*</span>
                        </label>
                        <input 
                            type="number" 
                            wire:model="price"
                            style="width: 100%; padding: 12px 16px; border: 1px solid {{ $errors->has('price') ? '#dc3545' : '#ddd' }}; border-radius: 8px; font-family: 'Vazirmatn', sans-serif;"
                            placeholder="299000"
                            min="0"
                            step="1000"
                        >
                        @error('price') 
                            <span style="color: #dc3545; font-size: 13px; margin-top: 4px; display: block;">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </span>
                        @enderror
                        @if($price)
                            <small style="color: var(--primary-color); font-size: 13px; margin-top: 4px; display: block; font-weight: 500;">
                                قیمت نمایشی: {{ number_format($price) }} تومان
                            </small>
                        @endif
                    </div>
                </div>

                <!-- Actions -->
                <div style="display: flex; gap: 12px; margin-top: 32px; padding-top: 24px; border-top: 1px solid #eee;">
                    <button type="submit" class="btn-primary">
                        <i class="bi bi-check-circle"></i>
                        به‌روزرسانی دوره
                    </button>
                    <a href="{{ route('admin.courses.index') }}" wire:navigate class="btn-outline">
                        <i class="bi bi-x-circle"></i>
                        انصراف
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Help Card -->
    <div class="table-container">
        <div style="padding: 20px; background: rgba(23, 162, 184, 0.05); border-right: 4px solid #17a2b8;">
            <h4 style="color: var(--secondary-color); font-size: 16px; margin-bottom: 12px;">
                <i class="bi bi-info-circle"></i>
                نکات مهم
            </h4>
            <ul style="margin: 0; padding-right: 20px; color: var(--text-color); font-size: 14px; line-height: 1.8;">
                <li>تغییر نامک (Slug) ممکن است بر لینک‌های موجود تأثیر بگذارد</li>
                <li>تمام تغییرات بلافاصله اعمال می‌شوند</li>
                <li>برای مدیریت درس‌های دوره، از بخش مدیریت دروس استفاده کنید</li>
                <li>تغییر قیمت بر ثبت‌نام‌های قبلی تأثیری ندارد</li>
            </ul>
        </div>
    </div>
</div>

<div>
    <!-- Page Header -->
    <div class="mb-4">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
            <a href="{{ route('admin.courses.index') }}" wire:navigate style="color: var(--text-color); text-decoration: none;">
                <i class="bi bi-arrow-right" style="font-size: 24px;"></i>
            </a>
            <h1 style="color: var(--secondary-color); font-size: 24px; margin: 0;">افزودن دوره جدید</h1>
        </div>
        <p style="color: var(--text-color); font-size: 14px; margin-right: 36px;">ایجاد دوره آموزشی جدید در سیستم</p>
    </div>

    <!-- Form -->
    <div class="table-container mb-4">
        <div class="table-header">
            <h3 class="table-title">اطلاعات دوره</h3>
        </div>
        <div style="padding: 24px;">
            <form wire:submit.prevent="save">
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
                        ذخیره دوره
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
        <div style="padding: 20px; background: rgba(219, 127, 70, 0.05); border-right: 4px solid var(--primary-color);">
            <h4 style="color: var(--secondary-color); font-size: 16px; margin-bottom: 12px;">
                <i class="bi bi-info-circle"></i>
                راهنما
            </h4>
            <ul style="margin: 0; padding-right: 20px; color: var(--text-color); font-size: 14px; line-height: 1.8;">
                <li>تمام فیلدهای دارای علامت * الزامی هستند</li>
                <li>نامک (Slug) به صورت خودکار از نام دوره تولید می‌شود</li>
                <li>نامک باید یکتا باشد و فقط شامل حروف انگلیسی، اعداد و خط تیره باشد</li>
                <li>توضیحات دوره باید کامل و جامع باشد</li>
                <li>پس از ایجاد دوره، می‌توانید درس‌ها را به آن اضافه کنید</li>
            </ul>
        </div>
    </div>
</div>

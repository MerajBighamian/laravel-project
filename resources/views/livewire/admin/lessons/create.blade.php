<div>
    <!-- Page Header -->
    <div class="mb-4">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
            <a href="{{ route('admin.lessons.index') }}" wire:navigate style="color: var(--text-color); text-decoration: none;">
                <i class="bi bi-arrow-right" style="font-size: 24px;"></i>
            </a>
            <h1 style="color: var(--secondary-color); font-size: 24px; margin: 0;">افزودن درس جدید</h1>
        </div>
        <p style="color: var(--text-color); font-size: 14px; margin-right: 36px;">ایجاد درس آموزشی جدید</p>
    </div>

    <!-- Form -->
    <div class="table-container mb-4">
        <div class="table-header">
            <h3 class="table-title">اطلاعات درس</h3>
        </div>
        <div style="padding: 24px;">
            <form wire:submit.prevent="save">
                <div style="display: grid; gap: 20px;">
                    <!-- Course Selection -->
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--secondary-color);">
                            دوره مربوطه <span style="color: #dc3545;">*</span>
                        </label>
                        <select 
                            wire:model="course_id"
                            style="width: 100%; padding: 12px 16px; border: 1px solid {{ $errors->has('course_id') ? '#dc3545' : '#ddd' }}; border-radius: 8px; font-family: 'Vazirmatn', sans-serif;"
                        >
                            <option value="">دوره را انتخاب کنید</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->name }}</option>
                            @endforeach
                        </select>
                        @error('course_id') 
                            <span style="color: #dc3545; font-size: 13px; margin-top: 4px; display: block;">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <!-- Name -->
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--secondary-color);">
                            نام درس <span style="color: #dc3545;">*</span>
                        </label>
                        <input 
                            type="text" 
                            wire:model="name"
                            style="width: 100%; padding: 12px 16px; border: 1px solid {{ $errors->has('name') ? '#dc3545' : '#ddd' }}; border-radius: 8px; font-family: 'Vazirmatn', sans-serif;"
                            placeholder="مثال: مقدمه‌ای بر لاراول"
                        >
                        @error('name') 
                            <span style="color: #dc3545; font-size: 13px; margin-top: 4px; display: block;">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <!-- Video Link -->
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--secondary-color);">
                            لینک ویدیو
                        </label>
                        <input 
                            type="url" 
                            wire:model="video_link"
                            style="width: 100%; padding: 12px 16px; border: 1px solid {{ $errors->has('video_link') ? '#dc3545' : '#ddd' }}; border-radius: 8px; font-family: 'Vazirmatn', sans-serif;"
                            placeholder="https://example.com/video.mp4"
                            dir="ltr"
                        >
                        @error('video_link') 
                            <span style="color: #dc3545; font-size: 13px; margin-top: 4px; display: block;">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </span>
                        @enderror
                        <small style="color: var(--text-color); font-size: 12px; margin-top: 4px; display: block;">
                            لینک ویدیوی درس (اختیاری)
                        </small>
                    </div>

                    <!-- Sort Order -->
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--secondary-color);">
                            ترتیب نمایش <span style="color: #dc3545;">*</span>
                        </label>
                        <input 
                            type="number" 
                            wire:model="sort"
                            style="width: 100%; padding: 12px 16px; border: 1px solid {{ $errors->has('sort') ? '#dc3545' : '#ddd' }}; border-radius: 8px; font-family: 'Vazirmatn', sans-serif;"
                            placeholder="1"
                            min="1"
                        >
                        @error('sort') 
                            <span style="color: #dc3545; font-size: 13px; margin-top: 4px; display: block;">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </span>
                        @enderror
                        <small style="color: var(--text-color); font-size: 12px; margin-top: 4px; display: block;">
                            عدد کوچکتر = نمایش زودتر
                        </small>
                    </div>

                    <!-- Description -->
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--secondary-color);">
                            توضیحات درس <span style="color: #dc3545;">*</span>
                        </label>
                        <textarea 
                            wire:model="description"
                            rows="6"
                            style="width: 100%; padding: 12px 16px; border: 1px solid {{ $errors->has('description') ? '#dc3545' : '#ddd' }}; border-radius: 8px; font-family: 'Vazirmatn', sans-serif; resize: vertical;"
                            placeholder="توضیحات کامل درباره محتوای درس..."
                        ></textarea>
                        @error('description') 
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
                        ذخیره درس
                    </button>
                    <a href="{{ route('admin.lessons.index') }}" wire:navigate class="btn-outline">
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
                <li>ابتدا دوره مربوطه را انتخاب کنید</li>
                <li>ترتیب نمایش تعیین می‌کند که درس در چه موقعیتی نمایش داده شود</li>
                <li>لینک ویدیو اختیاری است و می‌توانید بعداً آن را اضافه کنید</li>
                <li>توضیحات درس برای دانشجویان نمایش داده می‌شود</li>
            </ul>
        </div>
    </div>
</div>

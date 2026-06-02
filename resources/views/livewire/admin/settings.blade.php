<div>
    <!-- Page Header -->
    <div class="mb-4">
        <h1 style="color: var(--secondary-color); font-size: 24px; margin-bottom: 8px;">تنظیمات سیستم</h1>
        <p style="color: var(--text-color); font-size: 14px;">مدیریت تنظیمات عمومی سیستم</p>
    </div>

    @if (session()->has('message'))
        <div style="background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 16px; border-radius: 8px; margin-bottom: 24px;">
            <i class="bi bi-check-circle"></i>
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div style="background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 16px; border-radius: 8px; margin-bottom: 24px;">
            <i class="bi bi-exclamation-triangle"></i>
            {{ session('error') }}
        </div>
    @endif

    @if (session()->has('warning'))
        <div style="background: #fff3cd; border: 1px solid #ffeaa7; color: #856404; padding: 16px; border-radius: 8px; margin-bottom: 24px;">
            <i class="bi bi-exclamation-circle"></i>
            {{ session('warning') }}
        </div>
    @endif

    <!-- WordPress User Import -->
    <div class="table-container mb-4">
        <div class="table-header">
            <h3 class="table-title">
                <i class="bi bi-people-fill me-2"></i>
                ورود کاربران از وردپرس
            </h3>
        </div>
        <div style="padding: 24px;">
            <p style="color: var(--text-color); margin-bottom: 20px; font-size: 14px;">
                با استفاده از این بخش می‌توانید کاربران خود را از وردپرس به صورت دسته‌جمعی وارد کنید. فایل JSON باید شامل فیلدهای email، full_name، phone و password باشد.
            </p>

            <form wire:submit.prevent="importUsers">
                <div style="display: grid; gap: 20px;">
                    <!-- File Upload Section -->
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--secondary-color);">
                            <i class="bi bi-file-earmark-arrow-up me-1"></i>
                            انتخاب فایل JSON
                        </label>
                        <div style="border: 2px dashed #ddd; border-radius: 12px; padding: 30px; text-align: center; background: #f8f9fa; transition: all 0.3s ease;">
                            <input 
                                type="file" 
                                wire:model="importFile"
                                accept=".json"
                                id="importFile"
                                style="display: none;"
                            >
                            <label for="importFile" style="cursor: pointer; display: block;">
                                <i class="bi bi-cloud-upload" style="font-size: 48px; color: var(--primary-color); margin-bottom: 12px;"></i>
                                <p style="color: var(--secondary-color); font-weight: 500; margin-bottom: 4px;">
                                    کلیک کنید یا فایل را اینجا بکشید
                                </p>
                                <p style="color: var(--text-color); font-size: 13px;">
                                    فرمت: JSON | حداکثر حجم: 5MB
                                </p>
                            </label>
                            
                            @if ($importFile)
                                <div style="margin-top: 16px; padding: 12px; background: white; border-radius: 8px; display: inline-block;">
                                    <i class="bi bi-file-earmark-check text-success me-2"></i>
                                    <span style="color: var(--secondary-color); font-weight: 500;">{{ $importFile->getClientOriginalName() }}</span>
                                    <button 
                                        type="button" 
                                        wire:click="resetImport"
                                        style="background: none; border: none; color: #dc3545; margin-right: 8px; cursor: pointer;"
                                    >
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                </div>
                            @endif

                            <div wire:loading wire:target="importFile" style="margin-top: 12px;">
                                <div class="spinner-border spinner-border-sm text-primary" role="status">
                                    <span class="visually-hidden">در حال بارگذاری...</span>
                                </div>
                                <span style="color: var(--text-color); font-size: 13px; margin-right: 8px;">در حال بارگذاری فایل...</span>
                            </div>
                        </div>
                        @error('importFile') 
                            <span style="color: #dc3545; font-size: 13px; margin-top: 8px; display: block;">
                                <i class="bi bi-exclamation-circle me-1"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <!-- Preview Mode Checkbox -->
                    <div style="background: #fff3cd; border: 1px solid #ffeaa7; padding: 16px; border-radius: 8px;">
                        <label style="display: flex; align-items: center; cursor: pointer; margin: 0;">
                            <input 
                                type="checkbox" 
                                wire:model="previewMode"
                                style="width: 18px; height: 18px; margin-left: 10px; cursor: pointer;"
                            >
                            <div>
                                <span style="font-weight: 500; color: var(--secondary-color);">حالت پیش‌نمایش (بدون ذخیره)</span>
                                <p style="font-size: 13px; color: var(--text-color); margin: 4px 0 0 0;">
                                    در این حالت، داده‌ها فقط بررسی می‌شوند و در دیتابیس ذخیره نمی‌شوند
                                </p>
                            </div>
                        </label>
                    </div>

                    <!-- Action Buttons -->
                    <div style="display: flex; gap: 12px;">
                        <button 
                            type="submit" 
                            class="btn-primary"
                            @if(!$importFile) disabled @endif
                            wire:loading.attr="disabled"
                            wire:target="importUsers"
                        >
                            <span wire:loading.remove wire:target="importUsers">
                                <i class="bi bi-upload me-2"></i>
                                @if($previewMode)
                                    پیش‌نمایش ورود کاربران
                                @else
                                    آپلود و ورود کاربران
                                @endif
                            </span>
                            <span wire:loading wire:target="importUsers">
                                <span class="spinner-border spinner-border-sm me-2"></span>
                                در حال پردازش...
                            </span>
                        </button>

                        @if($importResults)
                            <button 
                                type="button" 
                                wire:click="resetImport"
                                class="btn-secondary"
                            >
                                <i class="bi bi-arrow-clockwise me-2"></i>
                                شروع مجدد
                            </button>
                        @endif
                    </div>
                </div>
            </form>

            <!-- Import Results -->
            @if($importResults)
                <div style="margin-top: 30px; padding-top: 30px; border-top: 2px solid #eee;">
                    <h4 style="color: var(--secondary-color); font-size: 18px; margin-bottom: 20px;">
                        <i class="bi bi-bar-chart-fill me-2"></i>
                        نتایج ورود کاربران
                    </h4>

                    <!-- Statistics Cards -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
                        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 20px; border-radius: 12px; color: white;">
                            <div style="font-size: 32px; font-weight: 700; margin-bottom: 4px;">{{ $importResults['total'] }}</div>
                            <div style="font-size: 14px; opacity: 0.9;">کل کاربران</div>
                        </div>

                        <div style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); padding: 20px; border-radius: 12px; color: white;">
                            <div style="font-size: 32px; font-weight: 700; margin-bottom: 4px;">{{ $importResults['successful'] }}</div>
                            <div style="font-size: 14px; opacity: 0.9;">
                                <i class="bi bi-check-circle me-1"></i>
                                موفق
                            </div>
                        </div>

                        <div style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); padding: 20px; border-radius: 12px; color: white;">
                            <div style="font-size: 32px; font-weight: 700; margin-bottom: 4px;">{{ $importResults['failed'] }}</div>
                            <div style="font-size: 14px; opacity: 0.9;">
                                <i class="bi bi-x-circle me-1"></i>
                                ناموفق
                            </div>
                        </div>

                        <div style="background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%); padding: 20px; border-radius: 12px; color: white;">
                            <div style="font-size: 32px; font-weight: 700; margin-bottom: 4px;">{{ $importResults['skipped'] }}</div>
                            <div style="font-size: 14px; opacity: 0.9;">
                                <i class="bi bi-dash-circle me-1"></i>
                                رد شده
                            </div>
                        </div>
                    </div>

                    <!-- Error Details -->
                    @if(count($importResults['errors']) > 0)
                        <div style="background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 8px; padding: 16px; margin-bottom: 16px;">
                            <h5 style="color: #721c24; font-size: 16px; margin-bottom: 12px;">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                خطاها ({{ count($importResults['errors']) }})
                            </h5>
                            <div style="max-height: 200px; overflow-y: auto;">
                                @foreach($importResults['errors'] as $error)
                                    <div style="padding: 8px; background: white; border-radius: 6px; margin-bottom: 8px; font-size: 13px;">
                                        <strong>ردیف {{ $error['index'] }}:</strong> {{ $error['email'] }} - {{ $error['reason'] }}
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Download Report Button -->
                    <div>
                        <button 
                            type="button" 
                            wire:click="downloadReport"
                            class="btn-secondary"
                        >
                            <i class="bi bi-download me-2"></i>
                            دانلود گزارش کامل (CSV)
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Bulk Course Access for WordPress Users -->
    <div class="table-container mb-4">
        <div class="table-header">
            <h3 class="table-title">
                <i class="bi bi-unlock-fill me-2"></i>
                فعال‌سازی دسترسی دوره برای کاربران وردپرس
            </h3>
        </div>
        <div style="padding: 24px;">
            <p style="color: var(--text-color); margin-bottom: 20px; font-size: 14px;">
                با استفاده از این بخش می‌توانید یک دوره را انتخاب کنید و برای تمام کاربرانی که از وردپرس وارد شده‌اند، دسترسی به آن دوره را فعال کنید.
            </p>

            <form wire:submit.prevent="grantBulkCourseAccess">
                <div style="display: grid; gap: 20px;">
                    <!-- Course Selection -->
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--secondary-color);">
                            <i class="bi bi-book me-1"></i>
                            انتخاب دوره
                        </label>
                        <select 
                            wire:model.live="selectedCourseId"
                            style="width: 100%; padding: 12px 16px; border: 1px solid #ddd; border-radius: 8px; font-family: 'Vazirmatn', sans-serif; background: white;"
                        >
                            <option value="">-- یک دوره را انتخاب کنید --</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->name }}</option>
                            @endforeach
                        </select>
                        
                        <!-- Debug: Show selected course ID -->
                        @if($selectedCourseId)
                            <small style="color: #666; display: block; margin-top: 4px;">
                                دوره انتخاب شده: {{ $selectedCourseId }}
                            </small>
                        @endif
                        @error('selectedCourseId') 
                            <span style="color: #dc3545; font-size: 13px; margin-top: 8px; display: block;">
                                <i class="bi bi-exclamation-circle me-1"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <!-- Info Box -->
                    <div style="background: #e7f3ff; border: 1px solid #b3d9ff; padding: 16px; border-radius: 8px;">
                        <div style="display: flex; align-items: start; gap: 12px;">
                            <i class="bi bi-info-circle" style="color: #0066cc; font-size: 20px; margin-top: 2px;"></i>
                            <div>
                                <p style="font-weight: 500; color: var(--secondary-color); margin-bottom: 8px;">نکات مهم:</p>
                                <ul style="font-size: 13px; color: var(--text-color); margin: 0; padding-right: 20px;">
                                    <li>این عملیات برای تمام کاربران با نقش "user" (کاربران وردپرسی) اعمال می‌شود</li>
                                    <li>اگر کاربری قبلاً دسترسی به این دوره داشته باشد، رد می‌شود</li>
                                    <li>دسترسی‌ها با وضعیت "فعال" ایجاد می‌شوند</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div style="display: flex; gap: 12px;">
                        <button 
                            type="submit" 
                            class="btn-primary"
                            wire:loading.attr="disabled"
                            wire:target="grantBulkCourseAccess"
                        >
                            <span wire:loading.remove wire:target="grantBulkCourseAccess">
                                <i class="bi bi-unlock me-2"></i>
                                فعال‌سازی دسترسی برای همه کاربران
                            </span>
                            <span wire:loading wire:target="grantBulkCourseAccess">
                                <span class="spinner-border spinner-border-sm me-2"></span>
                                در حال پردازش...
                            </span>
                        </button>

                        <button 
                            type="button" 
                            wire:click="testBulkAccess"
                            class="btn-secondary"
                            style="background: #6c757d; color: white;"
                        >
                            <i class="bi bi-bug me-2"></i>
                            تست
                        </button>

                        @if($bulkAccessResults)
                            <button 
                                type="button" 
                                wire:click="resetBulkAccess"
                                class="btn-secondary"
                            >
                                <i class="bi bi-arrow-clockwise me-2"></i>
                                شروع مجدد
                            </button>
                        @endif
                    </div>
                </div>
            </form>

            <!-- Bulk Access Results -->
            @if($bulkAccessResults)
                <div style="margin-top: 30px; padding-top: 30px; border-top: 2px solid #eee;">
                    <h4 style="color: var(--secondary-color); font-size: 18px; margin-bottom: 20px;">
                        <i class="bi bi-bar-chart-fill me-2"></i>
                        نتایج فعال‌سازی دسترسی
                    </h4>

                    <!-- Course Info -->
                    <div style="background: #f8f9fa; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
                        <strong style="color: var(--secondary-color);">دوره:</strong>
                        <span style="color: var(--text-color);">{{ $bulkAccessResults['course_name'] }}</span>
                    </div>

                    <!-- Statistics Cards -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
                        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 20px; border-radius: 12px; color: white;">
                            <div style="font-size: 32px; font-weight: 700; margin-bottom: 4px;">{{ $bulkAccessResults['total'] }}</div>
                            <div style="font-size: 14px; opacity: 0.9;">کل کاربران</div>
                        </div>

                        <div style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); padding: 20px; border-radius: 12px; color: white;">
                            <div style="font-size: 32px; font-weight: 700; margin-bottom: 4px;">{{ $bulkAccessResults['granted'] }}</div>
                            <div style="font-size: 14px; opacity: 0.9;">
                                <i class="bi bi-check-circle me-1"></i>
                                فعال شده
                            </div>
                        </div>

                        <div style="background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%); padding: 20px; border-radius: 12px; color: white;">
                            <div style="font-size: 32px; font-weight: 700; margin-bottom: 4px;">{{ $bulkAccessResults['skipped'] }}</div>
                            <div style="font-size: 14px; opacity: 0.9;">
                                <i class="bi bi-dash-circle me-1"></i>
                                رد شده
                            </div>
                        </div>

                        @if(count($bulkAccessResults['errors']) > 0)
                            <div style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); padding: 20px; border-radius: 12px; color: white;">
                                <div style="font-size: 32px; font-weight: 700; margin-bottom: 4px;">{{ count($bulkAccessResults['errors']) }}</div>
                                <div style="font-size: 14px; opacity: 0.9;">
                                    <i class="bi bi-x-circle me-1"></i>
                                    خطا
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Error Details -->
                    @if(count($bulkAccessResults['errors']) > 0)
                        <div style="background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 8px; padding: 16px;">
                            <h5 style="color: #721c24; font-size: 16px; margin-bottom: 12px;">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                خطاها ({{ count($bulkAccessResults['errors']) }})
                            </h5>
                            <div style="max-height: 200px; overflow-y: auto;">
                                @foreach($bulkAccessResults['errors'] as $error)
                                    <div style="padding: 8px; background: white; border-radius: 6px; margin-bottom: 8px; font-size: 13px;">
                                        <strong>کاربر:</strong> {{ $error['user'] }} - {{ $error['reason'] }}
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <!-- General Settings -->
    <div class="table-container mb-4">
        <div class="table-header">
            <h3 class="table-title">تنظیمات عمومی</h3>
        </div>
        <div style="padding: 24px;">
            <form wire:submit.prevent="save">
                <div style="display: grid; gap: 20px;">
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--secondary-color);">
                            نام سایت
                        </label>
                        <input 
                            type="text" 
                            wire:model="siteName"
                            style="width: 100%; padding: 12px 16px; border: 1px solid #ddd; border-radius: 8px; font-family: 'Vazirmatn', sans-serif;"
                        >
                        @error('siteName') 
                            <span style="color: #dc3545; font-size: 13px; margin-top: 4px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--secondary-color);">
                            ایمیل سایت
                        </label>
                        <input 
                            type="email" 
                            wire:model="siteEmail"
                            style="width: 100%; padding: 12px 16px; border: 1px solid #ddd; border-radius: 8px; font-family: 'Vazirmatn', sans-serif;"
                        >
                        @error('siteEmail') 
                            <span style="color: #dc3545; font-size: 13px; margin-top: 4px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--secondary-color);">
                            تلفن تماس
                        </label>
                        <input 
                            type="text" 
                            wire:model="sitePhone"
                            style="width: 100%; padding: 12px 16px; border: 1px solid #ddd; border-radius: 8px; font-family: 'Vazirmatn', sans-serif;"
                        >
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--secondary-color);">
                            آدرس
                        </label>
                        <textarea 
                            wire:model="siteAddress"
                            rows="3"
                            style="width: 100%; padding: 12px 16px; border: 1px solid #ddd; border-radius: 8px; font-family: 'Vazirmatn', sans-serif; resize: vertical;"
                        ></textarea>
                    </div>

                    <div>
                        <button type="submit" class="btn-primary">
                            <i class="bi bi-check-circle"></i>
                            ذخیره تنظیمات
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- System Info -->
    <div class="stats-grid mb-4">
        <div class="stat-card">
            <div class="stat-header">
                <div>
                    <div class="stat-value">{{ PHP_VERSION }}</div>
                    <div class="stat-label">نسخه PHP</div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-code-square"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div>
                    <div class="stat-value">{{ app()->version() }}</div>
                    <div class="stat-label">نسخه Laravel</div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-gear"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div>
                    <div class="stat-value">{{ config('database.default') }}</div>
                    <div class="stat-label">دیتابیس</div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-database"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mb-4">
        <h3 style="color: var(--secondary-color); font-size: 18px; margin-bottom: 16px;">عملیات سیستم</h3>
        <div class="actions-grid">
            <a href="#" class="action-card">
                <div class="action-icon">
                    <i class="bi bi-arrow-clockwise"></i>
                </div>
                <div class="action-title">پاکسازی کش</div>
                <div style="font-size: 13px;">حذف فایل‌های کش</div>
            </a>

            <a href="#" class="action-card">
                <div class="action-icon">
                    <i class="bi bi-database-up"></i>
                </div>
                <div class="action-title">پشتیبان‌گیری</div>
                <div style="font-size: 13px;">ایجاد نسخه پشتیبان</div>
            </a>

            <a href="#" class="action-card">
                <div class="action-icon">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div class="action-title">بررسی امنیت</div>
                <div style="font-size: 13px;">اسکن امنیتی سیستم</div>
            </a>

            <a href="#" class="action-card">
                <div class="action-icon">
                    <i class="bi bi-file-text"></i>
                </div>
                <div class="action-title">لاگ‌های سیستم</div>
                <div style="font-size: 13px;">مشاهده لاگ‌ها</div>
            </a>
        </div>
    </div>
</div>

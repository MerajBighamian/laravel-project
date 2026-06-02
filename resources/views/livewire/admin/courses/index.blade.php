<div>
    <!-- Flash Messages -->
    @if (session()->has('message'))
        <div style="background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 16px; border-radius: 8px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px;">
            <i class="bi bi-check-circle" style="font-size: 20px;"></i>
            <span>{{ session('message') }}</span>
        </div>
    @endif

    @if (session()->has('error'))
        <div style="background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 16px; border-radius: 8px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px;">
            <i class="bi bi-exclamation-circle" style="font-size: 20px;"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Page Header -->
    <div class="mb-4">
        <h1 style="color: var(--secondary-color); font-size: 24px; margin-bottom: 8px;">مدیریت دوره‌ها</h1>
        <p style="color: var(--text-color); font-size: 14px;">مشاهده و مدیریت دوره‌های آموزشی</p>
    </div>

    <!-- Filters and Search -->
    <div class="table-container mb-4">
        <div class="table-header">
            <div style="display: flex; gap: 12px; flex-wrap: wrap; width: 100%;">
                <input 
                    type="text" 
                    wire:model.live.debounce.300ms="search"
                    placeholder="جستجو در عنوان یا توضیحات..."
                    style="flex: 1; min-width: 250px; padding: 10px 16px; border: 1px solid #ddd; border-radius: 8px; font-family: 'Vazirmatn', sans-serif;"
                >

                <a href="{{ route('admin.courses.create') }}" wire:navigate class="btn-primary" style="white-space: nowrap; text-decoration: none;">
                    <i class="bi bi-plus-circle"></i>
                    افزودن دوره
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>عنوان دوره</th>
                        <th>توضیحات</th>
                        <th>تعداد درس</th>
                        <th>قیمت</th>
                        <th>تاریخ ایجاد</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($courses as $course)
                    <tr>
                        <td>
                            <div style="font-weight: 600; color: var(--secondary-color);">
                                {{ $course->name }}
                            </div>
                        </td>
                        <td>
                            <div style="font-size: 13px; color: var(--text-color);">
                                {{ Str::limit($course->description, 60) }}
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-user">
                                {{ number_format($course->lessons_count) }} درس
                            </span>
                        </td>
                        <td style="font-weight: 500;">{{ $course->formatted_price }}</td>
                        <td>{{ \Morilog\Jalali\Jalalian::fromDateTime($course->created_at)->format('Y/m/d') }}</td>
                        <td>
                            <div style="display: flex; gap: 8px;">
                                <a href="{{ route('admin.lessons.index', ['courseFilter' => $course->id]) }}" wire:navigate class="btn-outline" style="padding: 6px 12px; font-size: 12px; text-decoration: none;" title="مشاهده درس‌ها">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.courses.edit', $course) }}" wire:navigate class="btn-outline" style="padding: 6px 12px; font-size: 12px; text-decoration: none;" title="ویرایش">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button 
                                    onclick="confirm('آیا از حذف این دوره اطمینان دارید؟ تمام درس‌های مرتبط نیز حذف خواهند شد.') || event.stopImmediatePropagation()" 
                                    wire:click="delete({{ $course->id }})" 
                                    class="btn-primary" 
                                    style="padding: 6px 12px; font-size: 12px;" 
                                    title="حذف">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 48px; color: var(--text-color);">
                            <i class="bi bi-inbox" style="font-size: 48px; display: block; margin-bottom: 16px; opacity: 0.3;"></i>
                            <p style="font-size: 16px; margin-bottom: 8px;">هیچ دوره‌ای یافت نشد</p>
                            <p style="font-size: 14px; opacity: 0.7;">برای افزودن دوره جدید از دکمه بالا استفاده کنید</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($courses->hasPages())
        <div style="padding: 20px; border-top: 1px solid #eee;">
            {{ $courses->links() }}
        </div>
        @endif
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-header">
                <div>
                    <div class="stat-value">{{ number_format($courses->total()) }}</div>
                    <div class="stat-label">کل دوره‌ها</div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-book"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div>
                    <div class="stat-value">{{ number_format(\App\Models\Lesson::count()) }}</div>
                    <div class="stat-label">کل درس‌ها</div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-play-circle"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div>
                    <div class="stat-value">{{ number_format(\App\Models\Course::avg('price')) }}</div>
                    <div class="stat-label">میانگین قیمت</div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-cash"></i>
                </div>
            </div>
        </div>
    </div>
</div>

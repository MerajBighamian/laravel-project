<div>
    <!-- Page Header -->
    <div class="mb-4">
        <h1 style="color: var(--secondary-color); font-size: 24px; margin-bottom: 8px;">گزارشات و آمار</h1>
        <p style="color: var(--text-color); font-size: 14px;">مشاهده آمار و گزارش‌های سیستم</p>
    </div>

    <!-- Main Stats -->
    <div class="stats-grid mb-4">
        <div class="stat-card">
            <div class="stat-header">
                <div>
                    <div class="stat-value">{{ number_format($totalUsers) }}</div>
                    <div class="stat-label">کل کاربران</div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div>
                    <div class="stat-value">{{ number_format($totalCourses) }}</div>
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
                    <div class="stat-value">{{ number_format($totalLessons) }}</div>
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
                    <div class="stat-value">{{ number_format($totalRevenue) }}</div>
                    <div class="stat-label">مجموع قیمت دوره‌ها</div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- User Stats -->
    <div class="table-container mb-4">
        <div class="table-header">
            <h3 class="table-title">آمار کاربران</h3>
        </div>
        <div style="padding: 24px;">
            <div class="stats-grid">
                <div class="stat-card" style="border-top-color: #28a745;">
                    <div class="stat-header">
                        <div>
                            <div class="stat-value">{{ number_format($adminCount) }}</div>
                            <div class="stat-label">مدیران سیستم</div>
                        </div>
                        <div class="stat-icon" style="background: rgba(40, 167, 69, 0.1); color: #28a745;">
                            <i class="bi bi-shield-check"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card" style="border-top-color: #17a2b8;">
                    <div class="stat-header">
                        <div>
                            <div class="stat-value">{{ number_format($userCount) }}</div>
                            <div class="stat-label">کاربران عادی</div>
                        </div>
                        <div class="stat-icon" style="background: rgba(23, 162, 184, 0.1); color: #17a2b8;">
                            <i class="bi bi-person"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card" style="border-top-color: #ffc107;">
                    <div class="stat-header">
                        <div>
                            <div class="stat-value">{{ number_format($recentRegistrations) }}</div>
                            <div class="stat-label">ثبت‌نام 30 روز اخیر</div>
                        </div>
                        <div class="stat-icon" style="background: rgba(255, 193, 7, 0.1); color: #ffc107;">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Popular Courses -->
    <div class="table-container mb-4">
        <div class="table-header">
            <h3 class="table-title">دوره‌های پرطرفدار</h3>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>رتبه</th>
                        <th>عنوان دوره</th>
                        <th>تعداد درس</th>
                        <th>تعداد دانشجو</th>
                        <th>قیمت</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($popularCourses as $index => $course)
                    <tr>
                        <td>
                            <span class="badge badge-admin" style="font-size: 16px; width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
                                {{ $index + 1 }}
                            </span>
                        </td>
                        <td>
                            <div style="font-weight: 600; color: var(--secondary-color);">
                                {{ $course->name }}
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-user">
                                {{ number_format($course->lessons->count()) }} درس
                            </span>
                        </td>
                        <td>
                            <span style="font-weight: 600; color: var(--primary-color);">
                                {{ number_format($course->users_count) }} نفر
                            </span>
                        </td>
                        <td style="font-weight: 500;">{{ $course->formatted_price }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 24px; color: var(--text-color);">
                            <i class="bi bi-inbox" style="font-size: 32px; display: block; margin-bottom: 8px; opacity: 0.5;"></i>
                            هیچ داده‌ای یافت نشد
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mb-4">
        <h3 style="color: var(--secondary-color); font-size: 18px; margin-bottom: 16px;">عملیات سریع</h3>
        <div class="actions-grid">
            <a href="#" class="action-card">
                <div class="action-icon">
                    <i class="bi bi-file-earmark-pdf"></i>
                </div>
                <div class="action-title">دانلود گزارش PDF</div>
                <div style="font-size: 13px;">خروجی PDF از گزارشات</div>
            </a>

            <a href="#" class="action-card">
                <div class="action-icon">
                    <i class="bi bi-file-earmark-excel"></i>
                </div>
                <div class="action-title">دانلود گزارش Excel</div>
                <div style="font-size: 13px;">خروجی Excel از داده‌ها</div>
            </a>

            <a href="#" class="action-card">
                <div class="action-icon">
                    <i class="bi bi-printer"></i>
                </div>
                <div class="action-title">چاپ گزارش</div>
                <div style="font-size: 13px;">چاپ مستقیم گزارشات</div>
            </a>

            <a href="#" class="action-card">
                <div class="action-icon">
                    <i class="bi bi-envelope"></i>
                </div>
                <div class="action-title">ارسال ایمیل</div>
                <div style="font-size: 13px;">ارسال گزارش به ایمیل</div>
            </a>
        </div>
    </div>
</div>

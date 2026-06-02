<div>
    <!-- Page Title -->
    <div class="mb-4">
        <h1 style="color: var(--secondary-color); font-size: 24px; margin-bottom: 8px;">داشبورد مدیریت</h1>
        <p style="color: var(--text-color); font-size: 14px;">خلاصه‌ای از فعالیت‌های سیستم</p>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid mb-4">
        <div class="stat-card">
            <div class="stat-header">
                <div>
                    <div class="stat-value">{{ number_format($userCount) }}</div>
                    <div class="stat-label">کاربران فعال</div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div>
                    <div class="stat-value">{{ number_format($courseCount) }}</div>
                    <div class="stat-label">دوره‌های فعال</div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-book"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div>
                    <div class="stat-value">{{ number_format($lessonCount) }}</div>
                    <div class="stat-label">درس‌ها</div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-play-circle"></i>
                </div>
            </div>
        </div>


    </div>

    <!-- Recent Users Table -->
    <div class="table-container mb-4">
        <div class="table-header">
            <h3 class="table-title">آخرین کاربران</h3>
            <a href="#" class="btn-outline" style="padding: 8px 16px; font-size: 14px;">مشاهده همه</a>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                <tr>
                    <th>کاربر</th>
                    <th>ایمیل</th>
                    <th>نقش</th>
                    <th>تاریخ</th>
                </tr>
                </thead>
                <tbody>
                @forelse($recentUsers as $user)
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div class="user-avatar" style="width: 32px; height: 32px; font-size: 14px;">
                                {{ mb_substr($user['name'], 0, 1) }}
                            </div>
                            <span style="color: var(--secondary-color);">{{ $user['name'] }} {{ $user['family'] }}</span>
                        </div>
                    </td>
                    <td>{{ $user['email'] }}</td>
                    <td>
                        <span class="badge {{ $user['role'] === 'admin' ? 'badge-admin' : 'badge-user' }}">
                            {{ $user['role'] === 'admin' ? 'مدیر' : 'کاربر' }}
                        </span>
                    </td>
                    <td>{{ $this->formatPersianDate($user['created_at']) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center; padding: 24px; color: var(--text-color);">
                        <i class="bi bi-inbox" style="font-size: 32px; display: block; margin-bottom: 8px; opacity: 0.5;"></i>
                        هیچ کاربری یافت نشد
                    </td>
                </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Courses Table -->
    <div class="table-container mb-4">
        <div class="table-header">
            <h3 class="table-title">آخرین دوره‌ها</h3>
            <a href="#" class="btn-outline" style="padding: 8px 16px; font-size: 14px;">مشاهده همه</a>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                <tr>
                    <th>عنوان دوره</th>
                    <th>درس‌ها</th>
                    <th>قیمت</th>
                    <th>عملیات</th>
                </tr>
                </thead>
                <tbody>
                @forelse($recentCourses as $course)
                <tr>
                    <td>
                        <div style="font-weight: 600; color: var(--secondary-color);">{{ $course['name'] }}</div>
                        <div style="font-size: 12px; color: var(--text-color);">{{ Str::limit($course['description'], 50) }}</div>
                    </td>
                    <td>
                        <span class="badge badge-user">{{ number_format($course['lessons_count']) }} درس</span>
                    </td>
                    <td>{{ number_format($course['price']) }} تومان</td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <button class="btn-outline" style="padding: 6px 12px; font-size: 12px;">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn-primary" style="padding: 6px 12px; font-size: 12px;">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center; padding: 24px; color: var(--text-color);">
                        <i class="bi bi-inbox" style="font-size: 32px; display: block; margin-bottom: 8px; opacity: 0.5;"></i>
                        هیچ دوره‌ای یافت نشد
                    </td>
                </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

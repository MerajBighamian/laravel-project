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
        <h1 style="color: var(--secondary-color); font-size: 24px; margin-bottom: 8px;">مدیریت کاربران</h1>
        <p style="color: var(--text-color); font-size: 14px;">مشاهده و مدیریت کاربران سیستم</p>
    </div>

    <!-- Filters and Search -->
    <div class="table-container mb-4">
        <div class="table-header">
            <div style="display: flex; gap: 12px; flex-wrap: wrap; width: 100%;">
                <input 
                    type="text" 
                    wire:model.live.debounce.300ms="search"
                    placeholder="جستجو در نام، نام خانوادگی یا ایمیل..."
                    style="flex: 1; min-width: 250px; padding: 10px 16px; border: 1px solid #ddd; border-radius: 8px; font-family: 'Vazirmatn', sans-serif;"
                >
                
                <select 
                    wire:model.live="roleFilter"
                    style="padding: 10px 16px; border: 1px solid #ddd; border-radius: 8px; font-family: 'Vazirmatn', sans-serif; min-width: 150px;"
                >
                    <option value="">همه نقش‌ها</option>
                    <option value="admin">مدیر</option>
                    <option value="user">کاربر</option>
                </select>

                <a href="{{ route('admin.users.create') }}" wire:navigate class="btn-primary" style="white-space: nowrap; text-decoration: none;">
                    <i class="bi bi-person-plus"></i>
                    افزودن کاربر
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>کاربر</th>
                        <th>ایمیل</th>
                        <th>تلفن</th>
                        <th>نقش</th>
                        <th>تاریخ عضویت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <div class="user-avatar" style="width: 32px; height: 32px; font-size: 14px;">
                                    {{ mb_substr($user->name, 0, 1) }}
                                </div>
                                <span style="color: var(--secondary-color); font-weight: 500;">
                                    {{ $user->full_name }}
                                </span>
                            </div>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $user->role === 'admin' ? 'badge-admin' : 'badge-user' }}">
                                {{ $user->role === 'admin' ? 'مدیر' : 'کاربر' }}
                            </span>
                        </td>
                        <td>{{ \Morilog\Jalali\Jalalian::fromDateTime($user->created_at)->format('Y/m/d') }}</td>
                        <td>
                            <div style="display: flex; gap: 8px;">
                                <a href="{{ route('admin.users.edit', $user) }}" wire:navigate class="btn-outline" style="padding: 6px 12px; font-size: 12px; text-decoration: none;" title="ویرایش">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button 
                                    onclick="confirm('آیا از حذف این کاربر اطمینان دارید؟') || event.stopImmediatePropagation()" 
                                    wire:click="delete({{ $user->id }})" 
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
                            <p style="font-size: 16px; margin-bottom: 8px;">هیچ کاربری یافت نشد</p>
                            <p style="font-size: 14px; opacity: 0.7;">برای افزودن کاربر جدید از دکمه بالا استفاده کنید</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
        <div style="padding: 20px; border-top: 1px solid #eee;">
            {{ $users->links() }}
        </div>
        @endif
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-header">
                <div>
                    <div class="stat-value">{{ number_format($users->total()) }}</div>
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
                    <div class="stat-value">{{ number_format(\App\Models\User::where('role', 'admin')->count()) }}</div>
                    <div class="stat-label">مدیران</div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-shield-check"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div>
                    <div class="stat-value">{{ number_format(\App\Models\User::where('role', 'user')->count()) }}</div>
                    <div class="stat-label">کاربران عادی</div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-person"></i>
                </div>
            </div>
        </div>
    </div>
</div>

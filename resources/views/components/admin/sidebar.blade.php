@props(['type' => 'desktop'])

@php
    $menuItems = [
        [
            'route' => 'admin.dashboard',
            'icon' => 'speedometer2',
            'label' => 'داشبورد',
            'active' => request()->routeIs('admin.dashboard')
        ],
        [
            'route' => 'admin.users.index',
            'icon' => 'people',
            'label' => 'مدیریت کاربران',
            'active' => request()->routeIs('admin.users.*')
        ],
        [
            'route' => 'admin.courses.index',
            'icon' => 'book',
            'label' => 'مدیریت دوره‌ها',
            'active' => request()->routeIs('admin.courses.*')
        ],
        [
            'route' => 'admin.lessons.index',
            'icon' => 'play-circle',
            'label' => 'مدیریت دروس',
            'active' => request()->routeIs('admin.lessons.*')
        ],
        [
            'route' => 'admin.course-access.index',
            'icon' => 'key',
            'label' => 'مدیریت دسترسی‌ها',
            'active' => request()->routeIs('admin.course-access.*')
        ],
        [
            'route' => 'admin.orders.index',
            'icon' => 'graph-up',
            'label' => 'سفارشات',
            'active' => request()->routeIs('admin.orders.*')
        ],
        [
            'route' => 'admin.settings',
            'icon' => 'gear',
            'label' => 'تنظیمات',
            'active' => request()->routeIs('admin.settings')
        ],
        
    ];
@endphp

<nav class="{{ $type }}-sidebar" @if($type === 'mobile') id="mobileSidebar" @endif>
    <ul class="sidebar-menu">
        @foreach($menuItems as $item)
            <x-admin.menu-item 
                :route="$item['route']"
                :icon="$item['icon']"
                :label="$item['label']"
                :active="$item['active']"
            />
        @endforeach
    </ul>
</nav>

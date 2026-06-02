<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ $title ?? 'داشبورد مدیریت' }} - سیستم آموزشی</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('/img/Vector.png') }}">

    <!-- Bootstrap 5 CSS -->
    <link href="{{ asset('/css/bootstrap.min.css') }}" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="{{ asset('/css/bootstrap-icons.css') }}">
    <!-- Admin Panel CSS -->
    <link href="{{ asset('/css/admin-panel.css') }}" rel="stylesheet">

    @livewireStyles
</head>
<body>
    <!-- Header -->
    <x-admin.header :user="auth()->user()" />

    <!-- Mobile Sidebar -->
    <x-admin.sidebar type="mobile" />

    <!-- Desktop Sidebar -->
    <x-admin.sidebar type="desktop" />

    <!-- Overlay for mobile sidebar -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Main Content -->
    <main class="main-content desktop-main">
        {{ $slot }}
    </main>

    <!-- Scripts -->
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/admin-menu.js') }}"></script>

    @livewireScripts
</body>
</html>

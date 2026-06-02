<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ $title ?? 'پنل کاربری' }} - سیستم آموزشی</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('/img/Vector.png') }}">

    <!-- Bootstrap 5 CSS -->
    <link href="{{ asset('/css/bootstrap.min.css') }}" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="{{ asset('/css/bootstrap-icons.css') }}">
    <!-- User Panel CSS -->
    <link rel="stylesheet" href="{{ asset('/css/user-panel.css') }}">
    <!-- Video Player CSS -->
    <link rel="stylesheet" href="{{ asset('/css/video-player.css') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @vite('resources/js/plyr-player.js')


    <script src="{{ asset('/js/video-security.js') }}"></script>
    <script src="{{ asset('js/video-player.js') }}"></script>






    @livewireStyles
</head>
<body>
    <!-- Header -->
    <header class="user-header">
        <div class="header-content">
            <a href="{{ route('user.dashboard') }}" class="logo">
                <i class="bi bi-mortarboard-fill"></i>
                سیستم آموزشی
            </a>

            <div class="user-info">
                <div class="user-avatar">
                    {{ mb_substr(auth()->user()->name, 0, 1) }}
                </div>
                <span class="user-name">{{ auth()->user()->full_name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="bi bi-box-arrow-left me-1"></i>
                        خروج
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        {{ $slot }}
    </main>

    <!-- Bootstrap JS -->
    <script src="{{ asset('/js/bootstrap.bundle.min.js') }}"></script>
    


    @stack('scripts')

    @livewireScripts

</body>
</html>

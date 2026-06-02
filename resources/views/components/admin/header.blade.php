@props(['user' => null])

@php
    $userName = $user ? $user->name : 'ادمین';
    $userInitial = $user ? mb_substr($user->name, 0, 1) : 'اد';
@endphp

<header class="header">
    <div class="header-content">
        <button class="menu-toggle" id="menuToggle">
            <i class="bi bi-list"></i>
        </button>

        <a href="{{ route('admin.dashboard') }}" class="logo" wire:navigate>
            <i class="bi bi-book-half"></i>
            <span>آموزشگاه</span>
        </a>

        <div class="user-menu">
            <button class="user-btn" id="userMenu">
                <div class="user-avatar">{{ $userInitial }}</div>
                <span>{{ $userName }}</span>
            </button>
            <div class="user-dropdown" id="userDropdown" style="display: none;">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>خروج</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

<style>
.user-menu {
    position: relative;
}

.user-dropdown {
    position: absolute;
    top: 100%;
    left: 0;
    margin-top: 8px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    min-width: 180px;
    z-index: 1000;
    overflow: hidden;
}

.user-dropdown .dropdown-item {
    width: 100%;
    padding: 12px 20px;
    border: none;
    background: none;
    text-align: right;
    display: flex;
    align-items: center;
    gap: 10px;
    color: #333;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.2s;
}

.user-dropdown .dropdown-item:hover {
    background: #f5f5f5;
    color: #DB7F46;
}

.user-dropdown .dropdown-item i {
    font-size: 18px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const userMenu = document.getElementById('userMenu');
    const userDropdown = document.getElementById('userDropdown');
    
    if (userMenu && userDropdown) {
        userMenu.addEventListener('click', function(e) {
            e.stopPropagation();
            userDropdown.style.display = userDropdown.style.display === 'none' ? 'block' : 'none';
        });
        
        document.addEventListener('click', function() {
            userDropdown.style.display = 'none';
        });
    }
});
</script>

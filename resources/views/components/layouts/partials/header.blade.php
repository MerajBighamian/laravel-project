<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>داشبورد مدیریت - سیستم آموزشی</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Google Fonts - Vazirmatn -->
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('css/user-panel.css') }}" rel="stylesheet">
    <link href="{{ asset('css/video-player.css') }}" rel="stylesheet">

    <style>
        :root {
            --primary-color: #DB7F46;
            --secondary-color: #292929;
            --text-color: #737373;
            --light-bg: #f8f9fa;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Vazirmatn', sans-serif;
            background-color: var(--light-bg);
            color: var(--text-color);
            line-height: 1.6;
            padding-top: 56px;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Mobile First Approach */
        .container-fluid {
            padding-left: 15px;
            padding-right: 15px;
        }

        /* Header */
        .header {
            position: fixed;
            top: 0;
            right: 0;
            left: 0;
            height: 56px;
            background: var(--secondary-color);
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 100%;
            padding: 0 16px;
        }

        .logo {
            color: var(--white);
            font-size: 20px;
            font-weight: 700;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .menu-toggle {
            background: none;
            border: none;
            color: var(--white);
            font-size: 24px;
            padding: 8px;
            cursor: pointer;
        }

        .user-menu {
            position: relative;
        }

        .user-btn {
            background: none;
            border: none;
            color: var(--white);
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px;
            cursor: pointer;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }

        /* Mobile Sidebar */
        .mobile-sidebar {
            position: fixed;
            top: 56px;
            right: -280px;
            width: 280px;
            height: calc(100vh - 56px);
            background: var(--secondary-color);
            z-index: 999;
            transition: right 0.3s ease;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }

        .mobile-sidebar.open {
            right: 0;
            box-shadow: -2px 0 20px rgba(0,0,0,0.2);
        }

        .sidebar-menu {
            list-style: none;
            padding: 20px 0;
        }

        .sidebar-menu li {
            margin-bottom: 4px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            color: var(--white);
            text-decoration: none;
            transition: all 0.3s ease;
            border-right: 3px solid transparent;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(219, 127, 70, 0.1);
            border-right-color: var(--primary-color);
            color: var(--primary-color);
        }

        .sidebar-menu i {
            font-size: 20px;
            width: 24px;
        }

        /* Overlay for mobile sidebar */
        .sidebar-overlay {
            position: fixed;
            top: 56px;
            right: 0;
            left: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 998;
            display: none;
        }

        .sidebar-overlay.show {
            display: block;
        }

        /* Main Content */
        .main-content {
            padding: 20px 16px;
            min-height: calc(100vh - 56px);
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--white);
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border-top: 4px solid var(--primary-color);
            transition: transform 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: rgba(219, 127, 70, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            font-size: 24px;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: var(--secondary-color);
            margin-bottom: 4px;
        }

        .stat-label {
            font-size: 14px;
            color: var(--text-color);
        }

        /* Tables */
        .table-container {
            background: var(--white);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-bottom: 24px;
            overflow-x: auto;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            border-bottom: 1px solid #eee;
        }

        .table-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--secondary-color);
            margin: 0;
        }

        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table {
            width: 100%;
            min-width: 600px;
            border-collapse: collapse;
        }

        .table th {
            background: #f8f9fa;
            padding: 16px;
            font-weight: 600;
            color: var(--secondary-color);
            text-align: right;
            border-bottom: 2px solid #eee;
        }

        .table td {
            padding: 16px;
            border-bottom: 1px solid #eee;
            color: var(--text-color);
        }

        .table tr:last-child td {
            border-bottom: none;
        }

        /* Badges */
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .badge-admin {
            background: rgba(219, 127, 70, 0.1);
            color: var(--primary-color);
        }

        .badge-user {
            background: rgba(115, 115, 115, 0.1);
            color: var(--text-color);
        }

        /* Quick Actions */
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 16px;
        }

        .action-card {
            background: var(--white);
            border-radius: 12px;
            padding: 24px;
            text-align: center;
            text-decoration: none;
            color: var(--text-color);
            transition: all 0.3s ease;
            border: 1px solid #eee;
        }

        .action-card:hover {
            border-color: var(--primary-color);
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(219, 127, 70, 0.15);
            color: var(--primary-color);
        }

        .action-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: rgba(219, 127, 70, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            font-size: 24px;
            color: var(--primary-color);
        }

        .action-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--secondary-color);
        }

        /* Buttons */
        .btn-primary {
            background: var(--primary-color);
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: #c96e39;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(219, 127, 70, 0.3);
        }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-outline:hover {
            background: var(--primary-color);
            color: white;
        }

        /* Mobile Optimizations */
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .actions-grid {
                grid-template-columns: 1fr;
            }

            .main-content {
                padding: 16px 12px;
            }

            .table-header {
                flex-direction: column;
                gap: 12px;
                align-items: stretch;
            }

            .stat-card {
                padding: 16px;
            }

            .stat-value {
                font-size: 24px;
            }
        }

        @media (min-width: 769px) {
            .mobile-sidebar {
                display: none;
            }

            /* Desktop Sidebar */
            .desktop-sidebar {
                position: fixed;
                top: 56px;
                right: 0;
                width: 280px;
                height: calc(100vh - 56px);
                background: var(--secondary-color);
                z-index: 100;
                overflow-y: auto;
            }

            .desktop-main {
                margin-right: 280px;
            }
        }

        @media (max-width: 768px) {
            .desktop-sidebar {
                display: none;
            }
        }

        /* Utility Classes */
        .mb-4 {
            margin-bottom: 24px;
        }

        .mt-4 {
            margin-top: 24px;
        }

        .text-center {
            text-align: center;
        }

        .w-100 {
            width: 100%;
        }

        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #c96e39;
        }
    </style>
</head>
<body>
<!-- Header -->
<header class="header">
    <div class="header-content">
        <button class="menu-toggle" id="menuToggle">
            <i class="bi bi-list"></i>
        </button>

        <a href="#" class="logo">
            <i class="bi bi-book-half"></i>
            <span>آموزشگاه</span>
        </a>

        <div class="user-menu">
            <button class="user-btn" id="userMenu">
                <div class="user-avatar">اد</div>
                <span>ادمین</span>
            </button>
        </div>
    </div>
</header>

<!-- Mobile Sidebar -->
<nav class="mobile-sidebar" id="mobileSidebar">
    <ul class="sidebar-menu">
        <li><a href="#" class="active"><i class="bi bi-speedometer2"></i>داشبورد</a></li>
        <li><a href="#"><i class="bi bi-people"></i>مدیریت کاربران</a></li>
        <li><a href="#"><i class="bi bi-book"></i>مدیریت دوره‌ها</a></li>
        <li><a href="#"><i class="bi bi-play-circle"></i>مدیریت دروس</a></li>
        <li><a href="#"><i class="bi bi-graph-up"></i>گزارشات</a></li>
        <li><a href="#"><i class="bi bi-gear"></i>تنظیمات</a></li>
    </ul>
</nav>

<!-- Desktop Sidebar -->
<nav class="desktop-sidebar">
    <ul class="sidebar-menu">
        <li><a href="#" class="active"><i class="bi bi-speedometer2"></i>داشبورد</a></li>
        <li><a href="#"><i class="bi bi-people"></i>مدیریت کاربران</a></li>
        <li><a href="#"><i class="bi bi-book"></i>مدیریت دوره‌ها</a></li>
        <li><a href="#"><i class="bi bi-play-circle"></i>مدیریت دروس</a></li>
        <li><a href="#"><i class="bi bi-graph-up"></i>گزارشات</a></li>
        <li><a href="#"><i class="bi bi-gear"></i>تنظیمات</a></li>
    </ul>
</nav>

<!-- Overlay for mobile sidebar -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

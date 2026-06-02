<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'سیستم آموزشی' }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('/img/Vector.png') }}">

    <!-- Bootstrap 5 CSS -->
    <link href="{{ asset('/css/bootstrap.min.css') }}" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="{{ asset('/css/bootstrap-icons.css') }}">

    <style>
        @font-face {
            font-family: 'IRANYekanXVF';
            src: url('/fonts/IRANYekanXVF.woff2') format('woff2-variations'),
                 url('/fonts/IRANYekanXVF.woff') format('woff-variations'),
                 url('/fonts/IRANYekanXVF.woff') format('woff');
            font-weight: 100 1000;
            font-display: fallback;
            font-variation-settings: "dots" 1;
        }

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
            font-family: 'IRANYekanXVF', sans-serif;
            background: linear-gradient(135deg, #db7f46 0%, #ffffff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .auth-container {
            width: 100%;
            max-width: 450px;
        }

        .auth-card {
            background: var(--white);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        .auth-header {
            background: var(--secondary-color);
            padding: 40px 30px;
            text-align: center;
        }

        .auth-logo {
            width: 120px;
            height: 120px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 36px;
            color: white;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
        }

        .auth-title {
            color: var(--white);
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .auth-subtitle {
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
        }

        .auth-body {
            padding: 40px 30px;
        }

        .form-label {
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(219, 127, 70, 0.15);
        }

        .form-control::placeholder {
            color: #aaa;
        }

        .btn-primary {
            background: var(--primary-color);
            border: none;
            padding: 14px 24px;
            border-radius: 10px;
            color: white;
            font-weight: 600;
            font-size: 16px;
            width: 100%;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-primary:hover:not(:disabled) {
            background: #c96e39;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(219, 127, 70, 0.3);
        }

        .btn-primary:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .btn-secondary {
            background: transparent;
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-secondary:hover {
            background: var(--primary-color);
            color: white;
        }

        .alert {
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 20px;
            border: none;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
        }

        .invalid-feedback {
            color: #dc3545;
            font-size: 13px;
            margin-top: 6px;
        }

        .form-check-input {
            width: 20px;
            height: 20px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .form-check-label {
            margin-right: 8px;
            color: var(--text-color);
            font-size: 14px;
            cursor: pointer;
        }

        .auth-footer {
            text-align: center;
            padding: 20px 30px 30px;
            border-top: 1px solid #eee;
        }

        .auth-link {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .auth-link:hover {
            color: #c96e39;
            text-decoration: underline;
        }

        .otp-input {
            text-align: center;
            font-size: 32px;
            letter-spacing: 12px;
            font-weight: 700;
            color: var(--secondary-color);
        }

        .text-muted {
            color: var(--text-color);
            font-size: 13px;
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 20px 0;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e0e0e0;
        }

        .divider span {
            padding: 0 10px;
            color: var(--text-color);
            font-size: 13px;
        }

        /* Loading Spinner */
        .spinner-border {
            width: 20px;
            height: 20px;
            border-width: 2px;
        }

        /* Mobile Responsive */
        @media (max-width: 576px) {
            .auth-header {
                padding: 30px 20px;
            }

            .auth-body {
                padding: 30px 20px;
            }

            .auth-title {
                font-size: 24px;
            }

            .auth-logo {
                width: 60px;
                height: 60px;
                font-size: 28px;
            }
        }
    </style>

    @livewireStyles
</head>
<body>
    <div class="auth-container">
        {{ $slot }}
    </div>

    <!-- Bootstrap JS -->
    <script src="{{ asset('/js/bootstrap.bundle.min.js') }}"></script>
    @livewireScripts
</body>
</html>

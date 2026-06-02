<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>صفحه یافت نشد | ۴۰۴</title>

    <link rel="stylesheet" href="{{asset('/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('/css/custom.css')}}">




    <style>
        body {
            background:#DB7F46 !important;
            min-height: 100vh;
        }
        .error-container {
            max-width: 600px;
        }
        .error-code {
            font-size: 8rem;
            font-weight: 800;
            color: #fff;
            text-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }
        .error-message {
            font-size: 1.8rem;
            color: #fff;
        }
        .btn-home {
            background: #23211E;
            color:#fff;
            font-weight: bold;
            padding: 12px 30px;
            border-radius: 50px;
            transition: all 0.3s;
        }
        .btn-home:hover {
            background: #f8f9fa;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
    </style>

    @livewireStyles
</head>
<body class="d-flex align-items-center justify-content-center">

<div class="container text-center error-container">
    <div class="row">
        <div class="col-12">
            <h1 class="error-code mb-0">۴۰۴</h1>
            <p class="error-message mb-5">اوپس! صفحه‌ای که دنبالش هستید پیدا نشد.</p>
            <p class="text-white mb-5 opacity-75">
                ممکن است آدرس را اشتباه وارد کرده باشید یا صفحه منتقل شده باشد.
            </p>

            <a href="{{ url('/') }}" class="btn btn-home shadow-lg">
                بازگشت به صفحه اصلی
            </a>
        </div>
    </div>


</div>


@livewireScripts
</body>
</html>
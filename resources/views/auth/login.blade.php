<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>تسجيل الدخول | سلسلة المحيط - The Ocean Series</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { box-sizing: border-box; }

        body {
            font-family: 'Cairo', sans-serif;
            margin: 0;
            min-height: 100vh;
            background: #040910;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 14px;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: fixed;
            top: -140px;
            left: 50%;
            transform: translateX(-50%);
            width: 560px;
            height: 560px;
            background: radial-gradient(circle, rgba(219,185,71,0.16), transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        .auth-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 440px;
            margin: 0 auto;
        }

        /* ✅ حاوية اللوجو في المنتصف تماماً */
        .logo-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            width: 100%;
            margin: 0 auto 22px auto;
        }

        /* ✅ اللوجو متوسط الحجم وفي المنتصف */
        .logo-img {
            display: block !important;
            margin: 0 auto !important;
            float: none !important;
            width: 148px;
            height: auto;
            max-height: 150px;
            max-width: 75%;
            object-fit: contain;
            filter: drop-shadow(0 0 30px rgba(219,185,71,0.4));
        }

        .brand-title {
            margin: 14px 0 6px;
            font-size: 26px;
            font-weight: 900;
            letter-spacing: 1px;
            text-align: center;
            background: linear-gradient(90deg, #fff3c4, #e8cd66, #dbb947);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .brand-sub {
            margin: 0;
            color: #9ca3af;
            font-size: 14px;
            text-align: center;
        }

        .auth-card {
            background: rgba(11, 19, 30, 0.94);
            border: 1px solid rgba(219, 185, 71, 0.25);
            border-radius: 24px;
            padding: 30px 26px;
            box-shadow: 0 24px 70px rgba(0, 0, 0, 0.65);
            backdrop-filter: blur(16px);
        }

        .alert-error {
            background: rgba(239,68,68,0.1);
            border: 1px solid rgba(239,68,68,0.4);
            color: #f87171;
            padding: 14px 16px;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .alert-success {
            background: rgba(34,197,94,0.1);
            border: 1px solid rgba(34,197,94,0.4);
            color: #4ade80;
            padding: 14px 16px;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .alert-errors {
            background: rgba(239,68,68,0.1);
            border: 1px solid rgba(239,68,68,0.4);
            color: #f87171;
            padding: 14px 16px;
            border-radius: 14px;
            font-size: 12px;
            margin-bottom: 20px;
            line-height: 1.7;
        }

        .form-group { margin-bottom: 18px; }

        .form-label {
            display: block;
            color: #e8cd66;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .form-input {
            width: 100%;
            background: rgba(10, 18, 32, 0.92);
            border: 1.5px solid rgba(219, 185, 71, 0.25);
            border-radius: 12px;
            padding: 14px 16px;
            color: #ffffff;
            font-family: 'Cairo', sans-serif;
            font-size: 14px;
            outline: none;
            transition: all 0.25s ease;
        }
        .form-input::placeholder { color: #6b7280; }
        .form-input:focus {
            border-color: #dbb947;
            box-shadow: 0 0 0 4px rgba(219,185,71,0.15), 0 0 18px rgba(219,185,71,0.25);
        }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #9ca3af;
            font-size: 13px;
            margin: 4px 0 18px;
            cursor: pointer;
            user-select: none;
        }
        .remember-row input {
            accent-color: #dbb947;
            width: 16px;
            height: 16px;
        }

        /* زر ذهبي متوهج */
        .btn-gold {
            width: 100%;
            padding: 16px;
            border-radius: 999px;
            border: 1px solid rgba(255, 243, 196, 0.75);
            background: linear-gradient(135deg, #f7e9a0 0%, #e8cd66 38%, #dbb947 72%, #b8962e 100%);
            color: #062f47;
            font-family: 'Cairo', sans-serif;
            font-size: 17px;
            font-weight: 900;
            cursor: pointer;
            box-shadow:
                0 0 26px rgba(219, 185, 71, 0.65),
                0 8px 24px rgba(219, 185, 71, 0.45),
                inset 0 1px 0 rgba(255,255,255,0.7);
            transition: all 0.3s ease;
        }
        .btn-gold:hover {
            background: linear-gradient(135deg, #fff6c9 0%, #f3dc7a 38%, #e8cd66 72%, #dbb947 100%);
            box-shadow:
                0 0 38px rgba(219, 185, 71, 0.9),
                0 10px 30px rgba(219, 185, 71, 0.65),
                inset 0 1px 0 rgba(255,255,255,0.9);
            transform: translateY(-2px);
        }
        .btn-gold:active { transform: translateY(0) scale(0.98); }

        /* زر ثانوي بإطار ذهبي */
        .btn-outline-gold {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 14px;
            border-radius: 999px;
            border: 1.5px solid rgba(232, 205, 102, 0.55);
            background: rgba(219, 185, 71, 0.06);
            color: #e8cd66;
            font-family: 'Cairo', sans-serif;
            font-size: 15px;
            font-weight: 800;
            text-decoration: none;
            box-shadow: 0 0 16px rgba(219,185,71,0.2);
            transition: all 0.3s ease;
        }
        .btn-outline-gold:hover {
            background: rgba(232, 205, 102, 0.16);
            border-color: #dbb947;
            box-shadow: 0 0 26px rgba(219,185,71,0.5);
            transform: translateY(-1px);
        }

        .auth-divider {
            margin-top: 26px;
            padding-top: 22px;
            border-top: 1px solid rgba(219,185,71,0.15);
            text-align: center;
        }
        .auth-divider p {
            color: #9ca3af;
            font-size: 13px;
            margin: 0 0 12px;
        }

        .back-link {
            text-align: center;
            margin-top: 22px;
        }
        .back-link a {
            color: #6b7280;
            font-size: 12px;
            text-decoration: none;
            transition: color 0.3s;
        }
        .back-link a:hover { color: #dbb947; }
    </style>
</head>
<body>

    <div class="auth-wrapper">

        {{-- اللوجو في المنتصف تماماً وفوق العنوان --}}
        <div class="logo-box">
            <img src="{{ asset('assets/images/logo/logo.png') }}" alt="THE OCEAN SERIES" class="logo-img">
            <h1 class="brand-title">THE OCEAN SERIES</h1>
            <p class="brand-sub">سجّل دخولك لمتابعة رحلتك</p>
        </div>

        {{-- بطاقة الفورم --}}
        <div class="auth-card">

            @if(session('error'))
                <div class="alert-error">{{ session('error') }}</div>
            @endif

            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert-errors">
                    @foreach($errors->all() as $error)
                        <div>• {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope" style="font-size:12px;margin-left:6px;"></i> البريد الإلكتروني
                    </label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                           placeholder="example@email.com" dir="ltr" class="form-input">
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock" style="font-size:12px;margin-left:6px;"></i> كلمة المرور
                    </label>
                    <input id="password" name="password" type="password" required
                           placeholder="أدخل كلمة المرور" class="form-input">
                </div>

                <label class="remember-row">
                    <input type="checkbox" name="remember" value="1">
                    تذكرني على هذا الجهاز
                </label>

                <button type="submit" class="btn-gold">
                    <i class="fas fa-sign-in-alt" style="margin-left:6px;"></i> تسجيل الدخول
                </button>
            </form>

            <div class="auth-divider">
                <p>ليس لديك حساب؟</p>
                <a href="{{ route('register') }}" class="btn-outline-gold">
                    <i class="fas fa-user-plus"></i> إنشاء حساب جديد
                </a>
            </div>
        </div>

        <div class="back-link">
            <a href="{{ url('/') }}">← العودة إلى المنصة</a>
        </div>
    </div>

</body>
</html>
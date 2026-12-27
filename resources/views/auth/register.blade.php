{{-- resources/views/auth/register.blade.php --}}

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب جديد | THE OCEAN SERIES</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>body { font-family: 'Cairo', sans-serif; }</style>
</head>
<body class="bg-gradient-to-br from-[#0a1a2e] via-[#062f47] to-[#010407] min-h-screen flex items-center justify-center p-4 py-8">

    <div class="w-full max-w-md">

        {{-- الشعار --}}
        <div class="text-center mb-8">
            <div class="text-6xl mb-3">🌊</div>
            <h1 class="text-3xl font-extrabold text-[#f6c951]">THE OCEAN SERIES</h1>
            <p class="text-gray-400 text-sm mt-1">انضم إلى عائلة المنصة</p>
        </div>

        {{-- صندوق التسجيل --}}
        <div class="bg-white/5 backdrop-blur-md rounded-2xl shadow-2xl p-8 border border-[#f6c951]/20">

            @if($errors->any())
                <div class="mb-5 p-3 bg-red-500/10 border border-red-500/30 rounded-xl text-red-400 text-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <p>⚠️ {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-[#f6c951] font-bold text-sm mb-2">
                        <i class="fas fa-user ml-1"></i> الاسم الكامل
                    </label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        class="w-full bg-[#062f47]/50 border border-[#f6c951]/20 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-[#f6c951] transition"
                        placeholder="أدخل اسمك الكامل"
                        required
                        autofocus
                    >
                </div>

                <div>
                    <label class="block text-[#f6c951] font-bold text-sm mb-2">
                        <i class="fas fa-envelope ml-1"></i> البريد الإلكتروني
                    </label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="w-full bg-[#062f47]/50 border border-[#f6c951]/20 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-[#f6c951] transition"
                        placeholder="example@email.com"
                        required
                    >
                </div>

                <div>
                    <label class="block text-[#f6c951] font-bold text-sm mb-2">
                        <i class="fas fa-lock ml-1"></i> كلمة المرور
                    </label>
                    <input
                        type="password"
                        name="password"
                        class="w-full bg-[#062f47]/50 border border-[#f6c951]/20 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-[#f6c951] transition"
                        placeholder="8 أحرف على الأقل"
                        required
                    >
                </div>

                <div>
                    <label class="block text-[#f6c951] font-bold text-sm mb-2">
                        <i class="fas fa-lock ml-1"></i> تأكيد كلمة المرور
                    </label>
                    <input
                        type="password"
                        name="password_confirmation"
                        class="w-full bg-[#062f47]/50 border border-[#f6c951]/20 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-[#f6c951] transition"
                        placeholder="أعد كتابة كلمة المرور"
                        required
                    >
                </div>

                <button
                    type="submit"
                    class="w-full bg-gradient-to-r from-[#f6c951] via-[#fbbf24] to-[#f59e0b] hover:from-[#f59e0b] hover:to-[#f6c951] text-[#062f47] font-extrabold py-3 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-0.5">
                    🎉 إنشاء الحساب
                </button>
            </form>

            {{-- رابط تسجيل الدخول --}}
            <div class="mt-6 pt-6 border-t border-[#f6c951]/20 text-center">
                <p class="text-gray-400 text-sm mb-3">لديك حساب بالفعل؟</p>
                <a href="{{ route('login') }}"
                   class="inline-flex items-center gap-2 px-6 py-3 bg-white/5 hover:bg-white/10 text-[#f6c951] font-bold rounded-xl border-2 border-[#f6c951]/40 hover:border-[#f6c951] transition-all duration-300 hover:-translate-y-0.5 w-full justify-center">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>تسجيل الدخول</span>
                </a>
            </div>
        </div>

        {{-- العودة للمنصة --}}
        <div class="text-center mt-6">
            <a href="/" class="text-[#f6c951]/70 hover:text-[#f6c951] text-sm transition">
                ← العودة إلى المنصة
            </a>
        </div>
    </div>

</body>
</html>
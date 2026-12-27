{{-- resources/views/admin/dashboard.blade.php --}}

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم | THE OCEAN SERIES</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>body { font-family: 'Cairo', sans-serif; }</style>
</head>
<body class="bg-gradient-to-br from-[#0a1a2e] via-[#062f47] to-[#010407] min-h-screen text-white">

    {{-- الهيدر --}}
    <header class="bg-[#101820]/90 backdrop-blur-md border-b border-[#f6c951]/20 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="text-3xl">🌊</span>
                <div>
                    <h1 class="text-xl font-bold text-[#f6c951]">لوحة التحكم</h1>
                    <p class="text-xs text-gray-400">THE OCEAN SERIES</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <span class="hidden md:inline text-sm text-gray-300">
                    مرحباً، <strong class="text-[#f6c951]">{{ Auth::user()->name }}</strong>
                </span>
                <a href="/" class="px-3 py-1.5 bg-white/5 hover:bg-white/10 rounded-lg text-sm transition">
                    <i class="fas fa-home"></i>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 bg-red-500/20 hover:bg-red-500/30 text-red-400 rounded-lg text-sm transition">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </header>

    {{-- المحتوى --}}
    <main class="max-w-7xl mx-auto px-4 py-8">

        {{-- الترحيب --}}
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-[#f6c951] mb-2">👋 أهلاً بك في لوحة التحكم</h2>
            <p class="text-gray-400">إدارة كاملة للمنصة من مكان واحد</p>
        </div>

        {{-- الإحصائيات --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            
            {{-- عدد الفيديوهات --}}
            <div class="bg-white/5 backdrop-blur-md p-6 rounded-2xl border border-[#f6c951]/20 hover:border-[#f6c951]/60 transition-all duration-300 hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-sm mb-1">إجمالي الفيديوهات</p>
                        <p class="text-4xl font-bold text-[#f6c951]">{{ $stats['total_videos'] }}</p>
                    </div>
                    <div class="text-5xl opacity-30">🎥</div>
                </div>
                <a href="{{ route('videos.index') }}" class="inline-block mt-4 text-sm text-[#f6c951] hover:text-yellow-300 transition">
                    إدارة الفيديوهات →
                </a>
            </div>

            {{-- عدد المستخدمين --}}
            <div class="bg-white/5 backdrop-blur-md p-6 rounded-2xl border border-[#10b981]/20 hover:border-[#10b981]/60 transition-all duration-300 hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-sm mb-1">إجمالي المستخدمين</p>
                        <p class="text-4xl font-bold text-[#10b981]">{{ $stats['total_users'] }}</p>
                    </div>
                    <div class="text-5xl opacity-30">👥</div>
                </div>
                <span class="inline-block mt-4 text-sm text-gray-500">
                    قيد التطوير
                </span>
            </div>

            {{-- عدد المسؤولين --}}
            <div class="bg-white/5 backdrop-blur-md p-6 rounded-2xl border border-[#38bdf8]/20 hover:border-[#38bdf8]/60 transition-all duration-300 hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-sm mb-1">المسؤولون</p>
                        <p class="text-4xl font-bold text-[#38bdf8]">{{ $stats['total_admins'] }}</p>
                    </div>
                    <div class="text-5xl opacity-30">🔐</div>
                </div>
                <span class="inline-block mt-4 text-sm text-gray-500">
                    قيد التطوير
                </span>
            </div>
        </div>

        {{-- الفيديوهات الأخيرة --}}
        <div class="bg-white/5 backdrop-blur-md rounded-2xl border border-[#f6c951]/20 p-6">
            <h3 class="text-xl font-bold text-[#f6c951] mb-4">📹 آخر الفيديوهات المضافة</h3>
            
            @if($stats['recent_videos']->count() > 0)
                <div class="space-y-3">
                    @foreach($stats['recent_videos'] as $video)
                        <div class="flex items-center gap-4 p-3 bg-white/5 rounded-xl hover:bg-white/10 transition">
                            <div class="w-12 h-12 flex items-center justify-center bg-[#f6c951]/10 rounded-lg text-2xl">
                                🎬
                            </div>
                            <div class="flex-1">
                                <p class="font-bold text-white">{{ $video->title }}</p>
                                <p class="text-xs text-gray-400">{{ $video->created_at->diffForHumans() }}</p>
                            </div>
                            <a href="{{ route('videos.show', $video->id) }}" class="px-3 py-1.5 bg-[#f6c951]/20 hover:bg-[#f6c951]/30 text-[#f6c951] text-sm rounded-lg transition">
                                عرض
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-400 text-center py-8">لا توجد فيديوهات بعد</p>
            @endif
        </div>

    </main>

</body>
</html>
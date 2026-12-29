<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>مركز القيادة | لوحة تحكم سلسلة المحيط</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Cairo', sans-serif; }
        .admin-card {
            background: rgba(16, 24, 32, 0.92);
            border: 1px solid rgba(246, 201, 81, 0.18);
            transition: all .25s ease;
        }
        .admin-card:hover {
            border-color: rgba(246, 201, 81, 0.55);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(246, 201, 81, 0.08);
        }
        .admin-panel {
            background: rgba(16, 24, 32, 0.94);
            border: 1px solid rgba(246, 201, 81, 0.2);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.45);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-[#0a1a2e] via-[#062f47] to-[#010407] min-h-screen text-white antialiased">

    {{-- ✅ الشريط العلوي المدمج --}}
    @include('admin.partials.admin-topbar', ['active' => 'dashboard'])

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-10">

        {{-- الترحيب --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5 mb-9">
            <div>
                <h1 class="text-2xl md:text-3xl font-black text-transparent bg-clip-text bg-gradient-to-l from-[#fff3c4] via-[#f6c951] to-[#c79a2b] flex items-center gap-2">
                    <i class="fas fa-gauge-high text-[#f6c951]"></i>
                    مركز القيادة
                </h1>
                <p class="text-gray-400 text-sm mt-2 leading-relaxed">
                    مرحباً {{ auth()->user()->name ?? 'أدمن' }} 👋 — نظرة حيّة على حالة منصة THE OCEAN SERIES
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('admin.users') }}"
                   class="px-5 py-2.5 rounded-full bg-gradient-to-l from-[#f6c951] to-[#d4af37] text-[#062f47] text-xs sm:text-sm font-extrabold shadow-[0_0_20px_rgba(246,201,81,0.35)] hover:-translate-y-0.5 transition">
                    <i class="fas fa-users ml-1"></i> إدارة المستخدمين
                </a>
                <a href="{{ route('videos.index') }}"
                   class="px-5 py-2.5 rounded-full bg-[#101820] border border-[#f6c951]/30 hover:border-[#f6c951] text-[#f6c951] text-xs sm:text-sm font-bold transition">
                    <i class="fas fa-video ml-1"></i> الفيديوهات
                </a>
            </div>
        </div>

        {{-- ✅ 6 بطاقات في شبكة 2×3 بمسافات مريحة --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 lg:gap-6 mb-10">

            {{-- 1: إجمالي المستخدمين --}}
            <div class="admin-card rounded-2xl p-6">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-gray-400 text-xs font-bold">إجمالي المستخدمين</span>
                    <span class="w-10 h-10 rounded-xl bg-[#f6c951]/10 text-[#f6c951] flex items-center justify-center">
                        <i class="fas fa-user-friends"></i>
                    </span>
                </div>
                <div class="text-3xl font-black text-white">{{ $stats['total_users'] ?? 0 }}</div>
                <div class="text-xs text-gray-500 mt-2">كل الحسابات المسجلة</div>
            </div>

            {{-- 2: الطلاب --}}
            <div class="admin-card rounded-2xl p-6">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-gray-400 text-xs font-bold">الطلاب / المستخدمون العاديون</span>
                    <span class="w-10 h-10 rounded-xl bg-sky-500/10 text-sky-400 flex items-center justify-center">
                        <i class="fas fa-graduation-cap"></i>
                    </span>
                </div>
                <div class="text-3xl font-black text-sky-400">{{ $stats['regular'] ?? 0 }}</div>
                <div class="text-xs text-gray-500 mt-2">حسابات الطلاب</div>
            </div>

            {{-- 3: المشرفون --}}
            <div class="admin-card rounded-2xl p-6">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-gray-400 text-xs font-bold">المشرفون (Admins)</span>
                    <span class="w-10 h-10 rounded-xl bg-[#f6c951]/10 text-[#f6c951] flex items-center justify-center">
                        <i class="fas fa-crown"></i>
                    </span>
                </div>
                <div class="text-3xl font-black text-[#f6c951]">{{ $stats['admins'] ?? 0 }}</div>
                <div class="text-xs text-gray-500 mt-2">حسابات الإدارة</div>
            </div>

            {{-- 4: تسجيلات اليوم --}}
            <div class="admin-card rounded-2xl p-6">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-gray-400 text-xs font-bold">تسجيلات اليوم</span>
                    <span class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center">
                        <i class="fas fa-user-plus"></i>
                    </span>
                </div>
                <div class="text-3xl font-black text-emerald-400">{{ $stats['today_users'] ?? 0 }}</div>
                <div class="text-xs text-gray-500 mt-2">حسابات جديدة اليوم</div>
            </div>

            {{-- 5: مسجلون آخر 7 أيام --}}
            <div class="admin-card rounded-2xl p-6">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-gray-400 text-xs font-bold">مسجلون آخر 7 أيام</span>
                    <span class="w-10 h-10 rounded-xl bg-violet-500/10 text-violet-400 flex items-center justify-center">
                        <i class="fas fa-chart-line"></i>
                    </span>
                </div>
                <div class="text-3xl font-black text-violet-400">{{ $stats['recent'] ?? 0 }}</div>
                <div class="text-xs text-gray-500 mt-2">نمو التسجيلات الأسبوعي</div>
            </div>

            {{-- 6: إجمالي الفيديوهات --}}
            <div class="admin-card rounded-2xl p-6">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-gray-400 text-xs font-bold">إجمالي الفيديوهات</span>
                    <span class="w-10 h-10 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center">
                        <i class="fas fa-film"></i>
                    </span>
                </div>
                <div class="text-3xl font-black text-amber-400">{{ $stats['total_videos'] ?? 0 }}</div>
                <div class="text-xs text-gray-500 mt-2">المحتوى المرئي بالمنصة</div>
            </div>
        </div>

        {{-- ✅ القسم السفلي: جدول أحدث الحسابات + العمود الجانبي بمسافات واسعة --}}
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-8 items-start">

            {{-- جدول أحدث الحسابات (8 أعمدة) --}}
            <div class="xl:col-span-8 admin-panel rounded-2xl overflow-hidden">
                <div class="flex items-center justify-between px-6 py-5 border-b border-[#f6c951]/15">
                    <h2 class="text-base sm:text-lg font-extrabold text-[#f6c951] flex items-center gap-2">
                        <i class="fas fa-clock-rotate-left"></i>
                        أحدث الحسابات المسجلة
                    </h2>
                    <a href="{{ route('admin.users') }}" class="text-xs font-bold text-[#f6c951] hover:underline">
                        عرض الكل ←
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-right border-collapse">
                        <thead>
                            <tr class="bg-[#062f47]/60 border-b border-[#f6c951]/20 text-xs font-extrabold text-[#f6c951] tracking-wider">
                                <th class="py-4 px-5">#</th>
                                <th class="py-4 px-5">الاسم</th>
                                <th class="py-4 px-5">البريد الإلكتروني</th>
                                <th class="py-4 px-5 text-center">الصلاحية</th>
                                <th class="py-4 px-5 text-center">التسجيل</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5 text-sm">
                            @forelse($latestUsers ?? [] as $user)
                                <tr class="hover:bg-[#f6c951]/5 transition">
                                    <td class="py-4 px-5 text-gray-400 font-mono text-xs">{{ $loop->iteration }}</td>
                                    <td class="py-4 px-5 font-bold text-white whitespace-nowrap">{{ $user->name }}</td>
                                    <td class="py-4 px-5 text-gray-300 font-mono text-xs" dir="ltr">{{ $user->email }}</td>
                                    <td class="py-4 px-5 text-center">
                                        @if($user->is_admin)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-[#f6c951]/15 text-[#f6c951] border border-[#f6c951]/40">
                                                <i class="fas fa-crown text-[10px]"></i> مدير
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-sky-500/10 text-sky-300 border border-sky-500/30">
                                                <i class="fas fa-user text-[10px]"></i> طالب
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-5 text-center text-gray-400 text-xs font-mono whitespace-nowrap" dir="ltr">
                                        {{ $user->created_at ? $user->created_at->format('Y-m-d H:i') : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-12 text-center text-gray-500 text-sm">
                                        لا يوجد مستخدمون مسجلون بعد.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- العمود الجانبي (4 أعمدة) --}}
            <div class="xl:col-span-4 space-y-6">

                {{-- أحدث الفيديوهات --}}
                <div class="admin-panel rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-base font-extrabold text-[#f6c951] flex items-center gap-2">
                            <i class="fas fa-video"></i>
                            أحدث الفيديوهات
                        </h2>
                        <a href="{{ route('videos.index') }}" class="text-[11px] font-bold text-[#f6c951] hover:underline">
                            الكل ←
                        </a>
                    </div>

                    @if(isset($latestVideos) && $latestVideos->count())
                        <ul class="space-y-3">
                            @foreach($latestVideos as $video)
                                <li class="flex items-center gap-3 p-3 rounded-xl bg-white/[0.04] border border-white/10 hover:border-[#f6c951]/40 transition">
                                    <span class="w-9 h-9 rounded-lg bg-[#f6c951]/10 text-[#f6c951] flex items-center justify-center text-xs shrink-0">
                                        <i class="fas fa-play"></i>
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <div class="text-sm font-bold text-white truncate">
                                            {{ $video->title ?? $video->name ?? ('فيديو #' . $video->id) }}
                                        </div>
                                        <div class="text-[11px] text-gray-500 mt-0.5">
                                            {{ $video->created_at ? $video->created_at->format('Y-m-d') : '' }}
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="text-center py-8 text-gray-500 text-xs">
                            <i class="fas fa-film text-2xl text-[#f6c951]/25 block mb-2"></i>
                            لا توجد فيديوهات بعد.
                        </div>
                    @endif
                </div>

                {{-- إجراءات سريعة --}}
                <div class="admin-panel rounded-2xl p-6">
                    <h2 class="text-base font-extrabold text-[#f6c951] mb-4 flex items-center gap-2">
                        <i class="fas fa-bolt"></i>
                        إجراءات سريعة
                    </h2>
                    <div class="grid grid-cols-2 gap-3 text-xs font-bold">
                        <a href="{{ route('admin.users') }}"
                           class="p-3.5 rounded-xl bg-[#f6c951]/10 border border-[#f6c951]/25 hover:border-[#f6c951] text-[#f6c951] text-center transition">
                            <i class="fas fa-users block mb-1.5"></i> المستخدمون
                        </a>
                        <a href="{{ route('videos.index') }}"
                           class="p-3.5 rounded-xl bg-sky-500/10 border border-sky-500/25 hover:border-sky-400 text-sky-300 text-center transition">
                            <i class="fas fa-video block mb-1.5"></i> الفيديوهات
                        </a>
                        <a href="{{ url('/') }}" target="_blank"
                           class="p-3.5 rounded-xl bg-emerald-500/10 border border-emerald-500/25 hover:border-emerald-400 text-emerald-300 text-center transition">
                            <i class="fas fa-house block mb-1.5"></i> المنصة
                        </a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="w-full p-3.5 rounded-xl bg-red-500/10 border border-red-500/25 hover:border-red-400 text-red-400 text-center transition">
                                <i class="fas fa-right-from-bracket block mb-1.5"></i> خروج
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>

    </main>

</body>
</html>
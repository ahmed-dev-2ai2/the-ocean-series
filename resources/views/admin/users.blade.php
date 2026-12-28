<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>إدارة المستخدمين | لوحة تحكم سلسلة المحيط</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Cairo', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-[#0a1a2e] via-[#062f47] to-[#010407] min-h-screen text-white antialiased">

    <main class="max-w-7xl mx-auto px-4 py-8">

        {{-- رسائل النجاح والخطأ --}}
        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-500/10 border border-green-500/40 text-green-400 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <i class="fas fa-check-circle text-lg"></i>
                    <span class="font-bold text-sm md:text-base">{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-green-400 hover:text-white transition">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/40 text-red-400 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <i class="fas fa-exclamation-triangle text-lg"></i>
                    <span class="font-bold text-sm md:text-base">{{ session('error') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-red-400 hover:text-white transition">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        {{-- الهيدر --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl md:text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-l from-[#f6c951] via-[#fbbf24] to-[#d4af37] flex items-center gap-2">
                    <i class="fas fa-users text-[#f6c951]"></i>
                    إدارة المستخدمين
                </h1>
                <p class="text-gray-400 text-sm mt-1">التحكم في حسابات المنصة، الأدوار، والصلاحيات</p>
            </div>

            <a href="{{ route('admin.dashboard') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-[#101820] border border-[#f6c951]/30 hover:border-[#f6c951] text-[#f6c951] text-sm font-bold transition-all duration-300 hover:-translate-y-0.5">
                <i class="fas fa-arrow-right"></i>
                العودة للوحة التحكم
            </a>
        </div>

        {{-- بطاقات الإحصائيات --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="bg-[#101820] border border-[#f6c951]/20 rounded-2xl p-5 hover:border-[#f6c951]/60 transition">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-gray-400 text-xs font-semibold">إجمالي المستخدمين</span>
                    <i class="fas fa-user-friends text-[#f6c951]"></i>
                </div>
                <div class="text-3xl font-black text-white">{{ $stats['total'] ?? 0 }}</div>
            </div>

            <div class="bg-[#101820] border border-[#f6c951]/20 rounded-2xl p-5 hover:border-[#f6c951]/60 transition">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-gray-400 text-xs font-semibold">المشرفون (Admins)</span>
                    <i class="fas fa-user-shield text-[#f6c951]"></i>
                </div>
                <div class="text-3xl font-black text-[#f6c951]">{{ $stats['admins'] ?? 0 }}</div>
            </div>

            <div class="bg-[#101820] border border-[#f6c951]/20 rounded-2xl p-5 hover:border-[#f6c951]/60 transition">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-gray-400 text-xs font-semibold">المستخدمون العاديون</span>
                    <i class="fas fa-user text-sky-400"></i>
                </div>
                <div class="text-3xl font-black text-sky-400">{{ $stats['regular'] ?? 0 }}</div>
            </div>

            <div class="bg-[#101820] border border-[#f6c951]/20 rounded-2xl p-5 hover:border-[#f6c951]/60 transition">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-gray-400 text-xs font-semibold">مسجلون آخر 7 أيام</span>
                    <i class="fas fa-user-plus text-emerald-400"></i>
                </div>
                <div class="text-3xl font-black text-emerald-400">{{ $stats['recent'] ?? 0 }}</div>
            </div>
        </div>

        {{-- البحث والفلترة --}}
        <div class="bg-[#101820] border border-[#f6c951]/20 rounded-2xl p-5 mb-6">
            <form action="{{ route('admin.users') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-6">
                    <label class="block text-xs font-bold text-gray-400 mb-2">بحث بالاسم أو البريد</label>
                    <div class="relative">
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="اكتب اسم المستخدم أو البريد الإلكتروني..."
                               class="w-full bg-[#0a0f1a] border border-[#f6c951]/20 focus:border-[#f6c951] rounded-xl pr-11 pl-4 py-3 text-sm text-white placeholder-gray-500 outline-none transition">
                    </div>
                </div>

                <div class="md:col-span-3">
                    <label class="block text-xs font-bold text-gray-400 mb-2">الدور / الصلاحية</label>
                    <select name="role"
                            class="w-full bg-[#0a0f1a] border border-[#f6c951]/20 focus:border-[#f6c951] rounded-xl px-4 py-3 text-sm text-white outline-none transition">
                        <option value="">كل الأدوار</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>مدير (Admin)</option>
                        <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>مستخدم عادي</option>
                    </select>
                </div>

                <div class="md:col-span-3 flex gap-2">
                    <button type="submit"
                            class="flex-1 px-5 py-3 rounded-xl bg-gradient-to-l from-[#f6c951] via-[#fbbf24] to-[#d4af37] hover:from-[#d4af37] hover:to-[#f6c951] text-[#062f47] font-extrabold text-sm shadow-[0_0_20px_rgba(246,201,81,0.3)] transition-all">
                        تطبيق الفلتر
                    </button>
                    <a href="{{ route('admin.users') }}"
                       class="px-4 py-3 rounded-xl bg-white/5 border border-white/10 hover:border-[#f6c951]/50 text-gray-300 hover:text-white text-sm font-bold transition flex items-center justify-center"
                       title="إعادة تعيين">
                        <i class="fas fa-rotate-right"></i>
                    </a>
                </div>
            </form>
        </div>

        {{-- جدول المستخدمين --}}
        <div class="bg-[#101820] border border-[#f6c951]/20 rounded-2xl overflow-hidden shadow-2xl">
            <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-[#062f47]/60 border-b border-[#f6c951]/20 text-xs font-extrabold text-[#f6c951] uppercase tracking-wider">
                            <th class="py-4 px-5">#</th>
                            <th class="py-4 px-5">المستخدم</th>
                            <th class="py-4 px-5">البريد الإلكتروني</th>
                            <th class="py-4 px-5 text-center">الصلاحية</th>
                            <th class="py-4 px-5 text-center">تاريخ التسجيل</th>
                            <th class="py-4 px-5 text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-sm">
                        @forelse($users as $user)
                            <tr class="hover:bg-[#f6c951]/5 transition-colors duration-200">
                                <td class="py-4 px-5 text-gray-400 font-mono text-xs">
                                    {{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}
                                </td>

                                <td class="py-4 px-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#f6c951] to-[#d4af37] text-[#062f47] font-black flex items-center justify-center shrink-0 shadow-md">
                                            {{ mb_substr($user->name, 0, 1) }}
                                        </div>
                                        <div class="font-bold text-white flex items-center gap-2">
                                            <span>{{ $user->name }}</span>
                                            @if($user->id === auth()->id())
                                                <span class="px-2 py-0.5 rounded-full bg-[#f6c951]/20 text-[#f6c951] text-[10px] font-bold border border-[#f6c951]/40">
                                                    أنت
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td class="py-4 px-5 text-gray-300 font-mono text-xs md:text-sm">
                                    {{ $user->email }}
                                </td>

                                <td class="py-4 px-5 text-center">
                                    @if($user->is_admin)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-[#f6c951]/15 text-[#f6c951] border border-[#f6c951]/40">
                                            <i class="fas fa-crown text-[10px]"></i>
                                            مدير
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-sky-500/10 text-sky-300 border border-sky-500/30">
                                            <i class="fas fa-user text-[10px]"></i>
                                            مستخدم
                                        </span>
                                    @endif
                                </td>

                                <td class="py-4 px-5 text-center text-gray-400 text-xs font-mono" dir="ltr">
                                    {{ $user->created_at ? $user->created_at->format('Y-m-d') : '-' }}
                                </td>

                                <td class="py-4 px-5 text-center">
                                    <div class="inline-flex items-center gap-2">
                                        @if($user->id !== auth()->id())
                                            {{-- ترقية / تخفيض --}}
                                            <form action="{{ route('admin.users.toggle-admin', $user) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        title="{{ $user->is_admin ? 'تحويل إلى مستخدم عادي' : 'ترقية إلى مدير' }}"
                                                        class="w-9 h-9 rounded-lg bg-amber-500/10 hover:bg-amber-500/25 text-[#f6c951] border border-[#f6c951]/30 hover:border-[#f6c951] transition flex items-center justify-center">
                                                    <i class="fas fa-user-shield text-xs"></i>
                                                </button>
                                            </form>

                                            {{-- حذف --}}
                                            <button type="button"
                                                    onclick="confirmDeleteUser({{ $user->id }}, @js($user->name))"
                                                    title="حذف المستخدم"
                                                    class="w-9 h-9 rounded-lg bg-red-500/10 hover:bg-red-500/25 text-red-400 border border-red-500/30 hover:border-red-500 transition flex items-center justify-center">
                                                <i class="fas fa-trash text-xs"></i>
                                            </button>

                                            <form id="delete-user-form-{{ $user->id }}"
                                                  action="{{ route('admin.users.destroy', $user) }}"
                                                  method="POST" class="hidden">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        @else
                                            <span class="text-[11px] text-gray-500 italic">حسابك الحالي</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-16 text-center">
                                    <div class="flex flex-col items-center gap-3 text-gray-500">
                                        <i class="fas fa-users-slash text-4xl text-[#f6c951]/30"></i>
                                        <p class="font-bold text-base text-gray-400">لا يوجد مستخدمون مطابقون للبحث</p>
                                        <a href="{{ route('admin.users') }}" class="text-[#f6c951] text-sm hover:underline">عرض كل المستخدمين</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($users->hasPages())
                <div class="px-5 py-4 bg-[#0a0f1a]/60 border-t border-[#f6c951]/15">
                    {{ $users->links() }}
                </div>
            @endif
        </div>

    </main>

    <script>
        function confirmDeleteUser(userId, userName) {
            if (confirm(`هل أنت متأكد من حذف المستخدم "${userName}" نهائياً؟ لا يمكن التراجع عن هذا الإجراء.`)) {
                document.getElementById('delete-user-form-' + userId).submit();
            }
        }
    </script>

</body>
</html>
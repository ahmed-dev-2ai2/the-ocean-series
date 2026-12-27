{{-- resources/views/admin/users.blade.php --}}

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المستخدمين | THE OCEAN SERIES</title>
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
                    <h1 class="text-xl font-bold text-[#f6c951]">إدارة المستخدمين</h1>
                    <p class="text-xs text-gray-400">THE OCEAN SERIES</p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 bg-white/5 hover:bg-white/10 rounded-lg text-sm transition" title="العودة للوحة التحكم">
                    <i class="fas fa-arrow-right"></i>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 bg-red-500/20 hover:bg-red-500/30 text-red-400 rounded-lg text-sm transition" title="تسجيل الخروج">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </header>

    {{-- المحتوى --}}
    <main class="max-w-7xl mx-auto px-4 py-8">

        {{-- العنوان --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-3xl font-bold text-[#f6c951] mb-1">👥 المستخدمون المسجلون</h2>
                <p class="text-gray-400 text-sm">إجمالي: {{ $users->total() }} مستخدم</p>
            </div>
        </div>

        {{-- الجدول --}}
        <div class="bg-white/5 backdrop-blur-md rounded-2xl border border-[#f6c951]/20 overflow-hidden">
            
            @if($users->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-[#f6c951]/10 border-b border-[#f6c951]/20">
                            <tr>
                                <th class="px-4 py-3 text-right text-[#f6c951] font-bold">#</th>
                                <th class="px-4 py-3 text-right text-[#f6c951] font-bold">الاسم</th>
                                <th class="px-4 py-3 text-right text-[#f6c951] font-bold">البريد</th>
                                <th class="px-4 py-3 text-right text-[#f6c951] font-bold">الصلاحية</th>
                                <th class="px-4 py-3 text-right text-[#f6c951] font-bold">تاريخ التسجيل</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr class="border-b border-[#f6c951]/10 hover:bg-white/5 transition">
                                    <td class="px-4 py-3 text-gray-400">{{ $user->id }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <div class="w-8 h-8 rounded-full bg-[#f6c951]/20 flex items-center justify-center text-[#f6c951] font-bold">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            <span class="font-bold text-white">{{ $user->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-gray-300" dir="ltr">{{ $user->email }}</td>
                                    <td class="px-4 py-3">
                                        @if($user->is_admin)
                                            <span class="inline-flex items-center gap-1 px-2 py-1 bg-[#f6c951]/20 text-[#f6c951] rounded-full text-xs font-bold">
                                                <i class="fas fa-crown text-[10px]"></i> Admin
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-1 bg-blue-500/20 text-blue-400 rounded-full text-xs font-bold">
                                                <i class="fas fa-user text-[10px]"></i> مستخدم
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-gray-400 text-xs">
                                        {{ $user->created_at->format('d/m/Y - H:i') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- ترقيم الصفحات --}}
                <div class="px-4 py-4 border-t border-[#f6c951]/10">
                    {{ $users->links() }}
                </div>
            @else
                <div class="text-center py-16">
                    <div class="text-6xl mb-4 opacity-30">👥</div>
                    <h3 class="text-xl font-bold text-[#f6c951] mb-2">لا يوجد مستخدمون</h3>
                    <p class="text-gray-400 text-sm">لم يسجل أي مستخدم بعد</p>
                </div>
            @endif
        </div>

    </main>

    {{-- تنسيق ترقيم الصفحات --}}
    <style>
        .pagination {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            justify-content: center;
        }
        .pagination .page-item { display: inline-block; }
        .pagination .page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 2.5rem;
            height: 2.5rem;
            padding: 0 0.75rem;
            border-radius: 0.5rem;
            background: rgba(255, 255, 255, 0.05);
            color: #f6c951;
            font-weight: 500;
            border: 1px solid rgba(246, 201, 81, 0.2);
            transition: all 0.3s ease;
        }
        .pagination .page-link:hover {
            background: rgba(246, 201, 81, 0.2);
            transform: translateY(-2px);
        }
        .pagination .active .page-link {
            background: #f6c951;
            color: #062f47;
        }
        .pagination .disabled .page-link {
            opacity: 0.5;
            cursor: not-allowed;
        }
    </style>

</body>
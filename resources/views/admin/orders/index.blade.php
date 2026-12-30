<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>إدارة الطلبات | لوحة تحكم سلسلة المحيط</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>body { font-family: 'Cairo', sans-serif; }</style>
</head>
<body class="bg-gradient-to-br from-[#0a1a2e] via-[#062f47] to-[#010407] min-h-screen text-white antialiased">

    @include('admin.partials.admin-topbar', ['active' => 'orders'])

    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-8">

        <div class="mb-8">
            <h1 class="text-2xl md:text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-l from-[#f6c951] via-[#fbbf24] to-[#d4af37] flex items-center gap-2">
                <i class="fas fa-receipt text-[#f6c951]"></i>
                مركز الطلبات والمبيعات
            </h1>
            <p class="text-gray-400 text-sm mt-1">متابعة جميع الطلبات والإيرادات — طلبات المستخدمين فقط</p>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-sm font-bold">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
            <div class="bg-[#101820] border border-[#f6c951]/20 rounded-2xl p-5">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-gray-400 text-xs font-semibold">إجمالي الإيرادات</span>
                    <i class="fas fa-sack-dollar text-[#f6c951]"></i>
                </div>
                <div class="text-2xl md:text-3xl font-black text-[#f6c951]">{{ number_format($stats['total_revenue'], 2) }}</div>
                <div class="text-[11px] text-gray-500 mt-1">جنيه مصري</div>
            </div>
            <div class="bg-[#101820] border border-[#f6c951]/20 rounded-2xl p-5">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-gray-400 text-xs font-semibold">إيرادات اليوم</span>
                    <i class="fas fa-calendar-day text-emerald-400"></i>
                </div>
                <div class="text-2xl md:text-3xl font-black text-emerald-400">{{ number_format($stats['today_revenue'], 2) }}</div>
                <div class="text-[11px] text-gray-500 mt-1">جنيه مصري</div>
            </div>
            <div class="bg-[#101820] border border-[#f6c951]/20 rounded-2xl p-5">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-gray-400 text-xs font-semibold">إيرادات الشهر</span>
                    <i class="fas fa-calendar text-violet-400"></i>
                </div>
                <div class="text-2xl md:text-3xl font-black text-violet-400">{{ number_format($stats['month_revenue'], 2) }}</div>
                <div class="text-[11px] text-gray-500 mt-1">جنيه مصري</div>
            </div>
            <div class="bg-[#101820] border border-[#f6c951]/20 rounded-2xl p-5">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-gray-400 text-xs font-semibold">إجمالي الطلبات</span>
                    <i class="fas fa-list text-sky-400"></i>
                </div>
                <div class="text-2xl md:text-3xl font-black text-white">{{ $stats['total_orders'] }}</div>
            </div>
            <div class="bg-[#101820] border border-[#f6c951]/20 rounded-2xl p-5">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-gray-400 text-xs font-semibold">طلبات مدفوعة</span>
                    <i class="fas fa-check-circle text-emerald-400"></i>
                </div>
                <div class="text-2xl md:text-3xl font-black text-emerald-400">{{ $stats['paid_orders'] }}</div>
            </div>
            <div class="bg-[#101820] border border-[#f6c951]/20 rounded-2xl p-5">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-gray-400 text-xs font-semibold">طلبات معلّقة</span>
                    <i class="fas fa-hourglass-half text-amber-400"></i>
                </div>
                <div class="text-2xl md:text-3xl font-black text-amber-400">{{ $stats['pending_orders'] }}</div>
            </div>
        </div>

        <div class="bg-[#101820] border border-[#f6c951]/20 rounded-2xl p-5 mb-6">
            <form method="GET" action="{{ route('admin.orders.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-6">
                    <label class="block text-xs font-bold text-gray-400 mb-2">بحث برقم الطلب أو بيانات العميل</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="رقم الطلب أو البريد أو الاسم..."
                           class="w-full bg-[#0a0f1a] border border-[#f6c951]/20 focus:border-[#f6c951] rounded-xl px-4 py-3 text-sm text-white placeholder-gray-500 outline-none transition">
                </div>
                <div class="md:col-span-3">
                    <label class="block text-xs font-bold text-gray-400 mb-2">الحالة</label>
                    <select name="status" class="w-full bg-[#0a0f1a] border border-[#f6c951]/20 focus:border-[#f6c951] rounded-xl px-4 py-3 text-sm text-white outline-none transition">
                        <option value="">الكل</option>
                        <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>مدفوع</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>معلّق</option>
                        <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>فاشل</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>ملغي</option>
                        <option value="refunded" {{ request('status') === 'refunded' ? 'selected' : '' }}>مسترد</option>
                    </select>
                </div>
                <div class="md:col-span-3 flex gap-2">
                    <button type="submit" class="flex-1 px-5 py-3 rounded-xl bg-gradient-to-l from-[#f6c951] via-[#fbbf24] to-[#d4af37] text-[#062f47] font-extrabold text-sm transition">تطبيق</button>
                    <a href="{{ route('admin.orders.index') }}" class="px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-gray-300 text-sm font-bold transition flex items-center justify-center">
                        <i class="fas fa-rotate-right"></i>
                    </a>
                </div>
            </form>
        </div>

        <div class="bg-[#101820] border border-[#f6c951]/20 rounded-2xl overflow-hidden shadow-2xl">
            <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-[#062f47]/60 border-b border-[#f6c951]/20 text-xs font-extrabold text-[#f6c951] uppercase tracking-wider">
                            <th class="py-4 px-5">رقم الطلب</th>
                            <th class="py-4 px-5">العميل</th>
                            <th class="py-4 px-5 text-center">المبلغ</th>
                            <th class="py-4 px-5 text-center">الحالة</th>
                            <th class="py-4 px-5 text-center">التاريخ</th>
                            <th class="py-4 px-5 text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-sm">
                        @forelse($orders as $order)
                            <tr class="hover:bg-[#f6c951]/5 transition">
                                <td class="py-4 px-5">
                                    <span class="font-mono text-[#f6c951] font-bold text-xs">{{ $order->order_number }}</span>
                                </td>
                                <td class="py-4 px-5">
                                    <div class="font-bold text-white">{{ $order->user->name ?? '—' }}</div>
                                    <div class="text-xs text-gray-500 font-mono">{{ $order->user->email ?? '—' }}</div>
                                </td>
                                <td class="py-4 px-5 text-center">
                                    <span class="font-black text-white">{{ number_format($order->total, 2) }} <span class="text-xs text-gray-400">ج.م</span></span>
                                </td>
                                <td class="py-4 px-5 text-center">
                                    @if($order->status === 'paid')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-500/15 text-emerald-400 border border-emerald-500/40">
                                            <i class="fas fa-check text-[10px]"></i> مدفوع
                                        </span>
                                    @elseif($order->status === 'pending')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-amber-500/15 text-amber-400 border border-amber-500/40">
                                            <i class="fas fa-clock text-[10px]"></i> معلّق
                                        </span>
                                    @elseif($order->status === 'failed')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-red-500/15 text-red-400 border border-red-500/40">
                                            <i class="fas fa-times text-[10px]"></i> فاشل
                                        </span>
                                    @elseif($order->status === 'cancelled')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-gray-500/15 text-gray-300 border border-gray-500/40">
                                            <i class="fas fa-ban text-[10px]"></i> ملغي
                                        </span>
                                    @elseif($order->status === 'refunded')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-purple-500/15 text-purple-300 border border-purple-500/40">
                                            <i class="fas fa-rotate-left text-[10px]"></i> مسترد
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-gray-500/15 text-gray-400 border border-gray-500/40">
                                            {{ $order->status }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-5 text-center text-gray-400 text-xs font-mono" dir="ltr">
                                    {{ $order->created_at->format('Y-m-d H:i') }}
                                </td>
                                <td class="py-4 px-5 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('admin.orders.show', $order) }}"
                                           title="عرض التفاصيل"
                                           class="w-9 h-9 rounded-lg bg-[#f6c951]/10 hover:bg-[#f6c951]/25 text-[#f6c951] border border-[#f6c951]/30 hover:border-[#f6c951] transition flex items-center justify-center">
                                            <i class="fas fa-eye text-xs"></i>
                                        </a>

                                        <form action="{{ route('admin.orders.destroy', $order) }}" method="POST"
                                              onsubmit="return confirm('هل أنت متأكد من حذف هذا الطلب؟ لا يمكن التراجع من الواجهة.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="حذف الطلب"
                                                    class="w-9 h-9 rounded-lg bg-red-500/10 hover:bg-red-500/25 text-red-400 border border-red-500/30 hover:border-red-500 transition flex items-center justify-center">
                                                <i class="fas fa-trash text-xs"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-16 text-center">
                                    <div class="flex flex-col items-center gap-3 text-gray-500">
                                        <i class="fas fa-receipt text-4xl text-[#f6c951]/30"></i>
                                        <p class="font-bold text-base text-gray-400">لا توجد طلبات بعد</p>
                                        <p class="text-xs">ستظهر هنا طلبات الطلاب بمجرد أن يبدأوا بالشراء</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($orders->hasPages())
                <div class="px-5 py-4 bg-[#0a0f1a]/60 border-t border-[#f6c951]/15">{{ $orders->links() }}</div>
            @endif
        </div>
    </main>
</body>
</html>
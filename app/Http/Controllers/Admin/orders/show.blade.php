<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>تفاصيل الطلب {{ $order->order_number }} | لوحة التحكم</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>body { font-family: 'Cairo', sans-serif; }</style>
</head>
<body class="bg-gradient-to-br from-[#0a1a2e] via-[#062f47] to-[#010407] min-h-screen text-white antialiased">

    @include('admin.partials.admin-topbar', ['active' => 'orders'])

    <main class="max-w-5xl mx-auto px-4 sm:px-6 py-8">

        <div class="mb-6">
            <a href="{{ route('admin.orders.index') }}" class="text-[#f6c951] text-sm hover:underline">← العودة إلى الطلبات</a>
        </div>

        <div class="bg-[#101820] border border-[#f6c951]/25 rounded-2xl p-6 md:p-8 shadow-2xl mb-6">

            {{-- رأس الطلب --}}
            <div class="flex flex-wrap items-center justify-between gap-4 pb-5 border-b border-[#f6c951]/15 mb-6">
                <div>
                    <div class="text-gray-400 text-xs mb-1">رقم الطلب</div>
                    <div class="text-[#f6c951] font-black text-xl font-mono">{{ $order->order_number }}</div>
                </div>
                <div class="text-left">
                    <div class="text-gray-400 text-xs mb-1">الحالة</div>
                    @if($order->status === 'paid')
                        <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-sm font-extrabold bg-emerald-500/15 text-emerald-400 border border-emerald-500/40">
                            <i class="fas fa-check text-[10px]"></i> مدفوع
                        </span>
                    @elseif($order->status === 'pending')
                        <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-sm font-bold bg-amber-500/15 text-amber-400 border border-amber-500/40">
                            <i class="fas fa-clock text-[10px]"></i> معلّق
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-sm font-bold bg-gray-500/15 text-gray-400 border border-gray-500/40">
                            {{ $order->status }}
                        </span>
                    @endif
                </div>
            </div>

            {{-- معلومات العميل --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div class="p-4 rounded-xl bg-[#0a0f1a] border border-[#f6c951]/15">
                    <div class="text-gray-400 text-xs mb-1">العميل</div>
                    <div class="font-bold text-white">{{ $order->user->name ?? '—' }}</div>
                    <div class="text-xs text-gray-400 font-mono mt-1">{{ $order->user->email ?? '—' }}</div>
                </div>
                <div class="p-4 rounded-xl bg-[#0a0f1a] border border-[#f6c951]/15">
                    <div class="text-gray-400 text-xs mb-1">التواريخ</div>
                    <div class="text-xs text-gray-300">إنشاء: <span class="font-mono">{{ $order->created_at->format('Y-m-d H:i') }}</span></div>
                    <div class="text-xs text-gray-300 mt-1">دفع: <span class="font-mono">{{ $order->paid_at ? $order->paid_at->format('Y-m-d H:i') : '—' }}</span></div>
                </div>
            </div>

            {{-- المنتجات --}}
            <h3 class="text-[#f6c951] font-bold mb-3 flex items-center gap-2">
                <i class="fas fa-box-open"></i> المنتجات
            </h3>
            <div class="space-y-2.5 mb-6">
                @foreach($order->items as $item)
                    <div class="flex items-center justify-between p-3.5 rounded-xl bg-[#0a0f1a] border border-[#f6c951]/15">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-lg bg-[#f6c951]/15 text-[#f6c951] flex items-center justify-center text-xs">
                                <i class="fas fa-file-pdf"></i>
                            </span>
                            <div>
                                <div class="font-bold text-white text-sm">{{ $item->product_name }}</div>
                                <div class="text-xs text-gray-500">الكمية: {{ $item->quantity }} × {{ number_format($item->unit_price, 2) }} ج.م</div>
                            </div>
                        </div>
                        <div class="text-[#f6c951] font-black">{{ number_format($item->total, 2) }} ج.م</div>
                    </div>
                @endforeach
            </div>

            {{-- الإجمالي --}}
            <div class="flex items-center justify-between p-4 rounded-xl bg-gradient-to-l from-[#0a0f1a] to-[#062f47]/40 border border-[#f6c951]/25 mb-6">
                <div class="text-gray-400 font-bold">الإجمالي</div>
                <div class="text-2xl font-black text-transparent bg-clip-text bg-gradient-to-l from-[#fff3c4] via-[#f6c951] to-[#c79a2b]">
                    {{ number_format($order->total, 2) }} ج.م
                </div>
            </div>

            {{-- المدفوعات --}}
            @if($order->payments->count())
                <h3 class="text-[#f6c951] font-bold mb-3 flex items-center gap-2">
                    <i class="fas fa-credit-card"></i> سجل المدفوعات
                </h3>
                <div class="space-y-2.5 mb-6">
                    @foreach($order->payments as $payment)
                        <div class="p-3.5 rounded-xl bg-[#0a0f1a] border border-emerald-500/20">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-xs text-gray-400">رقم العملية</div>
                                    <div class="font-mono text-emerald-400 text-sm font-bold">{{ $payment->transaction_id }}</div>
                                </div>
                                <div class="text-left">
                                    <div class="text-xs text-gray-400">طريقة الدفع</div>
                                    <div class="text-white text-sm font-bold">{{ strtoupper($payment->gateway) }} — {{ $payment->method }}</div>
                                </div>
                                <div class="text-left">
                                    <div class="text-xs text-gray-400">المبلغ</div>
                                    <div class="text-[#f6c951] font-black">{{ number_format($payment->amount, 2) }} ج.م</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- الصلاحيات الممنوحة --}}
            @if($order->entitlements->count())
                <h3 class="text-[#f6c951] font-bold mb-3 flex items-center gap-2">
                    <i class="fas fa-key"></i> صلاحيات الوصول الممنوحة
                </h3>
                <div class="space-y-2.5">
                    @foreach($order->entitlements as $ent)
                        <div class="p-3.5 rounded-xl bg-[#0a0f1a] border border-[#f6c951]/20 flex items-center justify-between">
                            <div>
                                <div class="font-bold text-white text-sm">{{ $ent->product->name ?? 'منتج #' . $ent->product_id }}</div>
                                <div class="text-xs text-gray-500">النوع: {{ $ent->access_type }}</div>
                            </div>
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-500/15 text-emerald-400 border border-emerald-500/40">
                                <i class="fas fa-check text-[10px]"></i> {{ $ent->status }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </main>
</body>
</html>
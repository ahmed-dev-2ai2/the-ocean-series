{{-- resources/views/orders/checkout.blade.php --}}
@extends('layouts.app')

@section('title', 'إتمام الدفع | THE OCEAN SERIES')

@section('content')
<div class="relative min-h-screen overflow-hidden bg-gradient-to-br from-[#0a1a2e] via-[#062f47] to-[#010407]">
    <div class="relative z-10 container mx-auto px-4 py-10 md:py-14 max-w-3xl">

        <div class="mb-6">
            <a href="{{ route('documents.index') }}" class="text-[#f6c951] text-sm hover:underline">
                ← العودة إلى المستندات
            </a>
        </div>

        <div class="text-center mb-8">
            <span class="inline-block px-5 py-2 mb-3 text-sm font-bold text-[#f6c951] bg-[#f6c951]/10 border border-[#f6c951]/30 rounded-full">
                💳 إتمام الدفع
            </span>
            <h1 class="text-2xl md:text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-l from-[#fff3c4] via-[#f6c951] to-[#c79a2b]">
                صفحة الدفع
            </h1>
        </div>

        @if(session('error'))
            <div class="mb-5 p-4 rounded-xl bg-red-500/15 border border-red-500/40 text-red-300 text-sm">
                <i class="fas fa-exclamation-circle ml-1"></i> {{ session('error') }}
            </div>
        @endif

        <div class="bg-[#101820] border border-[#f6c951]/25 rounded-2xl p-6 md:p-8 shadow-2xl">

            {{-- رقم الطلب --}}
            <div class="flex items-center justify-between pb-4 border-b border-[#f6c951]/15 mb-5">
                <div>
                    <div class="text-gray-400 text-xs">رقم الطلب</div>
                    <div class="text-[#f6c951] font-black text-lg font-mono">{{ $order->order_number }}</div>
                </div>
                <span class="px-3 py-1.5 rounded-full bg-amber-500/15 text-amber-400 border border-amber-500/40 text-xs font-extrabold">
                    ⏳ بانتظار الدفع
                </span>
            </div>

            {{-- المنتجات --}}
            <div class="space-y-3 mb-6">
                @foreach($order->items as $item)
                    <div class="flex items-center justify-between p-4 rounded-xl bg-[#0a0f1a] border border-[#f6c951]/15">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-[#f6c951]/15 flex items-center justify-center text-[#f6c951]">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <div>
                                <div class="font-bold text-white">{{ $item->product_name }}</div>
                                <div class="text-xs text-gray-500">الكمية: {{ $item->quantity }}</div>
                            </div>
                        </div>
                        <div class="text-[#f6c951] font-black text-lg">
                            {{ number_format($item->total, 2) }} ج.م
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- الإجمالي --}}
            <div class="flex items-center justify-between p-4 rounded-xl bg-gradient-to-l from-[#0a0f1a] to-[#062f47]/40 border border-[#f6c951]/25 mb-6">
                <div class="text-gray-400 font-bold">الإجمالي</div>
                <div class="text-3xl font-black text-transparent bg-clip-text bg-gradient-to-l from-[#fff3c4] via-[#f6c951] to-[#c79a2b]">
                    {{ number_format($order->total, 2) }} <span class="text-lg">ج.م</span>
                </div>
            </div>

            {{-- زر الدفع عبر Paymob (يظهر فقط عند ضبط PAYMOB_API_KEY وباقي المفاتيح) --}}
            @if(!empty($paymobEnabled))
                <div class="mb-5">
                    <form action="{{ route('orders.paymob', $order) }}" method="POST" class="space-y-3">
                        @csrf
                        <button type="submit" name="method" value="card"
                                class="w-full py-4 rounded-full bg-gradient-to-l from-[#0ea5e9] via-[#0284c7] to-[#0369a1] hover:from-[#38bdf8] hover:to-[#0284c7] text-white font-black text-lg shadow-[0_0_25px_rgba(14,165,233,0.4)] transition-all hover:-translate-y-0.5">
                            <i class="fas fa-credit-card ml-1"></i> ادفع بـ Paymob (بطاقة بنكية) — {{ number_format($order->total, 2) }} ج.م
                        </button>
                        @if(config('services.paymob.wallet_integration_id'))
                            <button type="submit" name="method" value="wallet"
                                    class="w-full py-3.5 rounded-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-base transition-all hover:-translate-y-0.5">
                                <i class="fas fa-wallet ml-1"></i> الدفع بالمحفظة الإلكترونية (Paymob)
                            </button>
                        @endif
                    </form>
                </div>
                <div class="relative flex py-2 items-center mb-4">
                    <div class="flex-grow border-t border-gray-700"></div>
                    <span class="flex-shrink mx-4 text-gray-500 text-xs">أو للاختبار فقط</span>
                    <div class="flex-grow border-t border-gray-700"></div>
                </div>
            @endif

            {{-- تنبيه الدفع التجريبي --}}
            <div class="p-4 rounded-xl bg-amber-500/10 border border-amber-500/40 text-amber-300 text-xs mb-5 leading-relaxed">
                <i class="fas fa-flask ml-1"></i>
                <strong>وضع تجريبي (Test Mode):</strong> هذه صفحة دفع تجريبية — لن يتم خصم أي مبالغ حقيقية.
                سنستخدمها للتحقق من دورة الشراء قبل ربط بوابات الدفع الفعلية (فوري / المحافظ / البطاقات) لاحقاً.
            </div>

            {{-- زر الدفع التجريبي --}}
            <form action="{{ route('orders.test-pay', $order) }}" method="POST">
                @csrf
                <button type="submit"
                        class="w-full py-4 rounded-full bg-gradient-to-l from-[#f6e27a] via-[#e5c158] to-[#c79a2b] hover:from-[#fff3c4] hover:to-[#d4af37] text-[#062f47] font-black text-lg shadow-[0_0_30px_rgba(246,201,81,0.45)] transition-all hover:-translate-y-0.5">
                    <i class="fas fa-bolt ml-1"></i> محاكاة نجاح الدفع — {{ number_format($order->total, 2) }} ج.م
                </button>
            </form>

            <div class="text-center mt-4">
                <a href="{{ route('documents.index') }}" class="text-gray-500 text-xs hover:text-[#f6c951] transition">
                    إلغاء والعودة إلى المستندات
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

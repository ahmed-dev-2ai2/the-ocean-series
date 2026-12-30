{{-- resources/views/orders/success.blade.php --}}
@extends('layouts.app')

@section('title', 'تم الدفع بنجاح | THE OCEAN SERIES')

@section('content')
<div class="relative min-h-screen overflow-hidden bg-gradient-to-br from-[#0a1a2e] via-[#062f47] to-[#010407]">
    <div class="relative z-10 container mx-auto px-4 py-10 md:py-14 max-w-3xl">

        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-emerald-500/15 border-2 border-emerald-500/40 mb-4">
                <i class="fas fa-check-circle text-4xl text-emerald-400"></i>
            </div>
            <h1 class="text-3xl md:text-4xl font-black text-transparent bg-clip-text bg-gradient-to-l from-[#fff3c4] via-[#f6c951] to-[#c79a2b]">
                🎉 تم الدفع بنجاح
            </h1>
            <p class="text-gray-400 text-sm mt-2">شكراً لك — تم تأكيد طلبك وفُتح المحتوى لك</p>
        </div>

        <div class="bg-[#101820] border border-emerald-500/30 rounded-2xl p-6 md:p-8 shadow-2xl mb-6">

            {{-- معلومات العملية --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-6">
                <div class="p-4 rounded-xl bg-[#0a0f1a] border border-[#f6c951]/15">
                    <div class="text-gray-400 text-xs mb-1">رقم الطلب</div>
                    <div class="font-mono text-[#f6c951] font-bold">{{ $order->order_number }}</div>
                </div>
                <div class="p-4 rounded-xl bg-[#0a0f1a] border border-[#f6c951]/15">
                    <div class="text-gray-400 text-xs mb-1">رقم العملية</div>
                    <div class="font-mono text-emerald-400 font-bold text-xs">
                        {{ $order->payments->first()->transaction_id ?? '-' }}
                    </div>
                </div>
                <div class="p-4 rounded-xl bg-[#0a0f1a] border border-[#f6c951]/15">
                    <div class="text-gray-400 text-xs mb-1">المبلغ المدفوع</div>
                    <div class="font-black text-white">{{ number_format($order->total, 2) }} ج.م</div>
                </div>
                <div class="p-4 rounded-xl bg-[#0a0f1a] border border-[#f6c951]/15">
                    <div class="text-gray-400 text-xs mb-1">تاريخ الدفع</div>
                    <div class="text-white text-sm font-mono">{{ $order->paid_at ? $order->paid_at->format('Y-m-d H:i') : '-' }}</div>
                </div>
            </div>

            {{-- المنتجات المشتراة + روابط التحميل --}}
            <h3 class="text-[#f6c951] font-bold mb-3 flex items-center gap-2">
                <i class="fas fa-box-open"></i> محتواك الآن:
            </h3>
            <div class="space-y-3">
                @foreach($order->items as $item)
                    @php
                        $product = $item->product;
                        $content = $product?->productable;
                    @endphp
                    <div class="flex items-center justify-between p-4 rounded-xl bg-gradient-to-l from-[#0a0f1a] to-[#062f47]/40 border border-[#f6c951]/20">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-emerald-500/15 flex items-center justify-center text-emerald-400">
                                <i class="fas fa-check"></i>
                            </div>
                            <div>
                                <div class="font-bold text-white">{{ $item->product_name }}</div>
                                <div class="text-xs text-gray-500">تم الشراء</div>
                            </div>
                        </div>
                        @if($content instanceof \App\Models\Document)
                            <a href="{{ route('documents.download', $content) }}"
                               class="px-4 py-2.5 rounded-full bg-gradient-to-r from-emerald-500 to-green-600 hover:from-green-600 hover:to-emerald-500 text-white font-bold text-xs shadow-md transition-all hover:-translate-y-0.5">
                                <i class="fas fa-download ml-1"></i> تحميل
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ route('orders.index') }}"
               class="flex-1 px-6 py-3.5 rounded-full bg-[#101820] border border-[#f6c951]/30 hover:border-[#f6c951] text-[#f6c951] font-bold text-base text-center transition">
                <i class="fas fa-receipt ml-1"></i> مشترياتي
            </a>
            <a href="{{ route('documents.index') }}"
               class="flex-1 px-6 py-3.5 rounded-full bg-gradient-to-l from-[#f6c951] to-[#d4af37] hover:from-[#d4af37] hover:to-[#f6c951] text-[#062f47] font-extrabold text-base text-center transition">
                <i class="fas fa-book ml-1"></i> تصفح المزيد
            </a>
        </div>
    </div>
</div>
@endsection
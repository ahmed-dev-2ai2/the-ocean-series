{{-- resources/views/orders/index.blade.php --}}
@extends('layouts.app')

@section('title', 'مشترياتي | THE OCEAN SERIES')

@section('content')
<div class="relative min-h-screen overflow-hidden bg-gradient-to-br from-[#0a1a2e] via-[#062f47] to-[#010407]">
    <div class="relative z-10 container mx-auto px-4 py-10 md:py-14 max-w-5xl">

        <div class="text-center mb-10">
            <span class="inline-block px-5 py-2 mb-3 text-sm font-bold text-[#f6c951] bg-[#f6c951]/10 border border-[#f6c951]/30 rounded-full">
                📚 مكتبتك
            </span>
            <h1 class="text-3xl md:text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-l from-[#fff3c4] via-[#f6c951] to-[#c79a2b]">
                مشترياتي
            </h1>
        </div>

        @if($orders->count() > 0)
            <div class="space-y-4">
                @foreach($orders as $order)
                    <div class="bg-[#101820] border border-[#f6c951]/20 rounded-2xl p-5">
                        <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-[#f6c951]/15 mb-3">
                            <div>
                                <div class="text-[#f6c951] font-mono font-bold text-sm">{{ $order->order_number }}</div>
                                <div class="text-xs text-gray-500">
                                    {{ $order->created_at->format('Y-m-d H:i') }}
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="px-3 py-1 rounded-full text-xs font-bold
                                    @if($order->status === 'paid') bg-emerald-500/15 text-emerald-400 border border-emerald-500/40
                                    @elseif($order->status === 'pending') bg-amber-500/15 text-amber-400 border border-amber-500/40
                                    @else bg-red-500/15 text-red-400 border border-red-500/40 @endif">
                                    {{ $order->status === 'paid' ? '✅ مدفوع' : ($order->status === 'pending' ? '⏳ معلّق' : $order->status) }}
                                </span>
                                <span class="font-black text-[#f6c951]">{{ number_format($order->total, 2) }} ج.م</span>
                            </div>
                        </div>

                        <div class="space-y-2">
                            @foreach($order->items as $item)
                                @php $content = $item->product?->productable; @endphp
                                <div class="flex items-center justify-between p-3 rounded-xl bg-[#0a0f1a] border border-[#f6c951]/10">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-lg bg-[#f6c951]/15 flex items-center justify-center text-[#f6c951] text-xs">
                                            <i class="fas fa-file-pdf"></i>
                                        </div>
                                        <div class="font-bold text-white text-sm">{{ $item->product_name }}</div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        @if($order->status === 'paid' && $content instanceof \App\Models\Document)
                                            <a href="{{ route('documents.download', $content) }}"
                                               class="px-4 py-2 rounded-full bg-emerald-500/15 hover:bg-emerald-500 text-emerald-400 hover:text-white text-xs font-bold border border-emerald-500/40 transition">
                                                <i class="fas fa-download ml-1"></i> تحميل
                                            </a>
                                        @elseif($order->status === 'pending')
                                            <a href="{{ route('orders.checkout', $order) }}"
                                               class="px-4 py-2 rounded-full bg-[#f6c951]/15 hover:bg-[#f6c951] text-[#f6c951] hover:text-[#062f47] text-xs font-bold border border-[#f6c951]/40 transition">
                                                إتمام الدفع
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            @if($orders->hasPages())
                <div class="mt-8 flex justify-center">{{ $orders->links() }}</div>
            @endif
        @else
            <div class="text-center py-20">
                <div class="text-7xl mb-4 text-[#f6c951]/20"><i class="fas fa-shopping-bag"></i></div>
                <h3 class="text-2xl font-bold text-[#f6c951] mb-2">لا توجد مشتريات بعد</h3>
                <p class="text-gray-400 mb-6">تصفّح المستندات المتاحة وابدأ أول عملية شراء لك</p>
                <a href="{{ route('documents.index') }}"
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-gradient-to-l from-[#f6c951] to-[#d4af37] text-[#062f47] font-extrabold">
                    <i class="fas fa-book"></i> تصفّح المستندات
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
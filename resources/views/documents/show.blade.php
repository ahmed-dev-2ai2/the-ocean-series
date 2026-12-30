{{-- resources/views/documents/show.blade.php --}}
@extends('layouts.app')

@section('title', $document->title . ' | THE OCEAN SERIES')

@section('content')
<div class="relative min-h-screen overflow-hidden bg-gradient-to-br from-[#0a1a2e] via-[#062f47] to-[#010407]">

    <div class="relative z-10 container mx-auto px-4 py-10 md:py-14 max-w-4xl">

        <div class="mb-6">
            <a href="{{ route('documents.index') }}" class="text-[#f6c951] text-sm hover:underline">
                ← العودة إلى قائمة المستندات
            </a>
        </div>

        @if(session('info'))
            <div class="mb-5 p-4 rounded-xl bg-[#f6c951]/10 border border-[#f6c951]/40 text-[#f6c951] text-sm font-bold">
                <i class="fas fa-info-circle ml-1"></i> {{ session('info') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-5 p-4 rounded-xl bg-red-500/10 border border-red-500/40 text-red-400 text-sm font-bold">
                <i class="fas fa-exclamation-triangle ml-1"></i> {{ session('error') }}
            </div>
        @endif

        <div class="bg-[#101820] border border-[#f6c951]/25 rounded-2xl overflow-hidden shadow-2xl">

            <div class="relative h-52 bg-gradient-to-br from-[#062f47] to-[#0a1a2e] flex items-center justify-center">
                <div class="absolute inset-0 bg-[#f6c951]/5"></div>
                <i class="fas fa-file-pdf text-8xl text-[#f6c951]/50"></i>

                <span class="absolute top-4 right-4 bg-[#0a0f1a]/80 text-gray-300 text-xs font-mono px-3 py-1.5 rounded-lg">
                    {{ strtoupper(pathinfo($document->file_path, PATHINFO_EXTENSION) ?: 'FILE') }}
                </span>
            </div>

            <div class="p-6 md:p-8">

                <h1 class="text-2xl md:text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-l from-[#fff3c4] via-[#f6c951] to-[#c79a2b]">
                    {{ $document->title }}
                </h1>

                <p class="text-gray-300 mt-4 text-base leading-relaxed">
                    {{ $document->description ?? 'لا يوجد وصف لهذا المستند.' }}
                </p>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-6">
                    <div class="bg-[#0a0f1a] border border-[#f6c951]/15 rounded-xl p-4 text-center">
                        <div class="text-[#f6c951] text-xs font-bold mb-1">النوع</div>
                        <div class="text-white font-bold text-sm">{{ strtoupper(pathinfo($document->file_path, PATHINFO_EXTENSION) ?: '-') }}</div>
                    </div>
                    <div class="bg-[#0a0f1a] border border-[#f6c951]/15 rounded-xl p-4 text-center">
                        <div class="text-[#f6c951] text-xs font-bold mb-1">الحجم</div>
                        <div class="text-white font-bold text-sm">{{ $document->file_size ? number_format($document->file_size / 1024, 1) . ' KB' : '-' }}</div>
                    </div>
                    <div class="bg-[#0a0f1a] border border-[#f6c951]/15 rounded-xl p-4 text-center">
                        <div class="text-[#f6c951] text-xs font-bold mb-1">تاريخ الرفع</div>
                        <div class="text-white font-bold text-sm">{{ $document->created_at->format('Y-m-d') }}</div>
                    </div>
                    <div class="bg-[#0a0f1a] border border-[#f6c951]/15 rounded-xl p-4 text-center">
                        <div class="text-[#f6c951] text-xs font-bold mb-1">السعر</div>
                        <div class="text-white font-bold text-sm">
                            @if($isPaid)
                                <span class="text-[#f6c951]">{{ number_format($product->price, 2) }} ج.م</span>
                            @else
                                <span class="text-emerald-400">مجاني</span>
                            @endif
                        </div>
                    </div>
                </div>

                @php
                    $owned = $isPaid && auth()->check() && auth()->user()->ownsProduct($product->id);
                @endphp

                <div class="mt-8 p-5 rounded-2xl bg-gradient-to-br from-[#0a0f1a] to-[#062f47]/60 border border-[#f6c951]/25">

                    @if(!$isPaid)
                        {{-- 🟢 مجاني --}}
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div>
                                <div class="text-emerald-400 text-xs mb-1">هذا المستند مجاني</div>
                                <div class="text-2xl font-black text-emerald-400">متاح للتحميل فوراً</div>
                            </div>
                            <a href="{{ route('documents.download', $document) }}"
                               class="inline-flex items-center justify-center gap-2 px-8 py-4 rounded-xl bg-gradient-to-r from-emerald-500 to-green-600 hover:from-green-600 hover:to-emerald-500 text-white font-extrabold text-base shadow-[0_0_25px_rgba(16,185,129,0.35)] transition-all hover:-translate-y-0.5">
                                <i class="fas fa-download"></i> تحميل المستند
                            </a>
                        </div>

                    @elseif($owned)
                        {{-- ✅ المستخدم يملك المنتج --}}
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div>
                                <div class="text-emerald-400 text-xs mb-1 flex items-center gap-1">
                                    <i class="fas fa-check-circle"></i> تم الشراء
                                </div>
                                <div class="text-2xl font-black text-emerald-400">المستند متاح لك</div>
                            </div>
                            <a href="{{ route('documents.download', $document) }}"
                               class="inline-flex items-center justify-center gap-2 px-8 py-4 rounded-xl bg-gradient-to-r from-emerald-500 to-green-600 hover:from-green-600 hover:to-emerald-500 text-white font-extrabold text-base shadow-[0_0_25px_rgba(16,185,129,0.35)] transition-all hover:-translate-y-0.5">
                                <i class="fas fa-download"></i> تحميل المستند
                            </a>
                        </div>

                    @else
                        {{-- 💰 مدفوع - غير مشترى --}}
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
                            <div>
                                <div class="text-gray-400 text-xs mb-1">سعر المستند</div>
                                <div class="text-3xl font-black text-transparent bg-clip-text bg-gradient-to-l from-[#fff3c4] via-[#f6c951] to-[#c79a2b]">
                                    {{ number_format($product->price, 2) }} <span class="text-lg">ج.م</span>
                                </div>
                            </div>
                            <div class="text-xs text-gray-500 max-w-xs">
                                🔒 هذا المستند مدفوع. أكمل الشراء للوصول إليه وتحميله.
                            </div>
                        </div>

                        @auth
                            <form action="{{ route('orders.initiate', $product) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="w-full py-4 rounded-xl bg-gradient-to-l from-[#f6e27a] via-[#e5c158] to-[#c79a2b] hover:from-[#fff3c4] hover:to-[#d4af37] text-[#062f47] font-black text-base shadow-[0_0_30px_rgba(246,201,81,0.45)] transition-all hover:-translate-y-0.5">
                                    <i class="fas fa-shopping-cart ml-1"></i>
                                    اشترِ الآن — {{ number_format($product->price, 2) }} ج.م
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}"
                               class="w-full inline-flex items-center justify-center gap-2 py-4 rounded-xl bg-gradient-to-l from-[#f6c951] to-[#d4af37] hover:from-[#d4af37] hover:to-[#f6c951] text-[#062f47] font-black text-base shadow-[0_0_25px_rgba(246,201,81,0.35)] transition-all">
                                <i class="fas fa-sign-in-alt"></i>
                                سجّل الدخول لإتمام الشراء
                            </a>
                        @endauth
                    @endif
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
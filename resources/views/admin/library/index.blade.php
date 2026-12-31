{{-- resources/views/library/index.blade.php --}}
@extends('layouts.app')

@section('title', 'مكتبتي | THE OCEAN SERIES')

@section('content')
<div class="relative min-h-screen overflow-hidden bg-gradient-to-br from-[#c5e0ff] via-[#d4eaff] to-[#e5f2ff]">

    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-20 -right-20 w-96 h-96 bg-[#7cb7ff]/10 rounded-full blur-3xl animate-float"></div>
        <div class="absolute -bottom-20 -left-20 w-80 h-80 bg-[#7cb7ff]/10 rounded-full blur-3xl animate-float"></div>
    </div>

    <div class="relative z-10 container mx-auto px-4 py-8 md:py-12 max-w-6xl">

        <div class="text-center mb-10 fade-up">
            <span class="inline-block px-5 py-2.5 mb-3 text-sm font-bold text-[#062f47] bg-white/80 backdrop-blur-sm border border-[#062f47]/15 rounded-full shadow-lg">
                📚 مكتبتك الخاصة
            </span>
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-[#062f47]">
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#062f47] to-[#2a6b9e]">مكتبتي</span>
            </h1>
            <p class="mt-2 text-[#1a3a5c]/70 text-sm md:text-base font-medium">
                كل المستندات والفيديوهات التي اشتريتها في مكان واحد
            </p>
        </div>

        @if($entitlements->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($entitlements as $ent)
                    @php
                        $product = $ent->product;
                        $item    = $product?->productable;
                        $type    = $product?->product_type; // document | video
                    @endphp

                    <div class="bg-white/70 backdrop-blur-md rounded-2xl shadow-light hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 overflow-hidden border border-white/50 fade-up">

                        {{-- غلاف --}}
                        <div class="relative aspect-video bg-gradient-to-br from-[#062f47] to-[#0a3d5c] flex flex-col items-center justify-center text-white">
                            @if($type === 'video')
                                <div class="text-6xl mb-2">🎥</div>
                                <span class="text-xs font-bold bg-amber-500/90 px-2.5 py-1 rounded-full">فيديو مدفوع</span>
                            @else
                                <div class="text-6xl mb-2">📄</div>
                                <span class="text-xs font-bold bg-sky-500/90 px-2.5 py-1 rounded-full">مستند مدفوع</span>
                            @endif
                        </div>

                        <div class="p-4">
                            <h3 class="text-lg font-bold text-[#062f47] line-clamp-1">
                                {{ $product?->name ?? 'محتوى محذوف' }}
                            </h3>
                            <p class="text-[#062f47]/60 text-sm line-clamp-2 mt-1">
                                {{ $item->description ?? $product?->description ?? '—' }}
                            </p>

                            @if($item)
                                @if($type === 'video')
                                    <div class="mt-4 flex gap-2">
                                        <a href="{{ route('videos.show', $item->id) }}"
                                           class="flex-1 inline-flex items-center justify-center gap-2 bg-gradient-to-r from-[#062f47] to-[#0a3d5c] hover:from-[#0a3d5c] hover:to-[#062f47] text-white font-bold px-4 py-2.5 rounded-xl transition-all duration-300 hover:-translate-y-0.5 shadow-md">
                                            ▶️ مشاهدة
                                        </a>
                                        <a href="{{ route('videos.download', $item->id) }}"
                                           class="inline-flex items-center justify-center bg-gradient-to-r from-[#f6c951] to-[#fbbf24] text-[#062f47] font-bold px-4 py-2.5 rounded-xl transition-all duration-300 hover:-translate-y-0.5 shadow-md"
                                           title="تحميل الفيديو">
                                            ⬇️
                                        </a>
                                    </div>
                                @else
                                    <div class="mt-4 flex gap-2">
                                        <a href="{{ route('documents.show', $item->id) }}"
                                           class="flex-1 inline-flex items-center justify-center gap-2 bg-gradient-to-r from-[#062f47] to-[#0a3d5c] hover:from-[#0a3d5c] hover:to-[#062f47] text-white font-bold px-4 py-2.5 rounded-xl transition-all duration-300 hover:-translate-y-0.5 shadow-md">
                                            📖 عرض
                                        </a>
                                        <a href="{{ route('documents.download', $item->id) }}"
                                           class="inline-flex items-center justify-center bg-gradient-to-r from-[#f6c951] to-[#fbbf24] text-[#062f47] font-bold px-4 py-2.5 rounded-xl transition-all duration-300 hover:-translate-y-0.5 shadow-md"
                                           title="تحميل المستند">
                                            ⬇️
                                        </a>
                                    </div>
                                @endif
                            @else
                                <div class="mt-4 p-3 rounded-xl bg-red-100 border border-red-300 text-red-700 text-xs font-bold text-center">
                                    ⚠️ المحتوى المرتبط بهذا المنتج غير متوفر حالياً
                                </div>
                            @endif

                            <div class="mt-3 text-[11px] text-[#062f47]/50 flex items-center justify-between">
                                <span>تاريخ الشراء: {{ $ent->created_at?->format('d/m/Y') }}</span>
                                <span class="font-bold text-emerald-600">✅ نشط</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-16 fade-up">
                <div class="text-7xl mb-4 text-[#062f47]/20">📚</div>
                <h3 class="text-2xl font-bold text-[#062f47] mb-2">مكتبتك فارغة حالياً</h3>
                <p class="text-[#062f47]/60 mb-6">لم تقم بشراء أي مستند أو فيديو بعد.</p>

                <div class="flex flex-wrap justify-center gap-3">
                    <a href="{{ route('documents.index') }}"
                       class="inline-flex items-center gap-2 bg-gradient-to-r from-[#f6c951] to-[#fbbf24] text-[#062f47] font-bold px-6 py-3 rounded-xl shadow-lg hover:-translate-y-1 transition-all">
                        📄 تصفح المستندات
                    </a>
                    <a href="{{ route('videos.index') }}"
                       class="inline-flex items-center gap-2 bg-[#062f47] hover:bg-[#0a3d5c] text-white font-bold px-6 py-3 rounded-xl shadow-lg hover:-translate-y-1 transition-all">
                        🎥 تصفح الفيديوهات
                    </a>
                </div>
            </div>
        @endif

    </div>
</div>

<style>
    .shadow-light { box-shadow: 0 2px 10px rgba(6, 47, 71, 0.08); }

    @keyframes float-anim {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(30px, -20px) scale(1.05); }
        66% { transform: translate(-20px, 15px) scale(0.95); }
    }
    .animate-float { animation: float-anim 10s ease-in-out infinite; }
</style>
@endsection
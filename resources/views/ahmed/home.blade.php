{{-- resources/views/ahmed/home.blade.php --}}

@extends('layouts.app')

@section('title', 'أحمد عبد النبي | خبير تقني ومطور')

@section('content')
<div class="relative min-h-screen overflow-hidden bg-gradient-to-br from-[#0a1a2e] via-[#062f47] to-[#010407] text-[#f6e7b0]">

    {{-- عناصر زخرفية --}}
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-20 -right-20 w-96 h-96 bg-[#f6c951]/15 rounded-full blur-3xl animate-float"></div>
        <div class="absolute -bottom-20 -left-20 w-80 h-80 bg-[#d4af37]/10 rounded-full blur-3xl animate-float animation-delay-2000"></div>
    </div>

    {{-- ============================================= --}}
    {{-- ✅ شريط التنقل الذهبي الجديد --}}
    {{-- ============================================= --}}
    <nav class="relative z-40 bg-[#101820]/85 backdrop-blur-xl border-b border-[#f6c951]/40 sticky top-0 shadow-[0_4px_30px_rgba(246,201,81,0.15)]">
        <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center gap-3">
            <a href="{{ route('ahmed.home') }}" class="flex items-center gap-2 group">
                <span class="text-2xl group-hover:rotate-12 transition-transform duration-300">🌊</span>
                <h1 class="text-xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-[#f6c951] via-[#fbbf24] to-[#d4af37]">أحمد</h1>
            </a>

            <div class="flex items-center gap-1 md:gap-2 text-xs md:text-sm">
                <a href="{{ route('ahmed.home') }}"
                   class="px-2 md:px-3 py-1.5 rounded-full text-[#f6c951] font-bold bg-[#f6c951]/10 border border-[#f6c951]/50 shadow-[0_0_15px_rgba(246,201,81,0.25)]">
                    الرئيسية
                </a>
                <a href="{{ route('ahmed.about') }}"
                   class="px-2 md:px-3 py-1.5 rounded-full text-[#e8c766] hover:text-[#fff3c4] hover:bg-[#f6c951]/10 transition-all duration-300">
                    من أنا
                </a>
                <a href="{{ route('ahmed.projects') }}"
                   class="px-2 md:px-3 py-1.5 rounded-full text-[#e8c766] hover:text-[#fff3c4] hover:bg-[#f6c951]/10 transition-all duration-300">
                    المشاريع
                </a>
                <a href="{{ route('ahmed.contact') }}"
                   class="px-2 md:px-3 py-1.5 rounded-full text-[#e8c766] hover:text-[#fff3c4] hover:bg-[#f6c951]/10 transition-all duration-300">
                    تواصل معي
                </a>
                <a href="/"
                   class="hidden sm:inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-gradient-to-r from-[#f6c951] via-[#fbbf24] to-[#d4af37] hover:from-[#d4af37] hover:via-[#f6c951] hover:to-[#fbbf24] text-[#062f47] font-extrabold shadow-md hover:shadow-[0_0_20px_rgba(246,201,81,0.55)] hover:-translate-y-0.5 transition-all duration-300">
                    ← المنصة
                </a>
            </div>
        </div>
    </nav>

    {{-- المحتوى --}}
    <section class="relative z-10 container mx-auto px-4 py-16 md:py-24">
        <div class="grid md:grid-cols-2 gap-12 items-center">

            {{-- النص --}}
            <div class="text-center md:text-right order-2 md:order-1">
                <span class="inline-block px-5 py-2 mb-5 text-sm font-bold text-[#f6c951] bg-[#f6c951]/10 border border-[#f6c951]/40 rounded-full shadow-[0_0_20px_rgba(246,201,81,0.15)]">
                    💼 خبير تقني | مطور | مسوّق رقمي
                </span>

                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold leading-tight">
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#f6c951] via-[#fbbf24] to-[#d4af37] drop-shadow-[0_0_25px_rgba(246,201,81,0.25)]">
                        أهلاً ومرحباً بكم
                    </span>
                    <span class="block mt-2 text-4xl">👋</span>
                </h1>

                <p class="mt-6 text-lg md:text-xl text-[#e5d3a1] leading-relaxed">
                    سعيد بزيارتكم لمساحتي الرقمية، حيث أدمج بين البرمجة والتسويق لأصنع تجارب رقمية متكاملة.
                </p>

                {{-- الشعار الشخصي --}}
                <div class="mt-6 p-4 bg-gradient-to-l from-[#f6c951]/15 to-transparent rounded-2xl border-r-4 border-[#f6c951] text-right shadow-[0_0_25px_rgba(246,201,81,0.1)]">
                    <p class="text-xl md:text-2xl font-bold text-[#f6c951] drop-shadow-[0_0_10px_rgba(246,201,81,0.4)]">
                        "من جدّ وجد، ومن زرع حسن" 🌾
                    </p>
                    <p class="text-xs text-[#c9b273] mt-1">— شعارى الشخصي</p>
                </div>

                {{-- الرؤية --}}
                <blockquote class="mt-6 p-5 bg-[#f6c951]/5 backdrop-blur-sm rounded-lg border border-[#f6c951]/15">
                    <p class="text-base md:text-lg italic text-[#f6e7b0] leading-relaxed">
                        "خبير تقني أدمج بين البرمجة والتسويق الرقمي، أبني تجارب رقمية متكاملة، هدفي الاحتراف والتطوير والتأثير الفعّال."
                    </p>
                </blockquote>

                {{-- الأزرار الذهبية --}}
                <div class="mt-8 flex flex-wrap gap-4 justify-center md:justify-start">
                    <a href="{{ route('ahmed.projects') }}"
                       class="inline-flex items-center gap-2 px-7 py-3 bg-gradient-to-r from-[#f6c951] via-[#fbbf24] to-[#d4af37] hover:from-[#d4af37] hover:via-[#f6c951] hover:to-[#fbbf24] text-[#062f47] font-extrabold rounded-full shadow-[0_8px_25px_rgba(246,201,81,0.35)] hover:shadow-[0_12px_35px_rgba(246,201,81,0.55)] hover:-translate-y-1 transition-all duration-300">
                        🚀 شوف مشاريعي
                    </a>
                    <a href="{{ route('ahmed.contact') }}"
                       class="inline-flex items-center gap-2 px-7 py-3 bg-transparent text-[#f6c951] font-extrabold rounded-full border-2 border-[#f6c951] hover:bg-gradient-to-r hover:from-[#f6c951] hover:to-[#fbbf24] hover:text-[#062f47] shadow-[0_0_15px_rgba(246,201,81,0.15)] hover:shadow-[0_0_30px_rgba(246,201,81,0.45)] hover:-translate-y-1 transition-all duration-300">
                        💬 تواصل معي
                    </a>
                </div>
            </div>

            {{-- الصورة --}}
            <div class="order-1 md:order-2 flex justify-center">
                <div class="relative w-full max-w-sm">
                    <div class="absolute inset-0 bg-gradient-to-tr from-[#f6c951] to-[#d4af37] rounded-3xl blur-2xl opacity-35 animate-pulse"></div>
                    <img
                        src="{{ asset('assets/images/team/ahmed-abdelnaby.jpg') }}"
                        alt="أحمد عبد النبي"
                        class="relative rounded-3xl shadow-2xl w-full object-cover aspect-square border-4 border-[#f6c951]/50"
                        loading="lazy"
                    >
                    {{-- بطاقة عائمة --}}
                    <div class="absolute -bottom-4 -left-4 bg-[#101820] border-2 border-[#f6c951]/50 rounded-xl shadow-[0_0_25px_rgba(246,201,81,0.25)] p-4 flex items-center gap-3">
                        <span class="text-3xl">⭐</span>
                        <div>
                            <p class="font-extrabold text-[#f6c951] text-sm">خبير تقني</p>
                            <p class="text-xs text-[#c9b273]">+8 سنوات خبرة</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- الإحصائيات الذهبية الموحدة --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-16 max-w-4xl mx-auto">
            <div class="bg-[#f6c951]/5 backdrop-blur-md p-5 rounded-2xl border border-[#f6c951]/30 text-center hover:border-[#f6c951] hover:shadow-[0_0_25px_rgba(246,201,81,0.25)] hover:-translate-y-1 transition-all duration-300">
                <div class="text-3xl font-extrabold text-[#f6c951]">+20</div>
                <div class="text-sm text-[#e5d3a1] mt-1">مشروع منجز</div>
            </div>
            <div class="bg-[#f6c951]/5 backdrop-blur-md p-5 rounded-2xl border border-[#f6c951]/30 text-center hover:border-[#f6c951] hover:shadow-[0_0_25px_rgba(246,201,81,0.25)] hover:-translate-y-1 transition-all duration-300">
                <div class="text-3xl font-extrabold text-[#f6c951]">+8</div>
                <div class="text-sm text-[#e5d3a1] mt-1">سنوات خبرة</div>
            </div>
            <div class="bg-[#f6c951]/5 backdrop-blur-md p-5 rounded-2xl border border-[#f6c951]/30 text-center hover:border-[#f6c951] hover:shadow-[0_0_25px_rgba(246,201,81,0.25)] hover:-translate-y-1 transition-all duration-300">
                <div class="text-3xl font-extrabold text-[#f6c951]">+50</div>
                <div class="text-sm text-[#e5d3a1] mt-1">عميل سعيد</div>
            </div>
            <div class="bg-[#f6c951]/5 backdrop-blur-md p-5 rounded-2xl border border-[#f6c951]/30 text-center hover:border-[#f6c951] hover:shadow-[0_0_25px_rgba(246,201,81,0.25)] hover:-translate-y-1 transition-all duration-300">
                <div class="text-3xl font-extrabold text-[#f6c951]">+100</div>
                <div class="text-sm text-[#e5d3a1] mt-1">استشارة تقنية</div>
            </div>
        </div>
    </section>

    {{-- زر العودة للمنصة (نصي ذهبي) --}}
    <div class="relative z-10 text-center pb-10">
        <a href="/"
           class="inline-flex items-center gap-2 text-[#f6c951]/80 hover:text-[#f6c951] hover:drop-shadow-[0_0_10px_rgba(246,201,81,0.5)] transition text-sm font-bold">
            ← العودة إلى منصة The Ocean Series
        </a>
    </div>
</div>

<style>
    @keyframes float-anim {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(30px, -20px) scale(1.05); }
        66% { transform: translate(-20px, 15px) scale(0.95); }
    }
    .animate-float { animation: float-anim 10s ease-in-out infinite; }
    .animation-delay-2000 { animation-delay: 2s; }
</style>
@endsection
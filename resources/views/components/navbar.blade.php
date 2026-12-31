{{-- resources/views/components/navbar.blade.php --}}
<nav
    x-data="{ mobileMenuOpen: false }"
    role="navigation"
    aria-label="القائمة الرئيسية"
    class="fixed left-0 w-full z-50 bg-[#101820] shadow-lg border-b border-[#f6c951]/10"
    style="top: 48px;"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 h-14 md:h-16 flex items-center justify-between" dir="rtl">

        {{-- الشعار --}}
        <a href="/" class="flex items-center focus:outline-none rounded-lg p-1" aria-label="الرئيسية">
            <img src="{{ asset('assets/images/logo/logo.png') }}" class="w-14 sm:w-18 md:w-22 hover:scale-105 transition-transform duration-300" alt="شعار THE OCEAN SERIES" loading="lazy">
        </a>

        {{-- القائمة الرئيسية (كمبيوتر) --}}
        <ul class="hidden lg:flex gap-3 xl:gap-5 text-white font-bold text-sm xl:text-base items-center">
            <li>
                <a href="/" class="hover:text-[#f6c951] transition-colors duration-300 relative group px-2 py-1 {{ request()->is('/') ? 'text-[#f6c951]' : '' }}">
                    الصفحة الرئيسية
                    <span class="absolute bottom-0 right-0 w-0 h-0.5 bg-[#f6c951] transition-all duration-300 group-hover:w-full"></span>
                </a>
            </li>
            <li>
                <a href="/#about" class="hover:text-[#f6c951] transition-colors duration-300 relative group px-2 py-1">
                    نبذة عني
                    <span class="absolute bottom-0 right-0 w-0 h-0.5 bg-[#f6c951] transition-all duration-300 group-hover:w-full"></span>
                </a>
            </li>

            {{-- ✅ لوحة التحكم: للأدمن فقط --}}
            @auth
                @if(Auth::user()->is_admin)
                    <li>
                        <a href="{{ route('admin.dashboard') }}"
                           class="transition-colors duration-300 relative group px-2 py-1 {{ request()->routeIs('admin.*') ? 'text-[#f6c951]' : 'hover:text-[#f6c951]' }}">
                            لوحة التحكم
                            <span class="absolute bottom-0 right-0 w-0 h-0.5 bg-[#f6c951] transition-all duration-300 group-hover:w-full"></span>
                        </a>
                    </li>
                @endif
            @endauth

            {{-- ✅ المستندات: للجميع (طلاب وزوار وأدمن) --}}
            <li>
                <a href="{{ route('documents.index') }}"
                   class="transition-colors duration-300 relative group px-2 py-1 {{ request()->routeIs('documents.*') ? 'text-[#f6c951]' : 'hover:text-[#f6c951]' }}">
                    المستندات
                    <span class="absolute bottom-0 right-0 w-0 h-0.5 bg-[#f6c951] transition-all duration-300 group-hover:w-full"></span>
                </a>
            </li>

            {{-- ⭐ مكتبتي: للمستخدمين المسجلين فقط --}}
            @auth
                <li>
                    <a href="{{ route('library.index') }}"
                       class="transition-colors duration-300 relative group px-2 py-1 {{ request()->routeIs('library.*') ? 'text-[#f6c951]' : 'hover:text-[#f6c951]' }}">
                        📚 مكتبتي
                        <span class="absolute bottom-0 right-0 w-0 h-0.5 bg-[#f6c951] transition-all duration-300 group-hover:w-full"></span>
                    </a>
                </li>
            @endauth

            <li>
                <a href="/#follow" class="hover:text-[#f6c951] transition-colors duration-300 relative group px-2 py-1">
                    تابع معي
                    <span class="absolute bottom-0 right-0 w-0 h-0.5 bg-[#f6c951] transition-all duration-300 group-hover:w-full"></span>
                </a>
            </li>

            {{-- زر الفيديوهات --}}
            <li>
                <a href="{{ route('videos.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gradient-to-r from-amber-400 via-yellow-500 to-amber-500 hover:from-yellow-500 hover:to-yellow-600 text-[#062f47] font-extrabold rounded-full shadow-[0_4px_15px_rgba(245,158,11,0.35)] hover:shadow-[0_6px_22px_rgba(245,158,11,0.55)] transition-all duration-300 hover:-translate-y-0.5 border border-white/40 text-xs xl:text-sm">
                    <i class="fas fa-video text-xs"></i>
                    الفيديوهات
                </a>
            </li>

            {{-- زر احجز حصة تجريبية --}}
            <li>
                <a href="https://wa.me/2011111168104" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-gradient-to-l from-[#f6e27a] via-[#e5c158] to-[#c79a2b] hover:from-[#fff3c4] hover:via-[#f6c951] hover:to-[#d4af37] text-[#0a0a0a] font-extrabold rounded-full shadow-[0_0_22px_rgba(212,175,55,0.5)] hover:shadow-[0_0_35px_rgba(246,201,81,0.8)] transition-all duration-300 hover:-translate-y-0.5 border border-white/50 text-xs xl:text-sm">
                    <i class="fas fa-calendar-check text-xs"></i>
                    <span>احجز حصة تجريبية</span>
                </a>
            </li>

            {{-- زر الانضمام / حساب المستخدم --}}
            <li>
                @auth
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.away="open = false"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white font-bold rounded-full transition-all duration-300 border border-[#f6c951]/40 text-xs xl:text-sm">
                            <i class="fas fa-user-circle text-[#f6c951]"></i>
                            <span>{{ Auth::user()->name }}</span>
                            <i class="fas fa-chevron-down text-[10px]"></i>
                        </button>

                        <div x-show="open" x-transition x-cloak
                             class="absolute left-0 mt-2 w-48 bg-[#101820] rounded-xl shadow-2xl border border-[#f6c951]/30 overflow-hidden z-50">
                            {{-- ⭐ مكتبتي في القائمة المنسدلة --}}
                            <a href="{{ route('library.index') }}" class="flex items-center gap-2 px-4 py-3 text-white hover:bg-[#f6c951]/10 transition text-sm border-b border-[#f6c951]/10">
                                <i class="fas fa-book-open text-[#f6c951]"></i>
                                📚 مكتبتي
                            </a>

                            @if(Auth::user()->is_admin)
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-4 py-3 text-white hover:bg-[#f6c951]/10 transition text-sm border-b border-[#f6c951]/10">
                                    <i class="fas fa-tachometer-alt text-[#f6c951]"></i>
                                    لوحة التحكم
                                </a>
                            @endif

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2 px-4 py-3 text-red-400 hover:bg-red-500/10 transition text-sm">
                                    <i class="fas fa-sign-out-alt"></i>
                                    تسجيل الخروج
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                       class="group relative inline-flex items-center gap-1.5 px-4 py-1.5 bg-gradient-to-r from-[#f6c951] to-[#f59e0b] hover:from-[#f59e0b] hover:to-[#f6c951] text-[#062f47] font-extrabold rounded-full shadow-[0_4px_15px_rgba(245,158,11,0.4)] hover:shadow-[0_6px_22px_rgba(245,158,11,0.6)] transition-all duration-300 hover:-translate-y-0.5 text-xs xl:text-sm border border-white/40">
                        <i class="fas fa-user-plus group-hover:scale-110 transition-transform duration-300"></i>
                        <span>الانضمام</span>
                        <span class="absolute -top-1 -right-1 flex h-2.5 w-2.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-red-500 border-2 border-white"></span>
                        </span>
                    </a>
                @endauth
            </li>
        </ul>

        {{-- زر الهامبرغر (موبايل) --}}
        <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden p-2 rounded-lg hover:bg-[#f6c951]/10 transition-colors duration-300" aria-label="فتح القائمة">
            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- القائمة المنسدلة (موبايل) --}}
    <div id="mobile-menu" x-show="mobileMenuOpen" x-transition x-cloak class="lg:hidden bg-[#101820] border-t border-[#f6c951]/20">
        <ul class="flex flex-col items-end px-6 py-4 space-y-3 text-white font-bold text-base">
            <li class="w-full"><a href="/" class="block text-right hover:text-[#f6c951] hover:bg-[#f6c951]/10 px-4 py-2 rounded-lg" @click="mobileMenuOpen = false">الصفحة الرئيسية</a></li>
            <li class="w-full"><a href="/#about" class="block text-right hover:text-[#f6c951] hover:bg-[#f6c951]/10 px-4 py-2 rounded-lg" @click="mobileMenuOpen = false">نبذة عني</a></li>

            {{-- لوحة التحكم (للأدمن فقط) --}}
            @auth
                @if(Auth::user()->is_admin)
                    <li class="w-full">
                        <a href="{{ route('admin.dashboard') }}" class="block text-right hover:text-[#f6c951] hover:bg-[#f6c951]/10 px-4 py-2 rounded-lg" @click="mobileMenuOpen = false">لوحة التحكم</a>
                    </li>
                @endif
            @endauth

            {{-- المستندات (للجميع) --}}
            <li class="w-full">
                <a href="{{ route('documents.index') }}" class="block text-right hover:text-[#f6c951] hover:bg-[#f6c951]/10 px-4 py-2 rounded-lg" @click="mobileMenuOpen = false">المستندات</a>
            </li>

            {{-- ⭐ مكتبتي (للمسجلين فقط) --}}
            @auth
                <li class="w-full">
                    <a href="{{ route('library.index') }}" class="block text-right hover:text-[#f6c951] hover:bg-[#f6c951]/10 px-4 py-2 rounded-lg" @click="mobileMenuOpen = false">📚 مكتبتي</a>
                </li>
            @endauth

            <li class="w-full"><a href="/#follow" class="block text-right hover:text-[#f6c951] hover:bg-[#f6c951]/10 px-4 py-2 rounded-lg" @click="mobileMenuOpen = false">تابع معي</a></li>

            <li class="w-full pt-2 border-t border-[#f6c951]/20">
                <a href="{{ route('videos.index') }}" class="block text-center bg-gradient-to-r from-amber-400 to-yellow-500 text-[#062f47] font-extrabold px-4 py-3 rounded-full" @click="mobileMenuOpen = false">
                    🎥 مكتبة الفيديوهات التعليمية
                </a>
            </li>

            <li class="w-full">
                <a href="https://wa.me/2011111168104" target="_blank" rel="noopener noreferrer"
                   class="block text-center bg-gradient-to-l from-[#f6e27a] via-[#e5c158] to-[#c79a2b] text-[#0a0a0a] font-extrabold px-4 py-3 rounded-full shadow-[0_0_25px_rgba(212,175,55,0.45)]"
                   @click="mobileMenuOpen = false">
                    📅 احجز حصة تجريبية
                </a>
            </li>

            <li class="w-full pt-2 border-t border-[#f6c951]/20">
                @auth
                    <div class="space-y-2">
                        <div class="flex items-center gap-2 px-4 py-2 bg-white/5 rounded-lg">
                            <i class="fas fa-user-circle text-[#f6c951]"></i>
                            <span class="text-sm">{{ Auth::user()->name }}</span>
                        </div>
                        <a href="{{ route('library.index') }}" class="block text-center bg-[#f6c951]/20 text-[#f6c951] font-bold px-4 py-2 rounded-lg" @click="mobileMenuOpen = false">
                            📚 مكتبتي
                        </a>
                        @if(Auth::user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="block text-center bg-[#f6c951]/20 text-[#f6c951] font-bold px-4 py-2 rounded-lg" @click="mobileMenuOpen = false">
                                ⚙️ لوحة التحكم
                            </a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-center bg-red-500/20 text-red-400 font-bold px-4 py-2 rounded-lg">
                                🚪 تسجيل الخروج
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                       class="block text-center bg-gradient-to-r from-[#f6c951] to-[#f59e0b] text-[#062f47] font-extrabold px-4 py-3 rounded-full"
                       @click="mobileMenuOpen = false">
                        ✨ الانضمام إلى عائلة المنصة
                    </a>
                @endauth
            </li>
        </ul>
    </div>
</nav>

<style>
    [x-cloak] { display: none !important; }
</style>
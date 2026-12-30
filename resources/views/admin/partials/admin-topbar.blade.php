{{-- resources/views/admin/partials/admin-topbar.blade.php --}}
@php
    $active = $active ?? null;
@endphp

<header class="sticky top-0 z-50 bg-[#050a12]/90 backdrop-blur-xl border-b border-[#f6c951]/20 shadow-[0_4px_25px_rgba(0,0,0,0.45)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

        <div class="flex items-center justify-between gap-3 py-3">

            {{-- الشعار --}}
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 shrink-0 group">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#fff3c4] via-[#f6c951] to-[#c79a2b] flex items-center justify-center text-[#062f47] font-black text-sm shadow-[0_0_18px_rgba(246,201,81,0.35)]">
                    🌊
                </span>
                <div class="leading-tight">
                    <div class="text-sm sm:text-base font-black text-transparent bg-clip-text bg-gradient-to-l from-[#fff3c4] via-[#f6c951] to-[#c79a2b]">
                        THE OCEAN SERIES
                    </div>
                    <div class="text-[10px] sm:text-xs text-[#e8cd66]/80 font-bold tracking-wider">
                        ADMIN COMMAND CENTER
                    </div>
                </div>
            </a>

            {{-- روابط سطح المكتب --}}
            <nav class="hidden lg:flex items-center gap-1.5 text-sm font-bold">
                <a href="{{ route('admin.dashboard') }}"
                   class="px-3.5 py-2 rounded-full transition-all {{ $active === 'dashboard' || request()->routeIs('admin.dashboard') ? 'bg-[#f6c951]/15 text-[#f6c951] border border-[#f6c951]/50 shadow-[0_0_15px_rgba(246,201,81,0.2)]' : 'text-gray-300 hover:text-[#f6c951] hover:bg-[#f6c951]/10' }}">
                    <i class="fas fa-gauge-high ml-1 text-xs"></i> لوحة التحكم
                </a>

                <a href="{{ route('admin.users') }}"
                   class="px-3.5 py-2 rounded-full transition-all {{ $active === 'users' || request()->routeIs('admin.users') ? 'bg-[#f6c951]/15 text-[#f6c951] border border-[#f6c951]/50 shadow-[0_0_15px_rgba(246,201,81,0.2)]' : 'text-gray-300 hover:text-[#f6c951] hover:bg-[#f6c951]/10' }}">
                    <i class="fas fa-users ml-1 text-xs"></i> المستخدمون
                </a>

                {{-- 📄 المستندات --}}
                <a href="{{ route('admin.documents.index') }}"
                   class="px-3.5 py-2 rounded-full transition-all {{ $active === 'documents' || request()->routeIs('admin.documents.*') ? 'bg-[#f6c951]/15 text-[#f6c951] border border-[#f6c951]/50 shadow-[0_0_15px_rgba(246,201,81,0.2)]' : 'text-gray-300 hover:text-[#f6c951] hover:bg-[#f6c951]/10' }}">
                    <i class="fas fa-file-pdf ml-1 text-xs"></i> المستندات
                </a>

                {{-- 💰 الطلبات (المرحلة C) --}}
                <a href="{{ route('admin.orders.index') }}"
                   class="px-3.5 py-2 rounded-full transition-all {{ $active === 'orders' || request()->routeIs('admin.orders.*') ? 'bg-[#f6c951]/15 text-[#f6c951] border border-[#f6c951]/50 shadow-[0_0_15px_rgba(246,201,81,0.2)]' : 'text-gray-300 hover:text-[#f6c951] hover:bg-[#f6c951]/10' }}">
                    <i class="fas fa-receipt ml-1 text-xs"></i> الطلبات
                </a>

                <a href="{{ route('videos.index') }}"
                   class="px-3.5 py-2 rounded-full transition-all {{ $active === 'videos' || request()->routeIs('videos.*') ? 'bg-[#f6c951]/15 text-[#f6c951] border border-[#f6c951]/50' : 'text-gray-300 hover:text-[#f6c951] hover:bg-[#f6c951]/10' }}">
                    <i class="fas fa-video ml-1 text-xs"></i> الفيديوهات
                </a>

                <span class="mx-1 w-px h-5 bg-[#f6c951]/20"></span>

                <a href="{{ url('/') }}" target="_blank"
                   class="px-3.5 py-2 rounded-full text-gray-300 hover:text-[#f6c951] hover:bg-[#f6c951]/10 transition-all">
                    <i class="fas fa-arrow-up-right-from-square ml-1 text-xs"></i> المنصة
                </a>

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                            class="px-3.5 py-2 rounded-full bg-red-500/10 border border-red-500/30 hover:bg-red-500/20 text-red-400 hover:text-red-300 transition-all">
                        <i class="fas fa-right-from-bracket ml-1 text-xs"></i> خروج
                    </button>
                </form>
            </nav>

            {{-- زر قائمة الموبايل --}}
            <button type="button"
                    id="admin-mobile-toggle"
                    class="lg:hidden w-10 h-10 rounded-xl bg-[#101820] border border-[#f6c951]/30 text-[#f6c951] flex items-center justify-center">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        {{-- قائمة الموبايل --}}
        <div id="admin-mobile-menu" class="hidden lg:hidden pb-4 pt-1 border-t border-[#f6c951]/10">
            <div class="flex flex-wrap gap-2 pt-3 text-xs font-bold">
                <a href="{{ route('admin.dashboard') }}"
                   class="px-3 py-2 rounded-full {{ request()->routeIs('admin.dashboard') ? 'bg-[#f6c951]/20 text-[#f6c951]' : 'bg-white/5 text-gray-300' }}">
                    لوحة التحكم
                </a>
                <a href="{{ route('admin.users') }}"
                   class="px-3 py-2 rounded-full {{ request()->routeIs('admin.users') ? 'bg-[#f6c951]/20 text-[#f6c951]' : 'bg-white/5 text-gray-300' }}">
                    المستخدمون
                </a>

                {{-- 📄 المستندات --}}
                <a href="{{ route('admin.documents.index') }}"
                   class="px-3 py-2 rounded-full {{ request()->routeIs('admin.documents.*') ? 'bg-[#f6c951]/20 text-[#f6c951]' : 'bg-white/5 text-gray-300' }}">
                    المستندات
                </a>

                {{-- 💰 الطلبات (المرحلة C) --}}
                <a href="{{ route('admin.orders.index') }}"
                   class="px-3 py-2 rounded-full {{ request()->routeIs('admin.orders.*') ? 'bg-[#f6c951]/20 text-[#f6c951]' : 'bg-white/5 text-gray-300' }}">
                    الطلبات
                </a>

                <a href="{{ route('videos.index') }}"
                   class="px-3 py-2 rounded-full {{ request()->routeIs('videos.*') ? 'bg-[#f6c951]/20 text-[#f6c951]' : 'bg-white/5 text-gray-300' }}">
                    الفيديوهات
                </a>
                <a href="{{ url('/') }}" target="_blank"
                   class="px-3 py-2 rounded-full bg-white/5 text-gray-300">
                    المنصة ↗
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                            class="px-3 py-2 rounded-full bg-red-500/15 text-red-400 border border-red-500/30">
                        خروج
                    </button>
                </form>
            </div>
        </div>

    </div>
</header>

<script>
    (function () {
        const btn = document.getElementById('admin-mobile-toggle');
        const menu = document.getElementById('admin-mobile-menu');
        if (btn && menu) {
            btn.addEventListener('click', function () {
                menu.classList.toggle('hidden');
            });
        }
    })();
</script>
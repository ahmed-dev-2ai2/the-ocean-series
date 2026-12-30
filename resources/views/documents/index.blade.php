{{-- resources/views/documents/index.blade.php --}}
@extends('layouts.app')

@section('title', 'المستندات والمذكرات | THE OCEAN SERIES')

@section('content')
<div class="relative min-h-screen overflow-hidden bg-gradient-to-br from-[#0a1a2e] via-[#062f47] to-[#010407]">

    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-20 -right-20 w-96 h-96 bg-[#f6c951]/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-20 -left-20 w-80 h-80 bg-[#c79a2b]/10 rounded-full blur-3xl"></div>
    </div>

    <div class="relative z-10 container mx-auto px-4 py-10 md:py-14">

        <div class="text-center mb-10">
            <span class="inline-block px-5 py-2 mb-3 text-sm font-bold text-[#f6c951] bg-[#f6c951]/10 border border-[#f6c951]/30 rounded-full">
                📚 المكتبة التعليمية
            </span>
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-l from-[#fff3c4] via-[#f6c951] to-[#c79a2b]">
                المستندات والمذكرات
            </h1>
            <p class="mt-3 text-gray-400 text-sm md:text-base max-w-2xl mx-auto">
                استعرض المذكرات والكتب التعليمية المتاحة. المستندات المجانية متاحة للتحميل، والمدفوعة يمكن شراؤها.
            </p>
        </div>

        @if(session('info'))
            <div class="mb-6 p-4 rounded-xl bg-[#f6c951]/10 border border-[#f6c951]/40 text-[#f6c951] text-sm font-bold">
                <i class="fas fa-info-circle ml-1"></i> {{ session('info') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/40 text-red-400 text-sm font-bold">
                <i class="fas fa-exclamation-triangle ml-1"></i> {{ session('error') }}
            </div>
        @endif

        @if($documents->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                @foreach($documents as $doc)
                    @php
                        $product = $doc->product;
                        $isPaid  = $product && $product->price > 0;
                        $owned   = $isPaid && auth()->check() && auth()->user()->ownsProduct($product->id);
                    @endphp

                    <div class="group bg-[#101820] border border-[#f6c951]/20 hover:border-[#f6c951]/60 rounded-2xl overflow-hidden shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">

                        <div class="relative h-40 bg-gradient-to-br from-[#062f47] to-[#0a1a2e] flex items-center justify-center overflow-hidden">
                            <div class="absolute inset-0 bg-[#f6c951]/5"></div>
                            <i class="fas fa-file-pdf text-7xl text-[#f6c951]/40 group-hover:scale-110 transition-transform duration-300"></i>

                            @if($owned)
                                <span class="absolute top-3 left-3 bg-emerald-500 text-white text-xs font-extrabold px-3 py-1 rounded-full shadow-lg">
                                    ✅ تم الشراء
                                </span>
                            @elseif($isPaid)
                                <span class="absolute top-3 left-3 bg-[#f6c951] text-[#062f47] text-xs font-extrabold px-3 py-1 rounded-full shadow-lg">
                                    💰 {{ number_format($product->price, 2) }} ج.م
                                </span>
                            @else
                                <span class="absolute top-3 left-3 bg-emerald-500 text-white text-xs font-extrabold px-3 py-1 rounded-full shadow-lg">
                                    ✅ مجاني
                                </span>
                            @endif

                            <span class="absolute top-3 right-3 bg-[#0a0f1a]/80 text-gray-300 text-[10px] font-mono px-2 py-1 rounded">
                                {{ strtoupper(pathinfo($doc->file_path, PATHINFO_EXTENSION) ?: 'FILE') }}
                            </span>
                        </div>

                        <div class="p-5">
                            <h3 class="text-lg font-bold text-white group-hover:text-[#f6c951] transition line-clamp-1">
                                {{ $doc->title }}
                            </h3>
                            <p class="text-gray-400 text-sm mt-2 line-clamp-2 min-h-[2.5rem]">
                                {{ $doc->description ?? 'لا يوجد وصف' }}
                            </p>

                            <div class="flex items-center justify-between mt-4 text-xs text-gray-500">
                                <span class="inline-flex items-center gap-1">
                                    <i class="fas fa-hdd"></i>
                                    {{ $doc->file_size ? number_format($doc->file_size / 1024, 1) . ' KB' : '-' }}
                                </span>
                                <span class="inline-flex items-center gap-1">
                                    <i class="fas fa-calendar"></i>
                                    {{ $doc->created_at->format('Y-m-d') }}
                                </span>
                            </div>

                            <div class="mt-4">
                                @if($owned)
                                    <a href="{{ route('documents.download', $doc) }}"
                                       class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-emerald-500 to-green-600 hover:from-green-600 hover:to-emerald-500 text-white font-bold px-4 py-2.5 rounded-xl transition-all shadow-md">
                                        <i class="fas fa-download"></i> تحميل المستند
                                    </a>
                                @elseif($isPaid)
                                    <a href="{{ route('documents.show', $doc) }}"
                                       class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-l from-[#f6c951] via-[#fbbf24] to-[#d4af37] hover:from-[#d4af37] hover:to-[#f6c951] text-[#062f47] font-extrabold px-4 py-2.5 rounded-xl transition-all shadow-md hover:shadow-[0_0_25px_rgba(246,201,81,0.4)]">
                                        <i class="fas fa-shopping-cart"></i>
                                        اشترِ الآن — {{ number_format($product->price, 2) }} ج.م
                                    </a>
                                @else
                                    <a href="{{ route('documents.download', $doc) }}"
                                       class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-emerald-500 to-green-600 hover:from-green-600 hover:to-emerald-500 text-white font-bold px-4 py-2.5 rounded-xl transition-all shadow-md">
                                        <i class="fas fa-download"></i> تحميل مجاني
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($documents->hasPages())
                <div class="mt-10 flex justify-center">{{ $documents->links() }}</div>
            @endif
        @else
            <div class="text-center py-20">
                <div class="text-7xl mb-4 text-[#f6c951]/20"><i class="fas fa-file-pdf"></i></div>
                <h3 class="text-2xl font-bold text-[#f6c951] mb-2">لا توجد مستندات متاحة حالياً</h3>
                <p class="text-gray-400">سيتم رفع المذكرات والكتب قريباً بإذن الله</p>
            </div>
        @endif

    </div>
</div>
@endsection
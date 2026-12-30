{{-- resources/views/admin/documents/index.blade.php --}}
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>إدارة المستندات | لوحة تحكم سلسلة المحيط</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>body { font-family: 'Cairo', sans-serif; }</style>
</head>
<body class="bg-gradient-to-br from-[#0a1a2e] via-[#062f47] to-[#010407] min-h-screen text-white antialiased">

    @include('admin.partials.admin-topbar', ['active' => 'documents'])

    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-8">

        @if(session('success'))
            <div class="mb-5 p-4 rounded-xl bg-green-500/10 border border-green-500/40 text-green-400 flex items-center justify-between gap-3">
                <span class="font-bold text-sm">{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-green-400 hover:text-white"><i class="fas fa-times"></i></button>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-5 p-4 rounded-xl bg-red-500/10 border border-red-500/40 text-red-400 flex items-center justify-between gap-3">
                <span class="font-bold text-sm">{{ session('error') }}</span>
                <button onclick="this.parentElement.remove()" class="text-red-400 hover:text-white"><i class="fas fa-times"></i></button>
            </div>
        @endif

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl md:text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-l from-[#f6c951] via-[#fbbf24] to-[#d4af37] flex items-center gap-2">
                    <i class="fas fa-file-pdf text-[#f6c951]"></i>
                    إدارة المستندات
                </h1>
                <p class="text-gray-400 text-sm mt-1">رفع المذكرات والكتب التعليمية بشكل آمن</p>
            </div>
            <a href="{{ route('admin.documents.create') }}"
               class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-gradient-to-l from-[#f6c951] via-[#fbbf24] to-[#d4af37] hover:from-[#d4af37] hover:to-[#f6c951] text-[#062f47] font-extrabold text-sm shadow-[0_0_20px_rgba(246,201,81,0.35)] transition-all hover:-translate-y-0.5">
                <i class="fas fa-plus"></i> رفع مستند جديد
            </a>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-7">
            <div class="bg-[#101820] border border-[#f6c951]/20 rounded-2xl p-5">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-gray-400 text-xs font-semibold">إجمالي المستندات</span>
                    <i class="fas fa-file text-[#f6c951]"></i>
                </div>
                <div class="text-3xl font-black text-white">{{ $stats['total'] }}</div>
            </div>
            <div class="bg-[#101820] border border-[#f6c951]/20 rounded-2xl p-5">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-gray-400 text-xs font-semibold">منشور</span>
                    <i class="fas fa-eye text-emerald-400"></i>
                </div>
                <div class="text-3xl font-black text-emerald-400">{{ $stats['published'] }}</div>
            </div>
            <div class="bg-[#101820] border border-[#f6c951]/20 rounded-2xl p-5">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-gray-400 text-xs font-semibold">مسودة</span>
                    <i class="fas fa-pen text-amber-400"></i>
                </div>
                <div class="text-3xl font-black text-amber-400">{{ $stats['draft'] }}</div>
            </div>
            <div class="bg-[#101820] border border-[#f6c951]/20 rounded-2xl p-5">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-gray-400 text-xs font-semibold">مؤرشف</span>
                    <i class="fas fa-archive text-gray-400"></i>
                </div>
                <div class="text-3xl font-black text-gray-400">{{ $stats['archived'] }}</div>
            </div>
        </div>

        <div class="bg-[#101820] border border-[#f6c951]/20 rounded-2xl p-5 mb-6">
            <form method="GET" action="{{ route('admin.documents.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-6">
                    <label class="block text-xs font-bold text-gray-400 mb-2">بحث بالعنوان</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="اكتب عنوان المستند..."
                           class="w-full bg-[#0a0f1a] border border-[#f6c951]/20 focus:border-[#f6c951] rounded-xl px-4 py-3 text-sm text-white placeholder-gray-500 outline-none transition">
                </div>
                <div class="md:col-span-3">
                    <label class="block text-xs font-bold text-gray-400 mb-2">الحالة</label>
                    <select name="status" class="w-full bg-[#0a0f1a] border border-[#f6c951]/20 focus:border-[#f6c951] rounded-xl px-4 py-3 text-sm text-white outline-none transition">
                        <option value="">الكل</option>
                        <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>منشور</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>مسودة</option>
                        <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>مؤرشف</option>
                    </select>
                </div>
                <div class="md:col-span-3 flex gap-2">
                    <button type="submit" class="flex-1 px-5 py-3 rounded-xl bg-gradient-to-l from-[#f6c951] via-[#fbbf24] to-[#d4af37] text-[#062f47] font-extrabold text-sm transition">تطبيق</button>
                    <a href="{{ route('admin.documents.index') }}" class="px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-gray-300 text-sm font-bold transition flex items-center justify-center">
                        <i class="fas fa-rotate-right"></i>
                    </a>
                </div>
            </form>
        </div>

        <div class="bg-[#101820] border border-[#f6c951]/20 rounded-2xl overflow-hidden shadow-2xl">
            <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-[#062f47]/60 border-b border-[#f6c951]/20 text-xs font-extrabold text-[#f6c951] uppercase tracking-wider">
                            <th class="py-4 px-5">#</th>
                            <th class="py-4 px-5">العنوان</th>
                            <th class="py-4 px-5">الصيغة</th>
                            <th class="py-4 px-5">السعر</th>
                            <th class="py-4 px-5 text-center">الحالة</th>
                            <th class="py-4 px-5 text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-sm">
                        @forelse($documents as $doc)
                            <tr class="hover:bg-[#f6c951]/5 transition">
                                <td class="py-4 px-5 text-gray-400 font-mono text-xs">
                                    {{ $loop->iteration + ($documents->currentPage() - 1) * $documents->perPage() }}
                                </td>
                                <td class="py-4 px-5">
                                    <div class="font-bold text-white">{{ $doc->title }}</div>
                                    @if($doc->description)
                                        <div class="text-xs text-gray-500 line-clamp-1 mt-0.5">{{ $doc->description }}</div>
                                    @endif
                                </td>
                                <td class="py-4 px-5 text-gray-300 text-xs font-mono uppercase">
                                    {{ pathinfo($doc->file_path, PATHINFO_EXTENSION) ?: '-' }}
                                </td>
                                <td class="py-4 px-5 text-xs font-mono">
                                    @if($doc->product && $doc->product->price > 0)
                                        <span class="text-[#f6c951] font-bold">{{ number_format($doc->product->price, 2) }} EGP</span>
                                    @else
                                        <span class="text-emerald-400">مجاني</span>
                                    @endif
                                </td>
                                <td class="py-4 px-5 text-center">
                                    @if($doc->status === 'published')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-500/15 text-emerald-400 border border-emerald-500/40">
                                            <i class="fas fa-eye text-[10px]"></i> منشور
                                        </span>
                                    @elseif($doc->status === 'draft')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-amber-500/15 text-amber-400 border border-amber-500/40">
                                            <i class="fas fa-pen text-[10px]"></i> مسودة
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-gray-500/15 text-gray-400 border border-gray-500/40">
                                            <i class="fas fa-archive text-[10px]"></i> مؤرشف
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-5 text-center">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.documents.download', $doc) }}" title="تنزيل"
                                           class="w-9 h-9 rounded-lg bg-sky-500/10 hover:bg-sky-500/25 text-sky-400 border border-sky-500/30 transition flex items-center justify-center">
                                            <i class="fas fa-download text-xs"></i>
                                        </a>
                                        <a href="{{ route('admin.documents.edit', $doc) }}" title="تعديل"
                                           class="w-9 h-9 rounded-lg bg-[#f6c951]/10 hover:bg-[#f6c951]/25 text-[#f6c951] border border-[#f6c951]/30 transition flex items-center justify-center">
                                            <i class="fas fa-pen text-xs"></i>
                                        </a>
                                        <form action="{{ route('admin.documents.toggle-status', $doc) }}" method="POST" class="inline">
                                            @csrf @method('PATCH')
                                            <button type="submit" title="{{ $doc->status === 'published' ? 'تحويل إلى مسودة' : 'نشر' }}"
                                                    class="w-9 h-9 rounded-lg bg-amber-500/10 hover:bg-amber-500/25 text-amber-400 border border-amber-500/30 transition flex items-center justify-center">
                                                <i class="fas {{ $doc->status === 'published' ? 'fa-eye-slash' : 'fa-eye' }} text-xs"></i>
                                            </button>
                                        </form>
                                        <button type="button" onclick="confirmDeleteDoc({{ $doc->id }}, @js($doc->title))" title="حذف"
                                                class="w-9 h-9 rounded-lg bg-red-500/10 hover:bg-red-500/25 text-red-400 border border-red-500/30 transition flex items-center justify-center">
                                            <i class="fas fa-trash text-xs"></i>
                                        </button>
                                        <form id="delete-doc-{{ $doc->id }}" action="{{ route('admin.documents.destroy', $doc) }}" method="POST" class="hidden">
                                            @csrf @method('DELETE')
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-16 text-center">
                                    <div class="flex flex-col items-center gap-3 text-gray-500">
                                        <i class="fas fa-file-pdf text-4xl text-[#f6c951]/30"></i>
                                        <p class="font-bold text-base text-gray-400">لا توجد مستندات بعد</p>
                                        <a href="{{ route('admin.documents.create') }}" class="text-[#f6c951] text-sm hover:underline">ابدأ برفع أول مستند ←</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($documents->hasPages())
                <div class="px-5 py-4 bg-[#0a0f1a]/60 border-t border-[#f6c951]/15">{{ $documents->links() }}</div>
            @endif
        </div>
    </main>

    <script>
        function confirmDeleteDoc(id, title) {
            if (confirm(`هل أنت متأكد من حذف المستند «${title}»؟`)) {
                document.getElementById('delete-doc-' + id).submit();
            }
        }
    </script>
</body>
</html>
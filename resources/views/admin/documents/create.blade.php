<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>رفع مستند جديد | لوحة تحكم سلسلة المحيط</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>body { font-family: 'Cairo', sans-serif; }</style>
</head>
<body class="bg-gradient-to-br from-[#0a1a2e] via-[#062f47] to-[#010407] min-h-screen text-white antialiased">

    @include('admin.partials.admin-topbar', ['active' => 'documents'])

    <main class="max-w-3xl mx-auto px-4 sm:px-6 py-8">
        <div class="mb-7">
            <a href="{{ route('admin.documents.index') }}" class="text-[#f6c951] text-sm hover:underline">← العودة إلى قائمة المستندات</a>
            <h1 class="text-2xl md:text-3xl font-black text-transparent bg-clip-text bg-gradient-to-l from-[#fff3c4] via-[#f6c951] to-[#c79a2b] mt-3 flex items-center gap-2">
                <i class="fas fa-cloud-arrow-up text-[#f6c951]"></i> رفع مستند جديد
            </h1>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/40 text-red-400 text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.documents.store') }}" method="POST" enctype="multipart/form-data"
              class="bg-[#101820] border border-[#f6c951]/25 rounded-2xl p-6 md:p-8 space-y-6">
            @csrf

            <div>
                <label class="block text-[#f6c951] text-sm font-bold mb-2">عنوان المستند <span class="text-red-400">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="مثال: مذكرة الرياضيات — الوحدة الأولى"
                       class="w-full bg-[#0a0f1a] border border-[#f6c951]/25 focus:border-[#f6c951] rounded-xl px-4 py-3 text-sm text-white placeholder-gray-500 outline-none transition">
            </div>

            <div>
                <label class="block text-[#f6c951] text-sm font-bold mb-2">الوصف (اختياري)</label>
                <textarea name="description" rows="3" placeholder="وصف مختصر للمحتوى..."
                          class="w-full bg-[#0a0f1a] border border-[#f6c951]/25 focus:border-[#f6c951] rounded-xl px-4 py-3 text-sm text-white placeholder-gray-500 outline-none transition resize-none">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="block text-[#f6c951] text-sm font-bold mb-2">ملف المستند <span class="text-red-400">*</span></label>
                <input type="file" name="file" required
                       accept=".pdf,.doc,.docx,.txt,.rtf,.odt,.ppt,.pptx,.xls,.xlsx,.epub,.md"
                       class="w-full text-sm text-gray-300 file:mr-4 file:py-3 file:px-5 file:rounded-xl file:border-0 file:font-bold file:bg-[#f6c951] file:text-[#062f47] hover:file:bg-[#e5b83d] cursor-pointer">
                <p class="text-xs text-gray-500 mt-2"><i class="fas fa-info-circle ml-1"></i> الصيغ المدعومة: PDF, DOC, DOCX, TXT, RTF, ODT, PPT, PPTX, XLS, XLSX, EPUB, MD — حتى 50MB</p>
            </div>

            <div>
                <label class="block text-[#f6c951] text-sm font-bold mb-2">حالة النشر <span class="text-red-400">*</span></label>
                <select name="status" required
                        class="w-full bg-[#0a0f1a] border border-[#f6c951]/25 focus:border-[#f6c951] rounded-xl px-4 py-3 text-sm text-white outline-none transition">
                    <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>📝 مسودة (غير ظاهر للطلاب)</option>
                    <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>📢 نشر الآن</option>
                    <option value="archived" {{ old('status') === 'archived' ? 'selected' : '' }}>📦 مؤرشف</option>
                </select>
            </div>

            {{-- 💰 خيارات السعر (تنشئ Product تلقائياً) --}}
            <div class="border-t border-[#f6c951]/20 pt-6">
                <h3 class="text-[#f6c951] font-bold mb-2 flex items-center gap-2">
                    <i class="fas fa-tag"></i> خيارات البيع
                </h3>
                <p class="text-gray-400 text-xs mb-4">اتركه فارغاً لجعل المستند مجانياً</p>

                <div>
                    <label class="block text-[#f6c951] text-sm font-bold mb-2">سعر المنتج (بالجنيه المصري)</label>
                    <input type="number" name="price" value="{{ old('price') }}" min="0" step="0.01"
                           placeholder="مثال: 50.00"
                           class="w-full bg-[#0a0f1a] border border-[#f6c951]/25 focus:border-[#f6c951] rounded-xl px-4 py-3 text-sm text-white placeholder-gray-500 outline-none transition">
                    <p class="text-xs text-gray-500 mt-2">
                        <i class="fas fa-info-circle ml-1"></i>
                        عند تعيين سعر، سيُنشأ «منتج» مرتبط بهذا المستند تلقائياً ويظهر للطلاب بسعره.
                    </p>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                <button type="submit"
                        class="flex-1 px-6 py-3.5 rounded-full bg-gradient-to-l from-[#f6e27a] via-[#e5c158] to-[#c79a2b] hover:from-[#fff3c4] hover:to-[#d4af37] text-[#062f47] font-extrabold text-base shadow-[0_0_28px_rgba(246,201,81,0.35)] transition-all hover:-translate-y-0.5">
                    <i class="fas fa-cloud-arrow-up ml-1"></i> رفع المستند
                </button>
                <a href="{{ route('admin.documents.index') }}"
                   class="flex-1 px-6 py-3.5 rounded-full bg-white/5 border border-white/15 hover:border-[#f6c951]/50 text-gray-300 font-bold text-base text-center transition">
                    إلغاء
                </a>
            </div>
        </form>
    </main>
</body>
</html>
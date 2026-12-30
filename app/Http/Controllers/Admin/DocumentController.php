<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentController extends Controller
{
    /**
     * 🛡️ طبقة حماية إضافية: إدارة المستندات للأدمن فقط.
     */
    private function ensureAdmin(): void
    {
        if (!auth()->check() || !(bool) auth()->user()->is_admin) {
            abort(403, 'غير مصرح لك بإدارة المستندات.');
        }
    }

    /**
     * 📄 قائمة المستندات
     */
    public function index(Request $request)
    {
        $this->ensureAdmin();

        $query = Document::query()->with('uploader', 'product');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where('title', 'like', "%{$search}%");
        }

        if ($request->filled('status') && in_array($request->input('status'), ['draft', 'published', 'archived'])) {
            $query->where('status', $request->input('status'));
        }

        $documents = $query->latest()->paginate(12)->withQueryString();

        $stats = [
            'total'     => Document::count(),
            'published' => Document::where('status', 'published')->count(),
            'draft'     => Document::where('status', 'draft')->count(),
            'archived'  => Document::where('status', 'archived')->count(),
        ];

        return view('admin.documents.index', compact('documents', 'stats'));
    }

    /**
     * ➕ صفحة رفع مستند جديد
     */
    public function create()
    {
        $this->ensureAdmin();

        return view('admin.documents.create');
    }

    /**
     * 📤 حفظ المستند
     */
    public function store(Request $request)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'file'        => 'required|file|mimes:pdf,doc,docx,txt,rtf,odt,ppt,pptx,xls,xlsx,epub,md|max:51200',
            'status'      => 'required|in:draft,published,archived',
            'price'       => 'nullable|numeric|min:0|max:999999',
        ], [
            'title.required'  => 'عنوان المستند مطلوب.',
            'file.required'   => 'ملف المستند مطلوب.',
            'file.mimes'      => 'صيغة الملف غير مدعومة.',
            'file.max'        => 'حجم الملف يجب ألا يتجاوز 50 ميجابايت.',
            'status.required' => 'حالة المستند مطلوبة.',
            'price.numeric'   => 'السعر يجب أن يكون رقماً.',
            'price.min'       => 'السعر لا يمكن أن يكون سالباً.',
        ]);

        $file = $request->file('file');
        $storedName = Str::random(40) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('', $storedName, 'documents');

        $document = Document::create([
            'title'       => $data['title'],
            'description' => $data['description'] ?? null,
            'file_path'   => $path,
            'file_disk'   => 'documents',
            'mime_type'   => $file->getClientMimeType(),
            'file_size'   => $file->getSize(),
            'status'      => $data['status'],
            'uploaded_by' => auth()->id(),
        ]);

        // إن وُجد سعر > 0: نُنشئ منتجاً مرتبطاً
        $this->syncProduct($document, $request->input('price'));

        return redirect()->route('admin.documents.index')
            ->with('success', "✅ تم رفع المستند «{$document->title}» بنجاح.");
    }

    /**
     * ✏️ صفحة التعديل
     */
    public function edit(Document $document)
    {
        $this->ensureAdmin();

        return view('admin.documents.edit', compact('document'));
    }

    /**
     * 💾 تحديث بيانات المستند (مع استبدال اختياري للملف)
     */
    public function update(Request $request, Document $document)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'file'        => 'nullable|file|mimes:pdf,doc,docx,txt,rtf,odt,ppt,pptx,xls,xlsx,epub,md|max:51200',
            'status'      => 'required|in:draft,published,archived',
            'price'       => 'nullable|numeric|min:0|max:999999',
        ]);

        $updateData = [
            'title'       => $data['title'],
            'description' => $data['description'] ?? null,
            'status'      => $data['status'],
        ];

        if ($request->hasFile('file')) {
            if ($document->file_path && Storage::disk($document->file_disk)->exists($document->file_path)) {
                Storage::disk($document->file_disk)->delete($document->file_path);
            }

            $file = $request->file('file');
            $storedName = Str::random(40) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('', $storedName, 'documents');

            $updateData['file_path'] = $path;
            $updateData['file_disk'] = 'documents';
            $updateData['mime_type'] = $file->getClientMimeType();
            $updateData['file_size'] = $file->getSize();
        }

        $document->update($updateData);

        // مزامنة المنتج (إنشاء / تحديث / حذف حسب السعر)
        $this->syncProduct($document, $request->input('price'));

        return redirect()->route('admin.documents.index')
            ->with('success', "✅ تم تحديث المستند «{$document->title}» بنجاح.");
    }

    /**
     * 🔄 تبديل حالة النشر (draft ↔ published)
     */
    public function toggleStatus(Document $document)
    {
        $this->ensureAdmin();

        $document->status = $document->status === 'published' ? 'draft' : 'published';
        $document->save();

        // مزامنة حالة المنتج إن وُجد
        if ($document->product) {
            $document->product->update([
                'status'       => $document->status === 'published' ? 'published' : 'draft',
                'is_active'    => $document->status === 'published',
                'published_at' => $document->status === 'published' ? now() : null,
            ]);
        }

        $msg = $document->status === 'published'
            ? "📢 تم نشر المستند «{$document->title}»."
            : "📝 تم تحويل المستند «{$document->title}» إلى مسودة.";

        return back()->with('success', $msg);
    }

    /**
     * 🗑️ حذف ناعم (يبقى الملف على القرص للاستعادة لاحقاً)
     */
    public function destroy(Document $document)
    {
        $this->ensureAdmin();

        $title = $document->title;

        // إن وُجد منتج: نحذفه حذفاً ناعماً
        if ($document->product) {
            $document->product->delete();
        }

        $document->delete();

        return back()->with('success', "🗑️ تم حذف المستند «{$title}» (يمكن استعادته لاحقاً).");
    }

    /**
     * 📥 تنزيل للتحقق (للأدمن فقط)
     */
    public function download(Document $document)
    {
        $this->ensureAdmin();

        $disk = Storage::disk($document->file_disk);

        if (!$disk->exists($document->file_path)) {
            return back()->with('error', 'الملف غير موجود على القرص.');
        }

        $ext = pathinfo($document->file_path, PATHINFO_EXTENSION);
        $filename = $document->title . ($ext ? '.' . $ext : '');

        return $disk->download($document->file_path, $filename);
    }

    /**
     * 🧩 مزامنة المنتج المرتبط بالمستند
     * - price > 0  → إنشاء / تحديث المنتج
     * - price <= 0 أو فارغ → حذف المنتج إن وُجد (يعني المستند مجاني)
     */
    private function syncProduct(Document $document, $price): void
    {
        $existing = $document->product;

        $hasPrice = $price !== null && $price !== '' && floatval($price) > 0;

        if ($hasPrice) {
            $published = $document->status === 'published';

            $payload = [
                'name'             => $document->title,
                'slug'             => Str::slug($document->title) . '-' . $document->id,
                'description'      => $document->description,
                'product_type'     => 'document',
                'price'            => floatval($price),
                'currency'         => 'EGP',
                'productable_type' => Document::class,
                'productable_id'   => $document->id,
                'status'           => $published ? 'published' : 'draft',
                'is_active'        => $published,
                'published_at'     => $published ? now() : null,
            ];

            if ($existing) {
                $existing->update($payload);
            } else {
                Product::create($payload);
            }
        } else {
            if ($existing) {
                $existing->delete();
            }
        }
    }
}
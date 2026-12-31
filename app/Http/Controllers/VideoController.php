<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VideoController extends Controller
{
    /**
     * 🛡️ طبقة حماية إضافية: إدارة الفيديوهات (رفع / تعديل / حذف) للمدير فقط
     */
    private function ensureAdmin(): void
    {
        if (!auth()->check() || !(bool) auth()->user()->is_admin) {
            abort(403, 'غير مصرح لك بإدارة الفيديوهات.');
        }
    }

    /**
     * 🎥 قائمة الفيديوهات (متاحة للجميع)
     */
    public function index()
    {
        $videos = Video::with('product')
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('videos.index', compact('videos'));
    }

    /**
     * 🎥 عرض فيديو واحد — الصلاحية تُحسب Server-side
     */
    public function show($id)
    {
        $video = Video::with('product')->findOrFail($id);

        $isPaid      = $video->isPaid();
        $canWatch    = $video->canBeWatchedBy(auth()->user());
        $canDownload = $video->canBeDownloadedBy(auth()->user());

        return view('videos.show', compact('video', 'isPaid', 'canWatch', 'canDownload'));
    }

    /**
     * ➕ صفحة رفع فيديو جديد (للمدير فقط)
     */
    public function create()
    {
        $this->ensureAdmin();

        return view('videos.create');
    }

    /**
     * 📤 حفظ فيديو جديد (للمدير فقط)
     */
    public function store(Request $request)
    {
        $this->ensureAdmin();

        $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'video'        => 'required|file|mimes:mp4,mov,ogg,qt,webm,mkv,avi|max:512000',
            'level'        => 'nullable|string|max:100',
            'teacher_name' => 'nullable|string|max:150',
            'price'        => 'nullable|numeric|min:0|max:999999',
        ]);

        if ($request->hasFile('video')) {
            $file = $request->file('video');
            $disk = config('filesystems.default', 'public');

            $path = $file->store('videos', $disk);

            if ($disk === 'public') {
                $videoUrl = Storage::disk('public')->url($path);
            } elseif ($disk === 'r2') {
                $videoUrl = Storage::disk('r2')->url($path);
            } else {
                $videoUrl = Storage::disk($disk)->url($path);
            }

            $video = Video::create([
                'title'        => $request->title,
                'description'  => $request->description,
                'video_path'   => $path,
                'video_url'    => $videoUrl,
                'video_disk'   => $disk,
                'mime_type'    => $file->getClientMimeType(),
                'file_size'    => $file->getSize(),
                'status'       => 'active',
                'level'        => $request->level,
                'teacher_name' => $request->teacher_name,
            ]);

            // مزامنة المنتج: إن كان السعر > 0 يصبح مدفوعاً
            $this->syncProduct($video, $request->input('price'));

            return redirect()->route('videos.index')
                ->with('success', '✅ تم رفع الفيديو بنجاح!');
        }

        return back()->with('error', '❌ حدث خطأ أثناء رفع الفيديو.');
    }

    /**
     * ✏️ صفحة تعديل الفيديو (للمدير فقط)
     */
    public function edit(Video $video)
    {
        $this->ensureAdmin();

        $video->load('product');

        return view('videos.edit', compact('video'));
    }

    /**
     * 💾 تحديث الفيديو (مع استبدال اختياري للملف + السعر)
     */
    public function update(Request $request, Video $video)
    {
        $this->ensureAdmin();

        $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'video'        => 'nullable|file|mimes:mp4,mov,ogg,qt,webm,mkv,avi|max:512000',
            'level'        => 'nullable|string|max:100',
            'teacher_name' => 'nullable|string|max:150',
            'price'        => 'nullable|numeric|min:0|max:999999',
        ]);

        $updateData = [
            'title'        => $request->title,
            'description'  => $request->description,
            'level'        => $request->level,
            'teacher_name' => $request->teacher_name,
        ];

        if ($request->hasFile('video')) {
            $file = $request->file('video');
            $disk = $video->video_disk ?? config('filesystems.default', 'public');

            // حذف الملف القديم إن وُجد
            if ($video->video_path && Storage::disk($disk)->exists($video->video_path)) {
                Storage::disk($disk)->delete($video->video_path);
            }

            $path = $file->store('videos', $disk);
            $videoUrl = Storage::disk($disk)->url($path);

            $updateData['video_path'] = $path;
            $updateData['video_url']  = $videoUrl;
            $updateData['video_disk'] = $disk;
            $updateData['mime_type']  = $file->getClientMimeType();
            $updateData['file_size']  = $file->getSize();
        }

        $video->update($updateData);

        // مزامنة المنتج (مدفوع ↔ مجاني حسب السعر)
        $this->syncProduct($video, $request->input('price'));

        return redirect()->route('videos.index')
            ->with('success', "✅ تم تحديث الفيديو «{$video->title}» بنجاح.");
    }

    /**
     * 🔄 تبديل حالة النشاط (active ↔ inactive)
     */
    public function toggleStatus(Video $video)
    {
        $this->ensureAdmin();

        $video->status = $video->status === 'active' ? 'inactive' : 'active';
        $video->save();

        if ($video->product) {
            $active = $video->status === 'active';
            $video->product->update([
                'status'       => $active ? 'published' : 'draft',
                'is_active'    => $active,
                'published_at' => $active ? now() : null,
            ]);
        }

        $msg = $video->status === 'active'
            ? "📢 تم تنشيط الفيديو «{$video->title}»."
            : "📝 تم إخفاء الفيديو «{$video->title}».";

        return back()->with('success', $msg);
    }

    /**
     * 🗑️ حذف فيديو (للمدير فقط) + حذف المنتج المرتبط حذفاً ناعماً
     */
    public function destroy(Video $video)
    {
        $this->ensureAdmin();

        if ($video->product) {
            $video->product->delete();
        }

        if ($video->video_path && Storage::disk($video->video_disk ?? 'public')->exists($video->video_path)) {
            Storage::disk($video->video_disk ?? 'public')->delete($video->video_path);
        }

        $video->delete();

        return redirect()->route('videos.index')
            ->with('success', '✅ تم حذف الفيديو بنجاح.');
    }

    /**
     * 📥 تحميل الفيديو (حماية Server-side صارمة)
     * - المجاني: لا تحميل (مشاهدة فقط)
     * - المدفوع: للأدمن أو من يملك المنتج
     */
    public function download(Video $video)
    {
        // حماية صريحة: 403 مباشرة قبل أي شيء
        abort_unless($video->canBeDownloadedBy(auth()->user()), 403, 'تحميل هذا الفيديو متاح فقط بعد شرائه.');

        $disk = Storage::disk($video->video_disk ?? 'public');

        if (!$disk->exists($video->video_path)) {
            return redirect()
                ->route('videos.show', $video->id)
                ->with('error', 'ملف الفيديو غير موجود حالياً.');
        }

        $ext = pathinfo($video->video_path, PATHINFO_EXTENSION);
        $filename = $video->title . ($ext ? '.' . $ext : '.mp4');

        return $disk->download($video->video_path, $filename);
    }

    /**
     * 🧩 مزامنة المنتج المرتبط بالفيديو
     * - price > 0 → إنشاء/تحديث Product (مدفوع)
     * - price = 0 أو فارغ → حذف Product (مجاني)
     */
    private function syncProduct(Video $video, $price): void
    {
        $existing = $video->product;

        $hasPrice = $price !== null && $price !== '' && floatval($price) > 0;

        if ($hasPrice) {
            $published = $video->status === 'active';

            $payload = [
                'name'             => $video->title,
                'slug'             => Str::slug($video->title) . '-video-' . $video->id,
                'description'      => $video->description,
                'product_type'     => 'video',
                'price'            => floatval($price),
                'currency'         => 'EGP',
                'productable_type' => Video::class,
                'productable_id'   => $video->id,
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
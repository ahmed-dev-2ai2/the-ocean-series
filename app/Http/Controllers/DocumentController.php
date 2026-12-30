<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index()
    {
        $documents = Document::query()
            ->where('status', 'published')
            ->with('product')
            ->latest()
            ->paginate(12);

        return view('documents.index', compact('documents'));
    }

    public function show(Document $document)
    {
        if ($document->status !== 'published') {
            abort(404);
        }

        $product = $document->product;
        $isPaid  = $product && $product->price > 0;

        return view('documents.show', compact('document', 'product', 'isPaid'));
    }

    /**
     * 📥 تحميل المستند
     * - المجاني: مباشر
     * - المدفوع: يُسمح فقط لمن يملك المنتج (Entitlement نشط)
     */
    public function download(Document $document)
    {
        if ($document->status !== 'published') {
            abort(404);
        }

        $product = $document->product;
        $isPaid  = $product && $product->price > 0;

        if ($isPaid) {
            $owns = auth()->check() && auth()->user()->ownsProduct($product->id);

            if (!$owns) {
                return redirect()
                    ->route('documents.show', $document)
                    ->with('info', '🔒 هذا المستند مدفوع. يرجى الشراء أولاً للتمكن من التحميل.');
            }
        }

        $disk = Storage::disk($document->file_disk);

        if (!$disk->exists($document->file_path)) {
            return redirect()
                ->route('documents.show', $document)
                ->with('error', 'الملف غير موجود حالياً.');
        }

        $ext = pathinfo($document->file_path, PATHINFO_EXTENSION);
        $filename = $document->title . ($ext ? '.' . $ext : '');

        return $disk->download($document->file_path, $filename);
    }
}
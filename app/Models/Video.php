<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'video_path',
        'video_url',
        'video_disk',
        'mime_type',
        'file_size',
        'status',
        'level',
        'teacher_name',
        'duration',
    ];

    /**
     * 🔒 إخفاء رابط الفيديو من أي تسلسل JSON/API (حماية تسريب إضافية)
     */
    protected $hidden = [
        'video_url',
    ];

    /**
     * المنتج المرتبط بالفيديو (Polymorphic)
     */
    public function product()
    {
        return $this->morphOne(\App\Models\Product::class, 'productable');
    }

    /**
     * هل الفيديو مدفوع؟
     */
    public function isPaid(): bool
    {
        return $this->product && (float) $this->product->price > 0;
    }

    /**
     * هل يمكن للمستخدم مشاهدة الفيديو؟
     * - المجاني: للجميع
     * - المدفوع: للأدمن أو من يملك Entitlement نشط
     */
    public function canBeWatchedBy(?User $user): bool
    {
        if (!$this->isPaid()) {
            return true;
        }

        if (!$user) {
            return false;
        }

        if ((bool) $user->is_admin) {
            return true;
        }

        return $user->ownsProduct($this->product->id);
    }

    /**
     * هل يمكن للمستخدم تحميل الفيديو؟
     * - المجاني: مشاهدة فقط (لا تحميل)
     * - المدفوع: للأدمن أو المالك فقط
     */
    public function canBeDownloadedBy(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        if ((bool) $user->is_admin) {
            return true;
        }

        if (!$this->isPaid()) {
            return false;
        }

        return $user->ownsProduct($this->product->id);
    }
}
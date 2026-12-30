<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * جدول المستندات (مذكرات / كتب PDF / ملفات تعليمية)
     * ملاحظة معمارية: هذا الجدول "محتوى" فقط.
     * السعر والدفع يكونان لاحقاً في جدول products.
     */
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->text('description')->nullable();

            // مكان الملف — قرص خاص (غير عام) لحمايته لاحقاً
            $table->string('file_path');
            $table->string('file_disk')->default('local');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();

            // الحالة: draft | published | archived
            $table->string('status')->default('draft')->index();

            $table->foreignId('uploaded_by')->nullable()
                  ->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
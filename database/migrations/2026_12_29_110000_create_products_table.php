<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->nullable()->unique();
            $table->text('description')->nullable();

            // نوع المنتج التجاري: document | video | bundle | course ...
            $table->string('product_type')->default('document')->index();

            // السعر والعملة (السعر هنا فقط، وليس في documents/videos)
            $table->decimal('price', 10, 2)->default(0);
            $table->string('currency', 3)->default('EGP');

            // الربط بالمحتوى (Polymorphic)
            $table->string('productable_type')->nullable();
            $table->unsignedBigInteger('productable_id')->nullable();
            $table->index(['productable_type', 'productable_id'], 'products_productable_index');

            // حالة النشر
            $table->string('status')->default('draft')->index(); // draft | published | archived
            $table->boolean('is_active')->default(false)->index();
            $table->timestamp('published_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
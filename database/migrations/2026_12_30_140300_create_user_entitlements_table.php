<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_entitlements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->foreignId('order_item_id')->nullable()->constrained('order_items')->nullOnDelete();

            // purchase | subscription | grant
            $table->string('access_type')->default('purchase');

            $table->timestamp('starts_at')->nullable();
            $table->timestamp('expires_at')->nullable(); // null = lifetime

            // active | expired | revoked
            $table->string('status')->default('active')->index();

            $table->timestamps();

            // فهرس لتسريع فحص الصلاحية
            $table->index(['user_id', 'product_id', 'status'], 'entitlement_lookup_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_entitlements');
    }
};
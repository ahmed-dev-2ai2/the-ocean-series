<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            // test | fawry | wallet | stripe | instapay
            $table->string('gateway')->default('test');

            // card | wallet | fawry | bank_transfer | test
            $table->string('method')->nullable();

            $table->string('transaction_id')->nullable()->unique();
            $table->string('reference')->nullable();

            $table->decimal('amount', 10, 2);
            $table->string('currency', 3)->default('EGP');

            // pending | paid | failed | refunded
            $table->string('status')->default('pending')->index();

            $table->timestamp('paid_at')->nullable();
            $table->json('metadata')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
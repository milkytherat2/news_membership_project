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
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('subscription_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('provider');
            $table->string('provider_reference')->nullable()->unique();
            $table->string('order_number')->unique();
            $table->integer('amount');
            $table->string('currency', 3);
            $table->string('status')->default('pending'); // pending, paid, failed, expired, refunded
            $table->timestamp('paid_at')->nullable();
            $table->text('provider_payload')->nullable();
            $table->timestamps();

            $table->index('user_id');
            $table->index('subscription_id');
            $table->index('order_number');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
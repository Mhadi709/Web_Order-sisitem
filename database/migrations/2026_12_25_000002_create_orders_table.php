<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->decimal('total_amount', 12, 2);
            $table->string('status', 30)->default('pending_payment');
            $table->string('payment_status', 20)->default('pending');
            $table->string('pickup_location', 180)->default('Outlet Senopati, Jakarta Selatan');
            $table->string('pickup_code', 12)->nullable()->unique();
            $table->string('phone', 30);
            $table->timestamps();
            $table->index(['status', 'payment_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

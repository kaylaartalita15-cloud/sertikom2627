<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('school_submission_id')->nullable()->constrained()->nullOnDelete();
        $table->string('order_code')->unique();
        $table->date('visit_date');
        $table->unsignedInteger('total');
        $table->enum('status', ['menunggu_pembayaran', 'menunggu_verifikasi', 'lunas', 'dibatalkan'])
              ->default('menunggu_pembayaran');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('orders');
}

};

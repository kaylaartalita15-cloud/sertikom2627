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
        Schema::create('discount_coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->enum('type', ['percentage', 'fixed'])->default('percentage');
            $table->decimal('amount', 12, 2)->comment('Persentase (misal: 10 untuk 10%) atau nominal tetap (misal: 15000)');
            $table->decimal('min_purchase', 12, 2)->default(0)->comment('Minimal transaksi untuk pakai kupon');
            $table->decimal('max_discount', 12, 2)->nullable()->comment('Batas maksimal diskon untuk tipe percentage');
            $table->integer('usage_limit')->nullable()->comment('Maksimal kupon dipakai (null jika tanpa batas)');
            $table->integer('used_count')->default(0)->comment('Jumlah sudah terpakai');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discount_coupons');
    }
};

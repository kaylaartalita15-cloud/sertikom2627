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
    Schema::create('school_submissions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('ticket_id')->constrained()->cascadeOnDelete();
        $table->string('school_name');
        $table->string('pic_name');
        $table->string('pic_phone', 20);
        $table->date('visit_date');
        $table->unsignedInteger('participants');
        $table->enum('status', ['diajukan', 'direview', 'disetujui', 'ditolak'])->default('diajukan');
        $table->text('reject_reason')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('school_submissions');
}
};

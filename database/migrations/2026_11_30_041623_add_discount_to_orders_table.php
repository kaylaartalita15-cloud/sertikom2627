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
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('discount_coupon_id')->nullable()->after('school_submission_id')->constrained('discount_coupons')->nullOnDelete();
            $table->string('coupon_code')->nullable()->after('discount_coupon_id');
            $table->decimal('subtotal', 12, 2)->nullable()->after('visit_date');
            $table->decimal('discount_amount', 12, 2)->default(0)->after('subtotal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['discount_coupon_id']);
            $table->dropColumn(['discount_coupon_id', 'coupon_code', 'subtotal', 'discount_amount']);
        });
    }
};

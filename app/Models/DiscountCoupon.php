<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiscountCoupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'type', // 'percentage' | 'fixed'
        'amount',
        'min_purchase',
        'max_discount',
        'usage_limit',
        'used_count',
        'start_date',
        'end_date',
        'is_active',
        'description',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date',
        'amount' => 'decimal:2',
        'min_purchase' => 'decimal:2',
        'max_discount' => 'decimal:2',
        'usage_limit' => 'integer',
        'used_count' => 'integer',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Cek apakah kupon valid untuk digunakan
     */
    public function isValidForAmount($subtotal, &$errorMessage = '')
    {
        if (!$this->is_active) {
            $errorMessage = 'Kode diskon / voucher ini sudah dinonaktifkan.';
            return false;
        }

        $today = now()->startOfDay();

        if ($this->start_date && $today->lt($this->start_date)) {
            $errorMessage = 'Voucher ini belum mulai berlaku (mulai ' . $this->start_date->format('d M Y') . ').';
            return false;
        }

        if ($this->end_date && $today->gt($this->end_date)) {
            $errorMessage = 'Masa berlaku voucher ini telah berakhir.';
            return false;
        }

        if (!is_null($this->usage_limit) && $this->used_count >= $this->usage_limit) {
            $errorMessage = 'Kuota penggunaan voucher ini telah habis.';
            return false;
        }

        if ($this->min_purchase > 0 && $subtotal < $this->min_purchase) {
            $errorMessage = 'Minimal pembelian untuk menggunakan voucher ini adalah Rp ' . number_format($this->min_purchase, 0, ',', '.');
            return false;
        }

        return true;
    }

    /**
     * Hitung total potongan diskon
     */
    public function calculateDiscount($subtotal)
    {
        if ($this->type === 'percentage') {
            $discount = ($this->amount / 100) * $subtotal;
            if ($this->max_discount && $discount > $this->max_discount) {
                $discount = $this->max_discount;
            }
            return min($discount, $subtotal);
        }

        // Tipe fixed (nominal rupiah)
        return min($this->amount, $subtotal);
    }
}

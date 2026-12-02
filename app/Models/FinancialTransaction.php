<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinancialTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_code',
        'type', // 'income' | 'expense'
        'category',
        'title',
        'amount',
        'transaction_date',
        'order_id',
        'payment_method',
        'description',
        'proof_attachment',
        'created_by',
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->transaction_code)) {
                $prefix = $model->type === 'income' ? 'INC-' : 'EXP-';
                $model->transaction_code = $prefix . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
            }
        });
    }
}

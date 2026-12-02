<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SchoolSubmission extends Model
{
    protected $fillable = [
        'user_id',
        'ticket_id',
        'school_name',
        'pic_name',
        'pic_phone',
        'visit_date',
        'participants',
        'status',
        'reject_reason',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function order(): HasOne
    {
        return $this->hasOne(Order::class);
    }
}
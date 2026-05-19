<?php

namespace Modules\POS\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PosRefund extends Model
{
    use HasFactory;

    protected $table = 'pos_refunds';

    protected $fillable = [
        'order_id',
        'restaurant_id',
        'pos_shift_id',
        'pos_terminal_id',
        'processed_by',
        'refund_amount',
        'refund_method',
        'status',
        'reason',
        'meta',
        'processed_at',
    ];

    protected $casts = [
        'refund_amount' => 'decimal:2',
        'processed_at' => 'datetime',
        'meta' => 'array',
    ];
    public function order()
    {
        return $this->belongsTo(\Modules\Order\App\Models\Order::class, 'order_id');
    }

    public function cashier()
    {
        return $this->belongsTo(\Modules\Restaurant\Entities\Restaurant::class, 'processed_by');
    }

    public function posShift()
    {
        return $this->belongsTo(\Modules\POS\App\Models\PosShift::class, 'pos_shift_id');
    }
}


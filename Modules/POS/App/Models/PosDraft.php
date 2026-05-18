<?php

namespace Modules\POS\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PosDraft extends Model
{
    use HasFactory;

    protected $table = 'pos_drafts';

    protected $fillable = [
        'restaurant_id',
        'pos_terminal_id',
        'cashier_id',
        'status',
        'label',
        'cart_payload',
        'meta',
    ];

    protected $casts = [
        'cart_payload' => 'array',
        'meta' => 'array',
    ];
}


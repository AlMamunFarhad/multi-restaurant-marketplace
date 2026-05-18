<?php

namespace Modules\POS\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PosTerminal extends Model
{
    use HasFactory;

    protected $table = 'pos_terminals';

    protected $fillable = [
        'restaurant_id',
        'name',
        'device_id',
        'status',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];
}


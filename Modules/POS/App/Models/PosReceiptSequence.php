<?php

namespace Modules\POS\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PosReceiptSequence extends Model
{
    use HasFactory;

    protected $table = 'pos_receipt_sequences';

    protected $fillable = [
        'restaurant_id',
        'business_date',
        'last_number',
    ];

    protected $casts = [
        'business_date' => 'date',
    ];
}


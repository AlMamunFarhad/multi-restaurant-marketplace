<?php

namespace Modules\POS\App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PosOrderCompleted
{
    use Dispatchable, SerializesModels;

    public function __construct(public readonly int $orderId)
    {
    }
}


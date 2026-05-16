<?php

namespace Modules\POS\App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Modules\POS\App\Events\PosOrderCompleted;
use Modules\POS\App\Listeners\RecalculateShiftExpectedCash;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        PosOrderCompleted::class => [
            RecalculateShiftExpectedCash::class,
        ],
    ];
}


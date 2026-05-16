<?php

namespace Modules\POS\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Restaurant\Entities\Restaurant;

abstract class POSBaseController extends Controller
{
    protected function restaurant(): Restaurant
    {
        /** @var Restaurant $restaurant */
        $restaurant = Auth::guard('restaurant')->user();
        return $restaurant;
    }

    protected function cashierId(): int
    {
        return (int) ($this->restaurant()->id);
    }
}


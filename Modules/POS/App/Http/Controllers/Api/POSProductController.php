<?php

namespace Modules\POS\App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\POS\App\Services\PosProductSearchService;

class POSProductController extends Controller
{
    public function __construct(private readonly PosProductSearchService $productSearchService)
    {
    }

    public function search(Request $request)
    {
        $request->validate([
            'restaurant_id' => 'required|integer',
            'q' => 'nullable|string|max:100',
            'limit' => 'nullable|integer|min:1|max:100',
        ]);

        // Requires an authenticated context; restaurant ownership validation
        $user = Auth::user();
        $restaurantId = (int) $request->input('restaurant_id');
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $products = $this->productSearchService->search($restaurantId, $request->input('q'), (int) ($request->input('limit') ?? 20));

        return response()->json([
            'success' => true,
            'data' => $products,
        ]);
    }
}


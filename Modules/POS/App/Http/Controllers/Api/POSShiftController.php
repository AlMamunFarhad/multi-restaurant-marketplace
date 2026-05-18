<?php

namespace Modules\POS\App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\POS\App\Repositories\PosShiftRepository;
use Modules\POS\App\Services\PosShiftService;

class POSShiftController extends Controller
{
    public function __construct(
        private readonly PosShiftService $shiftService,
        private readonly PosShiftRepository $shiftRepository
    ) {
    }

    public function open(Request $request)
    {
        $data = $request->validate([
            'restaurant_id' => 'required|integer',
            'cashier_id' => 'required|integer',
            'pos_terminal_id' => 'nullable|integer',
            'opening_cash' => 'nullable|numeric|min:0',
        ]);

        $shift = $this->shiftService->openShift(
            (int) $data['restaurant_id'],
            (int) $data['cashier_id'],
            $data['pos_terminal_id'] ? (int) $data['pos_terminal_id'] : null,
            (float) ($data['opening_cash'] ?? 0)
        );

        return response()->json(['success' => true, 'data' => $shift]);
    }

    public function close(Request $request)
    {
        $data = $request->validate([
            'restaurant_id' => 'required|integer',
            'cashier_id' => 'required|integer',
            'closing_cash' => 'required|numeric|min:0',
        ]);

        $shift = $this->shiftRepository->getOpenShiftForCashier((int) $data['restaurant_id'], (int) $data['cashier_id']);
        if (!$shift) {
            return response()->json(['success' => false, 'message' => 'No open shift found'], 404);
        }

        $shift = $this->shiftService->closeShift($shift, (float) $data['closing_cash']);

        return response()->json(['success' => true, 'data' => $shift]);
    }
}


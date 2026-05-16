<?php

namespace Modules\POS\App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\POS\App\Repositories\PosShiftRepository;
use Modules\POS\App\Repositories\PosTerminalRepository;
use Modules\POS\App\Services\PosShiftService;

class POSShiftController extends POSBaseController
{
    public function __construct(
        private readonly PosShiftService $shiftService,
        private readonly PosShiftRepository $shiftRepository,
        private readonly PosTerminalRepository $terminalRepository
    ) {
    }

    public function index()
    {
        $restaurant = $this->restaurant();
        $cashierId = $this->cashierId();

        $openShift = $this->shiftRepository->getOpenShiftForCashier($restaurant->id, $cashierId);
        $terminals = $this->terminalRepository->activeForRestaurant($restaurant->id);

        return view('pos::shift.index', compact('openShift', 'terminals'));
    }

    public function open(Request $request): RedirectResponse
    {
        $request->validate([
            'pos_terminal_id' => 'nullable|integer',
            'opening_cash' => 'nullable|numeric|min:0',
        ]);

        $restaurant = $this->restaurant();
        $cashierId = $this->cashierId();

        $terminalId = $request->input('pos_terminal_id') ? (int) $request->input('pos_terminal_id') : null;
        if ($terminalId) {
            $terminal = $this->terminalRepository->findForRestaurant($restaurant->id, $terminalId);
            if (!$terminal) {
                return back()->with(['message' => 'Invalid terminal', 'alert-type' => 'error']);
            }
        }

        $openingCash = (float) ($request->input('opening_cash') ?? 0);

        $this->shiftService->openShift($restaurant->id, $cashierId, $terminalId, $openingCash);

        return redirect()->route('pos.shift.index')->with(['message' => 'Shift opened', 'alert-type' => 'success']);
    }

    public function close(Request $request): RedirectResponse
    {
        $request->validate([
            'closing_cash' => 'required|numeric|min:0',
        ]);

        $restaurant = $this->restaurant();
        $cashierId = $this->cashierId();

        $openShift = $this->shiftRepository->getOpenShiftForCashier($restaurant->id, $cashierId);
        if (!$openShift) {
            return back()->with(['message' => 'No open shift found', 'alert-type' => 'error']);
        }

        $this->shiftService->closeShift($openShift, (float) $request->input('closing_cash'));

        return redirect()->route('pos.shift.index')->with(['message' => 'Shift closed', 'alert-type' => 'success']);
    }
}


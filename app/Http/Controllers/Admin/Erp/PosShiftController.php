<?php

namespace App\Http\Controllers\Admin\Erp;

use App\Http\Controllers\Admin\BaseController;
use App\Models\PosShift;
use App\Models\PosDevice;
use App\Models\User;
use App\Models\CashDrawer;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PosShiftController extends BaseController
{
    public function index(Request $request)
    {
        $query = PosShift::with(['device.location', 'cashier', 'cashDrawer', 'closedBy'])
            ->orderByDesc('opened_at');

        if ($request->filled('device_id')) {
            $query->where('device_id', $request->device_id);
        }
        if ($request->filled('cashier_id')) {
            $query->where('cashier_id', $request->cashier_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('opened_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('opened_at', '<=', $request->date_to);
        }

        $shifts = $query->paginate(25)->withQueryString();
        $devices = PosDevice::where('is_active', true)->with('location')->get(['_id', 'name', 'device_code']);
        $cashiers = User::where('is_active', true)->get(['_id', 'name', 'email']);
        $statuses = ['open', 'closed', 'reconciled'];

        return view('admin.erp.pos.shifts.index', compact('shifts', 'devices', 'cashiers', 'statuses'));
    }

    public function create()
    {
        $devices = PosDevice::where('is_active', true)->where('status', 'idle')->with('location')->get(['_id', 'name', 'device_code']);
        $cashiers = User::where('is_active', true)->get(['_id', 'name', 'email']);
        $cashDrawers = CashDrawer::where('is_active', true)->get(['_id', 'name', 'code']);
        $companies = Company::where('is_active', true)->get(['_id', 'name']);

        return view('admin.erp.pos.shifts.create', compact('devices', 'cashiers', 'cashDrawers', 'companies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,_id',
            'device_id' => 'required|exists:pos_devices,_id',
            'cashier_id' => 'required|exists:users,_id',
            'cash_drawer_id' => 'required|exists:cash_drawers,_id',
            'opened_at' => 'required|date',
            'opening_float' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        // Check if device already has an open shift
        $openShift = PosShift::where('device_id', $validated['device_id'])
            ->where('status', 'open')
            ->first();

        if ($openShift) {
            return back()->withInput()->with('error', 'This device already has an open shift.');
        }

        DB::beginTransaction();
        try {
            $shift = PosShift::create(array_merge($validated, [
                'status' => 'open',
                'expected_cash' => $validated['opening_float'],
            ]));

            // Update device status
            PosDevice::where('_id', $validated['device_id'])->update(['status' => 'active']);

            DB::commit();

            return redirect()->route('admin.erp.pos.shifts.show', $shift)
                ->with('success', 'POS Shift opened successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to open POS Shift: ' . $e->getMessage());
        }
    }

    public function show(PosShift $shift)
    {
        $shift->load(['device.location', 'cashier', 'cashDrawer', 'closedBy', 'transactions.paymentMethod']);

        return view('admin.erp.pos.shifts.show', compact('shift'));
    }

    public function close(Request $request, PosShift $shift)
    {
        if ($shift->status !== 'open') {
            return back()->with('error', 'Only open shifts can be closed.');
        }

        $validated = $request->validate([
            'closing_cash' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $cashDifference = $validated['closing_cash'] - $shift->expected_cash;

        DB::beginTransaction();
        try {
            $shift->update([
                'status' => 'closed',
                'closed_at' => now(),
                'closed_by' => auth()->id(),
                'actual_cash' => $validated['closing_cash'],
                'cash_difference' => $cashDifference,
                'notes' => $shift->notes . "\n\nClosing Notes: " . $validated['notes'],
            ]);

            // Update device status
            PosDevice::where('_id', $shift->device_id)->update(['status' => 'idle']);

            DB::commit();

            return redirect()->route('admin.erp.pos.shifts.show', $shift)
                ->with('success', 'POS Shift closed successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to close POS Shift: ' . $e->getMessage());
        }
    }

    public function reconcile(Request $request, PosShift $shift)
    {
        if ($shift->status !== 'closed') {
            return back()->with('error', 'Only closed shifts can be reconciled.');
        }

        $shift->update([
            'status' => 'reconciled',
            'reconciled_by' => auth()->id(),
            'reconciled_at' => now(),
        ]);

        return back()->with('success', 'POS Shift reconciled successfully.');
    }

    public function getDeviceStatus(Request $request)
    {
        $deviceId = $request->get('device_id');
        $device = PosDevice::findOrFail($deviceId);

        $openShift = PosShift::where('device_id', $deviceId)
            ->where('status', 'open')
            ->first();

        return response()->json([
            'device_status' => $device->status,
            'has_open_shift' => $openShift ? true : false,
            'open_shift_id' => $openShift->_id ?? null,
        ]);
    }
}
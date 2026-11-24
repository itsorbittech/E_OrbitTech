<?php

namespace App\Http\Controllers\Admin\Erp;

use App\Http\Controllers\Admin\BaseController;
use App\Models\CashDrawer;
use App\Models\Location;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CashDrawerController extends BaseController
{
    public function index(Request $request)
    {
        $query = CashDrawer::with(['location', 'company'])
            ->orderBy('name');

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $cashDrawers = $query->paginate(25)->withQueryString();
        $locations = Location::where('is_active', true)->get(['_id', 'name', 'code']);
        $companies = Company::where('is_active', true)->get(['_id', 'name']);

        return view('admin.erp.pos.cash-drawers.index', compact('cashDrawers', 'locations', 'companies'));
    }

    public function create()
    {
        $locations = Location::where('is_active', true)->get(['_id', 'name', 'code']);
        $companies = Company::where('is_active', true)->get(['_id', 'name']);

        return view('admin.erp.pos.cash-drawers.create', compact('locations', 'companies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,_id',
            'location_id' => 'required|exists:locations,_id',
            'name' => 'required|string|max:100',
            'code' => 'required|string|max:50|unique:cash_drawers,code',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $validated['is_active'] ?? true;
        $validated['current_balance'] = 0;

        DB::beginTransaction();
        try {
            $cashDrawer = CashDrawer::create($validated);
            DB::commit();

            return redirect()->route('admin.erp.pos.cash-drawers.show', $cashDrawer)
                ->with('success', 'Cash Drawer created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to create Cash Drawer: ' . $e->getMessage());
        }
    }

    public function show(CashDrawer $cashDrawer)
    {
        $cashDrawer->load(['location', 'company', 'shifts' => function ($q) {
            $q->orderByDesc('opened_at')->limit(10);
        }, 'transactions' => function ($q) {
            $q->orderByDesc('transaction_date')->limit(20);
        }]);

        return view('admin.erp.pos.cash-drawers.show', compact('cashDrawer'));
    }

    public function edit(CashDrawer $cashDrawer)
    {
        $locations = Location::where('is_active', true)->get(['_id', 'name', 'code']);
        $companies = Company::where('is_active', true)->get(['_id', 'name']);

        return view('admin.erp.pos.cash-drawers.edit', compact('cashDrawer', 'locations', 'companies'));
    }

    public function update(Request $request, CashDrawer $cashDrawer)
    {
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,_id',
            'location_id' => 'required|exists:locations,_id',
            'name' => 'required|string|max:100',
            'code' => 'required|string|max:50|unique:cash_drawers,code,' . $cashDrawer->_id . ',_id',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $validated['is_active'] ?? true;

        DB::beginTransaction();
        try {
            $cashDrawer->update($validated);
            DB::commit();

            return redirect()->route('admin.erp.pos.cash-drawers.show', $cashDrawer)
                ->with('success', 'Cash Drawer updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to update Cash Drawer: ' . $e->getMessage());
        }
    }

    public function destroy(CashDrawer $cashDrawer)
    {
        if ($cashDrawer->shifts()->exists() || $cashDrawer->transactions()->exists()) {
            return back()->with('error', 'Cannot delete cash drawer with existing shifts or transactions.');
        }

        $cashDrawer->delete();

        return redirect()->route('admin.erp.pos.cash-drawers.index')
            ->with('success', 'Cash Drawer deleted successfully.');
    }

    public function toggleStatus(Request $request, CashDrawer $cashDrawer)
    {
        $cashDrawer->update(['is_active' => !$cashDrawer->is_active]);

        return back()->with('success', 'Cash Drawer status updated.');
    }

    public function count(Request $request, CashDrawer $cashDrawer)
    {
        $validated = $request->validate([
            'counted_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $difference = $validated['counted_amount'] - $cashDrawer->current_balance;

        $cashDrawer->update([
            'last_counted_amount' => $validated['counted_amount'],
            'last_counted_at' => now(),
            'last_counted_by' => auth()->id(),
            'last_count_notes' => $validated['notes'],
        ]);

        return back()->with('success', "Cash counted. Difference: " . number_format($difference, 2));
    }
}
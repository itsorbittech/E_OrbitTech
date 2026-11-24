<?php

namespace App\Http\Controllers\Admin\Erp;

use App\Http\Controllers\Admin\BaseController;
use App\Models\Location;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class LocationController extends BaseController
{
    public function index(Request $request)
    {
        $query = Location::with('company')->orderBy('name');

        if ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $locations = $query->paginate(25)->withQueryString();
        $companies = Company::where('is_active', true)->get(['_id', 'name']);
        $types = ['warehouse', 'store', 'office', 'other'];

        return view('admin.erp.core.locations.index', compact('locations', 'companies', 'types'));
    }

    public function create()
    {
        $companies = Company::where('is_active', true)->get(['_id', 'name']);
        $types = ['warehouse', 'store', 'office', 'other'];

        return view('admin.erp.core.locations.create', compact('companies', 'types'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,_id',
            'code' => ['required', 'string', 'max:20', Rule::unique('locations', 'code')->where('company_id', $request->company_id)],
            'name' => 'required|string|max:255',
            'type' => 'required|in:warehouse,store,office,other',
            'address' => 'nullable|string|max:1000',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'manager_id' => 'nullable|exists:users,_id',
            'is_active' => 'boolean',
            'is_default' => 'boolean',
            'settings' => 'nullable|json',
        ]);

        $validated['is_active'] = $validated['is_active'] ?? true;
        $validated['is_default'] = $validated['is_default'] ?? false;

        // If this is set as default, unset other defaults for this company
        if ($validated['is_default']) {
            Location::where('company_id', $validated['company_id'])
                ->where('is_default', true)
                ->update(['is_default' => false]);
        }

        DB::beginTransaction();
        try {
            $location = Location::create($validated);
            DB::commit();

            return redirect()->route('admin.erp.core.locations.show', $location)
                ->with('success', 'Location created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to create Location: ' . $e->getMessage());
        }
    }

    public function show(Location $location)
    {
        $location->load(['company', 'manager', 'inventories.product', 'posDevices', 'cashDrawers']);

        return view('admin.erp.core.locations.show', compact('location'));
    }

    public function edit(Location $location)
    {
        $companies = Company::where('is_active', true)->get(['_id', 'name']);
        $types = ['warehouse', 'store', 'office', 'other'];

        return view('admin.erp.core.locations.edit', compact('location', 'companies', 'types'));
    }

    public function update(Request $request, Location $location)
    {
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,_id',
            'code' => ['required', 'string', 'max:20', Rule::unique('locations', 'code')->where('company_id', $request->company_id)->ignore($location->_id, '_id')],
            'name' => 'required|string|max:255',
            'type' => 'required|in:warehouse,store,office,other',
            'address' => 'nullable|string|max:1000',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'manager_id' => ['nullable', 'exists:users,_id'],
            'is_active' => 'boolean',
            'is_default' => 'boolean',
            'settings' => 'nullable|json',
        ]);

        $validated['is_active'] = $validated['is_active'] ?? true;
        $validated['is_default'] = $validated['is_default'] ?? false;

        // If this is set as default, unset other defaults for this company
        if ($validated['is_default']) {
            Location::where('company_id', $validated['company_id'])
                ->where('_id', '!=', $location->_id)
                ->where('is_default', true)
                ->update(['is_default' => false]);
        }

        DB::beginTransaction();
        try {
            $location->update($validated);
            DB::commit();

            return redirect()->route('admin.erp.core.locations.show', $location)
                ->with('success', 'Location updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to update Location: ' . $e->getMessage());
        }
    }

    public function destroy(Location $location)
    {
        if ($location->inventories()->exists() || $location->posDevices()->exists() || $location->cashDrawers()->exists()) {
            return back()->with('error', 'Cannot delete location with existing inventory, POS devices, or cash drawers.');
        }

        $location->delete();

        return redirect()->route('admin.erp.core.locations.index')
            ->with('success', 'Location deleted successfully.');
    }

    public function toggleStatus(Request $request, Location $location)
    {
        $location->update(['is_active' => !$location->is_active]);

        return back()->with('success', 'Location status updated.');
    }
}
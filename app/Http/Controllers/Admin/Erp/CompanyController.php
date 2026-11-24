<?php

namespace App\Http\Controllers\Admin\Erp;

use App\Http\Controllers\Admin\BaseController;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CompanyController extends BaseController
{
    public function index(Request $request)
    {
        $query = Company::orderBy('name');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $companies = $query->paginate(25)->withQueryString();

        return view('admin.erp.core.companies.index', compact('companies'));
    }

    public function create()
    {
        return view('admin.erp.core.companies.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:companies,code',
            'name' => 'required|string|max:255',
            'name_ur' => 'nullable|string|max:255',
            'legal_name' => 'nullable|string|max:255',
            'ntn' => 'nullable|string|max:50',
            'strn' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:1000',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'currency' => 'required|string|size:3',
            'timezone' => 'required|string|max:50',
            'date_format' => 'nullable|string|max:20',
            'fiscal_year_start' => 'nullable|integer|min:1|max:12',
            'logo' => 'nullable|image|max:2048',
            'is_active' => 'boolean',
            'settings' => 'nullable|json',
        ]);

        $validated['is_active'] = $validated['is_active'] ?? true;
        $validated['currency'] = $validated['currency'] ?? 'PKR';
        $validated['timezone'] = $validated['timezone'] ?? 'Asia/Karachi';
        $validated['date_format'] = $validated['date_format'] ?? 'd/m/Y';
        $validated['fiscal_year_start'] = $validated['fiscal_year_start'] ?? 7;

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('company-logos', 'public');
        }

        DB::beginTransaction();
        try {
            $company = Company::create($validated);
            DB::commit();

            return redirect()->route('admin.erp.core.companies.show', $company)
                ->with('success', 'Company created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to create Company: ' . $e->getMessage());
        }
    }

    public function show(Company $company)
    {
        $company->load(['locations', 'bankAccounts', 'users']);

        return view('admin.erp.core.companies.show', compact('company'));
    }

    public function edit(Company $company)
    {
        return view('admin.erp.core.companies.edit', compact('company'));
    }

    public function update(Request $request, Company $company)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('companies', 'code')->ignore($company->_id, '_id')],
            'name' => 'required|string|max:255',
            'name_ur' => 'nullable|string|max:255',
            'legal_name' => 'nullable|string|max:255',
            'ntn' => 'nullable|string|max:50',
            'strn' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:1000',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'currency' => 'required|string|size:3',
            'timezone' => 'required|string|max:50',
            'date_format' => 'nullable|string|max:20',
            'fiscal_year_start' => 'nullable|integer|min:1|max:12',
            'logo' => 'nullable|image|max:2048',
            'is_active' => 'boolean',
            'settings' => 'nullable|json',
        ]);

        $validated['is_active'] = $validated['is_active'] ?? true;

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('company-logos', 'public');
        }

        DB::beginTransaction();
        try {
            $company->update($validated);
            DB::commit();

            return redirect()->route('admin.erp.core.companies.show', $company)
                ->with('success', 'Company updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to update Company: ' . $e->getMessage());
        }
    }

    public function destroy(Company $company)
    {
        if ($company->locations()->exists() || $company->bankAccounts()->exists() || $company->users()->exists()) {
            return back()->with('error', 'Cannot delete company with existing locations, bank accounts, or users.');
        }

        $company->delete();

        return redirect()->route('admin.erp.core.companies.index')
            ->with('success', 'Company deleted successfully.');
    }

    public function toggleStatus(Request $request, Company $company)
    {
        $company->update(['is_active' => !$company->is_active]);

        return back()->with('success', 'Company status updated.');
    }
}
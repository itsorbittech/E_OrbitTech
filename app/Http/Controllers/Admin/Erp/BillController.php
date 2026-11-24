<?php

namespace App\Http\Controllers\Admin\Erp;

use App\Http\Controllers\Admin\BaseController;
use App\Models\Bill;
use App\Models\BillLine;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\Location;
use App\Models\Company;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BillController extends BaseController
{
    public function index(Request $request)
    {
        $query = Bill::with(['purchaseOrder.supplier', 'supplier', 'company', 'createdBy'])
            ->orderByDesc('created_at');

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('bill_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('bill_date', '<=', $request->date_to);
        }

        $bills = $query->paginate(25)->withQueryString();
        $suppliers = Supplier::where('is_active', true)->get(['_id', 'name', 'code']);
        $statuses = ['draft', 'pending', 'approved', 'paid', 'partially_paid', 'overdue', 'cancelled'];

        return view('admin.erp.purchasing.bills.index', compact('bills', 'suppliers', 'statuses'));
    }

    public function create(Request $request)
    {
        $purchaseOrderId = $request->get('po_id');
        $purchaseOrders = PurchaseOrder::with('supplier')
            ->whereIn('status', ['partial_received', 'received'])
            ->get(['_id', 'po_number', 'supplier_id']);

        if ($purchaseOrderId) {
            $purchaseOrders = $purchaseOrders->where('_id', $purchaseOrderId);
        }

        $suppliers = Supplier::where('is_active', true)->get(['_id', 'name', 'code']);
        $companies = Company::where('is_active', true)->get(['_id', 'name']);
        $accounts = Account::where('company_id', auth()->user()->company_id ?? Company::first()->_id)
            ->where('is_active', true)
            ->where('is_control', false)
            ->get(['_id', 'code', 'name', 'type']);

        return view('admin.erp.purchasing.bills.create', compact('purchaseOrders', 'suppliers', 'companies', 'accounts', 'purchaseOrderId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,_id',
            'supplier_id' => 'required|exists:suppliers,_id',
            'po_id' => 'nullable|exists:purchase_orders,_id',
            'bill_number' => 'required|string|max:50|unique:bills,bill_number',
            'bill_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:bill_date',
            'status' => 'required|in:draft,pending,approved,paid,partially_paid,overdue,cancelled',
            'currency' => 'required|string|size:3',
            'exchange_rate' => 'required|numeric|min:0.000001',
            'notes' => 'nullable|string',
            'lines' => 'required|array|min:1',
            'lines.*.description' => 'required|string|max:255',
            'lines.*.quantity' => 'required|numeric|min:0.01',
            'lines.*.unit_price' => 'required|numeric|min:0',
            'lines.*.discount_percent' => 'nullable|numeric|min:0|max:100',
            'lines.*.tax_percent' => 'nullable|numeric|min:0|max:100',
            'lines.*.account_id' => 'nullable|exists:accounts,_id',
        ]);

        DB::beginTransaction();
        try {
            $linesData = $validated['lines'];
            unset($validated['lines']);

            $subtotal = 0;
            $taxAmount = 0;
            $discountAmount = 0;

            foreach ($linesData as $line) {
                $lineSubtotal = $line['quantity'] * $line['unit_price'];
                $lineDiscount = $lineSubtotal * ($line['discount_percent'] ?? 0) / 100;
                $lineTaxable = $lineSubtotal - $lineDiscount;
                $lineTax = $lineTaxable * ($line['tax_percent'] ?? 0) / 100;

                $subtotal += $lineSubtotal;
                $discountAmount += $lineDiscount;
                $taxAmount += $lineTax;
            }

            $validated['subtotal'] = $subtotal;
            $validated['tax_amount'] = $taxAmount;
            $validated['discount_amount'] = $discountAmount;
            $validated['total_amount'] = $subtotal - $discountAmount + $taxAmount;
            $validated['created_by'] = auth()->id();

            $bill = Bill::create($validated);

            foreach ($linesData as $index => $line) {
                $lineSubtotal = $line['quantity'] * $line['unit_price'];
                $lineDiscount = $lineSubtotal * ($line['discount_percent'] ?? 0) / 100;
                $lineTaxable = $lineSubtotal - $lineDiscount;
                $lineTax = $lineTaxable * ($line['tax_percent'] ?? 0) / 100;

                BillLine::create([
                    'bill_id' => $bill->_id,
                    'sequence' => $index + 1,
                    'description' => $line['description'],
                    'quantity' => $line['quantity'],
                    'unit_price' => $line['unit_price'],
                    'discount_percent' => $line['discount_percent'] ?? 0,
                    'discount_amount' => $lineDiscount,
                    'tax_percent' => $line['tax_percent'] ?? 0,
                    'tax_amount' => $lineTax,
                    'line_total' => $lineTaxable + $lineTax,
                    'account_id' => $line['account_id'] ?? null,
                ]);
            }

            DB::commit();

            return redirect()->route('admin.erp.purchasing.bills.show', $bill)
                ->with('success', 'Bill created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to create Bill: ' . $e->getMessage());
        }
    }

    public function show(Bill $bill)
    {
        $bill->load(['purchaseOrder.supplier', 'supplier', 'company', 'createdBy', 'lines.account', 'payments.paymentMethod']);

        return view('admin.erp.purchasing.bills.show', compact('bill'));
    }

    public function edit(Bill $bill)
    {
        if (!in_array($bill->status, ['draft', 'pending'])) {
            return back()->with('error', 'Only draft or pending bills can be edited.');
        }

        $purchaseOrders = PurchaseOrder::with('supplier')
            ->whereIn('status', ['partial_received', 'received'])
            ->get(['_id', 'po_number', 'supplier_id']);
        $suppliers = Supplier::where('is_active', true)->get(['_id', 'name', 'code']);
        $companies = Company::where('is_active', true)->get(['_id', 'name']);
        $accounts = Account::where('company_id', $bill->company_id)
            ->where('is_active', true)
            ->where('is_control', false)
            ->get(['_id', 'code', 'name', 'type']);

        $bill->load('lines.account');

        return view('admin.erp.purchasing.bills.edit', compact('bill', 'purchaseOrders', 'suppliers', 'companies', 'accounts'));
    }

    public function update(Request $request, Bill $bill)
    {
        if (!in_array($bill->status, ['draft', 'pending'])) {
            return back()->with('error', 'Only draft or pending bills can be updated.');
        }

        $validated = $request->validate([
            'company_id' => 'required|exists:companies,_id',
            'supplier_id' => 'required|exists:suppliers,_id',
            'po_id' => 'nullable|exists:purchase_orders,_id',
            'bill_number' => 'required|string|max:50|unique:bills,bill_number,' . $bill->_id . ',_id',
            'bill_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:bill_date',
            'status' => 'required|in:draft,pending,approved,paid,partially_paid,overdue,cancelled',
            'currency' => 'required|string|size:3',
            'exchange_rate' => 'required|numeric|min:0.000001',
            'notes' => 'nullable|string',
            'lines' => 'required|array|min:1',
            'lines.*.description' => 'required|string|max:255',
            'lines.*.quantity' => 'required|numeric|min:0.01',
            'lines.*.unit_price' => 'required|numeric|min:0',
            'lines.*.discount_percent' => 'nullable|numeric|min:0|max:100',
            'lines.*.tax_percent' => 'nullable|numeric|min:0|max:100',
            'lines.*.account_id' => 'nullable|exists:accounts,_id',
        ]);

        DB::beginTransaction();
        try {
            $linesData = $validated['lines'];
            unset($validated['lines']);

            $subtotal = 0;
            $taxAmount = 0;
            $discountAmount = 0;

            foreach ($linesData as $line) {
                $lineSubtotal = $line['quantity'] * $line['unit_price'];
                $lineDiscount = $lineSubtotal * ($line['discount_percent'] ?? 0) / 100;
                $lineTaxable = $lineSubtotal - $lineDiscount;
                $lineTax = $lineTaxable * ($line['tax_percent'] ?? 0) / 100;

                $subtotal += $lineSubtotal;
                $discountAmount += $lineDiscount;
                $taxAmount += $lineTax;
            }

            $validated['subtotal'] = $subtotal;
            $validated['tax_amount'] = $taxAmount;
            $validated['discount_amount'] = $discountAmount;
            $validated['total_amount'] = $subtotal - $discountAmount + $taxAmount;

            $bill->update($validated);

            $bill->lines()->delete();

            foreach ($linesData as $index => $line) {
                $lineSubtotal = $line['quantity'] * $line['unit_price'];
                $lineDiscount = $lineSubtotal * ($line['discount_percent'] ?? 0) / 100;
                $lineTaxable = $lineSubtotal - $lineDiscount;
                $lineTax = $lineTaxable * ($line['tax_percent'] ?? 0) / 100;

                BillLine::create([
                    'bill_id' => $bill->_id,
                    'sequence' => $index + 1,
                    'description' => $line['description'],
                    'quantity' => $line['quantity'],
                    'unit_price' => $line['unit_price'],
                    'discount_percent' => $line['discount_percent'] ?? 0,
                    'discount_amount' => $lineDiscount,
                    'tax_percent' => $line['tax_percent'] ?? 0,
                    'tax_amount' => $lineTax,
                    'line_total' => $lineTaxable + $lineTax,
                    'account_id' => $line['account_id'] ?? null,
                ]);
            }

            DB::commit();

            return redirect()->route('admin.erp.purchasing.bills.show', $bill)
                ->with('success', 'Bill updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to update Bill: ' . $e->getMessage());
        }
    }

    public function destroy(Bill $bill)
    {
        if (!in_array($bill->status, ['draft', 'cancelled'])) {
            return back()->with('error', 'Only draft or cancelled bills can be deleted.');
        }

        $bill->lines()->delete();
        $bill->delete();

        return redirect()->route('admin.erp.purchasing.bills.index')
            ->with('success', 'Bill deleted successfully.');
    }

    public function approve(Request $request, Bill $bill)
    {
        if (!in_array($bill->status, ['draft', 'pending'])) {
            return back()->with('error', 'Only draft or pending bills can be approved.');
        }

        $bill->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Bill approved successfully.');
    }
}
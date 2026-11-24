<?php

namespace App\Http\Controllers\Admin\Erp;

use App\Http\Controllers\Admin\BaseController;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderLine;
use App\Models\Supplier;
use App\Models\Location;
use App\Models\Product;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PurchaseOrderController extends BaseController
{
    public function index(Request $request)
    {
        $query = PurchaseOrder::with(['supplier', 'location', 'company', 'approvedBy'])
            ->orderByDesc('created_at');

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('order_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('order_date', '<=', $request->date_to);
        }

        $purchaseOrders = $query->paginate(25)->withQueryString();
        $suppliers = Supplier::where('is_active', true)->get(['_id', 'name', 'code']);
        $statuses = ['draft', 'sent', 'confirmed', 'partial_received', 'received', 'cancelled'];

        return view('admin.erp.purchasing.purchase-orders.index', compact('purchaseOrders', 'suppliers', 'statuses'));
    }

    public function create()
    {
        $suppliers = Supplier::where('is_active', true)->get(['_id', 'name', 'code']);
        $locations = Location::where('is_active', true)->get(['_id', 'name', 'code']);
        $companies = Company::where('is_active', true)->get(['_id', 'name']);
        $products = Product::where('is_active', true)->get(['_id', 'name', 'sku', 'sale_price']);

        return view('admin.erp.purchasing.purchase-orders.create', compact('suppliers', 'locations', 'companies', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,_id',
            'supplier_id' => 'required|exists:suppliers,_id',
            'location_id' => 'required|exists:locations,_id',
            'order_date' => 'required|date',
            'required_date' => 'nullable|date|after_or_equal:order_date',
            'status' => 'required|in:draft,sent,confirmed,partial_received,received,cancelled',
            'currency' => 'required|string|size:3',
            'exchange_rate' => 'required|numeric|min:0.000001',
            'notes' => 'nullable|string',
            'lines' => 'required|array|min:1',
            'lines.*.product_id' => 'required|exists:products,_id',
            'lines.*.quantity' => 'required|numeric|min:0.01',
            'lines.*.unit_price' => 'required|numeric|min:0',
            'lines.*.discount_percent' => 'nullable|numeric|min:0|max:100',
            'lines.*.tax_percent' => 'nullable|numeric|min:0|max:100',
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

            $purchaseOrder = PurchaseOrder::create($validated);

            foreach ($linesData as $index => $line) {
                $lineSubtotal = $line['quantity'] * $line['unit_price'];
                $lineDiscount = $lineSubtotal * ($line['discount_percent'] ?? 0) / 100;
                $lineTaxable = $lineSubtotal - $lineDiscount;
                $lineTax = $lineTaxable * ($line['tax_percent'] ?? 0) / 100;

                PurchaseOrderLine::create([
                    'po_id' => $purchaseOrder->_id,
                    'product_id' => $line['product_id'],
                    'sequence' => $index + 1,
                    'quantity' => $line['quantity'],
                    'unit_price' => $line['unit_price'],
                    'discount_percent' => $line['discount_percent'] ?? 0,
                    'discount_amount' => $lineDiscount,
                    'tax_percent' => $line['tax_percent'] ?? 0,
                    'tax_amount' => $lineTax,
                    'line_total' => $lineTaxable + $lineTax,
                ]);
            }

            DB::commit();

            return redirect()->route('admin.erp.purchasing.purchase-orders.show', $purchaseOrder)
                ->with('success', 'Purchase Order created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to create Purchase Order: ' . $e->getMessage());
        }
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load(['supplier', 'location', 'company', 'approvedBy', 'lines.product', 'goodsReceipts', 'bills']);

        return view('admin.erp.purchasing.purchase-orders.show', compact('purchaseOrder'));
    }

    public function edit(PurchaseOrder $purchaseOrder)
    {
        if (!in_array($purchaseOrder->status, ['draft', 'sent'])) {
            return back()->with('error', 'Only draft or sent orders can be edited.');
        }

        $suppliers = Supplier::where('is_active', true)->get(['_id', 'name', 'code']);
        $locations = Location::where('is_active', true)->get(['_id', 'name', 'code']);
        $companies = Company::where('is_active', true)->get(['_id', 'name']);
        $products = Product::where('is_active', true)->get(['_id', 'name', 'sku', 'sale_price']);

        $purchaseOrder->load('lines.product');

        return view('admin.erp.purchasing.purchase-orders.edit', compact('purchaseOrder', 'suppliers', 'locations', 'companies', 'products'));
    }

    public function update(Request $request, PurchaseOrder $purchaseOrder)
    {
        if (!in_array($purchaseOrder->status, ['draft', 'sent'])) {
            return back()->with('error', 'Only draft or sent orders can be updated.');
        }

        $validated = $request->validate([
            'company_id' => 'required|exists:companies,_id',
            'supplier_id' => 'required|exists:suppliers,_id',
            'location_id' => 'required|exists:locations,_id',
            'order_date' => 'required|date',
            'required_date' => 'nullable|date|after_or_equal:order_date',
            'status' => 'required|in:draft,sent,confirmed,partial_received,received,cancelled',
            'currency' => 'required|string|size:3',
            'exchange_rate' => 'required|numeric|min:0.000001',
            'notes' => 'nullable|string',
            'lines' => 'required|array|min:1',
            'lines.*.product_id' => 'required|exists:products,_id',
            'lines.*.quantity' => 'required|numeric|min:0.01',
            'lines.*.unit_price' => 'required|numeric|min:0',
            'lines.*.discount_percent' => 'nullable|numeric|min:0|max:100',
            'lines.*.tax_percent' => 'nullable|numeric|min:0|max:100',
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

            $purchaseOrder->update($validated);

            $purchaseOrder->lines()->delete();

            foreach ($linesData as $index => $line) {
                $lineSubtotal = $line['quantity'] * $line['unit_price'];
                $lineDiscount = $lineSubtotal * ($line['discount_percent'] ?? 0) / 100;
                $lineTaxable = $lineSubtotal - $lineDiscount;
                $lineTax = $lineTaxable * ($line['tax_percent'] ?? 0) / 100;

                PurchaseOrderLine::create([
                    'po_id' => $purchaseOrder->_id,
                    'product_id' => $line['product_id'],
                    'sequence' => $index + 1,
                    'quantity' => $line['quantity'],
                    'unit_price' => $line['unit_price'],
                    'discount_percent' => $line['discount_percent'] ?? 0,
                    'discount_amount' => $lineDiscount,
                    'tax_percent' => $line['tax_percent'] ?? 0,
                    'tax_amount' => $lineTax,
                    'line_total' => $lineTaxable + $lineTax,
                ]);
            }

            DB::commit();

            return redirect()->route('admin.erp.purchasing.purchase-orders.show', $purchaseOrder)
                ->with('success', 'Purchase Order updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to update Purchase Order: ' . $e->getMessage());
        }
    }

    public function destroy(PurchaseOrder $purchaseOrder)
    {
        if (!in_array($purchaseOrder->status, ['draft', 'cancelled'])) {
            return back()->with('error', 'Only draft or cancelled orders can be deleted.');
        }

        $purchaseOrder->lines()->delete();
        $purchaseOrder->delete();

        return redirect()->route('admin.erp.purchasing.purchase-orders.index')
            ->with('success', 'Purchase Order deleted successfully.');
    }

    public function approve(Request $request, PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status !== 'draft') {
            return back()->with('error', 'Only draft orders can be approved.');
        }

        $purchaseOrder->update([
            'status' => 'confirmed',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Purchase Order approved successfully.');
    }

    public function send(Request $request, PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status !== 'draft') {
            return back()->with('error', 'Only draft orders can be sent.');
        }

        $purchaseOrder->update(['status' => 'sent']);

        return back()->with('success', 'Purchase Order sent to supplier.');
    }

    public function cancel(Request $request, PurchaseOrder $purchaseOrder)
    {
        if (in_array($purchaseOrder->status, ['received', 'cancelled'])) {
            return back()->with('error', 'Cannot cancel this order.');
        }

        $purchaseOrder->update(['status' => 'cancelled']);

        return back()->with('success', 'Purchase Order cancelled.');
    }
}
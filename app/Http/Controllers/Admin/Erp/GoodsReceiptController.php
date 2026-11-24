<?php

namespace App\Http\Controllers\Admin\Erp;

use App\Http\Controllers\Admin\BaseController;
use App\Models\GoodsReceipt;
use App\Models\GoodsReceiptLine;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderLine;
use App\Models\Supplier;
use App\Models\Location;
use App\Models\Product;
use App\Models\Company;
use App\Models\Batch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GoodsReceiptController extends BaseController
{
    public function index(Request $request)
    {
        $query = GoodsReceipt::with(['purchaseOrder.supplier', 'location', 'company', 'receivedBy'])
            ->orderByDesc('created_at');

        if ($request->filled('supplier_id')) {
            $query->whereHas('purchaseOrder', function ($q) use ($request) {
                $q->where('supplier_id', $request->supplier_id);
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('receipt_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('receipt_date', '<=', $request->date_to);
        }

        $goodsReceipts = $query->paginate(25)->withQueryString();
        $suppliers = Supplier::where('is_active', true)->get(['_id', 'name', 'code']);
        $statuses = ['draft', 'partial', 'completed', 'cancelled'];

        return view('admin.erp.purchasing.goods-receipts.index', compact('goodsReceipts', 'suppliers', 'statuses'));
    }

    public function create(Request $request)
    {
        $purchaseOrderId = $request->get('po_id');
        $purchaseOrders = PurchaseOrder::with('supplier')
            ->whereIn('status', ['confirmed', 'partial_received'])
            ->get(['_id', 'po_number', 'supplier_id']);

        if ($purchaseOrderId) {
            $purchaseOrders = $purchaseOrders->where('_id', $purchaseOrderId);
        }

        $locations = Location::where('is_active', true)->get(['_id', 'name', 'code']);
        $companies = Company::where('is_active', true)->get(['_id', 'name']);

        return view('admin.erp.purchasing.goods-receipts.create', compact('purchaseOrders', 'locations', 'companies', 'purchaseOrderId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,_id',
            'po_id' => 'required|exists:purchase_orders,_id',
            'location_id' => 'required|exists:locations,_id',
            'receipt_date' => 'required|date',
            'status' => 'required|in:draft,partial,completed,cancelled',
            'notes' => 'nullable|string',
            'lines' => 'required|array|min:1',
            'lines.*.po_line_id' => 'required|exists:purchase_order_lines,_id',
            'lines.*.quantity' => 'required|numeric|min:0.01',
            'lines.*.batch_number' => 'nullable|string|max:100',
            'lines.*.expiry_date' => 'nullable|date|after:receipt_date',
        ]);

        DB::beginTransaction();
        try {
            $purchaseOrder = PurchaseOrder::findOrFail($validated['po_id']);
            $linesData = $validated['lines'];
            unset($validated['lines']);

            $goodsReceipt = GoodsReceipt::create(array_merge($validated, [
                'supplier_id' => $purchaseOrder->supplier_id,
                'grn_number' => 'GRN-' . now()->format('Ymd') . '-' . str_pad(GoodsReceipt::whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT),
                'received_by' => auth()->id(),
            ]));

            $allLinesReceived = true;
            $anyLineReceived = false;

            foreach ($linesData as $index => $line) {
                $poLine = PurchaseOrderLine::findOrFail($line['po_line_id']);

                $receivedQty = $line['quantity'];
                $totalReceived = $poLine->goodsReceiptLines()->sum('quantity') + $receivedQty;

                if ($totalReceived > $poLine->quantity) {
                    throw new \Exception("Received quantity exceeds ordered quantity for line {$poLine->sequence}.");
                }

                $goodsReceiptLine = GoodsReceiptLine::create([
                    'grn_id' => $goodsReceipt->_id,
                    'po_line_id' => $poLine->_id,
                    'product_id' => $poLine->product_id,
                    'sequence' => $index + 1,
                    'quantity' => $receivedQty,
                    'unit_price' => $poLine->unit_price,
                    'discount_percent' => $poLine->discount_percent,
                    'tax_percent' => $poLine->tax_percent,
                    'batch_number' => $line['batch_number'] ?? null,
                    'expiry_date' => $line['expiry_date'] ?? null,
                ]);

                if ($line['batch_number'] || $line['expiry_date']) {
                    Batch::create([
                        'company_id' => $validated['company_id'],
                        'product_id' => $poLine->product_id,
                        'batch_number' => $line['batch_number'] ?? 'BATCH-' . $goodsReceiptLine->_id,
                        'expiry_date' => $line['expiry_date'],
                        'quantity' => $receivedQty,
                        'received_date' => $validated['receipt_date'],
                        'cost_price' => $poLine->unit_price,
                        'grn_line_id' => $goodsReceiptLine->_id,
                    ]);
                }

                $anyLineReceived = true;
                if ($totalReceived < $poLine->quantity) {
                    $allLinesReceived = false;
                }
            }

            if ($anyLineReceived) {
                $purchaseOrder->update([
                    'status' => $allLinesReceived ? 'received' : 'partial_received',
                ]);
            }

            DB::commit();

            return redirect()->route('admin.erp.purchasing.goods-receipts.show', $goodsReceipt)
                ->with('success', 'Goods Receipt created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to create Goods Receipt: ' . $e->getMessage());
        }
    }

    public function show(GoodsReceipt $goodsReceipt)
    {
        $goodsReceipt->load(['purchaseOrder.supplier', 'location', 'company', 'receivedBy', 'lines.poLine.product', 'lines.batch']);

        return view('admin.erp.purchasing.goods-receipts.show', compact('goodsReceipt'));
    }

    public function edit(GoodsReceipt $goodsReceipt)
    {
        if (!in_array($goodsReceipt->status, ['draft', 'partial'])) {
            return back()->with('error', 'Only draft or partial receipts can be edited.');
        }

        $purchaseOrders = PurchaseOrder::with('supplier')
            ->whereIn('status', ['confirmed', 'partial_received'])
            ->get(['_id', 'po_number', 'supplier_id']);
        $locations = Location::where('is_active', true)->get(['_id', 'name', 'code']);
        $companies = Company::where('is_active', true)->get(['_id', 'name']);

        $goodsReceipt->load('lines.poLine.product');

        return view('admin.erp.purchasing.goods-receipts.edit', compact('goodsReceipt', 'purchaseOrders', 'locations', 'companies'));
    }

    public function update(Request $request, GoodsReceipt $goodsReceipt)
    {
        if (!in_array($goodsReceipt->status, ['draft', 'partial'])) {
            return back()->with('error', 'Only draft or partial receipts can be updated.');
        }

        $validated = $request->validate([
            'company_id' => 'required|exists:companies,_id',
            'po_id' => 'required|exists:purchase_orders,_id',
            'location_id' => 'required|exists:locations,_id',
            'receipt_date' => 'required|date',
            'status' => 'required|in:draft,partial,completed,cancelled',
            'notes' => 'nullable|string',
            'lines' => 'required|array|min:1',
            'lines.*.po_line_id' => 'required|exists:purchase_order_lines,_id',
            'lines.*.quantity' => 'required|numeric|min:0.01',
            'lines.*.batch_number' => 'nullable|string|max:100',
            'lines.*.expiry_date' => 'nullable|date|after:receipt_date',
        ]);

        DB::beginTransaction();
        try {
            $purchaseOrder = PurchaseOrder::findOrFail($validated['po_id']);
            $linesData = $validated['lines'];
            unset($validated['lines']);

            $goodsReceipt->update(array_merge($validated, [
                'supplier_id' => $purchaseOrder->supplier_id,
            ]));

            $goodsReceipt->lines()->delete();

            $allLinesReceived = true;
            $anyLineReceived = false;

            foreach ($linesData as $index => $line) {
                $poLine = PurchaseOrderLine::findOrFail($line['po_line_id']);

                $receivedQty = $line['quantity'];
                $totalReceived = $poLine->goodsReceiptLines()
                    ->where('grn_id', '!=', $goodsReceipt->_id)
                    ->sum('quantity') + $receivedQty;

                if ($totalReceived > $poLine->quantity) {
                    throw new \Exception("Received quantity exceeds ordered quantity for line {$poLine->sequence}.");
                }

                $goodsReceiptLine = GoodsReceiptLine::create([
                    'grn_id' => $goodsReceipt->_id,
                    'po_line_id' => $poLine->_id,
                    'product_id' => $poLine->product_id,
                    'sequence' => $index + 1,
                    'quantity' => $receivedQty,
                    'unit_price' => $poLine->unit_price,
                    'discount_percent' => $poLine->discount_percent,
                    'tax_percent' => $poLine->tax_percent,
                    'batch_number' => $line['batch_number'] ?? null,
                    'expiry_date' => $line['expiry_date'] ?? null,
                ]);

                if ($line['batch_number'] || $line['expiry_date']) {
                    Batch::create([
                        'company_id' => $validated['company_id'],
                        'product_id' => $poLine->product_id,
                        'batch_number' => $line['batch_number'] ?? 'BATCH-' . $goodsReceiptLine->_id,
                        'expiry_date' => $line['expiry_date'],
                        'quantity' => $receivedQty,
                        'received_date' => $validated['receipt_date'],
                        'cost_price' => $poLine->unit_price,
                        'grn_line_id' => $goodsReceiptLine->_id,
                    ]);
                }

                $anyLineReceived = true;
                if ($totalReceived < $poLine->quantity) {
                    $allLinesReceived = false;
                }
            }

            if ($anyLineReceived) {
                $purchaseOrder->update([
                    'status' => $allLinesReceived ? 'received' : 'partial_received',
                ]);
            }

            DB::commit();

            return redirect()->route('admin.erp.purchasing.goods-receipts.show', $goodsReceipt)
                ->with('success', 'Goods Receipt updated successfully.');
        } catch (\Exception $e) {
            DB::roll Back();
            return back()->withInput()->with('error', 'Failed to update Goods Receipt: ' . $e->getMessage());
        }
    }

    public function destroy(GoodsReceipt $goodsReceipt)
    {
        if (!in_array($goodsReceipt->status, ['draft', 'cancelled'])) {
            return back()->with('error', 'Only draft or cancelled receipts can be deleted.');
        }

        $goodsReceipt->lines()->delete();
        $goodsReceipt->delete();

        return redirect()->route('admin.erp.purchasing.goods-receipts.index')
            ->with('success', 'Goods Receipt deleted successfully.');
    }

    public function getPoLines(Request $request)
    {
        $poId = $request->get('po_id');
        $po = PurchaseOrder::with('lines.product')->findOrFail($poId);

        $lines = $po->lines->map(function ($line) {
            $received = $line->goodsReceiptLines()->sum('quantity');
            return [
                'id' => $line->_id,
                'sequence' => $line->sequence,
                'product' => $line->product,
                'ordered' => $line->quantity,
                'received' => $received,
                'remaining' => $line->quantity - $received,
                'unit_price' => $line->unit_price,
                'discount_percent' => $line->discount_percent,
                'tax_percent' => $line->tax_percent,
            ];
        })->filter(function ($line) {
            return $line['remaining'] > 0;
        })->values();

        return response()->json($lines);
    }
}
<?php

namespace App\Http\Controllers\Admin\Erp;

use App\Http\Controllers\Admin\BaseController;
use App\Models\Invoice;
use App\Models\InvoiceLine;
use App\Models\Order;
use App\Models\DeliveryNote;
use App\Models\Customer;
use App\Models\Company;
use App\Models\Account;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InvoiceController extends BaseController
{
    public function index(Request $request)
    {
        $query = Invoice::with(['customer', 'order', 'company', 'createdBy'])
            ->orderByDesc('created_at');

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('invoice_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('invoice_date', '<=', $request->date_to);
        }

        $invoices = $query->paginate(25)->withQueryString();
        $customers = Customer::where('is_active', true)->get(['_id', 'name', 'email']);
        $statuses = ['draft', 'sent', 'paid', 'partially_paid', 'overdue', 'cancelled', 'refunded'];

        return view('admin.erp.sales.invoices.index', compact('invoices', 'customers', 'statuses'));
    }

    public function create(Request $request)
    {
        $orderId = $request->get('order_id');
        $dnId = $request->get('dn_id');

        $orders = Order::with('customer')
            ->where('order_type', 'sales')
            ->whereIn('status', ['shipped', 'delivered'])
            ->get(['_id', 'order_number', 'customer_id']);

        if ($orderId) {
            $orders = $orders->where('_id', $orderId);
        }

        $deliveryNotes = DeliveryNote::with('order.customer')
            ->where('status', 'delivered')
            ->get(['_id', 'dn_number', 'order_id']);

        if ($dnId) {
            $deliveryNotes = $deliveryNotes->where('_id', $dnId);
        }

        $customers = Customer::where('is_active', true)->get(['_id', 'name', 'email']);
        $companies = Company::where('is_active', true)->get(['_id', 'name']);
        $accounts = Account::where('company_id', auth()->user()->company_id ?? Company::first()->_id)
            ->where('is_active', true)
            ->where('is_control', false)
            ->get(['_id', 'code', 'name', 'type']);
        $paymentMethods = PaymentMethod::where('is_active', true)->get(['_id', 'name', 'code']);

        return view('admin.erp.sales.invoices.create', compact('orders', 'deliveryNotes', 'customers', 'companies', 'accounts', 'paymentMethods', 'orderId', 'dnId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,_id',
            'customer_id' => 'required|exists:customers,_id',
            'order_id' => 'nullable|exists:orders,_id',
            'dn_id' => 'nullable|exists:delivery_notes,_id',
            'invoice_number' => 'required|string|max:50|unique:invoices,invoice_number',
            'invoice_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:invoice_date',
            'status' => 'required|in:draft,sent,paid,partially_paid,overdue,cancelled,refunded',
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
            $validated['paid_amount'] = 0;
            $validated['balance_amount'] = $subtotal - $discountAmount + $taxAmount;
            $validated['created_by'] = auth()->id();

            $invoice = Invoice::create($validated);

            foreach ($linesData as $index => $line) {
                $lineSubtotal = $line['quantity'] * $line['unit_price'];
                $lineDiscount = $lineSubtotal * ($line['discount_percent'] ?? 0) / 100;
                $lineTaxable = $lineSubtotal - $lineDiscount;
                $lineTax = $lineTaxable * ($line['tax_percent'] ?? 0) / 100;

                InvoiceLine::create([
                    'invoice_id' => $invoice->_id,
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

            return redirect()->route('admin.erp.sales.invoices.show', $invoice)
                ->with('success', 'Invoice created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to create Invoice: ' . $e->getMessage());
        }
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['customer', 'order', 'deliveryNote', 'company', 'createdBy', 'lines.account', 'payments.paymentMethod', 'creditNotes']);

        return view('admin.erp.sales.invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        if (!in_array($invoice->status, ['draft', 'sent'])) {
            return back()->with('error', 'Only draft or sent invoices can be edited.');
        }

        $orders = Order::with('customer')
            ->where('order_type', 'sales')
            ->whereIn('status', ['shipped', 'delivered'])
            ->get(['_id', 'order_number', 'customer_id']);
        $deliveryNotes = DeliveryNote::with('order.customer')
            ->where('status', 'delivered')
            ->get(['_id', 'dn_number', 'order_id']);
        $customers = Customer::where('is_active', true)->get(['_id', 'name', 'email']);
        $companies = Company::where('is_active', true)->get(['_id', 'name']);
        $accounts = Account::where('company_id', $invoice->company_id)
            ->where('is_active', true)
            ->where('is_control', false)
            ->get(['_id', 'code', 'name', 'type']);
        $paymentMethods = PaymentMethod::where('is_active', true)->get(['_id', 'name', 'code']);

        $invoice->load('lines.account');

        return view('admin.erp.sales.invoices.edit', compact('invoice', 'orders', 'deliveryNotes', 'customers', 'companies', 'accounts', 'paymentMethods'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        if (!in_array($invoice->status, ['draft', 'sent'])) {
            return back()->with('error', 'Only draft or sent invoices can be updated.');
        }

        $validated = $request->validate([
            'company_id' => 'required|exists:companies,_id',
            'customer_id' => 'required|exists:customers,_id',
            'order_id' => 'nullable|exists:orders,_id',
            'dn_id' => 'nullable|exists:delivery_notes,_id',
            'invoice_number' => 'required|string|max:50|unique:invoices,invoice_number,' . $invoice->_id . ',_id',
            'invoice_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:invoice_date',
            'status' => 'required|in:draft,sent,paid,partially_paid,overdue,cancelled,refunded',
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
            $validated['balance_amount'] = $validated['total_amount'] - $invoice->paid_amount;

            $invoice->update($validated);

            $invoice->lines()->delete();

            foreach ($linesData as $index => $line) {
                $lineSubtotal = $line['quantity'] * $line['unit_price'];
                $lineDiscount = $lineSubtotal * ($line['discount_percent'] ?? 0) / 100;
                $lineTaxable = $lineSubtotal - $lineDiscount;
                $lineTax = $lineTaxable * ($line['tax_percent'] ?? 0) / 100;

                InvoiceLine::create([
                    'invoice_id' => $invoice->_id,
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

            return redirect()->route('admin.erp.sales.invoices.show', $invoice)
                ->with('success', 'Invoice updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to update Invoice: ' . $e->getMessage());
        }
    }

    public function destroy(Invoice $invoice)
    {
        if (!in_array($invoice->status, ['draft', 'cancelled'])) {
            return back()->with('error', 'Only draft or cancelled invoices can be deleted.');
        }

        $invoice->lines()->delete();
        $invoice->delete();

        return redirect()->route('admin.erp.sales.invoices.index')
            ->with('success', 'Invoice deleted successfully.');
    }

    public function send(Request $request, Invoice $invoice)
    {
        if ($invoice->status !== 'draft') {
            return back()->with('error', 'Only draft invoices can be sent.');
        }

        $invoice->update(['status' => 'sent', 'sent_at' => now()]);

        return back()->with('success', 'Invoice sent to customer.');
    }

    public function recordPayment(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'payment_method_id' => 'required|exists:payment_methods,_id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        if ($validated['amount'] > $invoice->balance_amount) {
            return back()->with('error', 'Payment amount exceeds invoice balance.');
        }

        DB::beginTransaction();
        try {
            // Create payment record
            \App\Models\Payment::create([
                'company_id' => $invoice->company_id,
                'invoice_id' => $invoice->_id,
                'customer_id' => $invoice->customer_id,
                'payment_method_id' => $validated['payment_method_id'],
                'payment_type' => 'receivable',
                'payment_date' => $validated['payment_date'],
                'amount' => $validated['amount'],
                'currency' => $invoice->currency,
                'exchange_rate' => $invoice->exchange_rate,
                'reference' => $validated['reference'],
                'notes' => $validated['notes'],
                'status' => 'completed',
                'created_by' => auth()->id(),
            ]);

            $newPaid = $invoice->paid_amount + $validated['amount'];
            $newBalance = $invoice->total_amount - $newPaid;

            $invoice->update([
                'paid_amount' => $newPaid,
                'balance_amount' => $newBalance,
                'status' => $newBalance <= 0 ? 'paid' : 'partially_paid',
            ]);

            DB::commit();

            return back()->with('success', 'Payment recorded successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to record payment: ' . $e->getMessage());
        }
    }
}
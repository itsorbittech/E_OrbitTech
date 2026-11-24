@extends('admin.layouts.app')

@section('title', 'Edit Purchase Order: ' . $purchaseOrder->po_number)

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Edit Purchase Order</h1>
        <p class="text-gray-400 mt-1">{{ $purchaseOrder->po_number }}</p>
    </div>
    <a href="{{ route('admin.erp.purchasing.purchase-orders.show', $purchaseOrder) }}"
       class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Back to Details
    </a>
</div>

<form method="POST" action="{{ route('admin.erp.purchasing.purchase-orders.update', $purchaseOrder) }}" class="space-y-6" id="po-form">
    @csrf
    @method('PUT')

    {{-- Header Information --}}
    <div class="bg-[var(--color-ink)] rounded-xl border border-gray-800 p-6">
        <h2 class="text-lg font-semibold text-white mb-4">Header Information</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Company <span class="text-red-500">*</span></label>
                <select name="company_id" required class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
                    @foreach($companies as $company)
                        <option value="{{ $company->_id }}" {{ $purchaseOrder->company_id == $company->_id ? 'selected' : '' }}>
                            {{ $company->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Supplier <span class="text-red-500">*</span></label>
                <select name="supplier_id" required class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
                    <option value="">Select Supplier</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->_id }}" {{ $purchaseOrder->supplier_id == $supplier->_id ? 'selected' : '' }}>
                            {{ $supplier->name }} ({{ $supplier->code }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Location <span class="text-red-500">*</span></label>
                <select name="location_id" required class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
                    <option value="">Select Location</option>
                    @foreach($locations as $location)
                        <option value="{{ $location->_id }}" {{ $purchaseOrder->location_id == $location->_id ? 'selected' : '' }}>
                            {{ $location->name }} ({{ $location->code }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Currency <span class="text-red-500">*</span></label>
                <select name="currency" required class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
                    <option value="PKR" {{ $purchaseOrder->currency == 'PKR' ? 'selected' : '' }}>PKR</option>
                    <option value="USD" {{ $purchaseOrder->currency == 'USD' ? 'selected' : '' }}>USD</option>
                    <option value="EUR" {{ $purchaseOrder->currency == 'EUR' ? 'selected' : '' }}>EUR</option>
                    <option value="GBP" {{ $purchaseOrder->currency == 'GBP' ? 'selected' : '' }}>GBP</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Order Date <span class="text-red-500">*</span></label>
                <input type="date" name="order_date" required value="{{ $purchaseOrder->order_date?->format('Y-m-d') }}" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Required Date</label>
                <input type="date" name="required_date" value="{{ $purchaseOrder->required_date?->format('Y-m-d') }}" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Status <span class="text-red-500">*</span></label>
                <select name="status" required class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
                    <option value="draft" {{ $purchaseOrder->status == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="sent" {{ $purchaseOrder->status == 'sent' ? 'selected' : '' }}>Sent</option>
                    <option value="confirmed" {{ $purchaseOrder->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="partial_received" {{ $purchaseOrder->status == 'partial_received' ? 'selected' : '' }}>Partial Received</option>
                    <option value="received" {{ $purchaseOrder->status == 'received' ? 'selected' : '' }}>Received</option>
                    <option value="cancelled" {{ $purchaseOrder->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Exchange Rate <span class="text-red-500">*</span></label>
                <input type="number" name="exchange_rate" required step="0.000001" min="0.000001" value="{{ $purchaseOrder->exchange_rate }}" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
            </div>
        </div>
        <div class="mt-4">
            <label class="block text-sm font-medium text-gray-300 mb-1">Notes</label>
            <textarea name="notes" rows="3" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">{{ $purchaseOrder->notes }}</textarea>
        </div>
    </div>

    {{-- Line Items --}}
    <div class="bg-[var(--color-ink)] rounded-xl border border-gray-800 p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-white">Line Items</h2>
            <button type="button" id="add-line-btn" class="bg-[var(--color-red)] hover:bg-[var(--color-red)]/90 text-white px-3 py-1.5 rounded-lg text-sm font-medium transition-colors flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Line
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full" id="lines-table">
                <thead class="bg-gray-900/50 border-b border-gray-800">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider w-8">#</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Product</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Qty</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Unit Price</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Disc %</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Tax %</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Line Total</th>
                        <th class="px-3 py-2 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider w-12"></th>
                    </tr>
                </thead>
                <tbody id="lines-body">
                    @foreach($purchaseOrder->lines as $index => $line)
                        <tr class="border-b border-gray-800 line-row">
                            <td class="px-3 py-2 text-gray-400 line-number">{{ $index + 1 }}</td>
                            <td class="px-3 py-2">
                                <select name="lines[][product_id]" required class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent product-select">
                                    <option value="">Select Product</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->_id }}" data-price="{{ $product->sale_price }}" {{ $line->product_id == $product->_id ? 'selected' : '' }}>
                                            {{ $product->name }} ({{ $product->sku }})
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="px-3 py-2">
                                <input type="number" name="lines[][quantity]" required step="0.01" min="0.01" value="{{ $line->quantity }}" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent qty-input" onchange="calculateTotals()">
                            </td>
                            <td class="px-3 py-2">
                                <input type="number" name="lines[][unit_price]" required step="0.01" min="0" value="{{ $line->unit_price }}" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent price-input" onchange="calculateTotals()">
                            </td>
                            <td class="px-3 py-2">
                                <input type="number" name="lines[][discount_percent]" step="0.01" min="0" max="100" value="{{ $line->discount_percent }}" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent disc-input" onchange="calculateTotals()">
                            </td>
                            <td class="px-3 py-2">
                                <input type="number" name="lines[][tax_percent]" step="0.01" min="0" max="100" value="{{ $line->tax_percent }}" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent tax-input" onchange="calculateTotals()">
                            </td>
                            <td class="px-3 py-2 font-mono text-white line-total">{{ number_format($line->line_total, 2) }}</td>
                            <td class="px-3 py-2 text-right">
                                <button type="button" class="text-red-400 hover:text-red-300 transition-colors remove-line" title="Remove">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Totals --}}
        <div class="mt-6 flex justify-end">
            <div class="w-full max-w-xs bg-gray-900/50 rounded-lg p-4 border border-gray-800">
                <div class="flex justify-between text-gray-300 mb-2">
                    <span>Subtotal:</span>
                    <span class="font-mono font-medium text-white" id="subtotal-display">0.00</span>
                </div>
                <div class="flex justify-between text-gray-300 mb-2">
                    <span>Discount:</span>
                    <span class="font-mono font-medium text-white" id="discount-display">0.00</span>
                </div>
                <div class="flex justify-between text-gray-300 mb-2">
                    <span>Tax:</span>
                    <span class="font-mono font-medium text-white" id="tax-display">0.00</span>
                </div>
                <div class="flex justify-between text-white font-bold text-lg border-t border-gray-800 pt-2">
                    <span>Total:</span>
                    <span class="font-mono text-[var(--color-gold)]" id="total-display">0.00</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="flex justify-end gap-3 pt-4 border-t border-gray-800">
        <a href="{{ route('admin.erp.purchasing.purchase-orders.show', $purchaseOrder) }}" class="bg-gray-700 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg font-medium transition-colors">
            Cancel
        </a>
        <button type="submit" class="bg-[var(--color-red)] hover:bg-[var(--color-red)]/90 text-white px-6 py-2.5 rounded-lg font-medium transition-colors flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            Update Purchase Order
        </button>
    </div>
</form>

{{-- Line Item Template --}}
<template id="line-template">
    <tr class="border-b border-gray-800 line-row">
        <td class="px-3 py-2 text-gray-400 line-number">1</td>
        <td class="px-3 py-2">
            <select name="lines[][product_id]" required class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent product-select">
                <option value="">Select Product</option>
                @foreach($products as $product)
                    <option value="{{ $product->_id }}" data-price="{{ $product->sale_price }}">
                        {{ $product->name }} ({{ $product->sku }})
                    </option>
                @endforeach
            </select>
        </td>
        <td class="px-3 py-2">
            <input type="number" name="lines[][quantity]" required step="0.01" min="0.01" value="1" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent qty-input" onchange="calculateTotals()">
        </td>
        <td class="px-3 py-2">
            <input type="number" name="lines[][unit_price]" required step="0.01" min="0" value="0" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent price-input" onchange="calculateTotals()">
        </td>
        <td class="px-3 py-2">
            <input type="number" name="lines[][discount_percent]" step="0.01" min="0" max="100" value="0" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent disc-input" onchange="calculateTotals()">
        </td>
        <td class="px-3 py-2">
            <input type="number" name="lines[][tax_percent]" step="0.01" min="0" max="100" value="0" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent tax-input" onchange="calculateTotals()">
        </td>
        <td class="px-3 py-2 font-mono text-white line-total">0.00</td>
        <td class="px-3 py-2 text-right">
            <button type="button" class="text-red-400 hover:text-red-300 transition-colors remove-line" title="Remove">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </td>
    </tr>
</template>

@push('scripts')
<script>
    let lineCounter = document.querySelectorAll('#lines-body .line-row').length;

    function addLine() {
        const template = document.getElementById('line-template');
        const clone = template.content.cloneNode(true);
        const row = clone.querySelector('tr');
        
        lineCounter++;
        row.querySelector('.line-number').textContent = lineCounter;
        
        // Add event listeners
        row.querySelector('.remove-line').addEventListener('click', function() {
            if (document.querySelectorAll('#lines-body .line-row').length <= 1) {
                alert('At least one line item is required.');
                return;
            }
            row.remove();
            updateLineNumbers();
            calculateTotals();
        });
        
        // Product select change - auto-fill price
        row.querySelector('.product-select').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const price = selectedOption.dataset.price;
            if (price) {
                row.querySelector('.price-input').value = price;
                calculateTotals();
            }
        });
        
        document.getElementById('lines-body').appendChild(row);
    }

    function updateLineNumbers() {
        document.querySelectorAll('#lines-body .line-row').forEach((row, index) => {
            row.querySelector('.line-number').textContent = index + 1;
        });
    }

    function calculateTotals() {
        let subtotal = 0;
        let discountTotal = 0;
        let taxTotal = 0;
        
        document.querySelectorAll('#lines-body .line-row').forEach(row => {
            const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
            const price = parseFloat(row.querySelector('.price-input').value) || 0;
            const disc = parseFloat(row.querySelector('.disc-input').value) || 0;
            const tax = parseFloat(row.querySelector('.tax-input').value) || 0;
            
            const lineSubtotal = qty * price;
            const lineDiscount = lineSubtotal * disc / 100;
            const lineTaxable = lineSubtotal - lineDiscount;
            const lineTax = lineTaxable * tax / 100;
            const lineTotal = lineTaxable + lineTax;
            
            row.querySelector('.line-total').textContent = lineTotal.toFixed(2);
            
            subtotal += lineSubtotal;
            discountTotal += lineDiscount;
            taxTotal += lineTax;
        });
        
        document.getElementById('subtotal-display').textContent = subtotal.toFixed(2);
        document.getElementById('discount-display').textContent = discountTotal.toFixed(2);
        document.getElementById('tax-display').textContent = taxTotal.toFixed(2);
        document.getElementById('total-display').textContent = (subtotal - discountTotal + taxTotal).toFixed(2);
    }

    document.getElementById('add-line-btn').addEventListener('click', addLine);

    // Calculate initial totals
    calculateTotals();
</script>
@endpush
@endsection
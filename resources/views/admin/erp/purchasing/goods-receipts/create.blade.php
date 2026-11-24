@extends('admin.layouts.app')

@section('title', 'Create Goods Receipt')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Create Goods Receipt</h1>
        <p class="text-gray-400 mt-1">Record received goods against a purchase order</p>
    </div>
    <a href="{{ route('admin.erp.purchasing.goods-receipts.index') }}"
       class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Back to List
    </a>
</div>

<form method="POST" action="{{ route('admin.erp.purchasing.goods-receipts.store') }}" class="space-y-6" id="grn-form">
    @csrf

    {{-- Header Information --}}
    <div class="bg-[var(--color-ink)] rounded-xl border border-gray-800 p-6">
        <h2 class="text-lg font-semibold text-white mb-4">Header Information</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Company <span class="text-red-500">*</span></label>
                <select name="company_id" required class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
                    @foreach($companies as $company)
                        <option value="{{ $company->_id }}">{{ $company->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Purchase Order <span class="text-red-500">*</span></label>
                <select name="po_id" required id="po-select" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
                    <option value="">Select Purchase Order</option>
                    @foreach($purchaseOrders as $po)
                        <option value="{{ $po->_id }}" {{ $purchaseOrderId && $purchaseOrderId == $po->_id ? 'selected' : '' }}>
                            {{ $po->po_number }} - {{ $po->supplier->name ?? '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Location <span class="text-red-500">*</span></label>
                <select name="location_id" required class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
                    <option value="">Select Location</option>
                    @foreach($locations as $location)
                        <option value="{{ $location->_id }}">{{ $location->name }} ({{ $location->code }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Status <span class="text-red-500">*</span></label>
                <select name="status" required class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
                    <option value="draft">Draft</option>
                    <option value="partial">Partial</option>
                    <option value="completed">Completed</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Receipt Date <span class="text-red-500">*</span></label>
                <input type="date" name="receipt_date" required value="{{ now()->format('Y-m-d') }}" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
            </div>
        </div>
        <div class="mt-4">
            <label class="block text-sm font-medium text-gray-300 mb-1">Notes</label>
            <textarea name="notes" rows="3" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent"></textarea>
        </div>
    </div>

    {{-- Line Items --}}
    <div class="bg-[var(--color-ink)] rounded-xl border border-gray-800 p-6">
        <h2 class="text-lg font-semibold text-white mb-4">Line Items</h2>
        
        <div id="po-lines-container" class="hidden">
            <div class="mb-4 p-4 bg-yellow-900/20 border border-yellow-800 rounded-lg">
                <p class="text-yellow-300">Select a Purchase Order above to load its pending line items.</p>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full" id="po-lines-table">
                    <thead class="bg-gray-900/50 border-b border-gray-800">
                        <tr>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider w-8">#</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Product</th>
                            <th class="px-3 py-2 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Ordered</th>
                            <th class="px-3 py-2 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Received</th>
                            <th class="px-3 py-2 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Remaining</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Qty to Receive</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Batch Number</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Expiry Date</th>
                        </tr>
                    </thead>
                    <tbody id="po-lines-body">
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="flex justify-end gap-3 pt-4 border-t border-gray-800">
        <a href="{{ route('admin.erp.purchasing.goods-receipts.index') }}" class="bg-gray-700 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg font-medium transition-colors">
            Cancel
        </a>
        <button type="submit" id="submit-btn" disabled class="bg-[var(--color-red)] hover:bg-[var(--color-red)]/90 text-white px-6 py-2.5 rounded-lg font-medium transition-colors flex items-center gap-2 opacity-50 cursor-not-allowed">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            Create Goods Receipt
        </button>
    </div>
</form>

@push('scripts')
<script>
    const poSelect = document.getElementById('po-select');
    const poLinesContainer = document.getElementById('po-lines-container');
    const poLinesBody = document.getElementById('po-lines-body');
    const submitBtn = document.getElementById('submit-btn');

    poSelect.addEventListener('change', async function() {
        const poId = this.value;
        
        if (!poId) {
            poLinesContainer.classList.add('hidden');
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
            return;
        }

        try {
            const response = await fetch(`{{ route('admin.erp.purchasing.goods-receipts.get-po-lines') }}?po_id=${poId}`);
            const lines = await response.json();
            
            poLinesBody.innerHTML = '';
            
            if (lines.length === 0) {
                poLinesBody.innerHTML = '<tr><td colspan="8" class="px-3 py-4 text-center text-gray-400">All items fully received</td></tr>';
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
            } else {
                lines.forEach((line, index) => {
                    const row = document.createElement('tr');
                    row.className = 'border-b border-gray-800';
                    row.innerHTML = `
                        <td class="px-3 py-2 text-gray-400">${index + 1}</td>
                        <td class="px-3 py-2">
                            <div class="font-medium text-white">${line.product.name}</div>
                            <div class="text-sm text-gray-400">${line.product.sku}</div>
                        </td>
                        <td class="px-3 py-2 font-mono text-white text-right">${line.ordered.toFixed(2)}</td>
                        <td class="px-3 py-2 font-mono text-white text-right">${line.received.toFixed(2)}</td>
                        <td class="px-3 py-2 font-mono text-[var(--color-gold)] text-right font-medium">${line.remaining.toFixed(2)}</td>
                        <td class="px-3 py-2">
                            <input type="hidden" name="lines[][po_line_id]" value="${line.id}">
                            <input type="number" name="lines[][quantity]" required step="0.01" min="0.01" max="${line.remaining}" value="${line.remaining}" 
                                   class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent qty-input">
                        </td>
                        <td class="px-3 py-2">
                            <input type="text" name="lines[][batch_number]" maxlength="100" 
                                   class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
                        </td>
                        <td class="px-3 py-2">
                            <input type="date" name="lines[][expiry_date]" 
                                   class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
                        </td>
                    `;
                    poLinesBody.appendChild(row);
                });
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
            
            poLinesContainer.classList.remove('hidden');
        } catch (error) {
            console.error('Error loading PO lines:', error);
            alert('Failed to load purchase order lines.');
        }
    });
</script>
@endpush
@endsection
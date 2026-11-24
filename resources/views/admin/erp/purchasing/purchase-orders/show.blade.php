@extends('admin.layouts.app')

@section('title', $purchaseOrder->po_number)

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">{{ $purchaseOrder->po_number }}</h1>
        <p class="text-gray-400 mt-1">Purchase Order Details</p>
    </div>
    <div class="flex items-center gap-2">
        @if(in_array($purchaseOrder->status, ['draft', 'sent']))
            <a href="{{ route('admin.erp.purchasing.purchase-orders.edit', $purchaseOrder) }}"
               class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                Edit
            </a>
        @endif
        @if($purchaseOrder->status === 'draft')
            <form method="POST" action="{{ route('admin.erp.purchasing.purchase-orders.send', $purchaseOrder) }}" class="inline">
                @csrf
                <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded-lg font-medium transition-colors"
                        onclick="return confirm('Send this purchase order to supplier?')">
                    Send
                </button>
            </form>
        @endif
        @if($purchaseOrder->status === 'draft')
            <form method="POST" action="{{ route('admin.erp.purchasing.purchase-orders.approve', $purchaseOrder) }}" class="inline">
                @csrf
                <button type="submit" class="bg-yellow-600 hover:bg-yellow-500 text-white px-4 py-2 rounded-lg font-medium transition-colors"
                        onclick="return confirm('Approve this purchase order?')">
                    Approve
                </button>
            </form>
        @endif
        @if(in_array($purchaseOrder->status, ['confirmed', 'partial_received']))
            <a href="{{ route('admin.erp.purchasing.goods-receipts.create', ['po_id' => $purchaseOrder->_id]) }}"
               class="bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                Create GRN
            </a>
        @endif
        @if(in_array($purchaseOrder->status, ['partial_received', 'received']))
            <a href="{{ route('admin.erp.purchasing.bills.create', ['po_id' => $purchaseOrder->_id]) }}"
               class="bg-purple-600 hover:bg-purple-500 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                Create Bill
            </a>
        @endif
        <a href="{{ route('admin.erp.purchasing.purchase-orders.index') }}"
           class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors">
            Back to List
        </a>
    </div>
</div>

{{-- Status Badge --}}
<div class="mb-6">
    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
        @php
            $colors = [
                'draft' => 'bg-gray-700 text-gray-300',
                'sent' => 'bg-blue-900/30 text-blue-300',
                'confirmed' => 'bg-yellow-900/30 text-yellow-300',
                'partial_received' => 'bg-orange-900/30 text-orange-300',
                'received' => 'bg-green-900/30 text-green-300',
                'cancelled' => 'bg-red-900/30 text-red-300',
            ];
        @endphp
        {{ $colors[$purchaseOrder->status] ?? 'bg-gray-700 text-gray-300' }}">
        {{ ucfirst(str_replace('_', ' ', $purchaseOrder->status)) }}
    </span>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Main Info --}}
    <div class="lg:col-span-2 space-y-6">
        {{-- Header Details --}}
        <div class="bg-[var(--color-ink)] rounded-xl border border-gray-800 p-6">
            <h2 class="text-lg font-semibold text-white mb-4">Header Details</h2>
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <dt class="text-sm text-gray-400">PO Number</dt>
                    <dd class="font-mono text-[var(--color-gold)] text-lg">{{ $purchaseOrder->po_number }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-400">Supplier</dt>
                    <dd class="text-white">
                        <a href="{{ route('admin.erp.purchasing.suppliers.show', $purchaseOrder->supplier) }}" class="hover:text-[var(--color-gold)]">
                            {{ $purchaseOrder->supplier->name ?? 'N/A' }}
                        </a>
                        <div class="text-sm text-gray-400">{{ $purchaseOrder->supplier->code }}</div>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-400">Location</dt>
                    <dd class="text-white">{{ $purchaseOrder->location->name ?? 'N/A' }} ({{ $purchaseOrder->location->code ?? '' }})</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-400">Company</dt>
                    <dd class="text-white">{{ $purchaseOrder->company->name ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-400">Order Date</dt>
                    <dd class="text-white">{{ $purchaseOrder->order_date?->format('d/m/Y') }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-400">Required Date</dt>
                    <dd class="text-white">{{ $purchaseOrder->required_date?->format('d/m/Y') ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-400">Currency</dt>
                    <dd class="text-white">{{ $purchaseOrder->currency }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-400">Exchange Rate</dt>
                    <dd class="font-mono text-white">{{ number_format($purchaseOrder->exchange_rate, 6) }}</dd>
                </div>
                <div class="md:col-span-2">
                    <dt class="text-sm text-gray-400">Notes</dt>
                    <dd class="text-white">{{ $purchaseOrder->notes ?? '-' }}</dd>
                </div>
                @if($purchaseOrder->approved_by)
                <div>
                    <dt class="text-sm text-gray-400">Approved By</dt>
                    <dd class="text-white">{{ $purchaseOrder->approvedBy->name ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-400">Approved At</dt>
                    <dd class="text-white">{{ $purchaseOrder->approved_at?->format('d/m/Y H:i') }}</dd>
                </div>
                @endif
                <div>
                    <dt class="text-sm text-gray-400">Created By</dt>
                    <dd class="text-white">{{ $purchaseOrder->createdBy->name ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-400">Created At</dt>
                    <dd class="text-white">{{ $purchaseOrder->created_at?->format('d/m/Y H:i') }}</dd>
                </div>
            </dl>
        </div>

        {{-- Line Items --}}
        <div class="bg-[var(--color-ink)] rounded-xl border border-gray-800 p-6">
            <h2 class="text-lg font-semibold text-white mb-4">Line Items</h2>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-900/50 border-b border-gray-800">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">#</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Product</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Qty</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Unit Price</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Disc %</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Tax %</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Line Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        @foreach($purchaseOrder->lines as $line)
                            <tr>
                                <td class="px-4 py-3 text-gray-400">{{ $line->sequence }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-white">{{ $line->product->name ?? 'N/A' }}</div>
                                    <div class="text-sm text-gray-400">{{ $line->product->sku ?? '' }}</div>
                                </td>
                                <td class="px-4 py-3 font-mono text-white text-right">{{ number_format($line->quantity, 2) }}</td>
                                <td class="px-4 py-3 font-mono text-white text-right">{{ $purchaseOrder->currency }} {{ number_format($line->unit_price, 2) }}</td>
                                <td class="px-4 py-3 font-mono text-white text-right">{{ number_format($line->discount_percent, 2) }}%</td>
                                <td class="px-4 py-3 font-mono text-white text-right">{{ number_format($line->tax_percent, 2) }}%</td>
                                <td class="px-4 py-3 font-mono text-white text-right font-medium">{{ $purchaseOrder->currency }} {{ number_format($line->line_total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-900/50 border-t border-gray-800">
                        <tr>
                            <td colspan="6" class="px-4 py-3 text-right font-semibold text-white">Subtotal</td>
                            <td class="px-4 py-3 font-mono text-white text-right">{{ $purchaseOrder->currency }} {{ number_format($purchaseOrder->subtotal, 2) }}</td>
                        </tr>
                        <tr>
                            <td colspan="6" class="px-4 py-3 text-right font-semibold text-white">Discount</td>
                            <td class="px-4 py-3 font-mono text-white text-right">- {{ $purchaseOrder->currency }} {{ number_format($purchaseOrder->discount_amount, 2) }}</td>
                        </tr>
                        <tr>
                            <td colspan="6" class="px-4 py-3 text-right font-semibold text-white">Tax</td>
                            <td class="px-4 py-3 font-mono text-white text-right">{{ $purchaseOrder->currency }} {{ number_format($purchaseOrder->tax_amount, 2) }}</td>
                        </tr>
                        <tr class="text-lg">
                            <td colspan="6" class="px-4 py-3 text-right font-bold text-white">Total</td>
                            <td class="px-4 py-3 font-mono text-[var(--color-gold)] text-right font-bold">{{ $purchaseOrder->currency }} {{ number_format($purchaseOrder->total_amount, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- Related Documents --}}
        @if($purchaseOrder->goodsReceipts->count() > 0 || $purchaseOrder->bills->count() > 0)
            <div class="bg-[var(--color-ink)] rounded-xl border border-gray-800 p-6">
                <h2 class="text-lg font-semibold text-white mb-4">Related Documents</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @if($purchaseOrder->goodsReceipts->count() > 0)
                        <div>
                            <h3 class="font-medium text-white mb-3">Goods Receipts ({{ $purchaseOrder->goodsReceipts->count() }})</h3>
                            <ul class="space-y-2">
                                @foreach($purchaseOrder->goodsReceipts as $grn)
                                    <li class="flex items-center justify-between p-3 bg-gray-900/50 rounded-lg">
                                        <a href="{{ route('admin.erp.purchasing.goods-receipts.show', $grn) }}" class="text-[var(--color-gold)] hover:underline">
                                            {{ $grn->grn_number }}
                                        </a>
                                        <span class="text-sm text-gray-400">{{ $grn->receipt_date?->format('d/m/Y') }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if($purchaseOrder->bills->count() > 0)
                        <div>
                            <h3 class="font-medium text-white mb-3">Bills ({{ $purchaseOrder->bills->count() }})</h3>
                            <ul class="space-y-2">
                                @foreach($purchaseOrder->bills as $bill)
                                    <li class="flex items-center justify-between p-3 bg-gray-900/50 rounded-lg">
                                        <a href="{{ route('admin.erp.purchasing.bills.show', $bill) }}" class="text-[var(--color-gold)] hover:underline">
                                            {{ $bill->bill_number }}
                                        </a>
                                        <span class="text-sm text-gray-400">{{ $bill->bill_date?->format('d/m/Y') }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>

    {{-- Sidebar --}}
    <div class="space-y-6">
        {{-- Totals Card --}}
        <div class="bg-[var(--color-ink)] rounded-xl border border-gray-800 p-6">
            <h3 class="font-semibold text-white mb-4">Totals</h3>
            <dl class="space-y-3">
                <div class="flex justify-between">
                    <dt class="text-gray-400">Subtotal</dt>
                    <dd class="font-mono text-white">{{ $purchaseOrder->currency }} {{ number_format($purchaseOrder->subtotal, 2) }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-400">Discount</dt>
                    <dd class="font-mono text-white">- {{ $purchaseOrder->currency }} {{ number_format($purchaseOrder->discount_amount, 2) }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-400">Tax</dt>
                    <dd class="font-mono text-white">{{ $purchaseOrder->currency }} {{ number_format($purchaseOrder->tax_amount, 2) }}</dd>
                </div>
                <div class="flex justify-between border-t border-gray-800 pt-3">
                    <dt class="font-semibold text-white">Total</dt>
                    <dd class="font-mono text-[var(--color-gold)] font-semibold">{{ $purchaseOrder->currency }} {{ number_format($purchaseOrder->total_amount, 2) }}</dd>
                </div>
            </dl>
        </div>

        {{-- Quick Actions --}}
        <div class="bg-[var(--color-ink)] rounded-xl border border-gray-800 p-6">
            <h3 class="font-semibold text-white mb-4">Quick Actions</h3>
            <div class="space-y-2">
                @if($purchaseOrder->status === 'draft')
                    <form method="POST" action="{{ route('admin.erp.purchasing.purchase-orders.send', $purchaseOrder) }}" class="inline">
                        @csrf
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded-lg font-medium transition-colors text-left"
                                onclick="return confirm('Send this purchase order to supplier?')">
                            Send to Supplier
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.erp.purchasing.purchase-orders.approve', $purchaseOrder) }}" class="inline">
                        @csrf
                        <button type="submit" class="w-full bg-yellow-600 hover:bg-yellow-500 text-white px-4 py-2 rounded-lg font-medium transition-colors text-left"
                                onclick="return confirm('Approve this purchase order?')">
                            Approve
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.erp.purchasing.purchase-orders.cancel', $purchaseOrder) }}" class="inline">
                        @csrf
                        <button type="submit" class="w-full bg-red-600 hover:bg-red-500 text-white px-4 py-2 rounded-lg font-medium transition-colors text-left"
                                onclick="return confirm('Cancel this purchase order?')">
                            Cancel
                        </button>
                    </form>
                @endif
                @if(in_array($purchaseOrder->status, ['confirmed', 'partial_received']))
                    <a href="{{ route('admin.erp.purchasing.goods-receipts.create', ['po_id' => $purchaseOrder->_id]) }}"
                       class="w-full bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded-lg font-medium transition-colors text-center block">
                        Create Goods Receipt
                    </a>
                @endif
                @if(in_array($purchaseOrder->status, ['partial_received', 'received']))
                    <a href="{{ route('admin.erp.purchasing.bills.create', ['po_id' => $purchaseOrder->_id]) }}"
                       class="w-full bg-purple-600 hover:bg-purple-500 text-white px-4 py-2 rounded-lg font-medium transition-colors text-center block">
                        Create Bill
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
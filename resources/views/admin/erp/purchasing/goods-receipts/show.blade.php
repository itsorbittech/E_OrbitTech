@extends('admin.layouts.app')

@section('title', $goodsReceipt->grn_number)

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">{{ $goodsReceipt->grn_number }}</h1>
        <p class="text-gray-400 mt-1">Goods Receipt Details</p>
    </div>
    <div class="flex items-center gap-2">
        @if(in_array($goodsReceipt->status, ['draft', 'partial']))
            <a href="{{ route('admin.erp.purchasing.goods-receipts.edit', $goodsReceipt) }}"
               class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                Edit
            </a>
        @endif
        <a href="{{ route('admin.erp.purchasing.goods-receipts.index') }}"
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
                'partial' => 'bg-orange-900/30 text-orange-300',
                'completed' => 'bg-green-900/30 text-green-300',
                'cancelled' => 'bg-red-900/30 text-red-300',
            ];
        @endphp
        {{ $colors[$goodsReceipt->status] ?? 'bg-gray-700 text-gray-300' }}">
        {{ ucfirst($goodsReceipt->status) }}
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
                    <dt class="text-sm text-gray-400">GRN Number</dt>
                    <dd class="font-mono text-[var(--color-gold)] text-lg">{{ $goodsReceipt->grn_number }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-400">Purchase Order</dt>
                    <dd class="text-white">
                        <a href="{{ route('admin.erp.purchasing.purchase-orders.show', $goodsReceipt->purchaseOrder) }}" class="hover:text-[var(--color-gold)]">
                            {{ $goodsReceipt->purchaseOrder->po_number ?? 'N/A' }}
                        </a>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-400">Supplier</dt>
                    <dd class="text-white">
                        <a href="{{ route('admin.erp.purchasing.suppliers.show', $goodsReceipt->purchaseOrder->supplier) }}" class="hover:text-[var(--color-gold)]">
                            {{ $goodsReceipt->purchaseOrder->supplier->name ?? 'N/A' }}
                        </a>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-400">Location</dt>
                    <dd class="text-white">{{ $goodsReceipt->location->name ?? 'N/A' }} ({{ $goodsReceipt->location->code ?? '' }})</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-400">Company</dt>
                    <dd class="text-white">{{ $goodsReceipt->company->name ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-400">Receipt Date</dt>
                    <dd class="text-white">{{ $goodsReceipt->receipt_date?->format('d/m/Y') }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-400">Received By</dt>
                    <dd class="text-white">{{ $goodsReceipt->receivedBy->name ?? 'N/A' }}</dd>
                </div>
                <div class="md:col-span-2">
                    <dt class="text-sm text-gray-400">Notes</dt>
                    <dd class="text-white">{{ $goodsReceipt->notes ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-400">Created At</dt>
                    <dd class="text-white">{{ $goodsReceipt->created_at?->format('d/m/Y H:i') }}</dd>
                </div>
            </dl>
        </div>

        {{-- Line Items --}}
        <div class="bg-[var(--color-ink)] rounded-xl border border-gray-800 p-6">
            <h2 class="text-lg font-semibold text-white mb-4">Received Items</h2>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-900/50 border-b border-gray-800">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">#</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Product</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Ordered</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Received</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Unit Price</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Batch Number</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Expiry Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        @foreach($goodsReceipt->lines as $line)
                            <tr>
                                <td class="px-4 py-3 text-gray-400">{{ $line->sequence }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-white">{{ $line->poLine->product->name ?? 'N/A' }}</div>
                                    <div class="text-sm text-gray-400">{{ $line->poLine->product->sku ?? '' }}</div>
                                </td>
                                <td class="px-4 py-3 font-mono text-white text-right">{{ number_format($line->poLine->quantity, 2) }}</td>
                                <td class="px-4 py-3 font-mono text-[var(--color-gold)] text-right font-medium">{{ number_format($line->quantity, 2) }}</td>
                                <td class="px-4 py-3 font-mono text-white text-right">{{ $goodsReceipt->purchaseOrder->currency }} {{ number_format($line->unit_price, 2) }}</td>
                                <td class="px-4 py-3 font-mono text-white">{{ $line->batch_number ?? '-' }}</td>
                                <td class="px-4 py-3 text-white">{{ $line->expiry_date?->format('d/m/Y') ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Related Bills --}}
        @if($goodsReceipt->purchaseOrder->bills->count() > 0)
            <div class="bg-[var(--color-ink)] rounded-xl border border-gray-800 p-6">
                <h2 class="text-lg font-semibold text-white mb-4">Related Bills</h2>
                <ul class="space-y-2">
                    @foreach($goodsReceipt->purchaseOrder->bills as $bill)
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

    {{-- Sidebar --}}
    <div class="space-y-6">
        {{-- Quick Actions --}}
        <div class="bg-[var(--color-ink)] rounded-xl border border-gray-800 p-6">
            <h3 class="font-semibold text-white mb-4">Quick Actions</h3>
            <div class="space-y-2">
                @if(in_array($goodsReceipt->status, ['draft', 'partial']))
                    <a href="{{ route('admin.erp.purchasing.bills.create', ['po_id' => $goodsReceipt->purchaseOrder->_id]) }}"
                       class="w-full bg-purple-600 hover:bg-purple-500 text-white px-4 py-2 rounded-lg font-medium transition-colors text-center block">
                        Create Bill
                    </a>
                @endif
            </div>
        </div>

        {{-- Batch Info --}}
        @if($goodsReceipt->lines->where('batch_number', '!=', null)->count() > 0)
            <div class="bg-[var(--color-ink)] rounded-xl border border-gray-800 p-6">
                <h3 class="font-semibold text-white mb-4">Batch Information</h3>
                <ul class="space-y-2">
                    @foreach($goodsReceipt->lines as $line)
                        @if($line->batch_number || $line->expiry_date)
                            <li class="p-3 bg-gray-900/50 rounded-lg">
                                <div class="font-medium text-white">{{ $line->poLine->product->name ?? 'N/A' }}</div>
                                <div class="text-sm text-gray-400">Qty: {{ number_format($line->quantity, 2) }}</div>
                                @if($line->batch_number)
                                    <div class="text-sm text-gray-400">Batch: {{ $line->batch_number }}</div>
                                @endif
                                @if($line->expiry_date)
                                    <div class="text-sm text-gray-400">Expiry: {{ $line->expiry_date->format('d/m/Y') }}</div>
                                @endif
                            </li>
                        @endif
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</div>
@endsection
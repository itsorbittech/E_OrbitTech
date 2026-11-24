@extends('admin.layouts.app')

@section('title', 'Bill Details')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Bill Details</h1>
        <p class="text-gray-400 mt-1">{{ $bill->bill_number }}</p>
    </div>
    <a href="{{ route('admin.erp.purchasing.bills.edit', $bill) }}"
       class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Edit
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <h2 class="text-lg font-semibold text-white mb-4">Bill Information</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Bill Number</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $bill->bill_number }}</dd>

            <dt class="text-sm font-medium text-gray-300">Supplier</dt>
            <dd class="text-gray-300">{{ $bill->supplier->name ?? 'N/A' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Bill Date</dt>
            <dd class="text-gray-300">{{ $bill->bill_date?->format('d/m/Y') }}</dd>

            <dt class="text-sm font-medium text-gray-300">Due Date</dt>
            <dd class="text-gray-300">{{ $bill->due_date?->format('d/m/Y') }}</dd>

            <dt class="text-sm font-medium text-gray-300">Status</dt>
            <dd class="{{ in_array($bill->status, ['paid', 'approved']) ? 'text-green-300' : 'text-yellow-300' }}">
                {{ ucfirst($bill->status) }}
            </dd>

            <dt class="text-sm font-medium text-gray-300">Subtotal</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ number_format($bill->subtotal, 2) }}</dd>

            <dt class="text-sm font-medium text-gray-300">Tax Amount</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ number_format($bill->tax_amount, 2) }}</dd>

            <dt class="text-sm font-medium text-gray-300">Total Amount</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ number_format($bill->total_amount, 2) }}</dd>
        </dl>
    </div>

    <div>
        <h2 class="text-lg font-semibold text-white mb-4 mt-6">Related Records</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Purchase Order</dt>
            <dd class="text-gray-300">
                @if($bill->purchaseOrder)
                    <a href="{{ route('admin.erp.purchasing.purchase-orders.show', $bill->purchaseOrder) }}"
                       class="hover:text-[var(--color-gold)]">
                        {{ $bill->purchaseOrder->po_number }}
                    </a>
                @else
                    N/A
                @endif
            </dd>

            <dt class="text-sm font-medium text-gray-300">Goods Receipt</dt>
            <dd class="text-gray-300">
                @if($bill->goodsReceipt)
                    <a href="{{ route('admin.erp.purchasing.goods-receipts.show', $bill->goodsReceipt) }}"
                       class="hover:text-[var(--color-gold)]">
                        {{ $bill->goodsReceipt->grn_number }}
                    </a>
                @else
                    N/A
                @endif
            </dd>

            <dt class="text-sm font-medium text-gray-300">Paid Amount</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ number_format($bill->paid_amount, 2) }}</dd>
        </dl>
    </div>
</div>
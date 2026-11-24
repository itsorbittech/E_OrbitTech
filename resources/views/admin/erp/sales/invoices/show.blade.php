@extends('admin.layouts.app')

@section('title', 'Invoice Details')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Invoice Details</h1>
        <p class="text-gray-400 mt-1">{{ $invoice->invoice_number }}</p>
    </div>
    <a href="{{ route('admin.erp.sales.invoices.edit', $invoice) }}"
       class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Edit
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <h2 class="text-lg font-semibold text-white mb-4">Invoice Information</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Invoice Number</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $invoice->invoice_number }}</dd>

            <dt class="text-sm font-medium text-gray-300">Customer</dt>
            <dd class="text-gray-300">{{ $invoice->customer->name ?? 'N/A' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Invoice Date</dt>
            <dd class="text-gray-300">{{ $invoice->invoice_date?->format('d/m/Y') }}</dd>

            <dt class="text-sm font-medium text-gray-300">Due Date</dt>
            <dd class="text-gray-300">{{ $invoice->due_date?->format('d/m/Y') }}</dd>

            <dt class="text-sm font-medium text-gray-300">Status</dt>
            <dd class="{{ in_array($invoice->status, ['paid', 'open']) ? 'text-green-300' : 'text-yellow-300' }}">
                {{ ucfirst($invoice->status) }}
            </dd>

            <dt class="text-sm font-medium text-gray-300">Subtotal</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ number_format($invoice->subtotal, 2) }}</dd>

            <dt class="text-sm font-medium text-gray-300">Tax Amount</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ number_format($invoice->tax_amount, 2) }}</dd>

            <dt class="text-sm font-medium text-gray-300">Total Amount</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ number_format($invoice->total_amount, 2) }}</dd>

            <dt class="text-sm font-medium text-gray-300">Paid Amount</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ number_format($invoice->paid_amount, 2) }}</dd>
        </dl>
    </div>

    <div>
        <h2 class="text-lg font-semibold text-white mb-4 mt-6">Related Records</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Order</dt>
            <dd class="text-gray-300">
                @if($invoice->order)
                    <a href="{{ route('admin.erp.sales.orders.show', $invoice->order) }}"
                       class="hover:text-[var(--color-gold)]">
                        {{ $invoice->order->order_number }}
                    </a>
                @else
                    N/A
                @endif
            </dd>

            <dt class="text-sm font-medium text-gray-300">Delivery Note</dt>
            <dd class="text-gray-300">
                @if($invoice->deliveryNote)
                    <a href="{{ route('admin.erp.sales.delivery-notes.show', $invoice->deliveryNote) }}"
                       class="hover:text-[var(--color-gold)]">
                        {{ $invoice->deliveryNote->dn_number }}
                    </a>
                @else
                    N/A
                @endif
            </dd>
        </dl>
    </div>
</div>
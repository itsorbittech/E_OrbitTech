@extends('admin.layouts.app')

@section('title', 'Delivery Note Details')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Delivery Note Details</h1>
        <p class="text-gray-400 mt-1">{{ $deliveryNote->dn_number }}</p>
    </div>
    <a href="{{ route('admin.erp.sales.delivery-notes.edit', $deliveryNote) }}"
       class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Edit
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <h2 class="text-lg font-semibold text-white mb-4">Delivery Note Information</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">DN Number</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $deliveryNote->dn_number }}</dd>

            <dt class="text-sm font-medium text-gray-300">Order</dt>
            <dd class="text-gray-300">{{ $deliveryNote->order->order_number ?? 'N/A' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Status</dt>
            <dd class="{{ in_array($deliveryNote->status, ['delivered']) ? 'text-green-300' : 'text-yellow-300' }}">
                {{ ucfirst(str_replace('_', ' ', $deliveryNote->status)) }}
            </dd>

            <dt class="text-sm font-medium text-gray-300">Delivered At</dt>
            <dd class="text-gray-300">{{ $deliveryNote->delivered_at?->format('d/m/Y H:i') }}</dd>

            <dt class="text-sm font-medium text-gray-300">Carrier</dt>
            <dd class="text-gray-300">{{ $deliveryNote->carrier ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Tracking Number</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $deliveryNote->tracking_number ?? '-' }}</dd>
        </dl>
    </div>

    <div>
        <h2 class="text-lg font-semibold text-white mb-4 mt-6">Related Records</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Invoices</dt>
            <dd class="text-gray-300">
                @foreach($deliveryNote->invoices as $invoice)
                    <a href="{{ route('admin.erp.sales.invoices.show', $invoice) }}"
                       class="hover:text-[var(--color-gold)]">
                        {{ $invoice->invoice_number }}
                    </a>
                @endforeach
            </dd>
        </dl>
    </div>
</div>
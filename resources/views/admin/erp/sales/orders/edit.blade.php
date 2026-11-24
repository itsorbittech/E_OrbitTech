@extends('admin.layouts.app')

@section('title', 'Sales Order')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Sales Order</h1>
        <p class="text-gray-400 mt-1">{{ $order->order_number }}</p>
    </div>
    <a href="{{ route('admin.erp.sales.orders.edit', $order) }}"
       class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Edit
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <h2 class="text-lg font-semibold text-white mb-4">Order Information</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Order Number</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $order->order_number }}</dd>

            <dt class="text-sm font-medium text-gray-300">Customer</dt>
            <dd class="text-gray-300">{{ $order->customer->name ?? 'N/A' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Status</dt>
            <dd class="{{ in_array($order->status, ['completed', 'paid']) ? 'text-green-300' : (in_array($order->status, ['cancelled']) ? 'text-red-300' : 'text-yellow-300') }}">
                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
            </dd>

            <dt class="text-sm font-medium text-gray-300">Order Date</dt>
            <dd class="text-gray-300">{{ $order->order_date?->format('d/m/Y') }}</dd>

            <dt class="text-sm font-medium text-gray-300">Required Date</dt>
            <dd class="text-gray-300">{{ $order->required_date?->format('d/m/Y') ?? 'N/A' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Channel</dt>
            <dd class="text-gray-300">{{ ucfirst($order->channel) }}</dd>

            <dt class="text-sm font-medium text-gray-300">Currency</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $order->currency }}</dd>

            <dt class="text-sm font-medium text-gray-300">Grand Total</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $order->currency }} {{ number_format($order->grand_total, 2) }}</dd>
        </dl>
    </div>

    <div>
        <h2 class="text-lg font-semibold text-white mb-4 mt-6">Related Records</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Quote</dt>
            <dd class="text-gray-300">
                @if($order->quote)
                    <a href="{{ route('admin.erp.sales.quotes.show', $order->quote) }}"
                       class="hover:text-[var(--color-gold)]">
                        {{ $order->quote->quote_number }}
                    </a>
                @else
                    None
                @endif
            </dd>

            <dt class="text-sm font-medium text-gray-300">Invoice</dt>
            <dd class="text-gray-300">
                @if($order->invoices->count())
                    @foreach($order->invoices as $invoice)
                        <a href="{{ route('admin.erp.sales.invoices.show', $invoice) }}"
                           class="hover:text-[var(--color-gold)]">
                            {{ $invoice->invoice_number }}
                        </a>
                    @endforeach
                @else
                    None
                @endif
            </dd>

            <dt class="text-sm font-medium text-gray-300">Delivery Notes</dt>
            <dd class="text-gray-300">
                @foreach($order->deliveryNotes as $dn)
                    <a href="{{ route('admin.erp.sales.delivery-notes.show', $dn) }}"
                       class="hover:text-[var(--color-gold)]">
                        {{ $dn->dn_number }}
                    </a>
                @endforeach
            </dd>

            <dt class="text-sm font-medium text-gray-300">Order Items</dt>
            <dd class="text-gray-300">{{ $order->items->count() }} {{ $order->items->count() > 1 ? 'items' : 'item' }}</dd>
        </dl>
    </div>
</div>
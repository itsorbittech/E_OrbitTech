@extends('admin.layouts.app')

@section('title', 'Quote Details: ' . $quote->quote_number)

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Quote Details</h1>
        <p class="text-gray-400 mt-1">{{ $quote->quote_number }}</p>
    </div>
    <a href="{{ route('admin.erp.sales.quotes.edit', $quote) }}"
       class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Edit
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <h2 class="text-lg font-semibold text-white mb-4">Quote Information</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Quote Number</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $quote->quote_number }}</dd>

            <dt class="text-sm font-medium text-gray-300">Customer</dt>
            <dd class="text-gray-300">
                <a href="#" class="hover:text-[var(--color-gold)]">{{ $quote->customer->name ?? 'N/A' }}</a>
            </dd>

            <dt class="text-sm font-medium text-gray-300">Quote Date</dt>
            <dd class="text-gray-300">{{ $quote->quote_date?->format('d/m/Y') }}</dd>

            <dt class="text-sm font-medium text-gray-300">Valid Until</dt>
            <dd class="text-gray-300">{{ $quote->valid_until?->format('d/m/Y') }}</dd>

            <dt class="text-sm font-medium text-gray-300">Status</dt>
            <dd class="{{ in_array($quote->status, ['draft', 'sent']) ? 'text-yellow-300' : (in_array($quote->status, ['accepted']) ? 'text-green-300' : (in_array($quote->status, ['rejected', 'expired']) ? 'text-red-300' : 'text-gray-300')) }}">
                {{ ucfirst($quote->status) }}
            </dd>

            <dt class="text-sm font-medium text-gray-300">Subtotal</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $quote->currency }} {{ number_format($quote->subtotal, 2) }}</dd>

            <dt class="text-sm font-medium text-gray-300">Tax Amount</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $quote->currency }} {{ number_format($quote->tax_amount, 2) }}</dd>

            <dt class="text-sm font-medium text-gray-300">Discount</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $quote->currency }} {{ number_format($quote->discount_amount, 2) }} ({$quote->discount_amount}%)</dd>

            <dt class="text-sm font-medium text-gray-300">Total Amount</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $quote->currency }} {{ number_format($quote->total_amount, 2) }}</dd>

            <dt class="text-sm font-medium text-gray-300">Notes</dt>
            <dd class="text-gray-300">{{ $quote->notes ?: '-' }}</dd>
        </dl>
    </div>

    <div>
        <h2 class="text-lg font-semibold text-white mb-4 mt-6">Related</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Converted to Orders</dt>
            <dd class="text-gray-300">{{ $quote->orders->count() }} {{ $quote->orders->count() > 1 ? 'orders' : 'order' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Quote Lines</dt>
            <dd class="text-gray-300">{{ count($quote->lines) }} line items</dd>
        </dl>
    </div>
</div>
@endsection
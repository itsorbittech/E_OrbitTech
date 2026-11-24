@extends('admin.layouts.app')

@section('title', 'Credit Note Details')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Credit Note Details</h1>
        <p class="text-gray-400 mt-1">{{ $creditNote->cn_number }}</p>
    </div>
    <a href="{{ route('admin.erp.sales.credit-notes.edit', $creditNote) }}"
       class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Edit
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <h2 class="text-lg font-semibold text-white mb-4">Credit Note Information</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Credit Note Number</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $creditNote->cn_number }}</dd>

            <dt class="text-sm font-medium text-gray-300">Invoice</dt>
            <dd class="text-gray-300">
                @if($creditNote->invoice)
                    <a href="{{ route('admin.erp.sales.invoices.show', $creditNote->invoice) }}"
                       class="hover:text-[var(--color-gold)]">
                        {{ $creditNote->invoice->invoice_number }}
                    </a>
                @else
                    N/A
                @endif
            </dd>

            <dt class="text-sm font-medium text-gray-300">Customer</dt>
            <dd class="text-gray-300">{{ $creditNote->customer->name ?? 'N/A' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Credit Note Date</dt>
            <dd class="text-gray-300">{{ $creditNote->cn_date?->format('d/m/Y') }}</dd>

            <dt class="text-sm font-medium text-gray-300">Reason</dt>
            <dd class="text-gray-300">{{ ucfirst(str_replace('_', ' ', $creditNote->reason)) }}</dd>

            <dt class="text-sm font-medium text-gray-300">Status</dt>
            <dd class="{{ in_array($creditNote->status, ['applied', 'issued']) ? 'text-green-300' : 'text-yellow-300' }}">
                {{ ucfirst($creditNote->status) }}
            </dd>

            <dt class="text-sm font-medium text-gray-300">Total Amount</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ number_format($creditNote->total_amount, 2) }}</dd>
        </dl>
    </div>

    <div>
        <h2 class="text-lg font-semibold text-white mb-4 mt-6">Related Records</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Journal Entry</dt>
            <dd class="text-gray-300">{{ $creditNote->journalEntry->je_number ?? 'N/A' }}</dd>
        </dl>
    </div>
</div>
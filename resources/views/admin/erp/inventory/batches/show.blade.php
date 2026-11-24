@extends('admin.layouts.app')

@section('title', 'Batch Details')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Batch Details</h1>
        <p class="text-gray-400 mt-1">{{ $batch->batch_number }}</p>
    </div>
    <a href="{{ route('admin.erp.inventory.batches.edit', $batch) }}"
       class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Edit
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <h2 class="text-lg font-semibold text-white mb-4">Batch Information</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Batch Number</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $batch->batch_number }}</dd>

            <dt class="text-sm font-medium text-gray-300">Product</dt>
            <dd class="text-gray-300">{{ $batch->product->name ?? 'N/A' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Received Date</dt>
            <dd class="text-gray-300">{{ $batch->received_date?->format('d/m/Y') }}</dd>

            <dt class="text-sm font-medium text-gray-300">Expiry Date</dt>
            <dd class="text-gray-300">{{ $batch->expiry_date?->format('d/m/Y') }}</dd>

            <dt class="text-sm font-medium text-gray-300">Unit Cost</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ number_format($batch->unit_cost, 2) }}</dd>

            <dt class="text-sm font-medium text-gray-300">Supplier</dt>
            <dd class="text-gray-300">{{ $batch->supplier->name ?? 'N/A' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Status</dt>
            <dd class="{{ $batch->status == 'expired' ? 'text-red-300' : 'text-green-300' }}">
                {{ ucfirst(str_replace('_', ' ', $batch->status)) }}
            </dd>
        </dl>
    </div>

    <div>
        <h2 class="text-lg font-semibold text-white mb-4 mt-6">Related Records</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Stock Movements</dt>
            <dd class="text-gray-300">{{ $batch->stockMovements->count() }} {{ $batch->stockMovements->count() > 1 ? 'movements' : 'movement' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Invoice Lines</dt>
            <dd class="text-gray-300">{{ $batch->invoiceLines->count() }} {{ $batch->invoiceLines->count() > 1 ? 'lines' : 'line' }}</dd>
        </dl>
    </div>
</div>
@endsection
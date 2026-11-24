@extends('admin.layouts.app')

@section('title', 'POS Transaction Details')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Transaction Details</h1>
        <p class="text-gray-400 mt-1">{{ $transaction->transaction_number }}</p>
    </div>
    <a href="{{ route('admin.erp.pos.transactions.index') }}"
        class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Back to List
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <h2 class="text-lg font-semibold text-white mb-4">Transaction Information</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Transaction Number</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $transaction->transaction_number }}</dd>

            <dt class="text-sm font-medium text-gray-300">Shift</dt>
            <dd class="text-gray-300">{{ $transaction->posShift->posDevice->device_name ?? 'N/A' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Customer</dt>
            <dd class="text-gray-300">{{ $transaction->customer->name ?? 'N/A' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Total Amount</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ number_format($transaction->total_amount, 2) }}</dd>

            <dt class="text-sm font-medium text-gray-300">Payment Method</dt>
            <dd class="text-gray-300">{{ ucfirst($transaction->payment_method) }}</dd>

            <dt class="text-sm font-medium text-gray-300">Status</dt>
            <dd class="{{ in_array($transaction->status, ['completed']) ? 'text-green-300' : 'text-yellow-300' }}">
                {{ ucfirst($transaction->status) }}
            </dd>

            <dt class="text-sm font-medium text-gray-300">Date</dt>
            <dd class="text-gray-300">{{ $transaction->transaction_date?->format('d/m/Y') }}</dd>
        </dl>
    </div>

    <div>
        <h2 class="text-lg font-semibold text-white mb-4 mt-6">Related Records</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Shift</dt>
            <dd class="text-gray-300">{{ $transaction->posShift->posDevice->device_name ?? 'N/A' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Payment Method</dt>
            <dd class="text-gray-300">{{ ucfirst($transaction->payment_method) }}</dd>
        </dl>
    </div>
</div>
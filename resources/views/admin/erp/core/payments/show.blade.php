@extends('admin.layouts.app')

@section('title', 'Payments')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Payment Details</h1>
        <p class="text-gray-400 mt-1">{{ $payment->amount }} - {{ $payment->payment_date?->format('d/m/Y') }}</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <h2 class="text-lg font-semibold text-white mb-4">Payment Information</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Amount</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ number_format($payment->amount, 2) }}</dd>

            <dt class="text-sm font-medium text-gray-300">Bank Account</dt>
            <dd class="text-gray-300">{{ $payment->bankAccount->bank_name ?? 'N/A' }} ({{ $payment->bankAccount->account_number ?? 'N/A' }})</dd>

            <dt class="text-sm font-medium text-gray-300">Payment Method</dt>
            <dd class="text-gray-300">{{ $payment->payment_method ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Reference</dt>
            <dd class="text-gray-300">{{ $payment->reference ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Status</dt>
            <dd class="{{ $payment->status ?? 'completed' == 'completed' ? 'text-green-300' : 'text-gray-300' }}">
                {{ ucfirst($payment->status ?? 'completed') }}
            </dd>

            <dt class="text-sm font-medium text-gray-300">Date</dt>
            <dd class="text-gray-300">{{ $payment->payment_date?->format('d/m/Y') }}</dd>

            <dt class="text-sm font-medium text-gray-300">Notes</dt>
            <dd class="text-gray-300">{{ $payment->notes ?: '-' }}</dd>
        </dl>
    </div>

    <div>
        <h2 class="text-lg font-semibold text-white mb-4 mt-6">Related Records</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Linked Invoice</dt>
            <dd class="text-gray-300">
                @if($payment->invoice_id)
                    <a href="{{ route('admin.erp.sales.invoices.show', $payment->invoice_id) }}"
                       class="hover:text-[var(--color-gold)]">
                        {{ $payment->invoice->invoice_number ?? 'N/A' }}
                    </a>
                @else
                    N/A
                @endif
            </dd>

            <dt class="text-sm font-medium text-gray-300">Linked Bill</dt>
            <dd class="text-gray-300">
                @if($payment->bill_id)
                    <a href="{{ route('admin.erp.purchasing.bills.show', $payment->bill_id) }}"
                       class="hover:text-[var(--color-gold)]">
                        {{ $payment->bill->bill_number ?? 'N/A' }}
                    </a>
                @else
                    N/A
                @endif
            </dd>
        </dl>

        <dt class="text-sm font-medium text-gray-300">User</dt>
        <dd class="text-gray-300">{{ $payment->user->name ?? 'N/A' }}</dd>
    </div>
</div>
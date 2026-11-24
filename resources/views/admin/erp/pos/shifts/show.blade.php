@extends('admin.layouts.app')

@section('title', 'POS Shift Details')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">POS Shift Details</h1>
        <p class="text-gray-400 mt-1">{{ $shift->posDevice->device_name ?? 'Shift' }}</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <h2 class="text-lg font-semibold text-white mb-4">Shift Information</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Device</dt>
            <dd class="text-gray-300">{{ $shift->posDevice->device_name ?? 'N/A' }}</dd>

            <dt class="text-sm font-medium text-gray-300">User</dt>
            <dd class="text-gray-300">{{ $shift->user->name ?? 'N/A' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Status</dt>
            <dd class="{{ $shift->status == 'open' ? 'text-green-300' : 'text-gray-300' }}">{{ ucfirst($shift->status) }}</dd>

            <dt class="text-sm font-medium text-gray-300">Opened At</dt>
            <dd class="text-gray-300">{{ $shift->opened_at?->format('d/m/Y H:i') }}</dd>

            <dt class="text-sm font-medium text-gray-300">Closed At</dt>
            <dd class="text-gray-300">{{ $shift->closed_at?->format('d/m/Y H:i') ?? 'Open' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Opening Cash</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ number_format($shift->opening_cash, 2) }}</dd>

            <dt class="text-sm font-medium text-gray-300">Closing Cash</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $shift->closing_cash ? number_format($shift->closing_cash, 2) : 'N/A' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Expected Cash</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $shift->expected_cash ? number_format($shift->expected_cash, 2) : 'N/A' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Variance</dt>
            <dd class="font-mono {{ $shift->variance > 0 ? 'text-green-300' : ($shift->variance < 0 ? 'text-red-300' : 'text-[var(--color-gold)]') }}">{{ $shift->variance ? number_format($shift->variance, 2) : 'N/A' }}</dd>
        </dl>
    </div>

    <div>
        <h2 class="text-lg font-semibold text-white mb-4 mt-6">Related Records</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Transactions</dt>
            <dd class="text-gray-300">{{ $shift->transactions->count() }} {{ $shift->transactions->count() > 1 ? 'transactions' : 'transaction' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Cash Drawer Operations</dt>
            <dd class="text-gray-300">{{ $shift->cashDrawerOperations->count() }} {{ $shift->cashDrawerOperations->count() > 1 ? 'operations' : 'operation' }}</dd>
        </dl>
    </div>
</div>
@endsection
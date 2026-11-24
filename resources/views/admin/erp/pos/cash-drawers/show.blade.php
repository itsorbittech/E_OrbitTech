@extends('admin.layouts.app')

@section('title', 'Cash Drawer Details')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Cash Drawer Details</h1>
        <p class="text-gray-400 mt-1">{{ $drawer->shift->posDevice->device_name ?? 'Cash Drawer' }}</p>
    </div>
    <a href="{{ route('admin.erp.pos.cash-drawers.edit', $drawer) }}"
       class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Edit
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <h2 class="text-lg font-semibold text-white mb-4">Cash Drawer Information</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Shift</dt>
            <dd class="text-gray-300">{{ $drawer->shift->posDevice->device_name ?? 'N/A' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Status</dt>
            <dd class="{{ $drawer->status == 'open' ? 'text-green-300' : 'text-gray-300' }}">{{ ucfirst($drawer->status) }}</dd>

            <dt class="text-sm font-medium text-gray-300">Opening Amount</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ number_format($drawer->opening_amount, 2) }}</dd>

            <dt class="text-sm font-medium text-gray-300">Closing Amount</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $drawer->closing_amount ? number_format($drawer->closing_amount, 2) : 'N/A' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Expected Amount</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $drawer->expected_amount ? number_format($drawer->expected_amount, 2) : 'N/A' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Variance</dt>
            <dd class="font-mono {{ $drawer->variance > 0 ? 'text-green-300' : ($drawer->variance < 0 ? 'text-red-300' : 'text-[var(--color-gold)]') }}">{{ $drawer->variance ? number_format($drawer->variance, 2) : 'N/A' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Opened At</dt>
            <dd class="text-gray-300">{{ $drawer->opened_at?->format('d/m/Y H:i') }}</dd>

            <dt class="text-sm font-medium text-gray-300">Closed At</dt>
            <dd class="text-gray-300">{{ $drawer->closed_at?->format('d/m/Y H:i') ?? 'Open' }}</dd>
        </dl>
    </div>

    <div>
        <h2 class="text-lg font-semibold text-white mb-4 mt-6">Related Records</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Shift</dt>
            <dd class="text-gray-300">
                <a href="{{ route('admin.erp.pos.shifts.show', $drawer->shift_id) }}"
                   class="hover:text-[var(--color-gold)]">
                    {{ $drawer->shift->posDevice->device_name ?? 'N/A' }}
                </a>
            </dd>
        </dl>
    </div>
</div>
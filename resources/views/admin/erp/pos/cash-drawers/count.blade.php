@extends('admin.layouts.app')

@section('title', 'Count Cash Drawer')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Count Cash Drawer</h1>
        <p class="text-gray-400 mt-1">{{ $drawer->shift->posDevice->device_name ?? 'Cash Drawer' }}</p>
    </div>
    <a href="{{ route('admin.erp.pos.cash-drawers.show', $drawer) }}"
       class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Back to Details
    </a>
</div>

<form method="POST" action="{{ route('admin.erp.pos.cash-drawers.count', $drawer) }}" class="space-y-6">
    @csrf

    <div class="bg-[var(--color-ink)] rounded-xl border border-gray-800 p-6">
        <h2 class="text-lg font-semibold text-white mb-4">Count Details</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Opening Amount</label>
                <input type="text" value="{{ number_format($drawer->opening_amount, 2) }}" readonly class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus-border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Expected Amount</label>
                <input type="text" value="{{ number_format($drawer->expected_amount ?? 0, 2) }}" readonly class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus-border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Counted Amount <span class="text-red-500">*</span></label>
                <input type="number" name="counted_amount" step="0.01" min="0" required class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus-border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Notes</label>
                <textarea name="notes" rows="2" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus-border-transparent"></textarea>
            </div>
        </div>
    </div>

    <div class="flex justify-end gap-3 pt-4 border-t border-gray-800">
        <a href="{{ route('admin.erp.pos.cash-drawers.show', $drawer) }}" class="bg-gray-700 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg font-medium transition-colors">Cancel</a>
        <button type="submit" class="bg-[var(--color-red)] hover:bg-[var(--color-red)]/90 text-white px-6 py-2.5 rounded-lg font-medium transition-colors flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            Submit Count
        </button>
    </div>
</form>
@extends('admin.layouts.app')

@section('title', 'Stock Movements')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Stock Movements</h1>
        <p class="text-gray-400 mt-1">Track all inventory movements</p>
    </div>
    <a href="{{ route('admin.erp.inventory.stock-movements.create') }}"
       class="bg-[var(--color-red)] hover:bg-[var(--color-red)]/90 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        New Movement
    </a>
</div>

{{-- Filters --}}
<div class="bg-[var(--color-ink)] rounded-xl border border-gray-800 p-4 mb-6">
    <form method="GET" class="flex flex-wrap gap-4">
        <div class="flex-1 min-w-[200px]">
            <label class="block text-sm font-medium text-gray-300 mb-1">Product</label>
            <select name="product_id" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
                <option value="">All Products</option>
                @foreach($products as $product)
                    <option value="{{ $product->_id }}" {{ request('product_id') == $product->_id ? 'selected' : '' }}>
                        {{ $product->name }} ({{ $product->sku }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="flex-1 min-w-[150px]">
            <label class="block text-sm font-medium text-gray-300 mb-1">Type</label>
            <select name="type" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
                <option value="">All Types</option>
                @foreach($types as $type)
                    <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>
                        {{ ucfirst($type) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="flex-1 min-w-[150px]">
            <label class="block text-sm font-medium text-gray-300 mb-1">Location</label>
            <select name="location_id" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
                <option value="">All Locations</option>
                @foreach($locations as $location)
                    <option value="{{ $location->_id }}" {{ request('location_id') == $location->_id ? 'selected' : '' }}>
                        {{ $location->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="flex-1 min-w-[150px]">
            <label class="block text-sm font-medium text-gray-300 mb-1">Date From</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
        </div>
        <div class="flex-1 min-w-[150px]">
            <label class="block text-sm font-medium text-gray-300 mb-1">Date To</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="bg-[var(--color-red)] hover:bg-[var(--color-red)]/90 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                Filter
            </button>
            <a href="{{ route('admin.erp.inventory.stock-movements.index') }}" class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                Clear
            </a>
        </div>
    </form>
</div>

{{-- Stock Movements Table --}}
<div class="bg-[var(--color-ink)] rounded-xl border border-gray-800 overflow-hidden">
    @if($stockMovements->isEmpty())
        <div class="p-12 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
            <h3 class="text-lg font-medium text-white mb-1">No Stock Movements</h3>
            <p class="text-gray-400 mb-4">Record stock movements to track inventory changes.</p>
            <a href="{{ route('admin.erp.inventory.stock-movements.create') }}" class="inline-flex items-center gap-2 bg-[var(--color-red)] hover:bg-[var(--color-red)]/90 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                Record Movement
            </a>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-900/50 border-b border-gray-800">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Date</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Type</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Product</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">From Location</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">To Location</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Quantity</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Batch</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Reference</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @foreach($stockMovements as $movement)
                        <tr class="hover:bg-gray-900/50 transition-colors">
                            <td class="px-4 py-3 text-gray-300">{{ $movement->movement_date?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    @php
                                        $colors = [
                                            'in' => 'bg-green-900/30 text-green-300',
                                            'out' => 'bg-red-900/30 text-red-300',
                                            'transfer' => 'bg-blue-900/30 text-blue-300',
                                            'adjustment' => 'bg-yellow-900/30 text-yellow-300',
                                            'return' => 'bg-purple-900/30 text-purple-300',
                                            'waste' => 'bg-orange-900/30 text-orange-300',
                                            'production' => 'bg-indigo-900/30 text-indigo-300',
                                        ];
                                    @endphp
                                    {{ $colors[$movement->type] ?? 'bg-gray-700 text-gray-300' }}">
                                    {{ ucfirst($movement->type) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-white">{{ $movement->product->name ?? 'N/A' }}</div>
                                <div class="text-sm text-gray-400">{{ $movement->product->sku }}</div>
                            </td>
                            <td class="px-4 py-3 text-gray-300">{{ $movement->fromLocation->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-gray-300">{{ $movement->toLocation->name ?? '-' }}</td>
                            <td class="px-4 py-3 font-mono text-right {{ $movement->quantity > 0 ? 'text-green-400' : 'text-red-400' }}">
                                {{ $movement->quantity > 0 ? '+' : '' }}{{ number_format($movement->quantity, 2) }}
                            </td>
                            <td class="px-4 py-3 font-mono text-white">{{ $movement->batch->batch_number ?? '-' }}</td>
                            <td class="px-4 py-3 text-gray-300">
                                @if($movement->reference_type && $movement->reference_id)
                                    {{ $movement->reference_type }}: {{ $movement->reference_id }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.erp.inventory.stock-movements.show', $movement) }}"
                                   class="text-gray-400 hover:text-white transition-colors"
                                   title="View">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="px-4 py-3 border-t border-gray-800">
            {{ $stockMovements->links() }}
        </div>
    @endif
</div>
@endsection
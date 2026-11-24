@extends('admin.layouts.app')

@section('title', 'Expiring Batches')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Expiring Batches</h1>
        <p class="text-gray-400 mt-1">Batches approaching expiry date</p>
    </div>
    <a href="{{ route('admin.erp.inventory.batches.index') }}"
       class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Back to List
    </a>
</div>

<div class="bg-[var(--color-ink)] rounded-xl border border-gray-800 overflow-hidden">
    @if($batches->isEmpty())
        <div class="p-12 text-center">
            <svg class="w-16 h-16 mx-auto text-green-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <h3 class="text-lg font-medium text-white mb-1">No Expiring Batches</h3>
            <p class="text-gray-400 mb-4">No batches are due to expire soon.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-900/50 border-b border-gray-800">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Batch Number</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Product</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Expiry Date</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Days Remaining</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Unit Cost</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @foreach($batches as $batch)
                        <tr class="hover:bg-gray-900/50 transition-colors">
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.erp.inventory.batches.show', $batch) }}" class="font-mono text-[var(--color-gold)] hover:underline">
                                    {{ $batch->batch_number }}
                                </a>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-white">{{ $batch->product->name ?? 'N/A' }}</div>
                            </td>
                            <td class="px-4 py-3 text-gray-300">{{ $batch->expiry_date?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 font-mono text-red-300">{{ $batch->days_until_expiry ?? 'N/A' }}</td>
                            <td class="px-4 py-3 font-mono text-white text-right">{{ number_format($batch->unit_cost ?? 0, 2) }}</td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.erp.inventory.batches.show', $batch) }}" class="text-gray-400 hover:text-white transition-colors" title="View">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-gray-800">
            {{ $batches->links() }}
        </div>
    @endif
</div>
@endsection
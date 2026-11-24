@extends('admin.layouts.app')

@section('title', 'Journal Entries')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Journal Entries</h1>
        <p class="text-gray-400 mt-1">Manage journal entries</p>
    </div>
    <a href="{{ route('admin.erp.accounting.journal-entries.create') }}"
       class="bg-[var(--color-red)] hover:bg-[var(--color-red)]/90 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        New Journal Entry
    </a>
</div>

{{-- Filters --}}
<div class="bg-[var(--color-ink)] rounded-xl border border-gray-800 p-4 mb-6">
    <form method="GET" class="flex flex-wrap gap-4">
        <div class="flex-1 min-w-[200px]">
            <label class="block text-sm font-medium text-gray-300 mb-1">Company</label>
            <select name="company_id" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
                <option value="">All Companies</option>
                @foreach($companies as $company)
                    <option value="{{ $company->_id }}" {{ request('company_id') == $company->_id ? 'selected' : '' }}>
                        {{ $company->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="flex-1 min-w-[150px]">
            <label class="block text-sm font-medium text-gray-300 mb-1">Status</label>
            <select name="status" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
                <option value="">All Statuses</option>
                @foreach($statuses as $status)
                    <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                        {{ ucfirst($status) }}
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
            <a href="{{ route('admin.erp.accounting.journal-entries.index') }}" class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                Clear
            </a>
        </div>
    </form>
</div>

{{-- Journal Entries Table --}}
<div class="bg-[var(--color-ink)] rounded-xl border border-gray-800 overflow-hidden">
    @if($journalEntries->isEmpty())
        <div class="p-12 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <h3 class="text-lg font-medium text-white mb-1">No Journal Entries</h3>
            <p class="text-gray-400 mb-4">Create a journal entry to record financial transactions.</p>
            <a href="{{ route('admin.erp.accounting.journal-entries.create') }}" class="inline-flex items-center gap-2 bg-[var(--color-red)] hover:bg-[var(--color-red)]/90 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                Create Journal Entry
            </a>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-900/50 border-b border-gray-800">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Entry Number</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Date</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Type</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Amount</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Description</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @foreach($journalEntries as $je)
                        <tr class="hover:bg-gray-900/50 transition-colors">
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.erp.accounting.journal-entries.show', $je) }}" class="font-mono text-[var(--color-gold)] hover:underline">
                                    {{ $je->entry_number }}
                                </a>
                            </td>
                            <td class="px-4 py-3 text-gray-300">{{ $je->entry_date?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-700 text-gray-300">
                                    {{ ucfirst($je->type) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    @php
                                        $colors = [
                                            'draft' => 'bg-gray-700 text-gray-300',
                                            'posted' => 'bg-green-900/30 text-green-300',
                                            'reversed' => 'bg-red-900/30 text-red-300',
                                        ];
                                    @endphp
                                    {{ $colors[$je->status] ?? 'bg-gray-700 text-gray-300' }}">
                                    {{ ucfirst($je->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 font-mono text-white text-right">{{ $je->company->currency ?? 'PKR' }} {{ number_format($je->total_amount, 2) }}</td>
                            <td class="px-4 py-3 text-gray-300 max-w-xs truncate">{{ $je->description ?? '-' }}</td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.erp.accounting.journal-entries.show', $je) }}"
                                       class="text-gray-400 hover:text-white transition-colors"
                                       title="View">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                    @if($je->status === 'draft')
                                        <a href="{{ route('admin.erp.accounting.journal-entries.edit', $je) }}"
                                           class="text-gray-400 hover:text-[var(--color-gold)] transition-colors"
                                           title="Edit">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.49 4.49l-3.53 3.53M12 12l-3.53 3.53M15 9l3.53 3.53M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        </a>
                                        <form method="POST" action="{{ route('admin.erp.accounting.journal-entries.post', $je) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="text-gray-400 hover:text-green-400 transition-colors" title="Post" onclick="return confirm('Post this journal entry?')">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @elseif($je->status === 'posted')
                                        <form method="POST" action="{{ route('admin.erp.accounting.journal-entries.reverse', $je) }}" class="inline">
                                            @csrf
                                            <input type="date" name="reversal_date" value="{{ now()->format('Y-m-d') }}" class="hidden">
                                            <button type="submit" class="text-gray-400 hover:text-red-400 transition-colors" title="Reverse" onclick="return confirm('Reverse this journal entry? This will create a reversal entry.')">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="px-4 py-3 border-t border-gray-800">
            {{ $journalEntries->links() }}
        </div>
    @endif
</div>
@endsection
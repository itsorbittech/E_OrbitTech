@extends('admin.layouts.app')

@section('title', 'Journal Entry Details')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Journal Entry Details</h1>
        <p class="text-gray-400 mt-1">{{ $journalEntry->je_number }}</p>
    </div>
    <a href="{{ route('admin.erp.accounting.journal-entries.edit', $journalEntry) }}"
       class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Edit
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <h2 class="text-lg font-semibold text-white mb-4">Entry Information</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Entry Number</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $journalEntry->je_number }}</dd>

            <dt class="text-sm font-medium text-gray-300">Date</dt>
            <dd class="text-gray-300">{{ $journalEntry->journal_date?->format('d/m/Y') }}</dd>

            <dt class="text-sm font-medium text-gray-300">Reference</dt>
            <dd class="text-gray-300">{{ $journalEntry->reference ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Status</dt>
            <dd class="{{ $journalEntry->status == 'posted' ? 'text-green-300' : 'text-yellow-300' }}">{{ ucfirst($journalEntry->status) }}</dd>

            <dt class="text-sm font-medium text-gray-300">Company</dt>
            <dd class="text-gray-300">{{ $journalEntry->company->name ?? 'N/A' }}</dd>
        </dl>
    </div>

    <div>
        <h2 class="text-lg font-semibold text-white mb-4 mt-6">Entry Lines</h2>
        @if($journalEntry->lines->isEmpty())
            <p class="text-gray-400">No lines.</p>
        @else
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-gray-400 text-left">
                        <th class="pb-2">Account</th>
                        <th class="pb-2 text-right">Debit</th>
                        <th class="pb-2 text-right">Credit</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @foreach($journalEntry->lines as $line)
                        <tr>
                            <td class="py-2 text-white">{{ $line->account->account_code ?? '-' }}</td>
                            <td class="py-2 font-mono text-[var(--color-gold)] text-right">{{ number_format($line->debit, 2) }}</td>
                            <td class="py-2 font-mono text-[var(--color-gold)] text-right">{{ number_format($line->credit, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
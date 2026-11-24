@extends('admin.layouts.app')

@section('title', 'Edit Journal Entry')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Edit Journal Entry</h1>
        <p class="text-gray-400 mt-1">{{ $journalEntry->je_number }}</p>
    </div>
    <a href="{{ route('admin.erp.accounting.journal-entries.show', $journalEntry) }}"
       class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Back to Details
    </a>
</div>

<form method="POST" action="{{ route('admin.erp.accounting.journal-entries.update', $journalEntry) }}" class="space-y-6">
    @csrf
    @method('PUT')

    <div class="bg-[var(--color-ink)] rounded-xl border border-gray-800 p-6">
        <h2 class="text-lg font-semibold text-white mb-4">Journal Entry Details</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Company</label>
                <select name="company_id" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
                    @foreach($companies as $company)
                        <option value="{{ $company->_id }}" {{ $journalEntry->company_id == $company->_id ? 'selected' : '' }}>
                            {{ $company->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Journal Entry Number</label>
                <input type="text" name="je_number" value="{{ $journalEntry->je_number }}" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Date <span class="text-red-500">*</span></label>
                <input type="date" name="journal_date" value="{{ $journalEntry->journal_date?->format('Y-m-d') }}" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Reference</label>
                <input type="text" name="reference" value="{{ $journalEntry->reference }}" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
            </div>
        </div>
    </div>

    <div class="flex justify-end gap-3 pt-4 border-t border-gray-800">
        <a href="{{ route('admin.erp.accounting.journal-entries.show', $journalEntry) }}" class="bg-gray-700 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg font-medium transition-colors">Cancel</a>
        <button type="submit" class="bg-[var(--color-red)] hover:bg-[var(--color-red)]/90 text-white px-6 py-2.5 rounded-lg font-medium transition-colors flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            Update Journal Entry
        </button>
    </div>
</form>
@endsection
@extends('admin.layouts.app')

@section('title', 'Create Journal Entry')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Create Journal Entry</h1>
        <p class="text-gray-400 mt-1">Record an accounting journal entry</p>
    </div>
    <a href="{{ route('admin.erp.accounting.journal-entries.index') }}"
       class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Back to List
    </a>
</div>

<form method="POST" action="{{ route('admin.erp.accounting.journal-entries.store') }}" class="space-y-6">
    @csrf

    <div class="bg-[var(--color-ink)] rounded-xl border border-gray-800 p-6">
        <h2 class="text-lg font-semibold text-white mb-4">Journal Entry Details</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Company <span class="text-red-500">*</span></label>
                <select name="company_id" required class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
                    @foreach($companies as $company)
                        <option value="{{ $company->_id }}">{{ $company->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Journal Entry Number</label>
                <input type="text" name="je_number" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Date <span class="text-red-500">*</span></label>
                <input type="date" name="journal_date" required value="{{ now()->format('Y-m-d') }}" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Reference</label>
                <input type="text" name="reference" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
            </div>
        </div>
    </div>

    <div class="bg-[var(--color-ink)] rounded-xl border border-gray-800 p-6 mt-6">
        <h2 class="text-lg font-semibold text-white mb-4">Journal Lines</h2>
        <p class="text-gray-400 mb-4">Add accounting lines</p>
        <div class="space-y-3">
            @for($i = 0; $i < 1; $i++)
                <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Account <span class="text-red-500">*</span></label>
                        <select name="journal_lines[{{ $i }}][account_id]" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
                            <option value="">Select Account</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Debit <span class="text-red-500">*</span></label>
                        <input type="number" name="journal_lines[{{ $i }}][debit]" step="0.01" min="0" value="0" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Credit <span class="text-red-500">*</span></label>
                        <input type="number" name="journal_lines[{{ $i }}][credit]" step="0.01" min="0" value="0" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Description</label>
                        <input type="text" name="journal_lines[{{ $i }}][description]" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
                    </div>
                </div>
            @endfor
        </div>
        <button type="button" id="add-line-btn" class="mt-3 text-[var(--color-red)] hover:text-[var(--color-gold)] transition-colors font-medium">Add Another Line</button>
    </div>

    <div class="flex justify-end gap-3 pt-4 border-t border-gray-800">
        <a href="{{ route('admin.erp.accounting.journal-entries.index') }}" class="bg-gray-700 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg font-medium transition-colors">Cancel</a>
        <button type="submit" class="bg-[var(--color-red)] hover:bg-[var(--color-red)]/90 text-white px-6 py-2.5 rounded-lg font-medium transition-colors flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            Create Journal Entry
        </button>
    </div>
</form>

<script>
    document.getElementById('add-line-btn').addEventListener('click', function() {
        // Add new journal line via DOM clone
        const container = document.querySelector('.bg-\\[var\\(--color-ink\\]\\');
        alert('Use JS to clone lines');
    });
</script>
@endsection
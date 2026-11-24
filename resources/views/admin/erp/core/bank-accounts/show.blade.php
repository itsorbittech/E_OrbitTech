@extends('admin.layouts.app')

@section('title', 'Bank Account Details')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Bank Account Details</h1>
        <p class="text-gray-400 mt-1">{{ $bankAccount->bank_name }} ({{ $bankAccount->account_number }})</p>
    </div>
    <a href="{{ route('admin.erp.core.bank-accounts.edit', $bankAccount) }}"
       class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Edit
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <h2 class="text-lg font-semibold text-white mb-4">Bank Account Information</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Account Title</dt>
            <dd class="font-medium text-white">{{ $bankAccount->account_title }}</dd>

            <dt class="text-sm font-medium text-gray-300">Account Number</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $bankAccount->account_number }}</dd>

            <dt class="text-sm font-medium text-gray-300">Bank Name</dt>
            <dd class="text-gray-300">{{ $bankAccount->bank_name }}</dd>

            <dt class="text-sm font-medium text-gray-300">Branch Name</dt>
            <dd class="text-gray-300">{{ $bankAccount->branch_name ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Branch Code</dt>
            <dd class="text-gray-300">{{ $bankAccount->branch_code ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">SWIFT / BIC</dt>
            <dd class="text-gray-300">{{ $bankAccount->swift_code ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">IBAN</dt>
            <dd class="text-gray-300">{{ $bankAccount->iban ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Currency</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $bankAccount->currency }}</dd>

            <dt class="text-sm font-medium text-gray-300">Account Type</dt>
            <dd class="text-gray-300">{{ ucfirst(str_replace('_', ' ', $bankAccount->account_type)) }}</dd>

            <dt class="text-sm font-medium text-gray-300">Opening Balance</dt>
            <dd class="font-mono text-white">{{ $bankAccount->currency }} {{ number_format($bankAccount->opening_balance ?? 0, 2) }}</dd>

            <dt class="text-sm font-medium text-gray-300">Current Balance</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $bankAccount->currency }} {{ number_format($bankAccount->current_balance ?? 0, 2) }}</dd>

            <dt class="text-sm font-medium text-gray-300">Status</dt>
            <dd class="{{ $bankAccount->is_active ? 'text-green-300' : 'text-red-300' }}">
                {{ $bankAccount->is_active ? 'Active' : 'Inactive' }}
            </dd>

            <dt class="text-sm font-medium text-gray-300">Is Default</dt>
            <dd class="text-gray-300">{{ $bankAccount->is_default ? 'Yes' : 'No' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Company</dt>
            <dd class="text-gray-300">
                <a href="{{ route('admin.erp.core.companies.show', $bankAccount->company) }}" class="hover:text-[var(--color-gold)]">
                    {{ $bankAccount->company->name ?? 'N/A' }}
                </a>
            </dd>
        </dl>
    </div>

    <div>
        <h2 class="text-lg font-semibold text-white mb-4">GL Account</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Account ID</dt>
            <dd class="text-gray-300">{{ $bankAccount->account_id ?? '-' }}</dd>
        </dl>

        <h2 class="text-lg font-semibold text-white mb-4 mt-6">Reconciliation</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Last Reconciled</dt>
            <dd class="text-gray-300">{{ $bankAccount->last_reconciled_at ? $bankAccount->last_reconciled_at->format('d/m/Y H:i') : 'Never' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Reconciled Balance</dt>
            <dd class="font-mono text-white">{{ $bankAccount->last_reconciled_balance ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Notes</dt>
            <dd class="text-gray-300">{{ $bankAccount->reconciliation_notes ?? '-' }}</dd>
        </dl>

        <h2 class="text-lg font-semibold text-white mb-4 mt-6">Related Records</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Payments</dt>
            <dd class="text-gray-300">{{ $bankAccount->payments->count() }} {{ $bankAccount->payments->count() > 1 ? 'payments' : 'payment' }}</dd>
        </dl>
    </div>
</div>
@endsection
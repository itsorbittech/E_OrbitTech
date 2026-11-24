@extends('admin.layouts.app')

@section('title', 'Trial Balance')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Trial Balance</h1>
        <p class="text-gray-400 mt-1">View all account balances</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('admin.erp.accounting.trial-balance.by-type') }}"
           class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
            </svg>
            By Type
        </a>
        <a href="{{ route('admin.erp.accounting.trial-balance.print') }}"
           class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4"/>
            </svg>
            Print
        </a>
    </div>
</div>

<div class="bg-[var(--color-ink)] rounded-xl border border-gray-800 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-900/50 border-b border-gray-800">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Account Code</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Account Name</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Type</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Debit</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Credit</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800">
                @foreach($accounts as $account)
                    <tr class="hover:bg-gray-900/50 transition-colors">
                        <td class="px-4 py-3 font-mono text-[var(--color-gold)]">{{ $account->account_code }}</td>
                        <td class="px-4 py-3 font-medium text-white">{{ $account->account_name }}</td>
                        <td class="px-4 py-3 text-gray-300">{{ ucfirst(str_replace('_', ' ', $account->account_type)) }}</td>
                        <td class="px-4 py-3 font-mono text-[var(--color-gold)] text-right">{{ number_format($account->total_debits ?? 0, 2) }}</td>
                        <td class="px-4 py-3 font-mono text-[var(--color-gold)] text-right">{{ number_format($account->total_credits ?? 0, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-gray-900/50 border-t border-gray-800">
                <tr>
                    <td colspan="3" class="px-4 py-3 font-medium text-white text-right">Total</td>
                    <td class="px-4 py-3 font-mono text-[var(--color-gold)] text-right">{{ number_format($totalDebits, 2) }}</td>
                    <td class="px-4 py-3 font-mono text-[var(--color-gold)] text-right">{{ number_format($totalCredits, 2) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
</div>
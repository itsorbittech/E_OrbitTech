@extends('admin.layouts.app')

@section('title', 'Trial Balance by Type')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Trial Balance by Type</h1>
        <p class="text-gray-400 mt-1">Grouped by account type</p>
    </div>
    <a href="{{ route('admin.erp.accounting.trial-balance.index') }}"
       class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Back to Trial Balance
    </a>
</div>

<div class="bg-[var(--color-ink)] rounded-xl border border-gray-800 p-6">
    <h2 class="text-lg font-semibold text-white mb-4">Trial Balance by Account Type</h2>
    <div class="space-y-6">
        @php
            $grouped = $accounts->groupBy('account_type');
            $types = ['asset', 'liability', 'equity', 'income', 'expense', 'cost_of_goods_sold'];
        @endphp

        @foreach($types as $type)
            @php $group = $grouped->get($type); @endphp
            @if($group && $group->isNotEmpty())
                <div>
                    <h3 class="text-[var(--color-gold)] font-semibold text-sm uppercase tracking-wider mb-2">{{ ucfirst(str_replace('_', ' ', $type)) }}</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-900/50 border-b border-gray-800">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Account Code</th>
                                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Account Name</th>
                                    <th class="px-4 py-2 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Debit</th>
                                    <th class="px-4 py-2 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Credit</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-800">
                                @foreach($group as $account)
                                    <tr class="hover:bg-gray-900/50 transition-colors">
                                        <td class="px-4 py-2 font-mono text-[var(--color-gold)]">{{ $account->account_code }}</td>
                                        <td class="px-4 py-2 font-medium text-white">{{ $account->account_name }}</td>
                                        <td class="px-4 py-2 font-mono text-[var(--color-gold)] text-right">{{ number_format($account->total_debits ?? 0, 2) }}</td>
                                        <td class="px-4 py-2 font-mono text-[var(--color-gold)] text-right">{{ number_format($account->total_credits ?? 0, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
</div>
</div>
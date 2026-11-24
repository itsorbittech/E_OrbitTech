@extends('admin.layouts.app')

@section('title', 'Chart of Accounts')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Chart of Accounts</h1>
        <p class="text-gray-400 mt-1">Manage chart of accounts</p>
    </div>
    <a href="{{ route('admin.erp.accounting.accounts.create') }}"
       class="bg-[var(--color-red)] hover:bg-[var(--color-red)]/90 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        New Account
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
            <label class="block text-sm font-medium text-gray-300 mb-1">Status</label>
            <select name="is_active" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
                <option value="">All</option>
                <option value="1" {{ request('is_active') == '1' ? 'selected' : '' }}>Active</option>
                <option value="0" {{ request('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <div class="flex-1 min-w-[200px]">
            <label class="block text-sm font-medium text-gray-300 mb-1">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Code, name..." class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="bg-[var(--color-red)] hover:bg-[var(--color-red)]/90 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                Filter
            </button>
            <a href="{{ route('admin.erp.accounting.accounts.index') }}" class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                Clear
            </a>
        </div>
    </form>
</div>

{{-- View Toggle --}}
<div class="flex items-center gap-2 mb-4">
    <a href="{{ route('admin.erp.accounting.accounts.index') }}" class="px-3 py-1.5 rounded-lg text-sm font-medium {{ !request('view') ? 'bg-[var(--color-red)] text-white' : 'bg-gray-700 text-gray-300 hover:bg-gray-600' }}">
        List View
    </a>
    <a href="{{ route('admin.erp.accounting.accounts.tree') }}" class="px-3 py-1.5 rounded-lg text-sm font-medium {{ request('view') === 'tree' ? 'bg-[var(--color-red)] text-white' : 'bg-gray-700 text-gray-300 hover:bg-gray-600' }}">
        Tree View
    </a>
</div>

{{-- Accounts Table --}}
<div class="bg-[var(--color-ink)] rounded-xl border border-gray-800 overflow-hidden">
    @if($accounts->isEmpty())
        <div class="p-12 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            <h3 class="text-lg font-medium text-white mb-1">No Accounts</h3>
            <p class="text-gray-400 mb-4">Create your chart of accounts.</p>
            <a href="{{ route('admin.erp.accounting.accounts.create') }}" class="inline-flex items-center gap-2 bg-[var(--color-red)] hover:bg-[var(--color-red)]/90 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                Create Account
            </a>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-900/50 border-b border-gray-800">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Code</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Name</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Type</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Sub Type</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Parent</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Currency</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Control</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @foreach($accounts as $account)
                        <tr class="hover:bg-gray-900/50 transition-colors">
                            <td class="px-4 py-3 font-mono text-[var(--color-gold)]">{{ $account->code }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.erp.accounting.accounts.show', $account) }}" class="font-medium text-white hover:text-[var(--color-gold)]">
                                    {{ $account->name }}
                                </a>
                                @if($account->name_ur)
                                    <div class="text-sm text-gray-400">{{ $account->name_ur }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    @php
                                        $colors = [
                                            'asset' => 'bg-green-900/30 text-green-300',
                                            'liability' => 'bg-red-900/30 text-red-300',
                                            'equity' => 'bg-purple-900/30 text-purple-300',
                                            'revenue' => 'bg-blue-900/30 text-blue-300',
                                            'expense' => 'bg-orange-900/30 text-orange-300',
                                        ];
                                    @endphp
                                    {{ $colors[$account->type] ?? 'bg-gray-700 text-gray-300' }}">
                                    {{ ucfirst($account->type) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-300">{{ $account->sub_type ? ucfirst(str_replace('_', ' ', $account->sub_type)) : '-' }}</td>
                            <td class="px-4 py-3">{{ $account->parent->code ?? '-' }} {{ $account->parent->name ? '(' . $account->parent->name . ')' : '' }}</td>
                            <td class="px-4 py-3 font-mono text-white">{{ $account->currency }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $account->is_control ? 'bg-yellow-900/30 text-yellow-300' : 'bg-gray-700 text-gray-300' }}">
                                    {{ $account->is_control ? 'Yes' : 'No' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $account->is_active ? 'bg-green-900/30 text-green-300' : 'bg-red-900/30 text-red-300' }}">
                                    {{ $account->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.erp.accounting.accounts.show', $account) }}"
                                       class="text-gray-400 hover:text-white transition-colors"
                                       title="View">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                    <a href="{{ route('admin.erp.accounting.accounts.edit', $account) }}"
                                       class="text-gray-400 hover:text-[var(--color-gold)] transition-colors"
                                       title="Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.49 4.49l-3.53 3.53M12 12l-3.53 3.53M15 9l3.53 3.53M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.erp.accounting.accounts.toggle-status', $account) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="text-gray-400 hover:text-yellow-300 transition-colors" title="{{ $account->is_active ? 'Deactivate' : 'Activate' }}">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                @if($account->is_active)
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                                @else
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                @endif
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="px-4 py-3 border-t border-gray-800">
            {{ $accounts->links() }}
        </div>
    @endif
</div>
@endsection
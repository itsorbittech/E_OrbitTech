@extends('admin.layouts.app')

@section('title', 'POS Shifts')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">POS Shifts</h1>
        <p class="text-gray-400 mt-1">Manage POS shifts and cash handling</p>
    </div>
    <a href="{{ route('admin.erp.pos.shifts.create') }}"
       class="bg-[var(--color-red)] hover:bg-[var(--color-red)]/90 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Open Shift
    </a>
</div>

{{-- Filters --}}
<div class="bg-[var(--color-ink)] rounded-xl border border-gray-800 p-4 mb-6">
    <form method="GET" class="flex flex-wrap gap-4">
        <div class="flex-1 min-w-[200px]">
            <label class="block text-sm font-medium text-gray-300 mb-1">Device</label>
            <select name="device_id" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
                <option value="">All Devices</option>
                @foreach($devices as $device)
                    <option value="{{ $device->_id }}" {{ request('device_id') == $device->_id ? 'selected' : '' }}>
                        {{ $device->name }} ({{ $device->device_code }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="flex-1 min-w-[150px]">
            <label class="block text-sm font-medium text-gray-300 mb-1">Cashier</label>
            <select name="cashier_id" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-[var(--color-red)] focus:border-transparent">
                <option value="">All Cashiers</option>
                @foreach($cashiers as $cashier)
                    <option value="{{ $cashier->_id }}" {{ request('cashier_id') == $cashier->_id ? 'selected' : '' }}>
                        {{ $cashier->name }}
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
            <a href="{{ route('admin.erp.pos.shifts.index') }}" class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                Clear
            </a>
        </div>
    </form>
</div>

{{-- POS Shifts Table --}}
<div class="bg-[var(--color-ink)] rounded-xl border border-gray-800 overflow-hidden">
    @if($shifts->isEmpty())
        <div class="p-12 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <h3 class="text-lg font-medium text-white mb-1">No POS Shifts</h3>
            <p class="text-gray-400 mb-4">Open a shift to start processing transactions.</p>
            <a href="{{ route('admin.erp.pos.shifts.create') }}" class="inline-flex items-center gap-2 bg-[var(--color-red)] hover:bg-[var(--color-red)]/90 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                Open Shift
            </a>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-900/50 border-b border-gray-800">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Device</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Cashier</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Cash Drawer</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Opened At</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Closed At</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Opening Float</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Expected Cash</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Actual Cash</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @foreach($shifts as $shift)
                        <tr class="hover:bg-gray-900/50 transition-colors">
                            <td class="px-4 py-3">
                                <div class="font-medium text-white">{{ $shift->device->name }}</div>
                                <div class="text-sm text-gray-400">{{ $shift->device->device_code }}</div>
                            </td>
                            <td class="px-4 py-3">{{ $shift->cashier->name ?? 'N/A' }}</td>
                            <td class="px-4 py-3">{{ $shift->cashDrawer->name ?? 'N/A' }}</td>
                            <td class="px-4 py-3 text-gray-300">{{ $shift->opened_at?->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3 text-gray-300">{{ $shift->closed_at?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td class="px-4 py-3 font-mono text-white text-right">{{ $shift->company->currency ?? 'PKR' }} {{ number_format($shift->opening_float, 2) }}</td>
                            <td class="px-4 py-3 font-mono text-white text-right">{{ $shift->company->currency ?? 'PKR' }} {{ number_format($shift->expected_cash, 2) }}</td>
                            <td class="px-4 py-3 font-mono text-right {{ $shift->actual_cash && $shift->actual_cash != $shift->expected_cash ? 'text-red-400' : 'text-white' }}">
                                {{ $shift->actual_cash ? $shift->company->currency ?? 'PKR' . ' ' . number_format($shift->actual_cash, 2) : '-' }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    @php
                                        $colors = [
                                            'open' => 'bg-blue-900/30 text-blue-300',
                                            'closed' => 'bg-gray-700 text-gray-300',
                                            'reconciled' => 'bg-green-900/30 text-green-300',
                                        ];
                                    @endphp
                                    {{ $colors[$shift->status] ?? 'bg-gray-700 text-gray-300' }}">
                                    {{ ucfirst($shift->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.erp.pos.shifts.show', $shift) }}"
                                       class="text-gray-400 hover:text-white transition-colors"
                                       title="View">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                    @if($shift->status === 'open')
                                        <a href="{{ route('admin.erp.pos.shifts.close', $shift) }}"
                                           class="bg-yellow-600 hover:bg-yellow-500 text-white px-3 py-1.5 rounded-lg text-sm font-medium transition-colors"
                                           onclick="return confirm('Close this shift?')">
                                            Close Shift
                                        </a>
                                    @elseif($shift->status === 'closed')
                                        <a href="{{ route('admin.erp.pos.shifts.reconcile', $shift) }}"
                                           class="bg-green-600 hover:bg-green-500 text-white px-3 py-1.5 rounded-lg text-sm font-medium transition-colors"
                                           onclick="return confirm('Reconcile this shift?')">
                                            Reconcile
                                        </a>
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
            {{ $shifts->links() }}
        </div>
    @endif
</div>
@endsection
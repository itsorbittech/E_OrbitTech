@extends('admin.layouts.app')

@section('title', 'Location Details: ' . $location->name)

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Location Details</h1>
        <p class="text-gray-400 mt-1">{{ $location->name }} ({{ $location->code }})</p>
    </div>
    <a href="{{ route('admin.erp.core.locations.edit', $location) }}"
       class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Edit
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <h2 class="text-lg font-semibold text-white mb-4">Location Information</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Code</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $location->code }}</dd>

            <dt class="text-sm font-medium text-gray-300">Name</dt>
            <dd class="font-medium text-white">{{ $location->name }}</dd>

            <dt class="text-sm font-medium text-gray-300">Type</dt>
            <dd class="text-gray-300">{{ ucfirst($location->type) }}</dd>

            <dt class="text-sm font-medium text-gray-300">Company</dt>
            <dd class="text-gray-300">
                <a href="{{ route('admin.erp.core.companies.show', $location->company) }}" class="hover:text-[var(--color-gold)]">
                    {{ $location->company->name ?? 'N/A' }}
                </a>
            </dd>

            <dt class="text-sm font-medium text-gray-300">Address</dt>
            <dd class="text-gray-300">{{ $location->address ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Phone</dt>
            <dd class="text-gray-300">{{ $location->phone ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Email</dt>
            <dd class="text-gray-300">{{ $location->email ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Manager</dt>
            <dd class="text-gray-300">{{ $location->manager->name ?? 'Not assigned' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Active</dt>
            <dd class="{{ $location->is_active ? 'text-green-300' : 'text-red-300' }}">
                {{ $location->is_active ? 'Active' : 'Inactive' }}
            </dd>

            <dt class="text-sm font-medium text-gray-300">Default</dt>
            <dd class="{{ $location->is_default ? 'text-green-300' : 'text-gray-300' }}">
                {{ $location->is_default ? 'Yes' : 'No' }}
            </dd>
        </dl>
    </div>

    <div>
        <h2 class="text-lg font-semibold text-white mb-4">Related Records</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Stock Movements</dt>
            <dd class="text-gray-300">{{ $location->stockMovements->count() }} {{ $location->stockMovements->count() > 1 ? 'movements' : 'movement' }}</dd>
        </dl>
    </div>
</div>
@endsection
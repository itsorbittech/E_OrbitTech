@extends('admin.layouts.app')

@section('title', 'POS Device Details')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">POS Device Details</h1>
        <p class="text-gray-400 mt-1">{{ $device->device_name }}</p>
    </div>
    <a href="{{ route('admin.erp.pos.devices.edit', $device) }}"
       class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Edit
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <h2 class="text-lg font-semibold text-white mb-4">Device Information</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Device Name</dt>
            <dd class="font-medium text-white">{{ $device->device_name }}</dd>

            <dt class="text-sm font-medium text-gray-300">Device Type</dt>
            <dd class="text-gray-300">{{ ucfirst($device->device_type) }}</dd>

            <dt class="text-sm font-medium text-gray-300">Serial Number</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $device->serial_number ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">MAC Address</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $device->mac_address ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Status</dt>
            <dd class="{{ $device->status == 'active' ? 'text-green-300' : 'text-gray-300' }}">{{ ucfirst($device->status) }}</dd>

            <dt class="text-sm font-medium text-gray-300">Location</dt>
            <dd class="text-gray-300">{{ $device->location->name ?? 'Default' }}</dd>
        </dl>
    </div>

    <div>
        <h2 class="text-lg font-semibold text-white mb-4 mt-6">Related Records</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Shifts</dt>
            <dd class="text-gray-300">{{ $device->shifts->count() }} {{ $device->shifts->count() > 1 ? 'shifts' : 'shift' }}</dd>
        </dl>
    </div>
</div>
@endsection
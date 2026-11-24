@extends('admin.layouts.app')

@section('title', 'Supplier Details')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Supplier Details</h1>
        <p class="text-gray-400 mt-1">{{ $supplier->name }} ({{ $supplier->code }})</p>
    </div>
    <a href="{{ route('admin.erp.purchasing.suppliers.edit', $supplier) }}"
       class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Edit
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <h2 class="text-lg font-semibold text-white mb-4">Supplier Information</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Code</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $supplier->code }}</dd>

            <dt class="text-sm font-medium text-gray-300">Name</dt>
            <dd class="font-medium text-white">{{ $supplier->name }}</dd>

            <dt class="text-sm font-medium text-gray-300">Legal Name</dt>
            <dd class="text-gray-300">{{ $supplier->legal_name ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Company</dt>
            <dd class="text-gray-300">
                <a href="{{ route('admin.erp.core.companies.show', $supplier->company) }}" class="hover:text-[var(--color-gold)]">
                    {{ $supplier->company->name ?? 'N/A' }}
                </a>
            </dd>

            <dt class="text-sm font-medium text-gray-300">Address</dt>
            <dd class="text-gray-300">{{ $supplier->address ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Phone</dt>
            <dd class="text-gray-300">{{ $supplier->phone ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Email</dt>
            <dd class="text-gray-300">{{ $supplier->email ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">NTN</dt>
            <dd class="text-gray-300">{{ $supplier->ntn ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">STRN</dt>
            <dd class="text-gray-300">{{ $supplier->strn ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Status</dt>
            <dd class="{{ $supplier->is_active ? 'text-green-300' : 'text-red-300' }}">
                {{ $supplier->is_active ? 'Active' : 'Inactive' }}
            </dd>
        </dl>
    </div>

    <div>
        <h2 class="text-lg font-semibold text-white mb-4 mt-6">Contact & Terms</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Contact Person</dt>
            <dd class="text-gray-300">{{ $supplier->contact_person ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Contact Phone</dt>
            <dd class="text-gray-300">{{ $supplier->contact_phone ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Contact Email</dt>
            <dd class="text-gray-300">{{ $supplier->contact_email ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Currency</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $supplier->currency }}</dd>

            <dt class="text-sm font-medium text-gray-300">Payment Terms</dt>
            <dd class="text-gray-300">{{ $supplier->payment_terms ? str_replace('_', ' ', ucfirst($supplier->payment_terms)) : '-' }}</dd>
        </dl>
    </div>
</div>
@endsection
@extends('admin.layouts.app')

@section('title', 'Company Details: ' . $company->name)

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Company Details</h1>
        <p class="text-gray-400 mt-1">{{ $company->name }} ({{ $company->code }})</p>
    </div>
    <a href="{{ route('admin.erp.core.companies.edit', $company) }}"
       class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Edit
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <h2 class="text-lg font-semibold text-white mb-4">Company Information</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Code</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $company->code }}</dd>

            <dt class="text-sm font-medium text-gray-300">Name</dt>
            <dd class="font-medium text-white">{{ $company->name }}</dd>

            <dt class="text-sm font-medium text-gray-300">Legal Name</dt>
            <dd class="text-gray-300">{{ $company->legal_name ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">NTN</dt>
            <dd class="text-gray-300">{{ $company->ntn ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">STRN</dt>
            <dd class="text-gray-300">{{ $company->strn ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Address</dt>
            <dd class="text-gray-300">{{ $company->address ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Phone</dt>
            <dd class="text-gray-300">{{ $company->phone ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Email</dt>
            <dd class="text-gray-300">{{ $company->email ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Website</dt>
            <dd class="text-gray-300">{{ $company->website ?? '-' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Currency</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $company->currency }}</dd>

            <dt class="text-sm font-medium text-gray-300">Timezone</dt>
            <dd class="text-gray-300">{{ $company->timezone }}</dd>

            <dt class="text-sm font-medium text-gray-300">Date Format</dt>
            <dd class="text-gray-300">{{ $company->date_format }}</dd>

            <dt class="text-sm font-medium text-gray-300">Fiscal Year Start</dt>
            <dd class="text-gray-300">{{ $company->fiscal_year_start }}</dd>

            <dt class="text-sm font-medium text-gray-300">Logo</dt>
            <dd class="text-gray-300">{{ $company->logo ? 'Attached' : 'Not set' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Status</dt>
            <dd class="{{ $company->is_active ? 'text-green-300' : 'text-red-300' }}">
                {{ $company->is_active ? 'Active' : 'Inactive' }}
            </dd>
        </dl>
    </div>

    <div>
        <h2 class="text-lg font-semibold text-white mb-4">Relations</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Locations</dt>
            <dd class="text-gray-300">{{ $company->locations->count() }} {{ $company->locations->count() > 1 ? 'locations' : 'location' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Users</dt>
            <dd class="text-gray-300">{{ $company->users->count() }} {{ $company->users->count() > 1 ? 'users' : 'user' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Products</dt>
            <dd class="text-gray-300">{{ $company->products->count() }} {{ $company->products->count() > 1 ? 'products' : 'product' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Suppliers</dt>
            <dd class="text-gray-300">{{ $company->suppliers->count() }} {{ $company->suppliers->count() > 1 ? 'suppliers' : 'supplier' }}</dd>
        </dl>
    </div>
</div>

{{-- Activities Timeline --}}
<div class="mt-6 bg-[var(--color-ink)] rounded-xl border border-gray-800 p-6">
    <h2 class="text-lg font-semibold text-white mb-4">Recent Activity</h2>
    <p class="text-gray-400 mb-4">Company activity log</p>
    <div class="h-96 overflow-y-auto bg-gray-900/50 rounded-lg p-4">
        <div class="space-y-2">
            <div class="p-3 rounded bg-gray-900">
                <div class="flex items-center gap-3">
                    <div class="w-3 h-3 rounded-full bg-gray-700"></div>
                    <div>
                        <p class="text-sm font-medium text-white">Company created</p>
                        <p class="text-xs text-gray-400">Just now</p>
                    </div>
                </div>
            </div>
            <div class="p-3 rounded bg-gray-900">
                <div class="flex items-center gap-3">
                    <div class="w-3 h-3 rounded-full bg-gray-700"></div>
                    <div>
                        <p class="text-sm font-medium text-white">Settings updated</p>
                        <p class="text-xs text-gray-400">2 hours ago</p>
                    </div>
                </div>
            </div>
            <div class="p-3 rounded bg-gray-900">
                <div class="flex items-center gap-3">
                    <div class="w-3 h-3 rounded-full bg-gray-700"></div>
                    <div>
                        <p class="text-sm font-medium text-white">Logo uploaded</p>
                        <p class="text-xs text-gray-400">Yesterday</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('admin.layouts.app')

@section('title', 'Attachments')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Attachment Details</h1>
        <p class="text-gray-400 mt-1">{{ $attachment->filename }}</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <h2 class="text-lg font-semibold text-white mb-4">Attachment Information</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Filename</dt>
            <dd class="font-medium text-white">{{ $attachment->filename }}</dd>

            <dt class="text-sm font-medium text-gray-300">Category</dt>
            <dd class="text-gray-300">{{ ucfirst($attachment->category) }}</dd>

            <dt class="text-sm font-medium text-gray-300">File Size</dt>
            <dd class="font-mono text-[var(--color-gold)]">{{ $attachment->file_size }} bytes</dd>

            <dt class="text-sm font-medium text-gray-300">Uploaded On</dt>
            <dd class="text-gray-300">{{ $attachment->created_at->format('d/m/Y H:i') }}</dd>

            <dt class="text-sm font-medium text-gray-300">Uploaded By</dt>
            <dd class="text-gray-300">{{ $attachment->uploadedBy->name ?? 'System' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Mime Type</dt>
            <dd class="text-gray-300">{{ $attachment->mime_type ?? 'unknown' }}</dd>

            <dt class="text-sm font-medium text-gray-300">Company</dt>
            <dd class="text-gray-300">{{ $attachment->company->name ?? 'N/A' }}</dd>
        </dl>
    </div>

    <div>
        <h2 class="text-lg font-semibold text-white mb-4 mt-6">Related Records</h2>
        <dl class="space-y-2">
            <dt class="text-sm font-medium text-gray-300">Attached To</dt>
            <dd class="text-gray-300">
                @if($attachment->attachable)
                    {{ $attachment->attachable_type ?? 'N/A' }} ({{ $attachment->attachable_id ?? 'N/A' }})
                @else
                    N/A
                @endif
            </dd>
        </dl>
    </div>
</div>
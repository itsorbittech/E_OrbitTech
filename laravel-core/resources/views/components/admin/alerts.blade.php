{{--
    Flash and validation messages for the back office.

    Rendered as toast notifications via the single showToast() system so that
    every message flows through one consistent UI instead of ad-hoc alert
    boxes.
--}}
@php
    $flashes = array_filter([
        'success' => session('success'),
        'error' => session('error'),
    ]);

    $errorBag = $errors ?? new Illuminate\Support\ViewErrorBag;
@endphp

<script nonce="{{ $cspNonce ?? '' }}">
document.addEventListener('DOMContentLoaded', function () {
    @foreach ($flashes as $level => $message)
        if (typeof showToast === 'function') {
            showToast(@json($message), '{{ $level === 'error' ? 'error' : 'success' }}');
        }
    @endforeach
    @if ($errorBag->any())
        if (typeof showToast === 'function') {
            showToast(@json(trans_choice('There is :count problem with this form.|There are :count problems with this form.', $errorBag->count(), ['count' => $errorBag->count()])), 'error');
        }
    @endif
});
</script>

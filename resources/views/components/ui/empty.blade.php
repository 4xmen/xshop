@props([
    'icon' => 'ri-inbox-line',
    'message' => null,
])
<div {{ $attributes->class(['x-empty']) }} role="status">
    <i class="{{ $icon }}" aria-hidden="true"></i>
    <p>{{ $message ?? __('Nothing to show yet') }}</p>
    {{ $slot }}
</div>

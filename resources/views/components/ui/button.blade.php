@props([
    'type' => 'button',
    'variant' => 'primary',
    'disabled' => false,
])

@php
    $baseClass = 'inline-flex items-center justify-center px-4 py-2 rounded font-semibold transition disabled:opacity-60 disabled:cursor-not-allowed';
    $variantClasses = [
        'primary' => 'bg-booking-light-blue text-white hover:bg-blue-700',
        'success' => 'bg-green-600 text-white hover:bg-green-700',
        'danger' => 'bg-red-600 text-white hover:bg-red-700',
        'neutral' => 'bg-gray-200 text-gray-700 hover:bg-gray-300',
        'white' => 'bg-white text-booking-blue hover:bg-gray-100',
    ];
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => $baseClass . ' ' . ($variantClasses[$variant] ?? $variantClasses['primary'])]) }} @disabled($disabled)>
    {{ $slot }}
</button>

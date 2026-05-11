@props([
    'label' => '',
    'name',
    'type' => 'text',
    'value' => '',
    'required' => false,
    'readonly' => false,
])

<div class="mb-5">
    @if($label)
        <label for="{{ $name }}" class="block text-gray-700 font-bold mb-2">
            {{ $label }} @if($required)<span class="text-red-500">*</span>@endif
        </label>
    @endif
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        @if($required) required @endif
        @if($readonly) readonly @endif
        {{ $attributes->merge(['class' => 'w-full border border-gray-300 p-3 rounded outline-none focus:border-booking-light-blue']) }}
    >
    @error($name)
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

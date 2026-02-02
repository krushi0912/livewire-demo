@props([
    'label' => '',
    'type' => 'text',
    'name' => null
])

<div>
    @if($label)
        <label class="block text-sm font-medium text-gray-700">
            {{ $label }}
        </label>
    @endif

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        {{ $attributes->merge([
            'class' => 'w-full border rounded px-3 py-2 mt-1 focus:outline-none focus:ring focus:ring-blue-300'
        ]) }}
    >

    @error($name)
        <span class="text-red-500 text-xs">{{ $message }}</span>
    @enderror
</div>

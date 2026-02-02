@props([
    'heading' => null,
    'class' => 'space-y-4'
])

<form {{ $attributes->merge(['class' => 'space-y-4']) }}>
    @if($heading)
        <h2 class="text-xl font-semibold text-gray-800">
            {{ $heading }}
        </h2>
    @endif

    {{ $slot }}
</form>
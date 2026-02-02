@props(['href' => '#','class' => ''])

<a href="{{ $href }}" wire:navigate class="{{$class}}">
    {{ $slot }}
</a>
@props(['type' => 'button'])

<button type="{{ $type }}"
    class="w-full bg-primary text-on-primary py-base rounded-full font-semibold hover:opacity-90 transition">
    {{ $slot }}
</button>
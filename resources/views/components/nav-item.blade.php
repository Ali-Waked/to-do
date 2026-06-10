@props(['route', 'icon', 'active' => false])

<a href="{{ $route }}"
    class="flex items-center gap-base px-md py-sm transition-all duration-200
   {{ $active
       ? 'bg-primary-container text-on-primary-container rounded-lg font-bold scale-[0.98]'
       : 'text-on-surface-variant hover:bg-surface-container-high hover:translate-x-1' }}">
    <span class="material-symbols-outlined">{{ $icon }}</span>
    <span class="font-body-md text-body-md">{{ $slot }}</span>
</a>

@props([
    'name',
    'label' => null,
    'type' => 'text',
    'placeholder' => '',
    'value' => null,
])

<div class="space-y-2">

    @if($label)
        <label for="{{ $name }}" class="text-sm text-on-surface-variant block">
            {{ $label }}
        </label>
    @endif

    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        {{ $attributes->merge([
            'class' =>
                'w-full border rounded-lg px-4 py-3 outline-none transition-all placeholder:text-outline/50
                focus:ring-1 focus:ring-primary focus:border-primary
                ' . ($errors->has($name)
                    ? 'border-error focus:ring-error focus:border-error'
                    : 'border-outline-variant')
        ]) }}
    />

    @error($name)
        <p class="text-sm text-error">
            {{ $message }}
        </p>
    @enderror

</div>
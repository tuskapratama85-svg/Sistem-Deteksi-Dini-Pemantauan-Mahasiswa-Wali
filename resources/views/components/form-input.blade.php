@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'required' => false,
    'placeholder' => '',
    'hint' => null,
])

<div>
    <label for="{{ $name }}" class="field-label">
        {{ $label }}
        @if ($required)
            <span class="text-seal-600">*</span>
        @endif
    </label>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        @if($required) required @endif
        {{ $attributes->merge(['class' => 'field']) }}
    >
    @if ($hint)
        <p class="mt-1 text-[11px] text-ink-500">{{ $hint }}</p>
    @endif
    @error($name)
        <p class="mt-1 text-xs font-medium text-seal-600">{{ $message }}</p>
    @enderror
</div>

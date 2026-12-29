@props(['name', 'label', 'type' => 'text', 'hint' => null])

<div>
    <label for="{{ $name }}" class="mb-1 block text-sm font-medium text-gray-700">{{ $label }}</label>

    {{-- A password is never put back into the page after an error. --}}
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ $type === 'password' ? '' : old($name) }}"
        @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
        {{ $attributes->class([
            'w-full rounded-lg border bg-white px-3 py-2.5 focus:outline-2 focus:outline-red-600',
            'border-red-600' => $errors->has($name),
            'border-gray-300' => ! $errors->has($name),
        ]) }}
    >

    @if ($hint)
        <p class="mt-1 text-sm text-gray-600">{{ $hint }}</p>
    @endif

    <x-error :name="$name" />
</div>

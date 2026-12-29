@props(['name'])

@error($name)
    <p id="{{ $name }}-error" class="mt-1 text-sm font-medium text-red-700">{{ $message }}</p>
@enderror

@props(['field'])
    <!-- If you do not have a consistent goal in life, you can not live it in a consistent way. - Marcus Aurelius -->
@error($field)
    <p class="text-red-500 text-sm">{{ $message }}</p>
@enderror
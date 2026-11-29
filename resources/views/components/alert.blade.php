@props([])

@php
    $colors = [
        'success' => 'border-green-700 text-green-700 bg-green-100 ',
        'error' => 'border-red-700 text-red-700 bg-red-100 ',
        'warning' => 'border-yellow-700 text-yellow-700 bg-yellow-100 ',
    ];

    $class = $colors[$type] ?? $colors['success'];
@endphp

@if ($message)
    <p class="my-10 uppercase font-bold text-center border-l-5 {{ $class }} py-3">{{ $message }}</p>
@endif
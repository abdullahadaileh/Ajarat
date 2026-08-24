@props(['active'])

@php
$classes = ($active ?? false)
            ? 'text-gray-900 font-bold hover:text-blue-600 transition'
            : 'text-gray-600 font-medium hover:text-blue-600 transition';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }} {!! ($active ?? false) ? 'aria-current="page"' : '' !!}>
    {{ $slot }}
</a>
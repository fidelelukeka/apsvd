@props(['active' => false])

@php
$classes = ($active)
            ? 'flex items-center py-3 px-6 bg-blue-50 dark:bg-blue-900 text-blue-600 dark:text-blue-200 border-r-4 border-blue-600 font-bold'
            : 'flex items-center py-3 px-6 text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700 hover:text-blue-600 transition-all';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    <span class="mx-3 uppercase text-[11px] tracking-widest">{{ $slot }}</span>
</a>

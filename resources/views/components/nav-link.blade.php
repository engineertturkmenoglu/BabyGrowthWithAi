@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-slate-600 dark:border-slate-400 text-sm font-medium leading-5 text-slate-900 dark:text-stone-50 focus:outline-none focus:border-slate-800 dark:focus:border-slate-300 transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-slate-500 dark:text-stone-400 hover:text-slate-800 dark:hover:text-stone-200 hover:border-stone-300/90 dark:hover:border-stone-600 focus:outline-none focus:text-slate-800 dark:focus:text-stone-200 focus:border-stone-300/90 dark:focus:border-stone-600 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>

@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-slate-500 dark:border-slate-400 text-start text-base font-medium text-slate-900 dark:text-stone-50 bg-slate-100 dark:bg-stone-800/70 focus:outline-none focus:text-slate-950 dark:focus:text-white focus:bg-slate-200 dark:focus:bg-stone-800 focus:border-slate-700 dark:focus:border-slate-400 transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-slate-600 dark:text-stone-400 hover:text-slate-900 dark:hover:text-stone-100 hover:bg-stone-50 dark:hover:bg-stone-700/55 hover:border-stone-300/90 dark:hover:border-stone-600 focus:outline-none focus:text-slate-900 dark:focus:text-stone-100 focus:bg-stone-50 dark:focus:bg-stone-700/55 focus:border-stone-300/90 dark:focus:border-stone-600 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>

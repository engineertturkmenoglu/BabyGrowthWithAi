@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-stone-200 bg-white text-slate-900 dark:border-stone-600/70 dark:bg-stone-800/50 dark:text-stone-100 placeholder:text-stone-400 dark:placeholder:text-stone-500 focus:border-slate-500 dark:focus:border-slate-400 focus:ring-slate-500 dark:focus:ring-slate-400 rounded-xl shadow-sm']) }}>

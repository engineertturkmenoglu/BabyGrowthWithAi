@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-xl border border-stone-200/90 bg-white/90 text-slate-900 shadow-sm backdrop-blur-sm placeholder:text-stone-400 focus:border-slate-500 focus:ring-slate-500 dark:border-stone-600/60 dark:bg-stone-900/50 dark:text-stone-100 dark:placeholder:text-stone-500 dark:focus:border-slate-400 dark:focus:ring-slate-400']) }}>

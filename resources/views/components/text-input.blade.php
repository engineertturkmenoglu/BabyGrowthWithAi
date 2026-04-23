@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-xl border border-white/60 bg-white/80 text-slate-900 shadow-sm backdrop-blur-sm placeholder:text-slate-400 focus:border-violet-500 focus:ring-violet-400 dark:border-white/15 dark:bg-white/10 dark:text-white dark:placeholder:text-slate-400 dark:focus:border-violet-400 dark:focus:ring-violet-400']) }}>

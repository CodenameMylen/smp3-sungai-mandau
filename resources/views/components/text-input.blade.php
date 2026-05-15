@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-lg border-slate-300 shadow-sm transition duration-150 focus:border-[var(--color-primary)] focus:ring-[var(--color-accent)]']) }}>

@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center rounded-md px-3 py-2 text-sm font-semibold text-[var(--color-primary)] bg-slate-100 focus:outline-none transition duration-150 ease-in-out'
            : 'inline-flex items-center rounded-md px-3 py-2 text-sm font-medium text-slate-500 hover:text-[var(--color-primary)] hover:bg-slate-100 focus:outline-none transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>

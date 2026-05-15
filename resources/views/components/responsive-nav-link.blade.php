@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full rounded-md bg-slate-100 px-3 py-2 text-start text-base font-semibold text-[var(--color-primary)] focus:outline-none transition duration-150 ease-in-out'
            : 'block w-full rounded-md px-3 py-2 text-start text-base font-medium text-slate-600 hover:bg-slate-100 hover:text-[var(--color-primary)] focus:outline-none transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>

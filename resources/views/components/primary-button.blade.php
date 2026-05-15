<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn-brand inline-flex items-center px-4 py-2 bg-[var(--color-primary)] border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-[var(--color-primary-soft)] focus:bg-[var(--color-primary-soft)] active:bg-[var(--color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--color-accent)] focus:ring-offset-2 transition ease-in-out duration-200']) }}>
    {{ $slot }}
</button>

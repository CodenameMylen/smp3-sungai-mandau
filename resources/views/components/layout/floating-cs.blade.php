@php
    $wa = \App\Models\ContactSetting::query()->value('whatsapp_number') ?? '6200000000000';
@endphp
<a href="https://wa.me/{{ $wa }}" target="_blank" class="fixed bottom-6 right-6 z-50 flex h-14 w-14 items-center justify-center rounded-full bg-[var(--color-accent)] text-[var(--color-primary)] shadow-xl pulse-ring" aria-label="Hubungi CS via WhatsApp">
    CS
</a>

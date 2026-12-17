@props(['class' => 'h-14 w-auto'])

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-3 select-none ' . $class]) }}>
    {{-- Precision Gear Emblem inspired by Multi-Transmissão original mark, adapted in White + Template Red (#E72326) --}}
    <svg viewBox="0 0 64 64" class="h-11 w-11 shrink-0" aria-hidden="true" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path
            d="M28.6 4h6.8l1.1 5.6a22.2 22.2 0 0 1 5.4 2.2l4.7-3.2 4.8 4.8-3.2 4.7c1 1.7 1.7 3.5 2.2 5.4L56 24.6v6.8l-5.6 1.1a22.2 22.2 0 0 1-2.2 5.4l3.2 4.7-4.8 4.8-4.7-3.2a22.2 22.2 0 0 1-5.4 2.2L35.4 52h-6.8l-1.1-5.6a22.2 22.2 0 0 1-5.4-2.2l-4.7 3.2-4.8-4.8 3.2-4.7a22.2 22.2 0 0 1-2.2-5.4L8 31.4v-6.8l5.6-1.1a22.2 22.2 0 0 1 2.2-5.4l-3.2-4.7 4.8-4.8 4.7 3.2a22.2 22.2 0 0 1 5.4-2.2L28.6 4Z"
            stroke="#FFFFFF"
            stroke-width="3.2"
            stroke-linejoin="round"
        />
        <circle cx="32" cy="28" r="10.5" fill="#E72326" />
        <circle cx="32" cy="28" r="4.5" fill="#121B1D" stroke="#FFFFFF" stroke-width="2" />
        <path d="M12 58h40" stroke="#E72326" stroke-width="3" stroke-linecap="round" />
    </svg>

    <div class="flex flex-col leading-none">
        <span class="font-display text-[23px] sm:text-[26px] font-black italic tracking-[0.04em] text-white uppercase">
            MULTI<span class="text-brand-red">-</span>TRANSMISSÃO
        </span>
        <span class="mt-1 font-display text-[11px] font-semibold tracking-[0.28em] text-brand-red uppercase">
            CÂMBIO AUTOMÁTICO • DESDE 1999
        </span>
    </div>
</div>

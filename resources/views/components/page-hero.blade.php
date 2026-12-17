@props([
    'eyebrow' => 'MULTI-TRANSMISSÃO',
    'title',
    'subtitle' => null,
    'image' => '/images/oficina/banner-conserto.jpg',
])

<section class="relative overflow-hidden bg-obsidian pt-36 pb-20 lg:pt-44 lg:pb-24 text-white border-b border-white/10">
    <img
        src="{{ $image }}"
        alt=""
        aria-hidden="true"
        class="absolute inset-0 h-full w-full object-cover opacity-22"
    >
    <div class="absolute inset-0 bg-gradient-to-b from-obsidian/90 via-obsidian/80 to-obsidian"></div>

    <div class="relative mx-auto max-w-[1400px] px-5 sm:px-8 text-center">
        <p class="hero-enter font-display text-lg sm:text-xl font-semibold tracking-[0.26em] text-brand-red uppercase">
            {{ $eyebrow }}
        </p>
        <h1 class="hero-enter-delay mt-2 font-display text-5xl sm:text-7xl lg:text-[86px] font-semibold leading-[0.96] text-white">
            {{ $title }}
        </h1>
        @if($subtitle)
            <p class="hero-enter-delay-2 mt-4 mx-auto max-w-2xl font-display text-2xl sm:text-[28px] font-light italic text-muted-light">
                {{ $subtitle }}
            </p>
        @endif
    </div>
</section>

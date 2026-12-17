@extends('layouts.site')

@section('title', 'Multi-Transmissão | Oficina de Câmbio Automático em Curitiba Desde 1999')
@section('meta_description', 'Referência em câmbio automático, câmbio DSG (Audi e VW), veículos franceses, troca e venda de câmbios com garantia e carros antigos em Curitiba desde 1999.')

@section('content')
@php($site = config('site'))

{{-- 1. FULLSCREEN DARK HERO (exact mirror of mikesautobodynorth.com hero: dark obsidian + two-tone 100px Barlow Condensed H1 + light italic subtitle) --}}
<section class="relative min-h-[90svh] lg:min-h-[94svh] flex items-center justify-center overflow-hidden bg-obsidian pt-24 pb-16">
    <img
        src="/images/hero/hero-workshop-hd.jpg"
        alt="Especialista trabalhando em conjunto mecânico de precisão"
        class="absolute inset-0 h-full w-full object-cover object-center opacity-22 scale-105"
    >
    <div class="absolute inset-0 bg-gradient-to-b from-obsidian/92 via-obsidian/78 to-obsidian"></div>

    <div class="relative z-10 mx-auto max-w-[1320px] px-5 sm:px-8 text-center">
        <h1 class="hero-enter font-display text-[54px] sm:text-[76px] lg:text-[100px] font-medium leading-[0.98] tracking-tight">
            <span class="block text-brand-red-bright">A Arte da Transmissão,</span>
            <span class="block text-white">Movida Pela Precisão</span>
        </h1>

        <p class="hero-enter-delay mt-5 font-display text-[24px] sm:text-[30px] font-light italic leading-snug text-white/95 max-w-3xl mx-auto">
            Porque seu veículo merece mais do que uma oficina comum — referência em Curitiba desde 1999
        </p>

        <div class="hero-enter-delay-2 mt-9 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="#orcamento" class="btn-template w-full sm:w-auto">
                Solicitar Orçamento
            </a>
            <a href="{{ $site['whatsapp_url'] }}" target="_blank" rel="noopener" class="btn-outline-light w-full sm:w-auto">
                WhatsApp {{ $site['whatsapp'] }}
            </a>
        </div>
    </div>
</section>

{{-- 2. WHITE AUTHORITY BAND ("Boston's Best. Excellence In Every Detail." + 6 horizontal credential emblems) --}}
<section class="bg-white py-20 lg:py-24 text-obsidian">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 text-center">
        <h2 class="font-display text-5xl sm:text-6xl lg:text-[80px] font-semibold leading-[1.02] text-obsidian">
            Referência em Curitiba. Excelência em Cada Detalhe.
        </h2>
        <p class="mt-4 mx-auto max-w-3xl font-display text-2xl sm:text-[26px] font-light leading-relaxed text-obsidian/85">
            Desde 1999 na Rua Iapó, seu veículo é atendido por profissionais especializados em motor e câmbio automático que tratam cada reparo com rigor técnico e transparência.
        </p>

        {{-- 6-emblem credential strip --}}
        <div class="mt-12 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 sm:gap-5">
            @foreach($site['authority_badges'] as $badge)
                <div class="group flex flex-col items-center justify-center rounded-[3px] border border-obsidian/12 bg-zinc-50 px-4 py-6 transition-all duration-200 hover:-translate-y-0.5 hover:border-brand-red/50 hover:bg-white hover:shadow-md">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-obsidian text-brand-red group-hover:bg-brand-red group-hover:text-white transition-colors">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                        </svg>
                    </span>
                    <span class="mt-3 font-display text-xl sm:text-[22px] font-bold tracking-wide text-obsidian uppercase">
                        {{ $badge['label'] }}
                    </span>
                    <span class="mt-0.5 text-base text-obsidian/70">
                        {{ $badge['sub'] }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 3. "WHY MULTI-TRANSMISSÃO?" DARK OBSIDIAN SECTION WITH OVERLAPPING WHITE CARD (exact mirror of Why Mike's Auto Body) --}}
<section class="bg-obsidian py-20 lg:py-28">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
            {{-- Left large workshop/transmission photograph --}}
            <div class="lg:col-span-7 relative">
                <div class="overflow-hidden rounded-[3px] border border-white/10 shadow-2xl">
                    <img
                        src="/images/oficina/banner-conserto.jpg"
                        alt="Interior de transmissão automática de alta precisão na Multi-Transmissão"
                        class="w-full h-[380px] sm:h-[520px] lg:h-[680px] object-cover"
                    >
                </div>
            </div>

            {{-- Right overlapping crisp white card --}}
            <div class="lg:col-span-5 lg:-ml-20 relative z-10 mt-6 lg:mt-0">
                <div class="bg-white text-obsidian p-8 sm:p-12 lg:p-14 shadow-2xl rounded-[2px]">
                    <h2 class="font-display text-4xl sm:text-[52px] font-semibold leading-[1.05] text-obsidian">
                        Por que a Multi-Transmissão?
                    </h2>

                    <div class="mt-6 space-y-4 text-[19px] sm:text-[20px] leading-[1.55] text-obsidian/90 font-normal">
                        <p>
                            Desde 1999 viemos nos aperfeiçoando continuamente para ser a oficina referência em motor e câmbio automático em Curitiba. Aqui, qualidade, respeito e diagnóstico honesto fazem parte de cada decisão técnica.
                        </p>
                        <p>
                            Assim que seu veículo chega à nossa estrutura no Prado Velho, passa por avaliação computadorizada detalhada, planejamento preciso de reparo e execução com equipamentos modernos e fornecedores homologados — seja em câmbios automáticos convencionais, dupla embreagem <strong>DSG (Audi e Volkswagen)</strong> ou transmissões de <strong>veículos franceses</strong>.
                        </p>
                        <p>
                            Antes da entrega, cada transmissão é conferida, calibrada e testada em rodagem para garantir trocas suaves, nota fiscal e total segurança para você voltar a dirigir com prazer.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Centered red CTA button below split, exact match to template --}}
        <div class="mt-12 text-center">
            <a href="{{ route('about') }}" class="btn-template">
                Sobre Nós
            </a>
        </div>
    </div>
</section>

{{-- 4. 3x2 FULL-WIDTH ZERO-GAP SPECIALTIES PHOTO GRID (exact mirror of template Loop Grid) --}}
<section aria-label="Especialidades da Oficina" class="bg-obsidian">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-0">
        @foreach($site['specialties'] as $spec)
            <a
                href="{{ route('services') }}#{{ $spec['slug'] }}"
                class="service-tile group relative flex min-h-[410px] lg:min-h-[450px] flex-col justify-end overflow-hidden p-8 sm:p-10 border border-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-brand-red"
            >
                <img
                    src="{{ $spec['image'] }}"
                    alt="{{ $spec['short_title'] }}"
                    loading="lazy"
                    class="absolute inset-0 h-full w-full object-cover"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-black/92 via-black/58 to-black/25 group-hover:from-obsidian/95 group-hover:via-obsidian/65 transition-colors duration-300"></div>

                <div class="relative z-10">
                    <p class="font-slab text-[18px] sm:text-[20px] font-bold text-brand-red-bright">
                        {{ $spec['eyebrow'] }}
                    </p>
                    <h3 class="mt-2 font-display text-3xl sm:text-[42px] font-medium leading-[1.08] text-white">
                        {{ $spec['title'] }}
                    </h3>
                    <span class="discover-line mt-5 inline-block font-display text-[20px] font-normal text-white">
                        Saiba Mais
                    </span>
                </div>
            </a>
        @endforeach
    </div>
</section>

{{-- 5. DARK #111111 TECHNICAL PROCESS & PREVENTIVE ALERT SECTION (mirrors darkSection1 80px heading band with 100% factual workshop content & real bench photos) --}}
<section class="bg-pitch py-20 lg:py-28 text-white">
    <div class="mx-auto max-w-[1400px] px-5 sm:px-8">
        <div class="text-center max-w-4xl mx-auto">
            <p class="font-display text-xl font-semibold tracking-[0.22em] text-brand-red uppercase">
                PADRÃO TÉCNICO DESDE 1999
            </p>
            <h2 class="mt-2 font-display text-5xl sm:text-6xl lg:text-[80px] font-semibold leading-[0.98] text-white">
                Como Cuidamos da Sua Transmissão
            </h2>
        </div>

        {{-- 3 Process Pillars --}}
        <div class="mt-14 grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
            @foreach($site['pillars'] as $pillar)
                <div class="rounded-[3px] border border-white/10 bg-obsidian p-8 transition-transform duration-200 hover:-translate-y-1 hover:border-brand-red/50">
                    <span class="font-display text-5xl font-bold text-brand-red">{{ $pillar['step'] }}</span>
                    <h3 class="mt-4 font-display text-3xl font-semibold text-white">
                        {{ $pillar['title'] }}
                    </h3>
                    <p class="mt-3 text-[19px] leading-relaxed text-muted-light">
                        {{ $pillar['description'] }}
                    </p>
                </div>
            @endforeach
        </div>

        {{-- Preventive Alert Banner + Real Workshop Photos Strip --}}
        <div class="mt-14 rounded-[3px] border border-brand-red/40 bg-obsidian p-8 sm:p-10 lg:p-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 space-y-3">
                    <span class="inline-block rounded-[2px] bg-brand-red px-3 py-1 font-display text-base font-bold tracking-[0.18em] text-white uppercase">
                        Alerta Preventivo
                    </span>
                    <h3 class="font-display text-4xl sm:text-5xl font-semibold leading-tight text-white">
                        O câmbio tem feito barulhos estranhos ou dado trancos?
                    </h3>
                    <p class="text-xl text-muted-light leading-relaxed">
                        Isso indica necessidade de avaliação técnica o quanto antes. Agir rápido evita danos graves ao conjunto planetário e ao conversor de torque, reduzindo drasticamente o custo de manutenção. Também contamos com <strong>câmbios novos e revisados à base de troca</strong> com nota fiscal e garantia para quem tem urgência!
                    </p>
                    <div class="pt-3 flex flex-wrap gap-4">
                        <a href="{{ $site['whatsapp_url'] }}" target="_blank" rel="noopener" class="btn-template">
                            Agendar Avaliação pelo WhatsApp
                        </a>
                        <a href="{{ route('products') }}" class="btn-outline-light">
                            Ver Câmbios e Produtos
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5 grid grid-cols-2 gap-3">
                    @foreach($site['workshop_photos'] as $photo)
                        <button
                            type="button"
                            data-lightbox-src="{{ $photo['image'] }}"
                            data-lightbox-caption="{{ $photo['title'] }}"
                            class="group relative overflow-hidden rounded-[3px] border border-white/10 aspect-[4/3] cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-red"
                        >
                            <img
                                src="{{ $photo['image'] }}"
                                alt="{{ $photo['title'] }}"
                                loading="lazy"
                                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                            >
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 6. CONTACT & GOOGLE MAPS SECTION (exact mirror of template darkSection2) --}}
<x-contact-section />
@endsection

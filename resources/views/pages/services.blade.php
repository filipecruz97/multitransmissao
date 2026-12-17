@extends('layouts.site')

@section('title', 'Serviços de Câmbio Automático e Mecânica em Curitiba | Multi-Transmissão')
@section('meta_description', 'Revisão geral de câmbio automático, câmbio DSG Audi e VW, veículos franceses, troca de óleo de câmbio, mecânica geral e carros antigos em Curitiba.')

@section('content')
@php($site = config('site'))

<x-page-hero
    eyebrow="ESPECIALIDADES TÉCNICAS"
    title="Nossos Serviços"
    subtitle="Entregue seu veículo nas mãos de especialistas em câmbio automático e mecânica completa desde 1999"
    image="/images/oficina/banner-conserto.jpg"
/>

{{-- Detailed Alternating Service Sections (mirrors mikesautobodynorth.com/services) --}}
<section class="bg-white py-20 lg:py-28 text-obsidian">
    <div class="mx-auto max-w-[1400px] px-5 sm:px-8 space-y-20 lg:space-y-28">
        @foreach($site['specialties'] as $index => $spec)
            <article id="{{ $spec['slug'] }}" class="scroll-mt-28 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-center">
                <div class="lg:col-span-6 {{ $index % 2 === 1 ? 'lg:order-2' : '' }}">
                    <div class="overflow-hidden rounded-[3px] border border-obsidian/10 shadow-xl">
                        <img
                            src="{{ $spec['image'] }}"
                            alt="{{ $spec['short_title'] }}"
                            loading="lazy"
                            class="w-full h-[320px] sm:h-[420px] object-cover"
                        >
                    </div>
                </div>

                <div class="lg:col-span-6 {{ $index % 2 === 1 ? 'lg:order-1' : '' }}">
                    <p class="font-slab text-lg font-bold text-brand-red">
                        {{ $spec['eyebrow'] }}
                    </p>
                    <h2 class="mt-2 font-display text-4xl sm:text-5xl font-semibold leading-[1.05] text-obsidian">
                        {{ $spec['title'] }}
                    </h2>
                    <p class="mt-4 text-xl leading-relaxed text-obsidian/85">
                        {{ $spec['description'] }}
                    </p>

                    <ul class="mt-6 space-y-2.5">
                        @foreach($spec['details'] as $detail)
                            <li class="flex items-start gap-3 text-[19px] text-obsidian/90">
                                <span class="mt-1.5 h-2 w-2 rounded-full bg-brand-red shrink-0"></span>
                                <span>{{ $detail }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="{{ $site['whatsapp_url'] }}" target="_blank" rel="noopener" class="btn-template">
                            Orçar {{ $spec['short_title'] }}
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>

{{-- Complete Workshop Capabilities Band (Dark #121B1D) --}}
<section class="bg-obsidian py-20 lg:py-24 text-white">
    <div class="mx-auto max-w-[1400px] px-5 sm:px-8">
        <div class="text-center max-w-3xl mx-auto">
            <p class="font-display text-xl font-semibold tracking-[0.2em] text-brand-red uppercase">
                ESTRUTURA COMPLETA NO PRADO VELHO
            </p>
            <h2 class="mt-2 font-display text-5xl sm:text-6xl font-semibold leading-tight">
                Mecânica Completa Para Nacionais e Importados
            </h2>
            <p class="mt-3 text-xl text-muted-light">
                Além de ser referência em câmbio automático e automatizado, cuidamos de toda a mecânica preventiva e corretiva do seu veículo em um só lugar.
            </p>
        </div>

        <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($site['all_services_tags'] as $tag)
                <div class="flex items-center gap-3 rounded-[3px] border border-white/12 bg-obsidian-light px-5 py-4">
                    <svg class="h-5 w-5 text-brand-red shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>
                    </svg>
                    <span class="font-display text-[21px] font-medium text-white">{{ $tag }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>

<x-contact-section heading="Tem Dúvidas Sobre Seu Câmbio? Fale Conosco!" />
@endsection

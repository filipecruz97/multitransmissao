@extends('layouts.site')

@section('title', 'Sobre a Multi-Transmissão | Desde 1999 em Curitiba')
@section('meta_description', 'Conheça a história da Multi-Transmissão: desde 1999 referência em motor e câmbio automático no bairro Prado Velho em Curitiba.')

@section('content')
@php($site = config('site'))

<x-page-hero
    eyebrow="NOSSA HISTÓRIA DESDE 1999"
    title="Sobre Nós"
    subtitle="Mais de 25 anos aperfeiçoando o diagnóstico e reparo de câmbios automáticos em Curitiba"
    image="/images/oficina/banner-oficina.jpg"
/>

{{-- Main Story Section --}}
<section class="bg-white py-20 lg:py-28 text-obsidian">
    <div class="mx-auto max-w-[1400px] px-5 sm:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">
            <div class="lg:col-span-6 space-y-5">
                <p class="font-display text-xl font-semibold tracking-[0.2em] text-brand-red uppercase">
                    MULTI-TRANSMISSÃO • CURITIBA / PR
                </p>
                <h2 class="font-display text-5xl sm:text-6xl font-semibold leading-[1.02] text-obsidian">
                    Superando Expectativas Desde 1999
                </h2>
                <div class="space-y-4 text-xl leading-relaxed text-obsidian/85">
                    <p>
                        Desde <strong>1999</strong> viemos nos aperfeiçoando continuamente para ser uma oficina referência em motor e câmbio automático na cidade de Curitiba.
                    </p>
                    <p>
                        Construímos nossa história adotando <strong>qualidade, respeito e bom atendimento</strong> como princípio de todas as ações. Investimos permanentemente na modernização de nossas instalações no Prado Velho, em equipamentos de diagnóstico com tecnologia de ponta, na qualificação técnica de nossos colaboradores e na seleção rigorosa de fornecedores e parceiros confiáveis.
                    </p>
                    <p class="font-display text-2xl font-semibold italic text-brand-red">
                        “Melhorando seu prazer em dirigir!”
                    </p>
                </div>

                <div class="pt-4 flex flex-wrap gap-4">
                    <a href="{{ route('services') }}" class="btn-template">
                        Ver Nossas Especialidades
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6 grid grid-cols-2 gap-4">
                @foreach($site['workshop_photos'] as $photo)
                    <button
                        type="button"
                        data-lightbox-src="{{ $photo['image'] }}"
                        data-lightbox-caption="{{ $photo['title'] }}"
                        class="group overflow-hidden rounded-[3px] border border-obsidian/10 shadow-md aspect-[4/3] cursor-pointer"
                    >
                        <img
                            src="{{ $photo['image'] }}"
                            alt="{{ $photo['title'] }}"
                            class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                        >
                    </button>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Dark Values Band ("For Those Who Expect Perfect." mirror) --}}
<section class="bg-obsidian py-20 lg:py-24 text-white">
    <div class="mx-auto max-w-[1400px] px-5 sm:px-8">
        <div class="text-center max-w-3xl mx-auto">
            <h2 class="font-display text-5xl sm:text-6xl lg:text-[72px] font-semibold leading-[1.02]">
                Para Quem Exige Precisão Mecânica.
            </h2>
            <p class="mt-4 text-2xl font-light text-muted-light">
                Combinamos experiência prática de bancada com diagnóstico eletrônico moderno em todas as linhas nacionais e importadas.
            </p>
        </div>

        <div class="mt-14 grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
            @foreach($site['pillars'] as $pillar)
                <div class="rounded-[3px] border border-white/12 bg-obsidian-light p-8">
                    <span class="font-display text-5xl font-bold text-brand-red">{{ $pillar['step'] }}</span>
                    <h3 class="mt-4 font-display text-3xl font-semibold text-white">{{ $pillar['title'] }}</h3>
                    <p class="mt-3 text-xl text-muted-light leading-relaxed">{{ $pillar['description'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<x-contact-section heading="Converse Com Nossa Equipe Técnica" />
@endsection

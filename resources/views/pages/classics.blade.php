@extends('layouts.site')

@section('title', 'Manutenção de Carros Antigos em Curitiba | Multi-Transmissão')
@section('meta_description', 'Oficina mecânica especializada em manutenção, revisão e busca de peças para carros antigos em Curitiba. Tire seu clássico da garagem com segurança.')

@section('content')
@php($site = config('site'))

<x-page-hero
    eyebrow="CLÁSSICOS EM MOVIMENTO"
    title="Carros Antigos"
    subtitle="Cuidado artesanal, revisão completa e busca da peça adequada para tirar seu clássico da garagem"
    image="/images/hero/hero-workshop-hd.jpg"
/>

<section class="bg-white py-20 lg:py-28 text-obsidian">
    <div class="mx-auto max-w-[1400px] px-5 sm:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            <div class="lg:col-span-5 space-y-5">
                <p class="font-display text-xl font-semibold tracking-[0.2em] text-brand-red uppercase">
                    DEDICAÇÃO A VEÍCULOS CLÁSSICOS
                </p>
                <h2 class="font-display text-5xl sm:text-6xl font-semibold leading-[1.03] text-obsidian">
                    Seu Carro Antigo Nas Mãos Certas.
                </h2>
                <div class="space-y-4 text-xl leading-relaxed text-obsidian/85">
                    <p>
                        Procurando pelo tipo certo de oficina mecânica para manutenção de carros antigos em Curitiba?
                    </p>
                    <p>
                        A <strong>Multi-Transmissão</strong> traz soluções completas para manter ou restaurar a mecânica do seu veículo clássico. Somos especialistas tanto na revisão criteriosa quanto na <strong>busca da peça adequada</strong> para o seu automóvel.
                    </p>
                    <p>
                        Bem pertinho de você, no Prado Velho, está a solução técnica e economicamente viável para tirar seu antigo da garagem e colocá-lo em movimento de novo com segurança.
                    </p>
                </div>

                <div class="pt-3 flex flex-wrap gap-4">
                    <a href="{{ $site['whatsapp_url'] }}" target="_blank" rel="noopener" class="btn-template">
                        Falar Sobre Meu Clássico no WhatsApp
                    </a>
                </div>
            </div>

            {{-- Gallery Grid (mirrors template Gallery page aesthetic with interactive lightbox) --}}
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-5">
                @foreach($site['classic_gallery'] as $item)
                    <button
                        type="button"
                        data-lightbox-src="{{ $item['image'] }}"
                        data-lightbox-caption="{{ $item['title'] }}"
                        class="group relative overflow-hidden rounded-[3px] border border-obsidian/15 bg-obsidian aspect-[16/10] text-left cursor-pointer shadow-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-red"
                    >
                        <img
                            src="{{ $item['image'] }}"
                            alt="{{ $item['title'] }}"
                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent flex flex-col justify-end p-5">
                            <span class="font-display text-2xl font-semibold text-white">{{ $item['title'] }}</span>
                            <span class="text-base text-muted-light">{{ $item['subtitle'] }}</span>
                        </div>
                    </button>
                @endforeach
            </div>
        </div>
    </div>
</section>

<x-contact-section eyebrow="PROJETOS & CLÁSSICOS" heading="Agende uma Avaliação Para o Seu Antigo" />
@endsection

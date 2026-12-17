@extends('layouts.site')

@section('title', 'Venda e Troca de Câmbios Automáticos em Curitiba | Multi-Transmissão')
@section('meta_description', 'Venda e troca de câmbios automáticos novos e revisados com nota fiscal e garantia total em Curitiba. Avaliação computadorizada e troca de óleo.')

@section('content')
@php($site = config('site'))

<x-page-hero
    eyebrow="NOTA FISCAL & GARANTIA TOTAL"
    title="Produtos e Câmbios"
    subtitle="Venda e troca de câmbios automáticos novos e reparados para quem tem urgência do veículo"
    image="/images/oficina/banner-conserto.jpg"
/>

<section class="bg-white py-20 lg:py-28 text-obsidian">
    <div class="mx-auto max-w-[1400px] px-5 sm:px-8">
        <div class="max-w-3xl mx-auto text-center">
            <h2 class="font-display text-5xl sm:text-6xl font-semibold leading-tight text-obsidian">
                Câmbios Novos e Revisados Prontos Para Instalação
            </h2>
            <p class="mt-4 text-xl leading-relaxed text-obsidian/85">
                Oferecemos o serviço completo de <strong>venda e troca de câmbios automáticos, novos e reparados com nota fiscal e total garantia</strong>, pensado especialmente para clientes que têm urgência em ter seu veículo rodando perfeitamente.
            </p>
        </div>

        {{-- 4 Real Gearbox Product Cards --}}
        <div class="mt-14 grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($site['products'] as $product)
                <article class="flex flex-col sm:flex-row items-center gap-6 rounded-[3px] border border-obsidian/12 bg-zinc-50 p-6 sm:p-8 transition-all duration-200 hover:border-brand-red/50 hover:bg-white hover:shadow-xl">
                    <div class="w-full sm:w-48 shrink-0 flex items-center justify-center rounded-[3px] bg-white p-4 border border-obsidian/10">
                        <img
                            src="{{ $product['image'] }}"
                            alt="{{ $product['title'] }}"
                            class="h-36 w-auto object-contain"
                        >
                    </div>
                    <div class="flex-1">
                        <p class="font-display text-base font-bold tracking-[0.18em] text-brand-red uppercase">
                            {{ $product['category'] }}
                        </p>
                        <h3 class="mt-1 font-display text-3xl font-semibold leading-tight text-obsidian">
                            {{ $product['title'] }}
                        </h3>
                        <p class="mt-2.5 text-lg text-obsidian/80 leading-relaxed">
                            {{ $product['description'] }}
                        </p>
                        <div class="mt-4">
                            <a
                                href="{{ $site['whatsapp_url'] }}"
                                target="_blank"
                                rel="noopener"
                                class="inline-flex items-center gap-2 font-display text-xl font-semibold text-brand-red hover:text-brand-red-dark"
                            >
                                Consultar disponibilidade no WhatsApp →
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- 3 Core Product Guarantees from current multitransmissao.com.br/produtos --}}
        <div class="mt-16 rounded-[3px] bg-obsidian text-white p-8 sm:p-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="border-l-4 border-brand-red pl-5">
                    <h3 class="font-display text-3xl font-semibold">Todas as Linhas</h3>
                    <p class="mt-2 text-lg text-muted-light">Trabalhamos com todas as linhas de veículos nacionais e importados com suporte completo na oficina.</p>
                </div>
                <div class="border-l-4 border-brand-red pl-5">
                    <h3 class="font-display text-3xl font-semibold">Avaliação Computadorizada</h3>
                    <p class="mt-2 text-lg text-muted-light">Diagnóstico eletrônico preciso antes da troca ou reparo para garantir compatibilidade e calibração exatas.</p>
                </div>
                <div class="border-l-4 border-brand-red pl-5">
                    <h3 class="font-display text-3xl font-semibold">Troca de Óleo Preventiva</h3>
                    <p class="mt-2 text-lg text-muted-light">Realizamos trocas de fluido homologado para prolongar a vida útil e a suavidade do seu câmbio automático.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<x-contact-section eyebrow="CONSULTA DE ESTOQUE" heading="Consulte o Câmbio Para o Seu Modelo" />
@endsection

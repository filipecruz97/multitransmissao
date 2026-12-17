@extends('layouts.site')

@section('title', 'Contato e Localização em Curitiba | Multi-Transmissão')
@section('meta_description', 'Entre em contato com a Multi-Transmissão em Curitiba: Rua Iapó, 1725 – Prado Velho. Telefone (41) 3366-1784 e WhatsApp (41) 99846-0098.')

@section('content')
@php($site = config('site'))

<x-page-hero
    eyebrow="ATENDIMENTO EM CURITIBA"
    title="Contato"
    subtitle="Rua Iapó, 1725 – Prado Velho • (41) 3366-1784 | WhatsApp (41) 99846-0098"
    image="/images/oficina/banner-oficina.jpg"
/>

{{-- Direct Contact Cards Band --}}
<section class="bg-white py-16 text-obsidian">
    <div class="mx-auto max-w-[1400px] px-5 sm:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <a href="{{ $site['whatsapp_url'] }}" target="_blank" rel="noopener" class="group rounded-[3px] border border-obsidian/12 bg-zinc-50 p-7 hover:border-brand-red hover:bg-white hover:shadow-lg transition-all">
                <p class="font-display text-base font-bold tracking-[0.2em] text-brand-red uppercase">WhatsApp Direto</p>
                <p class="mt-2 font-display text-3xl font-bold text-obsidian group-hover:text-brand-red transition-colors">{{ $site['whatsapp'] }}</p>
                <p class="mt-1 text-lg text-obsidian/75">Clique para iniciar conversa imediata</p>
            </a>

            <a href="tel:{{ $site['phone_landline_raw'] }}" class="group rounded-[3px] border border-obsidian/12 bg-zinc-50 p-7 hover:border-brand-red hover:bg-white hover:shadow-lg transition-all">
                <p class="font-display text-base font-bold tracking-[0.2em] text-brand-red uppercase">Telefone Fixo</p>
                <p class="mt-2 font-display text-3xl font-bold text-obsidian group-hover:text-brand-red transition-colors">{{ $site['phone_landline'] }}</p>
                <p class="mt-1 text-lg text-obsidian/75">{{ $site['hours'] }}</p>
            </a>

            <a href="mailto:{{ $site['email'] }}" class="group rounded-[3px] border border-obsidian/12 bg-zinc-50 p-7 hover:border-brand-red hover:bg-white hover:shadow-lg transition-all">
                <p class="font-display text-base font-bold tracking-[0.2em] text-brand-red uppercase">E-mail</p>
                <p class="mt-2 font-display text-2xl font-bold text-obsidian break-all group-hover:text-brand-red transition-colors">{{ $site['email'] }}</p>
                <p class="mt-1 text-lg text-obsidian/75">Orçamentos e atendimento corporativo</p>
            </a>

            <a href="{{ $site['address']['maps_link'] }}" target="_blank" rel="noopener" class="group rounded-[3px] border border-obsidian/12 bg-zinc-50 p-7 hover:border-brand-red hover:bg-white hover:shadow-lg transition-all">
                <p class="font-display text-base font-bold tracking-[0.2em] text-brand-red uppercase">Localização</p>
                <p class="mt-2 font-display text-3xl font-bold text-obsidian group-hover:text-brand-red transition-colors">{{ $site['address']['street'] }}</p>
                <p class="mt-1 text-lg text-obsidian/75">{{ $site['address']['district'] }} • Curitiba – PR</p>
            </a>
        </div>
    </div>
</section>

<x-contact-section eyebrow="FALE CONOSCO" heading="Vamos Cuidar do Seu Veículo." />
@endsection

@php($site = config('site'))
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#121B1D">

    <title>@yield('title', 'Multi-Transmissão | Oficina de Câmbio Automático em Curitiba Desde 1999')</title>
    <meta name="description" content="@yield('meta_description', 'Oficina especializada em câmbio automático, câmbio DSG (Audi e VW), veículos franceses, troca e venda de câmbios, mecânica geral e carros antigos em Curitiba desde 1999.')">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph / Social --}}
    <meta property="og:locale" content="pt_BR">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $site['name'] }}">
    <meta property="og:title" content="@yield('title', 'Multi-Transmissão | Câmbio Automático em Curitiba')">
    <meta property="og:description" content="@yield('meta_description', 'Referência em motor e câmbio automático em Curitiba desde 1999. Rua Iapó, 1725 – Prado Velho.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/oficina/banner-conserto.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">

    {{-- JSON-LD LocalBusiness / AutoRepair Schema.org --}}
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'AutoRepair',
            'name' => $site['name'],
            'description' => 'Oficina especializada em câmbio automático, câmbio DSG, veículos franceses, troca e venda de câmbios e carros antigos em Curitiba desde 1999.',
            'url' => url('/'),
            'telephone' => '+55-41-3366-1784',
            'email' => $site['email'],
            'foundingDate' => '1999',
            'image' => asset('images/oficina/banner-conserto.jpg'),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $site['address']['street'],
                'addressLocality' => $site['address']['city'],
                'addressRegion' => $site['address']['state'],
                'postalCode' => $site['address']['zip'],
                'addressCountry' => 'BR',
            ],
            'openingHours' => 'Mo-Fr 08:00-18:00',
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-white text-obsidian selection:bg-brand-red selection:text-white">
    {{-- Accessible Skip Link --}}
    <a
        href="#conteudo-principal"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:rounded-[3px] focus:bg-brand-red focus:px-5 focus:py-3 focus:text-xl focus:font-semibold focus:text-white focus:shadow-lg"
    >
        Ir para o conteúdo principal
    </a>

    {{-- Sticky Split-Nav Header (exact structural mirror of mikesautobodynorth.com) --}}
    <header
        data-site-header
        class="fixed top-0 inset-x-0 z-50 bg-obsidian/70 py-4 transition-all duration-200 border-b border-white/10"
    >
        <div class="mx-auto max-w-[1520px] px-4 sm:px-8">
            {{-- Desktop Split Navigation: 3 left | Centered Logo | 3 right + Red Phone CTA --}}
            <div class="hidden xl:grid xl:grid-cols-[1fr_auto_1fr] items-center gap-6">
                {{-- Left 3 links --}}
                <nav aria-label="Navegação principal esquerda" class="flex items-center justify-end gap-1">
                    @php($leftNav = [
                        ['label' => 'Início', 'route' => 'home'],
                        ['label' => 'Serviços', 'route' => 'services'],
                        ['label' => 'Sobre Nós', 'route' => 'about'],
                    ])
                    @foreach($leftNav as $item)
                        @php($active = request()->routeIs($item['route']))
                        <a
                            href="{{ route($item['route']) }}"
                            @if($active) aria-current="page" @endif
                            class="whitespace-nowrap px-4 py-3 font-display text-[21px] font-semibold leading-none transition-colors {{ $active ? 'text-brand-red' : 'text-white hover:text-brand-red' }}"
                        >
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                {{-- Center Logo --}}
                <a href="{{ route('home') }}" class="px-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-red rounded-[3px]" aria-label="Multi-Transmissão — Página Inicial">
                    <x-logo />
                </a>

                {{-- Right 3 links + Phone highlight --}}
                <div class="flex items-center justify-between gap-4">
                    <nav aria-label="Navegação principal direita" class="flex items-center gap-1">
                        @php($rightNav = [
                            ['label' => 'Produtos', 'route' => 'products'],
                            ['label' => 'Carros Antigos', 'route' => 'classics'],
                            ['label' => 'Contato', 'route' => 'contact'],
                        ])
                        @foreach($rightNav as $item)
                            @php($active = request()->routeIs($item['route']))
                            <a
                                href="{{ route($item['route']) }}"
                                @if($active) aria-current="page" @endif
                                class="whitespace-nowrap px-4 py-3 font-display text-[21px] font-semibold leading-none transition-colors {{ $active ? 'text-brand-red' : 'text-white hover:text-brand-red' }}"
                            >
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </nav>

                    <a
                        href="{{ $site['whatsapp_url'] }}"
                        target="_blank"
                        rel="noopener"
                        class="inline-flex items-center gap-2.5 pl-3 text-white hover:text-brand-red transition-colors shrink-0 group"
                        aria-label="WhatsApp {{ $site['whatsapp'] }}"
                    >
                        <span class="flex h-9 w-9 items-center justify-center rounded-full border-2 border-brand-red text-brand-red group-hover:bg-brand-red group-hover:text-white transition-colors">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.9.33 1.78.63 2.63a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.45-1.2a2 2 0 0 1 2.11-.45c.85.3 1.73.51 2.63.63A2 2 0 0 1 22 16.92Z"/>
                            </svg>
                        </span>
                        <span class="font-display text-[19px] font-black tracking-wide text-white">
                            {{ $site['whatsapp'] }}
                        </span>
                    </a>
                </div>
            </div>

            {{-- Mobile / Tablet Bar --}}
            <div class="flex xl:hidden items-center justify-between gap-4">
                <a href="{{ route('home') }}" aria-label="Multi-Transmissão — Página Inicial">
                    <x-logo />
                </a>

                <div class="flex items-center gap-2">
                    <a
                        href="{{ $site['whatsapp_url'] }}"
                        target="_blank"
                        rel="noopener"
                        class="hidden sm:inline-flex items-center gap-2 rounded-[3px] bg-brand-red px-4 py-2.5 font-display text-lg font-semibold text-white"
                    >
                        {{ $site['whatsapp'] }}
                    </a>

                    <button
                        type="button"
                        data-menu-toggle
                        aria-expanded="false"
                        aria-controls="menu-mobile"
                        aria-label="Abrir menu de navegação"
                        class="inline-flex h-11 w-11 items-center justify-center rounded-[3px] border border-white/20 bg-obsidian text-white hover:border-brand-red"
                    >
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Full-Screen Mobile Drawer --}}
        <div
            id="menu-mobile"
            data-mobile-menu
            class="hidden xl:hidden fixed inset-0 z-50 bg-obsidian px-6 py-6 flex flex-col justify-between overflow-y-auto"
        >
            <div class="flex items-center justify-between border-b border-white/10 pb-5">
                <x-logo />
                <button
                    type="button"
                    data-menu-close
                    aria-label="Fechar menu"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-[3px] border border-white/20 text-white hover:border-brand-red"
                >
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/>
                    </svg>
                </button>
            </div>

            <nav aria-label="Menu mobile" class="my-8 flex flex-col gap-2">
                @php($allNav = [
                    ['label' => 'Início', 'route' => 'home'],
                    ['label' => 'Serviços', 'route' => 'services'],
                    ['label' => 'Sobre Nós', 'route' => 'about'],
                    ['label' => 'Produtos', 'route' => 'products'],
                    ['label' => 'Carros Antigos', 'route' => 'classics'],
                    ['label' => 'Contato', 'route' => 'contact'],
                ])
                @foreach($allNav as $item)
                    @php($active = request()->routeIs($item['route']))
                    <a
                        href="{{ route($item['route']) }}"
                        class="rounded-[3px] px-4 py-3.5 font-display text-3xl font-semibold {{ $active ? 'bg-slate-nav text-brand-red' : 'text-white hover:bg-slate-nav/60' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="border-t border-white/10 pt-5 space-y-3 text-muted-light">
                <p class="text-lg">{{ $site['address']['full'] }}</p>
                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="{{ $site['whatsapp_url'] }}" target="_blank" rel="noopener" class="btn-template w-full">
                        WhatsApp {{ $site['whatsapp'] }}
                    </a>
                    <a href="tel:{{ $site['phone_landline_raw'] }}" class="btn-outline-light w-full">
                        Ligar {{ $site['phone_landline'] }}
                    </a>
                </div>
            </div>
        </div>
    </header>

    {{-- Main Page Content --}}
    <main id="conteudo-principal" class="flex-1">
        @yield('content')
    </main>

    {{-- Footer (exact 4-column #232225 structure from mikesautobodynorth.com) --}}
    <footer class="bg-footer text-muted-light border-t border-white/10">
        <div class="mx-auto max-w-[1400px] px-5 sm:px-8 py-16 lg:py-20">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-8">
                {{-- Column 1: Brand & Statement --}}
                <div class="lg:col-span-4 space-y-5">
                    <x-logo />
                    <h2 class="font-display text-[22px] font-semibold text-white">
                        Referência Desde 1999. Qualidade em Cada Detalhe.
                    </h2>
                    <p class="text-[18px] leading-relaxed text-muted-light">
                        A Multi-Transmissão une mais de duas décadas de experiência em Curitiba a diagnóstico computadorizado e ferramental de ponta. Do primeiro atendimento ao teste final de rodagem, cuidamos do seu câmbio automático com total transparência e garantia.
                    </p>
                </div>

                {{-- Column 2: Office / Oficina --}}
                <div class="lg:col-span-3 space-y-4">
                    <h2 class="font-display text-[22px] font-semibold text-white">Oficina</h2>
                    <ul class="space-y-3 text-[18px]">
                        <li class="flex items-start gap-2.5">
                            <svg class="h-5 w-5 text-brand-red shrink-0 mt-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-5.7-7-11a7 7 0 1 1 14 0c0 5.3-7 11-7 11Z"/>
                                <circle cx="12" cy="10" r="2.5"/>
                            </svg>
                            <a href="{{ $site['address']['maps_link'] }}" target="_blank" rel="noopener" class="hover:text-white transition-colors">
                                {{ $site['address']['street'] }} – {{ $site['address']['district'] }}<br>
                                {{ $site['address']['city'] }} – {{ $site['address']['state'] }}, {{ $site['address']['zip'] }}
                            </a>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <svg class="h-5 w-5 text-brand-red shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.9.33 1.78.63 2.63a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.45-1.2a2 2 0 0 1 2.11-.45c.85.3 1.73.51 2.63.63A2 2 0 0 1 22 16.92Z"/>
                            </svg>
                            <span>
                                <a href="tel:{{ $site['phone_landline_raw'] }}" class="hover:text-white transition-colors">{{ $site['phone_landline'] }}</a>
                                <span class="mx-1 text-white/30">|</span>
                                <a href="{{ $site['whatsapp_url'] }}" target="_blank" rel="noopener" class="hover:text-white transition-colors">{{ $site['whatsapp'] }}</a>
                            </span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <svg class="h-5 w-5 text-brand-red shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="14" rx="2"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m3 7 9 6 9-6"/>
                            </svg>
                            <a href="mailto:{{ $site['email'] }}" class="hover:text-white transition-colors">{{ $site['email'] }}</a>
                        </li>
                        <li class="pt-1 text-base text-muted-light/80">
                            {{ $site['hours'] }}
                        </li>
                    </ul>
                </div>

                {{-- Column 3: Links --}}
                <div class="lg:col-span-2 space-y-4">
                    <h2 class="font-display text-[22px] font-semibold text-white">Links</h2>
                    <ul class="space-y-2.5 text-[18px]">
                        <li><a href="{{ route('home') }}" class="hover:text-brand-red transition-colors">Início</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-brand-red transition-colors">Serviços</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-brand-red transition-colors">Sobre Nós</a></li>
                        <li><a href="{{ route('products') }}" class="hover:text-brand-red transition-colors">Produtos</a></li>
                        <li><a href="{{ route('classics') }}" class="hover:text-brand-red transition-colors">Carros Antigos</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-brand-red transition-colors">Contato</a></li>
                    </ul>
                </div>

                {{-- Column 4: Get in Touch / Fale Conosco --}}
                <div class="lg:col-span-3 space-y-4">
                    <h2 class="font-display text-[22px] font-semibold text-white">Atendimento Rápido</h2>
                    <p class="text-[18px] text-muted-light">
                        Agende uma avaliação computadorizada ou consulte câmbios novos e revisados em estoque.
                    </p>
                    <div class="flex flex-col gap-3 pt-1">
                        <a href="{{ $site['whatsapp_url'] }}" target="_blank" rel="noopener" class="btn-template text-center">
                            Falar pelo WhatsApp
                        </a>
                        <a href="{{ $site['address']['maps_link'] }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-2 rounded-[3px] border border-white/20 px-4 py-2.5 text-lg font-medium text-white hover:border-brand-red hover:text-brand-red transition-colors">
                            Traçar Rota no Google Maps
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-14 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4 text-[17px] text-muted-light/80">
                <p>© {{ date('Y') }} {{ $site['name'] }} — Todos os direitos reservados.</p>
                <p>Rua Iapó, 1725 • Prado Velho • Curitiba – PR</p>
            </div>
        </div>
    </footer>

    {{-- Image Lightbox Modal --}}
    <div
        data-lightbox-modal
        class="hidden fixed inset-0 z-[90] bg-black/90 backdrop-blur-sm p-4 sm:p-8 flex items-center justify-center"
        role="dialog"
        aria-modal="true"
        aria-label="Visualização ampliada da foto"
    >
        <div class="relative max-w-4xl w-full">
            <button
                type="button"
                data-lightbox-close
                aria-label="Fechar imagem"
                class="absolute -top-12 right-0 inline-flex items-center gap-2 text-lg font-semibold text-white hover:text-brand-red cursor-pointer"
            >
                Fechar ✕
            </button>
            <img data-lightbox-img src="" alt="" class="w-full max-h-[80vh] object-contain rounded-[3px] border border-white/15 bg-obsidian">
            <p data-lightbox-title class="mt-3 text-center font-display text-2xl text-white"></p>
        </div>
    </div>
</body>
</html>

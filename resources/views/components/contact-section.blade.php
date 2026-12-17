@props([
    'eyebrow' => 'CONTATO',
    'heading' => 'Fale Com Nossa Equipe de Especialistas',
    'subheading' => 'O câmbio apresentou trancos, ruídos estranhos ou alerta no painel? Agir rápido reduz o custo de manutenção. Solicite seu orçamento.',
])

@php($site = config('site'))

<section id="orcamento" class="bg-pitch py-20 lg:py-28 text-white border-t border-white/5">
    <div class="mx-auto max-w-[1400px] px-5 sm:px-8">
        <div class="mb-12 lg:mb-16 text-center max-w-3xl mx-auto">
            <p class="font-display text-xl sm:text-2xl font-medium tracking-[0.2em] text-brand-red uppercase">
                {{ $eyebrow }}
            </p>
            <h2 class="mt-2 font-display text-5xl sm:text-6xl lg:text-[80px] font-semibold leading-[0.98] text-white">
                {{ $heading }}
            </h2>
            <p class="mt-4 text-xl sm:text-2xl font-light text-muted-light">
                {{ $subheading }}
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-stretch">
            {{-- Left column: Google Maps + Direct Workshop Info (mirrors template darkSection2 google_maps widget) --}}
            <div class="lg:col-span-6 flex flex-col justify-between bg-obsidian border border-white/10 rounded-[3px] overflow-hidden">
                <div class="p-6 sm:p-8 grid grid-cols-1 sm:grid-cols-2 gap-6 border-b border-white/10">
                    <div>
                        <p class="text-sm font-semibold tracking-[0.18em] text-brand-red uppercase">Endereço em Curitiba</p>
                        <p class="mt-1.5 text-xl font-medium text-white">{{ $site['address']['street'] }}</p>
                        <p class="text-lg text-muted-light">{{ $site['address']['district'] }} • {{ $site['address']['city'] }} – {{ $site['address']['state'] }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-semibold tracking-[0.18em] text-brand-red uppercase">Atendimento Direto</p>
                        <p class="mt-1.5 text-xl font-semibold text-white">
                            <a href="tel:{{ $site['phone_landline_raw'] }}" class="hover:text-brand-red transition-colors">{{ $site['phone_landline'] }}</a>
                            <span class="text-white/30 mx-1">|</span>
                            <a href="{{ $site['whatsapp_url'] }}" target="_blank" rel="noopener" class="hover:text-brand-red transition-colors">{{ $site['whatsapp'] }}</a>
                        </p>
                        <p class="text-lg text-muted-light">{{ $site['hours'] }}</p>
                    </div>
                </div>

                <div class="relative min-h-[340px] flex-1 bg-obsidian-light">
                    <iframe
                        src="{{ $site['address']['maps_embed'] }}"
                        title="Localização da Multi-Transmissão em Curitiba - Rua Iapó, 1725"
                        class="absolute inset-0 h-full w-full border-0 grayscale contrast-110 opacity-90 hover:grayscale-0 hover:opacity-100 transition-all duration-300"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen
                    ></iframe>
                </div>
            </div>

            {{-- Right column: Quote & Diagnostic Form with native Honeypot anti-spam --}}
            <div class="lg:col-span-6 bg-obsidian border border-white/10 rounded-[3px] p-6 sm:p-10">
                <div class="flex flex-wrap items-center justify-between gap-4 pb-6 mb-6 border-b border-white/10">
                    <div>
                        <h3 class="font-display text-3xl sm:text-4xl font-semibold text-white">Solicitar Orçamento ou Avaliação</h3>
                        <p class="text-lg text-muted-light">Retorno rápido por WhatsApp ou telefone.</p>
                    </div>
                    <a
                        href="{{ $site['whatsapp_url'] }}"
                        target="_blank"
                        rel="noopener"
                        class="inline-flex items-center gap-2 rounded-[3px] bg-emerald-600 hover:bg-emerald-500 px-4 py-2.5 text-lg font-semibold text-white transition-colors"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.6 5.95L0 24l6.33-1.66a11.9 11.9 0 0 0 5.73 1.46h.01c6.55 0 11.89-5.34 11.9-11.9a11.8 11.8 0 0 0-3.45-8.42ZM12.07 21.8h-.01a9.9 9.9 0 0 1-5.04-1.38l-.36-.22-3.76.98 1-3.66-.24-.38a9.87 9.87 0 0 1-1.51-5.24c0-5.46 4.44-9.9 9.91-9.9a9.84 9.84 0 0 1 7 2.9 9.84 9.84 0 0 1 2.9 7c0 5.46-4.44 9.9-9.89 9.9Zm5.43-7.41c-.3-.15-1.76-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.25-.46-2.39-1.48-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.14.3-.35.45-.53.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.61-.92-2.2-.24-.58-.48-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.22 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.58-.09 1.76-.72 2.01-1.41.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35Z"/>
                        </svg>
                        Chamar no WhatsApp
                    </a>
                </div>

                <form action="{{ route('contact.submit') }}" method="POST" data-contact-form novalidate class="space-y-5">
                    @csrf
                    {{-- Native Honeypot Anti-Spam (as specified in STACKS.md) --}}
                    <div class="hidden" aria-hidden="true">
                        <label for="website_hp">Não preencha este campo</label>
                        <input type="text" id="website_hp" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="contact_name" class="block text-lg font-medium text-white mb-1.5">Seu Nome *</label>
                            <input
                                type="text"
                                id="contact_name"
                                name="name"
                                required
                                placeholder="Ex.: Carlos Eduardo"
                                class="w-full rounded-[3px] border border-white/15 bg-pitch px-4 py-3 text-lg text-white placeholder:text-white/35 focus:border-brand-red focus:outline-none"
                            >
                            <p data-field-error="name" class="hidden mt-1 text-base text-brand-red-bright"></p>
                        </div>

                        <div>
                            <label for="contact_phone" class="block text-lg font-medium text-white mb-1.5">Telefone / WhatsApp *</label>
                            <input
                                type="tel"
                                id="contact_phone"
                                name="phone"
                                required
                                placeholder="(41) 99999-9999"
                                class="w-full rounded-[3px] border border-white/15 bg-pitch px-4 py-3 text-lg text-white placeholder:text-white/35 focus:border-brand-red focus:outline-none"
                            >
                            <p data-field-error="phone" class="hidden mt-1 text-base text-brand-red-bright"></p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="contact_vehicle" class="block text-lg font-medium text-white mb-1.5">Veículo / Modelo e Ano</label>
                            <input
                                type="text"
                                id="contact_vehicle"
                                name="vehicle"
                                placeholder="Ex.: Audi A3 1.4 DSG 2018"
                                class="w-full rounded-[3px] border border-white/15 bg-pitch px-4 py-3 text-lg text-white placeholder:text-white/35 focus:border-brand-red focus:outline-none"
                            >
                            <p data-field-error="vehicle" class="hidden mt-1 text-base text-brand-red-bright"></p>
                        </div>

                        <div>
                            <label for="contact_service" class="block text-lg font-medium text-white mb-1.5">Serviço Desejado</label>
                            <select
                                id="contact_service"
                                name="service"
                                class="w-full rounded-[3px] border border-white/15 bg-pitch px-4 py-3 text-lg text-white focus:border-brand-red focus:outline-none"
                            >
                                <option value="Revisão / Conserto de Câmbio Automático">Revisão / Conserto de Câmbio Automático</option>
                                <option value="Câmbio DSG (Audi / Volkswagen)">Câmbio DSG (Audi / Volkswagen)</option>
                                <option value="Veículos Franceses (Peugeot / Citroën / Renault)">Veículos Franceses (Peugeot / Citroën / Renault)</option>
                                <option value="Compra ou Troca de Câmbio Automático">Compra ou Troca de Câmbio Automático</option>
                                <option value="Troca de Óleo de Câmbio Automático">Troca de Óleo de Câmbio Automático</option>
                                <option value="Manutenção de Carro Antigo">Manutenção de Carro Antigo</option>
                                <option value="Mecânica Geral (Motor, Freios, Suspensão)">Mecânica Geral (Motor, Freios, Suspensão)</option>
                            </select>
                            <p data-field-error="service" class="hidden mt-1 text-base text-brand-red-bright"></p>
                        </div>
                    </div>

                    <div>
                        <label for="contact_message" class="block text-lg font-medium text-white mb-1.5">Descreva o Sintoma ou Necessidade *</label>
                        <textarea
                            id="contact_message"
                            name="message"
                            rows="3"
                            required
                            placeholder="Conte se o câmbio apresenta trancos, ruído metálico, patinação, luz de anomalia ou se busca troca de óleo/peça..."
                            class="w-full rounded-[3px] border border-white/15 bg-pitch px-4 py-3 text-lg text-white placeholder:text-white/35 focus:border-brand-red focus:outline-none"
                        ></textarea>
                        <p data-field-error="message" class="hidden mt-1 text-base text-brand-red-bright"></p>
                    </div>

                    <button type="submit" class="btn-template w-full sm:w-auto">
                        Enviar Solicitação de Orçamento
                    </button>

                    <div data-form-status class="hidden" role="status" aria-live="polite"></div>
                </form>
            </div>
        </div>
    </div>
</section>

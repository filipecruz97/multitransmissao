<?php

return [
    'name' => 'Multi-Transmissão',
    'slogan' => 'Solução em Transmissão Automática',
    'tagline' => 'Melhorando seu prazer em dirigir desde 1999',
    'founded' => 1999,
    'phone_landline' => '(41) 3366-1784',
    'phone_landline_raw' => '+554133661784',
    'whatsapp' => '(41) 99846-0098',
    'whatsapp_raw' => '5541998460098',
    'whatsapp_url' => 'https://api.whatsapp.com/send/?phone=5541998460098&text=Ol%C3%A1!%20Vim%20pelo%20site%20da%20Multi-Transmiss%C3%A3o%20e%20gostaria%20de%20um%20or%C3%A7amento.&type=phone_number&app_absent=0',
    'email' => 'contato@multitransmissao.com.br',
    'address' => [
        'street' => 'Rua Iapó, 1725',
        'district' => 'Prado Velho',
        'city' => 'Curitiba',
        'state' => 'PR',
        'zip' => '80215-223',
        'full' => 'Rua Iapó, 1725 – Prado Velho, Curitiba – PR',
        'maps_link' => 'https://www.google.com/maps/search/?api=1&query=Rua+Iap%C3%B3,+1725+-+Prado+Velho,+Curitiba+-+PR',
        'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14409.872631699425!2d-49.25353055406695!3d-25.45603849735137!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94dce4e57a38fcf9%3A0x2e78b084138d61a8!2sR.%20Iap%C3%B3%2C%201725%20-%20Rebou%C3%A7as%2C%20Curitiba%20-%20PR%2C%2080215-223!5e0!3m2!1spt-BR!2sbr!4v1717456633508!5m2!1spt-BR!2sbr',
    ],
    'hours' => 'Segunda a Sexta: 08h00 às 18h00',

    // 6-card full-bleed grid mirroring mikesautobodynorth.com 3x2 Services Grid
    'specialties' => [
        [
            'slug' => 'revisao-completa',
            'eyebrow' => 'Nacionais e Importados',
            'title' => 'Revisão Completa – Manutenção Preventiva e Reparo',
            'short_title' => 'Revisão Completa de Câmbio',
            'description' => 'Executamos manutenção preventiva, diagnóstico computadorizado e conserto completo em câmbios automáticos e automatizados de veículos nacionais e importados.',
            'details' => [
                'Diagnóstico eletrônico computadorizado de falhas e pressão hidráulica',
                'Desmontagem técnica, limpeza química e medição de folgas de pacote',
                'Substituição de kits de vedação, discos de composite e solenoides',
                'Teste dinâmico de rodagem e calibração eletrônica pós-reparo',
            ],
            'image' => '/images/oficina/banner-conserto.jpg',
        ],
        [
            'slug' => 'cambio-dsg',
            'eyebrow' => 'Audi & Volkswagen',
            'title' => 'Câmbio DSG – Especialista em Dupla Embreagem',
            'short_title' => 'Câmbio DSG (Audi e VW)',
            'description' => 'Presente nos modelos da Audi e Volkswagen, a transmissão automatizada DSG exige ferramental dedicado para eliminar ruídos metálicos, trancos e falhas de mecatrônica.',
            'details' => [
                'Diagnóstico e reparo especializado da unidade mecatrônica (DQ200 / DQ250 / DQ381)',
                'Substituição e ajuste milimétrico do kit de dupla embreagem',
                'Solução definitiva para o ruído metálico característico em pisos irregulares',
                'Reprogramação e adaptação básica via scanner dedicado',
            ],
            'image' => '/images/oficina/banner-oficina.jpg',
        ],
        [
            'slug' => 'veiculos-franceses',
            'eyebrow' => 'Peugeot, Citroën & Renault',
            'title' => 'Veículos Franceses – Precisão em AL4, AT8 e AT6',
            'short_title' => 'Câmbios de Veículos Franceses',
            'description' => 'Oficina referência em Curitiba no conserto e manutenção preventiva das transmissões aplicadas na linha francesa, resolvendo avisos de anomalia e perda de pressão.',
            'details' => [
                'Especialidade comprovada nas transmissões AL4, AT8 e Aisin AT6',
                'Troca de eletroválvulas de modulação de pressão originais',
                'Revisão de corpo de válvulas, cintas e conversor de torque',
                'Atualização térmica e troca de fluido específico homologado',
            ],
            'image' => '/images/servicos/card-franceses.jpg',
        ],
        [
            'slug' => 'troca-e-venda-de-cambio',
            'eyebrow' => 'Nota Fiscal e Garantia',
            'title' => 'Troca e Venda de Câmbio – Solução Rápida Para Urgências',
            'short_title' => 'Troca e Venda de Câmbios',
            'description' => 'Venda e troca de câmbios automáticos novos e revisados, com nota fiscal e garantia total, ideal para quem tem urgência em voltar a rodar com segurança.',
            'details' => [
                'Estoque próprio de transmissões automáticas novas e remanufaturadas',
                'Opção à base de troca para reduzir drasticamente o tempo de oficina',
                'Emissão de nota fiscal e garantia documentada em todos os conjuntos',
                'Instalação completa na própria oficina com óleo novo e adaptação via scanner',
            ],
            'image' => '/images/servicos/card-revisao.jpg',
        ],
        [
            'slug' => 'troca-de-oleo-cambio',
            'eyebrow' => 'Maior Vida Útil',
            'title' => 'Troca de Óleo do Câmbio – Proteção Contra Desgaste',
            'short_title' => 'Troca de Óleo de Câmbio Automático',
            'description' => 'A substituição preventiva do fluido ATF/CVT/DCT no tempo correto evita superaquecimento, patinação e reparos corretivos de alto custo na transmissão.',
            'details' => [
                'Aplicação exclusiva do fluido homologado pela montadora (ATF, CVT, DSG)',
                'Substituição de filtro interno/externo e junta do cárter quando aplicável',
                'Inspeção de limalhas, contaminação e integridade de vedadores',
                'Aferição exata de nível na temperatura técnica especificada pelo fabricante',
            ],
            'image' => '/images/servicos/card-oleo-cambio.jpg',
        ],
        [
            'slug' => 'carros-antigos-e-mecanica',
            'eyebrow' => 'Clássicos & Mecânica Geral',
            'title' => 'Carros Antigos e Mecânica Completa – Cuidado Artesanal',
            'short_title' => 'Carros Antigos & Mecânica Geral',
            'description' => 'Além das transmissões modernas, realizamos revisão completa de carros antigos (com busca da peça adequada) e mecânica geral: motor, freios, suspensão e elétrica.',
            'details' => [
                'Revisão mecânica completa para tirar seu clássico da garagem com confiabilidade',
                'Curadoria e busca de peças adequadas para veículos antigos nacionais e importados',
                'Mecânica geral: motor, suspensão, freios, amortecedores e direção hidráulica',
                'Elétrica automotiva, limpeza de bicos injetores e revisão preventiva',
            ],
            'image' => '/images/servicos/card-mecanica-geral.jpg',
        ],
    ],

    'all_services_tags' => [
        'Revisão Geral Câmbio Automático',
        'Câmbio Automatizado & DSG',
        'Troca de Óleo Câmbio Automático',
        'Mecânica Geral Nacionais e Importados',
        'Motor em Geral',
        'Suspensão e Amortecedores',
        'Freios',
        'Elétrica Automotiva',
        'Direção Hidráulica',
        'Limpeza de Bicos',
        'Revisão de Carros Antigos',
        'Troca e Venda de Câmbios',
    ],

    'authority_badges' => [
        ['label' => 'DESDE 1999', 'sub' => '+25 Anos em Curitiba'],
        ['label' => 'AUDI & VW DSG', 'sub' => 'Dupla Embreagem'],
        ['label' => 'LINHA FRANCESA', 'sub' => 'Peugeot • Citroën • Renault'],
        ['label' => 'NACIONAIS & IMPORTADOS', 'sub' => 'Todas as Montadoras'],
        ['label' => 'SCANNER DEDICADO', 'sub' => 'Diagnóstico Computadorizado'],
        ['label' => 'NF & GARANTIA', 'sub' => 'Peças e Câmbios Revisados'],
    ],

    'products' => [
        [
            'title' => 'Caixas de Câmbio Automático Revisadas à Base de Troca',
            'category' => 'Pronta Entrega • Garantia Total',
            'description' => 'Conjuntos completos desmontados, inspecionados, com componentes de desgaste novos, testados e prontos para montagem rápida em clientes com urgência.',
            'image' => '/images/produtos/cambio-01.png',
        ],
        [
            'title' => 'Transmissões Automáticas Nacionais e Importadas',
            'category' => 'Nota Fiscal • Procedência',
            'description' => 'Atendemos todas as linhas de veículos nacionais e importados com câmbios novos e reparados, acompanhados de nota fiscal e garantia da oficina.',
            'image' => '/images/produtos/cambio-02.png',
        ],
        [
            'title' => 'Conjuntos DSG, CVT e Linha Francesa (AL4 / AT6)',
            'category' => 'Especialidade Técnica',
            'description' => 'Transmissões automatizadas de dupla embreagem, CVT e automáticas convencionais preparadas por técnicos especializados com calibração eletrônica.',
            'image' => '/images/produtos/cambio-03.png',
        ],
        [
            'title' => 'Fluidos Homologados, Filtros e Troca Preventiva',
            'category' => 'Vida Útil da Transmissão',
            'description' => 'Kits completos de troca de óleo e filtragem para preservar o corpo de válvulas, conversor de torque e pacotes de embreagem do seu câmbio.',
            'image' => '/images/produtos/cambio-04.png',
        ],
    ],

    'classic_gallery' => [
        [
            'title' => 'Regulagem Fina de Carburação e Motor Clássico',
            'subtitle' => 'Manutenção artesanal em veículos antigos',
            'image' => '/images/antigos/antigo-01.png',
        ],
        [
            'title' => 'Revisão Mecânica e Busca de Peças Específicas',
            'subtitle' => 'Solução viável para colocar seu antigo em movimento',
            'image' => '/images/antigos/antigo-02.png',
        ],
        [
            'title' => 'Restauração Funcional de Conjunto Mecânico',
            'subtitle' => 'Cuidado técnico no Prado Velho, Curitiba',
            'image' => '/images/antigos/antigo-03.png',
        ],
        [
            'title' => 'Clássicos Nacionais e Importados na Multi-Transmissão',
            'subtitle' => 'Tradição desde 1999 em motor e câmbio',
            'image' => '/images/oficina/oficina-3.png',
        ],
    ],

    'workshop_photos' => [
        ['title' => 'Conjunto de Transmissão Automática em Bancada', 'image' => '/images/oficina/oficina-1.png'],
        ['title' => 'Seção Interna de Câmbio Automático Multimarca', 'image' => '/images/oficina/fachada-1.png'],
        ['title' => 'Transmissão Automática Nacional e Importada', 'image' => '/images/oficina/oficina-2.png'],
        ['title' => 'Detalhes Clássicos e Mecânica de Precisão', 'image' => '/images/oficina/oficina-3.png'],
    ],

    'pillars' => [
        [
            'step' => '01',
            'title' => 'Avaliação Computadorizada Precisa',
            'description' => 'Antes de qualquer desmontagem, realizamos leitura eletrônica completa, análise de parâmetros em tempo real e verificação hidráulica para atacar a causa exata do defeito.',
        ],
        [
            'step' => '02',
            'title' => 'Reparo Técnico com Padrão de Montadora',
            'description' => 'Desde 1999 investimos continuamente em equipamentos modernos, ferramental específico (incluindo linha DSG e francesa) e fornecedores homologados.',
        ],
        [
            'step' => '03',
            'title' => 'Transparência, Nota Fiscal e Garantia',
            'description' => 'Cada etapa é conferida e testada em rodagem antes da entrega. Trabalhamos com respeito, orçamento claro, nota fiscal e garantia total.',
        ],
    ],
];

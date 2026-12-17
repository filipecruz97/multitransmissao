# Multi-Transmissão — Site Institucional

Site institucional da **Multi-Transmissão**, oficina especializada em motor, câmbio automático, câmbio DSG (Audi e Volkswagen), veículos franceses, troca e venda de câmbios com garantia e manutenção de carros antigos em **Curitiba – PR**, desde 1999.

## Stack Tecnológica

- **Back-end:** PHP 8.3+ e **Laravel 13** (Blade Templates)
- **Estilização:** **Tailwind CSS v4** (`@tailwindcss/vite`, configuração CSS-first com `@theme`)
- **Front-end:** **Vanilla JavaScript (ES Modules)** sem frameworks JS pesados
- **Tipografia:** **Fontsource** self-hosted (`Barlow Condensed` e `Roboto Slab`)
- **Banco de Dados:** SQLite (pronto para migração futura para MySQL/MariaDB e painel administrativo)
- **SEO & Segurança:** JSON-LD `Schema.org` (`AutoRepair`), Open Graph, `/sitemap.xml` dinâmico, rate limit e honeypot anti-spam nativo no formulário de contato

## Páginas e Rotas

| Rota | Página | Descrição |
| :--- | :--- | :--- |
| `/` | Início | Hero principal, faixa de autoridade, seção institucional, grid 3×2 de especialidades, processo técnico e contato com mapa |
| `/servicos` | Serviços | Detalhamento técnico das 6 especialidades e serviços de mecânica geral |
| `/sobre` | Sobre Nós | História desde 1999 no Prado Velho, pilares técnicos e fotos da oficina |
| `/produtos` | Produtos | Venda e troca de câmbios automáticos novos e revisados com nota fiscal e garantia |
| `/carros-antigos` | Carros Antigos | Manutenção especializada e busca de peças para veículos clássicos |
| `/contato` | Contato | Canais diretos (WhatsApp, telefone, e-mail), mapa e formulário de orçamento |
| `/sitemap.xml` | Sitemap | Mapa XML dinâmico das páginas públicas |

## Estrutura Principal

```text
app/
├── Http/Controllers/SiteController.php   # Rotas públicas, formulário anti-spam e sitemap
└── Models/ContactMessage.php             # Persistência das solicitações de orçamento
config/
└── site.php                              # Dados centralizados da oficina, serviços, produtos e galeria
resources/
├── css/app.css                           # Tokens do tema (Tailwind v4) e fontes Fontsource
├── js/app.js                             # Header sticky, menu mobile, lightbox e formulário AJAX
└── views/
    ├── layouts/site.blade.php            # Layout base com SEO, header dividido e rodapé
    ├── components/                       # Logo SVG, Page Hero e Seção de Contato + Mapa
    └── pages/                            # Views das 6 páginas institucionais
```

## Como Executar Localmente

### Pré-requisitos
- PHP 8.3+ e Composer
- Node.js 20.19+ (recomendado Node 24) e npm

### Instalação e Execução

```bash
# 1. Instalar dependências PHP e JS
composer install
npm install

# 2. Configurar ambiente e banco SQLite
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate

# 3. Compilar assets (produção) ou iniciar em modo desenvolvimento
npm run build
# ou: npm run dev

# 4. Subir servidor local
php artisan serve
```

## Testes Automatizados

```bash
php artisan test
```

## Contato da Oficina

- **Endereço:** Rua Iapó, 1725 – Prado Velho, Curitiba – PR
- **Telefone:** (41) 3366-1784 | **WhatsApp:** (41) 99846-0098
- **E-mail:** contato@multitransmissao.com.br

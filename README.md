# Silva & Advogados - Site WordPress

Site institucional (com blog) + Landing Page para advocacia em mobilidade global.

## Requisitos

- WordPress 6.x
- Tema: [Astra](https://wordpress.org/themes/astra/) (grátis)
- Plugins:
  - [Elementor](https://wordpress.org/plugins/elementor/) (Free)
  - [Rank Math SEO](https://wordpress.org/plugins/seo-by-rank-math/) ou Yoast SEO
  - [Site Kit by Google](https://wordpress.org/plugins/google-site-kit/)
  - [Contact Form 7](https://wordpress.org/plugins/contact-form-7/) ou Fluent Forms
  - [All-in-One WP Migration](https://wordpress.org/plugins/all-in-one-wp-migration/) (para migração)

## Estrutura

```
📦 site-juridico-wordpress/
├── astra-child/                 # Tema filho Astra
│   ├── style.css                # Estilos personalizados
│   ├── functions.php            # CPTs, widgets, configurações
│   └── screenshot.png           (adicione uma imagem 1200x900)
├── elementor-templates/         # Templates para importar no Elementor
│   ├── home-page.json
│   ├── about-section.json
│   ├── services-section.json
│   └── landing-page.json
└── README.md
```

## Setup rápido

### 1. Instalação

1. Instale WordPress + tema Astra + plugins listados
2. Ative o tema filho `Astra - Child Theme` (pasta `astra-child/`)
3. Vá em **Aparência > Personalizar** e configure identidade visual

### 2. Importar páginas

Método manual (Elementor Free):
1. Crie 6 páginas: Home, Sobre, Serviços, Blog, Contato, Landing Page
2. Edite cada uma com Elementor e monte os blocos

Método Elementor Pro:
1. Vá em **Elementor > My Templates > Import Templates**
2. Importe os `.json` da pasta `elementor-templates/`

### 3. Páginas

| Página | Slug | Conteúdo |
|--------|------|----------|
| Home | `/` | Hero + Sobre + Serviços + CTA + Blog preview |
| Sobre | `/sobre` | História, equipe, diferenciais |
| Serviços | `/servicos` | Grid dos 6 serviços (usando CPT) |
| Blog | `/blog` | Listagem de posts com sidebar |
| Contato | `/contato` | Formulário + WhatsApp + mapa |
| Landing Page | `/consultoria` | Form + WhatsApp + depoimentos |

### 4. Custom Post Types

O tema filho registra automaticamente:
- `servico` — para os cards de serviços
- `depoimento` — para depoimentos de clientes

Vá em **Serviços > Adicionar Novo** e crie cada serviço.

### 5. SEO

- **Rank Math:** Configure na primeira visita. Defina foco das palavras-chave em cada página/post.
- **Google Search Console:** O plugin Site Kit conecta automaticamente.
- **Sitemap:** Rank Math gera automaticamente em `/sitemap_index.xml`.

### 6. Migração para produção

1. Instale **All-in-One WP Migration** no site local
2. Exporte o site (File > Download)
3. No servidor do cliente, instale o mesmo plugin e importe o arquivo
4. Entregue acessos: `wp-admin`, `analytics.google.com`, `search.google.com`

## Personalização

- **Cores:** Edite `astra-child/style.css` (variáveis `--cor-primaria`, `--cor-secundaria`)
- **WhatsApp:** Altere o número no link do botão
- **Logo:** Aparência > Personalizar > Identidade do Site
- **Google Analytics:** Site Kit configura automaticamente

## Checklist de entrega

- [ ] Site responsivo testado (mobile/desktop)
- [ ] SEO configurado (Rank Math + sitemap + meta tags)
- [ ] Google Analytics + Search Console conectados
- [ ] Botão WhatsApp funcionando
- [ ] Formulários enviando email
- [ ] Blog com pelo menos 1 post de exemplo
- [ ] Acessos entregues ao cliente (wp-admin, Analytics, Search Console)
- [ ] Backup exportado (.wpress)
- [ ] Tutorial rápido de edição (como alterar textos no Elementor)

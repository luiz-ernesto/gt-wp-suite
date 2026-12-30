# gt-wp-suite

Suite de plugins WordPress locais da **Gestor Técnico** — sem APIs externas, nuvem ou cookies. Focados em privacidade, desempenho e independência em qualquer hospedagem WordPress padrão (compatíveis com PHP/WordPress nativos, `wp_mail()`/SMTP e WP-Cron).

> **Instalação no WordPress:** baixe o arquivo **`.zip` do plugin** em **Assets** dentro de cada Release — **não** use `Source code (zip)` nem `Source code (tar.gz)`.

---

## Plugins da Suíte (17)

1. [**gt-ajax-search**](https://github.com/luiz-ernesto/gt-wp-suite/releases/tag/gt-ajax-search-v1.0.1) — Busca instantânea em tempo real (AJAX) com miniaturas, filtros por post type, suporte a WooCommerce e shortcode `[gt_ajax_search]`.
2. [**gt-contato-leads**](https://github.com/luiz-ernesto/gt-wp-suite/releases/tag/gt-contato-leads-v1.0.2) — Formulário de contato e gestão local de leads no banco de dados do WordPress.
3. [**gt-custom-login-logo**](https://github.com/luiz-ernesto/gt-wp-suite/releases) — Personalização do logotipo e cor de fundo da tela de login do WordPress.
4. [**gt-instagram-feed**](https://github.com/luiz-ernesto/gt-wp-suite/releases) — Exibição de feed do Instagram sem scripts pesados de rastreamento.
5. [**gt-maintenance-diagnostics**](https://github.com/luiz-ernesto/gt-wp-suite/releases) — Ferramentas de diagnóstico e manutenção local para WordPress.
6. [**gt-mascarar-login**](https://github.com/luiz-ernesto/gt-wp-suite/releases) — Alteração/mascaramento da URL padrão de login para redução de ataques automatizados.
7. [**gt-menu-icons**](https://github.com/luiz-ernesto/gt-wp-suite/releases) — Suporte a ícones nos menus de navegação do WordPress.
8. [**gt-newsletter-artigos**](https://github.com/luiz-ernesto/gt-wp-suite/releases) — Captura local de assinantes e disparo de artigos via SMTP.
9. [**gt-offline-backup**](https://github.com/luiz-ernesto/gt-wp-suite/releases) — Rotinas de backup e migração offline do WordPress.
10. [**gt-plugins-backup**](https://github.com/luiz-ernesto/gt-wp-suite/releases) — Backup local de plugins instalados.
11. [**gt-post-cloner**](https://github.com/luiz-ernesto/gt-wp-suite/releases) — Clonagem rápida de posts e páginas.
12. [**gt-seguranca**](https://github.com/luiz-ernesto/gt-wp-suite/releases) — Recursos de segurança e integridade local (incluindo 2FA).
13. [**gt-smtp-mailer**](https://github.com/luiz-ernesto/gt-wp-suite/releases) — Configuração de envio SMTP autenticado e teste de disparo.
14. [**gt-tech-blog-enhancer**](https://github.com/luiz-ernesto/gt-wp-suite/releases) — Melhorias de usabilidade e apresentação para blogs técnicos.
15. [**gt-update-notifier**](https://github.com/luiz-ernesto/gt-wp-suite/releases) — Monitoramento e notificação de atualizações pendentes e SSL.
16. [**gt-url-shortener**](https://github.com/luiz-ernesto/gt-wp-suite/releases) — Encurtador de URLs local com redirecionamento próprio.
17. [**gt-visual-html-editor**](https://github.com/luiz-ernesto/gt-wp-suite/releases) — Editor visual de HTML com compatibilidade para limpeza de cache.

---

## Como Instalar

1. Acesse a [**aba Releases**](https://github.com/luiz-ernesto/gt-wp-suite/releases) (ou clique no plugin desejado na lista acima).
2. Em **Assets**, baixe o arquivo **`<nome-do-plugin>.zip`**.
3. No painel do WordPress, vá em **Plugins > Adicionar novo > Enviar plugin**.
4. Selecione o `.zip` baixado, clique em **Instalar agora** e depois em **Ativar**.

## Compatibilidade e Requisitos

* Funciona em **qualquer hospedagem WordPress** (partilhada, VPS, dedicado ou ambiente local), sem dependência de provedor específico.
* Plugins de disparo de e-mail (`gt-newsletter-artigos`, `gt-update-notifier`) exigem envio SMTP configurado (como o próprio `gt-smtp-mailer`).
* Em servidores com pouco tráfego ou cache reverso (Cloudflare/Nginx/LiteSpeed), recomenda-se configurar um **cron de sistema** e excluir rotas dinâmicas/redirecionamentos do cache de página.

## Licença e Suporte

Distribuído sob a licença **GNU General Public License v3.0** (`LICENSE`), **no estado em que se encontra (*as-is*)**, sem SLA de suporte gratuito. Customizações e suporte dedicado são prestados sob demanda via **Gestor Técnico**.

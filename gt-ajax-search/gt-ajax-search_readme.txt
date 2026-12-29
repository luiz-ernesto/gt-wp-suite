=== GT - Busca Instantânea AJAX ===
Autor: Gestor Técnico
Versão: 1.0.1
Requer WordPress: 5.8 ou superior
Requer PHP: 7.4 ou superior
Licença: GPL v2 ou posterior

== Descrição ==
Plugin leve de busca instantânea em tempo real (AJAX) para WordPress, inspirado no Ajax Search Pro, com miniaturas, filtros por tipo de conteúdo (Post Types), destaque visual do termo pesquisado, suporte a preços do WooCommerce e painel de personalização completo.

Principais recursos:
- 100% local: utiliza apenas `admin-ajax.php` e `WP_Query` nativos do WordPress, sem APIs externas.
- Busca em tempo real com debounce de 300ms e cancelamento automático de requisições anteriores (`AbortController`).
- Compatível com cache de página (ex.: LiteSpeed Cache) e elementos dinâmicos (como popups e cabeçalhos do Elementor) graças à delegação global de eventos no `document`.
- Exibição de imagem destacada (miniatura), badge do tipo de conteúdo e resumo (excerpt) configuráveis.
- Destaque automático (`<mark>`) do termo pesquisado no título dos resultados.
- Suporte nativo ao WooCommerce (exibe preço formatado quando o tipo `product` está incluído).
- Link automático "Ver todos os X resultados" quando há mais itens do que o limite configurado.
- Botão rápido para limpar a busca e indicador de carregamento (spinner).

== Instalação ==
1. No painel do WordPress, acesse Plugins > Adicionar novo > Enviar plugin.
2. Selecione o arquivo `gt-ajax-search.zip` e clique em "Instalar agora".
3. Clique em "Ativar plugin".

== Como Usar (Shortcode) ==
Insira o shortcode abaixo em qualquer página, post, widget, popup ou cabeçalho do Elementor:

[gt_ajax_search]

Atributo opcional:
- placeholder: sobrescreve o texto de exemplo configurado no painel.

Exemplo:
[gt_ajax_search placeholder="Buscar artigos ou produtos..."]

== Configurações no Painel ==
Acesse o menu Configurações > GT - Busca AJAX no painel administrativo do WordPress para personalizar:

1. Tipos de Conteúdo Pesquisáveis: selecione quais post types públicos (posts, páginas, produtos, CPTs) aparecerão na busca (exceto anexos/`attachment`).
2. Texto de Exemplo (Placeholder): texto exibido dentro da barra antes da digitação.
3. Máximo de Resultados: limite de itens exibidos na lista instantânea (de 1 a 20).
4. Mínimo de Caracteres: quantidade mínima de letras digitadas antes de disparar a consulta AJAX (padrão: 3).
5. Cor de Destaque: seletor de cor (`wp-color-picker`) aplicado à borda em foco, spinner, preço do produto e link de rodapé.
6. Exibição nos Resultados: ative ou desative a miniatura (imagem destacada) e o resumo do conteúdo.

== Cache e Compatibilidade ==
- O plugin registra CSS e JS inline de forma leve, carregando os ativos apenas nas páginas onde o shortcode `[gt_ajax_search]` é utilizado.
- Em sites com LiteSpeed Cache ou Elementor, recomenda-se purgar o cache após ativar, atualizar ou alterar a cor de destaque e o mínimo de caracteres nas configurações.

== Histórico de Versões ==
= 1.0.1 =
- Implementada delegação global de eventos no `document` para total compatibilidade com cache de página (LiteSpeed) e popups/templates dinâmicos do Elementor.
- Adicionado controle de concorrência com `AbortController` e debounce de 300ms.
- Ajustado destaque visual do termo no título, spinner, botão de limpar e link "Ver todos os resultados".

= 1.0.0 =
- Lançamento inicial com shortcode `[gt_ajax_search]`, filtros de post types, miniaturas, suporte a WooCommerce e painel de personalização.

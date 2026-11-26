dynamikasolucoesweb/laravel-menu
=========================
![php version](https://img.shields.io/packagist/php-v/dynamikasolucoesweb/laravel-menu)
![pkg version](https://img.shields.io/packagist/v/dynamikasolucoesweb/laravel-menu)
![license](https://img.shields.io/packagist/l/dynamikasolucoesweb/laravel-menu)

Dois menus Blade para Laravel, alimentados pelo mesmo array de itens:

- `<x-adaptive-menu>`: mega menu para desktop. Divide submenus grandes em colunas automaticamente.
- `<x-responsive-menu>`: menu para mobile, com navegação por níveis (DLMenu, sem jQuery).

Este pacote substitui `dynamikasolucoesweb/laravel-adaptive-menu` e `dynamikasolucoesweb/laravel-responsive-menu`.

Instalação
------------
```SHELL
$ composer require dynamikasolucoesweb/laravel-menu
```

Se você usava os pacotes antigos, remova-os antes: `composer remove dynamikasolucoesweb/laravel-adaptive-menu dynamikasolucoesweb/laravel-responsive-menu`. As tags (`<x-adaptive-menu>`, `<x-responsive-menu>`) e as diretivas continuam as mesmas, então as views não mudam.

Uso
------------
No `<head>` do layout:

```html
@menuAssets            {{-- ou @adaptiveMenuAssets / @responsiveMenuAssets, se usar só um --}}
```

No `<body>`:

```html
<x-adaptive-menu :items="$menuTree" :max-items="5" id="menu-principal" label="Menu principal" />
<x-responsive-menu :items="$menuTree" button-label="menu" />
```

Estrutura dos itens
------------
```PHP
$menuTree = [
    [
        'label'  => 'Institucional',
        'url'    => '/quem-somos',
        'target' => '_self',                 // _self, _blank, _parent ou _top
        'items'  => [
            ['label' => 'Nossa História', 'url' => '/historia'],
            ['label' => 'Equipe', 'url' => '/equipe', 'target' => '_blank'],
        ],
    ],
    [
        'label'   => 'Serviços',
        'url'     => '#',
        'content' => '<p>HTML livre exibido no submenu</p>',
        'items'   => [/* ... */],
    ],
];
```

Regras de segurança e normalização:

- **Rótulos são escapados** em todos os níveis. Para permitir HTML no rótulo, passe `'encode' => false` no item (use só com conteúdo confiável).
- **`content` é HTML confiável** e é impresso sem escape. Não passe texto vindo de usuário.
- **URLs são validadas.** Aceita caminhos relativos, `#`, `http`, `https`, `mailto` e `tel` (configurável em `menu.allowed_schemes`). `javascript:`, `data:` e similares viram link sem destino.
- Itens sem destino (`url` vazio, `#` ou inválida) são renderizados como `<a href="#" data-menu-void>`; o script impede a rolagem da página.
- Itens com `label` vazio são descartados.
- `target="_blank"` recebe `rel="noopener noreferrer"`.

Cores do menu mobile
------------
O menu responsivo usa as variáveis de cor do site, com valor padrão caso não existam:

| Variável | Uso | Padrão |
|---|---|---|
| `--menu-mobile-bg` | fundo do botão e das listas | `var(--primary-color, #005a46)` |
| `--menu-mobile-text` | texto, setas e foco | `var(--primary-contrast, #fff)` |

Defina `--primary-color` e `--primary-contrast` no `:root` do site e o menu acompanha. Para mudar só o menu, defina `--menu-mobile-bg` e `--menu-mobile-text`. Os tons de hover e do botão "voltar" são derivados dessas duas cores.

Acessibilidade
------------
- Os submenus do mega menu abrem também com o foco do teclado (`:focus-within`).
- O botão do menu mobile tem `aria-expanded` e `aria-controls`; `Esc` fecha o menu e devolve o foco ao botão.
- O menu mobile fechado fica `visibility: hidden`, então seus links não entram na ordem de tabulação.
- Os dois menus são `<nav>` com `aria-label` configurável pela propriedade `label`.

Assets
------------
Por padrão os assets são servidos pelo pacote com `?v=` (data do arquivo) para invalidar o cache do navegador. Para servir direto de `public/` (mais rápido), publique:

```SHELL
$ php artisan vendor:publish --tag=menu-assets --force
```

Tags disponíveis: `menu-assets`, `adaptive-menu-assets`, `responsive-menu-assets`, `menu-views`, `menu-config`. Ao publicar, a cópia em `public/vendor/dynamikasolucoesweb/laravel-menu/{adaptive,responsive}` passa a ser usada. **Republique depois de cada atualização do pacote**; uma boa forma é incluir a tag em `post-update-cmd` no `composer.json`.

Quem vem dos pacotes antigos pode apagar `public/vendor/dynamikasolucoesweb/adaptive-menu` e `responsive-menu`: o pacote não usa mais essas pastas.

Cache
------------
O HTML renderizado é guardado por 24 h (`menu.cache_ttl`). A chave depende dos itens, das opções do componente e da versão do pacote, então alterar o menu ou atualizar o pacote gera uma chave nova. Com `APP_DEBUG=true` o cache fica desligado; `MENU_CACHE=true|false` força o comportamento.

Testes
------------
```SHELL
$ composer install && composer test
```

Authors
------------
Giordani da Silveira dos Santos - giordani@dynamika.com.br

--------------------------------------------------------------------------------------------------------------
[![dynamika soluções web](https://avatars.githubusercontent.com/dynamikaweb?size=12)](https://dynamika.com.br)
This project is under [BSD-3-Clause](https://opensource.org/licenses/BSD-3-Clause) license.

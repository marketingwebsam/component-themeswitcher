# Component Theme Switcher

Componente reutilizável de alternância entre tema claro e escuro para projetos WordPress. A implementação foi extraída do controle usado no cabeçalho do tema [Studio Alma do Lar](https://github.com/marketingwebsam/studioalmadolar), mantendo o controle visual, a persistência, a preferência do sistema e a sincronização entre instâncias.

> O componente altera `html[data-theme]`, atualiza `color-scheme` e fornece o switcher. O projeto consumidor continua responsável por definir como seus próprios elementos mudam de cor em cada tema.

## Conteúdo

| Arquivo | Responsabilidade |
|---|---|
| `component-themeswitcher.php` | API pública, bootstrap anti-flash, enqueue de assets, configuração e renderização. |
| `templates/themeswitcher.php` | Markup acessível e ícones SVG inline do controle. |
| `assets/themeswitcher.js` | Alternância, persistência, preferência do sistema, sincronização entre abas e evento público. |
| `assets/themeswitcher.css` | Trilho, thumb, ícones, estados escuros, foco e comportamento responsivo. |
| `tests/smoke.php` | Teste PHP isolado com stubs mínimos do WordPress. |
| `tests/smoke.sh` | Validações de sintaxe e dependências específicas do tema. |

## Instalação como plugin

Copie o diretório para `wp-content/plugins/component-themeswitcher/`, ative-o ou carregue o arquivo pelo bootstrap do projeto e registre o componente:

```php
require_once WP_CONTENT_DIR . '/plugins/component-themeswitcher/component-themeswitcher.php';

component_theme_switcher_register();
```

A configuração padrão enfileira os assets e registra o bootstrap anti-flash, mas não renderiza automaticamente (`auto_render` é `false`). Para renderizar no `wp_footer`, habilite explicitamente:

```php
component_theme_switcher_register(
    array(
        'auto_render' => true,
    )
);
```

## Instalação dentro de um tema

Se o componente for copiado para `components/themeswitcher/` dentro do tema, informe a URL pública dessa pasta:

```php
require_once get_template_directory() . '/components/themeswitcher/component-themeswitcher.php';

component_theme_switcher_register(
    array(
        'base_url' => get_template_directory_uri() . '/components/themeswitcher',
    )
);
```

Para colocá-lo no cabeçalho, substitua o template original pelo renderizador manual:

```php
<?php component_theme_switcher_render(); ?>
```

O registro deve ocorrer no bootstrap do tema para que o CSS, o JavaScript e o script anti-flash sejam carregados. Em caso de múltiplos controles, o componente pode ser renderizado mais de uma vez; todos os botões são atualizados em conjunto.

## Configuração

A função `component_theme_switcher_register()` aceita as opções abaixo:

| Opção | Padrão | Finalidade |
|---|---|---|
| `base_url` | URL do plugin | Diretório público que contém `assets/`. |
| `auto_render` | `false` | Renderiza uma instância no `wp_footer` quando `true`. |
| `instance_id` | `component-theme-switcher` | ID do botão; use um valor diferente para múltiplas instâncias. |
| `storage_key` | `component-theme-switcher-theme` | Chave compartilhada de `localStorage` e do cookie. |
| `cookie_days` | `365` | Validade do cookie de fallback em dias. |
| `messages` | Português | Labels de ativação do tema claro e escuro. |

Para manter compatibilidade com um projeto que já usa uma chave de preferência, configure a mesma chave no registro:

```php
component_theme_switcher_register(
    array(
        'storage_key' => 'studioalmadolar-theme',
        'messages'    => array(
            'activateLight' => 'Ativar tema claro',
            'activateDark'  => 'Ativar tema escuro',
        ),
    )
);
```

## Persistência e comportamento

Ao iniciar, o bootstrap consulta `localStorage`, depois o cookie e, quando não há preferência salva, usa `prefers-color-scheme: dark`. Essa decisão é aplicada no `wp_head` antes da primeira pintura para evitar flash de tema incorreto. Após uma interação, a escolha é gravada em `localStorage` e em cookie `SameSite=Lax`; se um mecanismo estiver indisponível, o outro permanece como fallback.

O JavaScript atualiza `aria-pressed`, `aria-label` e `title` de todos os controles. Também escuta mudanças de `localStorage` entre abas, acompanha mudanças futuras da preferência do sistema enquanto não houver uma escolha persistida e dispara o evento `component-theme-switcher:change`:

```js
document.addEventListener('component-theme-switcher:change', function (event) {
    console.log('Tema ativo:', event.detail.theme);
});
```

Os valores possíveis são somente `light` e `dark`. O controle não injeta estilos nos demais componentes; ele apenas mantém o atributo `data-theme` no elemento `html` e o `color-scheme` sincronizado.

## Tokens visuais

O CSS usa variáveis próprias para não depender dos tokens do tema original:

```css
:root {
    --component-theme-switcher-ink-soft: #666;
    --component-theme-switcher-track: #e3e5ea;
    --component-theme-switcher-line: #d5d7dc;
    --component-theme-switcher-surface: #fff;
    --component-theme-switcher-sun: #695b4e;
    --component-theme-switcher-moon: #526078;
    --component-theme-switcher-focus: #8b5e3c;
}

html[data-theme='dark'] {
    --component-theme-switcher-track: #1c1c1e;
    --component-theme-switcher-line: rgba(255, 255, 255, 0.14);
    --component-theme-switcher-surface: #202020;
    --component-theme-switcher-sun: #9b938d;
    --component-theme-switcher-moon: #6f9dff;
}
```

O switcher preserva as dimensões originais: botão externo de `88px × 44px`, trilho padrão de `75px × 36px`, thumb de `28px`, deslocamento escuro de `39px` e trilho móvel de `84px` com deslocamento de `48px`. O foco é visível e a transição do thumb é desativada quando `prefers-reduced-motion: reduce` estiver ativo.

## Testes

Execute a validação a partir da raiz:

```bash
bash tests/smoke.sh
php tests/smoke.php
```

Os testes verificam sintaxe PHP/JavaScript, presença dos hooks e configurações, markup acessível, persistência, nomes de evento e ausência de referências ao namespace do tema de origem.

## Mapa da extração

| Origem | Componente novo |
|---|---|
| `template-parts/components/header/theme-toggle.php` | `templates/themeswitcher.php`, com SVG inline para remover a dependência de `studioalmadolar_render_icon()`. |
| `assets/js/modules/theme-toggle.js` | `assets/themeswitcher.js`, com `componentThemeSwitcherConfig` e evento público independente. |
| Blocos `.theme-toggle` de `assets/css/modules/header.css` | `assets/themeswitcher.css`, com tokens `--component-theme-switcher-*`. |
| `inc/header.php::studioalmadolar_theme_bootstrap()` | `component_theme_switcher_bootstrap()`, usando a chave configurável. |

O repositório de origem não foi alterado, para que o site atual continue operando enquanto a integração do novo componente é feita no ciclo de deploy do projeto consumidor.

<?php
/**
 * Plugin Name: Component Theme Switcher
 * Description: Controle reutilizável de tema claro e escuro para WordPress.
 * Version: 1.0.0
 *
 * Componente independente de tema, com persistência em localStorage e cookie,
 * sincronização entre instâncias e respeito à preferência do sistema.
 *
 * @package ComponentThemeSwitcher
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'COMPONENT_THEME_SWITCHER_VERSION' ) ) {
    define( 'COMPONENT_THEME_SWITCHER_VERSION', '1.0.0' );
}

if ( ! defined( 'COMPONENT_THEME_SWITCHER_DIR' ) ) {
    define( 'COMPONENT_THEME_SWITCHER_DIR', __DIR__ );
}

if ( ! defined( 'COMPONENT_THEME_SWITCHER_URL' ) ) {
    define( 'COMPONENT_THEME_SWITCHER_URL', trailingslashit( plugin_dir_url( __FILE__ ) ) );
}

/**
 * Configuração corrente do componente.
 *
 * @var array<string, mixed>
 */
$GLOBALS['component_theme_switcher_config'] = isset( $GLOBALS['component_theme_switcher_config'] ) && is_array( $GLOBALS['component_theme_switcher_config'] )
    ? $GLOBALS['component_theme_switcher_config']
    : array();

/**
 * Retorna a URL pública de um asset do componente.
 *
 * @param string $relative_path Caminho relativo ao diretório público.
 * @return string
 */
function component_theme_switcher_asset_url( $relative_path ) {
    $base_url = ! empty( $GLOBALS['component_theme_switcher_config']['base_url'] )
        ? $GLOBALS['component_theme_switcher_config']['base_url']
        : COMPONENT_THEME_SWITCHER_URL;

    return trailingslashit( $base_url ) . ltrim( $relative_path, '/' );
}

/**
 * Retorna a versão do asset usando filemtime quando possível.
 *
 * @param string $relative_path Caminho relativo à raiz do componente.
 * @return string
 */
function component_theme_switcher_asset_version( $relative_path ) {
    $absolute_path = COMPONENT_THEME_SWITCHER_DIR . '/' . ltrim( $relative_path, '/' );
    $mtime         = @filemtime( $absolute_path );

    return $mtime ? (string) $mtime : COMPONENT_THEME_SWITCHER_VERSION;
}

/**
 * Registra o Theme Switcher e seus hooks.
 *
 * @param array<string, mixed> $args Configuração do componente.
 * @return void
 */
function component_theme_switcher_register( $args = array() ) {
    $defaults = array(
        'base_url'     => COMPONENT_THEME_SWITCHER_URL,
        'auto_render'  => false,
        'instance_id'  => 'component-theme-switcher',
        'storage_key'  => 'component-theme-switcher-theme',
        'cookie_days'  => 365,
        'messages'     => array(
            'activateLight' => __( 'Ativar tema claro', 'component-themeswitcher' ),
            'activateDark'  => __( 'Ativar tema escuro', 'component-themeswitcher' ),
        ),
    );

    $config = wp_parse_args( $args, wp_parse_args( $GLOBALS['component_theme_switcher_config'], $defaults ) );
    $current_messages = isset( $GLOBALS['component_theme_switcher_config']['messages'] ) && is_array( $GLOBALS['component_theme_switcher_config']['messages'] )
        ? $GLOBALS['component_theme_switcher_config']['messages']
        : $defaults['messages'];
    $config['messages'] = wp_parse_args(
        isset( $args['messages'] ) && is_array( $args['messages'] ) ? $args['messages'] : array(),
        $current_messages
    );
    $config['instance_id'] = sanitize_key( $config['instance_id'] );
    $config['instance_id'] = $config['instance_id'] ? $config['instance_id'] : 'component-theme-switcher';
    $config['storage_key'] = sanitize_key( $config['storage_key'] );
    $config['storage_key'] = $config['storage_key'] ? $config['storage_key'] : 'component-theme-switcher-theme';

    $GLOBALS['component_theme_switcher_config'] = $config;

    if ( ! has_action( 'wp_head', 'component_theme_switcher_bootstrap' ) ) {
        add_action( 'wp_head', 'component_theme_switcher_bootstrap', 0 );
    }

    if ( ! has_action( 'wp_enqueue_scripts', 'component_theme_switcher_enqueue_assets' ) ) {
        add_action( 'wp_enqueue_scripts', 'component_theme_switcher_enqueue_assets', 5 );
    }

    if ( ! empty( $config['auto_render'] ) && ! has_action( 'wp_footer', 'component_theme_switcher_render' ) ) {
        add_action( 'wp_footer', 'component_theme_switcher_render', 20 );
    }
}

/**
 * Aplica a preferência persistida antes da primeira pintura para evitar flash.
 *
 * @return void
 */
function component_theme_switcher_bootstrap() {
    if ( is_admin() ) {
        return;
    }

    $config     = $GLOBALS['component_theme_switcher_config'];
    $storage_key = wp_json_encode( (string) $config['storage_key'] );
    $script     = "(function(){var k={$storage_key},s='';try{s=localStorage.getItem(k)||'';}catch(e){}if(s!=='dark'&&s!=='light'){try{var p=encodeURIComponent(k)+'=',c=document.cookie?document.cookie.split('; '):[];for(var i=0;i<c.length;i++){if(c[i].indexOf(p)===0){s=decodeURIComponent(c[i].slice(p.length));break;}}}catch(e){}}var m=window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches,t=s==='dark'||s==='light'?s:(m?'dark':'light');document.documentElement.setAttribute('data-theme',t);document.documentElement.style.colorScheme=t;})();";

    wp_print_inline_script_tag( $script );
}

/**
 * Carrega CSS, JavaScript e mensagens no front-end.
 *
 * @return void
 */
function component_theme_switcher_enqueue_assets() {
    if ( is_admin() ) {
        return;
    }

    $config = $GLOBALS['component_theme_switcher_config'];

    wp_enqueue_style(
        'component-themeswitcher',
        component_theme_switcher_asset_url( 'assets/themeswitcher.css' ),
        array(),
        component_theme_switcher_asset_version( '/assets/themeswitcher.css' )
    );

    wp_enqueue_script(
        'component-themeswitcher',
        component_theme_switcher_asset_url( 'assets/themeswitcher.js' ),
        array(),
        component_theme_switcher_asset_version( '/assets/themeswitcher.js' ),
        true
    );

    wp_localize_script(
        'component-themeswitcher',
        'componentThemeSwitcherConfig',
        array(
            'messages'   => $config['messages'],
            'storageKey' => (string) $config['storage_key'],
            'cookieDays' => absint( $config['cookie_days'] ),
        )
    );
}

/**
 * Renderiza uma instância do controle.
 *
 * @param array<string, mixed> $args Sobrescreve a configuração registrada.
 * @return void
 */
function component_theme_switcher_render( $args = array() ) {
    if ( is_admin() ) {
        return;
    }

    $config = wp_parse_args( $args, $GLOBALS['component_theme_switcher_config'] );
    $config['messages'] = isset( $config['messages'] ) && is_array( $config['messages'] )
        ? $config['messages']
        : array();
    $config['instance_id'] = sanitize_key( $config['instance_id'] );
    $config['instance_id'] = $config['instance_id'] ? $config['instance_id'] : 'component-theme-switcher';

    $template = COMPONENT_THEME_SWITCHER_DIR . '/templates/themeswitcher.php';

    if ( ! is_readable( $template ) ) {
        return;
    }

    include $template;
}

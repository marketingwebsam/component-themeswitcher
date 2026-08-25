<?php
/**
 * Smoke test do Theme Switcher sem uma instalação completa do WordPress.
 *
 * @package ComponentThemeSwitcher
 */

declare( strict_types=1 );

define( 'ABSPATH', __DIR__ );

function trailingslashit( string $value ): string {
    return rtrim( $value, '/' ) . '/';
}

function plugin_dir_url( string $file ): string {
    return 'https://example.test/wp-content/plugins/component-themeswitcher/';
}

function wp_parse_args( $args, array $defaults = array() ): array {
    return array_merge( $defaults, is_array( $args ) ? $args : array() );
}

function sanitize_key( string $value ): string {
    return strtolower( preg_replace( '/[^a-z0-9_-]/', '', $value ) );
}

function absint( $value ): int {
    return abs( (int) $value );
}

function __( string $text, string $domain ): string {
    return $text;
}

function esc_attr( string $value ): string {
    return htmlspecialchars( $value, ENT_QUOTES, 'UTF-8' );
}

function esc_html( string $value ): string {
    return htmlspecialchars( $value, ENT_QUOTES, 'UTF-8' );
}

function wp_json_encode( $value ): string {
    return (string) json_encode( $value );
}

function wp_print_inline_script_tag( string $script ): void {
    echo '<script>' . $script . '</script>';
}

function has_action( string $hook, string $callback ): bool {
    return false;
}

function add_action( string $hook, string $callback, int $priority = 10 ): void {
}

function is_admin(): bool {
    return false;
}

function wp_enqueue_style( string $handle, string $src, array $deps, string $version ): void {
}

function wp_enqueue_script( string $handle, string $src, array $deps, string $version, bool $in_footer ): void {
}

function wp_localize_script( string $handle, string $object_name, array $data ): void {
}

require dirname( __DIR__ ) . '/component-themeswitcher.php';

component_theme_switcher_register(
    array(
        'base_url'    => 'https://example.test/component-themeswitcher',
        'instance_id' => 'header-theme',
        'storage_key' => 'studio-test-theme',
        'auto_render' => false,
    )
);

if ( 'https://example.test/component-themeswitcher/assets/themeswitcher.js' !== component_theme_switcher_asset_url( 'assets/themeswitcher.js' ) ) {
    throw new RuntimeException( 'A URL pública do asset não respeita base_url.' );
}

ob_start();
component_theme_switcher_bootstrap();
$bootstrap = (string) ob_get_clean();
if ( false === strpos( $bootstrap, 'studio-test-theme' ) || false === strpos( $bootstrap, "data-theme" ) ) {
    throw new RuntimeException( 'O bootstrap anti-flash não contém a configuração esperada.' );
}

ob_start();
component_theme_switcher_render();
$markup = (string) ob_get_clean();

foreach ( array(
    'id="header-theme"',
    'data-theme-toggle',
    'aria-pressed="false"',
    'component-theme-switcher__track',
    'component-theme-switcher__thumb',
) as $expected ) {
    if ( false === strpos( $markup, $expected ) ) {
        throw new RuntimeException( 'O markup não contém: ' . $expected );
    }
}

echo "Smoke test PHP do Theme Switcher passou.\n";

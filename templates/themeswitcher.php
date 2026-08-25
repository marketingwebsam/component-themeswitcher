<?php
/**
 * Template do controle de tema claro/escuro.
 *
 * @package ComponentThemeSwitcher
 */

defined( 'ABSPATH' ) || exit;

$instance_id = isset( $config['instance_id'] ) ? (string) $config['instance_id'] : 'component-theme-switcher';
$messages    = isset( $config['messages'] ) && is_array( $config['messages'] ) ? $config['messages'] : array();
$dark_label  = isset( $messages['activateDark'] ) ? (string) $messages['activateDark'] : __( 'Ativar tema escuro', 'component-themeswitcher' );
?>
<button
    type="button"
    id="<?php echo esc_attr( $instance_id ); ?>"
    class="component-theme-switcher"
    data-theme-toggle
    aria-label="<?php echo esc_attr( $dark_label ); ?>"
    aria-pressed="false"
    title="<?php echo esc_attr( $dark_label ); ?>"
>
    <span class="component-theme-switcher__track" aria-hidden="true">
        <span class="component-theme-switcher__icon component-theme-switcher__icon--sun">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="4"></circle>
                <path d="M12 2v2"></path>
                <path d="M12 20v2"></path>
                <path d="m4.93 4.93 1.42 1.42"></path>
                <path d="m17.66 17.66 1.41 1.41"></path>
                <path d="M2 12h2"></path>
                <path d="M20 12h2"></path>
                <path d="m6.34 17.66-1.41 1.41"></path>
                <path d="m19.07 4.93-1.41 1.42"></path>
            </svg>
        </span>
        <span class="component-theme-switcher__icon component-theme-switcher__icon--moon">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path>
            </svg>
        </span>
        <span class="component-theme-switcher__thumb"></span>
    </span>
</button>

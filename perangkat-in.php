<?php
/**
 * Plugin Name:       Perangkat.in
 * Plugin URI:        https://perangkat.in
 * Description:       Fondasi teknis perangkat pembelajaran guru: konteks akademik, CP/TP/ATP, Promes, Modul Ajar, dan dokumen snapshot.
 * Version:           0.1.0
 * Requires at least: 6.9
 * Requires PHP:      8.0
 * Author:            DSign.web.id
 * License:           GPL-2.0-or-later
 * Text Domain:       perangkat-in
 * Domain Path:       /languages
 *
 * @package PerangkatIn
 */

defined( 'ABSPATH' ) || exit;

define( 'PERANGKAT_IN_VERSION', '0.1.0' );
define( 'PERANGKAT_IN_DB_VERSION', '1.0.0' );
define( 'PERANGKAT_IN_FILE', __FILE__ );
define( 'PERANGKAT_IN_PATH', plugin_dir_path( __FILE__ ) );
define( 'PERANGKAT_IN_URL', plugin_dir_url( __FILE__ ) );
define( 'PERANGKAT_IN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Autoloader PSR-4 sederhana untuk namespace PerangkatIn\.
 * Tidak memerlukan Composer runtime (shared hosting friendly).
 */
spl_autoload_register(
    static function ( string $class ): void {
        $prefix = 'PerangkatIn\\';
        if ( strncmp( $prefix, $class, strlen( $prefix ) ) !== 0 ) {
            return;
        }
        $relative = substr( $class, strlen( $prefix ) );
        $file     = PERANGKAT_IN_PATH . 'includes/' . str_replace( '\\', '/', $relative ) . '.php';
        if ( is_readable( $file ) ) {
            require_once $file;
        }
    }
);

register_activation_hook( __FILE__, [ \PerangkatIn\Core\Activator::class, 'activate' ] );
register_deactivation_hook( __FILE__, [ \PerangkatIn\Core\Deactivator::class, 'deactivate' ] );

add_action(
    'plugins_loaded',
    static function (): void {
        \PerangkatIn\Core\Plugin::instance()->boot();
    }
);
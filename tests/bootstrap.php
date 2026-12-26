<?php
/**
 * Bootstrap PHPUnit untuk Perangkat.in.
 *
 * @package PerangkatIn
 */

declare( strict_types=1 );

// Cari wp-tests-config.php di environment.
$config = getenv( 'WP_TESTS_CONFIG_FILE' ) ?: __DIR__ . '/../wp-tests-config.php';
if ( ! file_exists( $config ) ) {
    fwrite( STDERR, "wp-tests-config.php tidak ditemukan. Set WP_TESTS_CONFIG_FILE.\n" );
    exit( 1 );
}

require_once $config;
require_once getenv( 'WP_TESTS_DIR' ) . '/includes/functions.php';

tests_add_filter( 'muplugins_loaded', static function (): void {
    require_once dirname( __DIR__ ) . '/perangkat-in.php';
} );

require getenv( 'WP_TESTS_DIR' ) . '/includes/bootstrap.php';
<?php
/**
 * Handler POST untuk retry migration & reset safe mode (REV-M1-H2).
 *
 * @package PerangkatIn
 */

namespace PerangkatIn\Admin;

use PerangkatIn\Core\SafeMode;
use PerangkatIn\Database\MigrationLock;
use PerangkatIn\Database\MigrationRepository;
use PerangkatIn\Database\MigrationRunner;
use PerangkatIn\Database\Migrations\Registry;

defined( 'ABSPATH' ) || exit;

final class SafeModeActions {

    public const ACTION_RETRY = 'perangkat_in_retry_migration';
    public const ACTION_RESET = 'perangkat_in_reset_safe_mode';

    public static function register(): void {
        add_action( 'admin_post_' . self::ACTION_RETRY, [ self::class, 'handleRetry' ] );
        add_action( 'admin_post_' . self::ACTION_RESET, [ self::class, 'handleReset' ] );
    }

    public static function handleRetry(): void {
        self::guard( self::ACTION_RETRY );

        $runner = new MigrationRunner(
            new MigrationRepository( $GLOBALS['wpdb'] ),
            Registry::all(),
            new MigrationLock()
        );
        $result = $runner->run();
        if ( $result['ok'] ) {
            SafeMode::deactivate();
        }
        wp_safe_redirect( add_query_arg( 'perangkat_in_msg', $result['ok'] ? 'retry_ok' : 'retry_failed', wp_get_referer() ?: admin_url() ) );
        exit;
    }

    public static function handleReset(): void {
        self::guard( self::ACTION_RESET );
        SafeMode::deactivate();
        wp_safe_redirect( add_query_arg( 'perangkat_in_msg', 'reset_ok', wp_get_referer() ?: admin_url() ) );
        exit;
    }

    private static function guard( string $action ): void {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( esc_html__( 'Anda tidak memiliki izin.', 'perangkat-in' ), 403 );
        }
        check_admin_referer( $action );
        if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
            wp_die( esc_html__( 'Metode tidak diizinkan.', 'perangkat-in' ), 405 );
        }
    }
}
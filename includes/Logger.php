<?php
/**
 * Logger ringkas dengan redaksi data sensitif (REV-M1-M3).
 *
 * @package PerangkatIn
 */

namespace PerangkatIn\Support;

defined( 'ABSPATH' ) || exit;

final class Logger {

    public static function info( string $message ): void {
        self::write( 'INFO', $message );
    }

    public static function warning( string $message ): void {
        self::write( 'WARNING', $message );
    }

    public static function error( string $message ): void {
        self::write( 'ERROR', $message );
    }

    private static function write( string $level, string $message ): void {
        $safe = Redactor::redact( $message );
        if ( defined( 'WP_DEBUG' ) && WP_DEBUG && current_user_can( 'manage_options' ) ) {
            // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
            error_log( sprintf( '[Perangkat.in][%s] %s', $level, $safe ) );
        }
        // Simpan ringkasan terakhir (opsi) untuk diagnosis; selalu teredaksi.
        $log = get_option( 'perangkat_in_last_migration_log', [] );
        if ( ! is_array( $log ) ) {
            $log = [];
        }
        $log['last'] = [
            'level'   => $level,
            'message' => substr( $safe, 0, 500 ),
            'at'      => gmdate( 'c' ),
        ];
        update_option( 'perangkat_in_last_migration_log', $log, false );
    }
}
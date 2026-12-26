<?php
/**
 * Redaksi data sensitif untuk error_summary/log (REV-M1-M3).
 *
 * @package PerangkatIn
 */

namespace PerangkatIn\Support;

defined( 'ABSPATH' ) || exit;

final class Redactor {

    public static function redact( string $message ): string {
        // Path absolut.
        $message = preg_replace( '#(/[A-Za-z0-9_\-\.]+){3,}#', '[PATH]', $message ) ?? $message;
        $message = preg_replace( '#[A-Za-z]:\\\\[^\s]+#', '[PATH]', $message ) ?? $message;

        // Konstanta kredensial.
        $secrets = [ 'DB_PASSWORD', 'DB_USER', 'AUTH_KEY', 'SECURE_AUTH_KEY', 'NONCE_KEY', 'LOGGED_IN_KEY', 'AUTH_SALT', 'NONCE_SALT' ];
        foreach ( $secrets as $const ) {
            if ( defined( $const ) ) {
                $val = (string) constant( $const );
                if ( '' !== $val ) {
                    $message = str_replace( $val, '[REDACTED]', $message );
                }
            }
        }

        // Query SQL mentah (SELECT/INSERT/UPDATE/DELETE ...).
        $message = preg_replace( '/\b(SELECT|INSERT|UPDATE|DELETE|DROP|ALTER)\b[^;]*/i', '[SQL redacted]', $message ) ?? $message;

        // Nonce/token generik.
        $message = preg_replace( '/\b[a-f0-9]{32,}\b/i', '[TOKEN]', $message ) ?? $message;

        return $message;
    }
}
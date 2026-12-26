<?php
/**
 * Safe mode manager (R-2): fitur operasional nonaktif + admin notice, bukan fatal error.
 *
 * @package PerangkatIn
 */

namespace PerangkatIn\Core;

defined( 'ABSPATH' ) || exit;

final class SafeMode {

    public const OPTION = 'perangkat_in_safe_mode';

    public static function activate( string $reason, ?string $failed_key = null ): void {
        $payload = [
            'active'     => true,
            'reason'     => $reason,
            'failed_key' => $failed_key,
            'since'      => gmdate( 'c' ),
        ];
        update_option( self::OPTION, $payload, false );
    }

    public static function deactivate(): void {
        delete_option( self::OPTION );
    }

    public static function isActive(): bool {
        $opt = get_option( self::OPTION, false );
        if ( is_array( $opt ) && ! empty( $opt['active'] ) ) {
            return true;
        }
        // Fallback: cek status failed di tabel migration jika opsi hilang manual.
        global $wpdb;
        $table = $wpdb->prefix . 'perangkat_schema_migrations';
        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $exists = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) );
        if ( $exists === $table ) {
            // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
            $failed = $wpdb->get_var( "SELECT COUNT(*) FROM `{$table}` WHERE status = 'failed'" );
            return (int) $failed > 0;
        }
        return false;
    }

    public static function filter_operational( $enabled ) {
        return self::isActive() ? false : $enabled;
    }

    public static function reason(): string {
        $opt = get_option( self::OPTION, [] );
        return is_array( $opt ) && isset( $opt['reason'] ) ? (string) $opt['reason'] : '';
    }
}
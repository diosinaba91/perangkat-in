<?php
/**
 * Lock CAS berbasis opsi untuk MigrationRunner (REV-M1-H1).
 *
 * @package PerangkatIn
 */

namespace PerangkatIn\Database;

defined( 'ABSPATH' ) || exit;

final class MigrationLock {

    public const OPTION = 'perangkat_in_migration_lock';
    public const TTL    = 300; // 5 menit.

    public function acquire( string $owner ): bool {
        global $wpdb;
        $now     = time();
        $expires = $now + self::TTL;
        $payload = wp_json_encode( [
            'owner'       => $owner,
            'acquired_at' => $now,
            'expires_at'  => $expires,
            'pid'         => getmypid() ?: 0,
            'host'        => gethostname() ?: 'host',
        ] );

        // CAS: insert baru, atau update hanya jika lock stale (expires_at < now).
        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $wpdb->query(
            $wpdb->prepare(
                "INSERT INTO {$wpdb->options} (option_name, option_value, autoload)
                 VALUES (%s, %s, 'no')
                 ON DUPLICATE KEY UPDATE option_value = IF(
                     CAST(JSON_UNQUOTE(JSON_EXTRACT(option_value, '$.expires_at')) AS UNSIGNED) < %d,
                     VALUES(option_value),
                     option_value
                 )",
                self::OPTION,
                $payload,
                $now
            )
        );

        $current = json_decode( (string) get_option( self::OPTION, '' ), true );
        return is_array( $current ) && ( $current['owner'] ?? null ) === $owner;
    }

    public function release( string $owner ): void {
        $current = json_decode( (string) get_option( self::OPTION, '' ), true );
        if ( is_array( $current ) && ( $current['owner'] ?? null ) === $owner ) {
            delete_option( self::OPTION );
        }
    }

    public function isLocked(): bool {
        $current = json_decode( (string) get_option( self::OPTION, '' ), true );
        if ( ! is_array( $current ) ) {
            return false;
        }
        return (int) ( $current['expires_at'] ?? 0 ) > time();
    }
}
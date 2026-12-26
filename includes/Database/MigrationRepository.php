<?php
/**
 * Repository untuk tabel wp_perangkat_schema_migrations.
 *
 * @package PerangkatIn
 */

namespace PerangkatIn\Database;

defined( 'ABSPATH' ) || exit;

final class MigrationRepository {

    private string $table;

    public function __construct( private \wpdb $wpdb ) {
        $this->table = $this->wpdb->prefix . 'perangkat_schema_migrations';
    }

    public function table(): string {
        return $this->table;
    }

    public function ensureTableExists(): void {
        $charset = $this->wpdb->get_charset_collate();
        $sql     = "CREATE TABLE IF NOT EXISTS `{$this->table}` (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            migration_key VARCHAR(190) NOT NULL,
            schema_version VARCHAR(40) NOT NULL,
            checksum CHAR(64) NOT NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'pending',
            started_at DATETIME NULL,
            completed_at DATETIME NULL,
            error_summary TEXT NULL,
            PRIMARY KEY (id),
            UNIQUE KEY uq_migration_key (migration_key),
            KEY idx_migration_status (status)
        ) ENGINE=InnoDB {$charset};";
        // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
        $this->wpdb->query( $sql );
    }

    public function find( string $key ): ?array {
        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $row = $this->wpdb->get_row(
            $this->wpdb->prepare( "SELECT * FROM `{$this->table}` WHERE migration_key = %s", $key ),
            ARRAY_A
        );
        return is_array( $row ) ? $row : null;
    }

    public function markRunning( string $key, string $schemaVersion, string $checksum ): void {
        $now = gmdate( 'Y-m-d H:i:s' );
        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $this->wpdb->query(
            $this->wpdb->prepare(
                "INSERT INTO `{$this->table}` (migration_key, schema_version, checksum, status, started_at)
                 VALUES (%s, %s, %s, 'running', %s)
                 ON DUPLICATE KEY UPDATE schema_version = VALUES(schema_version), checksum = VALUES(checksum), status = 'running', started_at = VALUES(started_at), completed_at = NULL, error_summary = NULL",
                $key, $schemaVersion, $checksum, $now
            )
        );
    }

    public function markCompleted( string $key ): void {
        $now = gmdate( 'Y-m-d H:i:s' );
        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $this->wpdb->query(
            $this->wpdb->prepare(
                "UPDATE `{$this->table}` SET status = 'completed', completed_at = %s, error_summary = NULL WHERE migration_key = %s",
                $now, $key
            )
        );
    }

    public function markFailed( string $key, string $errorSummary ): void {
        $summary = substr( $errorSummary, 0, 1000 );
        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $this->wpdb->query(
            $this->wpdb->prepare(
                "UPDATE `{$this->table}` SET status = 'failed', error_summary = %s WHERE migration_key = %s",
                $summary, $key
            )
        );
    }

    public function allCompleted(): array {
        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $rows = $this->wpdb->get_results( "SELECT * FROM `{$this->table}` WHERE status = 'completed'", ARRAY_A );
        return is_array( $rows ) ? $rows : [];
    }

    public function status(): array {
        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $rows = $this->wpdb->get_results( "SELECT migration_key, schema_version, status, started_at, completed_at, error_summary FROM `{$this->table}` ORDER BY id ASC", ARRAY_A );
        return is_array( $rows ) ? $rows : [];
    }
}
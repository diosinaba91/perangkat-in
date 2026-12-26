<?php
/**
 * Migrasi 001: tabel migration itu sendiri.
 *
 * @package PerangkatIn
 */

namespace PerangkatIn\Database\Migrations;

defined( 'ABSPATH' ) || exit;

final class Migration001CreateMigrationsTable extends AbstractMigration {

    public function key(): string {
        return '001_create_migrations_table';
    }

    public function up(): void {
        global $wpdb;
        $table   = $wpdb->prefix . 'perangkat_schema_migrations';
        $charset = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE IF NOT EXISTS `{$table}` (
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
        $wpdb->query( $sql );
    }

    public function expectedSchema(): array {
        global $wpdb;
        $table = $wpdb->prefix . 'perangkat_schema_migrations';
        return [
            $table => [
                'columns' => [
                    'id', 'migration_key', 'schema_version', 'checksum',
                    'status', 'started_at', 'completed_at', 'error_summary',
                ],
                'indexes' => [ 'PRIMARY', 'uq_migration_key', 'idx_migration_status' ],
            ],
        ];
    }
}
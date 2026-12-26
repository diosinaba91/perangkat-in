<?php
/**
 * Schema drift detector — terpisah dari checksum (AUD-M1-M2).
 *
 * @package PerangkatIn
 */

namespace PerangkatIn\Database;

use PerangkatIn\Database\Migrations\MigrationInterface;

defined( 'ABSPATH' ) || exit;

final class SchemaDriftDetector {

    /** @param MigrationInterface[] $migrations */
    public function __construct(
        private MigrationRepository $repo,
        private array $migrations
    ) {}

    /**
     * @return array{ok:bool, mismatches:array}
     */
    public function check(): array {
        global $wpdb;
        $mismatches = [];

        $completed = [];
        foreach ( $this->repo->allCompleted() as $row ) {
            $completed[ $row['migration_key'] ] = $row;
        }

        foreach ( $this->migrations as $migration ) {
            $key = $migration->key();
            if ( ! isset( $completed[ $key ] ) ) {
                continue;
            }
            $expected = $migration->expectedSchema();
            if ( empty( $expected ) ) {
                continue;
            }
            foreach ( $expected as $table => $spec ) {
                if ( ! $this->tableExists( $table ) ) {
                    $mismatches[] = [ 'type' => 'missing_table', 'table' => $table, 'migration' => $key ];
                    continue;
                }
                if ( ! empty( $spec['columns'] ) ) {
                    $actual = $this->columns( $table );
                    foreach ( $spec['columns'] as $col ) {
                        if ( ! in_array( $col, $actual, true ) ) {
                            $mismatches[] = [ 'type' => 'missing_column', 'table' => $table, 'column' => $col, 'migration' => $key ];
                        }
                    }
                }
                if ( ! empty( $spec['indexes'] ) ) {
                    $actual = $this->indexes( $table );
                    foreach ( $spec['indexes'] as $idx ) {
                        if ( ! in_array( $idx, $actual, true ) ) {
                            $mismatches[] = [ 'type' => 'missing_index', 'table' => $table, 'index' => $idx, 'migration' => $key ];
                        }
                    }
                }
            }
        }

        return [ 'ok' => empty( $mismatches ), 'mismatches' => $mismatches ];
    }

    private function tableExists( string $table ): bool {
        global $wpdb;
        // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
        $found = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) );
        return $found === $table;
    }

    private function columns( string $table ): array {
        global $wpdb;
        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $rows = $wpdb->get_results( "SHOW COLUMNS FROM `{$table}`", ARRAY_A );
        return array_map( static fn( $r ) => $r['Field'], is_array( $rows ) ? $rows : [] );
    }

    private function indexes( string $table ): array {
        global $wpdb;
        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $rows = $wpdb->get_results( "SHOW INDEX FROM `{$table}`", ARRAY_A );
        $names = [];
        foreach ( is_array( $rows ) ? $rows : [] as $r ) {
            $names[] = $r['Key_name'];
        }
        return array_values( array_unique( $names ) );
    }
}
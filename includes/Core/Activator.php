<?php
/**
 * Activation hook: set versi, jalankan migration framework (R-2).
 *
 * @package PerangkatIn
 */

namespace PerangkatIn\Core;

use PerangkatIn\Database\MigrationLock;
use PerangkatIn\Database\MigrationRepository;
use PerangkatIn\Database\MigrationRunner;
use PerangkatIn\Database\Migrations\Registry;

defined( 'ABSPATH' ) || exit;

final class Activator {

    public static function activate(): void {
        update_option( 'perangkat_in_version', PERANGKAT_IN_VERSION );

        $runner = new MigrationRunner(
            new MigrationRepository( $GLOBALS['wpdb'] ),
            Registry::all(),
            new MigrationLock()
        );

        $result = $runner->run();

        if ( ! $result['ok'] ) {
            // Safe mode sudah diaktifkan oleh runner; jangan fatal.
            update_option( 'perangkat_in_last_migration_log', $result );
        } else {
            update_option( 'perangkat_in_db_version', PERANGKAT_IN_DB_VERSION );
            delete_option( 'perangkat_in_last_migration_log' );
        }
    }
}
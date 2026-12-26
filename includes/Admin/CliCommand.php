<?php
/**
 * WP-CLI commands untuk migration.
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

final class CliCommand {

    public static function register(): void {
        if ( ! class_exists( '\WP_CLI' ) ) {
            return;
        }
        \WP_CLI::add_command( 'perangkat-in migrate', [ self::class, 'migrate' ] );
        \WP_CLI::add_command( 'perangkat-in migrate:status', [ self::class, 'status' ] );
        \WP_CLI::add_command( 'perangkat-in drift:check', [ self::class, 'driftCheck' ] );
        \WP_CLI::add_command( 'perangkat-in safe-mode:reset', [ self::class, 'resetSafeMode' ] );
    }

    public static function migrate(): void {
        $runner = new MigrationRunner(
            new MigrationRepository( $GLOBALS['wpdb'] ),
            Registry::all(),
            new MigrationLock()
        );
        $result = $runner->run();
        \WP_CLI::line( wp_json_encode( $result, JSON_PRETTY_PRINT ) );
        if ( ! $result['ok'] ) {
            \WP_CLI::error( 'Migration tidak selesai: ' . ( $result['reason'] ?? 'unknown' ) );
        }
        \WP_CLI::success( 'Migration selesai.' );
    }

    public static function status(): void {
        $repo = new MigrationRepository( $GLOBALS['wpdb'] );
        $repo->ensureTableExists();
        \WP_CLI::line( wp_json_encode( $repo->status(), JSON_PRETTY_PRINT ) );
    }

    public static function driftCheck(): void {
        $detector = new \PerangkatIn\Database\SchemaDriftDetector(
            new MigrationRepository( $GLOBALS['wpdb'] ),
            Registry::all()
        );
        $drift = $detector->check();
        \WP_CLI::line( wp_json_encode( $drift, JSON_PRETTY_PRINT ) );
        if ( ! $drift['ok'] ) {
            \WP_CLI::error( 'Schema drift terdeteksi.' );
        }
        \WP_CLI::success( 'Schema konsisten.' );
    }

    public static function resetSafeMode(): void {
        SafeMode::deactivate();
        \WP_CLI::success( 'Safe mode dinonaktifkan.' );
    }
}
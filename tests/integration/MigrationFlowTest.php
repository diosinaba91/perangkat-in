<?php
/**
 * Integration test migration flow (staging WP + MySQL).
 *
 * @package PerangkatIn
 */

namespace PerangkatIn\Tests\Integration;

use PerangkatIn\Database\MigrationLock;
use PerangkatIn\Database\MigrationRepository;
use PerangkatIn\Database\MigrationRunner;
use PerangkatIn\Database\Migrations\AbstractMigration;
use PerangkatIn\Database\Migrations\Registry;
use PHPUnit\Framework\TestCase;

final class MigrationFlowTest extends TestCase {

    protected function setUp(): void {
        parent::setUp();
        global $wpdb;
        $repo = new MigrationRepository( $wpdb );
        $repo->ensureTableExists();
        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $wpdb->query( "TRUNCATE TABLE `{$repo->table()}`" );
        delete_option( 'perangkat_in_safe_mode' );
        delete_option( 'perangkat_in_migration_lock' );
    }

    public function test_fresh_install_creates_migrations_table(): void {
        global $wpdb;
        $runner = new MigrationRunner( new MigrationRepository( $wpdb ), Registry::all(), new MigrationLock() );
        $res = $runner->run();
        $this->assertTrue( $res['ok'] );
        $this->assertContains( '001_create_migrations_table', $res['executed'] );
    }

    public function test_rerun_migration_is_idempotent(): void {
        global $wpdb;
        $runner = new MigrationRunner( new MigrationRepository( $wpdb ), Registry::all(), new MigrationLock() );
        $runner->run();
        $res2 = $runner->run();
        $this->assertTrue( $res2['ok'] );
        $this->assertContains( '001_create_migrations_table', $res2['skipped'] );
        $this->assertEmpty( $res2['executed'] );
    }

    public function test_migration_failure_mid_way(): void {
        global $wpdb;
        $repo = new MigrationRepository( $wpdb );
        $repo->ensureTableExists();
        // Simulasikan migrasi 002 yang throw.
        $bad = new class extends AbstractMigration {
            public function key(): string { return '002_bad_migration'; }
            public function up(): void { throw new \RuntimeException( 'simulated failure' ); }
        };
        $runner = new MigrationRunner( $repo, [ $bad ], new MigrationLock() );
        $res = $runner->run();
        $this->assertFalse( $res['ok'] );
        $this->assertSame( '002_bad_migration', $res['failed'] );
        $row = $repo->find( '002_bad_migration' );
        $this->assertSame( 'failed', $row['status'] );
        $this->assertStringContainsString( 'simulated failure', $row['error_summary'] );
    }

    public function test_recovery_after_failure(): void {
        global $wpdb;
        $repo = new MigrationRepository( $wpdb );
        $repo->ensureTableExists();
        $repo->markRunning( '002_recover', '1.0.0', 'abc' );
        $repo->markFailed( '002_recover', 'previous failure' );
        // Perbaiki: migrasi sukses.
        $ok = new class extends AbstractMigration {
            public function key(): string { return '002_recover'; }
            public function up(): void {}
        };
        $runner = new MigrationRunner( $repo, [ $ok ], new MigrationLock() );
        $res = $runner->run();
        // Status failed → tidak rerun buta; safe mode.
        $this->assertFalse( $res['ok'] );
        $this->assertSame( 'previous_failed', $res['reason'] );
    }

    public function test_concurrent_migration_lock_held(): void {
        global $wpdb;
        $repo = new MigrationRepository( $wpdb );
        $repo->ensureTableExists();
        $lock = new MigrationLock();
        $this->assertTrue( $lock->acquire( 'process-a' ) );
        $runner = new MigrationRunner( $repo, Registry::all(), $lock );
        $res = $runner->run();
        $this->assertFalse( $res['ok'] );
        $this->assertTrue( $res['lock_held'] );
        $lock->release( 'process-a' );
    }

    public function test_stale_lock_reclaimed(): void {
        global $wpdb;
        $lock = new MigrationLock();
        // Set lock stale manual.
        update_option( MigrationLock::OPTION, wp_json_encode( [
            'owner' => 'old', 'acquired_at' => time() - 1000,
            'expires_at' => time() - 100, 'pid' => 1, 'host' => 'h',
        ] ), false );
        $this->assertTrue( $lock->acquire( 'new-owner' ) );
        $lock->release( 'new-owner' );
    }

    public function test_checksum_mismatch_does_not_block_drift_check(): void {
        global $wpdb;
        $repo = new MigrationRepository( $wpdb );
        $repo->ensureTableExists();
        // Insert completed dengan checksum beda.
        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $wpdb->query( $wpdb->prepare(
            "INSERT INTO `{$repo->table()}` (migration_key, schema_version, checksum, status, started_at, completed_at)
             VALUES (%s, %s, %s, 'completed', %s, %s)
             ON DUPLICATE KEY UPDATE checksum = VALUES(checksum)",
            '001_create_migrations_table', '1.0.0', 'different-checksum',
            gmdate( 'Y-m-d H:i:s' ), gmdate( 'Y-m-d H:i:s' )
        ) );
        $runner = new MigrationRunner( $repo, Registry::all(), new MigrationLock() );
        $res = $runner->run();
        // Tetap ok (skema utuh), checksum mismatch hanya warning.
        $this->assertTrue( $res['ok'] );
    }
}
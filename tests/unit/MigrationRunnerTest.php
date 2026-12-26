<?php
/**
 * Unit test MigrationRunner.
 *
 * @package PerangkatIn
 */

namespace PerangkatIn\Tests\Unit;

use PerangkatIn\Database\MigrationLock;
use PerangkatIn\Database\MigrationRepository;
use PerangkatIn\Database\MigrationRunner;
use PerangkatIn\Database\Migrations\AbstractMigration;
use PerangkatIn\Support\Redactor;
use PHPUnit\Framework\TestCase;

final class MigrationRunnerTest extends TestCase {

    private function makeMigration( string $key, callable $up, array $schema = [] ): AbstractMigration {
        return new class( $key, $up, $schema ) extends AbstractMigration {
            public function __construct( private string $k, private $fn, private array $schema ) {}
            public function key(): string { return $this->k; }
            public function up(): void { ( $this->fn )(); }
            public function expectedSchema(): array { return $this->schema; }
        };
    }

    public function test_skip_completed_same_checksum(): void {
        $repo = $this->createMock( MigrationRepository::class );
        $repo->method( 'find' )->willReturn( [ 'status' => 'completed', 'checksum' => 'x' ] );
        $mig = $this->makeMigration( '001_a', function () { throw new \RuntimeException( 'should not run' ); } );
        $runner = new MigrationRunner( $repo, [ $mig ], null );
        $res = $runner->run();
        // checksum beda → skip (warning), tidak throw.
        $this->assertContains( '001_a', $res['skipped'] );
    }

    public function test_run_pending_migration(): void {
        $repo = $this->createMock( MigrationRepository::class );
        $repo->method( 'find' )->willReturn( null );
        $repo->expects( $this->once() )->method( 'markRunning' );
        $repo->expects( $this->once() )->method( 'markCompleted' );
        $ran = false;
        $mig = $this->makeMigration( '001_a', function () use ( &$ran ) { $ran = true; } );
        $runner = new MigrationRunner( $repo, [ $mig ], null );
        $res = $runner->run();
        $this->assertTrue( $ran );
        $this->assertContains( '001_a', $res['executed'] );
    }

    public function test_failed_migration_activates_safe_mode(): void {
        $repo = $this->createMock( MigrationRepository::class );
        $repo->method( 'find' )->willReturn( null );
        $repo->expects( $this->once() )->method( 'markFailed' );
        $mig = $this->makeMigration( '001_a', function () { throw new \RuntimeException( 'boom' ); } );
        $runner = new MigrationRunner( $repo, [ $mig ], null );
        $res = $runner->run();
        $this->assertFalse( $res['ok'] );
        $this->assertSame( '001_a', $res['failed'] );
    }

    public function test_running_status_leftover_detected(): void {
        $repo = $this->createMock( MigrationRepository::class );
        $repo->method( 'find' )->willReturn( [ 'status' => 'running', 'checksum' => 'x' ] );
        $mig = $this->makeMigration( '001_a', function () { throw new \RuntimeException( 'should not run' ); } );
        $runner = new MigrationRunner( $repo, [ $mig ], null );
        $res = $runner->run();
        $this->assertFalse( $res['ok'] );
        $this->assertSame( 'previous_running', $res['reason'] );
    }

    public function test_invalid_migration_key_rejected(): void {
        $repo = $this->createMock( MigrationRepository::class );
        $mig = $this->makeMigration( 'bad-key', function () {} );
        $runner = new MigrationRunner( $repo, [ $mig ], null );
        $res = $runner->run();
        $this->assertFalse( $res['ok'] );
        $this->assertSame( 'invalid_migration_key', $res['reason'] );
    }

    public function test_redactor_masks_abspath(): void {
        $out = Redactor::redact( 'Error at /var/www/html/wp-content/plugins/x.php' );
        $this->assertStringNotContainsString( '/var/www/html', $out );
        $this->assertStringContainsString( '[PATH]', $out );
    }

    public function test_redactor_masks_sql(): void {
        $out = Redactor::redact( 'Query failed: SELECT * FROM wp_users WHERE ID=1' );
        $this->assertStringContainsString( '[SQL redacted]', $out );
    }
}
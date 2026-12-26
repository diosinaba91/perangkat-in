<?php
/**
 * Migration runner — R-2 + AUD-M1-M2 + REV-M1-H1.
 *
 * Prinsip:
 * - migration_key immutable (format NNN_nama).
 * - Idempotent: completed + checksum sama → skip.
 * - completed + checksum beda → warning/audit, TIDAK rerun.
 * - failed/running → safe mode, stop (tidak rerun buta).
 * - Lock CAS via MigrationLock untuk cegah race condition.
 * - Drift detection terpisah dari checksum.
 *
 * @package PerangkatIn
 */

namespace PerangkatIn\Database;

use PerangkatIn\Core\SafeMode;
use PerangkatIn\Database\Migrations\MigrationInterface;
use PerangkatIn\Support\Logger;
use PerangkatIn\Support\Redactor;

defined( 'ABSPATH' ) || exit;

final class MigrationRunner {

    /** @var MigrationInterface[] */
    private array $migrations;

    public function __construct(
        private MigrationRepository $repo,
        array $migrations,
        private ?MigrationLock $lock = null
    ) {
        $this->migrations = $migrations;
    }

    /**
     * @return array{ok:bool, executed:string[], skipped:string[], failed:?string, reason:?string, lock_held:bool}
     */
    public function run(): array {
        $result = [
            'ok'        => true,
            'executed'  => [],
            'skipped'   => [],
            'failed'    => null,
            'reason'    => null,
            'lock_held' => false,
        ];

        // Bootstrap tabel migration (chicken-and-egg).
        $this->repo->ensureTableExists();

        // Acquire lock (REV-M1-H1).
        $owner = $this->lockOwner();
        if ( $this->lock && ! $this->lock->acquire( $owner ) ) {
            $result['ok']        = false;
            $result['lock_held'] = true;
            $result['reason']    = 'lock_held';
            Logger::info( 'Migration lock held by another process; aborting.' );
            return $result;
        }

        try {
            foreach ( $this->migrations as $migration ) {
                $key = $migration->key();

                if ( ! preg_match( '/^\d{3}_[a-z0-9_]+$/', $key ) ) {
                    $result['ok']     = false;
                    $result['failed'] = $key;
                    $result['reason'] = 'invalid_migration_key';
                    SafeMode::activate( 'invalid_migration_key', $key );
                    return $result;
                }

                $row = $this->repo->find( $key );

                if ( $row && 'completed' === $row['status'] ) {
                    $current_checksum = Checksum::forMigration( $migration );
                    if ( $current_checksum === $row['checksum'] ) {
                        $result['skipped'][] = $key;
                        continue;
                    }
                    // AUD-M1-M2: checksum beda → warning, TIDAK rerun.
                    Logger::warning(
                        sprintf( 'Checksum mismatch on completed migration %s (recorded=%s current=%s). Skipping rerun; drift detector remains active.', $key, $row['checksum'], $current_checksum )
                    );
                    $result['skipped'][] = $key;
                    continue;
                }

                if ( $row && in_array( $row['status'], [ 'failed', 'running' ], true ) ) {
                    // Tidak rerun buta; butuh intervensi manual.
                    $result['ok']     = false;
                    $result['failed'] = $key;
                    $result['reason'] = 'previous_' . $row['status'];
                    SafeMode::activate( 'previous_' . $row['status'], $key );
                    Logger::warning( sprintf( 'Migration %s in status %s; safe mode activated, no blind rerun.', $key, $row['status'] ) );
                    return $result;
                }

                // Pending: jalankan.
                $checksum = Checksum::forMigration( $migration );
                $this->repo->markRunning( $key, $migration->schemaVersion(), $checksum );

                try {
                    $migration->up();
                } catch ( \Throwable $e ) {
                    $summary = Redactor::redact( $e->getMessage() );
                    $this->repo->markFailed( $key, $summary );
                    SafeMode::activate( 'migration_failed', $key );
                    Logger::error( sprintf( 'Migration %s failed: %s', $key, $summary ) );
                    $result['ok']     = false;
                    $result['failed'] = $key;
                    $result['reason'] = 'exception';
                    return $result;
                }

                $this->repo->markCompleted( $key );
                $result['executed'][] = $key;
            }

            // Drift detection terpisah dari checksum (AUD-M1-M2).
            $detector = new SchemaDriftDetector( $this->repo, $this->migrations );
            $drift    = $detector->check();
            if ( ! $drift['ok'] ) {
                SafeMode::activate( 'schema_drift', null );
                Logger::warning( 'Schema drift detected: ' . wp_json_encode( $drift['mismatches'] ) );
                $result['ok']     = false;
                $result['reason'] = 'schema_drift';
                return $result;
            }
        } finally {
            if ( $this->lock ) {
                $this->lock->release( $owner );
            }
        }

        return $result;
    }

    private function lockOwner(): string {
        return sprintf( '%s:%d:%s', gethostname() ?: 'host', getmypid() ?: 0, uniqid( '', true ) );
    }
}
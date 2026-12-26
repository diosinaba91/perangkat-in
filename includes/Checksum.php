<?php
/**
 * Helper checksum migrasi.
 *
 * @package PerangkatIn
 */

namespace PerangkatIn\Support;

use PerangkatIn\Database\Migrations\MigrationInterface;

defined( 'ABSPATH' ) || exit;

final class Checksum {

    public static function forMigration( MigrationInterface $migration ): string {
        $ref  = new \ReflectionClass( $migration );
        $file = $ref->getFileName();
        if ( $file && is_readable( $file ) ) {
            return hash_file( 'sha256', $file );
        }
        // Fallback: hash key + versi.
        return hash( 'sha256', $migration->key() . '|' . $migration->schemaVersion() );
    }
}
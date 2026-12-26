<?php
/**
 * Base class migrasi.
 *
 * @package PerangkatIn
 */

namespace PerangkatIn\Database\Migrations;

defined( 'ABSPATH' ) || exit;

abstract class AbstractMigration implements MigrationInterface {

    public function schemaVersion(): string {
        return '1.0.0';
    }

    public function expectedSchema(): array {
        return [];
    }
}
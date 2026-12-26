<?php
/**
 * Registry migrasi terdaftar.
 *
 * @package PerangkatIn
 */

namespace PerangkatIn\Database\Migrations;

defined( 'ABSPATH' ) || exit;

final class Registry {

    /** @return MigrationInterface[] */
    public static function all(): array {
        return [
            new \PerangkatIn\Database\Migrations\Migration001CreateMigrationsTable(),
        ];
    }
}
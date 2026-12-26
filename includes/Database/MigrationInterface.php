<?php
/**
 * Kontrak migrasi.
 *
 * @package PerangkatIn
 */

namespace PerangkatIn\Database\Migrations;

defined( 'ABSPATH' ) || exit;

interface MigrationInterface {

    /** Key immutable, format NNN_nama_migrasi. */
    public function key(): string;

    /** Versi skema yang dihasilkan migrasi ini. */
    public function schemaVersion(): string;

    /** Jalankan migrasi (idempotent). */
    public function up(): void;

    /**
     * Deklarasi skema yang diharapkan untuk drift detection.
     *
     * @return array<string, array{columns?:string[], indexes?:string[]}>
     */
    public function expectedSchema(): array;
}
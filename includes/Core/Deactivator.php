<?php
/**
 * Deactivation hook — OD-10: deaktivasi TIDAK menghapus data.
 *
 * @package PerangkatIn
 */

namespace PerangkatIn\Core;

defined( 'ABSPATH' ) || exit;

final class Deactivator {

    public static function deactivate(): void {
        // Sengaja tidak menghapus data/opsi (OD-10, PO-02).
        // Hanya bersihkan lock migrasi yang mungkin tertinggal.
        delete_option( 'perangkat_in_migration_lock' );
    }
}
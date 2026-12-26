<?php
/**
 * Uninstall handler — PO-02: opt-in per situs, default TIDAK menghapus data.
 *
 * @package PerangkatIn
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

/**
 * Hapus data untuk satu situs (blog) saat ini.
 * Hanya dipanggil jika opsi opt-in bernilai truthy.
 */
function perangkat_in_uninstall_site(): void {
    global $wpdb;

    $opt_in = get_option( 'perangkat_in_delete_data_on_uninstall', false );
    if ( ! $opt_in ) {
        return;
    }

    $prefix = $wpdb->prefix;

    // Hapus semua tabel milik plugin (hanya yang dikenal; tidak ada DDL inti di M1).
    $tables = [
        $prefix . 'perangkat_schema_migrations',
    ];

    foreach ( $tables as $table ) {
        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $wpdb->query( "DROP TABLE IF EXISTS `{$table}`" );
    }

    // Hapus opsi plugin.
    $options = [
        'perangkat_in_version',
        'perangkat_in_db_version',
        'perangkat_in_safe_mode',
        'perangkat_in_migration_lock',
        'perangkat_in_delete_data_on_uninstall',
        'perangkat_in_last_migration_log',
    ];
    foreach ( $options as $option ) {
        delete_option( $option );
    }

    // Hapus transient lock bila ada.
    delete_transient( 'perangkat_in_migration_lock' );
}

if ( is_multisite() ) {
    $site_ids = get_sites( [ 'fields' => 'ids', 'number' => 0 ] );
    foreach ( $site_ids as $site_id ) {
        switch_to_blog( (int) $site_id );
        perangkat_in_uninstall_site();
        restore_current_blog();
    }
} else {
    perangkat_in_uninstall_site();
}
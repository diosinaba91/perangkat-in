<?php
/**
 * Admin notice untuk safe mode (REV-M1-H2, REV-M1-M3).
 *
 * @package PerangkatIn
 */

namespace PerangkatIn\Admin;

use PerangkatIn\Core\SafeMode;

defined( 'ABSPATH' ) || exit;

final class AdminNotice {

    public static function register(): void {
        add_action( 'admin_notices', [ self::class, 'render' ] );
    }

    public static function render(): void {
        if ( ! SafeMode::isActive() ) {
            return;
        }
        if ( ! current_user_can( 'manage_options' ) ) {
            // Notice generik untuk non-admin.
            echo '<div class="notice notice-warning"><p>' . esc_html__( 'Perangkat.in sedang dalam safe mode.', 'perangkat-in' ) . '</p></div>';
            return;
        }

        $reason = SafeMode::reason();
        echo '<div class="notice notice-error"><p>';
        echo esc_html__( 'Perangkat.in dalam safe mode: fitur operasional dinonaktifkan.', 'perangkat-in' );
        if ( $reason ) {
            echo ' <code>' . esc_html( $reason ) . '</code>';
        }
        echo '</p>';

        // Form retry (POST + nonce).
        echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="margin:8px 0;">';
        wp_nonce_field( SafeModeActions::ACTION_RETRY );
        echo '<input type="hidden" name="action" value="' . esc_attr( SafeModeActions::ACTION_RETRY ) . '">';
        submit_button( __( 'Coba jalankan ulang migrasi', 'perangkat-in' ), 'secondary', 'submit', false );
        echo '</form>';

        // Form reset (POST + nonce).
        echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="margin:8px 0;">';
        wp_nonce_field( SafeModeActions::ACTION_RESET );
        echo '<input type="hidden" name="action" value="' . esc_attr( SafeModeActions::ACTION_RESET ) . '">';
        submit_button( __( 'Reset safe mode', 'perangkat-in' ), 'delete', 'submit', false );
        echo '</form>';
        echo '</div>';
    }
}
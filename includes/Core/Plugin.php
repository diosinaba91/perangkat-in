<?php
/**
 * Bootstrap plugin singleton.
 *
 * @package PerangkatIn
 */

namespace PerangkatIn\Core;

use PerangkatIn\Admin\AdminNotice;
use PerangkatIn\Admin\CliCommand;
use PerangkatIn\Admin\SafeModeActions;

defined( 'ABSPATH' ) || exit;

final class Plugin {

    private static ?self $instance = null;

    public static function instance(): self {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {}

    public function boot(): void {
        // Safe mode notice + actions (hanya admin).
        AdminNotice::register();
        SafeModeActions::register();

        // WP-CLI command hanya jika WP_CLI tersedia.
        if ( defined( 'WP_CLI' ) && WP_CLI ) {
            CliCommand::register();
        }

        // Filter operasional: safe mode menonaktifkan fitur operasional.
        add_filter( 'perangkat_in_operational_enabled', [ SafeMode::class, 'filter_operational' ] );
    }
}
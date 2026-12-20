<?php
/**
 * Kaldırma: yalnız ayarlar silinir; siparişlerdeki fatura bilgileri korunur.
 *
 * @package TiboFatura
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}
delete_option( 'tibofatura_settings' );
delete_option( 'tibofatura_legacy_migrated' );
delete_option( 'tibofatura_log' );
delete_option( 'tibofatura_moved_note' );

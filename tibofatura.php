<?php
/**
 * Plugin Name:       TiboFatura – Turkish Invoice Details for WooCommerce
 * Description:       Turkish invoice details for WooCommerce: individual / company billing fields with Turkish ID and tax number validation at checkout, invoice status and invoice link on orders, a printable proforma invoice, a backup of your invoice records and a "your invoice is ready" email.
 * Version:           1.0.18
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * Author:            WebTibo
 * Author URI:        https://webtibo.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       tibofatura
 * Domain Path:       /languages
 *
 * @package TiboFatura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TIBOFATURA_VERSION', '1.0.18' );
define( 'TIBOFATURA_FILE', __FILE__ );
define( 'TIBOFATURA_DIR', __DIR__ );

/**
 * Turkish (and other) translations: the language pack in wp-content/languages wins,
 * the .mo bundled with the plugin fills the gaps. WordPress loads only one of them,
 * so an outdated language pack showed English text for new strings.
 */
function tibofatura_load_translations() {
	$locale = determine_locale();
	load_textdomain( 'tibofatura', WP_LANG_DIR . '/plugins/tibofatura-' . $locale . '.mo', $locale );
	load_textdomain( 'tibofatura', TIBOFATURA_DIR . '/languages/tibofatura-' . $locale . '.mo', $locale );
}
add_action( 'init', 'tibofatura_load_translations', 0 );
define( 'TIBOFATURA_URL', plugin_dir_url( __FILE__ ) );

add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		}
	}
);

require_once TIBOFATURA_DIR . '/inc/core.php';
require_once TIBOFATURA_DIR . '/inc/plugin-links.php';

add_action(
	'plugins_loaded',
	function () {
		if ( ! class_exists( 'WooCommerce' ) ) {
			add_action(
				'admin_notices',
				function () {
					echo '<div class="notice notice-error"><p>' . esc_html__( 'TiboFatura needs WooCommerce to be installed and active.', 'tibofatura' ) . '</p></div>';
				}
			);
			return;
		}
		require_once TIBOFATURA_DIR . '/inc/checkout.php';
		require_once TIBOFATURA_DIR . '/inc/order.php';
		require_once TIBOFATURA_DIR . '/inc/proforma.php';
		require_once TIBOFATURA_DIR . '/inc/tools.php';
		if ( is_admin() ) {
			require_once TIBOFATURA_DIR . '/inc/admin.php';
		}
	}
);

register_activation_hook(
	__FILE__,
	function () {
		add_option( 'tibofatura_settings', tibofatura_defaults(), '', false );
	}
);

<?php
/**
 * Shared "WebTibo" screen: a static list of our other plugins, themes and services.
 * Every free WebTibo plugin ships this same file; only the first copy loaded runs.
 * Shown only inside the plugin's own screen (sidebar link). Nothing is installed automatically,
 * nothing is fetched from the internet and nothing is tracked.
 *
 * @package tibofatura
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webtibo_others_list' ) ) {
	/**
	 * Static product list. wporg = hosted on WordPress.org (installed through WordPress's own installer).
	 *
	 * @return array
	 */
	function webtibo_others_list() {
		return array(
			'tiboseo'      => array( 'TiboSEO', true, __( 'SEO analysis, schema and XML sitemap that understand Turkish.', 'tibofatura' ) ),
			'tiboform'     => array( 'TiboForm', true, __( 'Drag-and-drop contact forms with a submissions inbox.', 'tibofatura' ) ),
			'tibomail'     => array( 'TiboMail', true, __( 'Read and send your business email inside WordPress.', 'tibofatura' ) ),
			'tibospeed'    => array( 'TiboSpeed', true, __( 'Page cache and speed optimization.', 'tibofatura' ) ),
			'tibosecurity' => array( 'TiboSecurity', true, __( 'Two-factor login, login protection and security headers.', 'tibofatura' ) ),
			'tiboyedek'    => array( 'TiboYedek', true, __( 'Backup, migration and restore.', 'tibofatura' ) ),
			'tiborandevu'  => array( 'TiboRandevu', true, __( 'Online appointment booking.', 'tibofatura' ) ),
			'tibokvkk'     => array( 'TiboKVKK', false, __( 'KVKK notice and cookie consent.', 'tibofatura' ) ),
			'tibokargo'    => array( 'TiboKargo', false, __( 'Shipment tracking for WooCommerce orders.', 'tibofatura' ) ),
			'tibopopup'    => array( 'TiboPopup', false, __( 'Popups and lead capture.', 'tibofatura' ) ),
			'tibofatura'   => array( 'TiboFatura', false, __( 'Invoice details for WooCommerce orders.', 'tibofatura' ) ),
		);
	}

	/**
	 * Address of the WebTibo screen of a plugin.
	 *
	 * @param string $slug Plugin slug (its top-level menu slug).
	 * @return string
	 */
	function webtibo_others_url( $slug ) {
		return admin_url( 'admin.php?page=' . $slug . '-webtibo' );
	}

	/**
	 * Register a hidden "WebTibo" screen for each WebTibo plugin menu present, with the parent menu's capability.
	 */
	function webtibo_others_register() {
		global $menu;
		foreach ( (array) $menu as $it ) {
			if ( ! empty( $it[2] ) && is_string( $it[2] ) && array_key_exists( $it[2], webtibo_others_list() ) ) {
				$hook = add_submenu_page( '', 'WebTibo', 'WebTibo', $it[1], $it[2] . '-webtibo', 'webtibo_others_page' );
				add_action( 'admin_print_styles-' . $hook, 'webtibo_others_assets' );
				add_action( 'load-' . $hook, 'webtibo_others_title' );
			}
		}
	}
	add_action( 'admin_menu', 'webtibo_others_register', 998 );

	/**
	 * Page title (hidden screens have none of their own).
	 */
	function webtibo_others_title() {
		$GLOBALS['title'] = 'WebTibo'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
	}

	/**
	 * Keep the plugin's own menu item highlighted on its WebTibo screen.
	 *
	 * @param string $parent_file Parent file.
	 * @return string
	 */
	function webtibo_others_parent( $parent_file ) {
		global $plugin_page;
		if ( is_string( $plugin_page ) && '-webtibo' === substr( $plugin_page, -8 ) ) {
			$slug = substr( $plugin_page, 0, -8 );
			if ( array_key_exists( $slug, webtibo_others_list() ) ) {
				return $slug;
			}
		}
		return $parent_file;
	}
	add_filter( 'parent_file', 'webtibo_others_parent' );

	/**
	 * Styles (Tibo style: ink, paper, one red dot; no gradients).
	 */
	function webtibo_others_assets() {
		add_thickbox();
		wp_register_style( 'webtibo-others', false, array(), '1' );
		wp_enqueue_style( 'webtibo-others' );
		wp_add_inline_style(
			'webtibo-others',
			'.wto{max-width:1100px;margin:24px 20px 40px 0;color:#121212;font:14px/1.55 -apple-system,"Segoe UI",sans-serif}'
			. '.wto-back{display:inline-block;margin-bottom:18px;color:#555;text-decoration:none}.wto-back:hover{color:#121212}'
			. '.wto-k{display:flex;align-items:center;gap:8px;margin:0 0 6px;font:600 11px/1 ui-monospace,Consolas,monospace;letter-spacing:.2em;text-transform:uppercase}'
			. '.wto-k::before{content:"";width:7px;height:7px;border-radius:50%;background:#e0241b}'
			. '.wto h1{margin:0 0 6px;padding:0;font-size:28px;line-height:1.2;font-weight:700}.wto>p{margin:0 0 22px;color:#555;max-width:640px}'
			. '.wto h2{margin:28px 0 12px;font-size:15px}'
			. '.wto-g{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:14px}'
			. '.wto-c{display:flex;flex-direction:column;gap:6px;padding:18px;border:1px solid #e4e2dd;border-radius:16px;background:#fff;transition:transform .35s cubic-bezier(.34,1.56,.64,1),border-color .2s}'
			. '.wto-c:hover{transform:translateY(-2px);border-color:#121212}'
			. '.wto-c b{font-size:15px}.wto-c p{flex:1;margin:0;color:#555}'
			. '.wto-c .wto-b{align-self:flex-start;margin-top:8px;padding:7px 14px;border:1px solid #121212;border-radius:999px;background:#121212;color:#fafaf9;text-decoration:none;font-weight:600}'
			. '.wto-c .wto-b:hover,.wto-c .wto-b:focus{background:#fff;color:#121212}'
			. '.wto-c .wto-b.is-on{background:#fff;color:#121212}'
			. '.wto-c .wto-s{align-self:flex-start;margin-top:8px;padding:7px 0;color:#555;font-weight:600}'
			. '@media (prefers-reduced-motion:reduce){.wto-c{transition:none}.wto-c:hover{transform:none}}'
		);
	}

	/**
	 * Screen output.
	 */
	function webtibo_others_page() {
		global $plugin_page;
		$here = substr( (string) $plugin_page, 0, -8 );
		$list = webtibo_others_list();
		if ( ! function_exists( 'get_plugins' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}
		$installed = array();
		foreach ( array_keys( get_plugins() ) as $file ) {
			$installed[ dirname( $file ) ] = $file;
		}
		echo '<div class="wrap wto"><hr class="wp-header-end" hidden>';
		if ( isset( $list[ $here ] ) ) {
			/* translators: %s: plugin name */
			echo '<a class="wto-back" href="' . esc_url( admin_url( 'admin.php?page=' . $here ) ) . '">&larr; ' . esc_html( sprintf( __( 'Back to %s', 'tibofatura' ), $list[ $here ][0] ) ) . '</a>';
		}
		echo '<p class="wto-k">WebTibo</p><h1>' . esc_html__( 'More from WebTibo', 'tibofatura' ) . '</h1>';
		echo '<p>' . esc_html__( 'Other plugins, themes and services by the same team. Nothing is installed until you choose to.', 'tibofatura' ) . '</p>';
		echo '<h2>' . esc_html__( 'Plugins', 'tibofatura' ) . '</h2><div class="wto-g">';
		foreach ( $list as $slug => $p ) {
			if ( $slug === $here ) {
				continue;
			}
			echo '<div class="wto-c"><b>' . esc_html( $p[0] ) . '</b><p>' . esc_html( $p[2] ) . '</p>';
			if ( isset( $installed[ $slug ] ) && is_plugin_active( $installed[ $slug ] ) ) {
				echo '<a class="wto-b is-on" href="' . esc_url( admin_url( 'admin.php?page=' . $slug ) ) . '">' . esc_html__( 'Open', 'tibofatura' ) . '</a>';
			} elseif ( isset( $installed[ $slug ] ) ) {
				echo current_user_can( 'activate_plugins' ) ? '<a class="wto-b is-on" href="' . esc_url( self_admin_url( 'plugins.php' ) ) . '">' . esc_html__( 'Installed', 'tibofatura' ) . '</a>' : '<span class="wto-s">' . esc_html__( 'Installed', 'tibofatura' ) . '</span>';
			} elseif ( $p[1] && current_user_can( 'install_plugins' ) ) {
				/* translators: %s: plugin name */
				echo '<a class="wto-b thickbox open-plugin-details-modal" href="' . esc_url( self_admin_url( 'plugin-install.php?tab=plugin-information&plugin=' . $slug . '&TB_iframe=true&width=772&height=600' ) ) . '" aria-label="' . esc_attr( sprintf( __( 'Install %s', 'tibofatura' ), $p[0] ) ) . '">' . esc_html__( 'Install', 'tibofatura' ) . '</a>';
			} else {
				echo '<a class="wto-b" href="' . esc_url( 'https://webtibo.com/eklentiler/' . $slug . '/' ) . '" target="_blank" rel="noopener">' . esc_html__( 'Details', 'tibofatura' ) . '</a>';
			}
			echo '</div>';
		}
		echo '</div><h2>' . esc_html__( 'Themes and services', 'tibofatura' ) . '</h2><div class="wto-g">';
		echo '<div class="wto-c"><b>' . esc_html__( 'WordPress themes', 'tibofatura' ) . '</b><p>' . esc_html__( 'Ready-made Turkish themes for clinics, law firms, restaurants, shops and more.', 'tibofatura' ) . '</p><a class="wto-b" href="https://webtibo.com/wp-tema/" target="_blank" rel="noopener">' . esc_html__( 'See themes', 'tibofatura' ) . '</a></div>';
		echo '<div class="wto-c"><b>' . esc_html__( 'Custom software and services', 'tibofatura' ) . '</b><p>' . esc_html__( 'Custom websites, software, maintenance and speed work for your business.', 'tibofatura' ) . '</p><a class="wto-b" href="https://webtibo.com/hizmetler/" target="_blank" rel="noopener">' . esc_html__( 'See services', 'tibofatura' ) . '</a></div>';
		echo '</div></div>';
	}
}

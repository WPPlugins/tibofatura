<?php
/**
 * WebTibo panel theme switch: Automatic / Light / Dark, saved per user.
 *
 * @package tibofatura
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webtibo_ui_theme' ) ) {
	/**
	 * Current user's panel theme: auto, light or dark.
	 *
	 * @return string
	 */
	function webtibo_ui_theme() {
		$t = (string) get_user_meta( get_current_user_id(), 'webtibo_ui_theme', true );
		return in_array( $t, array( 'light', 'dark' ), true ) ? $t : 'auto';
	}

	/**
	 * Print the small segmented theme switch.
	 */
	function webtibo_ui_theme_switch() {
		$cur  = webtibo_ui_theme();
		$opts = array(
			'auto'  => array( __( 'Automatic', 'tibofatura' ), '<circle cx="12" cy="12" r="8.5"/><path d="M12 3.5v17a8.5 8.5 0 0 0 0-17z" fill="currentColor"/>' ),
			'light' => array( __( 'Light', 'tibofatura' ), '<circle cx="12" cy="12" r="3.5"/><path d="M12 3v2M12 19v2M3 12h2M19 12h2M5.6 5.6l1.4 1.4M17 17l1.4 1.4M5.6 18.4 7 17M17 7l1.4-1.4"/>' ),
			'dark'  => array( __( 'Dark', 'tibofatura' ), '<path d="M19.5 14.5A7.5 7.5 0 0 1 9.5 4.5a7.5 7.5 0 1 0 10 10z"/>' ),
		);
		$h    = '<form class="wt-theme" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" role="group" aria-label="' . esc_attr__( 'Panel theme', 'tibofatura' ) . '"><input type="hidden" name="action" value="webtibo_ui_theme">' . wp_nonce_field( 'webtibo_ui_theme', '_wtnonce', true, false );
		foreach ( $opts as $k => $o ) {
			$h .= '<button type="submit" name="wt_theme" value="' . esc_attr( $k ) . '" title="' . esc_attr( $o[0] ) . '" aria-pressed="' . ( $cur === $k ? 'true' : 'false' ) . '"><svg viewBox="0 0 24 24" aria-hidden="true">' . $o[1] . '</svg><span>' . esc_html( $o[0] ) . '</span></button>';
		}
		$svg = array(
			'viewbox'     => true,
			'aria-hidden' => true,
			'd'           => true,
			'fill'        => true,
			'cx'          => true,
			'cy'          => true,
			'r'           => true,
		);
		echo wp_kses(
			$h . '</form>',
			array(
				'form'   => array( 'class' => true, 'method' => true, 'action' => true, 'role' => true, 'aria-label' => true ),
				'input'  => array( 'type' => true, 'name' => true, 'value' => true, 'id' => true ),
				'button' => array( 'type' => true, 'name' => true, 'value' => true, 'title' => true, 'aria-pressed' => true ),
				'span'   => array(),
				'svg'    => $svg,
				'path'   => $svg,
				'circle' => $svg,
			)
		);
	}

	/**
	 * Print the product's line icon for the sidebar logo.
	 * Style comes from the 'webtibo_logo_style' filter: 'anim' (default) or 'static'.
	 *
	 * @param string $slug Product slug.
	 */
	function webtibo_logo_svg( $slug ) {
		$d     = array(
			'tiboform'     => 'M7 4h10a1 1 0 0 1 1 1v15a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1zM9 9h6M9 13h6M9 17h3',
			'tiborandevu'  => 'M5 6h14a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1zM4 10h16M8 3v5M16 3v5',
			'tiboseo'      => 'M10.5 4a6.5 6.5 0 1 1 0 13 6.5 6.5 0 0 1 0-13zM15.5 15.5 20 20',
			'tibofatura'   => 'M6 3h12v18l-3-2-3 2-3-2-3 2zM9 8h6M9 12h6M9 16h3',
			'tibokargo'    => 'M12 3l8 4.5v9L12 21l-8-4.5v-9zM4 7.5l8 4.5 8-4.5M12 12v9',
			'tibokvkk'     => 'M12 3l8 3v6c0 4.5-3.4 8.3-8 9-4.6-.7-8-4.5-8-9V6zM8.5 12l2.5 2.5 4.5-5',
			'tibomail'     => 'M4 6h16v12H4zM4 7l8 6 8-6',
			'tibopopup'    => 'M4 5h16v11H8l-4 4z',
			'tibosecurity' => 'M12 3l8 3v6c0 4.5-3.4 8.3-8 9-4.6-.7-8-4.5-8-9V6z',
			'tibospeed'    => 'M13 2 4 14h7l-1 8 9-12h-7z',
			'tiboyedek'    => 'M4 12a8 8 0 1 0 2.3-5.7M4 4v4h4',
		);
		$style = 'static' === apply_filters( 'webtibo_logo_style', 'anim', $slug ) ? 'static' : 'anim';
		echo '<svg class="wt-logo-i is-' . esc_attr( $style ) . '" viewBox="0 0 24 24" aria-hidden="true"><path pathLength="100" d="' . esc_attr( isset( $d[ $slug ] ) ? $d[ $slug ] : $d['tibosecurity'] ) . '"/></svg>';
	}

	add_action(
		'admin_post_webtibo_ui_theme',
		function () {
			check_admin_referer( 'webtibo_ui_theme', '_wtnonce' );
			$t = isset( $_POST['wt_theme'] ) ? sanitize_key( wp_unslash( $_POST['wt_theme'] ) ) : '';
			update_user_meta( get_current_user_id(), 'webtibo_ui_theme', in_array( $t, array( 'light', 'dark' ), true ) ? $t : 'auto' );
			wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url() );
			exit;
		}
	);
}

if ( ! function_exists( 'webtibo_ui_sound' ) ) {
	/**
	 * Current user's interface sound setting: off (default) or on.
	 *
	 * @return string
	 */
	function webtibo_ui_sound() {
		return 'on' === get_user_meta( get_current_user_id(), 'webtibo_ui_sound', true ) ? 'on' : 'off';
	}

	/**
	 * Print the small Off / On switch for interface sounds.
	 */
	function webtibo_ui_sound_switch() {
		$cur  = webtibo_ui_sound();
		$opts = array(
			'off' => array( __( 'Off', 'tibofatura' ), '<path d="M4 9h4l5-4v14l-5-4H4zM17 9l5 6M22 9l-5 6"/>' ),
			'on'  => array( __( 'On', 'tibofatura' ), '<path d="M4 9h4l5-4v14l-5-4H4zM16 9a4 4 0 0 1 0 6M19 6a8 8 0 0 1 0 12"/>' ),
		);
		$h    = '<form class="wt-theme wt-sound" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" role="group" aria-label="' . esc_attr__( 'Interface sounds', 'tibofatura' ) . '"><input type="hidden" name="action" value="webtibo_ui_sound">' . wp_nonce_field( 'webtibo_ui_sound', '_wtsnonce', true, false );
		foreach ( $opts as $k => $o ) {
			$h .= '<button type="submit" name="wt_sound" value="' . esc_attr( $k ) . '" title="' . esc_attr( __( 'Interface sounds', 'tibofatura' ) . ': ' . $o[0] ) . '" aria-pressed="' . ( $cur === $k ? 'true' : 'false' ) . '"><svg viewBox="0 0 24 24" aria-hidden="true">' . $o[1] . '</svg><span>' . esc_html( $o[0] ) . '</span></button>';
		}
		$svg = array(
			'viewbox'     => true,
			'aria-hidden' => true,
			'd'           => true,
		);
		echo wp_kses(
			$h . '</form>',
			array(
				'form'   => array( 'class' => true, 'method' => true, 'action' => true, 'role' => true, 'aria-label' => true ),
				'input'  => array( 'type' => true, 'name' => true, 'value' => true, 'id' => true ),
				'button' => array( 'type' => true, 'name' => true, 'value' => true, 'title' => true, 'aria-pressed' => true ),
				'span'   => array(),
				'svg'    => $svg,
				'path'   => $svg,
			)
		);
	}

	add_action(
		'admin_post_webtibo_ui_sound',
		function () {
			check_admin_referer( 'webtibo_ui_sound', '_wtsnonce' );
			$s = isset( $_POST['wt_sound'] ) ? sanitize_key( wp_unslash( $_POST['wt_sound'] ) ) : '';
			update_user_meta( get_current_user_id(), 'webtibo_ui_sound', 'on' === $s ? 'on' : 'off' );
			wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url() );
			exit;
		}
	);
}

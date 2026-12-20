<?php
/**
 * Plugins screen links, same set and wording in every WebTibo plugin.
 * Left: Get started | Settings | (Deactivate) | Go Pro. Right: Documentation | Support | Rate the plugin.
 *
 * @package TiboFatura
 */

defined( 'ABSPATH' ) || exit;

/**
 * Links under the plugin name.
 *
 * @param array $links Action links.
 * @return array
 */
function tibofatura_plugin_action_links( $links ) {
	array_unshift(
		$links,
		'<a href="' . esc_url( admin_url( 'admin.php?page=tibofatura' ) ) . '">' . esc_html__( 'Get started', 'tibofatura' ) . '</a>',
		'<a href="' . esc_url( admin_url( 'admin.php?page=tibofatura&tab=settings' ) ) . '">' . esc_html__( 'Settings', 'tibofatura' ) . '</a>'
	);
	if ( ! tibofatura_is_pro() ) {
		$links[] = '<a href="' . esc_url( 'https://webtibo.com/eklentiler/tibofatura/?utm_source=plugin&utm_medium=plugins-list' ) . '" target="_blank" rel="noopener" style="color:#1d7a46;font-weight:600">' . esc_html__( 'Go Pro', 'tibofatura' ) . '</a>';
	}
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( TIBOFATURA_DIR . '/tibofatura.php' ), 'tibofatura_plugin_action_links' );
add_filter( 'network_admin_plugin_action_links_' . plugin_basename( TIBOFATURA_DIR . '/tibofatura.php' ), 'tibofatura_plugin_action_links' );

/**
 * Links after version / author / details.
 *
 * @param array  $meta Row meta.
 * @param string $file Plugin file.
 * @return array
 */
function tibofatura_plugin_row_meta( $meta, $file ) {
	if ( plugin_basename( TIBOFATURA_DIR . '/tibofatura.php' ) !== $file ) {
		return $meta;
	}
	$meta[] = '<a href="https://webtibo.com/docs/tibofatura/" target="_blank" rel="noopener">' . esc_html__( 'Documentation', 'tibofatura' ) . '</a>';
	$meta[] = '<a href="https://webtibo.com/iletisim/" target="_blank" rel="noopener">' . esc_html__( 'Support', 'tibofatura' ) . '</a>';
	return $meta;
}
add_filter( 'plugin_row_meta', 'tibofatura_plugin_row_meta', 10, 2 );

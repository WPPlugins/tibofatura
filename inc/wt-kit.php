<?php
/**
 * WebTibo bileşen kiti yükleyicisi (assets/wt-kit.css + assets/wt-kit.js birebir aynı dosyalar).
 * Fonksiyon adları eklentiye özel ön ekle başlar; başka bir WebTibo eklentisiyle çakışmaz.
 *
 * @package tibofatura
 */

defined( 'ABSPATH' ) || exit;

/**
 * Kit dosyalarını sıraya al ve Türkçe metinleri ver.
 *
 * @param array $palette Ctrl+K listesi: array( array( grup, ikon, ad, url ), ... ).
 */
function tibofatura_wtk_enqueue( $palette = array() ) {
	$base = plugin_dir_url( __DIR__ ) . 'assets/';
	$path = plugin_dir_path( __DIR__ ) . 'assets/';
	$ver  = '1.0.' . (string) ( file_exists( $path . 'wt-kit.js' ) ? filemtime( $path . 'wt-kit.js' ) : 0 );
	wp_enqueue_style( 'tibofatura-wt-kit', $base . 'wt-kit.css', array(), $ver );
	wp_enqueue_script( 'tibofatura-wt-kit', $base . 'wt-kit.js', array(), $ver, true );
	wp_localize_script( 'tibofatura-wt-kit', 'tibofaturaKitL10n', tibofatura_wtk_l10n() );
	$palette = apply_filters( 'tibofatura_wtk_palette', $palette );
	if ( $palette ) {
		wp_add_inline_script( 'tibofatura-wt-kit', 'window.tibofaturaKitPalette=' . wp_json_encode( array_values( $palette ) ) . ';', 'before' );
	}
}

/**
 * Kitin ekranda gösterdiği metinler.
 *
 * @return array
 */
function tibofatura_wtk_l10n() {
	return array(
		/* translators: %s: number of appointments. */
		'appts'    => __( '%s appointments', 'tibofatura' ),
		'badres'   => __( 'Unexpected server response', 'tibofatura' ),
		'cancel'   => __( 'Cancel', 'tibofatura' ),
		'close'    => __( 'Close', 'tibofatura' ),
		'clr'      => __( 'Clear filters', 'tibofatura' ),
		'cmp'      => __( 'Before and after comparison slider', 'tibofatura' ),
		'collapse' => __( 'Collapse sidebar', 'tibofatura' ),
		'expand'   => __( 'Expand sidebar', 'tibofatura' ),
		'csv'      => __( 'Export CSV', 'tibofatura' ),
		'delq'     => __( 'Delete selected items?', 'tibofatura' ),
		/* translators: %s: number of items. */
		'deltx'    => __( '%s items will be deleted permanently. This cannot be undone.', 'tibofatura' ),
		/* translators: %s: digit position. */
		'digit'    => __( 'Digit %s', 'tibofatura' ),
		'failed'   => __( 'Failed', 'tibofatura' ),
		'expired'  => __( 'Your session has expired. Reload the page and try again.', 'tibofatura' ),
		'filter'   => __( 'Filter', 'tibofatura' ),
		'free'     => __( 'Free', 'tibofatura' ),
		/* translators: {n} is replaced with a percentage number. Keep {n}. */
		'full'     => __( '{n}% full', 'tibofatura' ),
		'hold'     => __( 'Press and hold to confirm', 'tibofatura' ),
		'j_calc'   => __( 'estimating…', 'tibofatura' ),
		'j_cancel' => __( 'Cancelled', 'tibofatura' ),
		'j_cd'     => __( 'Job cancelled', 'tibofatura' ),
		'j_cok'    => __( 'Cancel job', 'tibofatura' ),
		'j_cq'     => __( 'Cancel this job?', 'tibofatura' ),
		'j_ct'     => __( 'Work already done is kept. You can start again later.', 'tibofatura' ),
		'j_done'   => __( 'Completed', 'tibofatura' ),
		'j_err'    => __( 'Stopped with an error', 'tibofatura' ),
		/* translators: %s: remaining time, e.g. "12 s". */
		'j_eta'    => __( '~%s left', 'tibofatura' ),
		'j_idle'   => __( 'Ready', 'tibofatura' ),
		'j_keep'   => __( 'Keep running', 'tibofatura' ),
		'j_log'    => __( 'Nothing yet. Each item appears here as it is processed.', 'tibofatura' ),
		'j_pause'  => __( 'Paused', 'tibofatura' ),
		'j_run'    => __( 'Running', 'tibofatura' ),
		'j_wait'   => __( 'waiting', 'tibofatura' ),
		'min'      => __( 'min', 'tibofatura' ),
		'sec'      => __( 's', 'tibofatura' ),
		'next'     => __( 'Next page', 'tibofatura' ),
		'prev'     => __( 'Previous page', 'tibofatura' ),
		'none'     => __( 'Nothing here yet', 'tibofatura' ),
		'nores'    => __( 'No results', 'tibofatura' ),
		'noresx'   => __( 'No records match this search.', 'tibofatura' ),
		'notice'   => __( 'Notice', 'tibofatura' ),
		'ok'       => __( 'Confirm', 'tibofatura' ),
		'okay'     => __( 'OK', 'tibofatura' ),
		'p_move'   => __( 'move', 'tibofatura' ),
		'p_open'   => __( 'open', 'tibofatura' ),
		'p_ph'     => __( 'Search pages and settings', 'tibofatura' ),
		'pause'    => __( 'Pause', 'tibofatura' ),
		'resume'   => __( 'Resume', 'tibofatura' ),
		'restart'  => __( 'Run again', 'tibofatura' ),
		'start'    => __( 'Start', 'tibofatura' ),
		'rmf'      => __( 'Remove filter', 'tibofatura' ),
		'search'   => __( 'Search', 'tibofatura' ),
		'sel'      => __( 'Select', 'tibofatura' ),
		'selall'   => __( 'Select all', 'tibofatura' ),
		'selected' => __( 'selected', 'tibofatura' ),
		'sure'     => __( 'Are you sure?', 'tibofatura' ),
		/* translators: 1: warning count, 2: problem count, 3: days without data. */
		'trk'      => __( '%1$s warnings, %2$s problems, %3$s days without data', 'tibofatura' ),
		/* translators: %s: word the user must type. */
		'typeword' => __( 'Type %s to confirm', 'tibofatura' ),
		'v_email'  => __( 'Valid address', 'tibofatura' ),
		'v_email2' => __( 'The address looks incomplete', 'tibofatura' ),
		'v_host'   => __( 'Looks right', 'tibofatura' ),
		'v_host2'  => __( 'Enter a server name such as smtp.example.com', 'tibofatura' ),
		'v_port'   => __( 'Common SMTP port', 'tibofatura' ),
		'v_port2'  => __( 'Valid, but check that your provider uses it', 'tibofatura' ),
		'v_port3'  => __( 'Enter a number between 1 and 65535', 'tibofatura' ),
		'v_req'    => __( 'This field is required', 'tibofatura' ),
	);
}

/**
 * Sunucudan gelen tek seferlik bildirimi kit toast'ı olarak yazdır.
 *
 * @param string $type  ok, er, wa, in.
 * @param string $title Başlık.
 * @param string $text  Açıklama.
 */
function tibofatura_wtk_toast( $type, $title, $text = '' ) {
	echo '<span hidden data-wtk-toast="' . esc_attr( $type . '|' . $title . '|' . $text ) . '"></span>';
}

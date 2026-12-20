<?php
/**
 * Araçlar: günlük (hata kaydı), ayar yedeği (dışa / içe aktarma) ve fatura kayıtlarının dışa aktarımı.
 *
 * Kaldırırken siparişlerdeki fatura bilgileri silinmez (yasal kayıttır); yalnız ayarlar ve günlük silinir.
 *
 * @package TiboFatura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Günlük düzeyleri (küçük sayı = daha önemli).
 *
 * @return array
 */
function tibofatura_log_levels() {
	return array(
		'error'   => 0,
		'warning' => 1,
		'info'    => 2,
		'debug'   => 3,
	);
}

/**
 * Metindeki şifre, anahtar ve belirteçleri gizle.
 *
 * @param string $s Metin.
 * @return string
 */
function tibofatura_redact( $s ) {
	$s = preg_replace( '/\b(Bearer|Basic)\s+[A-Za-z0-9._~+\/=-]+/i', '$1 ***', (string) $s );
	return (string) preg_replace( '/("?[a-z_]*(?:password|passwd|secret|token|api_?key|_key)"?\s*[:=]\s*"?)[^"&,\s}]+/i', '$1***', $s );
}

/**
 * Günlüğe yaz (son 200 kayıt saklanır; ayrıca WooCommerce → Durum → Günlükler, kaynak "tibofatura").
 *
 * @param string $level    error|warning|info|debug.
 * @param string $msg      İleti.
 * @param int    $order_id Sipariş (varsa).
 */
function tibofatura_log( $level, $msg, $order_id = 0 ) {
	$lv    = tibofatura_log_levels();
	$level = isset( $lv[ $level ] ) ? $level : 'info';
	$msg   = tibofatura_redact( $msg );
	$min   = (string) tibofatura_opt( 'log_level' );
	if ( $lv[ $level ] > ( isset( $lv[ $min ] ) ? $lv[ $min ] : 1 ) ) {
		return;
	}
	if ( function_exists( 'wc_get_logger' ) ) {
		wc_get_logger()->log( $level, $msg . ( $order_id ? ' (#' . (int) $order_id . ')' : '' ), array( 'source' => 'tibofatura' ) );
	}
	$log   = (array) get_option( 'tibofatura_log', array() );
	$log[] = array( 't' => time(), 'l' => $level, 'm' => $msg, 'o' => (int) $order_id );
	update_option( 'tibofatura_log', array_slice( $log, -200 ), false );
}

/**
 * JSON dosyası indir.
 *
 * @param mixed  $data Veri.
 * @param string $name Dosya adı.
 */
function tibofatura_send_json_file( $data, $name ) {
	nocache_headers();
	header( 'Content-Type: application/json; charset=UTF-8' );
	header( 'Content-Disposition: attachment; filename="' . sanitize_file_name( $name ) . '"' );
	echo wp_json_encode( $data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
	exit;
}

/**
 * CSV hücresi: Excel formül enjeksiyonuna karşı korunur, ; ayraç için tırnaklanır.
 *
 * @param mixed $v Değer.
 * @return string
 */
function tibofatura_csv_cell( $v ) {
	$v = str_replace( array( "\r\n", "\r", "\n" ), ' ', (string) $v );
	if ( '' !== $v && in_array( $v[0], array( '=', '+', '-', '@', "\t" ), true ) && ! is_numeric( $v ) ) {
		$v = "'" . $v;
	}
	return '"' . str_replace( '"', '""', $v ) . '"';
}

/**
 * CSV'yi indirme olarak gönder.
 *
 * @param string $csv  İçerik.
 * @param string $name Dosya adı.
 */
function tibofatura_send_csv( $csv, $name ) {
	nocache_headers();
	header( 'Content-Type: text/csv; charset=UTF-8' );
	header( 'Content-Disposition: attachment; filename="' . sanitize_file_name( $name ) . '"' );
	echo $csv; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSV dosyası; hücreler tibofatura_csv_cell ile hazırlandı.
	exit;
}

/**
 * Fatura kayıtları (fatura durumu olan tüm siparişler).
 *
 * @return array[]
 */
function tibofatura_records() {
	$ids  = wc_get_orders(
		array(
			'limit'        => 5000,
			'return'       => 'ids',
			'status'       => 'any',
			'meta_key'     => '_tibofatura_status', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_compare' => 'EXISTS',
			'orderby'      => 'ID',
			'order'        => 'ASC',
		)
	);
	$rows = array();
	foreach ( $ids as $id ) {
		$o = wc_get_order( $id );
		if ( ! $o ) {
			continue;
		}
		$i      = tibofatura_invoice( $o );
		$d      = (int) $o->get_meta( '_tibofatura_date' );
		$rows[] = apply_filters(
			'tibofatura_record',
			array(
				'order_id'       => $o->get_id(),
				'order_number'   => $o->get_order_number(),
				'order_date'     => $o->get_date_created() ? $o->get_date_created()->date( 'Y-m-d H:i' ) : '',
				'order_status'   => $o->get_status(),
				'invoice_status' => $i['status'],
				'invoice_number' => $i['number'],
				'invoice_url'    => $i['url'],
				'invoice_date'   => $d ? wp_date( 'Y-m-d H:i', $d ) : '',
			),
			$o
		);
	}
	return $rows;
}

add_action(
	'admin_post_tibofatura_backup',
	function () {
		check_admin_referer( 'tibofatura_backup' );
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'tibofatura' ) );
		}
		$what = isset( $_POST['what'] ) ? sanitize_key( wp_unslash( $_POST['what'] ) ) : '';
		if ( 'records_csv' === $what || 'records_json' === $what ) {
			$rows = tibofatura_records();
			tibofatura_log( 'info', sprintf( /* translators: %d: kayıt sayısı */ __( 'Invoice records exported (%d).', 'tibofatura' ), count( $rows ) ) );
			if ( 'records_json' === $what ) {
				tibofatura_send_json_file( $rows, 'tibofatura-kayitlar-' . wp_date( 'Y-m-d' ) . '.json' );
			}
			$out = "\xEF\xBB\xBF";
			foreach ( array_merge( $rows ? array( array_keys( $rows[0] ) ) : array(), $rows ) as $r ) {
				$out .= implode( ';', array_map( 'tibofatura_csv_cell', $r ) ) . "\r\n";
			}
			tibofatura_send_csv( $out, 'tibofatura-kayitlar-' . wp_date( 'Y-m-d' ) . '.csv' );
		}
		$data = apply_filters(
			'tibofatura_settings_export',
			array(
				'plugin'   => 'tibofatura',
				'version'  => TIBOFATURA_VERSION,
				'created'  => gmdate( 'c' ),
				'settings' => (array) get_option( 'tibofatura_settings', array() ),
			),
			! empty( $_POST['secrets'] )
		);
		tibofatura_log( 'info', __( 'Settings exported.', 'tibofatura' ) );
		tibofatura_send_json_file( $data, 'tibofatura-ayarlar-' . wp_date( 'Y-m-d' ) . '.json' );
	}
);

/**
 * Ayar yedeğini içe aktar.
 *
 * @param array $data Çözülmüş JSON.
 * @return true|WP_Error
 */
function tibofatura_import_settings( $data ) {
	if ( ! is_array( $data ) || ! isset( $data['plugin'], $data['settings'] ) || 'tibofatura' !== $data['plugin'] || ! is_array( $data['settings'] ) ) {
		return new WP_Error( 'tibofatura_import', __( 'This is not a TiboFatura settings file.', 'tibofatura' ) );
	}
	$o  = wp_parse_args( (array) get_option( 'tibofatura_settings', array() ), tibofatura_defaults() );
	$in = map_deep( array_intersect_key( $data['settings'], tibofatura_defaults() ), 'sanitize_text_field' );
	foreach ( $in as $k => $v ) {
		$o[ $k ] = is_int( tibofatura_defaults()[ $k ] ) ? absint( $v ) : $v;
	}
	$o['color']     = sanitize_hex_color( $o['color'] ) ? $o['color'] : '#0f766e';
	$o['log_level'] = isset( tibofatura_log_levels()[ $o['log_level'] ] ) ? $o['log_level'] : 'warning';
	update_option( 'tibofatura_settings', $o, false );
	do_action( 'tibofatura_settings_import', $data );
	tibofatura_log( 'info', __( 'Settings restored.', 'tibofatura' ) );
	return true;
}

add_action(
	'admin_post_tibofatura_restore',
	function () {
		check_admin_referer( 'tibofatura_restore' );
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'tibofatura' ) );
		}
		$f = isset( $_FILES['file']['tmp_name'] ) ? sanitize_text_field( wp_unslash( $_FILES['file']['tmp_name'] ) ) : '';
		$r = new WP_Error( 'tibofatura_import', __( 'Choose a settings file (.json) first.', 'tibofatura' ) );
		if ( $f && is_uploaded_file( $f ) && filesize( $f ) < 1048576 ) {
			$r = tibofatura_import_settings( json_decode( (string) file_get_contents( $f ), true ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- yüklenen geçici dosya.
		}
		if ( is_wp_error( $r ) ) {
			tibofatura_log( 'warning', __( 'Settings restore failed:', 'tibofatura' ) . ' ' . $r->get_error_message() );
		}
		$m = is_wp_error( $r ) ? $r->get_error_message() : __( 'Settings restored.', 'tibofatura' );
		wp_safe_redirect( add_query_arg( array( 'page' => 'tibofatura', 'tab' => 'tools', 'tibofatura_msg' => rawurlencode( $m ), 'tibofatura_t' => is_wp_error( $r ) ? 'er' : 'ok' ), admin_url( 'admin.php' ) ) );
		exit;
	}
);

add_action(
	'admin_post_tibofatura_log_clear',
	function () {
		check_admin_referer( 'tibofatura_log_clear' );
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'tibofatura' ) );
		}
		delete_option( 'tibofatura_log' );
		wp_safe_redirect( add_query_arg( array( 'page' => 'tibofatura', 'tab' => 'tools', 'tibofatura_msg' => rawurlencode( __( 'Log cleared.', 'tibofatura' ) ) ), admin_url( 'admin.php' ) ) );
		exit;
	}
);

/**
 * Araçlar sekmesi.
 */
function tibofatura_tab_tools() {
	$post = esc_url( admin_url( 'admin-post.php' ) );
	echo '<section class="tibofatura-ui-card"><header><h2>' . esc_html__( 'Settings backup', 'tibofatura' ) . '</h2><p>' . esc_html__( 'Download your settings as a file and restore them later or on another site.', 'tibofatura' ) . '</p></header>';
	echo '<form method="post" action="' . $post . '">'; // phpcs:ignore WordPress.Security.EscapeOutput
	wp_nonce_field( 'tibofatura_backup' );
	echo '<input type="hidden" name="action" value="tibofatura_backup"><input type="hidden" name="what" value="settings">';
	do_action( 'tibofatura_backup_fields' );
	echo '<p><button type="submit" class="tibofatura-ui-btn is-primary">' . esc_html__( 'Download settings', 'tibofatura' ) . '</button></p></form>';
	echo '<form method="post" enctype="multipart/form-data" action="' . $post . '" data-wtk-confirm="' . esc_attr__( 'Your current TiboFatura settings will be replaced with the ones in the file.', 'tibofatura' ) . '" data-wtk-title="' . esc_attr__( 'Restore settings?', 'tibofatura' ) . '" data-wtk-ok="' . esc_attr__( 'Restore', 'tibofatura' ) . '">'; // phpcs:ignore WordPress.Security.EscapeOutput
	wp_nonce_field( 'tibofatura_restore' );
	echo '<input type="hidden" name="action" value="tibofatura_restore"><div class="tibofatura-ui-grid"><div class="tibofatura-ui-field"><label for="tibofatura_restore_file">' . esc_html__( 'Settings file (.json)', 'tibofatura' ) . '</label><input type="file" id="tibofatura_restore_file" name="file" accept=".json,application/json"></div></div><p><button type="submit" class="tibofatura-ui-btn">' . esc_html__( 'Restore settings', 'tibofatura' ) . '</button></p></form></section>';

	echo '<section class="tibofatura-ui-card"><header><h2>' . esc_html__( 'Invoice records', 'tibofatura' ) . '</h2><p>' . esc_html__( 'Order, invoice number, status, link and dates of every invoiced order. Invoice details stay on the orders even if the plugin is deleted, because they are legal records.', 'tibofatura' ) . '</p></header><form method="post" action="' . $post . '">'; // phpcs:ignore WordPress.Security.EscapeOutput
	wp_nonce_field( 'tibofatura_backup' );
	echo '<input type="hidden" name="action" value="tibofatura_backup"><p><button type="submit" name="what" value="records_csv" class="tibofatura-ui-btn is-primary">' . esc_html__( 'Download CSV', 'tibofatura' ) . '</button> <button type="submit" name="what" value="records_json" class="tibofatura-ui-btn">' . esc_html__( 'Download JSON', 'tibofatura' ) . '</button></p></form></section>';

	$log    = array_reverse( (array) get_option( 'tibofatura_log', array() ) );
	$labels = array(
		'error'   => __( 'Error', 'tibofatura' ),
		'warning' => __( 'Warning', 'tibofatura' ),
		'info'    => __( 'Info', 'tibofatura' ),
		'debug'   => __( 'Debug', 'tibofatura' ),
	);
	echo '<section class="tibofatura-ui-card"><header><h2>' . esc_html__( 'Log', 'tibofatura' ) . '</h2><p>' . esc_html__( 'The last 200 entries. Passwords and API keys are hidden. The same entries are also in WooCommerce → Status → Logs (source "tibofatura").', 'tibofatura' ) . '</p></header>';
	if ( ! $log ) {
		echo '<p>' . esc_html__( 'No entries yet.', 'tibofatura' ) . '</p></section>';
		return;
	}
	echo '<table class="tibofatura-ui-table"><thead><tr><th>' . esc_html__( 'Date', 'tibofatura' ) . '</th><th>' . esc_html__( 'Level', 'tibofatura' ) . '</th><th>' . esc_html__( 'Order', 'tibofatura' ) . '</th><th>' . esc_html__( 'Message', 'tibofatura' ) . '</th></tr></thead><tbody>';
	foreach ( array_slice( $log, 0, 100 ) as $e ) {
		$o = ! empty( $e['o'] ) ? wc_get_order( (int) $e['o'] ) : null;
		echo '<tr><td>' . esc_html( wp_date( 'Y-m-d H:i:s', (int) $e['t'] ) ) . '</td><td>' . esc_html( isset( $labels[ $e['l'] ] ) ? $labels[ $e['l'] ] : $e['l'] ) . '</td><td>' . ( $o ? '<a href="' . esc_url( $o->get_edit_order_url() ) . '">#' . esc_html( $o->get_order_number() ) . '</a>' : '' ) . '</td><td>' . esc_html( $e['m'] ) . '</td></tr>';
	}
	echo '</tbody></table><p><a class="tibofatura-ui-btn" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=tibofatura_log_clear' ), 'tibofatura_log_clear' ) ) . '" data-wtk-title="' . esc_attr__( 'Clear the log?', 'tibofatura' ) . '" data-wtk-confirm="' . esc_attr__( 'All log entries are deleted. This cannot be undone.', 'tibofatura' ) . '" data-wtk-ok="' . esc_attr__( 'Clear log', 'tibofatura' ) . '">' . esc_html__( 'Clear log', 'tibofatura' ) . '</a></p></section>';
}

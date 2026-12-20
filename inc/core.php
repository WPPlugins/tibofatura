<?php
/**
 * Ayarlar, doğrulama ve sipariş fatura verisi.
 *
 * Sipariş meta alanları: _tibofatura_type (bireysel|kurumsal), _tibofatura_tckn, _tibofatura_company, _tibofatura_tax_office, _tibofatura_vkn,
 * _tibofatura_status (bekliyor|kesildi|iptal), _tibofatura_number, _tibofatura_url, _tibofatura_date.
 *
 * @package TiboFatura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Varsayılan ayarlar.
 *
 * @return array
 */
function tibofatura_defaults() {
	return array(
		'fields'       => 1,
		'tckn_require' => 0,
		'tckn_limit'   => 0,
		'email_info'   => 1,
		'seller_name'  => get_bloginfo( 'name' ),
		'seller_vkn'   => '',
		'seller_office' => '',
		'seller_addr'  => '',
		'seller_phone' => '',
		'seller_email' => get_option( 'admin_email' ),
		'logo'         => 0,
		'email'        => 1,
		'account'      => 1,
		'color'        => '#0f766e',
		'log_level'    => 'warning',
	);
}

/**
 * Ayar.
 *
 * @param string $k Anahtar.
 * @return mixed
 */
function tibofatura_opt( $k ) {
	$o = wp_parse_args( (array) get_option( 'tibofatura_settings', array() ), tibofatura_defaults() );
	return isset( $o[ $k ] ) ? $o[ $k ] : null;
}

/**
 * TC kimlik numarası algoritma doğrulaması.
 *
 * @param string $n Numara.
 * @return bool
 */
function tibofatura_valid_tckn( $n ) {
	$n = preg_replace( '/\D/', '', (string) $n );
	if ( 11 !== strlen( $n ) || '0' === $n[0] ) {
		return false;
	}
	$d   = array_map( 'intval', str_split( $n ) );
	$odd = $d[0] + $d[2] + $d[4] + $d[6] + $d[8];
	$eve = $d[1] + $d[3] + $d[5] + $d[7];
	if ( ( ( $odd * 7 - $eve ) % 10 + 10 ) % 10 !== $d[9] ) {
		return false;
	}
	return array_sum( array_slice( $d, 0, 10 ) ) % 10 === $d[10];
}

/**
 * Vergi kimlik numarası doğrulaması (10 hane, GİB algoritması).
 *
 * @param string $n Numara.
 * @return bool
 */
function tibofatura_valid_vkn( $n ) {
	$n = preg_replace( '/\D/', '', (string) $n );
	if ( 10 !== strlen( $n ) ) {
		return false;
	}
	$sum = 0;
	for ( $i = 0; $i < 9; $i++ ) {
		$t = ( (int) $n[ $i ] + 9 - $i ) % 10;
		$p = ( $t * pow( 2, 9 - $i ) ) % 9;
		if ( 0 !== $t && 0 === $p ) {
			$p = 9;
		}
		$sum += $p;
	}
	return ( ( 10 - $sum % 10 ) % 10 ) === (int) $n[9];
}

/**
 * Siparişin fatura bilgisi.
 *
 * @param WC_Order $order Sipariş.
 * @return array
 */
function tibofatura_invoice( $order ) {
	$g = function ( $k ) use ( $order ) {
		return (string) $order->get_meta( '_tibofatura_' . $k );
	};
	return array(
		'type'   => 'kurumsal' === $g( 'type' ) ? 'kurumsal' : 'bireysel',
		'tckn'   => $g( 'tckn' ),
		'company' => $g( 'company' ),
		'office' => $g( 'tax_office' ),
		'vkn'    => $g( 'vkn' ),
		'status' => in_array( $g( 'status' ), array( 'kesildi', 'iptal' ), true ) ? $g( 'status' ) : 'bekliyor',
		'number' => $g( 'number' ),
		'url'    => $g( 'url' ),
		'date'   => (int) $g( 'date' ),
	);
}

/**
 * Faturalanacak sipariş durumları: ödenmiş siparişler (kargoya verildi gibi eklenti durumları dahil).
 *
 * @return string[]
 */
function tibofatura_order_statuses() {
	$st = array( 'processing', 'completed', 'on-hold' );
	if ( function_exists( 'wc_get_is_paid_statuses' ) ) {
		$st = array_merge( $st, (array) wc_get_is_paid_statuses() );
	}
	if ( function_exists( 'wc_get_order_statuses' ) && isset( wc_get_order_statuses()['wc-tibokargo-shipped'] ) ) {
		$st[] = 'tibokargo-shipped';
	}
	return array_values( array_unique( $st ) );
}

/**
 * Durum adları.
 *
 * @return array
 */
function tibofatura_statuses() {
	return array(
		'bekliyor' => __( 'Not issued', 'tibofatura' ),
		'kesildi'  => __( 'Issued', 'tibofatura' ),
		'iptal'    => __( 'Cancelled', 'tibofatura' ),
	);
}

/**
 * Faturayı kesildi olarak işaretle (Pro entegrasyonları da bunu kullanır).
 *
 * @param WC_Order $order  Sipariş.
 * @param string   $number Fatura no.
 * @param string   $url    PDF / görüntüleme adresi.
 * @param bool     $notify Müşteriye e-posta.
 */
function tibofatura_mark_issued( $order, $number, $url = '', $notify = true ) {
	$first = 'kesildi' !== tibofatura_invoice( $order )['status'];
	$order->update_meta_data( '_tibofatura_status', 'kesildi' );
	$order->update_meta_data( '_tibofatura_number', sanitize_text_field( $number ) );
	$order->update_meta_data( '_tibofatura_url', esc_url_raw( $url ) );
	$order->update_meta_data( '_tibofatura_date', time() );
	$order->save();
	/* translators: %s: fatura no */
	$order->add_order_note( sprintf( __( 'Invoice issued: %s', 'tibofatura' ), $number ) );
	if ( $first && $notify && $url && tibofatura_opt( 'email' ) ) {
		tibofatura_send_invoice_email( $order );
	}
	do_action( 'tibofatura_invoice_issued', $order );
}

/**
 * "Faturanız hazır" e-postası.
 *
 * @param WC_Order $order Sipariş.
 */
function tibofatura_send_invoice_email( $order ) {
	$inv = tibofatura_invoice( $order );
	if ( ! $inv['url'] ) {
		return;
	}
	$color = sanitize_hex_color( tibofatura_opt( 'color' ) ) ? tibofatura_opt( 'color' ) : '#0f766e';
	$mailer = WC()->mailer();
	/* translators: %s: sipariş no */
	$head = sprintf( __( 'Your invoice for order #%s', 'tibofatura' ), $order->get_order_number() );
	$body = '<p>' . esc_html__( 'Your invoice is ready. You can view and download it with the button below.', 'tibofatura' ) . '</p>';
	$body .= '<table role="presentation" style="margin:18px 0;background:#f6f7fb;border-radius:10px;width:100%"><tr><td style="padding:14px 18px"><div style="font-size:12px;color:#6b7280">' . esc_html__( 'Invoice number', 'tibofatura' ) . '</div><div style="font-size:18px;font-weight:700">' . esc_html( $inv['number'] ) . '</div></td></tr></table>';
	$body .= '<p><a href="' . esc_url( $inv['url'] ) . '" style="display:inline-block;padding:13px 26px;border-radius:10px;background:' . esc_attr( $color ) . ';color:#fff;text-decoration:none;font-weight:700">' . esc_html__( 'View invoice', 'tibofatura' ) . '</a></p>';
	if ( ! $mailer->send( $order->get_billing_email(), $head, $mailer->wrap_message( $head, $body ), array( 'Content-Type: text/html; charset=UTF-8' ) ) && function_exists( 'tibofatura_log' ) ) {
		tibofatura_log( 'error', __( 'The "invoice is ready" email could not be sent. Check your site email settings.', 'tibofatura' ), $order->get_id() );
	}
}

/**
 * Pro yüklü mü?
 *
 * @return bool
 */
function tibofatura_is_pro() {
	return (bool) apply_filters( 'tibofatura_is_pro', false );
}

/**
 * Pro tanıtım adresi.
 *
 * @param string $from Kaynak.
 * @return string
 */
function tibofatura_pro_url( $from = '' ) {
	return 'https://webtibo.com/eklentiler/tibofatura/?utm_source=plugin&utm_medium=' . rawurlencode( $from );
}

/**
 * One-time migration from the plugin's former short prefix (options, order meta in posts and HPOS tables).
 */
function tibofatura_migrate_legacy() {
	if ( get_option( 'tibofatura_legacy_migrated' ) ) {
		return;
	}
	global $wpdb;
	$legacy = 't' . 'fa';
	$old    = get_option( $legacy . '_settings', null );
	// Only take over the old option when it is clearly ours (has our own setting keys).
	if ( is_array( $old ) && array_intersect_key( $old, tibofatura_defaults() ) ) {
		update_option( 'tibofatura_settings', $old, false );
		delete_option( $legacy . '_settings' );
	}
	$from  = '_' . $legacy . '_';
	// Only our own meta keys are renamed, never anything else starting with the old prefix.
	$keys  = array( 'company', 'date', 'number', 'status', 'tax_office', 'tckn', 'type', 'url', 'vkn' );
	$param = $legacy . '_pdf=';
	// phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter -- table names come from $wpdb.
	$tables = array( $wpdb->postmeta );
	$hpos   = $wpdb->prefix . 'wc_orders_meta';
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $hpos ) ) === $hpos ) {
		$tables[] = $hpos;
	}
	foreach ( $tables as $t ) {
		foreach ( $keys as $k ) {
			$wpdb->query( $wpdb->prepare( "UPDATE {$t} SET meta_key = %s WHERE meta_key = %s", '_tibofatura_' . $k, $from . $k ) );
		}
		$wpdb->query( $wpdb->prepare( "UPDATE {$t} SET meta_value = REPLACE( meta_value, %s, %s ) WHERE meta_key = %s AND meta_value LIKE %s", $param, 'tibofatura_pdf=', '_tibofatura_url', '%' . $wpdb->esc_like( $param ) . '%' ) );
	}
	// phpcs:enable
	if ( function_exists( 'wp_cache_flush_group' ) && wp_cache_supports( 'flush_group' ) ) {
		wp_cache_flush_group( 'orders' );
	}
	update_option( 'tibofatura_legacy_migrated', 1, false );
}
add_action( 'plugins_loaded', 'tibofatura_migrate_legacy', 5 );

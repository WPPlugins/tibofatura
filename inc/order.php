<?php
/**
 * Sipariş ekranı: fatura kutusu (bilgiler, durum, fatura no, bağlantı), sipariş listesinde "Fatura" sütunu.
 *
 * @package TiboFatura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'add_meta_boxes',
	function () {
		$screen = function_exists( 'wc_get_page_screen_id' ) ? wc_get_page_screen_id( 'shop-order' ) : 'shop_order';
		foreach ( array_unique( array( $screen, 'shop_order' ) ) as $s ) {
			add_meta_box( 'tibofatura-box', __( 'Invoice', 'tibofatura' ), 'tibofatura_order_box', $s, 'side', 'high' );
		}
	}
);

/**
 * Kutu.
 *
 * @param WP_Post|WC_Order $obj Sipariş.
 */
function tibofatura_order_box( $obj ) {
	$order = $obj instanceof WC_Order ? $obj : wc_get_order( $obj->ID );
	if ( ! $order ) {
		return;
	}
	$i = tibofatura_invoice( $order );
	wp_nonce_field( 'tibofatura_save', 'tibofatura_nonce' );
	echo '<div class="tibofatura-ob">';
	echo '<p class="tibofatura-ob-who"><b>' . esc_html( 'kurumsal' === $i['type'] ? __( 'Company', 'tibofatura' ) : __( 'Individual', 'tibofatura' ) ) . '</b><br>';
	if ( 'kurumsal' === $i['type'] ) {
		echo esc_html( $i['company'] ) . '<br>' . esc_html( $i['office'] ) . ' · <code>' . esc_html( $i['vkn'] ) . '</code>';
	} else {
		echo esc_html( $order->get_formatted_billing_full_name() ) . ( $i['tckn'] ? '<br><code>' . esc_html( $i['tckn'] ) . '</code>' : '' );
	}
	echo '</p><p><label for="tibofatura_status">' . esc_html__( 'Status', 'tibofatura' ) . '</label><select id="tibofatura_status" name="tibofatura_status" class="widefat">';
	foreach ( tibofatura_statuses() as $k => $l ) {
		echo '<option value="' . esc_attr( $k ) . '"' . selected( $i['status'], $k, false ) . '>' . esc_html( $l ) . '</option>';
	}
	echo '</select></p><p><label for="tibofatura_number">' . esc_html__( 'Invoice number', 'tibofatura' ) . '</label><input type="text" id="tibofatura_number" name="tibofatura_number" class="widefat" value="' . esc_attr( $i['number'] ) . '"></p>';
	echo '<p><label for="tibofatura_url">' . esc_html__( 'Invoice link (PDF / e-Archive view)', 'tibofatura' ) . '</label><input type="url" id="tibofatura_url" name="tibofatura_url" class="widefat" value="' . esc_attr( $i['url'] ) . '" placeholder="https://"></p>';
	echo '<p><a class="button" target="_blank" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=tibofatura_proforma&order=' . $order->get_id() ), 'tibofatura_proforma_' . $order->get_id() ) ) . '">' . esc_html__( 'Print proforma', 'tibofatura' ) . '</a></p>';
	do_action( 'tibofatura_order_box_after', $order, $i );
	echo '</div>';
}

/**
 * Kaydet.
 *
 * @param int $id Sipariş.
 */
function tibofatura_order_save( $id ) {
	if ( ! isset( $_POST['tibofatura_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tibofatura_nonce'] ) ), 'tibofatura_save' ) || ! current_user_can( 'edit_shop_orders' ) ) {
		return;
	}
	$order = wc_get_order( $id );
	if ( ! $order ) {
		return;
	}
	$st  = isset( $_POST['tibofatura_status'] ) ? sanitize_key( wp_unslash( $_POST['tibofatura_status'] ) ) : 'bekliyor';
	$no  = isset( $_POST['tibofatura_number'] ) ? sanitize_text_field( wp_unslash( $_POST['tibofatura_number'] ) ) : '';
	$url = isset( $_POST['tibofatura_url'] ) ? esc_url_raw( wp_unslash( $_POST['tibofatura_url'] ) ) : '';
	if ( 'kesildi' === $st && '' !== $no ) {
		$prev = tibofatura_invoice( $order );
		if ( 'kesildi' !== $prev['status'] || $prev['url'] !== $url || $prev['number'] !== $no ) {
			tibofatura_mark_issued( $order, $no, $url, 'kesildi' !== $prev['status'] || ( ! $prev['url'] && $url ) );
		}
		return;
	}
	$order->update_meta_data( '_tibofatura_status', isset( tibofatura_statuses()[ $st ] ) ? $st : 'bekliyor' );
	$order->update_meta_data( '_tibofatura_number', $no );
	$order->update_meta_data( '_tibofatura_url', $url );
	$order->save();
}
add_action( 'woocommerce_process_shop_order_meta', 'tibofatura_order_save', 30 );

/**
 * Sipariş listesi sütunu.
 *
 * @param array $c Sütunlar.
 * @return array
 */
function tibofatura_cols( $c ) {
	$o = array();
	foreach ( $c as $k => $v ) {
		$o[ $k ] = $v;
		if ( 'order_status' === $k ) {
			$o['tibofatura'] = __( 'Invoice', 'tibofatura' );
		}
	}
	return $o;
}
add_filter( 'manage_woocommerce_page_wc-orders_columns', 'tibofatura_cols', 30 );
add_filter( 'manage_edit-shop_order_columns', 'tibofatura_cols', 30 );

/**
 * Sütun içeriği.
 *
 * @param string       $col   Sütun.
 * @param WC_Order|int $order Sipariş.
 */
function tibofatura_col( $col, $order ) {
	if ( 'tibofatura' !== $col ) {
		return;
	}
	$order = is_object( $order ) ? $order : wc_get_order( $order );
	if ( ! $order ) {
		return;
	}
	$i = tibofatura_invoice( $order );
	$c = array( 'bekliyor' => '#b45309', 'kesildi' => '#047857', 'iptal' => '#6b7280' );
	echo '<span style="display:inline-flex;align-items:center;gap:6px"><i style="width:8px;height:8px;border-radius:50%;background:' . esc_attr( $c[ $i['status'] ] ) . '"></i>' . esc_html( $i['number'] ? $i['number'] : tibofatura_statuses()[ $i['status'] ] ) . '</span>';
	echo '<br><small style="color:#6b7280">' . esc_html( 'kurumsal' === $i['type'] ? __( 'Company', 'tibofatura' ) : __( 'Individual', 'tibofatura' ) ) . '</small>';
}
add_action( 'manage_woocommerce_page_wc-orders_custom_column', 'tibofatura_col', 10, 2 );
add_action(
	'manage_shop_order_posts_custom_column',
	function ( $col, $id ) {
		tibofatura_col( $col, $id );
	},
	10,
	2
);

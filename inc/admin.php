<?php
/**
 * Yönetim: Panel (fatura bekleyenler), Ayarlar (satıcı bilgileri, ödeme alanları, e-posta), Pro.
 *
 * @package TiboFatura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/webtibo-others.php';
require_once __DIR__ . '/webtibo-theme.php';
require_once __DIR__ . '/wt-kit.php';

add_action(
	'admin_menu',
	function () {
		add_menu_page( 'TiboFatura', 'TiboFatura', 'edit_shop_orders', 'tibofatura', 'tibofatura_admin_page', 'data:image/svg+xml;base64,' . base64_encode( '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#a7aaad" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2h9l4 4v16l-3-2-3 2-3-2-3 2-1-1z"/><path d="M9 9h6M9 13h6M9 17h3"/></svg>' ), 56 ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions
	}
);

/**
 * Sekmeler.
 *
 * @return array
 */
function tibofatura_tabs() {
	$t = apply_filters(
		'tibofatura_admin_tabs',
		array(
			'panel'    => __( 'Overview', 'tibofatura' ),
			'settings' => __( 'Settings', 'tibofatura' ),
			'tools'    => __( 'Tools', 'tibofatura' ),
		)
	);
	if ( ! tibofatura_is_pro() ) {
		$t['pro'] = 'Pro';
	}
	return $t;
}

/**
 * Sekme simgeleri (daraltılmış kenar çubuğunda görünür).
 *
 * @return array
 */
function tibofatura_tab_icons() {
	return apply_filters(
		'tibofatura_tab_icons',
		array(
			'panel'    => 'M3 13h8V3H3zM13 21h8V11h-8zM3 21h8v-6H3zM13 9h8V3h-8z',
			'settings' => 'M4 7h10M18 7h2M4 17h4M12 17h8M16 5v4M10 15v4',
			'tools'    => 'M3 13h18v6H3zM5 13l3-8h8l3 8M7 16h.01',
			'parasut'  => 'M6 3h12v18l-3-2-3 2-3-2-3 2zM9 8h6M9 12h6M9 16h3',
			'pro'      => 'm12 3 2.8 5.7 6.2.9-4.5 4.4 1 6.2L12 17.3 6.5 20.2l1-6.2L3 9.6l6.2-.9z',
		)
	);
}

add_action(
	'admin_enqueue_scripts',
	function () {
		$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( 'wtbl_tibofatura-pro' === $page ) {
			// Pro lisans sayfası: onay pencereleri kitle açılır.
			tibofatura_wtk_enqueue();
			return;
		}
		if ( 'tibofatura' !== $page ) {
			return;
		}
		wp_enqueue_style( 'tibofatura-ui', TIBOFATURA_URL . 'assets/ui.css', array(), TIBOFATURA_VERSION );
		wp_add_inline_style( 'tibofatura-ui', '.tibofatura-logo{background:#0f766e}' );
		$tab = function ( $t ) {
			return admin_url( 'admin.php?page=tibofatura&tab=' . $t );
		};
		$ico = array(
			'panel'    => 'home',
			'settings' => 'sliders',
			'tools'    => 'hdd',
			'parasut'  => 'receipt',
			'pro'      => 'zap',
		);
		$pal = array();
		foreach ( tibofatura_tabs() as $k => $l ) {
			$pal[] = array( __( 'Pages', 'tibofatura' ), isset( $ico[ $k ] ) ? $ico[ $k ] : 'file', $l, $tab( $k ) );
		}
		$pal[] = array( __( 'Pages', 'tibofatura' ), 'list', __( 'Orders', 'tibofatura' ), admin_url( 'admin.php?page=wc-orders' ) );
		$pal[] = array( __( 'Settings', 'tibofatura' ), 'sliders', __( 'Individual / company invoice fields', 'tibofatura' ), $tab( 'settings' ) );
		$pal[] = array( __( 'Settings', 'tibofatura' ), 'user', __( 'Seller details (proforma)', 'tibofatura' ), $tab( 'settings' ) );
		$pal[] = array( __( 'Settings', 'tibofatura' ), 'mail', __( 'Email the customer when the invoice is ready', 'tibofatura' ), $tab( 'settings' ) );
		$pal[] = array( __( 'Settings', 'tibofatura' ), 'bug', __( 'Log level', 'tibofatura' ), $tab( 'settings' ) );
		$pal[] = array( __( 'Actions', 'tibofatura' ), 'download', __( 'Download settings', 'tibofatura' ), $tab( 'tools' ) );
		$pal[] = array( __( 'Actions', 'tibofatura' ), 'upload', __( 'Restore settings', 'tibofatura' ), $tab( 'tools' ) );
		$pal[] = array( __( 'Actions', 'tibofatura' ), 'file', __( 'Invoice records', 'tibofatura' ), $tab( 'tools' ) );
		tibofatura_wtk_enqueue( (array) apply_filters( 'tibofatura_palette', $pal ) );
		wp_enqueue_style( 'tibofatura-admin', TIBOFATURA_URL . 'assets/admin.css', array( 'tibofatura-ui', 'tibofatura-wt-kit' ), TIBOFATURA_VERSION );
		wp_enqueue_script( 'tibofatura-admin', TIBOFATURA_URL . 'assets/admin.js', array( 'tibofatura-wt-kit' ), TIBOFATURA_VERSION, true );
		wp_localize_script(
			'tibofatura-admin',
			'tibofaturaAdmin',
			array(
				'invoice'  => __( 'Invoice', 'tibofatura' ),
				'order'    => __( 'Order', 'tibofatura' ),
				'customer' => __( 'Customer', 'tibofatura' ),
				'type'     => __( 'Type', 'tibofatura' ),
				'total'    => __( 'Total', 'tibofatura' ),
				'status'   => __( 'Status', 'tibofatura' ),
				'date'     => __( 'Date', 'tibofatura' ),
				'ph'       => __( 'Search invoice no, order or customer', 'tibofatura' ),
				'empty'    => __( 'No invoices yet', 'tibofatura' ),
				'emptyx'   => __( 'Invoice details appear here after the first order.', 'tibofatura' ),
				'pick'     => __( 'Click an invoice in the list to preview it here.', 'tibofatura' ),
			)
		);
	}
);

/**
 * Sayfa.
 */
function tibofatura_admin_page() {
	$tabs = tibofatura_tabs();
	$tab  = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'panel'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$tab  = isset( $tabs[ $tab ] ) ? $tab : 'panel';
	$ico  = tibofatura_tab_icons();
	echo '<div class="wrap tibofatura-ui-wrap wt-k" data-wt-theme="' . esc_attr( webtibo_ui_theme() ) . '" data-wt-sound="' . esc_attr( function_exists( 'webtibo_ui_sound' ) ? webtibo_ui_sound() : 'off' ) . '"><h1 class="screen-reader-text">TiboFatura</h1><div class="tibofatura-ui-app wt-k-app"><aside class="tibofatura-ui-side"><div class="tibofatura-ui-brand"><span class="tibofatura-ui-logo tibofatura-logo wt-logo">'; webtibo_logo_svg( 'tibofatura' ); echo '</span><b>TiboFatura</b>' . ( tibofatura_is_pro() ? '<span class="tibofatura-ui-pro-badge">PRO</span>' : '' ) . '<small>v' . esc_html( TIBOFATURA_VERSION ) . '</small><button type="button" class="wt-k-colb" data-wtk-collapse></button></div>';
	echo '<button type="button" class="wt-k-cmdk" data-wtk-pal><svg data-wtk-i="search"></svg><span>' . esc_html__( 'Search settings or pages', 'tibofatura' ) . '</span><span class="wt-k-kbd">Ctrl K</span></button><nav class="tibofatura-ui-nav">';
	foreach ( $tabs as $k => $l ) {
		$d = isset( $ico[ $k ] ) ? $ico[ $k ] : 'M12 3v18M3 12h18';
		echo '<a class="' . ( $k === $tab ? 'is-on' : '' ) . ( 'pro' === $k ? ' is-pro' : '' ) . '" href="' . esc_url( admin_url( 'admin.php?page=tibofatura&tab=' . $k ) ) . '" title="' . esc_attr( $l ) . '"><svg class="tibofatura-ui-i" viewBox="0 0 24 24" aria-hidden="true"><path d="' . esc_attr( $d ) . '"/></svg><span>' . esc_html( $l ) . '</span></a>';
	}
	echo '</nav><div class="tibofatura-ui-side-foot">'; webtibo_ui_theme_switch(); if ( function_exists( 'webtibo_ui_sound_switch' ) ) { webtibo_ui_sound_switch(); } echo '<a href="' . esc_url( webtibo_others_url( 'tibofatura' ) ) . '">WebTibo</a> · <a href="https://webtibo.com/docs/tibofatura/" target="_blank" rel="noopener">' . esc_html__( 'Documentation', 'tibofatura' ) . '</a></div></aside><main class="tibofatura-ui-main"><header class="tibofatura-ui-head"><h2>' . esc_html( $tabs[ $tab ] ) . '</h2></header>';
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- yalnızca yönlendirme sonrası bildirim.
	if ( isset( $_GET['tibofatura_msg'] ) ) {
		$t = isset( $_GET['tibofatura_t'] ) ? sanitize_key( wp_unslash( $_GET['tibofatura_t'] ) ) : 'ok';
		$m = sanitize_text_field( wp_unslash( $_GET['tibofatura_msg'] ) );
		tibofatura_wtk_toast( in_array( $t, array( 'ok', 'er', 'wa', 'in' ), true ) ? $t : 'ok', 'er' === $t ? __( 'Failed', 'tibofatura' ) : __( 'Done', 'tibofatura' ), $m );
		echo '<noscript><div class="tibofatura-ui-note is-ok">' . esc_html( $m ) . '</div></noscript>';
	}
	// phpcs:enable
	tibofatura_moved_note();
	if ( 'panel' === $tab ) {
		tibofatura_tab_panel();
	} elseif ( 'settings' === $tab ) {
		tibofatura_tab_settings();
	} elseif ( 'tools' === $tab ) {
		tibofatura_tab_tools();
	} elseif ( 'pro' === $tab ) {
		tibofatura_pro_teaser();
	} else {
		do_action( 'tibofatura_admin_tab_' . $tab );
	}
	echo '</main></div></div>';
}

/**
 * 1.0.18'de Pro'ya geçen özellikler için bir kez kapatılabilen not (yalnız bu eklentinin ekranında).
 */
function tibofatura_moved_note() {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	if ( tibofatura_is_pro() ) {
		// Eski Pro'da aylık rapor da çalışmaz: kapatılamaz, Pro güncellenince kendiliğinden kalkar.
		if ( ! function_exists( 'tibofatura_pro_export_csv' ) ) {
			echo '<div class="tibofatura-ui-note is-warn"><p>' . esc_html__( 'The accountant CSV export, the order list bulk actions (export, proforma, mark as issued) and the monthly accountant report now need TiboFatura Pro 1.0.21 or later. Please update TiboFatura Pro. Your data and settings are kept.', 'tibofatura' ) . '</p></div>';
		}
		return;
	}
	$st = (string) get_option( 'tibofatura_moved_note', '' );
	if ( '' === $st ) {
		// Toplu "kesildi" işlemi numarasız ama tarihli kayıt bırakır; CSV indirme iz bırakmadığından kullanım buradan anlaşılır.
		$st = 'none';
		foreach ( wc_get_orders( array( 'limit' => 200, 'type' => 'shop_order', 'meta_key' => '_tibofatura_status', 'meta_value' => 'kesildi' ) ) as $o ) { // phpcs:ignore WordPress.DB.SlowDBQuery -- bir kez çalışır, sonuç saklanır.
			$i = tibofatura_invoice( $o );
			if ( '' === $i['number'] && $i['date'] ) {
				$st = 'show';
				break;
			}
		}
		update_option( 'tibofatura_moved_note', $st, false );
	}
	if ( 'show' !== $st ) {
		return;
	}
	$m = __( 'The accountant CSV export and the order list bulk actions (export, proforma, mark as issued) have moved to TiboFatura Pro. Your orders, invoice details and settings are kept, and Tools → Invoice records still exports all invoice records.', 'tibofatura' );
	echo '<div class="tibofatura-ui-note is-warn"><p>' . esc_html( $m ) . '</p><p><a class="tibofatura-ui-btn" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=tibofatura_note_off' ), 'tibofatura_note_off' ) ) . '">' . esc_html__( 'Dismiss', 'tibofatura' ) . '</a></p></div>';
}

add_action(
	'admin_post_tibofatura_note_off',
	function () {
		check_admin_referer( 'tibofatura_note_off' );
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'tibofatura' ) );
		}
		update_option( 'tibofatura_moved_note', 'off', false );
		wp_safe_redirect( admin_url( 'admin.php?page=tibofatura' ) );
		exit;
	}
);

/**
 * Paneldeki fatura listesi: tablo, süzgeç ve fiş önizlemesi için sipariş verisi.
 *
 * @param int $limit En çok sipariş.
 * @return array[]
 */
function tibofatura_panel_rows( $limit = 300 ) {
	$money = function ( $v, $o ) {
		return html_entity_decode( wp_strip_all_tags( wc_price( $v, array( 'currency' => $o->get_currency() ) ) ), ENT_QUOTES, 'UTF-8' );
	};
	$st     = tibofatura_statuses();
	$rows   = array();
	$orders = wc_get_orders(
		array(
			'limit'   => $limit,
			'status'  => apply_filters( 'tibofatura_export_order_statuses', tibofatura_order_statuses() ),
			'orderby' => 'date',
			'order'   => 'DESC',
			'type'    => 'shop_order',
		)
	);
	foreach ( $orders as $o ) {
		$i    = tibofatura_invoice( $o );
		$corp = 'kurumsal' === $i['type'];
		$name = $corp && $i['company'] ? $i['company'] : $o->get_formatted_billing_full_name();
		$date = $o->get_date_created();
		$items = array();
		foreach ( $o->get_items() as $it ) {
			$items[] = array( $it->get_name() . ' × ' . $it->get_quantity(), $money( $o->get_line_total( $it, false ), $o ) );
		}
		$tot = array( array( __( 'Subtotal', 'tibofatura' ), $money( $o->get_subtotal(), $o ) ) );
		if ( (float) $o->get_discount_total() > 0 ) {
			$tot[] = array( __( 'Discount', 'tibofatura' ), '-' . $money( $o->get_discount_total(), $o ) );
		}
		if ( (float) $o->get_shipping_total() > 0 ) {
			$tot[] = array( __( 'Shipping', 'tibofatura' ), $money( $o->get_shipping_total(), $o ) );
		}
		$tot[]  = array( __( 'VAT', 'tibofatura' ), $money( $o->get_total_tax(), $o ) );
		$tot[]  = array( __( 'Total', 'tibofatura' ), $money( $o->get_total(), $o ) );
		$head   = array(
			array( __( 'Order', 'tibofatura' ), '#' . $o->get_order_number() ),
			array( __( 'Date', 'tibofatura' ), $date ? $date->date_i18n( 'd.m.Y H:i' ) : '' ),
			array( __( 'Customer', 'tibofatura' ), $name ),
		);
		$head[] = $corp ? array( __( 'Tax number', 'tibofatura' ), trim( $i['office'] . ' ' . $i['vkn'] ) ) : array( __( 'Turkish ID number', 'tibofatura' ), $i['tckn'] ? $i['tckn'] : '11111111111' );
		$rows[] = array(
			'id'     => $o->get_id(),
			'no'     => $i['number'],
			'ord'    => '#' . $o->get_order_number(),
			'cust'   => $name,
			'type'   => $corp ? __( 'Company', 'tibofatura' ) : __( 'Individual', 'tibofatura' ),
			'total'  => round( (float) $o->get_total(), 2 ),
			'st'     => $i['status'],
			'status' => $st[ $i['status'] ],
			'date'   => $date ? $date->date( 'Y-m-d' ) : '',
			'_tk'    => $i['type'],
			'_tf'    => $money( $o->get_total(), $o ),
			'_edit'  => $o->get_edit_order_url(),
			'_pf'    => html_entity_decode( wp_nonce_url( admin_url( 'admin-post.php?action=tibofatura_proforma&order=' . $o->get_id() ), 'tibofatura_proforma_' . $o->get_id() ) ),
			'_url'   => $i['url'],
			'_r'     => array(
				'title'  => (string) tibofatura_opt( 'seller_name' ),
				'sub'    => 'kesildi' === $i['status'] && $i['number'] ? __( 'Invoice', 'tibofatura' ) . ' ' . $i['number'] : __( 'Proforma invoice', 'tibofatura' ),
				'no'     => $i['number'] ? $i['number'] : (string) $o->get_order_number(),
				'head'   => $head,
				'items'  => $items,
				'totals' => $tot,
				'foot'   => 'kesildi' === $i['status'] ? $st['kesildi'] . ( $i['date'] ? ' · ' . wp_date( 'd.m.Y', $i['date'] ) : '' ) : __( 'This is a proforma document, not an official e-Archive / e-Invoice. Your official invoice is sent separately.', 'tibofatura' ),
			),
		);
	}
	return $rows;
}

/**
 * Panel.
 */
function tibofatura_tab_panel() {
	$count = function ( $st, $days = 0 ) {
		$a = array( 'limit' => 500, 'return' => 'ids', 'status' => tibofatura_order_statuses(), 'meta_key' => '_tibofatura_status', 'meta_value' => $st ); // phpcs:ignore WordPress.DB.SlowDBQuery
		if ( $days ) {
			$a['date_created'] = '>' . ( time() - $days * DAY_IN_SECONDS );
		}
		return count( wc_get_orders( $a ) );
	};
	$stats = array(
		array( 'icon' => 'clock', 'label' => __( 'Waiting for an invoice', 'tibofatura' ), 'value' => $count( 'bekliyor' ) ),
		array( 'icon' => 'check', 'label' => __( 'Issued (30 days)', 'tibofatura' ), 'value' => $count( 'kesildi', 30 ) ),
		array( 'icon' => 'receipt', 'label' => __( 'Issued in total', 'tibofatura' ), 'value' => $count( 'kesildi' ) ),
	);
	$st    = tibofatura_statuses();
	$data  = array(
		'rows'    => tibofatura_panel_rows(),
		'filters' => array(
			array( 'k' => 'st', 'label' => __( 'Status', 'tibofatura' ), 'v' => 'bekliyor', 'vl' => $st['bekliyor'], 'dot' => 'w' ),
			array( 'k' => 'st', 'label' => __( 'Status', 'tibofatura' ), 'v' => 'kesildi', 'vl' => $st['kesildi'], 'dot' => 'g' ),
			array( 'k' => 'st', 'label' => __( 'Status', 'tibofatura' ), 'v' => 'iptal', 'vl' => $st['iptal'], 'dot' => 'i' ),
			array( 'k' => '_tk', 'label' => __( 'Type', 'tibofatura' ), 'v' => 'kurumsal', 'vl' => __( 'Company', 'tibofatura' ), 'dot' => 'i' ),
			array( 'k' => '_tk', 'label' => __( 'Type', 'tibofatura' ), 'v' => 'bireysel', 'vl' => __( 'Individual', 'tibofatura' ), 'dot' => 'i' ),
		),
	);
	echo '<div class="tibofatura-stats" data-tibofatura-stats="' . esc_attr( wp_json_encode( $stats ) ) . '"></div>';
	do_action( 'tibofatura_panel_top' );
	echo '<div class="tibofatura-fat">';
	echo '<section class="wt-k-card"><div class="wt-k-ch"><h3>' . esc_html__( 'Invoices and proformas', 'tibofatura' ) . '</h3><span class="wt-k-mut">' . esc_html__( 'Click a row to preview', 'tibofatura' ) . '</span></div><div id="tibofatura-list"></div></section>';
	echo '<section class="wt-k-card"><div class="wt-k-ch"><h3>' . esc_html__( 'Preview', 'tibofatura' ) . '</h3><span class="wt-k-row tibofatura-pv-act" hidden><a class="wt-k-btn is-sm" id="tibofatura-pv-edit" href="#">' . esc_html__( 'Open order', 'tibofatura' ) . '</a><a class="wt-k-btn is-sm is-p" id="tibofatura-pv-print" href="#" target="_blank" rel="noopener"><svg data-wtk-i="printer"></svg>' . esc_html__( 'Print', 'tibofatura' ) . '</a></span></div><div id="tibofatura-pv"></div></section>';
	echo '</div>';
	echo '<script type="application/json" id="tibofatura-data">' . wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE ) . '</script>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON, etiketler kaçışlı (JSON_HEX_TAG).
	do_action( 'tibofatura_panel_bottom' );
}

/**
 * Ayarlar.
 */
function tibofatura_tab_settings() {
	$v = function ( $k ) {
		return (string) tibofatura_opt( $k );
	};
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	wp_nonce_field( 'tibofatura_settings' );
	echo '<input type="hidden" name="action" value="tibofatura_settings">';
	echo '<section class="tibofatura-ui-card"><header><h2>' . esc_html__( 'Checkout', 'tibofatura' ) . '</h2></header>';
	foreach ( array( 'fields' => array( __( 'Individual / company invoice fields', 'tibofatura' ), __( 'Turkish ID and tax number are validated at checkout.', 'tibofatura' ) ), 'tckn_require' => array( __( 'Turkish ID number is required for individuals', 'tibofatura' ), __( 'Off: customers who leave it empty are invoiced with 11111111111 (e-Archive rule).', 'tibofatura' ) ), 'email' => array( __( 'Email the customer when the invoice is ready', 'tibofatura' ), '' ), 'account' => array( __( 'Show the invoice link in My Account', 'tibofatura' ), '' ) ) as $k => $l ) {
		echo '<label class="tibofatura-ui-toggle"><input type="checkbox" name="' . esc_attr( 'tibofatura[' . $k . ']' ) . '" value="1"' . checked( (int) tibofatura_opt( $k ), 1, false ) . '><span class="tibofatura-ui-sw"></span><span><b>' . esc_html( $l[0] ) . '</b>' . ( $l[1] ? '<small style="display:block;color:var(--mut);font-weight:400">' . esc_html( $l[1] ) . '</small>' : '' ) . '</span></label>';
	}
	echo '<label class="tibofatura-ui-toggle"><input type="checkbox" name="tibofatura[email_info]" value="1"' . checked( (int) tibofatura_opt( 'email_info' ), 1, false ) . '><span class="tibofatura-ui-sw"></span><span><b>' . esc_html__( 'Show invoice details in order emails', 'tibofatura' ) . '</b><small style="display:block;color:var(--mut);font-weight:400">' . esc_html__( 'Invoice type, company, tax office and tax number in the order emails. The Turkish ID number is masked in customer emails.', 'tibofatura' ) . '</small></span></label>';
	echo '<div class="tibofatura-ui-field"><label for="tibofatura_tckn_limit">' . esc_html__( 'Require the Turkish ID number above this order total', 'tibofatura' ) . ' (' . esc_html( get_woocommerce_currency_symbol() ) . ')</label><input type="number" min="0" step="0.01" id="tibofatura_tckn_limit" name="tibofatura[tckn_limit]" value="' . esc_attr( (float) tibofatura_opt( 'tckn_limit' ) ? tibofatura_opt( 'tckn_limit' ) : '' ) . '"></div>';
	echo '<div class="tibofatura-ui-note"><b>' . esc_html__( 'e-Archive rules in short', 'tibofatura' ) . '</b><ul style="margin:6px 0 0 18px;list-style:disc"><li>' . esc_html__( 'Individual buyer without a Turkish ID number: the invoice is issued to 11111111111.', 'tibofatura' ) . '</li><li>' . esc_html__( 'Above the legal limit, an invoice to an individual must show the real Turkish ID number. The limit changes every year; ask your accountant and enter it above (empty = no limit).', 'tibofatura' ) . '</li><li>' . esc_html__( 'Company buyer: 10-digit tax number (VKN) and tax office. Sole proprietors use their 11-digit Turkish ID number instead.', 'tibofatura' ) . '</li><li>' . esc_html__( 'Foreign buyers without a Turkish ID: ask your accountant which number to use.', 'tibofatura' ) . '</li></ul></div>';
	echo '</section><section class="tibofatura-ui-card"><header><h2>' . esc_html__( 'Seller details (proforma)', 'tibofatura' ) . '</h2></header><div class="tibofatura-ui-grid">';
	foreach ( array( 'seller_name' => __( 'Company name', 'tibofatura' ), 'seller_office' => __( 'Tax office', 'tibofatura' ), 'seller_vkn' => __( 'Tax number', 'tibofatura' ), 'seller_phone' => __( 'Phone', 'tibofatura' ), 'seller_email' => __( 'Email', 'tibofatura' ), 'seller_addr' => __( 'Address', 'tibofatura' ) ) as $k => $l ) {
		echo '<div class="tibofatura-ui-field"><label for="tibofatura_' . esc_attr( $k ) . '">' . esc_html( $l ) . '</label><input type="text" id="tibofatura_' . esc_attr( $k ) . '" name="' . esc_attr( 'tibofatura[' . $k . ']' ) . '" value="' . esc_attr( $v( $k ) ) . '"></div>';
	}
	echo '</div><div class="tibofatura-ui-grid"><div class="tibofatura-ui-field"><label for="tibofatura_logo">' . esc_html__( 'Logo (attachment ID)', 'tibofatura' ) . '</label><input type="number" id="tibofatura_logo" name="tibofatura[logo]" value="' . esc_attr( $v( 'logo' ) ) . '"></div><div class="tibofatura-ui-field"><label for="tibofatura_color">' . esc_html__( 'Accent color', 'tibofatura' ) . '</label><input type="color" id="tibofatura_color" name="tibofatura[color]" value="' . esc_attr( $v( 'color' ) ) . '"></div></div></section>';
	echo '<section class="tibofatura-ui-card"><header><h2>' . esc_html__( 'Log', 'tibofatura' ) . '</h2></header><div class="tibofatura-ui-grid"><div class="tibofatura-ui-field"><label for="tibofatura_log_level">' . esc_html__( 'Log level', 'tibofatura' ) . '</label><select id="tibofatura_log_level" name="tibofatura[log_level]">';
	foreach ( array( 'error' => __( 'Errors only', 'tibofatura' ), 'warning' => __( 'Errors and warnings', 'tibofatura' ), 'info' => __( 'Everything', 'tibofatura' ), 'debug' => __( 'Everything + debug details', 'tibofatura' ) ) as $k => $l ) {
		echo '<option value="' . esc_attr( $k ) . '"' . selected( $v( 'log_level' ), $k, false ) . '>' . esc_html( $l ) . '</option>';
	}
	echo '</select><p class="tibofatura-ui-help">' . esc_html__( 'You can view the log in TiboFatura → Tools.', 'tibofatura' ) . '</p></div></div></section>';
	do_action( 'tibofatura_settings_after' );
	echo '<div class="tibofatura-ui-savebar"><button type="submit" class="tibofatura-ui-btn is-primary">' . esc_html__( 'Save', 'tibofatura' ) . '</button></div></form>';
}

add_action(
	'admin_post_tibofatura_settings',
	function () {
		check_admin_referer( 'tibofatura_settings' );
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'tibofatura' ) );
		}
		$in = isset( $_POST['tibofatura'] ) && is_array( $_POST['tibofatura'] ) ? map_deep( wp_unslash( $_POST['tibofatura'] ), 'sanitize_text_field' ) : array();
		$o  = wp_parse_args( (array) get_option( 'tibofatura_settings', array() ), tibofatura_defaults() );
		foreach ( array( 'fields', 'tckn_require', 'email', 'account' ) as $k ) {
			$o[ $k ] = empty( $in[ $k ] ) ? 0 : 1;
		}
		foreach ( array( 'seller_name', 'seller_office', 'seller_vkn', 'seller_phone', 'seller_addr' ) as $k ) {
			$o[ $k ] = isset( $in[ $k ] ) ? (string) $in[ $k ] : '';
		}
		$o['email_info']   = empty( $in['email_info'] ) ? 0 : 1;
		$o['tckn_limit']   = isset( $in['tckn_limit'] ) ? max( 0, (float) wc_format_decimal( $in['tckn_limit'] ) ) : 0;
		$o['seller_email'] = isset( $in['seller_email'] ) ? sanitize_email( $in['seller_email'] ) : '';
		$o['logo']         = isset( $in['logo'] ) ? absint( $in['logo'] ) : 0;
		$o['log_level']    = isset( $in['log_level'], tibofatura_log_levels()[ $in['log_level'] ] ) ? $in['log_level'] : 'warning';
		$o['color']        = isset( $in['color'] ) && sanitize_hex_color( $in['color'] ) ? sanitize_hex_color( $in['color'] ) : '#0f766e';
		update_option( 'tibofatura_settings', apply_filters( 'tibofatura_save_settings', $o ), false );
		wp_safe_redirect( add_query_arg( array( 'page' => 'tibofatura', 'tab' => 'settings', 'tibofatura_msg' => rawurlencode( __( 'Settings saved.', 'tibofatura' ) ) ), admin_url( 'admin.php' ) ) );
		exit;
	}
);

/**
 * Pro tanıtımı.
 */
function tibofatura_pro_teaser() {
	$f = array(
		array( 'M6 3h9l3 3v15H6zM9 9h6M9 13h6M9 17h4', __( 'Paraşüt or Nilvera', 'tibofatura' ), __( 'Automatic e-Archive / e-Invoice through your own Paraşüt or Nilvera account', 'tibofatura' ) ),
		array( 'M12 7v5l3 3M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z', __( 'You choose when', 'tibofatura' ), __( 'Choose when: on payment or when the order is completed', 'tibofatura' ) ),
		array( 'M11 4a7 7 0 1 0 0 14 7 7 0 0 0 0-14zM21 21l-5-5', __( 'Taxpayer detection', 'tibofatura' ), __( 'e-Invoice taxpayers are detected automatically', 'tibofatura' ) ),
		array( 'M3 6h18v12H3zM3 6l9 7 9-7', __( 'PDF to the customer', 'tibofatura' ), __( 'The official PDF link is emailed to the customer and shown in My Account', 'tibofatura' ) ),
		array( 'M4 6h16M4 12h16M4 18h16', __( 'Bulk invoicing', 'tibofatura' ), __( 'Issue, print proformas, export and mark as issued in bulk from the order list', 'tibofatura' ) ),
		array( 'M12 3v12m0 0 4-4m-4 4-4-4M4 19h16', __( 'Accountant export', 'tibofatura' ), __( 'CSV of any date range with base and VAT per rate and a totals row', 'tibofatura' ) ),
		array( 'M4 20V10M10 20V4M16 20v-7M22 20H2', __( 'Report for your accountant', 'tibofatura' ), __( 'Monthly invoice report emailed to your accountant automatically', 'tibofatura' ) ),
	);
	echo '<div class="tibofatura-ui-pp"><section class="tibofatura-ui-pp-hero"><p class="tibofatura-ui-pp-eye">Pro</p><h2>' . esc_html__( 'Stop typing invoices by hand.', 'tibofatura' ) . '</h2><p class="tibofatura-ui-pp-lead">' . esc_html__( 'Pro sends each WooCommerce order to your e-Archive / e-Invoice provider and delivers the official PDF to your customer. Failed invoices can be retried with one click.', 'tibofatura' ) . '</p><p class="tibofatura-ui-pp-free"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>' . esc_html__( 'Nothing in the free version is locked. Pro is a separate add-on.', 'tibofatura' ) . '</p><div class="tibofatura-ui-pp-cta"><a class="tibofatura-ui-pp-go" href="' . esc_url( tibofatura_pro_url( 'panel' ) ) . '" target="_blank" rel="noopener">' . esc_html__( 'Explore Pro', 'tibofatura' ) . ' <span aria-hidden="true">&rarr;</span></a><a class="tibofatura-ui-pp-alt" href="https://webtibo.com/docs/tibofatura/" target="_blank" rel="noopener">' . esc_html__( 'Read the documentation', 'tibofatura' ) . '</a></div></section><ul class="tibofatura-ui-pp-grid">';
	foreach ( $f as $x ) {
		echo '<li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="' . esc_attr( $x[0] ) . '"/></svg><b>' . esc_html( $x[1] ) . '</b><span>' . esc_html( $x[2] ) . '</span></li>';
	}
	echo '</ul></div>';
}

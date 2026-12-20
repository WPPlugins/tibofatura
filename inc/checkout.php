<?php
/**
 * Ödeme sayfası: bireysel / kurumsal fatura alanları ve doğrulama (klasik ödeme şablonu).
 *
 * @package TiboFatura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fatura alanlarını ekle.
 *
 * @param array $f Alanlar.
 * @return array
 */
function tibofatura_checkout_fields( $f ) {
	if ( ! tibofatura_opt( 'fields' ) ) {
		return $f;
	}
	$f['billing']['tibofatura_type']       = array(
		'type'     => 'radio',
		'label'    => __( 'Invoice type', 'tibofatura' ),
		'options'  => array( 'bireysel' => __( 'Individual', 'tibofatura' ), 'kurumsal' => __( 'Company', 'tibofatura' ) ),
		'default'  => 'bireysel',
		'class'    => array( 'form-row-wide', 'tibofatura-type' ),
		'priority' => 25,
	);
	$f['billing']['tibofatura_tckn']       = array(
		'type'        => 'text',
		'label'       => __( 'Turkish ID number', 'tibofatura' ),
		'required'    => false,
		'class'       => array( 'form-row-wide', 'tibofatura-ind' ),
		'priority'    => 26,
		'maxlength'   => 11,
		'custom_attributes' => array( 'inputmode' => 'numeric', 'pattern' => '[0-9]*' ),
		'description' => tibofatura_tckn_hint(),
	);
	$f['billing']['tibofatura_company']    = array(
		'type'     => 'text',
		'label'    => __( 'Company name', 'tibofatura' ),
		'class'    => array( 'form-row-wide', 'tibofatura-co' ),
		'priority' => 27,
	);
	$f['billing']['tibofatura_tax_office'] = array(
		'type'     => 'text',
		'label'    => __( 'Tax office', 'tibofatura' ),
		'class'    => array( 'form-row-first', 'tibofatura-co' ),
		'priority' => 28,
	);
	$f['billing']['tibofatura_vkn']        = array(
		'type'              => 'text',
		'label'             => __( 'Tax number', 'tibofatura' ),
		'class'             => array( 'form-row-last', 'tibofatura-co' ),
		'priority'          => 29,
		'maxlength'         => 11,
		'custom_attributes' => array( 'inputmode' => 'numeric', 'pattern' => '[0-9]*' ),
	);
	if ( isset( $f['billing']['billing_company'] ) ) {
		unset( $f['billing']['billing_company'] );
	}
	return $f;
}
add_filter( 'woocommerce_checkout_fields', 'tibofatura_checkout_fields', 30 );

/**
 * Doğrulama.
 */
function tibofatura_checkout_validate() {
	if ( ! tibofatura_opt( 'fields' ) ) {
		return;
	}
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- WooCommerce ödeme nonce'unu doğrular.
	$type = isset( $_POST['tibofatura_type'] ) ? sanitize_key( wp_unslash( $_POST['tibofatura_type'] ) ) : 'bireysel';
	$tckn = isset( $_POST['tibofatura_tckn'] ) ? preg_replace( '/\D/', '', sanitize_text_field( wp_unslash( $_POST['tibofatura_tckn'] ) ) ) : '';
	$vkn  = isset( $_POST['tibofatura_vkn'] ) ? preg_replace( '/\D/', '', sanitize_text_field( wp_unslash( $_POST['tibofatura_vkn'] ) ) ) : '';
	$co   = isset( $_POST['tibofatura_company'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['tibofatura_company'] ) ) ) : '';
	$off  = isset( $_POST['tibofatura_tax_office'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['tibofatura_tax_office'] ) ) ) : '';
	// phpcs:enable
	if ( '11111111111' === $tckn ) {
		$tckn = ''; // Bilinmeyen bireysel alıcı numarası: boş bırakılmış sayılır.
	}
	if ( 'kurumsal' === $type ) {
		if ( '' === $co ) {
			wc_add_notice( __( 'Please enter the company name for the invoice.', 'tibofatura' ), 'error' );
		}
		if ( '' === $off ) {
			wc_add_notice( __( 'Please enter the tax office.', 'tibofatura' ), 'error' );
		}
		// Şahıs şirketlerinde vergi no yerine TC kimlik no kullanılabilir.
		if ( ! tibofatura_valid_vkn( $vkn ) && ! tibofatura_valid_tckn( $vkn ) ) {
			wc_add_notice( __( 'The tax number is not valid. Sole proprietors can enter their Turkish ID number.', 'tibofatura' ), 'error' );
		}
	} elseif ( '' !== $tckn && ! tibofatura_valid_tckn( $tckn ) ) {
		wc_add_notice( __( 'The Turkish ID number is not valid.', 'tibofatura' ), 'error' );
	} elseif ( '' === $tckn && tibofatura_opt( 'tckn_require' ) ) {
		wc_add_notice( __( 'Please enter your Turkish ID number for the invoice.', 'tibofatura' ), 'error' );
	} elseif ( '' === $tckn && tibofatura_tckn_over_limit( WC()->cart ? (float) WC()->cart->get_total( 'edit' ) : 0 ) ) {
		/* translators: %s: tutar sınırı */
		wc_add_notice( sprintf( __( 'For orders above %s the invoice must show your Turkish ID number. Please enter it.', 'tibofatura' ), wp_strip_all_tags( wc_price( (float) tibofatura_opt( 'tckn_limit' ) ) ) ), 'error' );
	}
}

/**
 * Bu tutarda bireysel alıcı için TC kimlik no zorunlu mu (ayardaki e-Arşiv sınırı)?
 *
 * @param float $total Sipariş toplamı (KDV dahil).
 * @return bool
 */
function tibofatura_tckn_over_limit( $total ) {
	$lim = (float) tibofatura_opt( 'tckn_limit' );
	return $lim > 0 && (float) $total > $lim;
}

/**
 * TC kimlik no alanının altındaki açıklama.
 *
 * @return string
 */
function tibofatura_tckn_hint() {
	if ( tibofatura_opt( 'tckn_require' ) ) {
		return '';
	}
	if ( (float) tibofatura_opt( 'tckn_limit' ) > 0 ) {
		/* translators: %s: tutar sınırı */
		return sprintf( __( 'Optional up to %s. Required for larger orders.', 'tibofatura' ), wp_strip_all_tags( wc_price( (float) tibofatura_opt( 'tckn_limit' ) ) ) );
	}
	return __( 'Optional. If you leave it empty, the invoice is issued without your ID number.', 'tibofatura' );
}
add_action( 'woocommerce_checkout_process', 'tibofatura_checkout_validate' );

/**
 * Siparişe kaydet.
 *
 * @param WC_Order $order Sipariş.
 * @param array    $data  Ödeme verisi.
 */
function tibofatura_checkout_save( $order, $data ) {
	if ( ! tibofatura_opt( 'fields' ) ) {
		return;
	}
	$type = isset( $data['tibofatura_type'] ) && 'kurumsal' === $data['tibofatura_type'] ? 'kurumsal' : 'bireysel';
	$order->update_meta_data( '_tibofatura_type', $type );
	if ( 'kurumsal' === $type ) {
		$order->update_meta_data( '_tibofatura_company', sanitize_text_field( isset( $data['tibofatura_company'] ) ? $data['tibofatura_company'] : '' ) );
		$order->update_meta_data( '_tibofatura_tax_office', sanitize_text_field( isset( $data['tibofatura_tax_office'] ) ? $data['tibofatura_tax_office'] : '' ) );
		$order->update_meta_data( '_tibofatura_vkn', preg_replace( '/\D/', '', isset( $data['tibofatura_vkn'] ) ? $data['tibofatura_vkn'] : '' ) );
		$order->set_billing_company( sanitize_text_field( isset( $data['tibofatura_company'] ) ? $data['tibofatura_company'] : '' ) );
	} else {
		$order->update_meta_data( '_tibofatura_tckn', preg_replace( '/\D/', '', isset( $data['tibofatura_tckn'] ) ? $data['tibofatura_tckn'] : '' ) );
	}
	$order->update_meta_data( '_tibofatura_status', 'bekliyor' );
}
add_action( 'woocommerce_checkout_create_order', 'tibofatura_checkout_save', 10, 2 );

/**
 * Bireysel / kurumsal alan geçişi.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! function_exists( 'is_checkout' ) || ! is_checkout() || ! tibofatura_opt( 'fields' ) ) {
			return;
		}
		wp_register_style( 'tibofatura-checkout', false, array(), TIBOFATURA_VERSION );
		wp_enqueue_style( 'tibofatura-checkout' );
		wp_add_inline_style( 'tibofatura-checkout', '.tibofatura-type .woocommerce-input-wrapper{display:flex;gap:18px;flex-wrap:wrap}.tibofatura-type input+label{display:inline;margin:0 0 0 6px}' );
		wp_register_script( 'tibofatura-checkout', false, array(), TIBOFATURA_VERSION, true );
		wp_enqueue_script( 'tibofatura-checkout' );
		wp_add_inline_script( 'tibofatura-checkout', "(function(){var f=document.querySelector('form.checkout');if(!f){return}var sync=function(){var r=f.querySelector('input[name=\"tibofatura_type\"]:checked'),co=r&&r.value==='kurumsal';f.querySelectorAll('.tibofatura-co').forEach(function(e){e.style.display=co?'':'none'});f.querySelectorAll('.tibofatura-ind').forEach(function(e){e.style.display=co?'none':''})};f.addEventListener('change',function(e){if(e.target.name==='tibofatura_type'){sync()}});sync();})();" );
	}
);

/**
 * Sipariş e-postalarında fatura bilgisi (müşteriye giden e-postada TC kimlik no maskelenir).
 *
 * @param WC_Order $order         Sipariş.
 * @param bool     $sent_to_admin Yöneticiye mi.
 * @param bool     $plain_text    Düz metin mi.
 */
function tibofatura_email_info( $order, $sent_to_admin = false, $plain_text = false ) {
	if ( ! $order instanceof WC_Order || ! tibofatura_opt( 'fields' ) || ! tibofatura_opt( 'email_info' ) || '' === (string) $order->get_meta( '_tibofatura_type' ) ) {
		return;
	}
	$i    = tibofatura_invoice( $order );
	$rows = array( __( 'Invoice type', 'tibofatura' ) => 'kurumsal' === $i['type'] ? __( 'Company', 'tibofatura' ) : __( 'Individual', 'tibofatura' ) );
	if ( 'kurumsal' === $i['type'] ) {
		$rows[ __( 'Company name', 'tibofatura' ) ] = $i['company'];
		$rows[ __( 'Tax office', 'tibofatura' ) ]   = $i['office'];
		$rows[ __( 'Tax number', 'tibofatura' ) ]   = $i['vkn'];
	} elseif ( '' !== $i['tckn'] ) {
		$rows[ __( 'Turkish ID number', 'tibofatura' ) ] = $sent_to_admin ? $i['tckn'] : str_repeat( '*', 7 ) . substr( $i['tckn'], -4 );
	}
	if ( 'kesildi' === $i['status'] && '' !== $i['number'] ) {
		$rows[ __( 'Invoice number', 'tibofatura' ) ] = $i['number'];
	}
	if ( $plain_text ) {
		echo "\n" . esc_html( wc_strtoupper( __( 'Invoice', 'tibofatura' ) ) ) . "\n";
		foreach ( $rows as $k => $v ) {
			echo esc_html( $k . ': ' . $v ) . "\n";
		}
		return;
	}
	echo '<h2>' . esc_html__( 'Invoice', 'tibofatura' ) . '</h2><table cellspacing="0" cellpadding="6" style="width:100%;margin-bottom:24px;border:1px solid #e5e5e5" border="1">';
	foreach ( $rows as $k => $v ) {
		echo '<tr><th scope="row" style="text-align:left">' . esc_html( $k ) . '</th><td style="text-align:left">' . esc_html( $v ) . '</td></tr>';
	}
	echo '</table>';
}
add_action( 'woocommerce_email_customer_details', 'tibofatura_email_info', 25, 3 );

/**
 * E-posta ve "Hesabım"da fatura bilgisi.
 */
add_action(
	'woocommerce_order_details_after_customer_details',
	function ( $order ) {
		$i = tibofatura_invoice( $order );
		echo '<section class="tibofatura-box" style="margin:18px 0"><h2 class="woocommerce-column__title">' . esc_html__( 'Invoice', 'tibofatura' ) . '</h2><p>';
		echo 'kurumsal' === $i['type'] ? esc_html( $i['company'] . ' · ' . $i['office'] . ' · ' . $i['vkn'] ) : esc_html__( 'Individual', 'tibofatura' );
		echo '</p>';
		if ( 'kesildi' === $i['status'] && $i['url'] && tibofatura_opt( 'account' ) ) {
			echo '<p><a class="button" href="' . esc_url( $i['url'] ) . '" target="_blank" rel="noopener">' . esc_html__( 'View invoice', 'tibofatura' ) . ' (' . esc_html( $i['number'] ) . ')</a></p>';
		}
		echo '</section>';
	}
);

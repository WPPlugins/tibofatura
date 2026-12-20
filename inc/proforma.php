<?php
/**
 * Yazdırılabilir proforma fatura (resmî e-Arşiv / e-Fatura yerine geçmez; sipariş belgesi).
 *
 * @package TiboFatura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'admin_post_tibofatura_proforma',
	function () {
		$id = isset( $_GET['order'] ) ? absint( wp_unslash( $_GET['order'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- nonce checked on the next line.
		check_admin_referer( 'tibofatura_proforma_' . $id );
		$order = wc_get_order( $id );
		if ( ! $order || ! current_user_can( 'edit_shop_orders' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'tibofatura' ) );
		}
		tibofatura_proforma_render( $order );
		exit;
	}
);

/**
 * Proforma sayfası.
 *
 * @param WC_Order|WC_Order[] $order Sipariş ya da (Pro toplu yazdırma) sipariş listesi.
 */
function tibofatura_proforma_render( $order ) {
	$orders = array_values( array_filter( is_array( $order ) ? $order : array( $order ) ) );
	if ( ! $orders ) {
		wp_die( esc_html__( 'No orders selected.', 'tibofatura' ) );
	}
	$order = $orders[0];
	$color = sanitize_hex_color( tibofatura_opt( 'color' ) ) ? tibofatura_opt( 'color' ) : '#0f766e';
	$logo  = absint( tibofatura_opt( 'logo' ) ) ? wp_get_attachment_image_url( absint( tibofatura_opt( 'logo' ) ), 'medium' ) : '';
	nocache_headers();
	?>
<!doctype html>
<html lang="tr"><head><meta charset="utf-8"><title><?php echo esc_html( sprintf( /* translators: %s: sipariş */ __( 'Proforma #%s', 'tibofatura' ), $order->get_order_number() ) ); ?></title>
<style>
*{box-sizing:border-box}body{margin:0;background:#e5e7eb;font:13px/1.45 -apple-system,"Segoe UI",Roboto,Arial,sans-serif;color:#111}
.bar{position:sticky;top:0;display:flex;align-items:center;gap:12px;padding:12px 20px;background:#111827;color:#fff}.bar button{margin-left:auto;padding:9px 20px;border:0;border-radius:8px;background:<?php echo esc_html( $color ); ?>;color:#fff;font-weight:700;cursor:pointer}
.doc{width:210mm;min-height:297mm;margin:20px auto;padding:16mm;background:#fff;box-shadow:0 10px 30px rgba(0,0,0,.15)}
.top{display:flex;justify-content:space-between;gap:20px;padding-bottom:14px;border-bottom:3px solid <?php echo esc_html( $color ); ?>}
.top img{max-height:56px;max-width:200px}.top h1{margin:0;font-size:26px;color:<?php echo esc_html( $color ); ?>;letter-spacing:.04em}.top small{display:block;color:#6b7280}
.cols{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin:18px 0}.cols h3{margin:0 0 6px;font-size:11px;letter-spacing:.12em;text-transform:uppercase;color:#6b7280}
table{width:100%;border-collapse:collapse;margin-top:10px}th{background:#f3f4f6;text-align:left;font-size:11px;text-transform:uppercase;letter-spacing:.06em;padding:8px}td{padding:8px;border-bottom:1px solid #e5e7eb}td.r,th.r{text-align:right}
.tot{margin-left:auto;width:280px;margin-top:14px}.tot div{display:flex;justify-content:space-between;padding:5px 0}.tot .g{border-top:2px solid #111;font-size:16px;font-weight:800;padding-top:8px}
.note{margin-top:30px;padding:10px 12px;border-radius:8px;background:#fef3c7;color:#92400e;font-size:12px}
@media print{body{background:#fff}.bar{display:none}.doc{margin:0;box-shadow:none;padding:12mm;page-break-after:always}.doc:last-child{page-break-after:auto}@page{size:A4;margin:0}}
</style></head><body>
<div class="bar"><b><?php esc_html_e( 'Proforma invoice', 'tibofatura' ); ?></b><button onclick="window.print()"><?php esc_html_e( 'Print / save as PDF', 'tibofatura' ); ?></button></div>
<?php foreach ( $orders as $order ) : ?>
<?php $i = tibofatura_invoice( $order ); ?>
<div class="doc">
	<div class="top">
		<div><?php echo $logo ? '<img src="' . esc_url( $logo ) . '" alt="">' : '<b style="font-size:20px">' . esc_html( tibofatura_opt( 'seller_name' ) ) . '</b>'; ?>
			<small><?php echo esc_html( tibofatura_opt( 'seller_name' ) ); ?></small>
			<small><?php echo esc_html( tibofatura_opt( 'seller_addr' ) ); ?></small>
			<small><?php echo esc_html( trim( tibofatura_opt( 'seller_office' ) . ' ' . tibofatura_opt( 'seller_vkn' ) ) ); ?></small>
			<small><?php echo esc_html( trim( tibofatura_opt( 'seller_phone' ) . ' ' . tibofatura_opt( 'seller_email' ) ) ); ?></small>
		</div>
		<div style="text-align:right"><h1><?php esc_html_e( 'PROFORMA', 'tibofatura' ); ?></h1>
			<small><?php echo esc_html( sprintf( /* translators: %s: sipariş */ __( 'Order #%s', 'tibofatura' ), $order->get_order_number() ) ); ?></small>
			<small><?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></small>
		</div>
	</div>
	<div class="cols">
		<div><h3><?php esc_html_e( 'Bill to', 'tibofatura' ); ?></h3>
			<?php if ( 'kurumsal' === $i['type'] ) : ?>
				<b><?php echo esc_html( $i['company'] ); ?></b><br><?php echo esc_html( $i['office'] . ' · ' . $i['vkn'] ); ?><br>
			<?php else : ?>
				<b><?php echo esc_html( $order->get_formatted_billing_full_name() ); ?></b><br><?php echo $i['tckn'] ? esc_html( $i['tckn'] ) . '<br>' : ''; ?>
			<?php endif; ?>
			<?php echo wp_kses_post( $order->get_formatted_billing_address() ); ?>
		</div>
		<div><h3><?php esc_html_e( 'Payment', 'tibofatura' ); ?></h3><?php echo esc_html( $order->get_payment_method_title() ); ?><br><?php echo esc_html( $order->get_billing_email() ); ?><br><?php echo esc_html( $order->get_billing_phone() ); ?></div>
	</div>
	<table>
		<thead><tr><th><?php esc_html_e( 'Product', 'tibofatura' ); ?></th><th class="r"><?php esc_html_e( 'Qty', 'tibofatura' ); ?></th><th class="r"><?php esc_html_e( 'Unit price', 'tibofatura' ); ?></th><th class="r"><?php esc_html_e( 'Total', 'tibofatura' ); ?></th></tr></thead>
		<tbody>
		<?php foreach ( $order->get_items() as $it ) : ?>
			<tr><td><?php echo esc_html( $it->get_name() ); ?></td><td class="r"><?php echo absint( $it->get_quantity() ); ?></td><td class="r"><?php echo wp_kses_post( wc_price( $order->get_item_subtotal( $it, true ), array( 'currency' => $order->get_currency() ) ) ); ?></td><td class="r"><?php echo wp_kses_post( wc_price( $order->get_line_total( $it, true ), array( 'currency' => $order->get_currency() ) ) ); ?></td></tr>
		<?php endforeach; ?>
		</tbody>
	</table>
	<div class="tot">
		<?php foreach ( $order->get_order_item_totals() as $t ) : ?>
			<div><span><?php echo esc_html( wp_strip_all_tags( $t['label'] ) ); ?></span><span><?php echo wp_kses_post( $t['value'] ); ?></span></div>
		<?php endforeach; ?>
	</div>
	<p class="note"><?php esc_html_e( 'This is a proforma document, not an official e-Archive / e-Invoice. Your official invoice is sent separately.', 'tibofatura' ); ?></p>
</div>
<?php endforeach; ?>
</body></html>
	<?php
}

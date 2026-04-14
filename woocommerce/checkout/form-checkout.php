<?php
/**
 * Checkout Form - Simplificado en 1 paso
 *
 * Override WooCommerce para un checkout en 1 paso optimizado para Chile.
 *
 * @package RopaDeportivaCL
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_checkout_form', $checkout );

if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
    echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'Debes estar logeado para completar tu compra.', 'woocommerce' ) ) );
    return;
}
?>

<form name="checkout" method="post" class="checkout woocommerce-checkout rdcl-checkout-form-wrap" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data">

    <div class="rdcl-checkout-grid">

        <div class="rdcl-checkout-form">
            <h2><?php esc_html_e( 'Datos de envio y contacto', 'ropa-deportiva-cl' ); ?></h2>
            <?php do_action( 'woocommerce_checkout_billing' ); ?>
        </div>

        <div class="rdcl-checkout-summary">
            <h2><?php esc_html_e( 'Resumen del pedido', 'ropa-deportiva-cl' ); ?></h2>

            <div id="order_review" class="woocommerce-checkout-review-order">
                <?php do_action( 'woocommerce_checkout_order_review' ); ?>
            </div>

            <p style="font-size:0.85rem; color:#ccc; margin-top:15px;">
                <?php esc_html_e( 'Envio gratis por compras sobre $30.000. Despachamos a todo Chile.', 'ropa-deportiva-cl' ); ?>
            </p>
        </div>

    </div>

</form>

<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>

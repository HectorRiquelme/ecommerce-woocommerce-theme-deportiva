<?php
/**
 * Template Name: Checkout Simplificado
 *
 * Esta plantilla es una vista previa/visual del checkout en 1 paso.
 * El checkout real es el de WooCommerce, que se modifica via filtros
 * en inc/checkout-chile.php.
 *
 * @package RopaDeportivaCL
 */

get_header(); ?>

<main class="rdcl-checkout-page rdcl-container">
    <h1><?php esc_html_e( 'Finalizar compra', 'ropa-deportiva-cl' ); ?></h1>
    <p class="rdcl-sub"><?php esc_html_e( 'Completa tus datos en un solo paso y recibe tu pedido en casa.', 'ropa-deportiva-cl' ); ?></p>

    <?php
    if ( function_exists( 'is_checkout' ) && function_exists( 'wc_get_page_id' ) ) {
        $checkout_page_id = wc_get_page_id( 'checkout' );
        if ( $checkout_page_id > 0 ) {
            $checkout_page = get_post( $checkout_page_id );
            echo apply_filters( 'the_content', $checkout_page->post_content );
        }
    } else {
        echo '<p>' . esc_html__( 'WooCommerce no esta activo.', 'ropa-deportiva-cl' ) . '</p>';
    }
    ?>
</main>

<?php get_footer(); ?>

<?php
/**
 * The template for displaying product content in the single-product.php template
 * Override con diseño custom RDCL
 *
 * @package RopaDeportivaCL
 */

defined( 'ABSPATH' ) || exit;

global $product;
?>

<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'rdcl-single-product', $product ); ?>>

    <div class="rdcl-product-gallery">
        <?php
        /**
         * Hook: woocommerce_before_single_product_summary.
         */
        do_action( 'woocommerce_before_single_product_summary' );
        ?>
    </div>

    <div class="rdcl-product-summary summary entry-summary">
        <h1 class="rdcl-product-title"><?php the_title(); ?></h1>

        <?php rdcl_badge_envio_gratis_loop(); ?>

        <div class="rdcl-price-big">
            <?php echo $product->get_price_html(); ?>
        </div>

        <div class="rdcl-short-desc">
            <?php echo wpautop( wp_kses_post( $product->get_short_description() ) ); ?>
        </div>

        <?php
        /**
         * Hook: woocommerce_single_product_summary (add to cart form).
         * Incluye el formulario donde se agregan los selectores de talla/color.
         */
        woocommerce_template_single_add_to_cart();
        ?>

        <div class="rdcl-product-meta">
            <?php if ( $product->get_sku() ) : ?>
                <p><strong><?php esc_html_e( 'SKU:', 'ropa-deportiva-cl' ); ?></strong> <?php echo esc_html( $product->get_sku() ); ?></p>
            <?php endif; ?>
            <?php
            $cats = wc_get_product_category_list( $product->get_id(), ', ' );
            if ( $cats ) {
                echo '<p><strong>' . esc_html__( 'Categoria:', 'ropa-deportiva-cl' ) . '</strong> ' . $cats . '</p>';
            }
            ?>
        </div>

        <div class="rdcl-product-full-desc" style="margin-top:25px;">
            <h3><?php esc_html_e( 'Descripcion', 'ropa-deportiva-cl' ); ?></h3>
            <?php echo wpautop( wp_kses_post( $product->get_description() ) ); ?>
        </div>
    </div>

</div>

<?php
/**
 * Hook: woocommerce_after_single_product_summary.
 * Aqui se renderizan los productos relacionados con el slider.
 */
do_action( 'woocommerce_after_single_product_summary' );
?>

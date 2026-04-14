<?php
/**
 * Related Products - Slider mejorado
 *
 * Override del template WooCommerce para mostrar productos relacionados en slider.
 *
 * @package RopaDeportivaCL
 */

defined( 'ABSPATH' ) || exit;

if ( $related_products ) : ?>

    <section class="rdcl-related-products">
        <div class="rdcl-container">
            <h2><?php esc_html_e( 'Productos relacionados', 'ropa-deportiva-cl' ); ?></h2>

            <div class="rdcl-slider-wrapper">
                <button type="button" class="rdcl-slider-btn prev" aria-label="Anterior">&lt;</button>
                <button type="button" class="rdcl-slider-btn next" aria-label="Siguiente">&gt;</button>

                <div class="rdcl-slider-track">
                    <?php foreach ( $related_products as $related_product ) : ?>
                        <?php
                        $post_object = get_post( $related_product->get_id() );
                        setup_postdata( $GLOBALS['post'] =& $post_object );
                        ?>
                        <div class="rdcl-product-card">
                            <a href="<?php echo esc_url( $related_product->get_permalink() ); ?>">
                                <?php echo $related_product->get_image( 'woocommerce_thumbnail' ); ?>
                            </a>
                            <div class="rdcl-product-info">
                                <h3><a href="<?php echo esc_url( $related_product->get_permalink() ); ?>"><?php echo esc_html( $related_product->get_name() ); ?></a></h3>
                                <div class="rdcl-product-price"><?php echo $related_product->get_price_html(); ?></div>
                                <?php
                                $precio = (float) $related_product->get_price();
                                if ( $precio >= RDCL_ENVIO_GRATIS_MIN ) {
                                    echo '<span class="rdcl-envio-gratis-badge">Envio gratis sobre $30.000</span>';
                                }
                                ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <?php wp_reset_postdata(); ?>

<?php endif;

<?php
/**
 * Loop Price - Formato personalizado
 *
 * @package RopaDeportivaCL
 */

defined( 'ABSPATH' ) || exit;

global $product;
?>
<?php if ( $price_html = $product->get_price_html() ) : ?>
    <span class="price rdcl-product-price"><?php echo $price_html; ?></span>
<?php endif; ?>

<?php
/**
 * Selector de talla y color en pagina de producto
 *
 * @package RopaDeportivaCL
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Tallas disponibles por defecto
 */
function rdcl_get_tallas_default() {
    return array( 'S', 'M', 'L', 'XL', 'XXL' );
}

/**
 * Colores por defecto (slug => array[label, hex])
 */
function rdcl_get_colores_default() {
    return array(
        'negro'    => array( 'label' => 'Negro',    'hex' => '#111111' ),
        'blanco'   => array( 'label' => 'Blanco',   'hex' => '#f5f5f5' ),
        'rojo'     => array( 'label' => 'Rojo',     'hex' => '#e63946' ),
        'azul'     => array( 'label' => 'Azul',     'hex' => '#1d4ed8' ),
        'verde'    => array( 'label' => 'Verde',    'hex' => '#16a34a' ),
        'gris'     => array( 'label' => 'Gris',     'hex' => '#6b7280' ),
        'amarillo' => array( 'label' => 'Amarillo', 'hex' => '#facc15' ),
    );
}

/**
 * Obtener tallas del producto (desde atributo o default)
 */
function rdcl_get_tallas_producto( $product ) {
    if ( ! $product instanceof WC_Product ) {
        return rdcl_get_tallas_default();
    }
    $tallas = $product->get_attribute( 'pa_talla' );
    if ( ! empty( $tallas ) ) {
        return array_map( 'trim', explode( ',', $tallas ) );
    }
    return rdcl_get_tallas_default();
}

/**
 * Obtener colores del producto
 */
function rdcl_get_colores_producto( $product ) {
    $all      = rdcl_get_colores_default();
    if ( ! $product instanceof WC_Product ) {
        return $all;
    }
    $colores = $product->get_attribute( 'pa_color' );
    if ( empty( $colores ) ) {
        // Devuelve 4 colores por defecto si no se configuraron
        return array_slice( $all, 0, 4, true );
    }
    $lista     = array_map( 'trim', explode( ',', strtolower( $colores ) ) );
    $resultado = array();
    foreach ( $lista as $slug ) {
        $clean = sanitize_title( $slug );
        if ( isset( $all[ $clean ] ) ) {
            $resultado[ $clean ] = $all[ $clean ];
        }
    }
    return ! empty( $resultado ) ? $resultado : array_slice( $all, 0, 4, true );
}

/**
 * Render selector de tallas
 */
function rdcl_render_selector_talla( $product ) {
    $tallas = rdcl_get_tallas_producto( $product );
    echo '<label class="rdcl-selector-label">' . esc_html__( 'Talla', 'ropa-deportiva-cl' ) . '</label>';
    echo '<div class="rdcl-size-options" data-selector="talla">';
    foreach ( $tallas as $i => $talla ) {
        $selected = ( 0 === $i ) ? ' selected' : '';
        echo '<button type="button" class="rdcl-size-option' . esc_attr( $selected ) . '" data-value="' . esc_attr( $talla ) . '">' . esc_html( $talla ) . '</button>';
    }
    echo '</div>';
    echo '<input type="hidden" name="rdcl_talla" id="rdcl_talla_input" value="' . esc_attr( $tallas[0] ) . '">';
}

/**
 * Render selector de colores con preview
 */
function rdcl_render_selector_color( $product ) {
    $colores = rdcl_get_colores_producto( $product );
    $keys    = array_keys( $colores );
    $primero = reset( $keys );
    echo '<label class="rdcl-selector-label">' . esc_html__( 'Color', 'ropa-deportiva-cl' ) . ': <span class="rdcl-color-label" id="rdcl-color-label-text">' . esc_html( $colores[ $primero ]['label'] ) . '</span></label>';
    echo '<div class="rdcl-color-options" data-selector="color">';
    foreach ( $colores as $slug => $info ) {
        $selected = ( $slug === $primero ) ? ' selected' : '';
        echo '<button type="button" class="rdcl-color-option' . esc_attr( $selected ) . '" data-value="' . esc_attr( $slug ) . '" data-label="' . esc_attr( $info['label'] ) . '" style="background:' . esc_attr( $info['hex'] ) . '" title="' . esc_attr( $info['label'] ) . '"></button>';
    }
    echo '</div>';
    echo '<input type="hidden" name="rdcl_color" id="rdcl_color_input" value="' . esc_attr( $primero ) . '">';
}

/**
 * Agregar selectores a la pagina de producto
 */
function rdcl_agregar_selectores_producto() {
    global $product;
    if ( ! $product instanceof WC_Product ) {
        return;
    }
    echo '<div class="rdcl-product-selectors">';
    rdcl_render_selector_talla( $product );
    rdcl_render_selector_color( $product );
    echo '</div>';
}
add_action( 'woocommerce_before_add_to_cart_button', 'rdcl_agregar_selectores_producto', 5 );

/**
 * Guardar talla/color al agregar al carrito
 */
function rdcl_add_cart_item_data( $cart_item_data, $product_id ) {
    if ( ! empty( $_POST['rdcl_talla'] ) ) {
        $cart_item_data['rdcl_talla'] = sanitize_text_field( wp_unslash( $_POST['rdcl_talla'] ) );
    }
    if ( ! empty( $_POST['rdcl_color'] ) ) {
        $cart_item_data['rdcl_color'] = sanitize_text_field( wp_unslash( $_POST['rdcl_color'] ) );
    }
    if ( ! empty( $cart_item_data['rdcl_talla'] ) || ! empty( $cart_item_data['rdcl_color'] ) ) {
        $cart_item_data['unique_key'] = md5( microtime() . wp_rand() );
    }
    return $cart_item_data;
}
add_filter( 'woocommerce_add_cart_item_data', 'rdcl_add_cart_item_data', 10, 2 );

/**
 * Mostrar talla/color en el carrito
 */
function rdcl_display_cart_item_data( $item_data, $cart_item ) {
    if ( ! empty( $cart_item['rdcl_talla'] ) ) {
        $item_data[] = array(
            'key'   => __( 'Talla', 'ropa-deportiva-cl' ),
            'value' => wc_clean( $cart_item['rdcl_talla'] ),
        );
    }
    if ( ! empty( $cart_item['rdcl_color'] ) ) {
        $colores = rdcl_get_colores_default();
        $slug    = $cart_item['rdcl_color'];
        $label   = isset( $colores[ $slug ] ) ? $colores[ $slug ]['label'] : $slug;
        $item_data[] = array(
            'key'   => __( 'Color', 'ropa-deportiva-cl' ),
            'value' => $label,
        );
    }
    return $item_data;
}
add_filter( 'woocommerce_get_item_data', 'rdcl_display_cart_item_data', 10, 2 );

/**
 * Guardar talla/color en el pedido
 */
function rdcl_add_order_item_meta( $item, $cart_item_key, $values, $order ) {
    if ( ! empty( $values['rdcl_talla'] ) ) {
        $item->add_meta_data( __( 'Talla', 'ropa-deportiva-cl' ), $values['rdcl_talla'] );
    }
    if ( ! empty( $values['rdcl_color'] ) ) {
        $colores = rdcl_get_colores_default();
        $slug    = $values['rdcl_color'];
        $label   = isset( $colores[ $slug ] ) ? $colores[ $slug ]['label'] : $slug;
        $item->add_meta_data( __( 'Color', 'ropa-deportiva-cl' ), $label );
    }
}
add_action( 'woocommerce_checkout_create_order_line_item', 'rdcl_add_order_item_meta', 10, 4 );

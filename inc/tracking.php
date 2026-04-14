<?php
/**
 * Seguimiento de pedido por numero de orden
 *
 * @package RopaDeportivaCL
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * AJAX: buscar pedido por numero
 */
function rdcl_ajax_buscar_pedido() {
    check_ajax_referer( 'rdcl_tracking', 'nonce' );

    $numero = isset( $_POST['order_number'] ) ? sanitize_text_field( wp_unslash( $_POST['order_number'] ) ) : '';
    $email  = isset( $_POST['order_email'] ) ? sanitize_email( wp_unslash( $_POST['order_email'] ) ) : '';

    if ( empty( $numero ) ) {
        wp_send_json_error( array( 'message' => __( 'Ingresa el numero de pedido', 'ropa-deportiva-cl' ) ) );
    }

    $numero_limpio = absint( str_replace( '#', '', $numero ) );
    $order         = wc_get_order( $numero_limpio );

    if ( ! $order ) {
        wp_send_json_error( array( 'message' => __( 'Pedido no encontrado. Verifica el numero.', 'ropa-deportiva-cl' ) ) );
    }

    // Verificar email si se proporciono
    if ( ! empty( $email ) && strtolower( $order->get_billing_email() ) !== strtolower( $email ) ) {
        wp_send_json_error( array( 'message' => __( 'El email no coincide con el pedido.', 'ropa-deportiva-cl' ) ) );
    }

    $status     = $order->get_status();
    $status_map = array(
        'pending'    => array( 'label' => 'Pendiente de pago', 'step' => 1 ),
        'on-hold'    => array( 'label' => 'En revision', 'step' => 1 ),
        'processing' => array( 'label' => 'En preparacion', 'step' => 2 ),
        'completed'  => array( 'label' => 'Entregado', 'step' => 4 ),
        'cancelled'  => array( 'label' => 'Cancelado', 'step' => 0 ),
        'refunded'   => array( 'label' => 'Reembolsado', 'step' => 0 ),
        'failed'     => array( 'label' => 'Fallido', 'step' => 0 ),
    );

    $info = isset( $status_map[ $status ] ) ? $status_map[ $status ] : array( 'label' => $status, 'step' => 0 );

    // Items del pedido
    $items = array();
    foreach ( $order->get_items() as $item ) {
        $items[] = array(
            'name'     => $item->get_name(),
            'qty'      => $item->get_quantity(),
            'subtotal' => wc_price( $item->get_subtotal() ),
        );
    }

    wp_send_json_success( array(
        'numero'     => $order->get_order_number(),
        'fecha'      => $order->get_date_created() ? $order->get_date_created()->date_i18n( 'd/m/Y H:i' ) : '',
        'cliente'    => $order->get_formatted_billing_full_name(),
        'direccion'  => $order->get_billing_address_1(),
        'comuna'     => get_post_meta( $order->get_id(), '_billing_comuna', true ),
        'total'      => wc_price( $order->get_total() ),
        'estado'     => $info['label'],
        'step'       => $info['step'],
        'items'      => $items,
    ) );
}
add_action( 'wp_ajax_rdcl_buscar_pedido', 'rdcl_ajax_buscar_pedido' );
add_action( 'wp_ajax_nopriv_rdcl_buscar_pedido', 'rdcl_ajax_buscar_pedido' );

/**
 * Crear pagina de seguimiento al activar el tema
 */
function rdcl_crear_pagina_seguimiento() {
    if ( get_option( 'rdcl_seguimiento_page_id' ) ) {
        return;
    }
    $page_id = wp_insert_post( array(
        'post_title'   => __( 'Seguimiento de Pedido', 'ropa-deportiva-cl' ),
        'post_name'    => 'seguimiento',
        'post_content' => '',
        'post_status'  => 'publish',
        'post_type'    => 'page',
        'page_template' => 'page-templates/tracking.php',
    ) );
    if ( $page_id ) {
        update_option( 'rdcl_seguimiento_page_id', $page_id );
    }
}
add_action( 'after_switch_theme', 'rdcl_crear_pagina_seguimiento' );

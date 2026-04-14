<?php
/**
 * Checkout simplificado en 1 paso para Chile
 *
 * @package RopaDeportivaCL
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Modificar campos de checkout WooCommerce para Chile
 */
function rdcl_checkout_fields( $fields ) {
    // Eliminar campos innecesarios
    unset( $fields['billing']['billing_company'] );
    unset( $fields['billing']['billing_country'] );
    unset( $fields['billing']['billing_address_2'] );
    unset( $fields['billing']['billing_postcode'] );
    unset( $fields['billing']['billing_state'] );
    unset( $fields['billing']['billing_city'] );

    // RUT
    $fields['billing']['billing_rut'] = array(
        'label'       => __( 'RUT', 'ropa-deportiva-cl' ),
        'placeholder' => '12.345.678-9',
        'required'    => true,
        'class'       => array( 'form-row-wide' ),
        'priority'    => 5,
    );

    // Nombre completo
    $fields['billing']['billing_first_name']['label']    = __( 'Nombre completo', 'ropa-deportiva-cl' );
    $fields['billing']['billing_first_name']['priority'] = 10;
    unset( $fields['billing']['billing_last_name'] );

    // Direccion
    $fields['billing']['billing_address_1']['label']       = __( 'Direccion', 'ropa-deportiva-cl' );
    $fields['billing']['billing_address_1']['placeholder'] = __( 'Calle, numero, depto', 'ropa-deportiva-cl' );
    $fields['billing']['billing_address_1']['priority']    = 20;

    // Region dropdown
    $regiones                             = rdcl_get_regiones_chile();
    $fields['billing']['billing_region']  = array(
        'label'    => __( 'Region', 'ropa-deportiva-cl' ),
        'type'     => 'select',
        'required' => true,
        'class'    => array( 'form-row-first' ),
        'options'  => array( '' => __( '-- Selecciona --', 'ropa-deportiva-cl' ) ) + $regiones,
        'priority' => 30,
    );

    // Comuna dropdown (se llena dinamicamente via JS)
    $fields['billing']['billing_comuna']  = array(
        'label'    => __( 'Comuna', 'ropa-deportiva-cl' ),
        'type'     => 'select',
        'required' => true,
        'class'    => array( 'form-row-last' ),
        'options'  => array( '' => __( '-- Selecciona una region primero --', 'ropa-deportiva-cl' ) ),
        'priority' => 35,
    );

    // Telefono
    $fields['billing']['billing_phone']['label']       = __( 'Telefono', 'ropa-deportiva-cl' );
    $fields['billing']['billing_phone']['placeholder'] = '+56 9 1234 5678';
    $fields['billing']['billing_phone']['priority']    = 40;

    // Email
    $fields['billing']['billing_email']['priority']    = 45;

    // Quitar shipping fields (usar solo billing)
    $fields['shipping'] = array();
    unset( $fields['order']['order_comments'] );

    return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'rdcl_checkout_fields' );

/**
 * Validar RUT en checkout
 */
function rdcl_validate_checkout_rut() {
    if ( ! empty( $_POST['billing_rut'] ) ) {
        $rut = sanitize_text_field( wp_unslash( $_POST['billing_rut'] ) );
        if ( ! rdcl_validar_rut( $rut ) ) {
            wc_add_notice( __( 'El RUT ingresado no es valido. Formato esperado: 12.345.678-9', 'ropa-deportiva-cl' ), 'error' );
        }
    }
}
add_action( 'woocommerce_checkout_process', 'rdcl_validate_checkout_rut' );

/**
 * Guardar campos personalizados en el pedido
 */
function rdcl_save_checkout_fields( $order_id ) {
    $campos = array( 'billing_rut', 'billing_region', 'billing_comuna' );
    foreach ( $campos as $campo ) {
        if ( ! empty( $_POST[ $campo ] ) ) {
            update_post_meta( $order_id, '_' . $campo, sanitize_text_field( wp_unslash( $_POST[ $campo ] ) ) );
        }
    }
}
add_action( 'woocommerce_checkout_update_order_meta', 'rdcl_save_checkout_fields' );

/**
 * Mostrar campos personalizados en admin order
 */
function rdcl_display_admin_order_meta( $order ) {
    $rut     = get_post_meta( $order->get_id(), '_billing_rut', true );
    $region  = get_post_meta( $order->get_id(), '_billing_region', true );
    $comuna  = get_post_meta( $order->get_id(), '_billing_comuna', true );

    if ( $rut ) {
        echo '<p><strong>' . esc_html__( 'RUT', 'ropa-deportiva-cl' ) . ':</strong> ' . esc_html( $rut ) . '</p>';
    }
    if ( $region ) {
        $regiones = rdcl_get_regiones_chile();
        echo '<p><strong>' . esc_html__( 'Region', 'ropa-deportiva-cl' ) . ':</strong> ' . esc_html( isset( $regiones[ $region ] ) ? $regiones[ $region ] : $region ) . '</p>';
    }
    if ( $comuna ) {
        echo '<p><strong>' . esc_html__( 'Comuna', 'ropa-deportiva-cl' ) . ':</strong> ' . esc_html( $comuna ) . '</p>';
    }
}
add_action( 'woocommerce_admin_order_data_after_billing_address', 'rdcl_display_admin_order_meta' );

/**
 * AJAX - obtener comunas por region
 */
function rdcl_ajax_comunas_por_region() {
    check_ajax_referer( 'rdcl_checkout', 'nonce' );
    $region = isset( $_POST['region'] ) ? sanitize_text_field( wp_unslash( $_POST['region'] ) ) : '';
    $data   = rdcl_get_comunas_chile();
    if ( isset( $data[ $region ] ) ) {
        wp_send_json_success( $data[ $region ] );
    }
    wp_send_json_error( array( 'message' => __( 'Region no encontrada', 'ropa-deportiva-cl' ) ) );
}
add_action( 'wp_ajax_rdcl_comunas', 'rdcl_ajax_comunas_por_region' );
add_action( 'wp_ajax_nopriv_rdcl_comunas', 'rdcl_ajax_comunas_por_region' );

/**
 * Remover pasos innecesarios - 1 solo paso
 */
function rdcl_simplify_checkout() {
    // Forzar mostrar todo en 1 paso (sin login previo)
    add_filter( 'woocommerce_enable_guest_checkout', '__return_true' );
    add_filter( 'woocommerce_checkout_registration_enabled', '__return_false' );
    add_filter( 'woocommerce_checkout_registration_required', '__return_false' );
}
add_action( 'init', 'rdcl_simplify_checkout' );

/**
 * Establecer CLP como moneda y Chile como pais por defecto
 */
function rdcl_set_chile_defaults( $value ) {
    return 'CL';
}
add_filter( 'default_checkout_billing_country', 'rdcl_set_chile_defaults' );
add_filter( 'default_checkout_shipping_country', 'rdcl_set_chile_defaults' );

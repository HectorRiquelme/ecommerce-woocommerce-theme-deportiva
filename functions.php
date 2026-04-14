<?php
/**
 * Ropa Deportiva CL Child Theme - Functions
 *
 * Funcionalidades principales:
 * - Child theme de Storefront (WooCommerce)
 * - Badge envio gratis sobre $30.000
 * - Selector de talla/color con preview
 * - Checkout simplificado en 1 paso (RUT, comuna, region, etc.)
 * - Pagina seguimiento de pedidos
 * - Datos de contacto y medios de pago chilenos
 *
 * @package RopaDeportivaCL
 * @author  Hector Riquelme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'RDCL_VERSION', '1.0.0' );
define( 'RDCL_PATH', get_stylesheet_directory() );
define( 'RDCL_URI', get_stylesheet_directory_uri() );
define( 'RDCL_ENVIO_GRATIS_MIN', 30000 );

/**
 * Cargar estilos y scripts
 */
function rdcl_enqueue_assets() {
    // Estilo del theme padre (Storefront)
    wp_enqueue_style(
        'storefront-style',
        get_template_directory_uri() . '/style.css',
        array(),
        wp_get_theme( 'storefront' )->get( 'Version' )
    );

    // Estilo del child theme
    wp_enqueue_style(
        'rdcl-child-style',
        get_stylesheet_uri(),
        array( 'storefront-style' ),
        RDCL_VERSION
    );

    // JS principal
    wp_enqueue_script(
        'rdcl-main',
        RDCL_URI . '/assets/js/main.js',
        array( 'jquery' ),
        RDCL_VERSION,
        true
    );

    // JS de selectores de producto
    if ( function_exists( 'is_product' ) && is_product() ) {
        wp_enqueue_script(
            'rdcl-producto',
            RDCL_URI . '/assets/js/producto.js',
            array( 'jquery' ),
            RDCL_VERSION,
            true
        );
    }

    // JS slider
    if ( function_exists( 'is_product' ) && ( is_product() || is_shop() ) ) {
        wp_enqueue_script(
            'rdcl-slider',
            RDCL_URI . '/assets/js/slider.js',
            array( 'jquery' ),
            RDCL_VERSION,
            true
        );
    }

    // JS checkout
    if ( function_exists( 'is_checkout' ) && is_checkout() ) {
        wp_enqueue_script(
            'rdcl-checkout',
            RDCL_URI . '/assets/js/checkout.js',
            array( 'jquery' ),
            RDCL_VERSION,
            true
        );

        wp_localize_script(
            'rdcl-checkout',
            'rdcl_checkout',
            array(
                'ajax_url' => admin_url( 'admin-ajax.php' ),
                'nonce'    => wp_create_nonce( 'rdcl_checkout' ),
            )
        );
    }

    // JS seguimiento
    wp_enqueue_script(
        'rdcl-tracking',
        RDCL_URI . '/assets/js/tracking.js',
        array( 'jquery' ),
        RDCL_VERSION,
        true
    );

    wp_localize_script(
        'rdcl-tracking',
        'rdcl_tracking',
        array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'rdcl_tracking' ),
        )
    );
}
add_action( 'wp_enqueue_scripts', 'rdcl_enqueue_assets', 20 );

/**
 * Declarar soporte WooCommerce
 */
function rdcl_theme_setup() {
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );

    load_child_theme_textdomain( 'ropa-deportiva-cl', RDCL_PATH . '/languages' );
}
add_action( 'after_setup_theme', 'rdcl_theme_setup' );

/**
 * Agregar clase rdcl-theme al body
 */
function rdcl_body_class( $classes ) {
    $classes[] = 'rdcl-theme';
    return $classes;
}
add_filter( 'body_class', 'rdcl_body_class' );

/**
 * Incluir archivos adicionales
 */
require_once RDCL_PATH . '/inc/comunas-chile.php';
require_once RDCL_PATH . '/inc/checkout-chile.php';
require_once RDCL_PATH . '/inc/tracking.php';
require_once RDCL_PATH . '/inc/product-options.php';
require_once RDCL_PATH . '/inc/sample-data.php';

/**
 * Badge envio gratis en loop de productos
 */
function rdcl_badge_envio_gratis_loop() {
    global $product;
    if ( ! $product instanceof WC_Product ) {
        return;
    }
    $precio = (float) $product->get_price();
    if ( $precio >= RDCL_ENVIO_GRATIS_MIN ) {
        echo '<span class="rdcl-envio-gratis-badge">' . esc_html__( 'Envio gratis sobre $30.000', 'ropa-deportiva-cl' ) . '</span>';
    } else {
        echo '<span class="rdcl-envio-gratis-badge" style="background:linear-gradient(135deg,#f39c12,#e67e22);">' . esc_html__( 'Envio gratis sobre $30.000', 'ropa-deportiva-cl' ) . '</span>';
    }
}
add_action( 'woocommerce_after_shop_loop_item_title', 'rdcl_badge_envio_gratis_loop', 15 );
add_action( 'woocommerce_single_product_summary', 'rdcl_badge_envio_gratis_loop', 12 );

/**
 * Formatear precio en CLP
 */
function rdcl_formato_precio_clp( $price ) {
    return '$' . number_format( (float) $price, 0, ',', '.' );
}

/**
 * Filtrar formato WC para CLP
 */
function rdcl_currency_format( $format, $currency_pos ) {
    return '%1$s %2$s';
}
add_filter( 'woocommerce_price_format', 'rdcl_currency_format', 10, 2 );

function rdcl_currency_symbol( $symbol, $currency ) {
    if ( 'CLP' === $currency ) {
        return '$';
    }
    return $symbol;
}
add_filter( 'woocommerce_currency_symbol', 'rdcl_currency_symbol', 10, 2 );

function rdcl_price_decimals( $decimals ) {
    return 0;
}
add_filter( 'wc_get_price_decimals', 'rdcl_price_decimals' );

function rdcl_thousand_separator( $sep ) {
    return '.';
}
add_filter( 'wc_get_price_thousand_separator', 'rdcl_thousand_separator' );

/**
 * Registrar templates de pagina
 */
function rdcl_register_page_templates( $templates ) {
    $templates['page-templates/tracking.php']  = __( 'Seguimiento de Pedido', 'ropa-deportiva-cl' );
    $templates['page-templates/checkout.php']  = __( 'Checkout Simplificado', 'ropa-deportiva-cl' );
    return $templates;
}
add_filter( 'theme_page_templates', 'rdcl_register_page_templates' );

/**
 * Configurar menu navegacion
 */
function rdcl_register_menus() {
    register_nav_menus( array(
        'primary' => __( 'Menu principal', 'ropa-deportiva-cl' ),
        'footer'  => __( 'Menu footer', 'ropa-deportiva-cl' ),
    ) );
}
add_action( 'init', 'rdcl_register_menus' );

/**
 * Shortcode boton seguimiento (util para menu/header)
 */
function rdcl_shortcode_seguimiento( $atts ) {
    $atts = shortcode_atts( array(
        'url' => site_url( '/seguimiento/' ),
    ), $atts );
    return '<a class="rdcl-cart-link" href="' . esc_url( $atts['url'] ) . '">' . esc_html__( 'Seguir mi pedido', 'ropa-deportiva-cl' ) . '</a>';
}
add_shortcode( 'rdcl_seguimiento', 'rdcl_shortcode_seguimiento' );

/**
 * Footer personalizado con hook Storefront
 */
function rdcl_custom_footer() {
    get_template_part( 'template-parts/footer', 'rdcl' );
}
add_action( 'storefront_footer', 'rdcl_custom_footer', 5 );
// Quitar footer por defecto de Storefront para evitar duplicados
add_action( 'init', function() {
    remove_action( 'storefront_footer', 'storefront_footer_widgets', 10 );
    remove_action( 'storefront_footer', 'storefront_credit', 20 );
} );

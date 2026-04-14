<?php
/**
 * Template Name: Seguimiento de Pedido
 *
 * @package RopaDeportivaCL
 */

get_header(); ?>

<main class="rdcl-tracking-page">
    <h1><?php esc_html_e( 'Seguimiento de Pedido', 'ropa-deportiva-cl' ); ?></h1>
    <p class="rdcl-sub"><?php esc_html_e( 'Ingresa el numero de tu pedido para conocer el estado de tu envio.', 'ropa-deportiva-cl' ); ?></p>

    <form id="rdcl-tracking-form" class="rdcl-tracking-form">
        <div class="rdcl-form-row two-cols">
            <div class="rdcl-form-group">
                <label for="rdcl_order_number"><?php esc_html_e( 'Numero de pedido', 'ropa-deportiva-cl' ); ?> *</label>
                <input type="text" id="rdcl_order_number" name="order_number" placeholder="#1234" required>
            </div>
            <div class="rdcl-form-group">
                <label for="rdcl_order_email"><?php esc_html_e( 'Email (opcional)', 'ropa-deportiva-cl' ); ?></label>
                <input type="email" id="rdcl_order_email" name="order_email" placeholder="tu@email.cl">
            </div>
        </div>
        <button type="submit" class="rdcl-btn-pagar"><?php esc_html_e( 'Buscar pedido', 'ropa-deportiva-cl' ); ?></button>
    </form>

    <div id="rdcl-tracking-result" class="rdcl-tracking-result" aria-live="polite">
        <p><?php esc_html_e( 'Los resultados de tu pedido apareceran aqui.', 'ropa-deportiva-cl' ); ?></p>
    </div>
</main>

<?php get_footer(); ?>

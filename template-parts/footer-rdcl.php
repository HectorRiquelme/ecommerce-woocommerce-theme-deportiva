<?php
/**
 * Footer personalizado - Ropa Deportiva CL
 *
 * Contiene datos de contacto, redes sociales y medios de pago chilenos.
 *
 * @package RopaDeportivaCL
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<footer class="rdcl-footer">
    <div class="rdcl-container">
        <div class="rdcl-footer-grid">

            <div class="rdcl-footer-col">
                <h4><?php esc_html_e( 'Contacto', 'ropa-deportiva-cl' ); ?></h4>
                <p>
                    <strong>Ropa Deportiva CL</strong><br>
                    Av. Providencia 1234, Providencia<br>
                    Santiago, Chile<br>
                </p>
                <p>
                    Email: <a href="mailto:contacto@ropadeportivacl.cl">contacto@ropadeportivacl.cl</a><br>
                    Telefono: <a href="tel:+56223456789">+56 2 2345 6789</a><br>
                    WhatsApp: <a href="https://wa.me/56912345678">+56 9 1234 5678</a>
                </p>
                <p>
                    <strong><?php esc_html_e( 'Horario atencion:', 'ropa-deportiva-cl' ); ?></strong><br>
                    Lunes a Viernes: 9:00 - 19:00<br>
                    Sabado: 10:00 - 14:00
                </p>
            </div>

            <div class="rdcl-footer-col">
                <h4><?php esc_html_e( 'Enlaces', 'ropa-deportiva-cl' ); ?></h4>
                <ul>
                    <li><a href="<?php echo esc_url( home_url( '/tienda/' ) ); ?>"><?php esc_html_e( 'Tienda', 'ropa-deportiva-cl' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/seguimiento/' ) ); ?>"><?php esc_html_e( 'Seguimiento de Pedido', 'ropa-deportiva-cl' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/preguntas-frecuentes/' ) ); ?>"><?php esc_html_e( 'Preguntas frecuentes', 'ropa-deportiva-cl' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/politica-de-cambios/' ) ); ?>"><?php esc_html_e( 'Politica de cambios y devoluciones', 'ropa-deportiva-cl' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/terminos/' ) ); ?>"><?php esc_html_e( 'Terminos y condiciones', 'ropa-deportiva-cl' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>"><?php esc_html_e( 'Contacto', 'ropa-deportiva-cl' ); ?></a></li>
                </ul>

                <h4 style="margin-top:20px;"><?php esc_html_e( 'Siguenos', 'ropa-deportiva-cl' ); ?></h4>
                <div class="rdcl-social-icons">
                    <a href="https://www.facebook.com/" target="_blank" rel="noopener" aria-label="Facebook">f</a>
                    <a href="https://www.instagram.com/" target="_blank" rel="noopener" aria-label="Instagram">IG</a>
                    <a href="https://www.tiktok.com/" target="_blank" rel="noopener" aria-label="TikTok">TT</a>
                    <a href="https://www.youtube.com/" target="_blank" rel="noopener" aria-label="YouTube">YT</a>
                    <a href="https://www.x.com/" target="_blank" rel="noopener" aria-label="X">X</a>
                </div>
            </div>

            <div class="rdcl-footer-col">
                <h4><?php esc_html_e( 'Medios de Pago', 'ropa-deportiva-cl' ); ?></h4>
                <p><?php esc_html_e( 'Paga de forma segura con los principales medios de pago en Chile:', 'ropa-deportiva-cl' ); ?></p>
                <div class="rdcl-payment-logos">
                    <span class="rdcl-payment-logo webpay">WebPay Plus</span>
                    <span class="rdcl-payment-logo khipu">Khipu</span>
                    <span class="rdcl-payment-logo">Mach</span>
                    <span class="rdcl-payment-logo">Mercado Pago</span>
                </div>

                <h4 style="margin-top:20px;"><?php esc_html_e( 'Envios', 'ropa-deportiva-cl' ); ?></h4>
                <p>
                    <?php esc_html_e( 'Despachamos a todo Chile con Starken, Chilexpress y Blue Express.', 'ropa-deportiva-cl' ); ?><br>
                    <strong><?php esc_html_e( 'Envio gratis por compras sobre $30.000', 'ropa-deportiva-cl' ); ?></strong>
                </p>
            </div>

        </div>

        <div class="rdcl-footer-bottom">
            <p>
                &copy; <?php echo esc_html( date( 'Y' ) ); ?> Ropa Deportiva CL. <?php esc_html_e( 'Todos los derechos reservados.', 'ropa-deportiva-cl' ); ?>
                <br>
                <?php esc_html_e( 'Sitio desarrollado en Chile.', 'ropa-deportiva-cl' ); ?>
            </p>
        </div>
    </div>
</footer>

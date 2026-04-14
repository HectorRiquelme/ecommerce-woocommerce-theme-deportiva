/**
 * Selector de talla y color en pagina de producto
 */
(function ($) {
    'use strict';

    $(document).ready(function () {

        // Selector talla
        $(document).on('click', '.rdcl-size-option', function () {
            var $btn = $(this);
            if ($btn.hasClass('unavailable')) {
                return;
            }
            $btn.siblings().removeClass('selected');
            $btn.addClass('selected');
            $('#rdcl_talla_input').val($btn.data('value'));
        });

        // Selector color con preview
        $(document).on('click', '.rdcl-color-option', function () {
            var $btn = $(this);
            $btn.siblings().removeClass('selected');
            $btn.addClass('selected');
            $('#rdcl_color_input').val($btn.data('value'));
            $('#rdcl-color-label-text').text($btn.data('label'));

            // Preview visual: cambiar tinte a imagen principal
            var $mainImg = $('.woocommerce-product-gallery__image img').first();
            if ($mainImg.length) {
                var hex = $btn.css('background-color');
                $mainImg.css({
                    'transition': 'filter 0.3s ease',
                    'filter': 'hue-rotate(0deg)'
                });
                // Efecto visual de "cambio de color"
                $mainImg.animate({ opacity: 0.6 }, 150, function () {
                    $(this).animate({ opacity: 1 }, 150);
                });
            }
        });

        // Validacion antes de agregar al carrito
        $('form.cart').on('submit', function (e) {
            var talla = $('#rdcl_talla_input').val();
            var color = $('#rdcl_color_input').val();
            if (!talla || !color) {
                e.preventDefault();
                alert('Por favor selecciona una talla y un color.');
                return false;
            }
        });
    });
})(jQuery);

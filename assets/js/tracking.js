/**
 * Seguimiento de pedido - busqueda AJAX
 */
(function ($) {
    'use strict';

    $(document).ready(function () {
        $('#rdcl-tracking-form').on('submit', function (e) {
            e.preventDefault();

            var $form = $(this);
            var $result = $('#rdcl-tracking-result');
            var $submit = $form.find('button[type="submit"]');
            var orderNumber = $form.find('#rdcl_order_number').val();
            var orderEmail = $form.find('#rdcl_order_email').val();

            if (!orderNumber) {
                $result.html('<p style="color:#e63946;">Debes ingresar el numero de pedido.</p>');
                return;
            }

            $submit.prop('disabled', true).text('Buscando...');
            $result.html('<p>Buscando pedido...</p>');

            $.post(rdcl_tracking.ajax_url, {
                action: 'rdcl_buscar_pedido',
                nonce: rdcl_tracking.nonce,
                order_number: orderNumber,
                order_email: orderEmail
            }).done(function (res) {
                $submit.prop('disabled', false).text('Buscar pedido');
                if (res.success) {
                    renderResult(res.data, $result);
                } else {
                    $result.html('<p style="color:#e63946;">' + (res.data.message || 'No encontrado') + '</p>');
                }
            }).fail(function () {
                $submit.prop('disabled', false).text('Buscar pedido');
                $result.html('<p style="color:#e63946;">Error de conexion. Intenta nuevamente.</p>');
            });
        });

        function renderResult(data, $target) {
            var steps = [
                { num: 1, label: 'Recibido' },
                { num: 2, label: 'Preparacion' },
                { num: 3, label: 'Enviado' },
                { num: 4, label: 'Entregado' }
            ];

            var stepsHtml = '<div class="rdcl-tracking-steps">';
            steps.forEach(function (s) {
                var cls = '';
                if (data.step > s.num) cls = 'done';
                else if (data.step === s.num) cls = 'current';
                stepsHtml += '<div class="rdcl-step ' + cls + '">' +
                    '<div class="dot">' + s.num + '</div>' +
                    '<small>' + s.label + '</small>' +
                    '</div>';
            });
            stepsHtml += '</div>';

            var itemsHtml = '';
            if (data.items && data.items.length) {
                itemsHtml = '<h4>Productos</h4><ul style="padding-left:18px;">';
                data.items.forEach(function (it) {
                    itemsHtml += '<li>' + it.qty + 'x ' + it.name + ' - ' + it.subtotal + '</li>';
                });
                itemsHtml += '</ul>';
            }

            var html = '<h3>Pedido #' + data.numero + '</h3>' +
                '<p><strong>Cliente:</strong> ' + data.cliente + '</p>' +
                '<p><strong>Fecha:</strong> ' + data.fecha + '</p>' +
                '<p><strong>Direccion:</strong> ' + (data.direccion || '-') + ', ' + (data.comuna || '-') + '</p>' +
                '<p><strong>Total:</strong> ' + data.total + '</p>' +
                '<p><strong>Estado actual:</strong> <span style="color:#e63946;font-weight:bold;">' + data.estado + '</span></p>' +
                stepsHtml +
                itemsHtml;

            $target.html(html);
        }
    });
})(jQuery);

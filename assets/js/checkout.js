/**
 * Checkout simplificado - validacion y carga dinamica de comunas
 */
(function ($) {
    'use strict';

    /**
     * Formatear RUT mientras se escribe: 123456789 -> 12.345.678-9
     */
    function formatRut(value) {
        value = value.replace(/[^0-9kK]/g, '');
        if (value.length < 2) return value;
        var dv = value.slice(-1).toUpperCase();
        var num = value.slice(0, -1);
        num = num.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        return num + '-' + dv;
    }

    /**
     * Validar digito verificador RUT
     */
    function validarRut(rut) {
        rut = rut.replace(/[^0-9kK]/g, '');
        if (rut.length < 2) return false;
        var dv = rut.slice(-1).toLowerCase();
        var num = rut.slice(0, -1);
        if (!/^\d+$/.test(num)) return false;

        var suma = 0;
        var mult = 2;
        for (var i = num.length - 1; i >= 0; i--) {
            suma += parseInt(num.charAt(i), 10) * mult;
            mult = mult === 7 ? 2 : mult + 1;
        }
        var resto = suma % 11;
        var dvCalc = 11 - resto;
        var dvFinal;
        if (dvCalc === 11) dvFinal = '0';
        else if (dvCalc === 10) dvFinal = 'k';
        else dvFinal = dvCalc.toString();

        return dv === dvFinal;
    }

    $(document).ready(function () {

        // Format RUT on input
        $(document).on('input', '#billing_rut', function () {
            var formatted = formatRut($(this).val());
            $(this).val(formatted);
        });

        // Validate RUT on blur
        $(document).on('blur', '#billing_rut', function () {
            var $group = $(this).closest('.rdcl-form-group, .form-row');
            if ($(this).val() && !validarRut($(this).val())) {
                $group.addClass('has-error');
                if (!$group.find('.rdcl-error').length) {
                    $group.append('<span class="rdcl-error">RUT invalido</span>');
                }
            } else {
                $group.removeClass('has-error');
            }
        });

        // Cargar comunas al cambiar region
        $(document).on('change', '#billing_region', function () {
            var region = $(this).val();
            var $comunaSelect = $('#billing_comuna');
            $comunaSelect.html('<option value="">Cargando...</option>');

            if (!region) {
                $comunaSelect.html('<option value="">-- Selecciona una region primero --</option>');
                return;
            }

            $.post(rdcl_checkout.ajax_url, {
                action: 'rdcl_comunas',
                nonce: rdcl_checkout.nonce,
                region: region
            }).done(function (res) {
                if (res.success && res.data && res.data.length) {
                    var html = '<option value="">-- Selecciona --</option>';
                    $.each(res.data, function (i, comuna) {
                        html += '<option value="' + comuna + '">' + comuna + '</option>';
                    });
                    $comunaSelect.html(html);
                } else {
                    $comunaSelect.html('<option value="">Sin comunas disponibles</option>');
                }
            }).fail(function () {
                $comunaSelect.html('<option value="">Error cargando comunas</option>');
            });
        });

        // Validar formato telefono chileno
        $(document).on('blur', '#billing_phone', function () {
            var val = $(this).val().replace(/\s|\-/g, '');
            var $group = $(this).closest('.rdcl-form-group, .form-row');
            var valid = /^(\+?56)?9\d{8}$/.test(val);
            if (val && !valid) {
                $group.addClass('has-error');
            } else {
                $group.removeClass('has-error');
            }
        });
    });
})(jQuery);

<?php
/**
 * Comunas y regiones de Chile para checkout
 *
 * @package RopaDeportivaCL
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Lista de regiones de Chile
 */
function rdcl_get_regiones_chile() {
    return array(
        'AP' => 'Arica y Parinacota',
        'TA' => 'Tarapaca',
        'AN' => 'Antofagasta',
        'AT' => 'Atacama',
        'CO' => 'Coquimbo',
        'VS' => 'Valparaiso',
        'RM' => 'Region Metropolitana',
        'LI' => 'Libertador General Bernardo OHiggins',
        'ML' => 'Maule',
        'NB' => 'Nuble',
        'BI' => 'Biobio',
        'AR' => 'La Araucania',
        'LR' => 'Los Rios',
        'LL' => 'Los Lagos',
        'AI' => 'Aysen',
        'MA' => 'Magallanes',
    );
}

/**
 * Lista de comunas de Chile agrupadas por region.
 * (Lista representativa - facilmente extensible).
 */
function rdcl_get_comunas_chile() {
    return array(
        'AP' => array( 'Arica', 'Camarones', 'Putre', 'General Lagos' ),
        'TA' => array( 'Iquique', 'Alto Hospicio', 'Pozo Almonte', 'Pica' ),
        'AN' => array( 'Antofagasta', 'Mejillones', 'Taltal', 'Calama', 'Tocopilla' ),
        'AT' => array( 'Copiapo', 'Caldera', 'Tierra Amarilla', 'Vallenar', 'Huasco' ),
        'CO' => array( 'La Serena', 'Coquimbo', 'Ovalle', 'Illapel', 'Salamanca', 'Vicuna' ),
        'VS' => array(
            'Valparaiso', 'Vina del Mar', 'Concon', 'Quilpue', 'Villa Alemana',
            'San Antonio', 'Los Andes', 'San Felipe', 'Quillota', 'La Ligua', 'Limache',
        ),
        'RM' => array(
            'Santiago', 'Providencia', 'Las Condes', 'Vitacura', 'Lo Barnechea', 'Nunoa',
            'La Reina', 'Macul', 'Penalolen', 'La Florida', 'Puente Alto', 'San Bernardo',
            'Maipu', 'Quilicura', 'Huechuraba', 'Conchali', 'Independencia', 'Recoleta',
            'Renca', 'Pudahuel', 'Cerro Navia', 'Lo Prado', 'Quinta Normal', 'Estacion Central',
            'Cerrillos', 'Maipu', 'Pedro Aguirre Cerda', 'San Miguel', 'San Joaquin', 'La Cisterna',
            'El Bosque', 'La Granja', 'La Pintana', 'San Ramon', 'Lo Espejo', 'Buin', 'Paine',
            'Melipilla', 'Talagante', 'Penaflor', 'Isla de Maipo', 'Colina', 'Lampa', 'Til Til',
        ),
        'LI' => array( 'Rancagua', 'Machali', 'Graneros', 'San Fernando', 'Santa Cruz', 'Pichilemu' ),
        'ML' => array( 'Talca', 'Curico', 'Linares', 'Constitucion', 'Cauquenes', 'Molina' ),
        'NB' => array( 'Chillan', 'Chillan Viejo', 'San Carlos', 'Bulnes', 'Quirihue' ),
        'BI' => array( 'Concepcion', 'Talcahuano', 'Hualpen', 'San Pedro de la Paz', 'Chiguayante', 'Coronel', 'Lota', 'Los Angeles', 'Arauco' ),
        'AR' => array( 'Temuco', 'Padre Las Casas', 'Villarrica', 'Pucon', 'Angol', 'Victoria' ),
        'LR' => array( 'Valdivia', 'La Union', 'Rio Bueno', 'Panguipulli', 'Paillaco' ),
        'LL' => array( 'Puerto Montt', 'Puerto Varas', 'Osorno', 'Castro', 'Ancud', 'Frutillar' ),
        'AI' => array( 'Coyhaique', 'Puerto Aysen', 'Chile Chico', 'Cochrane' ),
        'MA' => array( 'Punta Arenas', 'Puerto Natales', 'Porvenir', 'Puerto Williams' ),
    );
}

/**
 * Devuelve todas las comunas planas (sin agrupar)
 */
function rdcl_get_comunas_flat() {
    $all = array();
    foreach ( rdcl_get_comunas_chile() as $region_code => $comunas ) {
        foreach ( $comunas as $comuna ) {
            $all[] = $comuna;
        }
    }
    sort( $all );
    return array_unique( $all );
}

/**
 * Validar RUT chileno (formato y digito verificador)
 */
function rdcl_validar_rut( $rut ) {
    $rut = preg_replace( '/[^0-9kK]/', '', $rut );
    if ( strlen( $rut ) < 2 ) {
        return false;
    }
    $dv     = strtolower( substr( $rut, -1 ) );
    $numero = substr( $rut, 0, -1 );
    if ( ! ctype_digit( $numero ) ) {
        return false;
    }

    $suma       = 0;
    $multiplier = 2;
    for ( $i = strlen( $numero ) - 1; $i >= 0; $i-- ) {
        $suma      += (int) $numero[ $i ] * $multiplier;
        $multiplier = $multiplier === 7 ? 2 : $multiplier + 1;
    }
    $resto   = $suma % 11;
    $dv_calc = 11 - $resto;
    if ( 11 === $dv_calc ) {
        $dv_calc = '0';
    } elseif ( 10 === $dv_calc ) {
        $dv_calc = 'k';
    } else {
        $dv_calc = (string) $dv_calc;
    }
    return $dv === $dv_calc;
}

/**
 * Formatear RUT: 12345678-9 -> 12.345.678-9
 */
function rdcl_formatear_rut( $rut ) {
    $rut = preg_replace( '/[^0-9kK]/', '', $rut );
    if ( strlen( $rut ) < 2 ) {
        return $rut;
    }
    $dv     = substr( $rut, -1 );
    $numero = substr( $rut, 0, -1 );
    return number_format( (int) $numero, 0, ',', '.' ) . '-' . strtoupper( $dv );
}

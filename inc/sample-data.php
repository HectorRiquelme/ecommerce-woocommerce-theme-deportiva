<?php
/**
 * Importador de datos de prueba via WP-CLI
 *
 * Uso:
 *   wp rdcl import-sample-data
 *   wp rdcl import-sample-data --force  (re-importa aunque existan)
 *
 * @package RopaDeportivaCL
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Comando WP-CLI para importar productos de prueba
 */
if ( defined( 'WP_CLI' ) && WP_CLI ) {

    class RDCL_Sample_Data_Command {

        /**
         * Importa productos y categorias de ejemplo.
         *
         * ## OPTIONS
         *
         * [--force]
         * : Si ya existen productos, los elimina y re-importa.
         *
         * ## EXAMPLES
         *
         *     wp rdcl import-sample-data
         *     wp rdcl import-sample-data --force
         */
        public function import_sample_data( $args, $assoc_args ) {
            $force = isset( $assoc_args['force'] );
            $json  = RDCL_PATH . '/data/sample-products.json';

            if ( ! file_exists( $json ) ) {
                WP_CLI::error( 'Archivo sample-products.json no encontrado en /data/' );
            }

            $data = json_decode( file_get_contents( $json ), true );
            if ( empty( $data ) ) {
                WP_CLI::error( 'sample-products.json vacio o invalido.' );
            }

            // Crear categorias
            $cat_map = array();
            if ( ! empty( $data['categorias'] ) ) {
                foreach ( $data['categorias'] as $cat ) {
                    $existing = term_exists( $cat['slug'], 'product_cat' );
                    if ( $existing && ! $force ) {
                        $cat_map[ $cat['slug'] ] = (int) $existing['term_id'];
                        WP_CLI::log( "Categoria ya existe: {$cat['name']}" );
                        continue;
                    }
                    if ( $existing && $force ) {
                        wp_delete_term( (int) $existing['term_id'], 'product_cat' );
                    }
                    $term = wp_insert_term( $cat['name'], 'product_cat', array(
                        'slug'        => $cat['slug'],
                        'description' => isset( $cat['description'] ) ? $cat['description'] : '',
                    ) );
                    if ( is_wp_error( $term ) ) {
                        WP_CLI::warning( "No se pudo crear categoria {$cat['name']}: " . $term->get_error_message() );
                        continue;
                    }
                    $cat_map[ $cat['slug'] ] = (int) $term['term_id'];
                    WP_CLI::success( "Categoria creada: {$cat['name']}" );
                }
            }

            // Crear productos
            $creados = 0;
            if ( ! empty( $data['productos'] ) ) {
                foreach ( $data['productos'] as $p ) {
                    // Evitar duplicados por SKU
                    $existing_id = wc_get_product_id_by_sku( $p['sku'] );
                    if ( $existing_id && ! $force ) {
                        WP_CLI::log( "Producto ya existe (SKU {$p['sku']}), saltando." );
                        continue;
                    }
                    if ( $existing_id && $force ) {
                        wp_delete_post( $existing_id, true );
                    }

                    $product = new WC_Product_Simple();
                    $product->set_name( $p['nombre'] );
                    $product->set_status( 'publish' );
                    $product->set_catalog_visibility( 'visible' );
                    $product->set_description( $p['descripcion'] );
                    $product->set_short_description( isset( $p['descripcion_corta'] ) ? $p['descripcion_corta'] : '' );
                    $product->set_sku( $p['sku'] );
                    $product->set_price( $p['precio'] );
                    $product->set_regular_price( $p['precio'] );
                    if ( ! empty( $p['precio_oferta'] ) ) {
                        $product->set_sale_price( $p['precio_oferta'] );
                        $product->set_price( $p['precio_oferta'] );
                    }
                    $product->set_manage_stock( true );
                    $product->set_stock_quantity( isset( $p['stock'] ) ? (int) $p['stock'] : 100 );
                    $product->set_stock_status( 'instock' );

                    // Asignar categoria
                    if ( ! empty( $p['categoria'] ) && isset( $cat_map[ $p['categoria'] ] ) ) {
                        $product->set_category_ids( array( $cat_map[ $p['categoria'] ] ) );
                    }

                    // Atributos talla y color
                    $atributos = array();

                    if ( ! empty( $p['tallas'] ) ) {
                        $attr = new WC_Product_Attribute();
                        $attr->set_name( 'Talla' );
                        $attr->set_options( $p['tallas'] );
                        $attr->set_visible( true );
                        $atributos[] = $attr;
                    }
                    if ( ! empty( $p['colores'] ) ) {
                        $attr = new WC_Product_Attribute();
                        $attr->set_name( 'Color' );
                        $attr->set_options( $p['colores'] );
                        $attr->set_visible( true );
                        $atributos[] = $attr;
                    }
                    if ( ! empty( $atributos ) ) {
                        $product->set_attributes( $atributos );
                    }

                    $product_id = $product->save();

                    // Imagen placeholder
                    if ( $product_id && ! empty( $p['imagen_url'] ) ) {
                        $this->set_placeholder_image( $product_id, $p['imagen_url'], $p['nombre'] );
                    }

                    $creados++;
                    WP_CLI::success( "Producto creado: {$p['nombre']} (ID {$product_id})" );
                }
            }

            WP_CLI::success( sprintf( '%d productos importados correctamente.', $creados ) );
        }

        /**
         * Asigna imagen placeholder al producto (desde URL remota o ID local)
         */
        private function set_placeholder_image( $product_id, $url, $nombre ) {
            require_once ABSPATH . 'wp-admin/includes/media.php';
            require_once ABSPATH . 'wp-admin/includes/file.php';
            require_once ABSPATH . 'wp-admin/includes/image.php';

            $tmp = download_url( $url );
            if ( is_wp_error( $tmp ) ) {
                WP_CLI::warning( "No se pudo descargar imagen para {$nombre}: " . $tmp->get_error_message() );
                return;
            }
            $file_array = array(
                'name'     => sanitize_title( $nombre ) . '.jpg',
                'tmp_name' => $tmp,
            );
            $attach_id = media_handle_sideload( $file_array, $product_id );
            if ( is_wp_error( $attach_id ) ) {
                @unlink( $tmp );
                return;
            }
            set_post_thumbnail( $product_id, $attach_id );
        }
    }

    WP_CLI::add_command( 'rdcl import-sample-data', array( 'RDCL_Sample_Data_Command', 'import_sample_data' ) );
}

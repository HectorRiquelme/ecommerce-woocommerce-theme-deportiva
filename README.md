# Ropa Deportiva CL - Child Theme WooCommerce

Child theme de Storefront (WooCommerce) para una tienda de ropa deportiva chilena. Incluye checkout simplificado en un paso con campos locales (RUT, comuna, region), badge de envio gratis, selector de talla/color con preview visual, slider de productos relacionados, pagina de seguimiento de pedidos y footer con medios de pago chilenos (WebPay, Khipu).

**Autor:** Hector Riquelme ([HectorRiquelme](https://github.com/HectorRiquelme))

---

## Caracteristicas

1. **Pagina de producto personalizada**
   - Selector de talla (S / M / L / XL / XXL)
   - Selector de color con preview visual (circulos con color real)
   - Valida que el usuario elija talla y color antes de agregar al carrito
   - Guarda la seleccion en el item del carrito y en el pedido

2. **Badge "Envio gratis sobre $30.000"**
   - Se muestra en el listado de productos y en la pagina de producto
   - Visual destacado con gradiente verde

3. **Productos relacionados con slider**
   - Slider horizontal con scroll-snap (touch-friendly)
   - Autoplay, botones prev/next y soporte mobile

4. **Checkout simplificado en 1 paso**
   - Campo **RUT** con validacion (formato y digito verificador)
   - Campo **nombre completo**
   - Campo **direccion**
   - Dropdown **region** (16 regiones de Chile)
   - Dropdown **comuna** (carga dinamica via AJAX segun region)
   - Campo **telefono** con validacion formato chileno
   - Sin campos innecesarios (company, country, postcode, shipping separado)

5. **Pagina de seguimiento de pedido**
   - Busqueda por numero de orden (opcional email de validacion)
   - Linea de tiempo visual (Recibido -> Preparacion -> Enviado -> Entregado)
   - Muestra cliente, direccion, total, estado y items

6. **Footer personalizado**
   - Datos de contacto (direccion, email, telefono, WhatsApp, horarios)
   - Redes sociales (Facebook, Instagram, TikTok, YouTube, X)
   - Logos de medios de pago chilenos: **WebPay Plus** y **Khipu** (mas Mach, Mercado Pago)
   - Info de envio y politica

7. **Responsive mobile-first** - Probado desde 320px.

8. **Datos de prueba importables via WP-CLI** (12 productos, 5 categorias).

---

## Requisitos

- WordPress 6.0 o superior
- WooCommerce 8.0 o superior
- Theme padre: **Storefront** (instalado y activo)
- PHP 7.4 o superior
- (Opcional para datos de prueba) WP-CLI instalado

---

## Instalacion

### Opcion 1 - Subir via FTP / File Manager

1. Instala y activa el theme padre **Storefront**:
   - En tu WordPress ve a **Apariencia -> Temas -> Agregar nuevo**
   - Busca "Storefront" y haz clic en **Instalar**

2. Copia toda la carpeta `01_child_theme_ropa_deportiva` al directorio:
   ```
   wp-content/themes/ropa-deportiva-cl-child/
   ```
   (Puedes renombrar la carpeta al subirla).

3. En tu WordPress ve a **Apariencia -> Temas** y activa **Ropa Deportiva CL Child**.

### Opcion 2 - Subir como ZIP

1. Comprime la carpeta del child theme en un archivo `.zip`.
2. En WordPress ve a **Apariencia -> Temas -> Agregar nuevo -> Subir tema**.
3. Sube el `.zip` y actica el tema.

### Opcion 3 - Via WP-CLI

```bash
cd wp-content/themes/
# Copia o clona la carpeta aqui como "ropa-deportiva-cl-child"
wp theme activate ropa-deportiva-cl-child
```

---

## Configuracion post-instalacion

### 1. Configura WooCommerce para Chile

En **WooCommerce -> Ajustes -> General**:
- Ubicacion de la tienda: **Chile**
- Moneda: **Peso chileno ($) - CLP**
- Posicion de moneda: Izquierda
- Separador de miles: `.`
- Separador decimal: `,`
- Decimales: `0`

### 2. Configura medios de pago

En **WooCommerce -> Ajustes -> Pagos**:
- Instala plugins de **WebPay Plus Transbank** y/o **Khipu**
- Configura tus credenciales correspondientes

### 3. Pagina de seguimiento

El theme intenta crear automaticamente la pagina `/seguimiento/` al activarse.
Si no aparece, crea manualmente una pagina nueva:
- Titulo: **Seguimiento de Pedido**
- Slug: `seguimiento`
- Template: **Seguimiento de Pedido** (desde el selector de plantillas)

---

## Importar datos de prueba (WP-CLI)

Desde la raiz de tu WordPress ejecuta:

```bash
wp rdcl import-sample-data
```

Opciones:

```bash
# Re-importar borrando productos/categorias existentes con el mismo SKU/slug:
wp rdcl import-sample-data --force
```

Se crearan:
- **5 categorias**: Poleras Deportivas, Pantalones y Shorts, Zapatillas, Accesorios, Coleccion Mujer
- **12 productos** con tallas, colores, precios en CLP, stock y imagenes placeholder

Los datos estan en `data/sample-products.json` (facilmente editable).

---

## Estructura del theme

```
01_child_theme_ropa_deportiva/
├── style.css                    Header del theme + estilos principales
├── functions.php                Bootstrap, enqueues, hooks principales
├── README.md                    Este archivo
├── inc/
│   ├── comunas-chile.php        Lista regiones/comunas + validacion RUT
│   ├── checkout-chile.php       Modificaciones del checkout WC
│   ├── tracking.php             Backend de seguimiento de pedidos
│   ├── product-options.php      Selectores de talla/color
│   └── sample-data.php          Comando WP-CLI para importar datos
├── assets/
│   ├── css/                     (reservado para CSS adicional)
│   ├── js/
│   │   ├── main.js              JS general
│   │   ├── producto.js          Selectores talla/color
│   │   ├── slider.js            Slider productos relacionados
│   │   ├── checkout.js          Validacion RUT, AJAX comunas
│   │   └── tracking.js          Busqueda AJAX de pedidos
│   └── images/                  (placeholders opcionales)
├── woocommerce/
│   ├── single-product.php       Override pagina producto
│   ├── content-single-product.php
│   ├── single-product/
│   │   └── related.php          Slider productos relacionados
│   ├── checkout/
│   │   └── form-checkout.php    Checkout en 1 paso
│   └── loop/
│       └── price.php
├── page-templates/
│   ├── tracking.php             Template pagina seguimiento
│   └── checkout.php             Template pagina checkout custom
├── template-parts/
│   └── footer-rdcl.php          Footer con contacto + medios de pago
├── languages/                   (reservado para .mo/.po)
└── data/
    └── sample-products.json     12 productos de ejemplo
```

---

## Personalizacion rapida

- **Cambiar el monto minimo de envio gratis:** Edita en `functions.php`:
  ```php
  define( 'RDCL_ENVIO_GRATIS_MIN', 30000 );
  ```

- **Agregar colores al selector:** Edita `inc/product-options.php`, funcion `rdcl_get_colores_default()`.

- **Agregar comunas:** Edita `inc/comunas-chile.php`, funcion `rdcl_get_comunas_chile()`.

- **Modificar datos del footer:** Edita `template-parts/footer-rdcl.php`.

- **Modificar datos de prueba:** Edita `data/sample-products.json` y vuelve a correr `wp rdcl import-sample-data --force`.

---

## Soporte

Este child theme extiende Storefront. Cualquier cambio en Storefront (padre) sera preservado al actualizar, ya que las modificaciones viven en este child theme.

---

## Licencia

GNU General Public License v2 or later - http://www.gnu.org/licenses/gpl-2.0.html

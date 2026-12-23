# Migración Joomla VirtueMart → WooCommerce

Fuente: [yddgetef_disen2018.sql.gz](https://firdoc.app/joomla/db/yddgetef_disen2018.sql.gz) (prefijo `cw0xo_`).

**Imágenes de producto:** URLs absolutas bajo `https://origendb.online/images/` (misma estructura que Joomla: `stories/virtuemart/product/...`).

## Archivos para descargar

| Archivo | Uso |
|---------|-----|
| `woocommerce-products.csv` | Import en **WooCommerce → Productos → Importar** (128 productos) |
| `woocommerce-categories.csv` | Referencia / Excel (15 categorías, padre e hijo) |
| `woocommerce-staging-tables.sql` | **phpMyAdmin → Importar** en la BD de WordPress (tablas `disen_vm_export_*`) |

Enlaces directos (rama en GitHub): ver carpeta  
`legacy/exports/woocommerce/` en el repositorio `origenwebnu/disengraficas`.

## phpMyAdmin (SQL)

1. Abre la base de datos de tu WordPress/WooCommerce en phpMyAdmin.
2. Pestaña **Importar** → archivo **`woocommerce-staging-tables.sql`**.
3. Ejecutar. Quedan dos tablas de consulta:
   - `disen_vm_export_categories`
   - `disen_vm_export_products` (columna `images` ya con `https://origendb.online/images/...`)

No son tablas nativas de WooCommerce; sirven para revisar datos, hacer JOINs o alimentar un script/plugin. El alta en WooCommerce se hace con el **CSV de productos**.

## WooCommerce (CSV)

1. En el admin de WordPress: **WooCommerce → Productos → Importar**.
2. Subir **`woocommerce-products.csv`**.
3. Mapear columnas (Type, SKU, Name, Categories, Images, etc.).
4. Las categorías se crean al importar según la columna `Categories`.
5. Precio vacío = producto a cotizar en el sitio antiguo.

## Categorías y subcategorías

En este volcado todas las categorías de tienda tienen como padre **«CATALOGO DE PRODUCTOS»** (id 1). No hay más niveles de subcategoría anidados.

- `woocommerce-categories.csv`: columnas `parent_id`, `parent_name`, `category_path`.
- En productos, `Categories` usa el nombre sin la raíz del catálogo.

## Regenerar archivos

```bash
curl -L -o /tmp/yddgetef_disen2018.sql.gz \
  https://firdoc.app/joomla/db/yddgetef_disen2018.sql.gz

php artisan disen:export-woocommerce \
  --sql=/tmp/yddgetef_disen2018.sql.gz \
  --image-base=https://origendb.online/images
```
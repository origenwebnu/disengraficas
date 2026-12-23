# Export WooCommerce (VirtueMart / Joomla)

Generado desde el volcado `yddgetef_disen2018.sql.gz` (prefijo `cw0xo_`, VirtueMart).

## Archivos

| Archivo | Uso |
|---------|-----|
| `woocommerce-products.csv` | **Import principal** en WooCommerce → Productos → Importar |
| `woocommerce-categories.csv` | Referencia de categorías, padres y rutas (`category_path`) |

## Regenerar

```bash
curl -L -o /tmp/yddgetef_disen2018.sql.gz \
  https://firdoc.app/joomla/db/yddgetef_disen2018.sql.gz

LEGACY_SQL_PATH=/tmp/yddgetef_disen2018.sql.gz \
WOOCOMMERCE_IMAGE_BASE_URL=https://firdoc.app \
php artisan disen:export-woocommerce
```

## Import en WooCommerce

1. Subir antes las imágenes a tu WordPress (`wp-content/uploads/...`) **o** dejar las URLs actuales en la columna `Images` (apuntan a `https://firdoc.app/images/...`).
2. Productos → **Importar** → elegir `woocommerce-products.csv`.
3. Mapear columnas si WooCommerce lo pide (nombres estándar en inglés).
4. Productos con precio `0` en VirtueMart quedan con `Regular price` vacío (cotización).

## Categorías

En VirtueMart todas las categorías de tienda cuelgan de la raíz `CATALOGO DE PRODUCTOS` (id 1). En el CSV de productos la columna `Categories` omite esa raíz y usa nombres en español, p. ej. `Laboratorios`, `Pastelerías Panaderías`.

No hay subcategorías anidadas más profundas en este backup; `parent_id` en `woocommerce-categories.csv` refleja la jerarquía VM.

## SQL alternativo

Este repositorio no incluye SQL insert directo en tablas `wp_*` (prefijo y versión de WordPress varían). Si necesitas SQL nativo de WordPress, importa primero los CSV o usa un plugin de migración VM→WooCommerce.
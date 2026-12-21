# Análisis catálogo y pedidos (backup Joomla / VirtueMart)

Fuente: volcado `yddgetef_disen2018.sql.gz` + archivos `SITE-13MAR2026.zip`.

## Plataforma legada

| Elemento | Valor |
|----------|--------|
| CMS | Joomla **3.9** |
| Prefijo BD | `cw0xo_` |
| Tienda | **VirtueMart** (`com_virtuemart`) |
| Plantilla | `dg-plantilla` (Shape5 / Vertex) |
| Idioma catálogo | `virtuemart_*_es_es` |

## Inventario importado

| Entidad | Cantidad en BD | Notas |
|---------|----------------|--------|
| Categorías VM | **15** | Publicadas según campo `published` |
| Productos VM | **128** | Nombres/descripciones en español; parte con HTML legacy |
| Precios con valor | **41** | Resto cotización (precio 0 en tienda nueva) |
| Medias / imágenes | **779** / **231** enlaces producto–imagen | Copiadas a `web/public/catalog/images/...` cuando existen en disco |
| Pedidos VirtueMart | **0** | Tabla `virtuemart_orders` vacía en el volcado |
| Artículos Joomla (`content`) | **75** | Páginas editoriales; catálogo principal está en VirtueMart |

## Pedidos

- **Histórico:** no hay pedidos que migrar.
- **Sistema nuevo:** pedidos por formulario de cotización en ficha de producto → estados en admin (`PENDING`, `CONFIRMED`, `IN_PRODUCTION`, `SHIPPED`, `CANCELLED`).

## Marca / UX aplicada

- Logo: `web/public/brand/logo.png` (mismo asset `s5_logo.png` de la plantilla).
- Color principal: **#79b835** (escala `brand` en Tailwind).
- Tipografía: **Rubik** (Google Fonts).

## App nueva

Código en `web/`: Next.js 15, Prisma, SQLite en desarrollo. Importación: `npm run import:legacy`.
# disengraficas

Migración del catálogo y pedidos desde [disengraficas.com](https://www.disengraficas.com/) (Joomla + VirtueMart) hacia un sistema propio en **firdoc.app**.

## Aplicación nueva (`web/`)

- **Next.js** + **Prisma** + catálogo importado desde VirtueMart (128 productos, 15 categorías).
- UX: logo Disengraficas, color **#79b835**, fuente **Rubik**.
- Tienda: `/`, `/catalogo`, `/catalogo/[slug]`, solicitud de pedido/cotización.
- Admin: `/admin` (pedidos y listado de productos).

```bash
cd web
cp .env.example .env
npm install
npm run db:migrate
npm run import:legacy   # requiere legacy/joomla/database y files_extracted
npm run dev
```

Análisis del backup: [docs/ANALISIS_CATALOGO.md](docs/ANALISIS_CATALOGO.md).

## Backup Joomla

**[legacy/joomla/](legacy/joomla/README.md)** — respaldo en cPanel (`public_html/joomla/`).

# Despliegue en firdoc.app (cPanel)

## Requisitos

- **Node.js 20+** (cPanel → Setup Node.js App) apuntando a `web/`.
- Comando de inicio: `npm run build && npm start` (o build en CI y `npm start` en servidor).

## Variables de entorno

Copia `.env.example` → `.env` en el servidor:

| Variable | Producción |
|----------|------------|
| `DATABASE_URL` | MySQL de cPanel, ej. `mysql://user:pass@localhost:3306/firdoc_app` |
| `ADMIN_EMAIL` / `ADMIN_PASSWORD` | Credenciales admin |
| `LEGACY_SQL_PATH` | Ruta al `.sql.gz` en el servidor (opcional, solo para re-importar) |
| `LEGACY_FILES_ROOT` | Ruta a archivos Joomla (opcional, para imágenes en import) |

En producción con MySQL: cambia `provider` en `prisma/schema.prisma` a `mysql` y ejecuta `npx prisma migrate deploy`.

## Primera carga de catálogo

En el servidor (o en CI), con el backup disponible:

```bash
cd web
npm ci
npx prisma migrate deploy
npm run import:legacy
npm run build
npm start
```

Las imágenes quedan en `public/catalog/` (generadas por el import, no commitear).

## Repo Git en cPanel

El clone en `/home/.../repositories/disengraficas` debe hacer **pull** tras cada merge en `main`; el document root de **firdoc.app** debe apuntar a la app Node o a un proxy hacia el puerto de Next.
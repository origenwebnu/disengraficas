# Despliegue en el dominio principal (firdoc.app · cPanel)

Guía para publicar la tienda **Next.js** en la raíz del dominio (`https://firdoc.app/`), sustituyendo el Joomla temporal en `public_html/joomla/`.

## Resumen

| Paso | Qué haces |
|------|-----------|
| 1 | Actualizar código (Git Pull) |
| 2 | Crear base de datos **MySQL** en cPanel |
| 3 | Crear app **Node.js** ligada a **firdoc.app** |
| 4 | Variables de entorno + `.env` |
| 5 | Cambiar Prisma a **MySQL**, migrar, importar catálogo, `build` |
| 6 | Arrancar / reiniciar la app Node |

---

## 1. Actualizar el repositorio

**Git™ Version Control** → repo `disengraficas` → **Manage** → **Update from Remote** (Pull).

Ruta del clone (tu caso):

```text
/home/jnnbcmzj/repositories/disengraficas
```

La aplicación vive en la subcarpeta **`web/`**.

---

## 2. Base de datos MySQL (obligatorio en producción)

1. cPanel → **MySQL® Databases**.
2. Crea una base de datos, por ejemplo `jnnbcmzj_firdoc`.
3. Crea un usuario con contraseña y asígnalo a esa BD con **todos los privilegios**.
4. Anota: nombre BD, usuario, contraseña (host casi siempre `localhost`).

---

## 3. Aplicación Node.js en el dominio principal

1. cPanel → **Setup Node.js App** (o **Application Manager**).
2. **Create Application**:
   - **Node.js version:** 20.x (o la más reciente disponible).
   - **Application mode:** Production.
   - **Application root:**  
     `repositories/disengraficas/web`  
     (ruta completa: `/home/jnnbcmzj/repositories/disengraficas/web`)
   - **Application URL:** el dominio principal **firdoc.app** (raíz `/`, no subcarpeta).
   - **Application startup file:** `server.js` (incluido en el repo para cPanel).

3. Guarda. cPanel crea un entorno virtual y variables como `PORT`.

> **Nota:** Al asignar **firdoc.app** a esta app, el dominio deja de servir solo el contenido estático de `public_html` como página principal. El Joomla en `public_html/joomla/` puede quedarse como archivos de backup; la tienda nueva responde en la raíz del dominio vía Node.

---

## 4. Variables de entorno

En la misma pantalla de la app Node.js, añade variables (o crea `web/.env` en el servidor):

```env
DATABASE_URL="mysql://USUARIO_MYSQL:CONTRASEÑA@localhost:3306/NOMBRE_BD"
ADMIN_EMAIL="admin@firdoc.app"
ADMIN_PASSWORD="una-contraseña-fuerte"
LEGACY_SQL_PATH="/home/jnnbcmzj/public_html/joomla/db/yddgetef_disen2018.sql.gz"
LEGACY_FILES_ROOT="/home/jnnbcmzj/public_html/joomla"
NODE_ENV="production"
```

Sustituye usuario, contraseña y nombre de BD por los del paso 2.

---

## 5. Comandos en terminal (SSH o Terminal de cPanel)

Activa el entorno Node que muestra cPanel (copia el comando **Enter to the virtual environment**), luego:

```bash
cd ~/repositories/disengraficas/web
npm ci
```

### Prisma → MySQL (solo una vez en el servidor)

Edita `prisma/schema.prisma` y cambia el bloque `datasource db`:

```prisma
datasource db {
  provider = "mysql"
  url      = env("DATABASE_URL")
}
```

(O haz el mismo cambio en tu PC, commit y Pull de nuevo.)

Luego:

```bash
bash scripts/deploy-cpanel.sh
```

(o paso a paso: `npx prisma migrate deploy`, `npm run import:legacy`, `npm run build`)

- **`import:legacy`:** carga 128 productos, categorías e imágenes en `public/catalog/` usando el SQL y la carpeta Joomla que ya tienes en el servidor.
- **`build`:** genera la app de producción.

En la app Node.js de cPanel, **Restart** la aplicación. Si pide comando de inicio:

- **Run script:** `start` (usa `next start` del `package.json`).
- O script de arranque: `node_modules/next/dist/bin/next` con argumentos `start`.

---

## 6. Comprobar

| URL | Debe mostrar |
|-----|----------------|
| `https://firdoc.app/` | Inicio tienda (verde #79b835, logo) |
| `https://firdoc.app/catalogo` | Catálogo |
| `https://firdoc.app/admin` | Login administración |

Admin: correo y contraseña de `ADMIN_EMAIL` / `ADMIN_PASSWORD` (tras el import).

---

## Actualizaciones futuras

1. **Git Pull** en `repositories/disengraficas`.
2. Terminal en `web/`:

```bash
npm ci
npx prisma migrate deploy
npm run build
```

3. **Restart** la app Node.js en cPanel.

(Solo vuelve a ejecutar `npm run import:legacy` si quieres **re**sincronizar todo el catálogo desde Joomla.)

---

## Problemas frecuentes

| Síntoma | Qué revisar |
|---------|-------------|
| Sigue saliendo Joomla o listado de carpetas | El dominio no está asignado a la app Node o no se reinició la app. |
| Error de base de datos | `DATABASE_URL`, usuario MySQL y `provider = mysql` en Prisma. |
| Sin imágenes | Ejecutar `import:legacy` con `LEGACY_FILES_ROOT` apuntando a `public_html/joomla`. |
| 503 / app caída | Logs en Setup Node.js App; suele faltar `npm run build` o `PORT` incorrecto. |

## Repo Git vs backup Joomla

- **Git** en `repositories/disengraficas` = código de la tienda nueva.
- **`public_html/joomla/`** = backup legado; no hace falta borrarlo para desplegar, pero no debe ser el document root del dominio principal si Node ya está configurado.
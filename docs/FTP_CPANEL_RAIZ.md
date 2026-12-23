# FTP + cPanel: Laravel en `public_html` (firdoc.app)

## Alcance del producto

- **Catálogo** de productos importado desde Joomla/VirtueMart.
- **Solicitud de pedido** por producto (formulario). **Sin** carrito ni pasarela de pago.
- **Admin:** listar pedidos y cambiar estado; ver productos.

---

## Estructura en el servidor

```
/home/jnnbcmzj/
  public_html/              ← raíz web (firdoc.app)
    index.php               ← entrada Laravel
    .htaccess
    brand/logo.png
    catalog/                ← imágenes (generadas al importar)
    joomla/                 ← backup legado (puede quedarse)
  repositories/disengraficas/   ← código Laravel (NO público)
    app/
    bootstrap/
    config/
    vendor/                   ← composer install
    .env
    ...
```

`public_html/index.php` carga Laravel desde `../repositories/disengraficas`.

**Desactiva** la app **Node.js** en cPanel si la creaste antes (Setup Node.js → Stop/Destroy). Este proyecto es **PHP**.

---

## 1. Cuenta FTP en cPanel

**FTP Accounts** → **Añadir cuenta de FTP** (formulario en cPanel).

| Campo | Qué poner |
|--------|-----------|
| **Iniciar sesión** | `deploy` (quedará `deploy@firdoc.app`) |
| **Dominio** | `firdoc.app` |
| **Contraseña** | Una contraseña fuerte (guárdala) |
| **Directorio** | Borra `public_html/deploy` y deja solo **`/`** (home completo: `public_html` + `repositories`) |
| **Cuota** | Ilimitado |

Alternativa: usa la cuenta principal **`jnnbcmzj`** si ya la usas en otros proyectos.

Anota:

- **Host FTP:** suele ser `firdoc.app` o el hostname que muestra cPanel (a veces `ftp.tudominio.com`).
- **Usuario:** `deploy@firdoc.app` o `jnnbcmzj`.
- **Contraseña:** la que creaste.

---

## 2. Qué subir (primera vez)

En tu PC, en la carpeta del proyecto clonada:

```bash
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
```

Luego sube por FTP **dos destinos**:

| Origen local (repo) | Destino en servidor |
|---------------------|---------------------|
| Todo **excepto** la carpeta `public_html/` | `/home/jnnbcmzj/repositories/disengraficas/` |
| Contenido de `public_html/*` | `/home/jnnbcmzj/public_html/` |

**No subas:** `web/` (Next antiguo), `.git/`, `node_modules/`, `legacy/joomla/files_extracted/`.

Incluye **`vendor/`** si no puedes correr `composer` en el servidor.

---

## 3. Archivo `.env` en el servidor

`/home/jnnbcmzj/repositories/disengraficas/.env`

```env
APP_KEY=base64:...   # de php artisan key:generate
APP_URL=https://firdoc.app
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...
ADMIN_EMAIL=...
ADMIN_PASSWORD=...
LEGACY_SQL_PATH=/home/jnnbcmzj/public_html/joomla/db/yddgetef_disen2018.sql.gz
LEGACY_FILES_ROOT=/home/jnnbcmzj/public_html/joomla
PRODUCT_IMAGES_BASE_URL=https://origendb.online/images
# Opcional si auto-detección falla:
# PUBLIC_PATH=/home/jnnbcmzj/public_html
```

Las fotos del catálogo pueden vivir en CDN externo (`PRODUCT_IMAGES_BASE_URL`, ej. `https://origendb.online/images`) o copiarse a `public_html/catalog/` al importar (no van en Git).
`LEGACY_FILES_ROOT` debe ser la carpeta Joomla que **contiene** `images/` (ej. `.../public_html/joomla`).

Si el catálogo carga sin imágenes:

```bash
php artisan disen:sync-catalog-images
```

(o el mismo comando vía Cron). Revisa `import.log`: debe mostrar el `Destino imágenes` en `.../public_html` y contadores de copiadas.

Si las imágenes están en otro host (ej. `https://origendb.online/images/`):

```bash
# En .env: PRODUCT_IMAGES_BASE_URL=https://origendb.online/images
php artisan disen:rewrite-product-image-urls
```

Eso actualiza la columna `url` en `product_images` a URL absolutas bajo esa base.

---

## 4. Base de datos (una vez)

En cPanel **MySQL** (ya creada) → importar tablas:

Opción A — con **SSH/Terminal** cuando exista:

```bash
cd ~/repositories/disengraficas
php artisan migrate --force
php artisan disen:import-legacy
php artisan disen:import-pages
php artisan disen:import-news
```

Las **páginas institucionales** (`/cajas-plegadizas`, `/acerca-de-nosotros`, etc.) se editan en **Admin → Páginas** (`https://firdoc.app/admin/paginas`) tras el primer `disen:import-pages`. Las **notas ecológicas** (`/notas-ecologicas`) se importan con `disen:import-news` y se editan en **Admin → Notas** (`/admin/noticias`). **WhatsApp, teléfono y redes** en **Admin → Configuración** (`/admin/configuracion`). Los **productos destacados en inicio** se marcan al editar cada producto en el admin.

**Acceso al panel:** `https://firdoc.app/admin` con el correo y contraseña de `ADMIN_EMAIL` y `ADMIN_PASSWORD` en `.env` (el import de catálogo crea o actualiza ese usuario).

Opción B — sin terminal: importar en **phpMyAdmin** el SQL de `database/migrations/...` (estructura) y luego pedir shell para `disen:import-legacy`, o ejecutar import desde soporte.

---

## 5. PHP en cPanel

**Select PHP Version** / **MultiPHP** → **PHP 8.2+** para `public_html`.

---

## 6. Actualizar tras cambios en GitHub (flujo habitual)

1. En tu PC: `git pull` → `composer install` si cambió `composer.lock`.
2. FTP sincroniza de nuevo:
   - Laravel → `repositories/disengraficas/`
   - `public_html/*` → `public_html/`
3. Si hay migraciones nuevas: `php artisan migrate --force` (SSH).

Opcional: fusionar PR con **GitHub Actions FTP** (secretos `FTP_*`) para automatizar.

---

## 7. Secretos GitHub (deploy automático)

En el repo: **Settings** → **Secrets and variables** → **Actions** → **New repository secret**.

| Secret | Valor de ejemplo |
|--------|------------------|
| `FTP_HOST` | `firdoc.app` |
| `FTP_USERNAME` | `deploy@firdoc.app` |
| `FTP_PASSWORD` | (contraseña FTP) |
| `FTP_REMOTE_CORE` | `/repositories/disengraficas/` (opcional) |
| `FTP_REMOTE_PUBLIC` | `/public_html/` (opcional) |

Si falta `FTP_HOST`, el workflow falla con *"Input required and not supplied: server"*.

Después de guardar los tres secretos obligatorios: **Actions** → **Deploy Laravel to cPanel FTP** → **Run workflow** (re-ejecutar el último merge o lanzar manual).

---

## Comprobar

- https://firdoc.app/
- https://firdoc.app/catalogo
- https://firdoc.app/admin
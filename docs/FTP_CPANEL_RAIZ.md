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

**FTP Accounts** → **Create FTP Account** (o usa la cuenta principal `jnnbcmzj`).

| Campo | Recomendación |
|--------|----------------|
| Usuario | ej. `ftp@firdoc.app` o `jnnbcmzj` |
| Directorio | `/` (acceso al home) o sin restringir para poder subir a `public_html` y `repositories/` |

Anota **host**, **usuario** y **contraseña**.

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
```

---

## 4. Base de datos (una vez)

En cPanel **MySQL** (ya creada) → importar tablas:

Opción A — con **SSH/Terminal** cuando exista:

```bash
cd ~/repositories/disengraficas
php artisan migrate --force
php artisan disen:import-legacy
```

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

| Secret | Uso |
|--------|-----|
| `FTP_HOST` | Servidor FTP |
| `FTP_USERNAME` | Usuario |
| `FTP_PASSWORD` | Contraseña |
| `FTP_REMOTE_CORE` | `/repositories/disengraficas/` |
| `FTP_REMOTE_PUBLIC` | `/public_html/` |

---

## Comprobar

- https://firdoc.app/
- https://firdoc.app/catalogo
- https://firdoc.app/admin
# Backup en cPanel (firdoc.app)

Registro de rutas en el servidor (sin credenciales). Actualizado según lo subido por el equipo.

## Archivos Joomla

| Campo | Valor |
|-------|--------|
| Ruta absoluta | `/home/jnnbcmzj/public_html/joomla/` |
| Contenido | Instalación Joomla completa (`configuration.php`, `administrator/`, `images/`, `vmfiles/`, etc.) |

Indicios: carpeta `vmfiles/` → probable **VirtueMart** (catálogo/pedidos).

## Base de datos

| Campo | Valor |
|-------|--------|
| Archivo | `yddgetef_disen2018.sql.gz` |
| Ruta absoluta (actual) | `/home/jnnbcmzj/public_html/joomla/db/yddgetef_disen2018.sql.gz` |
| URL si el sitio es público | `https://firdoc.app/joomla/db/yddgetef_disen2018.sql.gz` — bloquear o sacar de `public_html` |

## Repositorio Git (código del proyecto)

| Campo | Valor |
|-------|--------|
| Clone cPanel | `/home/jnnbcmzj/repositories/disengraficas` |
| Remoto | `https://github.com/origenwebnu/disengraficas.git` |

El backup **no** forma parte de ese clone; vive en `public_html/joomla/` y el volcado SQL aparte.

## Seguridad recomendada

1. Ideal: mover `joomla/db/yddgetef_disen2018.sql.gz` a `/home/jnnbcmzj/backups/joomla-import/` (fuera de `public_html`).
2. Mientras esté en `public_html/joomla/db/`, crea `public_html/joomla/db/.htaccess` con:
   ```apache
   Require all denied
   ```
   (o prueba en incógnito la URL del `.sql.gz`; si descarga, bloquea o mueve).
3. `configuration.php` en `public_html/joomla/` contiene credenciales de BD; es normal en Joomla, pero limita quién puede ver el sitio si el dominio apunta ahí.

## Archivo comprimido del sitio

| Campo | Valor |
|-------|--------|
| Ruta servidor | `/home/jnnbcmzj/public_html/joomla/SITE-13MAR2026.zip` |
| URL temporal | `https://firdoc.app/joomla/SITE-13MAR2026.zip` (~219 MB) |

## Acceso para análisis (agente)

- SQL y ZIP descargados al entorno de trabajo del agente (no en Git).
- Joomla **3.9**, prefijo `cw0xo_`, **VirtueMart** (`com_virtuemart`).
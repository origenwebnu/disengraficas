# Respaldo Joomla (disengraficas.com)

Carpeta para subir el sitio actual en **Joomla** antes de construir el sistema nuevo en **firdoc.app**.

## Qué subir y dónde

| Qué | Carpeta | Formato recomendado |
|-----|---------|---------------------|
| Base de datos | `database/` | Un volcado `.sql` o `.sql.gz` (export desde phpMyAdmin o similar) |
| Archivos del sitio | `files/` | Copia completa de la raíz Joomla (`administrator/`, `components/`, `images/`, `media/`, `templates/`, `configuration.php`, etc.) |

### Base de datos

1. En el hosting actual de disengraficas.com, exporta la BD de Joomla (**Export** → formato **SQL**, o comprimido si es muy grande).
2. Nómbrala por ejemplo: `disengraficas-YYYY-MM-DD.sql` o `.sql.gz`.
3. Súbela a `legacy/joomla/database/`.

No edites el SQL a mano salvo que sepas lo que haces. Si incluye datos de clientes o pedidos, evita hacer pública esta carpeta fuera del repo privado.

### Archivos

1. Descarga por FTP/SFTP o administrador de archivos **toda** la instalación Joomla (no solo `images/`).
2. Colócala en `legacy/joomla/files/` de forma que exista algo como:
   - `legacy/joomla/files/configuration.php`
   - `legacy/joomla/files/administrator/`
   - `legacy/joomla/files/images/`

Si el zip es enorme, puedes subir en partes o usar el mismo método que uses para el repo (Git LFS, artefacto aparte); avisa en el chat si el push falla por tamaño.

## Datos útiles (opcional)

Crea un archivo `legacy/joomla/META.txt` (sin contraseñas) con:

- Versión de Joomla (ej. 3.x / 4.x / 5.x)
- Versión de PHP del hosting actual
- Prefijo de tablas (ej. `jos_`, `ad6ua_`)
- Extensiones importantes (VirtueMart, HikaShop, formularios de pedido, etc.)

## ¿Base de datos en cPanel ahora?

| Momento | ¿Crear MySQL en cPanel? |
|---------|-------------------------|
| **Ahora** — solo subir backup al repo | **No hace falta.** Basta el archivo `.sql` en `database/`. |
| **Después** — montar el sistema **nuevo** en firdoc.app | **Sí.** Una BD vacía en cPanel (o la que use el stack del proyecto nuevo) para la app propia; la importación se hará con scripts desde el volcado Joomla, no restaurando Joomla entero en producción. |
| **Solo si quisieras clonar Joomla vivo** en firdoc.app (no recomendado como objetivo final) | Sí: BD + subdominio + copiar `files/` y ajustar `configuration.php`. |

Para el plan acordado (catálogo y pedidos con sistema propio + diseño nuevo), el paso inmediato es **backup en este repo**, no instalar Joomla en firdoc.app.

## Seguridad

- **No** subas contraseñas en texto claro al README ni en commits.
- `configuration.php` contiene credenciales: repo **privado** recomendado; en el futuro el proyecto nuevo usará variables de entorno en el servidor.

## Siguiente paso (cuando esté subido)

Avisar en el chat cuando `database/` y `files/` estén listos. Entonces se revisará versión Joomla, extensiones de catálogo/pedidos y se definirá el mapa de migración hacia **firdoc.app**.
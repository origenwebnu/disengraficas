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

Si el zip es enorme, **no uses Git** para el backup completo (ver más abajo).

## Archivos muy grandes (>100 MB) — usar cPanel (recomendado)

GitHub rechaza archivos **mayores de ~100 MB** y un Joomla completo suele pesar mucho más. **Es normal** que no puedas subirlo al repo.

**No hace falta meter el backup en Git.** Lo que importa es que el backup exista en un sitio al que podamos acceder para la migración.

### Paso 1 — Subir en cPanel (firdoc.app)

1. En el administrador de archivos, crea una carpeta **fuera** de `public_html` (no pública), por ejemplo:
   - `backups/joomla-import/`
2. Sube ahí:
   - `database/disgra.sql` o `.sql.gz`
   - `files/joomla-site.tar.gz` **o** la carpeta del sitio ya descomprimida
3. (Opcional) Si el SQL también pesa >100 MB, déjalo solo en cPanel; no lo subas a GitHub.

### Paso 2 — Sincronizar hacia el agente (no es automático)

Desde aquí **no puedo entrar a tu cPanel solo** porque el dominio existe. Necesito **una** de estas opciones:

| Opción | Qué haces tú | Qué hago yo |
|--------|----------------|-------------|
| **A. SFTP/SSH** (recomendada) | Subes el backup + creas usuario/credencial de solo lectura; me pasas host, usuario, ruta (por chat o secretos del entorno; **nunca** la clave en un commit) | Descargo al entorno de trabajo en `legacy/joomla/` y analizo (sin commitear gigabytes) |
| **B. Enlace HTTPS** | Zip en una URL temporal (o carpeta protegida con usuario/contraseña que me indiques fuera del repo) | `wget`/`curl` al VM y trabajo local |
| **C. SQL pequeño en Git** | Solo si el `.sql.gz` es **<95 MB** | Lo subes a `legacy/joomla/database/` |
| **D. Partes** | Varios zip `partaa`, `partab`… cada uno <95 MB (incómodo; solo si no hay SFTP) | Los reunimos en el servidor de build |

Plantilla de rutas (sin contraseñas): copia `SOURCE.location.example` → `SOURCE.location` (ignorado por Git) o escríbeme host + ruta.

### ¿El backup tiene que “estar en el repo”?

**No.** Para construir el sistema nuevo en **firdoc.app** suele bastar:

- Backup en cPanel (o en el hosting actual), y  
- Acceso de lectura una vez para mapear catálogo/pedidos, **o** trabajar directamente en el servidor cuando despleguemos.

El repo guardará código del sistema nuevo y, como mucho, muestras pequeños del SQL o exportes CSV, no el Joomla entero.

## Datos útiles (opcional)

Crea un archivo `legacy/joomla/META.txt` (sin contraseñas) con:

- Versión de Joomla (ej. 3.x / 4.x / 5.x)
- Versión de PHP del hosting actual
- Prefijo de tablas (ej. `jos_`, `ad6ua_`)
- Extensiones importantes (VirtueMart, HikaShop, formularios de pedido, etc.)

## ¿Base de datos en cPanel ahora?

| Momento | ¿Crear MySQL en cPanel? |
|---------|-------------------------|
| **Ahora** — solo guardar backup (cPanel o repo si es pequeño) | **No hace falta** MySQL vacía solo por el backup. El `.sql` puede vivir en cPanel. |
| **Después** — montar el sistema **nuevo** en firdoc.app | **Sí.** Una BD vacía en cPanel (o la que use el stack del proyecto nuevo) para la app propia; la importación se hará con scripts desde el volcado Joomla, no restaurando Joomla entero en producción. |
| **Solo si quisieras clonar Joomla vivo** en firdoc.app (no recomendado como objetivo final) | Sí: BD + subdominio + copiar `files/` y ajustar `configuration.php`. |

Para el plan acordado (catálogo y pedidos con sistema propio + diseño nuevo), el paso inmediato es **tener el backup accesible** (cPanel en firdoc.app está bien), no instalar Joomla en producción.

## Seguridad

- **No** subas contraseñas en texto claro al README ni en commits.
- `configuration.php` contiene credenciales: repo **privado** recomendado; en el futuro el proyecto nuevo usará variables de entorno en el servidor.

## Siguiente paso (cuando esté subido)

Avisar en el chat cuando esté en cPanel (o en el repo) y cómo prefieres darme acceso (**SFTP** o **enlace**). Entonces se revisará versión Joomla, extensiones de catálogo/pedidos y el mapa de migración hacia **firdoc.app**.
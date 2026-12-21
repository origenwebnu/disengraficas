# Cómo el agente accede al backup (no es el mismo “sync” que Git en cPanel)

## Dos flujos distintos

| Flujo | Dirección | Para qué sirve |
|-------|-----------|----------------|
| **Git en cPanel** (`repositories/disengraficas`) | GitHub → servidor | Desplegar **código nuevo** del repo |
| **Ingesta del backup Joomla** | Servidor → entorno del agente | **Analizar** SQL + archivos (no va a GitHub) |

Hacer **Pull** en cPanel del repo **no** sube `public_html/joomla/` a GitHub ni avisa al agente. Son carpetas separadas.

## Opciones para que el agente analice todo

### Opción 1 — URLs públicas temporales (la más simple ahora)

Si `firdoc.app` sirve archivos bajo `/joomla/`:

1. **Base de datos** (ya confirmada):
   - `https://firdoc.app/joomla/db/yddgetef_disen2018.sql.gz`
2. **Archivos**: comprimir en cPanel la carpeta `public_html/joomla` (sin `cache/` y `tmp/` si quieres reducir peso) → por ejemplo `joomla-full.tar.gz` en `/joomla/db/`.
3. Escribir en el chat la URL del `.tar.gz` y el agente lo descarga al workspace (`legacy/joomla/`), **sin commitear** (está en `.gitignore` cuando aplique).

### Opción 2 — SFTP / SSH (recomendada si el sitio deja de ser público)

1. cPanel → **SSH Access** → activar SSH y clave o contraseña.
2. Datos para el agente (por chat seguro o secretos del entorno, no en commits):
   - Host: `firdoc.app`
   - Puerto: `22`
   - Usuario: (usuario cPanel, ej. `jnnbcmzj`)
   - Ruta remota: `/home/jnnbcmzj/public_html/joomla`
3. El agente usa `rsync` o `sftp` hacia `legacy/joomla/files/` en el VM.

Ejemplo (lo ejecuta el agente, no en cPanel):

```bash
rsync -avz --progress \
  -e ssh \
  USUARIO@firdoc.app:/home/jnnbcmzj/public_html/joomla/ \
  ./legacy/joomla/files/
```

### Opción 3 — Solo SQL por URL + muestra de archivos

Si el `.tar.gz` pesa mucho: SQL por URL + SFTP solo de `configuration.php`, `administrator/`, `components/com_virtuemart` e `images/`.

## Qué no hacer

- No meter el backup en GitHub (tamaño y datos sensibles).
- No esperar que clonar el repo en cPanel incluya el Joomla de `public_html`.

## Rutas actuales en el servidor

Ver `INGEST_CPANEL.md`.
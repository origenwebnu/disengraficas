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
| Ubicación reportada | raíz del sitio en cPanel (confirmar en File Manager: ¿`public_html/` o `/home/jnnbcmzj/`?) |

## Repositorio Git (código del proyecto)

| Campo | Valor |
|-------|--------|
| Clone cPanel | `/home/jnnbcmzj/repositories/disengraficas` |
| Remoto | `https://github.com/origenwebnu/disengraficas.git` |

El backup **no** forma parte de ese clone; vive en `public_html/joomla/` y el volcado SQL aparte.

## Seguridad recomendada

1. **Mover** `yddgetef_disen2018.sql.gz` fuera de `public_html`, por ejemplo:
   `/home/jnnbcmzj/backups/joomla-import/yddgetef_disen2018.sql.gz`
2. No dejar volcados SQL descargables por URL.
3. `configuration.php` en `public_html/joomla/` contiene credenciales de BD; es normal en Joomla, pero limita quién puede ver el sitio si el dominio apunta ahí.

## Acceso para análisis (agente)

Pendiente: SFTP/SSH de solo lectura (host, usuario, ruta) o confirmación de rutas finales del `.sql.gz` tras moverlo.
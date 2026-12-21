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
| Ruta absoluta (actual) | `/home/jnnbcmzj/public_html/joomla/yddgetef_disen2018.sql.gz` |
| URL si el sitio es público | `https://firdoc.app/joomla/yddgetef_disen2018.sql.gz` — **no dejar accesible** |

## Repositorio Git (código del proyecto)

| Campo | Valor |
|-------|--------|
| Clone cPanel | `/home/jnnbcmzj/repositories/disengraficas` |
| Remoto | `https://github.com/origenwebnu/disengraficas.git` |

El backup **no** forma parte de ese clone; vive en `public_html/joomla/` y el volcado SQL aparte.

## Seguridad recomendada

1. **Mover ya** `public_html/joomla/yddgetef_disen2018.sql.gz` fuera de `public_html`, por ejemplo:
   `/home/jnnbcmzj/backups/joomla-import/yddgetef_disen2018.sql.gz`
2. Mientras siga dentro de `joomla/`, prueba en el navegador (modo incógnito) si la URL del `.sql.gz` descarga; si sí, es urgente moverlo o bloquearlo con `.htaccess` (`<Files "*.sql.gz"> Require all denied </Files>`).
3. `configuration.php` en `public_html/joomla/` contiene credenciales de BD; es normal en Joomla, pero limita quién puede ver el sitio si el dominio apunta ahí.

## Acceso para análisis (agente)

Pendiente: SFTP/SSH de solo lectura (host, usuario, ruta) o confirmación de rutas finales del `.sql.gz` tras moverlo.
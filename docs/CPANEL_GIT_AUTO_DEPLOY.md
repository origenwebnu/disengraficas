# Arreglar Git en cPanel y desplegar al fusionar en GitHub

## Qué esperar (realista)

| Acción | ¿Actualiza el servidor solo? |
|--------|------------------------------|
| Fusionar PR en **GitHub** | **No** automáticamente. GitHub y cPanel son copias distintas. |
| **Pull** en cPanel | Descarga el último `main` de GitHub al servidor. |
| **Deploy HEAD Commit** | Ejecuta tareas de `.cpanel.yml` (build, etc.). |

Flujo habitual tras arreglar Git:

1. Fusionas en GitHub → 2. cPanel → **Pull or Deploy** → **Update from Remote** → 3. **Deploy HEAD Commit** → 4. **RESTART** app Node.

Con **Push deployment** (shell habilitado) puedes hacer que un `git push` al servidor dispare el deploy sin entrar al panel.

---

## Paso 0 — Habilitar Shell (obligatorio)

En tu captura aparece:

> *Your system administrator must enable shell access*

Sin shell:

- No hay Terminal.
- Fallan muchos `git fetch` desde el panel.
- **No se ejecutan** las tareas de `.cpanel.yml`.

**Qué hacer:** ticket al hosting (o revendedor):

> "Necesito **SSH / Shell Access** habilitado para mi usuario `jnnbcmzj` y salida HTTPS a `github.com` para Git Version Control."

---

## Paso 1 — Arreglar “could not contact the remote repository”

Causas habituales:

- Firewall del servidor bloquea GitHub.
- Shell deshabilitado.
- Cambios locales sin commitear (bloquea deploy).

Cuando tengas shell:

```bash
cd /home/jnnbcmzj/repositories/disengraficas
git status
git stash -a
git remote -v
git ls-remote https://github.com/origenwebnu/disengraficas.git HEAD
git pull origin main
```

Si `git ls-remote` falla → problema de red del hosting (ticket).

Repo **público** → no hace falta token. Si en el futuro fuera privado, usa **Deploy key** SSH en GitHub.

---

## Paso 2 — Archivo `.cpanel.yml` (en la raíz del repo)

Ya está en el repositorio. Tras **Pull**, cPanel debería dejar de decir que falta `.cpanel.yml`.

Ajusta si tu ruta de Node difiere (pantalla azul de Setup Node.js App):

- `WEBROOT`
- `PATH` → carpeta `.../nodevenv/.../bin`

La primera vez en el servidor aún necesitas:

- `provider = mysql` en `web/prisma/schema.prisma`
- Variables de entorno en la app Node
- **Una vez:** `npm run import:legacy` (catálogo; no va en cada deploy)

---

## Paso 3 — Deploy desde el panel

**Git Version Control** → **disengraficas** → **Pull or Deploy**:

1. **Update from Remote** (trae commits nuevos de GitHub).
2. **Deploy HEAD Commit** (ejecuta `.cpanel.yml`: `npm ci`, migrate, build).

Requisitos (mensaje amarillo del panel):

- `.cpanel.yml` en el repo ✅
- **Árbol de trabajo limpio** (sin archivos editados a mano en el servidor; si los hay, `git stash` o `git reset --hard origin/main`).

3. **Setup Node.js App** → **RESTART**.

---

## ¿Automático al fusionar en GitHub?

cPanel **no recibe webhooks de GitHub** por defecto. Opciones:

| Opción | Esfuerzo | Automático |
|--------|----------|------------|
| Pull + Deploy manual (2 clics) tras cada merge | Bajo | Semi |
| **GitHub Actions** + FTP/SSH al merge en `main` | Medio | Sí |
| **Push deployment**: añadir el remoto de cPanel y hacer push al servidor | Medio | Sí (con push) |
| Pasar a **PHP** + `.cpanel.yml` solo `composer install` | Medio | Más simple en hosting |

Cuando shell esté activo, en **Manage** del repo puede mostrarse una **URL de clone/push** para configurar push deployment (documentación cPanel: *Guide to Git — Deployment*).

---

## PHP como alternativa

Si Node sigue siendo pesado en tu plan, una app **PHP (Laravel)** en el mismo repo puede desplegarse con:

```yaml
deployment:
  tasks:
    - cd /home/jnnbcmzj/repositories/disengraficas/app-php
    - /opt/cpanel/composer/bin/composer install --no-dev --no-interaction
    - php artisan migrate --force
```

Sin `npm run build` en cada cambio. Git Pull + Deploy suele bastar.

---

## Checklist rápido

- [ ] Hosting habilita **Shell Access**
- [ ] `git pull origin main` funciona en el servidor
- [ ] `.cpanel.yml` en `main` (fusionado)
- [ ] Sin cambios locales sin commit en el clone de cPanel
- [ ] App Node con env vars y `server.js`
- [ ] Tras deploy: **RESTART** Node
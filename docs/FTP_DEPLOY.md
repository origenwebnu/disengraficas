# Desplegar por FTP (como tus otros proyectos)

## Por qué no es igual que un PHP estático

| Tipo de sitio | FTP |
|---------------|-----|
| PHP / HTML | Subes archivos y listo |
| **Next.js** | Hay que **compilar** (`npm run build`) antes |

No hace falta bajar ZIP a mano: **GitHub compila** y **sube por FTP** al hacer merge en `main`.

---

## Configuración (una vez)

### 1. Cuenta FTP en cPanel

**FTP Accounts** → crea una cuenta (o usa la principal).

Anota:

- Servidor (ej. `firdoc.app` o el host FTP del panel)
- Usuario y contraseña
- Ruta remota donde debe quedar la app:  
  `/repositories/disengraficas/web/`  
  (o la ruta absoluta que use tu cliente FTP)

### 2. Secretos en GitHub

Repo `disengraficas` → **Settings** → **Secrets and variables** → **Actions** → **New repository secret**:

| Secret | Valor |
|--------|--------|
| `FTP_HOST` | host FTP |
| `FTP_USERNAME` | usuario FTP |
| `FTP_PASSWORD` | contraseña FTP |
| `FTP_REMOTE_DIR` | (opcional) `/repositories/disengraficas/web/` |

### 3. App Node.js en cPanel (sin cambiar)

- Application root: `repositories/disengraficas/web`
- Startup: `server.js`
- Variables: `DATABASE_URL`, `ADMIN_*`, `LEGACY_*`, `NODE_ENV=production`

### 4. Base de datos (una vez)

- Crea tablas: en phpMyAdmin importa el SQL de  
  `web/prisma/migrations/.../migration.sql`  
  **o** cuando tengas shell: `npx prisma migrate deploy`
- Catálogo (una vez): con shell `npm run import:legacy`, o ya hecho antes

---

## Flujo cada vez que cambias código

1. Fusionas PR en **GitHub** (`main`).
2. Acción **Deploy to cPanel via FTP** compila y sube archivos.
3. En cPanel → **Setup Node.js App** → **RESTART** (recomendado tras cada deploy).

No usas Git Pull en cPanel para la app si FTP es tu canal principal (el repo Git en cPanel es opcional).

---

## Sin Git ni Terminal en el servidor

- **FTP automático** sustituye “subir el proyecto”.
- **RESTART** en Node.js sigue haciéndose en cPanel (un clic).
- Migraciones nuevas de BD: phpMyAdmin o shell cuando el hosting lo permita.

---

## Volver a PHP puro

Si quisieras el mismo FTP **sin build ni Node**, habría que rehacer la tienda en **PHP/Laravel**; entonces el workflow FTP podría subir solo PHP. El workflow actual está pensado para la app **Next** en `web/`.
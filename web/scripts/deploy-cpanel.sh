#!/usr/bin/env bash
# Ejecutar EN EL SERVIDOR (cPanel Terminal), con el entorno Node activado:
#   cd ~/repositories/disengraficas/web && bash scripts/deploy-cpanel.sh
set -euo pipefail

cd "$(dirname "$0")/.."
echo "==> Directorio: $(pwd)"

if ! grep -q 'provider = "mysql"' prisma/schema.prisma 2>/dev/null; then
  echo "ERROR: En prisma/schema.prisma cambia provider a mysql antes de continuar."
  echo "       datasource db { provider = \"mysql\" ... }"
  exit 1
fi

if [[ -z "${DATABASE_URL:-}" ]]; then
  echo "WARN: DATABASE_URL no está en el shell; cPanel debe inyectarla al arrancar la app."
  echo "      Para migrate/import, exporta DATABASE_URL o define .env en esta carpeta."
  if [[ -f .env ]]; then
    set -a
    # shellcheck disable=SC1091
    source .env
    set +a
  fi
fi

echo "==> npm ci"
npm ci

echo "==> prisma migrate deploy"
npx prisma migrate deploy

echo "==> import legacy (catálogo + imágenes)"
npm run import:legacy

echo "==> build producción"
npm run build

echo ""
echo "Listo. En cPanel → Setup Node.js App → RESTART la app FIRDOC.APP"
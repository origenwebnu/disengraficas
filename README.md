# Disengraficas (Laravel)

Catálogo y **solicitud de pedidos** (sin tienda ni pagos en línea) para **firdoc.app**.

- **PHP 8.2+ / Laravel 12**
- Web pública: carpeta **`public_html/`** → se despliega en la raíz de cPanel (`~/public_html/`)
- Código Laravel: resto del repo → `~/repositories/disengraficas/`
- UX: logo Disengraficas, **#79b835**, fuente **Rubik**
- Import VirtueMart: `php artisan disen:import-legacy`

## Documentación

- [FTP y raíz public_html](docs/FTP_CPANEL_RAIZ.md)
- [Git / deploy cPanel](docs/CPANEL_GIT_AUTO_DEPLOY.md)
- Backup Joomla: [legacy/joomla/](legacy/joomla/README.md)
- Prototipo Next (archivado): [web/](web/) — ya no se usa en producción

## Desarrollo local

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan disen:import-legacy
php -S localhost:8000 -t public_html
```
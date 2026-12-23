<?php

namespace App\Console\Commands;

use App\Services\WooCommerceLegacyExporter;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ExportWooCommerceCommand extends Command
{
    protected $signature = 'disen:export-woocommerce
        {--sql= : Ruta al .sql o .sql.gz (por defecto LEGACY_SQL_PATH)}
        {--out= : Carpeta de salida (por defecto legacy/exports/woocommerce)}
        {--image-base= : URL base para imágenes (por defecto WOOCOMMERCE_IMAGE_BASE_URL o https://origendb.online/images)}';

    protected $description = 'Exporta categorías y productos VirtueMart a CSV compatible con WooCommerce';

    public function handle(): int
    {
        $path = $this->option('sql') ?: env('LEGACY_SQL_PATH');
        if (! $path || ! is_readable($path)) {
            $this->error('Indica un volcado legible con --sql= o LEGACY_SQL_PATH');

            return 1;
        }

        $sql = str_ends_with($path, '.gz')
            ? gzdecode(file_get_contents($path))
            : file_get_contents($path);
        if (! $sql) {
            $this->error('No se pudo leer el SQL');

            return 1;
        }

        $imageBase = $this->option('image-base')
            ?: env('WOOCOMMERCE_IMAGE_BASE_URL', env('PRODUCT_IMAGES_BASE_URL', 'https://origendb.online/images'));

        $outDir = $this->option('out') ?: base_path('legacy/exports/woocommerce');
        File::ensureDirectoryExists($outDir);

        $exporter = new WooCommerceLegacyExporter($sql, $imageBase);
        $data = $exporter->export();

        $catFile = $outDir.'/woocommerce-categories.csv';
        $prodFile = $outDir.'/woocommerce-products.csv';

        $this->writeCsv($catFile, [
            'virtuemart_category_id',
            'name',
            'slug',
            'parent_id',
            'parent_name',
            'category_path',
            'description',
            'published',
            'menu_order',
        ], $data['categories']);

        $this->writeCsv($prodFile, array_keys($data['products'][0] ?? []), $data['products']);

        $sqlFile = $outDir.'/woocommerce-staging-tables.sql';
        file_put_contents($sqlFile, $this->buildStagingSql($data));

        $this->info("Categorías: {$catFile} (".count($data['categories']).' filas)');
        $this->info("Productos: {$prodFile} (".count($data['products']).' filas)');
        $this->info("SQL staging: {$sqlFile}");
        $this->line('Importa productos en WooCommerce → Productos → Importar (CSV).');
        $this->line('Columna Categories usa jerarquía con " > " (sin la raíz "CATALOGO DE PRODUCTOS").');

        return 0;
    }

    /**
     * @param  list<string>  $headers
     * @param  list<array<string, string|int>>  $rows
     */
    private function writeCsv(string $path, array $headers, array $rows): void
    {
        $fh = fopen($path, 'w');
        if ($fh === false) {
            throw new \RuntimeException("No se pudo escribir {$path}");
        }
        fwrite($fh, "\xEF\xBB\xBF");
        fputcsv($fh, $headers);
        foreach ($rows as $row) {
            $line = [];
            foreach ($headers as $key) {
                $line[] = $row[$key] ?? '';
            }
            fputcsv($fh, $line);
        }
        fclose($fh);
    }

    /** @param array{categories: list<array<string, string|int>>, products: list<array<string, string>>} $data */
    private function buildStagingSql(array $data): string
    {
        $lines = [
            '-- VirtueMart → tablas staging (MySQL). No son tablas WordPress; útiles para ETL o consultas.',
            'SET NAMES utf8mb4;',
            'DROP TABLE IF EXISTS disen_vm_export_categories;',
            'CREATE TABLE disen_vm_export_categories (',
            '  virtuemart_category_id INT UNSIGNED NOT NULL PRIMARY KEY,',
            '  name VARCHAR(255) NOT NULL,',
            '  slug VARCHAR(255) NOT NULL,',
            '  parent_id INT UNSIGNED NOT NULL DEFAULT 0,',
            '  parent_name VARCHAR(255) NULL,',
            '  category_path VARCHAR(512) NOT NULL,',
            '  description LONGTEXT NULL,',
            '  published TINYINT(1) NOT NULL DEFAULT 1,',
            '  menu_order INT NOT NULL DEFAULT 0',
            ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;',
            '',
            'DROP TABLE IF EXISTS disen_vm_export_products;',
            'CREATE TABLE disen_vm_export_products (',
            '  legacy_vm_id INT UNSIGNED NOT NULL PRIMARY KEY,',
            '  sku VARCHAR(64) NOT NULL,',
            '  name VARCHAR(255) NOT NULL,',
            '  published TINYINT(1) NOT NULL,',
            '  regular_price DECIMAL(12,2) NULL,',
            '  categories VARCHAR(512) NOT NULL,',
            '  images TEXT NULL,',
            '  description LONGTEXT NULL,',
            '  vm_slug VARCHAR(255) NOT NULL,',
            '  legacy_url_path VARCHAR(512) NOT NULL',
            ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;',
            '',
        ];

        foreach ($data['categories'] as $row) {
            $lines[] = 'INSERT INTO disen_vm_export_categories VALUES ('.
                (int) $row['virtuemart_category_id'].','.
                $this->sqlQuote((string) $row['name']).','.
                $this->sqlQuote((string) $row['slug']).','.
                (int) $row['parent_id'].','.
                $this->sqlQuote((string) $row['parent_name']).','.
                $this->sqlQuote((string) $row['category_path']).','.
                $this->sqlQuote((string) $row['description']).','.
                (int) $row['published'].','.
                (int) $row['menu_order'].');';
        }

        $lines[] = '';

        foreach ($data['products'] as $row) {
            $price = $row['Regular price'] !== '' ? (float) $row['Regular price'] : null;
            $lines[] = 'INSERT INTO disen_vm_export_products VALUES ('.
                (int) $row['Meta: legacy_vm_id'].','.
                $this->sqlQuote((string) $row['SKU']).','.
                $this->sqlQuote((string) $row['Name']).','.
                (int) $row['Published'].','.
                ($price === null ? 'NULL' : number_format($price, 2, '.', '')).','.
                $this->sqlQuote((string) $row['Categories']).','.
                $this->sqlQuote((string) $row['Images']).','.
                $this->sqlQuote((string) $row['Description']).','.
                $this->sqlQuote((string) $row['Meta: vm_slug']).','.
                $this->sqlQuote((string) $row['Meta: legacy_url_path']).');';
        }

        return implode("\n", $lines)."\n";
    }

    private function sqlQuote(string $value): string
    {
        return "'".str_replace(["\\", "'"], ["\\\\", "''"], $value)."'";
    }
}
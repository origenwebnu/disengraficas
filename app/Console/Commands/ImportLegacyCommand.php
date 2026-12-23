<?php

namespace App\Console\Commands;

use App\Models\AdminUser;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Services\LegacyHtml;
use App\Services\LegacySqlParser;
use App\Support\ProductImageUrl;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class ImportLegacyCommand extends Command
{
    protected $signature = 'disen:import-legacy';

    protected $description = 'Importa catálogo VirtueMart desde volcado Joomla SQL + imágenes';

    private int $imagesCopied = 0;

    private int $imagesMissing = 0;

    public function handle(): int
    {
        $path = env('LEGACY_SQL_PATH');
        $root = rtrim(env('LEGACY_FILES_ROOT', ''), '/');
        $this->info('Destino imágenes (public): '.public_path());
        if (! $path || ! is_readable($path)) {
            $this->error('LEGACY_SQL_PATH no legible');

            return 1;
        }
        $sql = str_ends_with($path, '.gz')
            ? gzdecode(file_get_contents($path))
            : file_get_contents($path);
        if (! $sql) {
            $this->error('No se pudo leer SQL');

            return 1;
        }

        $P = 'cw0xo_';
        $catEs = LegacySqlParser::loadTable($sql, $P.'virtuemart_categories_es_es');
        $catLang = [];
        foreach ($catEs as $row) {
            $catLang[(int) $row[0]] = [
                'name' => LegacySqlParser::stripHtml($row[1] ?? ''),
                'desc' => LegacyHtml::normalizeDescription($row[2] ?? ''),
                'slug' => trim($row[6] ?? ''),
            ];
        }

        DB::transaction(function () use ($sql, $P, $catLang, $root) {
            DB::table('order_items')->delete();
            DB::table('orders')->delete();
            DB::table('product_images')->delete();
            DB::table('category_product')->delete();
            DB::table('products')->delete();
            DB::table('categories')->delete();

            foreach (LegacySqlParser::loadTable($sql, $P.'virtuemart_categories') as $row) {
                $id = (int) $row[0];
                $lang = $catLang[$id] ?? null;
                $name = $lang['name'] ?? "Categoría {$id}";
                $catSlug = $lang['slug'] ?? '';
                if ($catSlug === '') {
                    $catSlug = LegacySqlParser::slugify($name).'-'.$id;
                }
                Category::create([
                    'id' => $id,
                    'slug' => $catSlug,
                    'name' => $name,
                    'description' => $lang['desc'] ?? null,
                    'parent_id' => null,
                    'sort_order' => (int) ($row[12] ?? 0),
                    'published' => ($row[14] ?? '') === '1',
                ]);
            }

            $medias = [];
            foreach (LegacySqlParser::loadTable($sql, $P.'virtuemart_medias') as $row) {
                $medias[(int) $row[0]] = $row[8] ?? '';
            }
            $productMedias = [];
            foreach (LegacySqlParser::loadTable($sql, $P.'virtuemart_product_medias') as $row) {
                $pid = (int) $row[1];
                $productMedias[$pid][] = [
                    'media_id' => (int) $row[2],
                    'ordering' => (int) ($row[3] ?? 0),
                ];
            }
            foreach ($productMedias as $pid => $rows) {
                usort($rows, fn ($a, $b) => $a['ordering'] <=> $b['ordering']);
                $productMedias[$pid] = $rows;
            }
            $prices = [];
            foreach (LegacySqlParser::loadTable($sql, $P.'virtuemart_product_prices') as $row) {
                $pid = (int) $row[1];
                if (! isset($prices[$pid])) {
                    $prices[$pid] = (float) ($row[4] ?? 0);
                }
            }
            $productCats = [];
            foreach (LegacySqlParser::loadTable($sql, $P.'virtuemart_product_categories') as $row) {
                $productCats[(int) $row[1]][] = (int) $row[2];
            }
            $prodEs = [];
            foreach (LegacySqlParser::loadTable($sql, $P.'virtuemart_products_es_es') as $row) {
                $id = (int) $row[0];
                $prodEs[$id] = [
                    'name' => LegacySqlParser::stripHtml($row[3] ?? '') ?: "Producto {$id}",
                    'desc' => LegacyHtml::normalizeDescription($row[2] ?? ''),
                    'vm_slug' => trim($row[7] ?? ''),
                ];
            }

            foreach (LegacySqlParser::loadTable($sql, $P.'virtuemart_products') as $row) {
                $id = (int) $row[0];
                $lang = $prodEs[$id] ?? null;
                $name = $lang['name'] ?? "Producto {$id}";
                $vmSlug = $lang['vm_slug'] ?? '';
                if ($vmSlug === '') {
                    $vmSlug = LegacySqlParser::slugify($name);
                }
                if ($vmSlug === '') {
                    $vmSlug = 'producto-'.$id;
                }
                $slug = $vmSlug;
                if (Product::where('slug', $slug)->exists()) {
                    $slug = $vmSlug.'-'.$id;
                }
                $product = Product::create([
                    'id' => $id,
                    'legacy_vm_id' => $id,
                    'slug' => $slug,
                    'vm_slug' => $vmSlug,
                    'sku' => $row[3] ?? null,
                    'name' => $name,
                    'description' => $lang['desc'] ?? null,
                    'price' => $prices[$id] ?? 0,
                    'published' => ($row[30] ?? '') === '1',
                    'sort_order' => (int) ($row[31] ?? 0),
                ]);
                foreach ($productCats[$id] ?? [] as $cid) {
                    DB::table('category_product')->insert([
                        'product_id' => $product->id,
                        'category_id' => $cid,
                    ]);
                }
                $sort = 0;
                foreach ($productMedias[$id] ?? [] as $mediaRow) {
                    $mid = $mediaRow['media_id'];
                    $rel = $medias[$mid] ?? '';
                    if (! $rel) {
                        continue;
                    }
                    $url = $this->publishImage($root, $rel);
                    ProductImage::create([
                        'product_id' => $product->id,
                        'url' => $url,
                        'alt' => $name,
                        'sort_order' => $sort++,
                    ]);
                }
            }
        });

        $email = env('ADMIN_EMAIL', 'admin@firdoc.app');
        $pass = env('ADMIN_PASSWORD', 'Disengraficas2026!');
        AdminUser::updateOrCreate(
            ['email' => $email],
            ['name' => env('ADMIN_NAME', 'Administrador'), 'password' => Hash::make($pass)]
        );

        $this->info('Importación completada.');
        $this->info("Imágenes copiadas: {$this->imagesCopied}. No encontradas en legacy: {$this->imagesMissing}.");

        return 0;
    }

    private function publishImage(string $root, string $relative): string
    {
        $clean = ltrim($relative, '/');
        $external = ProductImageUrl::rewriteToBase('/'.$clean);
        if ($external !== null && ProductImageUrl::baseUrl() !== null) {
            return $external;
        }

        if (! str_starts_with($clean, 'images/')) {
            return '/'.$clean;
        }
        $src = $root.'/'.$clean;
        $dest = public_path('catalog/'.$clean);
        if (is_readable($src)) {
            File::ensureDirectoryExists(dirname($dest));
            File::copy($src, $dest);
            $this->imagesCopied++;
        } else {
            $this->imagesMissing++;
        }

        return '/catalog/'.$clean;
    }
}
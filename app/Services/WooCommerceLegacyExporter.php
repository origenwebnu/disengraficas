<?php

namespace App\Services;

class WooCommerceLegacyExporter
{
    private const PREFIX = 'cw0xo_';

    /** @var array<int, array{name: string, slug: string, desc: string}> */
    private array $catLang = [];

    /** @var array<int, int> child => parent */
    private array $catParent = [];

    /** @var array<int, array{ordering: int, published: bool}> */
    private array $catMeta = [];

    /** @var array<int, string> */
    private array $medias = [];

    /** @var array<int, list<array{media_id: int, ordering: int}>> */
    private array $productMedias = [];

    /** @var array<int, float> */
    private array $prices = [];

    /** @var array<int, list<int>> */
    private array $productCats = [];

    /** @var array<int, array{name: string, desc: string, vm_slug: string}> */
    private array $prodLang = [];

    public function __construct(
        private readonly string $sql,
        private readonly string $imageBaseUrl,
    ) {}

    /** @return array{categories: list<array<string, string|int>>, products: list<array<string, string>>} */
    public function export(): array
    {
        $this->loadCategories();
        $this->loadMedias();
        $this->loadProductsMeta();

        return [
            'categories' => $this->buildCategoryRows(),
            'products' => $this->buildProductRows(),
        ];
    }

    private function loadCategories(): void
    {
        foreach (LegacySqlParser::loadTable($this->sql, self::PREFIX.'virtuemart_categories_es_es') as $row) {
            $id = (int) $row[0];
            $this->catLang[$id] = [
                'name' => LegacySqlParser::stripHtml($row[1] ?? ''),
                'desc' => LegacyHtml::normalizeDescription($row[2] ?? ''),
                'slug' => trim($row[6] ?? ''),
            ];
        }

        foreach (LegacySqlParser::loadTable($this->sql, self::PREFIX.'virtuemart_categories') as $row) {
            $id = (int) $row[0];
            $this->catMeta[$id] = [
                'ordering' => (int) ($row[12] ?? 0),
                'published' => ($row[14] ?? '') === '1',
            ];
        }

        foreach (LegacySqlParser::loadTable($this->sql, self::PREFIX.'virtuemart_category_categories') as $row) {
            $parent = (int) ($row[1] ?? 0);
            $child = (int) ($row[2] ?? 0);
            if ($child > 0) {
                $this->catParent[$child] = $parent;
            }
        }
    }

    private function loadMedias(): void
    {
        foreach (LegacySqlParser::loadTable($this->sql, self::PREFIX.'virtuemart_medias') as $row) {
            $this->medias[(int) $row[0]] = $row[8] ?? '';
        }
        foreach (LegacySqlParser::loadTable($this->sql, self::PREFIX.'virtuemart_product_medias') as $row) {
            $pid = (int) $row[1];
            $this->productMedias[$pid][] = [
                'media_id' => (int) $row[2],
                'ordering' => (int) ($row[3] ?? 0),
            ];
        }
        foreach ($this->productMedias as $pid => $rows) {
            usort($rows, fn ($a, $b) => $a['ordering'] <=> $b['ordering']);
            $this->productMedias[$pid] = $rows;
        }
    }

    private function loadProductsMeta(): void
    {
        foreach (LegacySqlParser::loadTable($this->sql, self::PREFIX.'virtuemart_product_prices') as $row) {
            $pid = (int) $row[1];
            if (! isset($this->prices[$pid])) {
                $this->prices[$pid] = (float) ($row[4] ?? 0);
            }
        }
        foreach (LegacySqlParser::loadTable($this->sql, self::PREFIX.'virtuemart_product_categories') as $row) {
            $this->productCats[(int) $row[1]][] = (int) $row[2];
        }
        foreach (LegacySqlParser::loadTable($this->sql, self::PREFIX.'virtuemart_products_es_es') as $row) {
            $id = (int) $row[0];
            $this->prodLang[$id] = [
                'name' => LegacySqlParser::stripHtml($row[3] ?? '') ?: "Producto {$id}",
                'desc' => LegacyHtml::normalizeDescription($row[2] ?? ''),
                'vm_slug' => trim($row[7] ?? ''),
            ];
        }
    }

    /** @return list<array<string, string|int>> */
    private function buildCategoryRows(): array
    {
        $rows = [];
        foreach ($this->catLang as $id => $lang) {
            $parentId = $this->catParent[$id] ?? 0;
            $slug = $lang['slug'] !== '' ? $lang['slug'] : LegacySqlParser::slugify($lang['name']).'-'.$id;
            $meta = $this->catMeta[$id] ?? ['ordering' => 0, 'published' => true];
            $parentName = $parentId > 0 ? ($this->catLang[$parentId]['name'] ?? '') : '';

            $rows[] = [
                'virtuemart_category_id' => $id,
                'name' => $lang['name'],
                'slug' => $slug,
                'parent_id' => $parentId,
                'parent_name' => $parentName,
                'category_path' => $this->categoryPath($id),
                'description' => $lang['desc'],
                'published' => $meta['published'] ? 1 : 0,
                'menu_order' => $meta['ordering'],
            ];
        }

        usort($rows, fn ($a, $b) => $a['virtuemart_category_id'] <=> $b['virtuemart_category_id']);

        return $rows;
    }

    /** @return list<array<string, string>> */
    private function buildProductRows(): array
    {
        $rows = [];
        foreach (LegacySqlParser::loadTable($this->sql, self::PREFIX.'virtuemart_products') as $row) {
            $id = (int) $row[0];
            $lang = $this->prodLang[$id] ?? [
                'name' => "Producto {$id}",
                'desc' => '',
                'vm_slug' => '',
            ];
            $vmSlug = $lang['vm_slug'] !== '' ? $lang['vm_slug'] : LegacySqlParser::slugify($lang['name']);
            $sku = trim($row[3] ?? '');
            if ($sku === '') {
                $sku = 'VM-'.$id;
            }
            $price = $this->prices[$id] ?? 0.0;
            $published = ($row[30] ?? '') === '1';

            $categories = [];
            foreach ($this->productCats[$id] ?? [] as $cid) {
                $path = $this->categoryPathForWoo($cid);
                if ($path !== '') {
                    $categories[] = $path;
                }
            }

            $images = [];
            foreach ($this->productMedias[$id] ?? [] as $mediaRow) {
                $rel = $this->medias[$mediaRow['media_id']] ?? '';
                if ($rel === '') {
                    continue;
                }
                $images[] = $this->absoluteImageUrl($rel);
            }

            $rows[] = [
                'Type' => 'simple',
                'SKU' => $sku,
                'Name' => $lang['name'],
                'Published' => $published ? 1 : 0,
                'Is featured?' => 0,
                'Visibility in catalog' => 'visible',
                'Short description' => '',
                'Description' => $lang['desc'],
                'In stock?' => 1,
                'Stock' => '',
                'Regular price' => $price > 0 ? $this->formatPrice($price) : '',
                'Categories' => implode(', ', array_unique($categories)),
                'Images' => implode(', ', $images),
                'Meta: legacy_vm_id' => (string) $id,
                'Meta: vm_slug' => $vmSlug,
                'Meta: legacy_url_path' => $this->legacyUrlPath($id, $vmSlug),
            ];
        }

        return $rows;
    }

    private function categoryPath(int $categoryId): string
    {
        $parts = [];
        $current = $categoryId;
        $guard = 0;
        while ($current > 0 && $guard < 20) {
            $name = $this->catLang[$current]['name'] ?? "Categoría {$current}";
            array_unshift($parts, $name);
            $current = $this->catParent[$current] ?? 0;
            $guard++;
        }

        return implode(' > ', $parts);
    }

    private function categoryPathForWoo(int $categoryId): string
    {
        $parts = [];
        $current = $categoryId;
        $guard = 0;
        while ($current > 0 && $guard < 20) {
            if ($current !== 1) {
                $name = $this->catLang[$current]['name'] ?? "Categoría {$current}";
                array_unshift($parts, $name);
            }
            $current = $this->catParent[$current] ?? 0;
            $guard++;
        }

        return implode(' > ', $parts);
    }

    private function legacyUrlPath(int $productId, string $vmSlug): string
    {
        $catSlug = 'catalogo';
        foreach ($this->productCats[$productId] ?? [] as $cid) {
            $slug = $this->catLang[$cid]['slug'] ?? '';
            if ($slug !== '' && $cid !== 1) {
                $catSlug = $slug;
                break;
            }
        }

        return '/'.$catSlug.'/'.$vmSlug.'-detail';
    }

    private function absoluteImageUrl(string $relative): string
    {
        $clean = ltrim($relative, '/');
        if (str_starts_with($clean, 'images/')) {
            $clean = substr($clean, strlen('images/'));
        }

        return rtrim($this->imageBaseUrl, '/').'/'.ltrim($clean, '/');
    }

    private function formatPrice(float $price): string
    {
        return number_format($price, 2, '.', '');
    }
}
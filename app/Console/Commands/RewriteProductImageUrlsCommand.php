<?php

namespace App\Console\Commands;

use App\Models\ProductImage;
use App\Support\ProductImageUrl;
use Illuminate\Console\Command;

class RewriteProductImageUrlsCommand extends Command
{
    protected $signature = 'disen:rewrite-product-image-urls
        {--base= : Base URL, ej. https://origendb.online/images}
        {--dry-run : Solo mostrar cambios, sin guardar}';

    protected $description = 'Actualiza product_images.url para servir desde PRODUCT_IMAGES_BASE_URL (origendb.online)';

    public function handle(): int
    {
        $base = $this->option('base') ?: ProductImageUrl::baseUrl();
        if (! $base) {
            $this->error('Indica --base=https://origendb.online/images o define PRODUCT_IMAGES_BASE_URL en .env');

            return 1;
        }

        $base = rtrim($base, '/');
        $dry = (bool) $this->option('dry-run');

        $updated = 0;
        $skipped = 0;

        ProductImage::query()->orderBy('id')->each(function (ProductImage $image) use ($base, $dry, &$updated, &$skipped) {
            $current = $image->getRawOriginal('url');
            $new = ProductImageUrl::rewriteToBase($current, $base);
            if ($new === null) {
                $skipped++;
                $this->warn("Omitida id {$image->id}: no se reconoce ruta — {$current}");

                return;
            }
            if ($new === $current) {
                $skipped++;

                return;
            }
            if ($dry) {
                $this->line("{$image->id}: {$current} → {$new}");
            } else {
                $image->url = $new;
                $image->save();
            }
            $updated++;
        });

        $mode = $dry ? ' (simulación)' : '';
        $this->info("Actualizadas: {$updated}. Sin cambio / omitidas: {$skipped}.{$mode}");
        $this->info("Base: {$base}/");

        return 0;
    }
}
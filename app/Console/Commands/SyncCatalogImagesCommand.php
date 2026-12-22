<?php

namespace App\Console\Commands;

use App\Models\ProductImage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class SyncCatalogImagesCommand extends Command
{
    protected $signature = 'disen:sync-catalog-images';

    protected $description = 'Copia imágenes del Joomla legacy a public_html/catalog según la base de datos';

    public function handle(): int
    {
        $root = rtrim((string) env('LEGACY_FILES_ROOT', ''), '/');
        if ($root === '' || ! is_dir($root)) {
            $this->error('LEGACY_FILES_ROOT no es un directorio legible: '.$root);

            return 1;
        }

        $public = public_path();
        $this->info('Origen legacy: '.$root);
        $this->info('Destino público: '.$public);

        $copied = 0;
        $missing = 0;

        ProductImage::query()
            ->orderBy('id')
            ->each(function (ProductImage $image) use ($root, &$copied, &$missing) {
                $url = $image->url;
                if (! str_starts_with($url, '/catalog/')) {
                    return;
                }
                $relative = substr($url, strlen('/catalog/'));
                if (! str_starts_with($relative, 'images/')) {
                    return;
                }
                $src = $root.'/'.$relative;
                $dest = public_path($relative);
                if (! is_readable($src)) {
                    $missing++;

                    return;
                }
                File::ensureDirectoryExists(dirname($dest));
                if (! is_file($dest) || filemtime($src) > filemtime($dest)) {
                    File::copy($src, $dest);
                    $copied++;
                }
            });

        $this->info("Copiadas: {$copied}. Sin archivo en legacy: {$missing}.");

        return 0;
    }
}
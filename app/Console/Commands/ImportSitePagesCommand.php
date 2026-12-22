<?php

namespace App\Console\Commands;

use App\Models\SitePage;
use App\Services\LegacyHtml;
use App\Services\LegacySqlParser;
use Illuminate\Console\Command;

class ImportSitePagesCommand extends Command
{
    protected $signature = 'disen:import-pages';

    protected $description = 'Importa páginas institucionales desde volcado Joomla';

    /** @var array<string, int> slug => article id */
    private const ARTICLE_MAP = [
        'cajas-plegadizas' => 98,
        'como-elegir-mi-empaque-ecologico' => 96,
        'el-control-de-color' => 104,
        'acerca-de-nosotros' => 100,
    ];

    public function handle(): int
    {
        $path = env('LEGACY_SQL_PATH');
        if (! $path || ! is_readable($path)) {
            $this->error('LEGACY_SQL_PATH no legible');

            return 1;
        }
        $sql = str_ends_with($path, '.gz')
            ? gzdecode(file_get_contents($path))
            : file_get_contents($path);
        if (! $sql) {
            return 1;
        }

        $articles = $this->indexArticles($sql);

        foreach (self::ARTICLE_MAP as $slug => $id) {
            $row = $articles[$id] ?? null;
            if (! $row) {
                $this->warn("Artículo {$id} no encontrado para /{$slug}");

                continue;
            }
            $this->upsertPage($slug, $row['title'], $row['body']);
        }

        $this->upsertPage(
            'notas-ecologicas',
            'Notas ecológicas',
            $this->buildCategoryBlogBody($sql, 34, 'Notas ecológicas')
        );

        $this->upsertPage(
            'contactanos',
            'Contáctanos',
            $this->buildContactBody($sql)
        );

        $this->info('Páginas importadas.');

        return 0;
    }

    /** @return array<int, array{title: string, body: string}> */
    private function indexArticles(string $sql): array
    {
        $out = [];
        foreach (LegacySqlParser::loadTable($sql, 'cw0xo_content') as $row) {
            $id = (int) $row[0];
            $title = LegacySqlParser::stripHtml($row[2] ?? '') ?: "Página {$id}";
            $intro = LegacyHtml::normalizeDescription($row[4] ?? '');
            $full = LegacyHtml::normalizeDescription($row[5] ?? '');
            $body = trim($intro."\n\n".$full);
            $out[$id] = ['title' => $title, 'body' => $body];
        }

        return $out;
    }

    private function buildCategoryBlogBody(string $sql, int $catId, string $heading): string
    {
        $parts = ["<h2>{$heading}</h2>"];
        foreach (LegacySqlParser::loadTable($sql, 'cw0xo_content') as $row) {
            if ((int) ($row[7] ?? 0) !== $catId) {
                continue;
            }
            if (($row[6] ?? '') !== '1') {
                continue;
            }
            $title = LegacySqlParser::stripHtml($row[2] ?? '');
            $intro = LegacyHtml::normalizeDescription($row[4] ?? '');
            $full = LegacyHtml::normalizeDescription($row[5] ?? '');
            $parts[] = '<h3>'.htmlspecialchars($title, ENT_QUOTES, 'UTF-8').'</h3>'.$intro.$full;
        }

        return implode("\n", $parts);
    }

    private function buildContactBody(string $sql): string
    {
        foreach (LegacySqlParser::loadTable($sql, 'cw0xo_contact_details') as $row) {
            if ((int) ($row[0] ?? 0) !== 4) {
                continue;
            }
            $name = $row[1] ?? 'Disengraficas';
            $phone = $row[9] ?? '(57 1) 4761288';
            $email = $row[13] ?? 'ventas@disengraficas.com';
            $address = LegacySqlParser::stripHtml($row[4] ?? '');

            return LegacyHtml::normalizeDescription(
                "<p><strong>{$name}</strong></p>".
                "<p>Teléfono: <a href=\"tel:+5714761288\">{$phone}</a></p>".
                "<p>Correo: <a href=\"mailto:{$email}\">{$email}</a></p>".
                ($address ? "<p>{$address}</p>" : '').
                '<p>WhatsApp: <a href="https://wa.me/573168541909">+57 316 854 1909</a></p>'
            );
        }

        return '<p>Teléfono: <a href="tel:+5714761288">(57 1) 4761288</a></p>';
    }

    private function upsertPage(string $slug, string $title, string $body): void
    {
        SitePage::updateOrCreate(
            ['slug' => $slug],
            ['title' => $title, 'body' => $body, 'published' => true]
        );
        $this->line("  /{$slug}");
    }
}
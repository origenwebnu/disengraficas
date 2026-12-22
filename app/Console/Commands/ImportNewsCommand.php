<?php

namespace App\Console\Commands;

use App\Models\NewsPost;
use App\Models\SitePage;
use App\Services\LegacyHtml;
use App\Services\LegacySqlParser;
use Illuminate\Console\Command;

class ImportNewsCommand extends Command
{
    protected $signature = 'disen:import-news';

    protected $description = 'Importa notas ecológicas (Joomla catid 34) desde volcado SQL';

    private const CATEGORY_ID = 34;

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

        $count = 0;
        foreach (LegacySqlParser::loadTable($sql, 'cw0xo_content') as $row) {
            if ((int) ($row[7] ?? 0) !== self::CATEGORY_ID) {
                continue;
            }
            if (($row[6] ?? '') !== '1') {
                continue;
            }

            $legacyId = (int) $row[0];
            $title = LegacySqlParser::stripHtml($row[2] ?? '') ?: "Nota {$legacyId}";
            $slug = trim($row[3] ?? '');
            if ($slug === '') {
                $slug = LegacySqlParser::slugify($title).'-'.$legacyId;
            }
            $intro = LegacyHtml::normalizeDescription($row[4] ?? '');
            $body = LegacyHtml::normalizeDescription($row[5] ?? '');
            $sortOrder = (int) ($row[10] ?? $legacyId);

            NewsPost::updateOrCreate(
                ['legacy_id' => $legacyId],
                [
                    'slug' => $slug,
                    'title' => $title,
                    'intro' => $intro,
                    'body' => $body,
                    'sort_order' => $sortOrder,
                    'published' => true,
                ]
            );
            $this->line("  /notas-ecologicas/{$slug}");
            $count++;
        }

        SitePage::query()->where('slug', 'notas-ecologicas')->delete();

        $this->info("Notas importadas: {$count}.");

        return 0;
    }
}
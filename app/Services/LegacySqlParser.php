<?php

namespace App\Services;

class LegacySqlParser
{
    public static function extractInsertBlock(string $sql, string $table): ?string
    {
        $marker = "INSERT INTO `{$table}`";
        $idx = strpos($sql, $marker);
        if ($idx === false) {
            return null;
        }
        $valuesIdx = strpos($sql, 'VALUES', $idx);
        if ($valuesIdx === false) {
            return null;
        }
        $i = $valuesIdx + 6;
        $len = strlen($sql);
        while ($i < $len && ctype_space($sql[$i])) {
            $i++;
        }
        $start = $i;
        $inStr = false;
        $esc = false;
        $depth = 0;
        $started = false;
        for (; $i < $len; $i++) {
            $ch = $sql[$i];
            if ($inStr) {
                if ($esc) {
                    $esc = false;
                } elseif ($ch === '\\') {
                    $esc = true;
                } elseif ($ch === "'") {
                    $inStr = false;
                }

                continue;
            }
            if ($ch === "'") {
                $inStr = true;

                continue;
            }
            if ($ch === '(') {
                if ($depth === 0) {
                    $started = true;
                }
                $depth++;
            } elseif ($ch === ')') {
                $depth--;
            } elseif ($ch === ';' && $started && $depth === 0) {
                return trim(substr($sql, $start, $i - $start));
            }
        }

        return null;
    }

    /** @return list<list<string>> */
    public static function loadTable(string $sql, string $table): array
    {
        $block = self::extractInsertBlock($sql, $table);
        if (! $block) {
            return [];
        }
        $tuples = self::splitTuples($block);

        return array_map([self::class, 'parseTuple'], $tuples);
    }

    /** @return list<string> */
    public static function splitTuples(string $blob): array
    {
        $rows = [];
        $depth = 0;
        $start = 0;
        $inStr = false;
        $esc = false;
        $len = strlen($blob);
        for ($i = 0; $i < $len; $i++) {
            $ch = $blob[$i];
            if ($inStr) {
                if ($esc) {
                    $esc = false;
                } elseif ($ch === '\\') {
                    $esc = true;
                } elseif ($ch === "'") {
                    $inStr = false;
                }

                continue;
            }
            if ($ch === "'") {
                $inStr = true;

                continue;
            }
            if ($ch === '(') {
                if ($depth === 0) {
                    $start = $i;
                }
                $depth++;
            } elseif ($ch === ')') {
                $depth--;
                if ($depth === 0) {
                    $rows[] = substr($blob, $start, $i - $start + 1);
                }
            }
        }

        return $rows;
    }

    /** @return list<string> */
    public static function parseTuple(string $row): array
    {
        $inner = substr($row, 1, -1);
        $parts = [];
        $cur = '';
        $inStr = false;
        $esc = false;
        $len = strlen($inner);
        for ($i = 0; $i < $len; $i++) {
            $ch = $inner[$i];
            if ($inStr) {
                if ($esc) {
                    $cur .= $ch;
                    $esc = false;
                } elseif ($ch === '\\') {
                    $esc = true;
                } elseif ($ch === "'") {
                    $inStr = false;
                } else {
                    $cur .= $ch;
                }
            } elseif ($ch === "'") {
                $inStr = true;
            } elseif ($ch === ',') {
                $parts[] = trim($cur);
                $cur = '';
            } else {
                $cur .= $ch;
            }
        }
        $parts[] = trim($cur);

        return array_map(fn ($p) => $p === 'NULL' ? '' : $p, $parts);
    }

    public static function stripHtml(string $html): string
    {
        $t = strip_tags(str_replace(['&nbsp;', '&amp;'], [' ', '&'], $html));

        return trim(preg_replace('/\s+/', ' ', $t) ?? '');
    }

    public static function slugify(string $text): string
    {
        $text = self::stripHtml($text);
        $text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) ?: $text;
        $text = strtolower($text);
        $slug = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
        $slug = trim($slug, '-');

        return $slug !== '' ? $slug : 'item';
    }
}
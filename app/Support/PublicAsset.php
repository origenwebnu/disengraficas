<?php

namespace App\Support;

class PublicAsset
{
    public static function url(string $path): string
    {
        $path = '/'.ltrim($path, '/');
        $file = public_path(ltrim($path, '/'));
        $version = is_file($file) ? (string) filemtime($file) : (string) time();

        return $path.'?v='.$version;
    }
}
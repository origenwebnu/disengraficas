<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        foreach ($this->publicPathCandidates() as $path) {
            if (is_dir($path)) {
                $this->app->usePublicPath($path);

                return;
            }
        }
    }

    /** @return list<string> */
    private function publicPathCandidates(): array
    {
        $env = env('PUBLIC_PATH');

        return array_values(array_filter([
            $env ? rtrim($env, '/') : null,
            dirname(base_path()).DIRECTORY_SEPARATOR.'public_html',
            base_path('public_html'),
        ]));
    }
}
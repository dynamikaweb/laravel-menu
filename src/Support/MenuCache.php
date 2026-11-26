<?php

namespace DynamikaSolucoesWeb\Menu\Support;

use Closure;
use Composer\InstalledVersions;
use Illuminate\Support\Facades\Cache;

final class MenuCache
{
    private static ?string $version = null;

    public static function enabled(): bool
    {
        return (bool) (config('menu.cache') ?? ! config('app.debug'));
    }

    public static function remember(string $kind, array $payload, Closure $render): string
    {
        if (! self::enabled()) {
            return $render();
        }

        $hash = md5((string) json_encode([$payload, self::version()], JSON_PARTIAL_OUTPUT_ON_ERROR));

        return Cache::remember(
            "dynamika-menu:{$kind}:{$hash}",
            (int) config('menu.cache_ttl', 86400),
            $render
        );
    }

    private static function version(): string
    {
        if (self::$version !== null) {
            return self::$version;
        }

        try {
            return self::$version = (string) InstalledVersions::getPrettyVersion('dynamikasolucoesweb/laravel-menu');
        } catch (\Throwable) {
            return self::$version = 'dev';
        }
    }
}

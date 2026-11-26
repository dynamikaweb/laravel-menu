<?php

namespace DynamikaSolucoesWeb\Menu\Support;

use Illuminate\Support\Facades\URL;

class MenuAssets
{
    public const PUBLIC_DIR = 'vendor/dynamikasolucoesweb/laravel-menu';

    public const FILES = [
        'adaptive' => ['css' => ['style.css'], 'js' => ['script.js']],
        'responsive' => ['css' => ['style.css'], 'js' => ['dlmenu.js', 'script.js']],
    ];

    public const MIMES = [
        'css' => 'text/css',
        'js' => 'application/javascript',
        'woff' => 'font/woff',
        'ttf' => 'font/ttf',
        'eot' => 'application/vnd.ms-fontobject',
        'svg' => 'image/svg+xml',
        'txt' => 'text/plain',
    ];

    public static function packagePath(string $menu, string $path = ''): string
    {
        return dirname(__DIR__, 2) . '/resources/assets/' . $menu . ($path !== '' ? '/' . $path : '');
    }

    public static function publishedPath(string $menu): string
    {
        return public_path(self::PUBLIC_DIR . "/{$menu}");
    }

    public function tags(string $menu): string
    {
        $html = '';

        foreach (self::FILES[$menu]['css'] as $file) {
            $html .= ' <link rel="stylesheet" href="' . e($this->url($menu, 'css', $file)) . '">' . PHP_EOL;
        }

        foreach (self::FILES[$menu]['js'] as $file) {
            $html .= ' <script src="' . e($this->url($menu, 'js', $file)) . '" defer></script>' . PHP_EOL;
        }

        return $html;
    }

    public function url(string $menu, string $type, string $file): string
    {
        $published = self::publishedPath($menu) . "/{$type}/{$file}";

        if (is_file($published)) {
            return asset(self::PUBLIC_DIR . "/{$menu}/{$type}/{$file}") . '?v=' . filemtime($published);
        }

        $source = self::packagePath($menu, "{$type}/{$file}");

        return route("{$menu}-menu.assets", ['type' => $type, 'file' => $file], false)
            . '?v=' . (is_file($source) ? filemtime($source) : 0);
    }
}

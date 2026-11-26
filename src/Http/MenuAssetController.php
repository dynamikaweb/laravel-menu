<?php

namespace DynamikaSolucoesWeb\Menu\Http;

use DynamikaSolucoesWeb\Menu\Support\MenuAssets;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MenuAssetController
{
    public function __invoke(Request $request, string $type, string $file): BinaryFileResponse
    {
        $menu = $request->route()->defaults['menu'] ?? null;

        abort_unless(isset(MenuAssets::FILES[$menu]), 404);

        $base = realpath(MenuAssets::packagePath($menu));
        $path = realpath(MenuAssets::packagePath($menu, "{$type}/{$file}"));

        abort_unless($base && $path && is_file($path) && str_starts_with($path, $base . DIRECTORY_SEPARATOR), 404);

        $mime = MenuAssets::MIMES[strtolower(pathinfo($path, PATHINFO_EXTENSION))] ?? null;

        abort_if($mime === null, 404);

        return response()->file($path, [
            'Content-Type' => $mime,
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }
}

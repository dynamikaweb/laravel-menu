<?php

namespace DynamikaSolucoesWeb\Menu;

use DynamikaSolucoesWeb\Menu\Http\MenuAssetController;
use DynamikaSolucoesWeb\Menu\Support\MenuAssets;
use DynamikaSolucoesWeb\Menu\View\Components\AdaptiveMenu;
use DynamikaSolucoesWeb\Menu\View\Components\ResponsiveMenu;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class MenuServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/menu.php', 'menu');
        $this->app->singleton(MenuAssets::class);
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'menu');

        Blade::component('adaptive-menu', AdaptiveMenu::class);
        Blade::component('responsive-menu', ResponsiveMenu::class);

        $this->registerDirectives();
        $this->registerAssetRoutes();
        $this->registerPublishing();
    }

    private function registerDirectives(): void
    {
        $call = fn (string $menus) => '<?php echo app(' . MenuAssets::class . "::class)->tags('{$menus}'); ?>";

        Blade::directive('adaptiveMenuAssets', fn () => $call('adaptive'));
        Blade::directive('responsiveMenuAssets', fn () => $call('responsive'));
        Blade::directive('menuAssets', fn () => $call('adaptive') . $call('responsive'));
    }

    private function registerAssetRoutes(): void
    {
        foreach (array_keys(MenuAssets::FILES) as $menu) {
            Route::get("{$menu}-menu/assets/{type}/{file}", MenuAssetController::class)
                ->where(['type' => 'css|js|fonts', 'file' => '[A-Za-z0-9._-]+'])
                ->defaults('menu', $menu)
                ->name("{$menu}-menu.assets");
        }
    }

    private function registerPublishing(): void
    {
        if (! $this->app->runningInConsole()) {
            return;
        }

        $adaptive = [MenuAssets::packagePath('adaptive') => MenuAssets::publishedPath('adaptive')];
        $responsive = [MenuAssets::packagePath('responsive') => MenuAssets::publishedPath('responsive')];

        $this->publishes($adaptive, 'adaptive-menu-assets');
        $this->publishes($responsive, 'responsive-menu-assets');
        $this->publishes($adaptive + $responsive, 'menu-assets');
        $this->publishes([__DIR__ . '/../resources/views' => resource_path('views/vendor/menu')], 'menu-views');
        $this->publishes([__DIR__ . '/../config/menu.php' => config_path('menu.php')], 'menu-config');
    }
}

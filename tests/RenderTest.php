<?php

namespace DynamikaSolucoesWeb\Menu\Tests;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;

class RenderTest extends TestCase
{
    private function adaptive(array $items, string $attrs = ''): string
    {
        return Blade::render("<x-adaptive-menu :items=\"\$i\" {$attrs} />", ['i' => $items]);
    }

    private function responsive(array $items, string $attrs = ''): string
    {
        return Blade::render("<x-responsive-menu :items=\"\$i\" {$attrs} />", ['i' => $items]);
    }

    public function test_rotulo_e_escapado_uma_unica_vez_nos_dois_menus(): void
    {
        $items = [['label' => 'Saúde & Bem-estar', 'url' => '/s', 'items' => [['label' => 'A & B', 'url' => '/a']]]];

        foreach ([$this->adaptive($items), $this->responsive($items)] as $html) {
            $this->assertStringContainsString('Saúde &amp; Bem-estar', $html);
            $this->assertStringContainsString('A &amp; B', $html);
            $this->assertStringNotContainsString('&amp;amp;', $html);
        }
    }

    public function test_html_no_rotulo_e_escapado_em_todos_os_niveis(): void
    {
        $xss = '<img src=x onerror=alert(1)>';
        $items = [['label' => $xss, 'items' => [['label' => $xss, 'url' => '/a', 'items' => [['label' => $xss, 'url' => '/b']]]]]];

        foreach ([$this->adaptive($items), $this->responsive($items)] as $html) {
            $this->assertStringNotContainsString('<img', $html);
            $this->assertStringContainsString('&lt;img', $html);
        }
    }

    public function test_encode_false_e_opt_in_explicito_para_html_no_rotulo(): void
    {
        $html = $this->adaptive([['label' => '<b>Forte</b>', 'encode' => false, 'url' => '/x']]);

        $this->assertStringContainsString('<b>Forte</b>', $html);
        $this->assertStringContainsString('title="Forte"', $html);
    }

    public function test_url_perigosa_nao_chega_ao_html_e_vira_link_sem_destino(): void
    {
        $items = [['label' => 'X', 'url' => 'javascript:alert(1)', 'items' => [['label' => 'Y', 'url' => 'data:text/html,1']]]];

        foreach ([$this->adaptive($items), $this->responsive($items)] as $html) {
            $this->assertStringNotContainsString('javascript:', $html);
            $this->assertStringNotContainsString('data:text', $html);
            $this->assertStringContainsString('data-menu-void', $html);
        }
    }

    public function test_target_blank_ganha_noopener(): void
    {
        $html = $this->responsive([['label' => 'Ext', 'url' => 'https://x.com', 'target' => '_blank']]);

        $this->assertStringContainsString('rel="noopener noreferrer"', $html);
    }

    public function test_content_aparece_no_menu_mobile(): void
    {
        $html = $this->responsive([['label' => 'Serviços', 'url' => '/s', 'content' => '<p>Texto livre</p>']]);

        $this->assertStringContainsString('dl-submenu', $html);
        $this->assertStringContainsString('<li class="dl-content"><p>Texto livre</p></li>', $html);
    }

    public function test_menu_mobile_expoe_aria_e_id_padrao(): void
    {
        $html = $this->responsive([['label' => 'A', 'url' => '/a']]);

        $this->assertStringContainsString('id="dl-menu"', $html);
        $this->assertStringContainsString('aria-expanded="false"', $html);
        $this->assertStringContainsString('aria-controls="dl-menu-lista"', $html);
        $this->assertStringContainsString('id="dl-menu-lista"', $html);
    }

    public function test_menu_desktop_usa_nav_com_label_e_aria_haspopup(): void
    {
        $html = $this->adaptive(
            [['label' => 'A', 'url' => '/a', 'items' => [['label' => 'B', 'url' => '/b']]], ['label' => 'C', 'url' => '/c']],
            'id="principal" label="Navegação"'
        );

        $this->assertStringContainsString('<nav id="principal" class="dynamika-menu-nav-forest" aria-label="Navegação">', $html);
        $this->assertSame(1, substr_count($html, 'aria-haspopup'));
    }

    public function test_cache_nao_cria_entrada_nova_a_cada_render_sem_id(): void
    {
        $items = [['label' => 'A', 'url' => '/a']];

        $primeiro = $this->adaptive($items);
        $this->assertSame($primeiro, $this->adaptive($items));

        $store = Cache::getStore();
        $entradas = (new \ReflectionProperty($store, 'storage'))->getValue($store);

        $this->assertCount(1, array_filter(array_keys($entradas), fn ($k) => str_starts_with($k, 'dynamika-menu:adaptive:')));
    }

    public function test_cache_muda_com_os_itens_e_respeita_app_debug(): void
    {
        $this->assertStringContainsString('Antes', $this->adaptive([['label' => 'Antes', 'url' => '/a']], 'id="m"'));
        $this->assertStringContainsString('Depois', $this->adaptive([['label' => 'Depois', 'url' => '/a']], 'id="m"'));

        config(['app.debug' => true]);
        Cache::flush();
        $this->adaptive([['label' => 'X', 'url' => '/x']]);

        $store = Cache::getStore();
        $this->assertSame([], (new \ReflectionProperty($store, 'storage'))->getValue($store));
    }

    public function test_cache_pode_ser_forcado_por_config(): void
    {
        config(['app.debug' => true, 'menu.cache' => true]);
        Cache::flush();
        $this->adaptive([['label' => 'X', 'url' => '/x']]);

        $store = Cache::getStore();
        $this->assertNotSame([], (new \ReflectionProperty($store, 'storage'))->getValue($store));
    }

    public function test_diretivas_geram_tags_versionadas(): void
    {
        $html = Blade::render('@menuAssets');

        $this->assertMatchesRegularExpression('#adaptive-menu/assets/css/style\.css\?v=\d+#', $html);
        $this->assertMatchesRegularExpression('#adaptive-menu/assets/js/script\.js\?v=\d+#', $html);
        $this->assertMatchesRegularExpression('#responsive-menu/assets/css/style\.css\?v=\d+#', $html);
        $this->assertMatchesRegularExpression('#responsive-menu/assets/js/dlmenu\.js\?v=\d+#', $html);
        $this->assertStringContainsString('defer', $html);
        $this->assertSame(Blade::render("@adaptiveMenuAssets\n@responsiveMenuAssets"), $html);
    }

    public function test_assets_publicados_ficam_em_uma_pasta_do_pacote_e_tem_prioridade(): void
    {
        $dir = public_path('vendor/dynamikasolucoesweb/laravel-menu/adaptive/css');
        @mkdir($dir, 0777, true);
        file_put_contents($dir . '/style.css', 'x');

        try {
            $html = Blade::render('@adaptiveMenuAssets');

            $this->assertMatchesRegularExpression('#vendor/dynamikasolucoesweb/laravel-menu/adaptive/css/style\.css\?v=\d+#', $html);
            $this->assertStringNotContainsString('adaptive-menu/assets/css', $html);
        } finally {
            @unlink($dir . '/style.css');
            @rmdir($dir);
            @rmdir(dirname($dir));
            @rmdir(dirname($dir, 2));
            @rmdir(dirname($dir, 3));
        }
    }

    public function test_rota_de_assets_serve_somente_arquivos_permitidos(): void
    {
        $this->get('/adaptive-menu/assets/css/style.css')->assertOk()->assertHeader('Content-Type', 'text/css; charset=UTF-8');
        $this->get('/responsive-menu/assets/js/dlmenu.js')->assertOk();
        $this->get('/responsive-menu/assets/fonts/icomoon.woff')->assertOk()->assertHeader('Content-Type', 'font/woff');

        $this->get('/adaptive-menu/assets/css/nao-existe.css')->assertNotFound();
        $this->get('/adaptive-menu/assets/fonts/icomoon.woff')->assertNotFound();
        $this->get('/adaptive-menu/assets/php/x')->assertNotFound();
        $this->get('/adaptive-menu/assets/css/..')->assertNotFound();
        $this->get('/adaptive-menu/assets/..%2F..%2Fcomposer.json/x')->assertNotFound();
        $this->get('/responsive-menu/assets/fonts/license.txt')->assertOk();
    }
}

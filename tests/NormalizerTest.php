<?php

namespace DynamikaSolucoesWeb\Menu\Tests;

use DynamikaSolucoesWeb\Menu\Support\MenuNormalizer;

class NormalizerTest extends TestCase
{
    public function test_url_segura_passa_e_perigosa_vira_null(): void
    {
        foreach (['/a', 'pagina', '?q=1', 'https://x.com/a', 'http://x.com', 'mailto:a@b.c', 'tel:+5511999999999', '//cdn.x.com/a'] as $url) {
            $this->assertSame($url, MenuNormalizer::url($url), $url);
        }

        foreach ([null, '', '   ', '#', 'javascript:;', 'javascript:alert(1)', 'JaVaScRiPt:alert(1)', "java\tscript:alert(1)", " javascript:alert(1)", 'data:text/html;base64,AAAA', 'vbscript:x', 'file:///etc/passwd', 123] as $url) {
            $this->assertNull(MenuNormalizer::url($url), var_export($url, true));
        }
    }

    public function test_esquemas_permitidos_sao_configuraveis(): void
    {
        config(['menu.allowed_schemes' => ['https']]);

        $this->assertNull(MenuNormalizer::url('http://x.com'));
        $this->assertSame('https://x.com', MenuNormalizer::url('https://x.com'));
    }

    public function test_itens_sem_rotulo_sao_descartados_em_qualquer_nivel(): void
    {
        $tree = MenuNormalizer::responsive([
            ['label' => null, 'url' => '/a'],
            ['label' => '  ', 'url' => '/b'],
            ['label' => 'Ok', 'url' => '/c', 'items' => [['label' => '', 'url' => '/d'], ['label' => 'Filho']]],
            'lixo',
        ]);

        $this->assertCount(1, $tree);
        $this->assertCount(1, $tree[0]['items']);
        $this->assertSame('Filho', $tree[0]['items'][0]['label']);
    }

    public function test_responsive_aceita_profundidade_livre_e_target_invalido_vira_self(): void
    {
        $tree = MenuNormalizer::responsive([
            ['label' => 'A', 'target' => 'javascript', 'items' => [
                ['label' => 'B', 'items' => [
                    ['label' => 'C', 'items' => [['label' => 'D', 'target' => '_blank']]],
                ]],
            ]],
        ]);

        $this->assertSame('_self', $tree[0]['target']);
        $this->assertSame('D', $tree[0]['items'][0]['items'][0]['items'][0]['label']);
        $this->assertSame('_blank', $tree[0]['items'][0]['items'][0]['items'][0]['target']);
    }

    public function test_adaptive_agrupa_links_simples_e_respeita_o_limite(): void
    {
        $links = array_map(fn ($i) => ['label' => "L{$i}", 'url' => "/l{$i}"], range(1, 7));

        $tree = MenuNormalizer::adaptive([['label' => 'Raiz', 'items' => $links]], 3);

        $grupos = $tree[0]['items'];

        $this->assertCount(3, $grupos);
        $this->assertSame([3, 3, 1], array_map(fn ($g) => count($g['items']), $grupos));
        $this->assertSame([true, true, true], array_column($grupos, 'auto'));
    }

    public function test_adaptive_sub_com_filhos_vira_grupo_e_transborda_em_grupo_automatico(): void
    {
        $filhos = array_map(fn ($i) => ['label' => "F{$i}", 'url' => "/f{$i}"], range(1, 5));

        $tree = MenuNormalizer::adaptive([
            ['label' => 'Raiz', 'items' => [['label' => 'Sub', 'url' => '/sub', 'items' => $filhos]]],
        ], 2);

        $grupos = $tree[0]['items'];

        $this->assertSame('Sub', $grupos[0]['label']);
        $this->assertFalse($grupos[0]['auto']);
        $this->assertSame([2, 2, 1], array_map(fn ($g) => count($g['items']), $grupos));
        $this->assertNull($grupos[1]['label']);
    }

    public function test_adaptive_raiz_com_content_vira_primeiro_grupo_e_perde_a_url(): void
    {
        $tree = MenuNormalizer::adaptive([
            ['label' => 'Serviços', 'url' => '/s', 'content' => '<p>x</p>', 'items' => [['label' => 'Dev', 'url' => '/dev']]],
        ]);

        $this->assertNull($tree[0]['url']);
        $this->assertSame('Serviços', $tree[0]['items'][0]['label']);
        $this->assertSame('<p>x</p>', $tree[0]['items'][0]['content']);
        $this->assertSame('Dev', $tree[0]['items'][0]['items'][0]['label']);
    }

    public function test_adaptive_limite_minimo_e_um(): void
    {
        $tree = MenuNormalizer::adaptive([['label' => 'R', 'items' => [['label' => 'A'], ['label' => 'B']]]], 0);

        $this->assertCount(2, $tree[0]['items']);
    }
}

<?php

namespace DynamikaSolucoesWeb\Menu\Support;

final class MenuNormalizer
{
    private const TARGETS = ['_self', '_blank', '_parent', '_top'];

    /**
     * Árvore para o menu mobile: profundidade livre, itens sem rótulo descartados.
     */
    public static function responsive(array $items): array
    {
        $tree = [];

        foreach ($items as $raw) {
            if ($node = self::node($raw)) {
                $tree[] = $node;
            }
        }

        return $tree;
    }

    /**
     * Árvore para o mega menu desktop: raiz, grupos (colunas) e links.
     * Grupos que passam de $maxItems são divididos em grupos automáticos.
     */
    public static function adaptive(array $items, int $maxItems = 5): array
    {
        $maxItems = max(1, $maxItems);
        $tree = [];

        foreach ($items as $rawRoot) {
            $root = self::item($rawRoot);

            if ($root === null) {
                continue;
            }

            $groups = $root['content'] !== null
                ? [self::group($root['label'], $root['html'], null, $root['content'], true)]
                : [];

            foreach ($root['items'] as $rawSub) {
                $sub = self::item($rawSub);

                if ($sub === null) {
                    continue;
                }

                if ($sub['items'] === [] && $sub['content'] === null) {
                    $groups = self::pushToAutoGroup($groups, self::link($sub), $maxItems);
                    continue;
                }

                $groups[] = self::group($sub['label'], $sub['html'], $sub['url'], $sub['content'], false, $sub['target']);

                foreach ($sub['items'] as $rawChild) {
                    if ($child = self::item($rawChild)) {
                        $groups = self::pushToLastGroup($groups, self::link($child), $maxItems);
                    }
                }
            }

            $tree[] = [
                'label' => $root['label'],
                'html' => $root['html'],
                'url' => $root['content'] !== null ? null : $root['url'],
                'target' => $root['target'],
                'items' => $groups,
            ];
        }

        return $tree;
    }

    /**
     * Devolve a URL se for segura; null quando vazia ou perigosa (javascript:, data:, ...).
     */
    public static function url(mixed $url): ?string
    {
        if (! is_string($url)) {
            return null;
        }

        $url = trim($url);

        if ($url === '' || $url === '#' || strtolower($url) === 'javascript:;') {
            return null;
        }

        $compact = preg_replace('/[\x00-\x20\x7F]+/', '', $url);

        if (preg_match('/^([a-z][a-z0-9+.\-]*):/i', $compact, $m)) {
            $allowed = array_map('strtolower', (array) config('menu.allowed_schemes', ['http', 'https', 'mailto', 'tel']));

            return in_array(strtolower($m[1]), $allowed, true) ? $url : null;
        }

        return $url;
    }

    private static function node(mixed $raw): ?array
    {
        $item = self::item($raw);

        if ($item === null) {
            return null;
        }

        $children = [];

        foreach ($item['items'] as $rawChild) {
            if ($child = self::node($rawChild)) {
                $children[] = $child;
            }
        }

        $item['items'] = $children;

        return $item;
    }

    private static function item(mixed $raw): ?array
    {
        if (! is_array($raw)) {
            return null;
        }

        $label = trim((string) ($raw['label'] ?? ''));

        if ($label === '') {
            return null;
        }

        $target = $raw['target'] ?? '_self';
        $content = trim((string) ($raw['content'] ?? ''));
        $children = $raw['items'] ?? [];

        return [
            'label' => $label,
            'html' => ($raw['encode'] ?? true) === false,
            'url' => self::url($raw['url'] ?? null),
            'target' => in_array($target, self::TARGETS, true) ? $target : '_self',
            'content' => $content !== '' ? $content : null,
            'items' => is_array($children) ? array_values($children) : [],
        ];
    }

    private static function link(array $item): array
    {
        return [
            'label' => $item['label'],
            'html' => $item['html'],
            'url' => $item['url'],
            'target' => $item['target'],
        ];
    }

    private static function group(?string $label, bool $html, ?string $url, ?string $content, bool $auto = false, string $target = '_self'): array
    {
        return [
            'label' => $label,
            'html' => $html,
            'url' => $url,
            'target' => $target,
            'content' => $content,
            'auto' => $auto,
            'items' => [],
        ];
    }

    private static function pushToAutoGroup(array $groups, array $link, int $maxItems): array
    {
        $last = $groups[array_key_last($groups)] ?? null;

        if ($last === null || ! $last['auto'] || count($last['items']) >= $maxItems) {
            $groups[] = self::group(null, false, null, null, true);
        }

        $groups[array_key_last($groups)]['items'][] = $link;

        return $groups;
    }

    private static function pushToLastGroup(array $groups, array $link, int $maxItems): array
    {
        if (count($groups[array_key_last($groups)]['items']) >= $maxItems) {
            $groups[] = self::group(null, false, null, null, true);
        }

        $groups[array_key_last($groups)]['items'][] = $link;

        return $groups;
    }
}

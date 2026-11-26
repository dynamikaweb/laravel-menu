<?php

namespace DynamikaSolucoesWeb\Menu\View\Components;

use DynamikaSolucoesWeb\Menu\Support\MenuCache;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

abstract class MenuComponent extends Component
{
    public array $items;

    public string $id;

    public string $label;

    public function __construct(array|Arrayable $items = [], ?string $id = null, ?string $label = null)
    {
        $this->items = $items instanceof Arrayable ? $items->toArray() : $items;
        $this->id = $id ?: $this->defaultId();
        $this->label = $label ?: $this->defaultLabel();
    }

    abstract protected function kind(): string;

    abstract protected function innerView(): string;

    abstract protected function tree(): array;

    protected function defaultLabel(): string
    {
        return 'Menu principal';
    }

    protected function defaultId(): string
    {
        return 'menu-' . substr(md5((string) json_encode([$this->kind(), $this->items], JSON_PARTIAL_OUTPUT_ON_ERROR)), 0, 8);
    }

    protected function viewData(): array
    {
        return [];
    }

    protected function cacheExtras(): array
    {
        return array_values($this->viewData());
    }

    public function render(): View
    {
        $html = MenuCache::remember(
            $this->kind(),
            [$this->items, $this->id, $this->label, $this->cacheExtras()],
            fn () => view($this->innerView(), $this->viewData() + [
                'tree' => $this->tree(),
                'id' => $this->id,
                'label' => $this->label,
            ])->render()
        );

        return view('menu::partials.wrapper', ['content' => $html]);
    }
}

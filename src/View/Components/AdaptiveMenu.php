<?php

namespace DynamikaSolucoesWeb\Menu\View\Components;

use DynamikaSolucoesWeb\Menu\Support\MenuNormalizer;
use Illuminate\Contracts\Support\Arrayable;

class AdaptiveMenu extends MenuComponent
{
    public int $maxItems;

    public function __construct(array|Arrayable $items = [], int $maxItems = 5, ?string $id = null, ?string $label = null)
    {
        $this->maxItems = max(1, $maxItems);

        parent::__construct($items, $id, $label);
    }

    protected function kind(): string
    {
        return 'adaptive';
    }

    protected function innerView(): string
    {
        return 'menu::adaptive.menu';
    }

    protected function tree(): array
    {
        return MenuNormalizer::adaptive($this->items, $this->maxItems);
    }

    protected function viewData(): array
    {
        return ['maxItems' => $this->maxItems];
    }
}

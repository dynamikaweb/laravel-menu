<?php

namespace DynamikaSolucoesWeb\Menu\View\Components;

use DynamikaSolucoesWeb\Menu\Support\MenuNormalizer;
use Illuminate\Contracts\Support\Arrayable;

class ResponsiveMenu extends MenuComponent
{
    public string $buttonLabel;

    public function __construct(array|Arrayable $items = [], ?string $id = null, ?string $label = null, string $buttonLabel = 'menu')
    {
        $this->buttonLabel = $buttonLabel;

        parent::__construct($items, $id, $label);
    }

    protected function kind(): string
    {
        return 'responsive';
    }

    protected function innerView(): string
    {
        return 'menu::responsive.menu';
    }

    protected function defaultId(): string
    {
        return 'dl-menu';
    }

    protected function tree(): array
    {
        return MenuNormalizer::responsive($this->items);
    }

    protected function viewData(): array
    {
        return ['buttonLabel' => $this->buttonLabel];
    }
}

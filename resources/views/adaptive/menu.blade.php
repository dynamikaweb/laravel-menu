<nav id="{{ $id }}" class="dynamika-menu-nav-forest" aria-label="{{ $label }}">
    <ul class="dynamika-menu-ul-forest">
        @foreach($tree as $root)
            @include('menu::adaptive.root', ['item' => $root])
        @endforeach
    </ul>
</nav>

<li class="dynamika-menu-li-root">
    <a class="dynamika-menu-a-root" @include('menu::partials.attrs') @if(!empty($item['items'])) aria-haspopup="true" @endif>
        @include('menu::partials.label')
    </a>

    @if(!empty($item['items']))
        <span class="dynamika-menu-span-items">
            @foreach($item['items'] as $group)
                @include('menu::adaptive.group', ['item' => $group])
            @endforeach
        </span>
    @endif
</li>

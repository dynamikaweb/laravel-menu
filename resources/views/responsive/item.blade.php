<li>
    <a @include('menu::partials.attrs')>
        @include('menu::partials.label')
    </a>

    @if(!empty($item['items']) || !empty($item['content']))
        <ul class="dl-submenu">
            @if(!empty($item['content']))
                <li class="dl-content">{!! $item['content'] !!}</li>
            @endif
            @foreach($item['items'] as $child)
                @include('menu::responsive.item', ['item' => $child])
            @endforeach
        </ul>
    @endif
</li>

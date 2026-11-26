<span class="dynamika-menu-span-sub">
    @if(!empty($item['label']))
        <a @include('menu::partials.attrs')>
            <h3>@include('menu::partials.label')</h3>
        </a>
    @endif

    @if(!empty($item['content']))
        <p>{!! $item['content'] !!}</p>
    @endif

    <ul>
        @foreach($item['items'] as $link)
            <li class="dynamika-menu-li-link">
                <a class="dynamika-menu-a-link" @include('menu::partials.attrs', ['item' => $link])>
                    @include('menu::partials.label', ['item' => $link])
                </a>
            </li>
        @endforeach
    </ul>
</span>

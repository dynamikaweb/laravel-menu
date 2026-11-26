<div class="column">
    <nav id="{{ $id }}" class="dynamika-menu-responsivo-wrapper dl-menuwrapper" aria-label="{{ $label }}">
        <button type="button" class="dl-trigger" aria-expanded="false" aria-controls="{{ $id }}-lista">
            <i>
                <svg class="svg-inline--fa fa-bars fa-w-14" aria-hidden="true" focusable="false" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path fill="currentColor" d="M16 132h416c8.837 0 16-7.163 16-16V76c0-8.837-7.163-16-16-16H16C7.163 60 0 67.163 0 76v40c0 8.837 7.163 16 16 16zm0 160h416c8.837 0 16-7.163 16-16v-40c0-8.837-7.163-16-16-16H16c-8.837 0-16 7.163-16 16v40c0 8.837 7.163 16 16 16zm0 160h416c8.837 0 16-7.163 16-16v-40c0-8.837-7.163-16-16-16H16c-8.837 0-16 7.163-16 16v40c0 8.837 7.163 16 16 16z"></path></svg>
            </i>
            <span>{{ $buttonLabel ?? 'menu' }}</span>
        </button>
        <ul class="dl-menu" id="{{ $id }}-lista">
            @foreach($tree as $item)
                @include('menu::responsive.item', ['item' => $item])
            @endforeach
        </ul>
    </nav>
</div>

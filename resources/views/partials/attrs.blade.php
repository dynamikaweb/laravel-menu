@php
    $title = $item['html'] ? strip_tags($item['label']) : $item['label'];
@endphp
href="{{ $item['url'] ?? '#' }}" target="{{ $item['target'] }}" title="{{ $title }}"@if($item['url'] === null) data-menu-void @endif @if($item['target'] === '_blank') rel="noopener noreferrer" @endif

<?php

return [
    // null = ligado, exceto quando APP_DEBUG=true. true/false força o comportamento.
    'cache' => env('MENU_CACHE'),

    'cache_ttl' => 86400,

    // Esquemas de URL aceitos. URLs relativas e âncoras sempre passam.
    'allowed_schemes' => ['http', 'https', 'mailto', 'tel'],
];

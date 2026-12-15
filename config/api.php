<?php

return [
    'key_header' => env('API_KEY_HEADER', 'X-API-Key'),

    'keys' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('API_KEYS', '')),
    ))),
];

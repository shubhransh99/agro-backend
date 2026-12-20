<?php

return [
    'key_header' => env('API_KEY_HEADER', 'X-API-Key'),

    'rate_limit_per_minute' => (int) env('API_RATE_LIMIT_PER_MINUTE', 600),

    'keys' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('API_KEYS', '')),
    ))),
];

<?php

return [
    'key_header' => env('API_KEY_HEADER', 'X-API-Key'),

    'rate_limit_per_minute' => (int) env('API_RATE_LIMIT_PER_MINUTE', 600),

    'submission_per_minute' => (int) env('API_SUBMISSION_PER_MINUTE', 5),

    'submission_per_hour' => (int) env('API_SUBMISSION_PER_HOUR', 20),

    'submission_global_per_minute' => (int) env('API_SUBMISSION_GLOBAL_PER_MINUTE', 120),

    'keys' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('API_KEYS', '')),
    ))),
];

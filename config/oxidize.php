<?php

return [
    'version' => 'v0.2.0',
    'repo' => 'https://github.com/jakub-lipinski/oxidize-for-laravel',
    'demo_origin' => env('OXIDIZE_DEMO_ORIGIN', 'http://127.0.0.1:18093'),
    'search_benchmark' => [
        'php' => ['requests_per_second' => 1046.7, 'p95_ms' => 10.78],
        'rust' => ['requests_per_second' => 6626.1, 'p95_ms' => 1.80],
    ],
    'author_url' => 'https://lipinskijakub.pl',
];

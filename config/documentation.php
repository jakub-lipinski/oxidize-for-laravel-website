<?php

return [
    'Getting started' => [
        'introduction' => [
            'title' => 'Introduction',
            'description' => 'How Oxidize lets PHP Laravel and Laravel for Rust serve one site together.',
            'sections' => [
                'architecture' => 'How it fits together',
                'compatibility' => 'Compatibility',
                'where-to-start' => 'Where to start',
            ],
        ],
        'quick-start' => [
            'title' => 'Quick start',
            'description' => 'Connect a PHP Laravel app and a Laravel for Rust app, then verify the bridge.',
            'sections' => [
                'add-to-your-apps' => 'Connect existing apps',
                'configure-the-bridge' => 'Configure the bridge',
                'serve-a-route' => 'Serve your first route',
            ],
        ],
        'shop-demo' => [
            'title' => 'Workshop shop',
            'description' => 'Follow a PHP login, Rust product search, and a quote email sent by a PHP worker.',
            'sections' => [
                'request-walkthrough' => 'Request walkthrough',
                'start-the-shop' => 'Run the shop locally',
                'compare-responses' => 'Compare the JSON responses',
            ],
        ],
    ],
    'Integration' => [
        'sessions-and-auth' => [
            'title' => 'Sessions and auth',
            'description' => 'Read a PHP session, authenticate the same user in Rust, and verify PHP form tokens.',
            'sections' => [
                'read-sessions' => 'Read PHP sessions',
                'authenticate' => 'Authenticate a user',
                'csrf' => 'Verify PHP CSRF tokens',
                'failure-and-rotation' => 'Store outages and key rotation',
            ],
        ],
        'queues' => [
            'title' => 'Queue bridge',
            'description' => 'Send messages between PHP and Rust over a database or Redis.',
            'sections' => [
                'rust-to-php' => 'Send from Rust to PHP',
                'php-to-rust' => 'Send from PHP to Rust',
                'queue-storage' => 'Configure queue storage',
            ],
        ],
        'model-import' => [
            'title' => 'Model import',
            'description' => 'Generate Laravel for Rust models from an existing database and check for schema drift.',
            'sections' => [
                'generate' => 'Generate models',
                'schema-drift' => 'Check for schema drift',
                'migrations' => 'Keep migration history separate',
            ],
        ],
    ],
    'Deployment' => [
        'routing' => [
            'title' => 'Routing',
            'description' => 'Route selected paths to Rust using Caddy or Nginx.',
            'sections' => [
                'caddy' => 'Caddy',
                'nginx' => 'Nginx',
                'public-origin' => 'Public origin and caching',
            ],
        ],
        'diagnostics' => [
            'title' => 'Diagnostics',
            'description' => 'Use oxidize:doctor to check the PHP encryption key, session store, and queue configuration.',
            'sections' => [
                'handshake' => 'Set up the local handshake',
                'run-doctor' => 'Run the doctor',
                'common-fixes' => 'Common fixes',
            ],
        ],
    ],
];

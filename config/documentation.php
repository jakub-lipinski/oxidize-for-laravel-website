<?php

return [
    'Level 1: First endpoint' => [
        'introduction' => [
            'title' => 'Introduction',
            'description' => 'How Oxidize lets Laravel PHP and Laravel Rust serve one site together.',
            'sections' => [
                'architecture' => 'How it fits together',
                'compatibility' => 'Compatibility',
                'where-to-start' => 'Where to start',
            ],
        ],
        'quick-start' => [
            'title' => 'Quick start',
            'description' => 'Three commands from your Laravel app to a Rust endpoint that knows who is logged in.',
            'sections' => [
                'requirements' => 'Before you start',
                'install' => 'Install',
                'run' => 'Run both apps',
                'check' => 'Check that it works',
                'first-route' => 'Add your own route',
            ],
        ],
        'coding-assistants' => [
            'title' => 'Coding assistants',
            'description' => 'Skills and a guideline that teach Claude Code, Codex, Cursor and other assistants how the two apps work together.',
            'sections' => [
                'skills' => 'The skills',
                'boost' => 'In the PHP app, with Laravel Boost',
                'rust-app' => 'In the Rust app',
                'without-boost' => 'Without Boost',
            ],
        ],
        'shop-demo' => [
            'title' => 'Workshop shop',
            'description' => 'Follow a PHP login, a Rust product search, a quote email sent by a PHP worker, and a chat both apps answer.',
            'sections' => [
                'request-walkthrough' => 'Request walkthrough',
                'start-the-shop' => 'Run the shop locally',
                'compare-responses' => 'Compare the JSON responses',
            ],
        ],
    ],
    'Level 2: Integration' => [
        'configuration' => [
            'title' => 'Configuration',
            'description' => 'The manifest that carries your PHP settings to Rust, the secrets it leaves out, and the settings only Oxidize reads.',
            'sections' => [
                'manifest' => 'The manifest',
                'secrets' => 'Secrets',
                'oxidize-settings' => 'Settings only Oxidize reads',
                'upgrading' => 'Upgrading from 0.1',
            ],
        ],
        'sessions-and-auth' => [
            'title' => 'Sessions and auth',
            'description' => 'Read a PHP session, authenticate the same user in Rust, and verify PHP form tokens.',
            'sections' => [
                'read-sessions' => 'Read PHP sessions',
                'authenticate' => 'Authenticate a user',
                'csrf' => 'Verify PHP CSRF tokens',
                'sanctum' => 'Sanctum API tokens',
                'failure-and-rotation' => 'Store outages and key rotation',
            ],
        ],
        'cache-and-rate-limits' => [
            'title' => 'Cache, locks and rate limits',
            'description' => 'Read and write the PHP cache from Rust, share its locks, and count requests to both apps against the same limit.',
            'sections' => [
                'cache' => 'Use the PHP cache',
                'locks' => 'Share cache locks',
                'rate-limits' => 'Share rate limits',
                'limits' => 'What isn’t shared',
            ],
        ],
        'queues' => [
            'title' => 'Queue bridge',
            'description' => 'Send messages between PHP and Rust over a database or Redis.',
            'sections' => [
                'rust-to-php' => 'Send from Rust to PHP',
                'existing-jobs' => 'Queue existing PHP jobs and events',
                'horizon' => 'See Rust’s jobs in Horizon',
                'php-to-rust' => 'Send from PHP to Rust',
                'queue-storage' => 'Configure queue storage',
            ],
        ],
        'model-import' => [
            'title' => 'Model import',
            'description' => 'Generate Laravel Rust models from an existing database and check for schema drift.',
            'sections' => [
                'generate' => 'Generate models',
                'schema-drift' => 'Check for schema drift',
                'migrations' => 'Keep migration history separate',
            ],
        ],
        'ai-conversations' => [
            'title' => 'AI conversations',
            'description' => 'Stream AI answers from Rust in the conversations your PHP app stores with laravel/ai.',
            'sections' => [
                'open-chats' => 'Why move a chat to Rust',
                'continue' => 'Continue a PHP conversation',
                'record' => 'Store Rust’s answers for PHP',
                'tables' => 'Who owns the tables',
                'tools-and-streams' => 'Tools, streams and attachments',
            ],
        ],
        'translations' => [
            'title' => 'Translations',
            'description' => 'Copy the PHP app’s translations into the format Laravel Rust reads, plural forms included.',
            'sections' => [
                'copy' => 'Copy the translations',
                'keys' => 'How lines are converted',
                'locale' => 'Use the visitor’s language',
            ],
        ],
    ],
    'Level 3: Production' => [
        'shadow-requests' => [
            'title' => 'Shadow requests',
            'description' => 'Copy a PHP route’s traffic to Rust and see which answers differ before the proxy sends the route to Rust.',
            'sections' => [
                'add' => 'Add the middleware',
                'results' => 'Read the results',
                'ignore' => 'Ignore fields that differ',
                'side-effects' => 'Side effects in Rust',
            ],
        ],
        'routing' => [
            'title' => 'Routing',
            'description' => 'Generate Nginx, Caddy or Traefik rules from the Rust routes, and when to use front-door mode.',
            'sections' => [
                'generate' => 'Generate the proxy rules',
                'route-patterns' => 'How routes become rules',
                'front-door' => 'Front-door mode is for development',
                'public-origin' => 'Public origin and caching',
            ],
        ],
        'deployment' => [
            'title' => 'Deployment',
            'description' => 'Run the PHP app and the Rust binary side by side, deploy them together, and watch both.',
            'sections' => [
                'processes' => 'Run the processes',
                'deploy' => 'Deploy',
                'monitoring' => 'Monitoring',
                'security' => 'Security',
            ],
        ],
        'laravel-cloud' => [
            'title' => 'Laravel Cloud',
            'description' => 'Run the two apps as two Cloud applications, with a Cloudflare Worker that sends the Rust paths to Rust.',
            'sections' => [
                'two-applications' => 'Two applications',
                'manifest' => 'Commit the manifest',
                'rust-environment' => 'Set up the Rust environment',
                'worker' => 'Split the paths with a Worker',
                'limits' => 'What to watch for',
            ],
        ],
        'diagnostics' => [
            'title' => 'Diagnostics',
            'description' => 'Use oxidize:doctor to check both apps, get the fix for each problem, and apply the safe ones.',
            'sections' => [
                'run-doctor' => 'Run the doctor',
                'fix' => 'Apply local fixes',
                'rust-doctor' => 'The Rust doctor',
            ],
        ],
    ],
];

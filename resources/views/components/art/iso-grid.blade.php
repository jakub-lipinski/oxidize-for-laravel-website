@props([
    'interactive' => true,
    'idPrefix' => 'iso',
    'cols' => 3,
    'title' => 'Routes of a Laravel app as isometric blocks',
    'description' => 'Twelve routes as isometric blocks. Raised copper blocks run on Laravel for Rust, flat blocks still run on PHP.',
    // State per route: php, rust, or next (starts on PHP and moves to Rust shortly after load).
    'routes' => [
        ['/', 'php'], ['/login', 'php'], ['/account', 'php'],
        ['/cart', 'php'], ['/search', 'next'], ['/admin', 'php'],
        ['/checkout', 'php'], ['/api/products', 'rust'], ['/orders', 'php'],
        ['/export', 'rust'], ['/blog', 'php'], ['/webhooks', 'php'],
    ],
])

@php
    // Isometric projection: x runs down-right, y runs down-left, z is up.
    // Blocks are elongated along x so each route can be engraved along the top face.
    $lengthX = 104;
    $lengthY = 50;
    $gap = 14;
    $height = 14;     // block height on PHP
    $lift = 18;       // extra height once a route runs on Rust (keep in sync with --iso-lift in app.css)
    $pad = 22;        // flat ground field around the grid
    $socket = 5;      // each block sits in a slot this much wider than its footprint
    $depth = 3;       // how far the slot is sunk into the ground

    $rows = (int) ceil(count($routes) / $cols);
    $maxX = $cols * ($lengthX + $gap) - $gap;
    $maxY = $rows * ($lengthY + $gap) - $gap;
    $cos = cos(deg2rad(30));

    $project = fn (float $x, float $y, float $z = 0) => [($x - $y) * $cos, ($x + $y) * 0.5 - $z];
    $pt = function (float $x, float $y, float $z = 0) use ($project) {
        [$sx, $sy] = $project($x, $y, $z);

        return sprintf('%.2f,%.2f', $sx, $sy);
    };
    $quad = fn (array $corners) => implode(' ', array_map(fn ($c) => $pt(...$c), $corners));
    $rect = fn ($x0, $y0, $x1, $y1, $z) => $quad([[$x0, $y0, $z], [$x1, $y0, $z], [$x1, $y1, $z], [$x0, $y1, $z]]);

    // The three visible faces of a box.
    $box = fn ($x0, $y0, $x1, $y1, $z0, $z1) => [
        'top' => $rect($x0, $y0, $x1, $y1, $z1),
        'left' => $quad([[$x0, $y1, $z1], [$x1, $y1, $z1], [$x1, $y1, $z0], [$x0, $y1, $z0]]),
        'right' => $quad([[$x1, $y0, $z1], [$x1, $y1, $z1], [$x1, $y1, $z0], [$x1, $y0, $z0]]),
    ];

    // Text laid onto the top face, running along x.
    $engrave = function (float $x, float $y, float $z) use ($project, $cos) {
        [$sx, $sy] = $project($x, $y, $z);

        return sprintf('matrix(%.4f 0.5 %.4f 0.5 %.2f %.2f)', $cos, -$cos, $sx, $sy);
    };

    $field = $rect(-$pad, -$pad, $maxX + $pad, $maxY + $pad, 0);

    // Row-major order paints back to front for a gapped grid.
    $blocks = [];
    foreach ($routes as $index => [$route, $state]) {
        $x0 = ($index % $cols) * ($lengthX + $gap);
        $y0 = intdiv($index, $cols) * ($lengthY + $gap);
        $x1 = $x0 + $lengthX;
        $y1 = $y0 + $lengthY;
        [$ax] = $project($x0, $y1);
        [$cx] = $project($x1, $y0);

        $blocks[] = [
            'route' => $route,
            'rust' => $state === 'rust',
            'next' => $state === 'next',
            // Walls reach below the plate; the clip hides that part until the block rises.
            'faces' => $box($x0, $y0, $x1, $y1, -$lift - 2, $height),
            'clip' => $pt($x0, $y1).' '.$pt($x1, $y1).' '.$pt($x1, $y0).' '.sprintf('%.2f,-999 %.2f,-999', $cx, $ax),
            'shadow' => $rect($x0 + 2, $y0 + 6, $x1 + 4, $y1 + 9, 0),
            'socket' => $rect($x0 - $socket, $y0 - $socket, $x1 + $socket, $y1 + $socket, 0),
            'socketFloor' => $rect($x0 - $socket, $y0 - $socket, $x1 + $socket, $y1 + $socket, -$depth),
            'contact' => $rect($x0 - 1, $y0 - 1, $x1 + 2.5, $y1 + 2.5, -$depth),
            'bevel' => $rect($x0 + 4, $y0 + 4, $x1 - 4, $y1 - 4, $height),
            'led' => $rect($x1 - 13, $y0 + 22, $x1 - 8, $y0 + 28, $height),
            'label' => $engrave($x0 + 10, $y0 + $lengthY / 2 + 3.6, $height),
        ];
    }

    // View box from the projected bounds of the grid and a fully raised block.
    $margin = 4;
    [$minX] = $project(-$pad, $maxY + $pad);
    [$maxScreenX] = $project($maxX + $pad, -$pad);
    [, $minY] = $project(0, 0, $height + $lift + 4);
    [, $maxScreenY] = $project($maxX + $pad, $maxY + $pad);
    $viewBox = sprintf('%.1f %.1f %.1f %.1f', $minX - $margin, $minY - $margin, $maxScreenX - $minX + 2 * $margin, $maxScreenY - $minY + 2 * $margin);

    $id = fn (string $name) => "{$idPrefix}-{$name}";

    // Presentation colours (CSS takes over in the browser; these keep static renders like the OG image correct).
    $palette = [
        'php' => ['top' => '#FFFFFF', 'left' => '#F1EFEA', 'right' => '#E3E0D9', 'edge' => '#8F8B84', 'bevel' => '#ECEAE4', 'led' => '#A8A49C', 'label' => '#57534D'],
        'rust' => ['top' => '#B9481D', 'left' => '#933616', 'right' => '#74290F', 'edge' => '#5E200B', 'bevel' => '#D9774D', 'led' => '#FFD9C4', 'label' => '#FFF1E8'],
    ];
@endphp

<svg
    viewBox="{{ $viewBox }}"
    {{ $attributes->merge(['class' => 'iso-grid']) }}
    @if ($interactive) data-iso role="group" @else role="img" @endif
    aria-labelledby="{{ $id('title') }} {{ $id('desc') }}"
>
    <title id="{{ $id('title') }}">{{ $title }}</title>
    <desc id="{{ $id('desc') }}">{{ $description }}</desc>

    <defs>
        {{-- Shading overlays keep the faces lit the same way whatever their base colour. --}}
        <linearGradient id="{{ $id('shade-top') }}" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#FFFFFF" stop-opacity="0.08" />
            <stop offset="1" stop-color="#000000" stop-opacity="0.06" />
        </linearGradient>
        <linearGradient id="{{ $id('shade-side') }}" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#000000" stop-opacity="0" />
            <stop offset="1" stop-color="#000000" stop-opacity="0.12" />
        </linearGradient>

        <filter id="{{ $id('contact') }}" x="-10%" y="-20%" width="120%" height="140%">
            <feGaussianBlur stdDeviation="1.6" />
        </filter>
        <filter id="{{ $id('shadow') }}" x="-20%" y="-20%" width="140%" height="140%">
            <feGaussianBlur stdDeviation="3" />
        </filter>
        {{-- Copper grain and patina, rendered once as tiles. --}}
        <filter id="{{ $id('grain-fx') }}" x="0" y="0" width="100%" height="100%" color-interpolation-filters="sRGB">
            <feTurbulence type="fractalNoise" baseFrequency="1.1" numOctaves="2" seed="7" stitchTiles="stitch" />
            <feColorMatrix type="matrix" values="0 0 0 0 0.30  0 0 0 0 0.10  0 0 0 0 0.04  0 0 0 -1.6 1.05" />
        </filter>
        <filter id="{{ $id('patina-fx') }}" x="0" y="0" width="100%" height="100%" color-interpolation-filters="sRGB">
            <feTurbulence type="fractalNoise" baseFrequency="0.05 0.08" numOctaves="3" seed="3" stitchTiles="stitch" result="cloud" />
            <feDisplacementMap in="cloud" in2="cloud" scale="12" xChannelSelector="R" yChannelSelector="G" result="warped" />
            <feColorMatrix in="warped" type="matrix" values="0 0 0 0 0.96  0 0 0 0 0.62  0 0 0 0 0.45  0 0 0 2.4 -1.25" />
        </filter>
        <pattern id="{{ $id('grain') }}" width="96" height="96" patternUnits="userSpaceOnUse">
            <rect width="96" height="96" filter="url(#{{ $id('grain-fx') }})" />
        </pattern>
        <pattern id="{{ $id('patina') }}" width="160" height="160" patternUnits="userSpaceOnUse">
            <rect width="160" height="160" filter="url(#{{ $id('patina-fx') }})" />
        </pattern>

        @foreach ($blocks as $i => $block)
            <clipPath id="{{ $id('clip-'.$i) }}"><polygon points="{{ $block['clip'] }}" /></clipPath>
            <clipPath id="{{ $id('socket-'.$i) }}"><polygon points="{{ $block['socket'] }}" /></clipPath>
        @endforeach
    </defs>

    {{-- Flat ground field: no thickness, just a hairline edge like the rest of the page. --}}
    <polygon points="{{ $field }}" fill="#F3F1EC" stroke="#D6D3CC" stroke-linejoin="round" vector-effect="non-scaling-stroke" />

    <g stroke-linejoin="round" font-family="var(--font-mono), 'Geist Mono', monospace" font-size="9.5">
        @foreach ($blocks as $i => $block)
            @php($c = $palette[$block['rust'] ? 'rust' : 'php'])
            <g
                class="iso-block"
                data-state="{{ $block['rust'] ? 'rust' : 'php' }}"
                @if ($interactive)
                    tabindex="0"
                    role="button"
                    aria-pressed="{{ $block['rust'] ? 'true' : 'false' }}"
                    aria-label="Run {{ $block['route'] }} on Rust"
                    @if ($block['next']) data-iso-next @endif
                @endif
            >
                {{-- Slot sunk into the ground: the back walls show above the lowered floor. --}}
                <polygon points="{{ $block['socket'] }}" fill="#D9D5CD" />
                <g clip-path="url(#{{ $id('socket-'.$i) }})">
                    <polygon points="{{ $block['socketFloor'] }}" fill="#ECEAE4" />
                    <polygon points="{{ $block['contact'] }}" fill="#2A2520" opacity="0.32" filter="url(#{{ $id('contact') }})" />
                </g>
                <polygon points="{{ $block['socket'] }}" fill="none" stroke="#CFCBC3" vector-effect="non-scaling-stroke" />

                {{-- Cast shadow, only once a block stands tall. --}}
                <polygon class="iso-shadow" points="{{ $block['shadow'] }}" fill="#2A2520" opacity="{{ $block['rust'] ? 0.16 : 0 }}" filter="url(#{{ $id('shadow') }})" />

                <g clip-path="url(#{{ $id('clip-'.$i) }})">
                    <g class="iso-lift" @if ($block['rust']) transform="translate(0 -{{ $lift }})" @endif>
                        <polygon class="iso-left" points="{{ $block['faces']['left'] }}" fill="{{ $c['left'] }}" />
                        <polygon class="iso-right" points="{{ $block['faces']['right'] }}" fill="{{ $c['right'] }}" />
                        <polygon class="iso-top" points="{{ $block['faces']['top'] }}" fill="{{ $c['top'] }}" />

                        <polygon points="{{ $block['faces']['left'] }}" fill="url(#{{ $id('shade-side') }})" />
                        <polygon points="{{ $block['faces']['right'] }}" fill="url(#{{ $id('shade-side') }})" />
                        <polygon points="{{ $block['faces']['top'] }}" fill="url(#{{ $id('shade-top') }})" />

                        <g class="iso-texture" opacity="{{ $block['rust'] ? 1 : 0 }}">
                            <polygon points="{{ $block['faces']['top'] }}" fill="url(#{{ $id('patina') }})" opacity="0.5" />
                            <polygon points="{{ $block['faces']['top'] }}" fill="url(#{{ $id('grain') }})" opacity="0.45" />
                            <polygon points="{{ $block['faces']['left'] }}" fill="url(#{{ $id('grain') }})" opacity="0.4" />
                            <polygon points="{{ $block['faces']['right'] }}" fill="url(#{{ $id('grain') }})" opacity="0.35" />
                        </g>

                        <g class="iso-edge" fill="none" stroke="{{ $c['edge'] }}">
                            <polygon points="{{ $block['faces']['left'] }}" vector-effect="non-scaling-stroke" />
                            <polygon points="{{ $block['faces']['right'] }}" vector-effect="non-scaling-stroke" />
                            <polygon class="iso-top-edge" points="{{ $block['faces']['top'] }}" vector-effect="non-scaling-stroke" />
                        </g>
                        <polygon class="iso-bevel" points="{{ $block['bevel'] }}" fill="none" stroke="{{ $c['bevel'] }}" vector-effect="non-scaling-stroke" />
                        <polygon class="iso-led" points="{{ $block['led'] }}" fill="{{ $c['led'] }}" fill-opacity="{{ $block['rust'] ? 1 : 0 }}" stroke="{{ $c['led'] }}" vector-effect="non-scaling-stroke" />

                        {{-- Engraved label: a dark cut edge shows once the face is copper. --}}
                        <text class="iso-cut" transform="{{ $block['label'] }}" dy="-0.8" fill="#4A1806" opacity="{{ $block['rust'] ? 0.55 : 0 }}" aria-hidden="true">{{ $block['route'] }}</text>
                        <text class="iso-label" transform="{{ $block['label'] }}" fill="{{ $c['label'] }}" aria-hidden="{{ $interactive ? 'true' : 'false' }}">{{ $block['route'] }}</text>
                    </g>
                </g>
            </g>
        @endforeach
    </g>
</svg>

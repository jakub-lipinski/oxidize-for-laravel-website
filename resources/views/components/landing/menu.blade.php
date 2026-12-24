{{-- The small-screen menu, opened from the nav. landing.js opens it and closes it by swipe or a tap outside. --}}
<dialog id="menu" class="menu day" aria-label="Menu" autofocus>
    {{-- Day arrives in dots, like the edges between the page's dark and light parts. --}}
    <svg class="menu-edge" aria-hidden="true">
        <pattern id="menu-dots" width="40" height="5" patternUnits="userSpaceOnUse">
            @for ($column = 0; $column < 8; $column++)
                <circle cx="{{ $column * 5 + 2.5 }}" cy="2.5" r="{{ 0.5 + $column * 0.42 }}" />
            @endfor
        </pattern>
        <rect width="40" height="100%" fill="url(#menu-dots)" />
        <rect x="38.5" width="6" height="100%" />
    </svg>

    <div class="menu-bar flex shrink-0 items-center justify-between pr-3 pl-6">
        <a href="{{ route('home') }}" class="flex min-h-11 items-center gap-2.5 text-[17px] font-semibold tracking-[-0.02em] whitespace-nowrap max-[359px]:text-[15px]">
            <x-art.mark class="size-8 shrink-0" />
            <span>Oxidize <span class="font-medium text-grey-600">for Laravel</span></span>
        </a>
        <form method="dialog">
            <button class="grid size-11 cursor-pointer place-items-center rounded-control transition-colors hover:bg-ink/10" aria-label="Close the menu">
                <svg viewBox="0 0 20 20" class="size-5" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true"><path d="m5 5 10 10M15 5 5 15" /></svg>
            </button>
        </form>
    </div>

    <nav aria-label="Menu" class="menu-body min-h-0 flex-1 overflow-y-auto overscroll-contain px-6 pb-2">
        <ul role="list" class="menu-links">
            <li><a href="{{ route('demo') }}" @if (request()->routeIs('demo')) aria-current="page" @endif>Live demo</a></li>
            <li><a href="{{ route('home') }}#examples">Examples</a></li>
            <li><a href="{{ route('home') }}#how-it-works">How it works</a></li>
            <li><a href="{{ route('home') }}#features">Features</a></li>
            <li><a href="{{ route('home') }}#blog" @if (request()->routeIs('blog.show')) aria-current="true" @endif>Blog</a></li>
        </ul>

        {{-- An open level takes the place of the whole list, and its name becomes the way back. --}}
        <h2 class="menu-heading">Documentation</h2>
        <div>
            @foreach (config('documentation') as $level => $articles)
                <details class="menu-level">
                    <summary>
                        {{ Str::after($level, ': ') }}
                        <svg viewBox="0 0 20 20" class="size-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m8 5.5 4.5 4.5L8 14.5" /></svg>
                    </summary>
                    <ul role="list">
                        @foreach ($articles as $slug => $article)
                            <li><a href="{{ route('docs.show', $slug, absolute: false) }}" @if (request()->is('docs/'.$slug)) aria-current="page" @endif>{{ $article['title'] }}</a></li>
                        @endforeach
                    </ul>
                </details>
            @endforeach
        </div>
    </nav>

    <div class="shrink-0 px-6 pt-3 pb-2">
        <a href="{{ route('docs.show', 'quick-start', absolute: false) }}" class="btn w-full">Read the quick start</a>
        <div class="mt-1 flex items-center justify-between gap-2 text-[15px] font-medium whitespace-nowrap [&_a]:inline-flex [&_a]:min-h-11 [&_a]:items-center [&_a]:gap-1.5">
            <a href="{{ config('oxidize.repo') }}" target="_blank" rel="noopener">
                GitHub
                @if ($githubStars !== false)
                    <span class="inline-flex items-center gap-1 font-normal text-grey-600 tabular-nums">
                        <svg aria-hidden="true" viewBox="0 0 16 16" class="size-3.5" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linejoin="round"><path d="M8 1.75l1.93 3.91 4.32.63-3.13 3.05.74 4.3L8 11.61l-3.86 2.03.74-4.3L1.75 6.29l4.32-.63z" /></svg>
                        {{ Str::lower(Number::abbreviate($githubStars, maxPrecision: 1)) }}<span class="sr-only"> {{ Str::plural('star', $githubStars) }}</span>
                    </span>
                @endif
                <span class="sr-only"> (opens in a new tab)</span>
            </a>
            <a href="{{ config('oxidize.repo') }}/releases/tag/{{ config('oxidize.version') }}" target="_blank" rel="noopener">Release notes<span class="sr-only"> for {{ config('oxidize.version') }} (opens in a new tab)</span></a>
        </div>
    </div>
</dialog>

@php
    /*
     * Images live in public/mentions so the page loads nothing from YouTube or daily.dev.
     * The daily.dev card had its live upvote and comment counters painted out.
     */
    $mentions = [
        [
            'url' => 'https://www.youtube.com/watch?v=M9oJVDYPWeI',
            'source' => 'Laravel Daily',
            'icon' => '/mentions/youtube-icon.png',
            'image' => '/mentions/laravel-daily.webp',
            'duration' => '11:34',
            'published_at' => '2026-12-11',
            'title' => 'NEW Package Oxidize: Try Laravel Rust on ONE Page/Endpoint',
            'description' => 'Povilas Korop installs Oxidize in a Laravel app and has a coding agent move one API endpoint to Laravel Rust.',
        ],
        [
            'url' => 'https://daily.dev/posts/laravel-for-rust-enters-public-beta-and-oxidize-lets-you-move-one-route-at-a-time-ymwgwdsmf',
            'source' => 'daily.dev',
            'icon' => '/mentions/daily-dev-icon.png',
            'image' => '/mentions/daily-dev.webp',
            'duration' => null,
            'published_at' => '2026-12-11',
            'title' => 'Laravel for Rust enters public beta, and Oxidize lets you move one route at a time',
            'description' => 'A summary of the Laravel Rust beta and of how Oxidize moves a single route while the rest of the app stays on PHP.',
        ],
    ];
@endphp

<section id="mentions" aria-labelledby="mentions-title" class="rule">
    <div class="grid grid-cols-12 gap-x-6 px-4 py-12 sm:px-8 sm:py-16 lg:px-12">
        <x-landing.label class="col-span-12 mb-5 lg:col-span-3 lg:mb-0 lg:pt-1.5">Mentioned in</x-landing.label>

        <div class="col-span-12 lg:col-span-9">
            <h2 id="mentions-title" class="headline-2">Seen on <span class="whitespace-nowrap">Laravel Daily</span> <span class="tone">and daily.dev.</span></h2>

            <ul role="list" class="mt-10 grid gap-x-8 gap-y-10 sm:grid-cols-2">
                @foreach ($mentions as $mention)
                    @php($published = \Illuminate\Support\Carbon::parse($mention['published_at']))
                    <li>
                        <a href="{{ $mention['url'] }}" target="_blank" rel="noopener" class="group block">
                            <div class="relative overflow-hidden rounded-[3px] border border-ink bg-ink">
                                <img src="{{ $mention['image'] }}" alt="" width="960" height="504" loading="lazy" class="aspect-[1200/630] h-auto w-full object-cover">
                                @if ($mention['duration'])
                                    <svg aria-hidden="true" viewBox="0 0 68 48" class="absolute top-1/2 left-1/2 h-auto w-14 -translate-x-1/2 -translate-y-1/2 drop-shadow-[0_1px_2px_rgb(0_0_0/0.3)] motion-safe:transition-transform motion-safe:duration-200 motion-safe:ease-out-quart motion-safe:group-hover:scale-110 sm:w-16">
                                        <path d="M66.52 7.74c-.78-2.93-2.49-5.41-5.42-6.19C55.79.13 34 0 34 0S12.21.13 6.9 1.55C3.97 2.33 2.27 4.81 1.48 7.74.06 13.05 0 24 0 24s.06 10.95 1.48 16.26c.78 2.93 2.49 5.41 5.42 6.19C12.21 47.87 34 48 34 48s21.79-.13 27.1-1.55c2.93-.78 4.64-3.26 5.42-6.19C67.94 34.95 68 24 68 24s-.06-10.95-1.48-16.26z" class="fill-[#ff0033] transition-colors duration-200 group-hover:fill-[#cc0029]" />
                                        <path d="M45 24 27 14v20z" fill="#fff" />
                                    </svg>
                                    <span class="micro absolute right-2 bottom-2 rounded-[2px] bg-ink/85 px-1.5 py-0.5 text-white"><span class="sr-only">Duration </span>{{ $mention['duration'] }}</span>
                                @endif
                            </div>

                            <div class="mt-4 flex items-center justify-between gap-4 text-sm text-grey-600">
                                <span class="flex items-center gap-2 font-medium text-ink">
                                    <img src="{{ $mention['icon'] }}" alt="" width="16" height="16" class="size-4">
                                    {{ $mention['source'] }}
                                </span>
                                <time datetime="{{ $published->toDateString() }}" class="micro text-grey-500">{{ $published->format('M j, Y') }}</time>
                            </div>

                            <h3 class="mt-2 text-lg leading-6 font-medium tracking-[-0.015em] text-balance text-ink group-hover:text-oxide-deep sm:text-xl sm:leading-7">
                                {{ $mention['title'] }}<span class="sr-only"> (opens in a new tab)</span>
                            </h3>
                            <p class="mt-2 text-[15px] leading-6 text-pretty text-grey-600">{{ $mention['description'] }}</p>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>

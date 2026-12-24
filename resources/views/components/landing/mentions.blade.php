@php
    /*
     * Images live in public/mentions so the page loads nothing from YouTube, Laravel News or daily.dev.
     * The daily.dev picture is our own: their logo in dots. Theirs has a cropped video thumbnail in it.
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
            'url' => 'https://laravel-news.com/community/got-one-slow-route-move-just-that-one-to-laravel-rust-20654',
            'source' => 'Laravel News',
            'icon' => '/mentions/laravel-news-icon.png',
            'image' => '/mentions/laravel-news.webp',
            'duration' => null,
            'published_at' => '2026-12-21',
            'title' => 'Got one slow route? Move just that one to Laravel Rust',
            'description' => 'My article on which route to move first and how to check it on real traffic.',
        ],
        [
            'url' => 'https://daily.dev/posts/laravel-for-rust-enters-public-beta-and-oxidize-lets-you-move-one-route-at-a-time-ymwgwdsmf',
            'source' => 'daily.dev',
            'icon' => '/mentions/daily-dev-icon.png',
            'image' => '/mentions/daily-dev-dots.webp',
            'duration' => null,
            'published_at' => '2026-12-11',
            'title' => 'Laravel for Rust enters public beta, and Oxidize lets you move one route at a time',
            'description' => 'A summary of the Laravel Rust beta and of how Oxidize moves a single route while the rest of the app stays on PHP.',
        ],
    ];
@endphp

<section id="mentions" aria-labelledby="mentions-title" class="part pb-0">
    <h2 id="mentions-title" class="title max-w-[46rem]">Seen on Laravel Daily, Laravel News and daily.dev</h2>

    <ul role="list" class="bleed mt-10 grid divide-y divide-hairline border-t border-hairline sm:mt-14 lg:grid-cols-3 lg:divide-x lg:divide-y-0">
        @foreach ($mentions as $mention)
            @php($published = \Illuminate\Support\Carbon::parse($mention['published_at']))
            <li class="cell p-0">
                <a href="{{ $mention['url'] }}" target="_blank" rel="noopener" class="group isolate block h-full focus-visible:-outline-offset-2 sm:grid sm:grid-cols-2 lg:block">
                    <div class="relative -z-10 bg-night">
                        <img src="{{ $mention['image'] }}" alt="" width="960" height="504" loading="lazy" @class(['aspect-[1200/630] h-auto w-full object-cover sm:h-full lg:h-auto', 'sm:object-left' => $mention['duration']])>
                        @if ($mention['duration'])
                            <span class="absolute right-0 bottom-0 bg-night/85 px-3 py-1 font-mono text-sm text-white"><span class="sr-only">Duration </span>{{ $mention['duration'] }}</span>
                        @endif
                    </div>

                    <div class="self-center px-(--gutter) pt-6 pb-8">
                        <p class="flex flex-wrap items-center gap-x-2.5 text-[15px] text-grey-600">
                            <img src="{{ $mention['icon'] }}" alt="" width="18" height="18" class="size-4.5">
                            <span class="font-semibold text-ink">{{ $mention['source'] }}</span>
                            <time datetime="{{ $published->toDateString() }}">{{ $published->format('F j, Y') }}</time>
                        </p>
                        <h3 class="mt-3 text-2xl leading-[1.2] font-medium tracking-[-0.03em] text-balance group-hover:text-rust lg:text-xl lg:leading-[1.25]">{{ $mention['title'] }}<span class="sr-only"> (opens in a new tab)</span></h3>
                        <p class="mt-3 max-w-[34rem] text-[17px] leading-7 text-pretty text-grey-600">{{ $mention['description'] }}</p>
                    </div>
                </a>
            </li>
        @endforeach
    </ul>
</section>

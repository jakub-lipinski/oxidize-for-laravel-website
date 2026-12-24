@php
    $published = \Illuminate\Support\Carbon::parse($article['published_at']);
    $body = view('blog.posts.'.$slug)->render();
    // 200 words a minute, an unhurried pace for text with code in it.
    $minutes = max(1, (int) round(count(preg_split('/\s+/u', trim(strip_tags($body)))) / 200));
@endphp

<x-site
    :title="$article['title'].' | Oxidize for Laravel'"
    :description="$article['description']"
    :canonical="route('blog.show', $slug)"
    type="article"
    :image="'/blog/'.$slug.'.png'"
    :image-alt="$article['title'].'. The Oxidize block drawn in ASCII, turning from PHP to Rust.'"
>
    <main id="main" tabindex="-1">
        <article>
            <header class="night" data-ground="night">
                <div class="wrap pt-1 pb-14 sm:pb-20">
                    <div class="part py-12 sm:py-20">
                        <div class="mx-auto max-w-[43rem]">
                            <h1 class="display">{{ $article['title'] }}</h1>
                            <p class="lead mt-5">{{ $article['description'] }}</p>
                            <ul role="list" class="mt-7 flex flex-wrap gap-x-7 gap-y-3 text-base text-grey-600 [&_li]:flex [&_li]:items-center [&_li]:gap-2.5 [&_li]:whitespace-nowrap [&_svg]:size-5 [&_svg]:shrink-0 [&_svg]:text-orange">
                                <li>
                                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="10" cy="6.75" r="3.5" /><path d="M3.5 17c.6-3.2 3.1-4.75 6.5-4.75s5.9 1.55 6.5 4.75" /></svg>
                                    <a href="{{ config('oxidize.author_url') }}" target="_blank" rel="noopener" class="link text-ink">Jakub Lipiński<span class="sr-only"> (opens in a new tab)</span></a>
                                </li>
                                <li>
                                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4.25" width="14" height="12.75" rx="2" /><path d="M3 8.25h14M6.75 2.5v3.25M13.25 2.5v3.25" /></svg>
                                    <time datetime="{{ $published->toDateString() }}">{{ $published->format('F j, Y') }}</time>
                                </li>
                                <li>
                                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="10" cy="10" r="7.25" /><path d="M10 5.75V10l2.75 1.75" /></svg>
                                    {{ $minutes }} min read
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </header>

            <div class="day" data-ground="day">
                <div class="wrap zone">
                    <div class="part">
                        <div class="mx-auto max-w-[43rem]">
                            <div class="post docs-prose">
                                {!! $body !!}
                            </div>

                            <div class="mt-14 flex flex-wrap gap-3">
                                <a href="{{ route('docs.show', 'quick-start', absolute: false) }}" class="btn">Read the quick start</a>
                                <a href="{{ config('oxidize.repo') }}" target="_blank" rel="noopener" class="btn btn-quiet">View on GitHub<span class="sr-only"> (opens in a new tab)</span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </article>
    </main>
</x-site>

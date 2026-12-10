@php
    $published = \Illuminate\Support\Carbon::parse($article['published_at']);
@endphp

<x-site
    :title="$article['title'].' | Oxidize for Laravel'"
    :description="$article['description']"
    :canonical="route('blog.show', $slug)"
    type="article"
    :image="'/blog/'.$slug.'.png'"
    :image-alt="$article['title'].'. The Oxidize block drawn in ASCII, turning from PHP to Rust.'"
>
    <main id="main" tabindex="-1" class="rule">
        <article class="grid grid-cols-12 gap-x-6 px-4 py-12 sm:px-8 sm:py-16 lg:px-12">
            <div class="col-span-12 mb-5 lg:col-span-3 lg:mb-0 lg:pt-3">
                <x-landing.label>
                    <time datetime="{{ $published->toDateString() }}">{{ $published->format('F j, Y') }}</time>
                </x-landing.label>
                <p class="mt-2 pl-3 text-sm text-grey-600">
                    <a href="{{ config('oxidize.author_url') }}" target="_blank" rel="noopener" class="underline decoration-grey-300 underline-offset-[3px] hover:text-ink hover:decoration-ink">Jakub Lipiński<span class="sr-only"> (opens in a new tab)</span></a>
                </p>
            </div>

            <div class="col-span-12 min-w-0 lg:col-span-9">
                <header class="max-w-[40rem]">
                    <h1 class="headline">{{ $article['title'] }}</h1>
                    <p class="mt-5 text-lg leading-8 text-pretty text-grey-600">{{ $article['description'] }}</p>
                </header>

                <img
                    src="/blog/{{ $slug }}.png"
                    alt=""
                    width="1200"
                    height="630"
                    class="mt-10 h-auto w-full max-w-[52rem] rounded-[4px] border border-ink"
                >

                <div class="post docs-prose mt-10 max-w-[40rem]">
                    @include('blog.posts.'.$slug)
                </div>

                <div class="mt-10 flex flex-wrap items-center gap-3 border-t border-hairline pt-8">
                    <x-landing.button :href="route('docs.show', 'quick-start', absolute: false)">Read the quick start</x-landing.button>
                    <x-landing.button :href="config('oxidize.repo')" variant="secondary">View on GitHub</x-landing.button>
                </div>
            </div>
        </article>
    </main>
</x-site>

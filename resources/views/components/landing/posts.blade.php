<section id="blog" aria-labelledby="blog-title" class="rule">
    <div class="grid grid-cols-12 gap-x-6 px-4 py-12 sm:px-8 sm:py-16 lg:px-12">
        <x-landing.label class="col-span-12 mb-5 lg:col-span-3 lg:mb-0 lg:pt-1.5">Blog</x-landing.label>

        <div class="col-span-12 lg:col-span-9">
            <h2 id="blog-title" class="sr-only">Blog</h2>

            <ul role="list" class="divide-y divide-hairline border-y border-ink">
                @foreach (config('blog') as $slug => $post)
                    @php($published = \Illuminate\Support\Carbon::parse($post['published_at']))
                    <li>
                        <a href="{{ route('blog.show', $slug, absolute: false) }}" class="group grid gap-5 py-5 sm:grid-cols-[minmax(0,1fr)_12rem] sm:items-center sm:gap-8">
                            <div class="min-w-0">
                                <time datetime="{{ $published->toDateString() }}" class="micro text-grey-500">{{ $published->format('F j, Y') }}</time>
                                <h3 class="mt-2 text-xl leading-7 font-medium tracking-[-0.02em] text-balance text-ink group-hover:text-oxide-deep sm:text-2xl">{{ $post['title'] }}</h3>
                                <p class="mt-2 max-w-[36rem] text-[15px] leading-6 text-pretty text-grey-600">{{ $post['description'] }}</p>
                            </div>
                            <img src="/blog/{{ $slug }}.png" alt="" width="1200" height="630" loading="lazy" class="h-auto w-full max-w-[20rem] rounded-[3px] border border-ink sm:max-w-none">
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>

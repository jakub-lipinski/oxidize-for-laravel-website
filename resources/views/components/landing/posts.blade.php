<section id="blog" aria-labelledby="blog-title" class="part pb-0">
    <h2 id="blog-title" class="title">From the blog</h2>

    <ul role="list" class="bleed mt-10 divide-y divide-hairline border-t border-hairline sm:mt-14">
        @foreach (config('blog') as $slug => $post)
            @php($published = \Illuminate\Support\Carbon::parse($post['published_at']))
            <li>
                <a href="{{ route('blog.show', $slug, absolute: false) }}" class="group grid focus-visible:-outline-offset-2 md:grid-cols-2">
                    <img src="/blog/{{ $slug }}.png" alt="" width="1200" height="630" loading="lazy" class="h-auto w-full object-cover md:h-full">
                    <div class="min-w-0 self-center px-(--gutter) py-8">
                        <h3 class="text-2xl leading-[1.2] font-medium tracking-[-0.03em] text-balance group-hover:text-rust sm:text-[1.75rem]">{{ $post['title'] }}</h3>
                        <p class="mt-4 max-w-[30rem] text-[17px] leading-7 text-pretty text-grey-600">{{ $post['description'] }}</p>
                        <time datetime="{{ $published->toDateString() }}" class="mt-4 block text-[15px] text-grey-600">{{ $published->format('F j, Y') }}</time>
                    </div>
                </a>
            </li>
        @endforeach
    </ul>
</section>

@props(['groups', 'page' => null])

<nav aria-label="Documentation" class="docs-navigation">
    @foreach ($groups as $group => $articles)
        <div>
            <p class="mb-1.5 px-3 font-mono text-xs text-grey-500">{{ $group }}</p>
            <ul class="grid gap-0.5">
                @foreach ($articles as $slug => $article)
                    <li>
                        <a href="{{ route('docs.show', $slug) }}" @if ($page === $slug) aria-current="page" @endif>
                            {{ $article['title'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endforeach
</nav>

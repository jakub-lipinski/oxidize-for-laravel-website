@props(['groups', 'page' => null])

<nav aria-label="Documentation" {{ $attributes->class('docs-navigation') }}>
    @foreach ($groups as $group => $articles)
        <div>
            <p>{{ $group }}</p>
            <ul class="docs-list">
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

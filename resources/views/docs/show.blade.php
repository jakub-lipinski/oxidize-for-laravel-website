<x-docs.layout :$groups :$page :title="$article['title']" :description="$article['description']" :sections="$article['sections']">
    <header class="docs-heading">
        <h1 class="headline">{{ $article['title'] }}</h1>
        <p>{{ $article['description'] }}</p>
    </header>

    <article class="docs-prose">
        @include('docs.'.$page)
    </article>

    <nav aria-label="Adjacent documentation pages" class="mt-12 grid gap-3 border-t border-hairline pt-5 sm:grid-cols-2">
        @if ($previous)
            <a href="{{ route('docs.show', $previous) }}" class="docs-page-link">
                <span>Previous</span>{{ $pages[$previous]['title'] }}
            </a>
        @endif
        @if ($next)
            <a href="{{ route('docs.show', $next) }}" class="docs-page-link sm:col-start-2">
                <span>Next</span>{{ $pages[$next]['title'] }}
            </a>
        @endif
    </nav>
</x-docs.layout>

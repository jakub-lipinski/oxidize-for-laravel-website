<x-docs.layout :$groups :$page :title="$article['title']" :description="$article['description']" :sections="$article['sections']">
    <header class="docs-heading">
        <h1>{{ $article['title'] }}</h1>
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

    <p class="mt-8 text-sm leading-6 text-grey-600">
        If Oxidize saves you time, you can <a href="https://github.com/sponsors/jakub-lipinski" target="_blank" rel="noopener" class="text-oxide-deep underline decoration-oxide/35 underline-offset-4 hover:decoration-oxide-deep">sponsor its development<span class="sr-only"> (opens in a new tab)</span></a>. For commercial support or questions, <a href="mailto:kontakt@lipinskijakub.pl" class="text-oxide-deep underline decoration-oxide/35 underline-offset-4 hover:decoration-oxide-deep">email me</a>.
    </p>
</x-docs.layout>

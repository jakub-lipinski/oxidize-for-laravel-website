<x-docs.layout :$groups title="Search documentation" description="Find guides, commands, and APIs in the Oxidize documentation.">
    <header class="docs-heading">
        <h1>Search documentation</h1>
    </header>

    <form action="{{ route('docs.search') }}" method="get" role="search" class="flex max-w-[47rem] gap-2">
        <label for="docs-query" class="sr-only">Search query</label>
        <input id="docs-query" name="q" type="search" value="{{ $query }}" maxlength="120" autocomplete="off" spellcheck="false" placeholder="Try PhpAuth or Redis…" class="docs-search-input min-w-0 flex-1">
        <button type="submit" class="btn">Search</button>
    </form>

    @if ($query !== '')
        @if ($results)
            <ul class="docs-results mt-6 max-w-[47rem]">
                @foreach ($results as $result)
                    <li>
                        <a href="{{ $result['url'] }}" class="docs-result">
                            <span>{{ $result['page'] }}</span>
                            <strong>{{ $result['heading'] }}</strong>
                            <p>{{ $result['excerpt'] }}</p>
                        </a>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="mt-6 text-base text-grey-600">No results for “{{ $query }}”. Try a shorter term or an API name.</p>
        @endif
    @endif
</x-docs.layout>

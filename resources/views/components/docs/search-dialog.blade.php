<dialog aria-labelledby="docs-search-title" data-docs-dialog class="docs-dialog">
    <div class="flex items-center justify-between gap-4 border-b border-hairline px-5 py-2">
        <h2 id="docs-search-title" class="text-base font-medium">Search documentation</h2>
        <form method="dialog">
            <button type="submit" class="min-h-11 cursor-pointer rounded-[3px] px-3 text-sm text-grey-600 hover:bg-grey-50 hover:text-ink">Close</button>
        </form>
    </div>
    <div class="p-5">
        <form action="{{ route('docs.search') }}" method="get" role="search">
            <label for="docs-dialog-query" class="sr-only">Search query</label>
            <input id="docs-dialog-query" name="q" type="search" maxlength="120" autocomplete="off" spellcheck="false" autofocus placeholder="Try PhpAuth or Redis…" class="docs-search-input">
        </form>

        <p data-docs-search-status role="status" class="mt-4 text-sm text-grey-600"></p>

        <ul data-docs-search-default class="mt-4 grid gap-2 text-sm text-grey-600">
            <li><a href="{{ route('docs.show', 'quick-start') }}" class="docs-search-suggestion">Quick start</a></li>
            <li><a href="{{ route('docs.show', 'shop-demo') }}" class="docs-search-suggestion">Workshop shop</a></li>
        </ul>
        <ul data-docs-search-results class="mt-3 grid gap-1" hidden></ul>
    </div>
</dialog>

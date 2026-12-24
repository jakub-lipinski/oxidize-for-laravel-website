<dialog aria-labelledby="docs-search-title" data-docs-dialog class="docs-dialog">
    <div class="flex items-center justify-between gap-4 border-b border-hairline py-2 pr-3 pl-6">
        <h2 id="docs-search-title" class="text-lg font-medium tracking-[-0.025em]">Search documentation</h2>
        <form method="dialog">
            <button type="submit" class="min-h-11 cursor-pointer px-3 text-[15px] font-medium transition-colors hover:bg-ink/10">Close</button>
        </form>
    </div>
    <div class="[--gutter:1.5rem] py-5 [&_.docs-result]:px-(--gutter)">
        <form action="{{ route('docs.search') }}" method="get" role="search" class="px-(--gutter)">
            <label for="docs-dialog-query" class="sr-only">Search query</label>
            <input id="docs-dialog-query" name="q" type="search" maxlength="120" autocomplete="off" spellcheck="false" autofocus placeholder="Try PhpAuth or Redis…" class="docs-search-input">
        </form>

        <p data-docs-search-status role="status" class="px-(--gutter) py-4 text-[15px] leading-6 text-grey-600"></p>

        <ul data-docs-search-default class="docs-results">
            <li><a href="{{ route('docs.show', 'quick-start') }}" class="docs-result font-medium text-ink">Quick start</a></li>
            <li><a href="{{ route('docs.show', 'shop-demo') }}" class="docs-result font-medium text-ink">Workshop shop</a></li>
        </ul>
        <ul data-docs-search-results class="docs-results" hidden></ul>
    </div>
</dialog>

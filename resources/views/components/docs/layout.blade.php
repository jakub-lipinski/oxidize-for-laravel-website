@props(['groups', 'title', 'description', 'page' => null, 'sections' => []])

@php
    $release = config('oxidize.repo').'/releases/tag/'.config('oxidize.version');
    $canonicalPath = $page === null ? route('docs.search', absolute: false) : route('docs.show', $page, absolute: false);
    $canonical = rtrim(config('app.url'), '/').$canonicalPath;
@endphp

<x-site :title="$title.' · Oxidize for Laravel Docs'" :description="$description" :canonical="$canonical" :documentation="true">
    <div class="rule docs-toolbar">
        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
            <a href="{{ route('docs.index') }}" class="font-medium hover:text-oxide-deep">Documentation</a>
            <a href="{{ $release }}" class="rounded-[3px] border border-hairline bg-paper px-1.5 py-0.5 font-mono text-xs text-grey-600 hover:border-oxide hover:text-oxide-deep">{{ config('oxidize.version') }}</a>
        </div>
        <a href="{{ route('docs.search') }}" data-docs-search class="docs-search-trigger">
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" class="size-4 shrink-0" aria-hidden="true">
                <circle cx="8.5" cy="8.5" r="4.75" /><path d="m12 12 4 4" />
            </svg>
            <span>Search docs</span>
            <kbd class="hidden border-l border-hairline pl-2 font-mono text-xs text-grey-500 sm:block" data-search-shortcut hidden>Ctrl K</kbd>
        </a>
    </div>

    <details class="border-t border-hairline px-4 sm:px-8 lg:hidden">
        <summary class="min-h-11 cursor-pointer py-3 text-sm text-grey-600">Browse documentation</summary>
        <div class="pb-5">
            <x-docs.navigation :$groups :$page />
        </div>
    </details>

    <div class="docs-grid border-t border-hairline">
        <aside class="hidden border-r border-hairline py-9 pr-4 pl-6 lg:block xl:pl-8">
            <div class="docs-sidebar">
                <x-docs.navigation :$groups :$page />
            </div>
        </aside>

        <main id="main" tabindex="-1" class="docs-main">
            @if ($sections)
                <details class="mb-5 text-sm lg:hidden">
                    <summary class="min-h-11 cursor-pointer py-3 text-grey-600">On this page</summary>
                    <ul class="grid gap-3 border-l border-hairline py-2 pl-4">
                        @foreach ($sections as $id => $heading)
                            <li><a href="#{{ $id }}" class="text-grey-600 underline decoration-grey-300 underline-offset-4 hover:text-oxide-deep">{{ $heading }}</a></li>
                        @endforeach
                    </ul>
                </details>
            @endif
            {{ $slot }}
        </main>

        @if ($sections)
            <aside class="hidden py-11 pr-6 lg:block xl:pr-8">
                <nav aria-label="On this page" class="docs-sidebar border-l border-hairline pl-4">
                    <p class="mb-3 text-[13px] font-medium text-ink">On this page</p>
                    <ul class="grid gap-2 text-[13px] leading-5">
                        @foreach ($sections as $id => $heading)
                            <li><a href="#{{ $id }}" class="text-grey-600 hover:text-oxide-deep hover:underline">{{ $heading }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            </aside>
        @endif
    </div>

    <x-docs.search-dialog />
</x-site>

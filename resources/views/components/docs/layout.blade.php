@props(['groups', 'title', 'description', 'page' => null, 'sections' => []])

@php
    $release = config('oxidize.repo').'/releases/tag/'.config('oxidize.version');
    $canonicalPath = $page === null ? route('docs.search', absolute: false) : route('docs.show', $page, absolute: false);
    $canonical = rtrim(config('app.url'), '/').$canonicalPath;
@endphp

<x-site :title="$title.' · Oxidize for Laravel Docs'" :description="$description" :canonical="$canonical">
    <div class="day" data-ground="day">
        <div class="wrap pt-1 pb-20 sm:pb-24">
            <div class="docs-grid bleed border-t border-hairline px-(--gutter)">
                <div class="docs-side">
                    <div class="docs-sticky">
                        <nav aria-label="Documentation home and search">
                            <div class="flex items-baseline justify-between text-[15px] lg:text-sm">
                                <a href="{{ route('docs.index') }}" class="py-1 font-medium hover:text-oxide-deep">Documentation</a>
                                <a href="{{ $release }}" target="_blank" rel="noopener" class="link py-1 font-mono text-[13px] text-grey-600">{{ config('oxidize.version') }}<span class="sr-only"> (opens in a new tab)</span></a>
                            </div>
                            <a href="{{ route('docs.search') }}" data-docs-search class="docs-search-trigger">
                                <svg viewBox="0 0 20 20" class="size-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="8.5" cy="8.5" r="5.5" /><path d="m13 13 4 4" /></svg>
                                <span>Search docs</span>
                                <kbd class="ml-auto hidden font-mono text-xs sm:block" data-search-shortcut hidden>Ctrl K</kbd>
                            </a>
                        </nav>
                        <details class="docs-fold">
                            <summary>Browse documentation</summary>
                            <x-docs.navigation :$groups :$page />
                        </details>
                        <x-docs.navigation :$groups :$page class="mt-5 max-lg:hidden" />
                    </div>
                </div>

                <main id="main" tabindex="-1" @class(['docs-main', 'lg:col-span-2' => ! $sections])>
                    @if ($sections)
                        <details class="docs-fold">
                            <summary>On this page</summary>
                            <ul class="docs-list">
                                @foreach ($sections as $id => $heading)
                                    <li><a href="#{{ $id }}">{{ $heading }}</a></li>
                                @endforeach
                            </ul>
                        </details>
                    @endif
                    {{ $slot }}
                </main>

                @if ($sections)
                    <aside aria-label="Page contents and sponsoring" class="docs-sticky max-lg:hidden">
                        <nav aria-label="On this page">
                            <p class="mb-1 py-1 text-sm font-medium">On this page</p>
                            <ul class="docs-list">
                                @foreach ($sections as $id => $heading)
                                    <li><a href="#{{ $id }}">{{ $heading }}</a></li>
                                @endforeach
                            </ul>
                        </nav>
                        <a href="https://github.com/sponsors/jakub-lipinski" target="_blank" rel="noopener" class="mt-6 inline-flex items-center gap-2 py-1 text-[13.5px] text-grey-600 transition-colors hover:text-oxide-deep">
                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" aria-hidden="true" class="size-4 shrink-0 text-oxide"><path d="M8 13.5S1.75 10 1.75 5.75a3.25 3.25 0 0 1 6.25-1.3 3.25 3.25 0 0 1 6.25 1.3C14.25 10 8 13.5 8 13.5Z"/></svg>
                            Sponsor Oxidize<span class="sr-only"> (opens in a new tab)</span>
                        </a>
                    </aside>
                @endif
            </div>
        </div>
    </div>

    <x-docs.search-dialog />
</x-site>

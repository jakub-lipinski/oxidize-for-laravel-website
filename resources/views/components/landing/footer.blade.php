<footer class="part pt-10 pb-0">
    <div class="flex flex-col gap-x-16 gap-y-8 pb-10 text-base text-grey-600 lg:flex-row lg:items-start lg:justify-between">
        <div>
            <p class="flex items-center gap-2.5 text-lg font-semibold tracking-[-0.02em] text-ink"><x-art.mark class="size-7" /> Oxidize for Laravel</p>
            <p class="mt-3">MIT licensed. Not an official Laravel project.</p>
            <p>Built by <a href="{{ config('oxidize.author_url') }}" target="_blank" rel="noopener" class="link text-ink">Jakub Lipiński<span class="sr-only"> (opens in a new tab)</span></a></p>
        </div>
        <ul class="flex flex-wrap gap-x-8 gap-y-1 text-ink [&_:is(a,button)]:inline-flex [&_:is(a,button)]:min-h-11 [&_:is(a,button)]:items-center [&_:is(a,button)]:underline-offset-[5px] [&_:is(a,button)]:hover:underline">
            <li><a href="{{ config('oxidize.repo') }}" target="_blank" rel="noopener">GitHub<span class="sr-only"> (opens in a new tab)</span></a></li>
            <li><a href="{{ config('oxidize.repo') }}/releases/tag/{{ config('oxidize.version') }}" target="_blank" rel="noopener">Release notes for {{ config('oxidize.version') }}<span class="sr-only"> (opens in a new tab)</span></a></li>
            <li><a href="mailto:kontakt@lipinskijakub.pl">Contact</a></li>
            <li><button type="button" data-dots-pause aria-pressed="false" hidden class="cursor-pointer">Pause animation</button></li>
        </ul>
    </div>

    <nav aria-labelledby="more-projects" class="flex flex-col gap-3 border-t border-hairline bleed px-(--gutter) py-7 text-base text-grey-600 sm:flex-row sm:items-center sm:gap-6">
        <h2 id="more-projects" class="font-normal">Also try</h2>
        <ul class="flex flex-wrap gap-x-6 gap-y-3">
            <li>
                <a href="https://lens.lipinskijakub.pl/" target="_blank" rel="noopener" class="group flex items-center gap-2">
                    <svg aria-hidden="true" focusable="false" class="size-5 shrink-0" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="64" height="64" rx="16" fill="#c52b21"/><circle cx="32" cy="32" r="24" stroke="#fff" stroke-width="3.5"/><g transform="translate(7.04 7.04) scale(.78)"><circle cx="32" cy="16" r="4.25" fill="#fff"/><path d="M16 25Q32 34 48 25M32 29.5V38m-7 11 7-11 7 11" stroke="#fff" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/></g></svg>
                    <span><span class="font-medium text-ink underline decoration-grey-400 underline-offset-[3px] group-hover:decoration-ink">Lens for Laravel</span> accessibility audits</span>
                    <span class="sr-only"> (opens in a new tab)</span>
                </a>
            </li>
            <li>
                <a href="https://consent.lipinskijakub.pl/" target="_blank" rel="noopener" class="group flex items-center gap-2">
                    <svg aria-hidden="true" focusable="false" class="size-5 shrink-0" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="64" height="64" rx="16" fill="#315fe9"/><g stroke="#fff" stroke-width="6.5" stroke-linejoin="round"><path d="m41 17.196-9-5.196L14.679 22v20L32 52l9-5.196"/><path d="m27 30 8 8 17-17"/></g></svg>
                    <span><span class="font-medium text-ink underline decoration-grey-400 underline-offset-[3px] group-hover:decoration-ink">Consent for Laravel</span> cookie consent</span>
                    <span class="sr-only"> (opens in a new tab)</span>
                </a>
            </li>
        </ul>
    </nav>
</footer>

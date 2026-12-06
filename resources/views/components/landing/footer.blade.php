@php
    $link = 'underline decoration-grey-300 underline-offset-[3px] hover:text-ink hover:decoration-ink';
@endphp

<footer class="rule">
    <div class="flex flex-col gap-4 px-4 py-8 text-[13px] text-grey-600 sm:flex-row sm:items-center sm:justify-between sm:px-8 lg:px-12">
        <div class="flex items-center gap-2">
            <x-art.mark class="size-5" />
            <span class="font-medium text-ink">Oxidize for Laravel</span>
            <span class="ml-2">Not an official Laravel project.</span>
        </div>
        <ul class="flex flex-wrap gap-x-6 gap-y-2">
            <li>MIT License</li>
            <li><a href="{{ config('oxidize.repo') }}" target="_blank" rel="noopener" class="{{ $link }}">GitHub<span class="sr-only"> (opens in a new tab)</span></a></li>
            <li><a href="https://github.com/sponsors/jakub-lipinski" target="_blank" rel="noopener" class="{{ $link }}">Sponsor<span class="sr-only"> (opens in a new tab)</span></a></li>
            <li><a href="mailto:kontakt@lipinskijakub.pl" class="{{ $link }}">Contact</a></li>
            <li>Built by <a href="{{ config('oxidize.author_url') }}" target="_blank" rel="noopener" class="text-ink underline decoration-grey-300 underline-offset-[3px] hover:decoration-ink">Jakub Lipiński<span class="sr-only"> (opens in a new tab)</span></a></li>
        </ul>
    </div>

    <nav aria-labelledby="more-projects" class="flex flex-col gap-3 border-t border-hairline px-4 py-5 text-[13px] text-grey-600 sm:flex-row sm:items-center sm:gap-6 sm:px-8 lg:px-12">
        <h2 id="more-projects" class="text-[13px] font-normal">Also try</h2>
        <ul class="flex flex-wrap gap-x-6 gap-y-3">
            <li>
                <a href="https://lens.lipinskijakub.pl/" target="_blank" rel="noopener" class="group flex items-center gap-2">
                    <svg aria-hidden="true" focusable="false" class="size-5 shrink-0" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="64" height="64" rx="16" fill="#c52b21"/><circle cx="32" cy="32" r="24" stroke="#fff" stroke-width="3.5"/><g transform="translate(7.04 7.04) scale(.78)"><circle cx="32" cy="16" r="4.25" fill="#fff"/><path d="M16 25Q32 34 48 25M32 29.5V38m-7 11 7-11 7 11" stroke="#fff" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/></g></svg>
                    <span><span class="font-medium text-ink underline decoration-grey-300 underline-offset-[3px] group-hover:decoration-ink">Lens for Laravel</span> accessibility audits</span>
                    <span class="sr-only"> (opens in a new tab)</span>
                </a>
            </li>
            <li>
                <a href="https://consent.lipinskijakub.pl/" target="_blank" rel="noopener" class="group flex items-center gap-2">
                    <svg aria-hidden="true" focusable="false" class="size-5 shrink-0" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="64" height="64" rx="16" fill="#315fe9"/><g stroke="#fff" stroke-width="6.5" stroke-linejoin="round"><path d="m41 17.196-9-5.196L14.679 22v20L32 52l9-5.196"/><path d="m27 30 8 8 17-17"/></g></svg>
                    <span><span class="font-medium text-ink underline decoration-grey-300 underline-offset-[3px] group-hover:decoration-ink">Consent for Laravel</span> cookie consent</span>
                    <span class="sr-only"> (opens in a new tab)</span>
                </a>
            </li>
        </ul>
    </nav>
</footer>

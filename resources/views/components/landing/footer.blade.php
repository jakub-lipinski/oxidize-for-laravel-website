<footer class="rule">
    <div class="flex flex-col gap-4 px-4 py-8 text-[13px] text-grey-600 sm:flex-row sm:items-center sm:justify-between sm:px-8 lg:px-12">
        <div class="flex items-center gap-2">
            <x-art.mark class="size-5" />
            <span class="font-medium text-ink">Oxidize for Laravel</span>
            <span class="ml-2">Not an official Laravel project.</span>
        </div>
        <ul class="flex flex-wrap gap-x-6 gap-y-2">
            <li>MIT License</li>
            <li><a href="{{ config('oxidize.repo') }}" target="_blank" rel="noopener" class="underline decoration-grey-300 underline-offset-[3px] hover:text-ink hover:decoration-ink">GitHub<span class="sr-only"> (opens in a new tab)</span></a></li>
            <li>Built by <a href="{{ config('oxidize.author_url') }}" target="_blank" rel="noopener" class="text-ink underline decoration-grey-300 underline-offset-[3px] hover:decoration-ink">Jakub Lipiński<span class="sr-only"> (opens in a new tab)</span></a></li>
        </ul>
    </div>
</footer>

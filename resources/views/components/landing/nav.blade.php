<header class="flex h-16 items-center justify-between gap-6 px-4 sm:px-8 lg:px-12">
    <a href="/" class="flex items-center gap-2.5 rounded-[4px]" aria-label="Oxidize for Laravel, home">
        <x-art.mark class="size-8 shrink-0" />
        <span class="text-[17px] font-semibold tracking-[-0.02em] text-ink whitespace-nowrap">Oxidize<span class="hidden font-medium text-grey-500 sm:inline"> for Laravel</span></span>
    </a>

    <nav aria-label="Main" class="flex items-center gap-7">
        <ul class="hidden items-center gap-7 text-sm text-grey-600 md:flex">
            <li><a href="#examples" class="transition-colors hover:text-ink">Examples</a></li>
            <li><a href="#how-it-works" class="transition-colors hover:text-ink">How it works</a></li>
            <li><a href="#features" class="transition-colors hover:text-ink">Features</a></li>
            <li><a href="{{ config('oxidize.repo') }}" target="_blank" rel="noopener" class="transition-colors hover:text-ink">GitHub<span class="sr-only"> (opens in a new tab)</span></a></li>
        </ul>
        <x-landing.button href="/docs" class="h-9 px-3.5">Docs</x-landing.button>
    </nav>
</header>

@props(['documentation' => false])

<header class="flex h-16 items-center justify-between gap-6 px-4 sm:px-8 lg:px-12">
    <a href="{{ route('home') }}" class="flex items-center gap-2.5 rounded-[4px]" aria-label="Oxidize for Laravel, home">
        <x-art.mark class="size-8 shrink-0" />
        <span class="text-[17px] font-semibold tracking-[-0.02em] text-ink whitespace-nowrap">Oxidize<span class="hidden font-medium text-grey-500 sm:inline"> for Laravel</span></span>
    </a>

    <nav aria-label="Main" class="flex items-center gap-7">
        <ul class="hidden items-center gap-7 text-sm text-grey-600 md:flex">
            <li><a href="{{ route('demo') }}" @if (request()->routeIs('demo')) aria-current="page" @endif class="transition-colors hover:text-ink aria-current:font-medium aria-current:text-oxide-deep">Live demo</a></li>
            <li class="hidden lg:list-item"><a href="{{ route('home') }}#examples" class="transition-colors hover:text-ink">Examples</a></li>
            <li><a href="{{ route('home') }}#how-it-works" class="transition-colors hover:text-ink">How it works</a></li>
            <li><a href="{{ route('home') }}#features" class="transition-colors hover:text-ink">Features</a></li>
            <li><a href="{{ config('oxidize.repo') }}" target="_blank" rel="noopener" class="transition-colors hover:text-ink">GitHub<span class="sr-only"> (opens in a new tab)</span></a></li>
        </ul>
        @if ($documentation)
            <x-landing.button :href="route('docs.show', 'quick-start', absolute: false)" class="px-3.5">Quick start</x-landing.button>
        @else
            <x-landing.button :href="route('docs.index', absolute: false)" class="px-3.5">Docs</x-landing.button>
        @endif
    </nav>
</header>

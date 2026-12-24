<header class="flex h-16 items-center justify-between gap-3 sm:gap-6">
    <a href="{{ route('home') }}" class="flex items-center gap-2.5 rounded-[4px]" aria-label="Oxidize for Laravel, home">
        <x-art.mark class="size-8 shrink-0" />
        <span class="text-[17px] font-semibold tracking-[-0.02em] whitespace-nowrap text-ink transition-colors duration-300">Oxidize<span class="font-medium text-grey-500 transition-colors duration-300"> for Laravel</span></span>
    </a>

    <nav aria-label="Main" class="flex items-center gap-1 sm:gap-2 md:gap-7">
        <ul class="hidden items-center gap-7 text-sm md:flex [&_a]:text-grey-600 [&_a]:transition-colors [&_a]:duration-300 [&_a:hover]:text-ink [&_a[aria-current]]:font-medium [&_a[aria-current]]:text-oxide-deep">
            <li><a href="{{ route('demo') }}" @if (request()->routeIs('demo')) aria-current="page" @endif>Live demo</a></li>
            <li class="hidden lg:list-item"><a href="{{ route('home') }}#examples">Examples</a></li>
            <li><a href="{{ route('home') }}#how-it-works">How it works</a></li>
            <li><a href="{{ route('home') }}#features">Features</a></li>
            <li>
                <a href="{{ config('oxidize.repo') }}" target="_blank" rel="noopener" class="group inline-flex items-center gap-2 whitespace-nowrap">
                    GitHub
                    @if ($githubStars !== false)
                        <span class="inline-flex items-center gap-1 font-mono text-xs text-grey-500 tabular-nums transition-colors duration-300 group-hover:text-oxide-deep">
                            <svg aria-hidden="true" viewBox="0 0 16 16" class="size-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linejoin="round"><path d="M8 1.75l1.93 3.91 4.32.63-3.13 3.05.74 4.3L8 11.61l-3.86 2.03.74-4.3L1.75 6.29l4.32-.63z" /></svg>
                            {{ $githubStars >= 1000 ? rtrim(rtrim(number_format($githubStars / 1000, 1, '.', ''), '0'), '.').'k' : $githubStars }}<span class="sr-only"> {{ Str::plural('star', $githubStars) }}</span>
                        </span>
                    @endif
                    <span class="sr-only"> (opens in a new tab)</span>
                </a>
            </li>
        </ul>
        <a href="{{ route('docs.index', absolute: false) }}" @if (request()->routeIs('docs.*')) aria-current="true" @endif class="btn btn-small duration-300 max-sm:px-4 max-[359px]:hidden">Docs</a>
        <button type="button" data-menu-open aria-haspopup="dialog" aria-controls="menu" aria-label="Menu" class="-mr-3 grid size-11 cursor-pointer place-items-center rounded-control text-ink transition-colors duration-300 hover:bg-ink/10 md:hidden">
            <svg viewBox="0 0 20 20" class="size-5" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true"><path d="M3 6.5h14M3 13.5h14" /></svg>
        </button>
    </nav>
</header>

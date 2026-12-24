@php
    $benchmark = config('oxidize.search_benchmark');
    $most = $benchmark['rust']['requests_per_second'];
    $throughput = number_format($most / $benchmark['php']['requests_per_second'], 1);
@endphp

<section aria-labelledby="speed-title" class="part grid divide-y divide-hairline p-0 lg:grid-cols-[24rem_minmax(0,1fr)] lg:divide-x lg:divide-y-0">
    <div class="cell self-stretch lg:py-14">
        <h2 id="speed-title" class="text-[1.75rem] leading-[1.15] font-medium tracking-[-0.035em] text-balance">Rust handles {{ $throughput }}× the searches per second</h2>
        <p class="mt-3 text-[15px] leading-6 text-pretty text-grey-600">Demo shop, 50,000 products, eight connections. <a href="{{ route('demo', absolute: false) }}" class="link whitespace-nowrap text-ink">Try live search</a></p>
    </div>

    <dl class="cell grid gap-4 lg:py-14">
        @foreach (['php' => 'Laravel PHP', 'rust' => 'Laravel Rust'] as $runtime => $name)
            <x-landing.bar :runtime="$runtime" :name="$name" :value="number_format($benchmark[$runtime]['requests_per_second'], 1)" unit="req/s" :share="$benchmark[$runtime]['requests_per_second'] / $most" />
        @endforeach
    </dl>
</section>

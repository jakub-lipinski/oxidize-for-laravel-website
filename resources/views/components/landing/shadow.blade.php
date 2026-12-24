@php
    // Trade prices in the demo shop. For the example, Rust forgets to round €34.119 up.
    $answers = [
        'php' => ['Laravel PHP', 'Goes to your customer', '34.12'],
        'rust' => ['Laravel Rust', 'Only gets compared', '34.11'],
    ];
@endphp

<section aria-labelledby="shadow-title" class="part grid grid-cols-1 divide-y divide-hairline p-0 lg:grid-cols-2 lg:divide-y-0">
        <div class="cell content-center py-16 lg:order-last lg:py-20">
            <h2 id="shadow-title" class="title">Does Rust answer like PHP?</h2>
            <p class="lead mt-6">Add the <code class="font-mono text-[0.9em] whitespace-nowrap text-ink">oxidize.shadow</code> middleware to a PHP route. PHP keeps answering your users, Rust gets a copy of each GET request, and Oxidize shows you where the answers differ.</p>
            <div class="mt-8 flex flex-wrap items-center gap-x-7 gap-y-4">
                <x-landing.film name="shadow" title="Does Rust answer like PHP?" class="btn gap-2.5">Watch it in 35 seconds</x-landing.film>
                <a href="{{ route('docs.show', 'shadow-requests') }}" class="link text-[17px] font-medium">Set up shadow requests</a>
            </div>
        </div>

        <div class="lg:border-r lg:border-hairline">
            <p class="px-(--gutter) py-6 font-mono text-[15px] sm:py-7" translate="no">GET /search/api?q=bolt+002</p>
            <div class="grid sm:grid-cols-2">
                @foreach ($answers as $runtime => [$name, $use, $price])
                    <div class="window window-{{ $runtime }} px-(--gutter) pt-8 pb-6 sm:pt-10 sm:pb-8">
                        <div class="flex items-center gap-5 sm:block">
                            <div class="flex h-10 shrink-0 items-center">
                                <x-dynamic-component :component="'art.'.$runtime" @class(['w-auto', 'h-8' => $runtime === 'php', 'h-10' => $runtime === 'rust']) />
                            </div>
                            <div class="sm:mt-6">
                                <h3 class="text-xl leading-7 font-semibold tracking-[-0.02em]">{{ $name }}</h3>
                                <p class="mt-0.5 text-base leading-6">{{ $use }}</p>
                            </div>
                        </div>
                        <dl class="mt-6 text-[17px] sm:mt-8">
                            @foreach (['0020' => '31.79', '0021' => '32.95', '0022' => $price, '0023' => '35.28'] as $bolt => $net)
                                <div @class(['answer', 'answer-differs' => $bolt === '0022'])>
                                    <dt>Bolt {{ $bolt }}</dt>
                                    <dd class="font-mono tabular-nums">€{{ $net }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                @endforeach
            </div>
            <p class="px-(--gutter) py-9 text-base leading-7 sm:py-10 text-pretty text-grey-600">Here Rust forgot to round a price. Oxidize points at <code class="font-mono text-[0.9em] text-ink">products.2.price</code>, and you fix it before any customer sees it. In the demo shop, all 5,000 compared answers matched.</p>
        </div>
</section>

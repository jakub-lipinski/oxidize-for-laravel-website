@php
    // Measured with scripts/benchmark-chat.mjs in the Oxidize repository.
    $chats = 2000;
    $measured = [
        'php' => ['Laravel PHP', 800, '28.1'],
        'rust' => ['Laravel Rust', 2000, '0.6'],
    ];
    // A row of 80 dots for every 80 chats. Round caps on empty dashes draw the circles.
    $dots = implode('', array_map(fn ($row) => 'M.5 '.($row + 0.5).'h79.01', range(0, $chats / 80 - 1)));
@endphp

<section aria-labelledby="chat-title" class="night" data-ground="night">
    <div class="wrap zone">
        <div class="part grid divide-y divide-hairline p-0 lg:grid-cols-2 lg:divide-x lg:divide-y-0">
            <div class="cell content-center py-16 lg:py-20">
                <h2 id="chat-title" class="title">Start a chat in PHP, finish it in Rust</h2>
                <p class="lead mt-6">Rust streams its answer into the conversation your PHP app already stores with laravel/ai. The next answer can come from either app.</p>
                <div class="mt-8 flex flex-wrap items-center gap-x-7 gap-y-4">
                    <x-landing.film name="chat" title="Start a chat in PHP, finish it in Rust" class="btn gap-2.5">Watch it in 25 seconds</x-landing.film>
                    <a href="{{ route('docs.show', 'ai-conversations') }}" class="link text-[17px] font-medium">How AI conversations work</a>
                </div>
            </div>

            {{-- The demo shop's assistant. Both apps ask the same model, so only the sender of the last answer changes. --}}
            <div class="chat" data-chat>
                <ol role="list" class="grid gap-4 px-(--gutter) pt-7 pb-8 text-base leading-[1.6] sm:pt-8 sm:text-[17px]">
                    <li class="chat-question"><span class="sr-only">Customer: </span>Do you have bolts?</li>
                    <li>
                        <p class="chat-name in-php">Laravel PHP</p>
                        <p class="chat-answer bg-indigo">I found these in the catalog. Bolt 0001 costs €9.66 net.</p>
                    </li>
                    <li class="chat-question"><span class="sr-only">Customer: </span>Which one is the cheapest?</li>
                    <li data-chat-last="rust" aria-live="polite" aria-atomic="true">
                        <p class="chat-name" data-chat-name>Laravel Rust</p>
                        <p class="chat-answer" data-chat-answer>Of the products we looked at, Bolt 0001 is the cheapest at €9.66 net.</p>
                    </li>
                </ol>
                <div class="flex items-center justify-between gap-4 border-t border-hairline px-(--gutter) py-4">
                    <p id="chat-from" class="text-[15px] text-grey-600">Last answer from</p>
                    <div role="group" aria-labelledby="chat-from" class="chat-switch">
                        <button type="button" data-chat-from="php" aria-pressed="false">PHP</button>
                        <button type="button" data-chat-from="rust" aria-pressed="true">Rust</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="part pb-0">
            <div class="grid gap-x-16 gap-y-4 lg:grid-cols-2 lg:items-end">
                <h3 class="title">{{ number_format($chats) }} chats open at once</h3>
                <p class="text-base leading-7 text-pretty text-grey-600">One dot is one chat in the demo shop. It’s lit if the answer came within a minute. PHP-FPM had 100 workers. With a worker for every chat, PHP is as fast as Rust. <a href="{{ config('oxidize.repo') }}/blob/{{ config('oxidize.version') }}/examples/README.md" target="_blank" rel="noopener" class="link text-ink">How it was measured<span class="sr-only"> (opens in a new tab)</span></a></p>
            </div>

            <dl class="bleed mt-12 grid divide-y divide-hairline border-t border-hairline lg:grid-cols-2 lg:divide-x lg:divide-y-0">
                @foreach ($measured as $runtime => [$name, $answered, $seconds])
                    <div class="cell pb-10">
                        <dt class="text-lg font-semibold in-{{ $runtime }}">{{ $name }}</dt>
                        <dd class="mt-1 flex items-baseline justify-between gap-4">
                            <span><span class="text-4xl font-medium tracking-[-0.04em] tabular-nums sm:text-[2.75rem]">{{ number_format($answered) }}</span> <span class="ml-1 text-base text-grey-600">answered</span></span>
                            <span class="text-right text-base text-grey-600">first word after <span class="font-semibold whitespace-nowrap text-ink">{{ $seconds }} s</span></span>
                        </dd>
                        <dd aria-hidden="true" class="mt-5">
                            <svg viewBox="0 0 80 {{ $chats / 80 }}" class="chats chats-{{ $runtime }}" data-chats>
                                <path d="{{ $dots }}" />
                                <path d="{{ $dots }}" style="--open: {{ 100 - 100 * $answered / $chats }}%" />
                            </svg>
                        </dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </div>
</section>

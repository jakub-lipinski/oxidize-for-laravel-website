@php
    $features = [
        ['Shared sessions', 'Log in on PHP. Rust already knows who you are.'],
        ['Auth guard', '<code>Authenticate::via::&lt;PhpAuth&lt;User&gt;&gt;()</code>, can resolve remember-me cookies and check stored password fingerprints.'],
        ['CSRF', 'Use <code>PhpCsrf</code> to verify form tokens issued by your PHP app.'],
        ['Queue bridge', 'Dispatch from Rust and handle in PHP, or the other way around.'],
        ['Model import', 'Generate typed <code>#[model]</code> structs from your existing schema.'],
        ['Doctor', '<code>oxidize:doctor</code> checks the PHP key, session store, and queue configuration.'],
    ];
@endphp

<section id="features" aria-labelledby="features-title" class="rule">
    <div class="grid grid-cols-12 gap-x-6 px-4 py-16 sm:px-8 sm:py-24 lg:px-12">
        <x-landing.label class="col-span-12 mb-5 lg:col-span-3 lg:mb-0 lg:pt-3">Features</x-landing.label>

        <div class="col-span-12 lg:col-span-9">
            <h2 id="features-title" class="headline-2">What both apps have to agree on. <span class="tone">Oxidize handles it.</span></h2>

            <ol class="mt-12 border-t border-ink">
                @foreach ($features as [$title, $description])
                    <li class="grid grid-cols-[2.5rem_1fr] gap-x-4 gap-y-1 border-b border-hairline py-5 sm:grid-cols-[3.5rem_13rem_1fr] sm:gap-x-6 sm:py-6">
                        <span class="font-mono text-xs leading-7 text-oxide">{{ sprintf('%02d', $loop->iteration) }}</span>
                        <h3 class="text-[17px] leading-7 font-medium tracking-[-0.01em]">{{ $title }}</h3>
                        <p class="col-start-2 text-[15px] leading-7 text-grey-600 sm:col-start-3 [&_code]:rounded-[2px] [&_code]:bg-grey-100 [&_code]:px-1 [&_code]:py-0.5 [&_code]:font-mono [&_code]:text-[13px] [&_code]:text-ink">{!! $description !!}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>

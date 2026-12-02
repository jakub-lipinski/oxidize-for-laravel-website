@php
    $features = [
        ['One-command setup', '<code>php artisan oxidize:install</code> creates the Rust app with the official installer, adds the crate, and connects it to your database and <code>APP_KEY</code>. It asks only what it can’t detect.'],
        ['One URL in development', '<code>php artisan oxidize:dev</code> starts both apps. Rust answers its own routes and passes every other request to PHP, so your whole site works on one address.'],
        ['No settings to copy', 'The Rust app reads your resolved PHP config from a manifest. Secrets stay in <code>APP_KEY</code> and the other variables you already set.'],
        ['Shared sessions', 'Log in on PHP. Rust already knows who you are.'],
        ['Auth and CSRF', '<code>PhpAuth</code> resolves the same user, including remember-me cookies, and <code>PhpCsrf</code> accepts the tokens in your PHP forms.'],
        ['Queue bridge', 'Dispatch from Rust and handle in PHP, or the other way around.'],
        ['Model import', 'Generate typed <code>#[model]</code> structs from your existing schema.'],
        ['Proxy rules from your routes', '<code>php artisan oxidize:proxy</code> writes Nginx, Caddy or Traefik rules from the Rust app’s route list. Add a route in Rust and regenerate.'],
        ['Doctor with fixes', '<code>php artisan oxidize:doctor</code> checks the key, sessions, auth, queues and proxy, and prints the exact fix for each problem.'],
    ];
@endphp

<section id="features" aria-labelledby="features-title" class="rule">
    <div class="grid grid-cols-12 gap-x-6 px-4 py-16 sm:px-8 sm:py-24 lg:px-12">
        <x-landing.label class="col-span-12 mb-5 lg:col-span-3 lg:mb-0 lg:pt-3">Features</x-landing.label>

        <div class="col-span-12 lg:col-span-9">
            <h2 id="features-title" class="headline-2">What both apps have to agree on. <span class="tone">Oxidize handles it.</span></h2>

            <ul class="mt-12 border-t border-ink">
                @foreach ($features as [$title, $description])
                    <li class="grid grid-cols-[2.5rem_1fr] gap-x-4 gap-y-1 border-b border-hairline py-5 sm:grid-cols-[3.5rem_13rem_1fr] sm:gap-x-6 sm:py-6">
                        <span aria-hidden="true" class="mt-[0.7rem] size-1.5 bg-oxide"></span>
                        <h3 class="text-[17px] leading-7 font-medium tracking-[-0.01em]">{{ $title }}</h3>
                        <p class="col-start-2 text-[15px] leading-7 text-grey-600 sm:col-start-3 [&_code]:rounded-[2px] [&_code]:bg-grey-100 [&_code]:px-1 [&_code]:py-0.5 [&_code]:font-mono [&_code]:text-[13px] [&_code]:text-ink">{!! $description !!}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>

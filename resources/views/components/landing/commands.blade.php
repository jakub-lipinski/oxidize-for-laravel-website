@php
    $commands = [
        'oxidize:install' => 'Create the Rust app in ./rust and connect it to this app',
        'oxidize:dev' => 'Run both apps behind one local URL',
        'oxidize:doctor' => 'Check keys, sessions, queues and routing, and tell you what to fix',
        'oxidize:manifest' => 'Give Rust your resolved PHP config, without the secrets',
        'oxidize:import' => 'Turn your existing tables into typed Rust models',
        'oxidize:lang' => 'Copy your translations, plural forms included',
        'oxidize:jobs' => 'Let Rust queue the jobs and broadcasts your PHP app already has',
        'oxidize:shadow' => 'Show where Rust’s answers differ from PHP’s',
        'oxidize:proxy' => 'Write the Nginx, Caddy or Traefik rules',
        'oxidize:deploy' => 'Build for production, with Supervisor and systemd configs',
    ];
@endphp

<section id="features" aria-labelledby="features-title" class="part pb-0">
    <h2 id="features-title" class="title max-w-[46rem]">Artisan does the setup and the checks</h2>

    <dl class="bleed mt-10 grid sm:mt-14 lg:grid-cols-2">
        @foreach ($commands as $command => $text)
            <div class="cell border-t border-hairline py-5 lg:odd:border-r">
                <dt class="font-mono text-base font-medium" translate="no">php artisan {{ $command }}</dt>
                <dd class="mt-1 text-base leading-7 text-pretty text-grey-600">{{ $text }}</dd>
            </div>
        @endforeach
    </dl>

    <div class="bleed border-t border-hairline">
        <p class="max-w-[44rem] px-(--gutter) py-8 text-lg leading-8 text-pretty text-grey-700">Oxidize also installs <a href="{{ route('docs.show', 'coding-assistants') }}" class="link font-medium text-ink">Skills for coding assistants</a>. They tell your assistant which app owns the schema and the sessions, so it doesn’t have to guess.</p>
        <x-landing.assistants />
    </div>
</section>

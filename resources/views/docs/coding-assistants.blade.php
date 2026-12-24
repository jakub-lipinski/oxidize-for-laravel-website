@php
    $boost = <<<'CODE'
        php artisan boost:install
        CODE;
    $update = <<<'CODE'
        composer update jakub-lipinski/oxidize-for-laravel
        php artisan oxidize:install
        CODE;
    $manual = <<<'CODE'
        mkdir -p .claude/skills
        cp -r vendor/jakub-lipinski/oxidize-for-laravel/resources/boost/skills/* .claude/skills/
        cat vendor/jakub-lipinski/oxidize-for-laravel/resources/boost/guidelines/core.md >> AGENTS.md
        CODE;
    $source = config('oxidize.repo').'/tree/'.config('oxidize.version').'/resources/boost';
@endphp

<x-docs.section id="skills" :title="$article['sections']['skills']">
    <p>Oxidize ships a guideline and nine <a href="https://agentskills.io" target="_blank" rel="noopener">Agent Skills<span class="sr-only"> (opens in a new tab)</span></a> for Claude Code, Codex, Grok Build, Antigravity, OpenCode and other assistants. They tell an assistant which app owns what, which Oxidize API fits a task, and which commands check the result, so it doesn’t guess from Laravel PHP habits.</p>
    <dl class="docs-facts">
        <div><dt><code>oxidize-moving-routes-to-rust</code></dt><dd>Port a route from PHP to Rust step by step, compare both answers with <code>oxidize.shadow</code>, and move it back.</dd></div>
        <div><dt><code>oxidize-php-auth-and-csrf</code></dt><dd><code>PhpAuth</code>, Sanctum tokens with <code>PhpSanctum</code>, guest redirects to the PHP login, optional users, and <code>PhpCsrf</code>.</dd></div>
        <div><dt><code>oxidize-cache-and-rate-limits</code></dt><dd>Read and write the PHP cache with <code>PhpCache</code>, and share limits with PHP through <code>PhpThrottle</code>.</dd></div>
        <div><dt><code>oxidize-php-sessions</code></dt><dd>Read the PHP session with <code>PhpSession</code>, and the trade-offs of opt-in writes.</dd></div>
        <div><dt><code>oxidize-queue-bridge</code></dt><dd><code>to_php()</code>, <code>Oxidize::handle()</code>, <code>Oxidize::toRust()</code> and <code>from_php()</code>, with workers and failures.</dd></div>
        <div><dt><code>oxidize-ai</code></dt><dd>Move a chat endpoint to Rust with <code>PhpConversations</code>, streaming, tools and the shared history.</dd></div>
        <div><dt><code>oxidize-shared-database</code></dt><dd>Schema ownership, <code>laravel oxidize:import</code>, and schema changes across both apps.</dd></div>
        <div><dt><code>oxidize-dev-and-deploy</code></dt><dd><code>oxidize:dev</code>, proxy rules from <code>oxidize:proxy</code>, the deploy order and processes.</dd></div>
        <div><dt><code>oxidize-troubleshooting</code></dt><dd><code>oxidize:doctor</code>, the signed probe, logs, and symptoms with their causes.</dd></div>
    </dl>
    <p>The guideline is a short section that stays in the assistant’s context: the two apps, schema and session ownership, the manifest, and the shared <code>APP_KEY</code>. <a href="{{ $source }}" target="_blank" rel="noopener">Read the files on GitHub<span class="sr-only"> (opens in a new tab)</span></a>.</p>
</x-docs.section>

<x-docs.section id="boost" :title="$article['sections']['boost']">
    <p><a href="https://laravel.com/docs/boost" target="_blank" rel="noopener">Laravel Boost<span class="sr-only"> (opens in a new tab)</span></a> finds the guideline and skills in the package. Run its installer and select <code>jakub-lipinski/oxidize-for-laravel</code> when it asks about third-party guidelines and skills:</p>
    <x-docs.code label="PHP app · Shell" :code="$boost" />
    <p>Boost adds the guideline to <code>AGENTS.md</code> and <code>CLAUDE.md</code>, and the skills to the directories of the assistants you chose, such as <code>.claude/skills/</code>. <code>php artisan boost:update</code> refreshes them after you update Oxidize.</p>
</x-docs.section>

<x-docs.section id="rust-app" :title="$article['sections']['rust-app']">
    <p><code>oxidize:install</code> copies the skills into <code>rust/.agents/skills/</code>, next to the skills every Laravel Rust app has, and adds the guideline to <code>rust/AGENTS.md</code> between <code>&lt;!-- oxidize:start --&gt;</code> and <code>&lt;!-- oxidize:end --&gt;</code>. Running it again after an update refreshes both and leaves the rest of the file alone. For an app set up with 0.2.0:</p>
    <x-docs.code label="PHP app · Shell" :code="$update" />
</x-docs.section>

<x-docs.section id="without-boost" :title="$article['sections']['without-boost']">
    <p>The files are plain Markdown in the package. Copy them to wherever your assistant reads skills:</p>
    <x-docs.code label="PHP app · Shell" :code="$manual" />
</x-docs.section>

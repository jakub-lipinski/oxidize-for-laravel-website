@php
    $handler = <<<'CODE'
        use laravel::ai::{self, Agent, Message};
        use oxidize_laravel::PhpConversations;

        pub async fn reply(
            Authenticated(user): Authenticated<User>,
            conversations: Inject<PhpConversations>,
            Params(id): Params<String>,
            Valid(input): Valid<Question>,
        ) -> laravel::Result<ai::Stream> {
            // A 404 when there is no such conversation or it's someone else's.
            let conversation = conversations.find(&id, user.id).await?;
            let mut messages = conversation.messages().await?;
            let prompt = Message::user(input.message);
            messages.push(prompt.clone());

            Ok(ShopAssistant
                .with_messages(messages)
                .stream()
                .vercel()
                .on_finish(async move |response| {
                    conversation.record("App\\Ai\\Agents\\ShopAssistant", &prompt, &response).await
                }))
        }
        CODE;
    $features = <<<'CODE'
        # Keep the features you already have, and add "ai" to both.
        laravel-rust = { version = "0.7", features = ["ai", "database-mysql"] }
        oxidize-laravel = { version = "0.8", features = ["ai", "database-mysql"] }
        CODE;
    $source = config('oxidize.repo').'/blob/'.config('oxidize.version');
@endphp

<x-docs.section id="open-chats" :title="$article['sections']['open-chats']">
    <p>A streamed answer keeps a PHP-FPM worker busy until the model’s last word, often for half a minute, and the next customer waits for a free worker. In Rust the same chat is a small task. We opened chats of about 6 seconds in the workshop shop and measured the time to the first word, with 2 CPUs and 512 MB for each app and 100 PHP-FPM workers:</p>
    <dl class="docs-facts">
        <div><dt>100 open chats</dt><dd>PHP 0.61 s and Rust 0.60 s. With a worker for every chat, both wait only for the model.</dd></div>
        <div><dt>500 open chats</dt><dd>PHP 13.65 s, Rust 0.60 s</dd></div>
        <div><dt>2,000 open chats</dt><dd>PHP 28.11 s, with 800 chats answered within a minute. Rust 0.60 s, with all 2,000 answered.</dd></div>
    </dl>
    <p>These are medians. Octane and FrankenPHP weren’t measured. The <a href="{{ $source }}/examples/README.md#open-chats" target="_blank" rel="noopener">demo guide<span class="sr-only"> (opens in a new tab)</span></a> has the full table, the hardware and the script.</p>
</x-docs.section>

<x-docs.section id="continue" :title="$article['sections']['continue']">
    <p>Turn on the <code>ai</code> feature of both crates:</p>
    <x-docs.code type="rust" label="rust/Cargo.toml" :code="$features" />
    <p><code>PhpConversations</code> then reads the conversations your PHP app stores with <code>laravel/ai</code> and gives them to a Rust agent, with their tool calls and results:</p>
    <x-docs.code type="rust" label="Rust · Handler" :code="$handler" />
    <p><code>find</code> answers 404 for a conversation of another user. <code>latest(user_id, class)</code> finds a user’s last conversation with an agent, and <code>start(user_id, title)</code> begins a new one. The agent gets the last 100 messages, as PHP’s would.</p>
</x-docs.section>

<x-docs.section id="record" :title="$article['sections']['record']">
    <p>Set <code>OXIDIZE_AI_WRITES=true</code> in the Rust app and <code>record</code> stores the turn in PHP’s format, under the PHP agent’s class name. <code>continueLastConversation()</code> and <code>continue($id)</code> in PHP go on from it. Without the variable, Rust only reads.</p>
    <p>Rust stores finished turns. A turn that failed, or whose visitor closed the page, isn’t kept, and <code>on_finish</code> doesn’t run for it. Add <code>.on_error(..)</code> to log the failure.</p>
</x-docs.section>

<x-docs.section id="tables" :title="$article['sections']['tables']">
    <p>Laravel’s AI SDKs for PHP and Rust both keep conversations in <code>agent_conversations</code> and <code>agent_conversation_messages</code>, with different columns, so on a shared database only one of them can own the tables. Let it be PHP: leave <code>ai::tables!</code> out of the Rust app, and don’t use its <code>RemembersConversations</code>. <a href="{{ route('docs.show', 'diagnostics') }}"><code>php artisan oxidize:doctor</code></a> warns when both apps claim them.</p>
</x-docs.section>

<x-docs.section id="tools-and-streams" :title="$article['sections']['tools-and-streams']">
    <ul>
        <li>Give a tool the same name in both apps, because the model sees the calls the other app made. In PHP the name is the <code>name()</code> method, or the class’s base name.</li>
        <li>With <code>.vercel()</code> in Rust and <code>usingVercelDataProtocol()</code> in PHP, one frontend reads both streams. A tool’s result differs: PHP sends its text, Rust sends <code>{ "kind": "json", "value": ... }</code>.</li>
        <li>Tool approvals stay in the app that asked for them. Rust leaves pending calls out of the history.</li>
        <li>Attachments that PHP keeps as a provider’s file ID or on S3 are left out, with a warning in the log. Files on a storage disk need a disk of the same name in the Rust app.</li>
        <li>Rust tells Nginx not to buffer the stream. <code>laravel/ai</code> in PHP doesn’t, so send <code>X-Accel-Buffering: no</code> yourself there.</li>
    </ul>
    <p>In the <a href="{{ route('docs.show', 'shop-demo') }}">workshop shop</a> you can switch between PHP and Rust in the middle of a chat.</p>
</x-docs.section>

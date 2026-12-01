const dialog = document.querySelector('[data-docs-dialog]');
const trigger = document.querySelector('[data-docs-search]');

if (dialog && trigger && typeof dialog.showModal === 'function') {
    const input = dialog.querySelector('input[type="search"]');
    const status = dialog.querySelector('[data-docs-search-status]');
    const suggestions = dialog.querySelector('[data-docs-search-default]');
    const results = dialog.querySelector('[data-docs-search-results]');
    const shortcut = trigger.querySelector('[data-search-shortcut]');
    const appleKeyboard = /Mac|iPhone|iPad/.test(navigator.platform);
    let timer;
    let pending;

    shortcut.textContent = appleKeyboard ? '⌘ K' : 'Ctrl K';
    shortcut.hidden = false;
    trigger.setAttribute('aria-haspopup', 'dialog');
    trigger.setAttribute('aria-keyshortcuts', appleKeyboard ? 'Meta+K' : 'Control+K');

    trigger.addEventListener('click', (event) => {
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

        event.preventDefault();
        dialog.showModal();
    });

    document.addEventListener('keydown', (event) => {
        if (!(event.metaKey || event.ctrlKey) || event.altKey || event.key.toLowerCase() !== 'k') return;

        event.preventDefault();
        if (dialog.open) {
            input.focus();
        } else {
            dialog.showModal();
        }
    });

    dialog.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        event.preventDefault();
        dialog.close();
    });

    dialog.addEventListener('click', (event) => {
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        if (event.target.closest('a')) dialog.close();
    });

    dialog.addEventListener('close', () => {
        clearTimeout(timer);
        pending?.abort();
        input.value = '';
        status.textContent = '';
        suggestions.hidden = false;
        results.hidden = true;
        results.replaceChildren();
    });

    input.addEventListener('input', () => {
        clearTimeout(timer);
        pending?.abort();

        const query = input.value.trim();
        status.textContent = '';
        suggestions.hidden = query !== '';
        results.hidden = true;
        results.replaceChildren();

        if (!query) return;

        timer = setTimeout(async () => {
            const request = new AbortController();
            pending = request;
            const url = new URL(trigger.href);
            url.searchParams.set('q', query);
            status.textContent = 'Searching…';

            try {
                const response = await fetch(url, {
                    headers: { Accept: 'application/json' },
                    signal: request.signal,
                });
                if (!response.ok) throw new Error('Search failed');
                const { results: matches } = await response.json();
                if (request.signal.aborted) return;

                const items = matches.map(({ page, heading, url, excerpt }) => {
                    const item = document.createElement('li');
                    const link = document.createElement('a');
                    const label = document.createElement('span');
                    const title = document.createElement('strong');
                    const summary = document.createElement('p');

                    link.href = url;
                    link.className = 'docs-result';
                    label.textContent = page;
                    title.textContent = heading;
                    summary.textContent = excerpt;
                    link.append(label, title, summary);
                    item.append(link);
                    return item;
                });

                results.replaceChildren(...items);
                results.hidden = items.length === 0;
                status.textContent = items.length === 0
                    ? 'No results. Try a shorter term or an API name.'
                    : items.length === 1
                        ? '1 result'
                        : `${items.length} results`;
            } catch {
                if (!request.signal.aborted) status.textContent = 'Live search is unavailable. Press Enter to open the search page.';
            }
        }, 160);
    });
}

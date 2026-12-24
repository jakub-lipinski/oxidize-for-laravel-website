const demo = document.querySelector('[data-search-demo]');

if (demo) {
    const prices = new Intl.NumberFormat('en', { style: 'currency', currency: 'EUR' });
    const timings = new Intl.NumberFormat('en', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const panels = [...demo.querySelectorAll('[data-demo-panel]')].map((panel) => {
        const output = panel.querySelector('[data-demo-output]');
        const status = panel.querySelector('[data-demo-status]');
        const products = panel.querySelector('[data-demo-products]');
        const more = panel.querySelector('[data-demo-more]');
        const time = panel.querySelector('[data-demo-time]');
        const answers = panel.querySelector('[data-demo-answers]');
        const slowest = panel.querySelector('[data-demo-slowest]');
        let pending;

        return async function search(term) {
            pending?.abort();
            const request = new AbortController();
            pending = request;
            const url = new URL(panel.dataset.demoEndpoint, location.href);
            url.searchParams.set('q', term);

            output.setAttribute('aria-busy', 'true');
            status.textContent = 'Searching…';
            products.replaceChildren();
            more.hidden = true;
            status.classList.remove('sr-only');
            time.textContent = '–';
            answers.textContent = '–';
            slowest.textContent = '–';

            try {
                const response = await fetch(url, {
                    headers: { Accept: 'application/json' },
                    signal: request.signal,
                });
                if (!response.ok) throw new Error('Search failed');
                const result = await response.json();
                if (request.signal.aborted) return;

                const displayed = result.products.slice(0, 5);
                const remaining = result.products.length - displayed.length;
                time.textContent = timings.format(result.response_ms);
                answers.textContent = result.answers;
                slowest.textContent = result.slowest_ms === null ? '–' : timings.format(result.slowest_ms);
                status.textContent = displayed.length
                    ? `${result.products.length} results in ${time.textContent} milliseconds.`
                    : 'No matches. Try a product name such as Bolt.';
                status.classList.toggle('sr-only', displayed.length > 0);

                for (const product of displayed) {
                    const row = document.createElement('li');
                    const name = document.createElement('span');
                    const price = document.createElement('span');

                    name.textContent = product.name;
                    price.textContent = prices.format(product.net_cents / 100);
                    row.append(name, price);
                    products.append(row);
                }

                more.hidden = remaining === 0;
                more.textContent = `${remaining} more returned`;
                return result.answers;
            } catch {
                if (request.signal.aborted) return;
                status.textContent = 'Search is unavailable. Try again in a moment.';
            } finally {
                if (!request.signal.aborted) output.setAttribute('aria-busy', 'false');
            }
        };
    });

    const form = demo.querySelector('form');
    const input = form.elements.q;
    const verdict = demo.querySelector('[data-demo-verdict]');
    const waiting = verdict.textContent;
    const searchFor = async (term) => {
        input.value = term;
        const [php, rust] = await Promise.all(panels.map((search) => search(term.trim())));
        if (!php || !rust) {
            verdict.textContent = waiting;
            return;
        }
        const [more, less, name] = rust >= php ? [rust, php, 'Rust'] : [php, rust, 'PHP'];
        verdict.textContent = `${name} gave ${(more / less).toFixed(1)}× as many answers`;
    };

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        searchFor(input.value);
        history.replaceState(null, '', `?q=${encodeURIComponent(input.value.trim())}`);
    });
    demo.querySelector('[data-demo-presets]').hidden = false;
    demo.querySelectorAll('[data-demo-query]').forEach((button) => {
        button.addEventListener('click', () => searchFor(button.dataset.demoQuery));
    });
    searchFor(new URLSearchParams(location.search).get('q') || input.value);
}

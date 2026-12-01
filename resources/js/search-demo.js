const demo = document.querySelector('[data-search-demo]');

if (demo) {
    const prices = new Intl.NumberFormat('en', { style: 'currency', currency: 'EUR' });
    const timings = new Intl.NumberFormat('en', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const panels = [...demo.querySelectorAll('[data-demo-panel]')].map((panel) => {
        const form = panel.querySelector('form');
        const input = form.elements.q;
        const output = panel.querySelector('[data-demo-output]');
        const status = panel.querySelector('[data-demo-status]');
        const products = panel.querySelector('[data-demo-products]');
        const more = panel.querySelector('[data-demo-more]');
        const time = panel.querySelector('[data-demo-time]');
        const count = panel.querySelector('[data-demo-count]');
        let pending;

        async function search() {
            pending?.abort();
            const request = new AbortController();
            pending = request;
            const url = new URL(form.action);
            url.searchParams.set('q', input.value.trim());

            output.setAttribute('aria-busy', 'true');
            status.textContent = 'Searching…';
            products.replaceChildren();
            more.hidden = true;
            time.textContent = '–';
            count.textContent = '–';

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
                count.textContent = result.products.length;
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
            } catch {
                if (request.signal.aborted) return;
                status.textContent = 'Search is unavailable. Try again in a moment.';
            } finally {
                if (!request.signal.aborted) output.setAttribute('aria-busy', 'false');
            }
        }

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            status.classList.remove('sr-only');
            search();
        });

        return {
            searchFor(term) {
                input.value = term;
                status.classList.remove('sr-only');
                search();
            },
        };
    });

    demo.querySelector('[data-demo-presets]').hidden = false;
    demo.querySelectorAll('[data-demo-query]').forEach((button) => {
        button.addEventListener('click', () => panels.forEach((panel) => panel.searchFor(button.dataset.demoQuery)));
    });
    panels.forEach((panel) => panel.searchFor('Bolt'));

    const benchmarks = document.querySelector('.demo-benchmarks');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(([entry]) => {
            if (!entry.isIntersecting) return;
            benchmarks.classList.add('is-visible');
            observer.disconnect();
        });
        observer.observe(benchmarks);
    }
}

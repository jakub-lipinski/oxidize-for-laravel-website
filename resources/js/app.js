// Install chips: copy a command and confirm.
document.querySelectorAll('[data-install]').forEach((chip) => {
    const status = chip.querySelector('[data-copy-status]');

    chip.querySelectorAll('[data-copy]').forEach((button) => {
        const label = button.querySelector('[data-copy-label]');
        let resetTimer;

        button.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(button.dataset.copy);
            } catch {
                return;
            }

            button.dataset.copied = '';
            label.textContent = 'Copied';
            status.textContent = 'Install command copied to clipboard';
            clearTimeout(resetTimer);
            resetTimer = setTimeout(() => {
                delete button.dataset.copied;
                label.textContent = 'Copy';
                status.textContent = '';
            }, 2000);
        });
    });
});

// Code tabs (WAI-ARIA tabs pattern, manual activation by click, arrows move focus and select).
document.querySelectorAll('[role="tablist"][data-tabs]').forEach((list) => {
    const tabs = [...list.querySelectorAll('[role="tab"]')];

    const select = (tab) => {
        tabs.forEach((t) => {
            const selected = t === tab;
            t.setAttribute('aria-selected', String(selected));
            t.tabIndex = selected ? 0 : -1;
            document.getElementById(t.getAttribute('aria-controls')).hidden = !selected;
        });
    };

    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => select(tab));
        tab.addEventListener('keydown', (event) => {
            const step = { ArrowRight: 1, ArrowLeft: -1 }[event.key];
            if (!step) return;
            const next = tabs[(index + step + tabs.length) % tabs.length];
            select(next);
            next.focus();
        });
    });
});

// How it works: trace a request through the tiles, and explain the selected tile.
document.querySelectorAll('[data-flow]').forEach((flow) => {
    const requests = flow.querySelectorAll('[data-flow-request]');
    const nodes = flow.querySelectorAll('[data-flow-node]');
    const details = flow.querySelectorAll('[data-flow-detail]');

    requests.forEach((button) => {
        button.addEventListener('click', () => {
            flow.dataset.active = button.dataset.flowRequest;
            requests.forEach((b) => b.setAttribute('aria-pressed', String(b === button)));
        });
    });

    nodes.forEach((node) => {
        node.addEventListener('click', () => {
            nodes.forEach((n) => n.setAttribute('aria-pressed', String(n === node)));
            details.forEach((d) => (d.hidden = d.dataset.flowDetail !== node.dataset.flowNode));
        });
    });
});

// Examples: copy a code pane.
document.querySelectorAll('[data-copy-code]').forEach((button) => {
    button.addEventListener('click', async () => {
        const code = button.closest('div').parentElement.querySelector('code').textContent;

        try {
            await navigator.clipboard.writeText(code);
        } catch {
            return;
        }

        button.textContent = 'Copied';
        setTimeout(() => (button.textContent = 'Copy'), 2000);
    });
});

// Hero: click a route block to move it to Rust (or back).
document.querySelectorAll('[data-iso]').forEach((grid) => {
    const blocks = [...grid.querySelectorAll('.iso-block')];

    const set = (block, rust) => {
        // Hover lift stays off while the block is moving, so the full extrusion plays.
        block.classList.add('is-moving');
        clearTimeout(block.movingTimer);
        block.movingTimer = setTimeout(() => block.classList.remove('is-moving'), 900);
        block.dataset.state = rust ? 'rust' : 'php';
        block.setAttribute('aria-pressed', String(rust));
    };

    blocks.forEach((block) => {
        const toggle = () => set(block, block.dataset.state !== 'rust');

        block.addEventListener('click', toggle);
        block.addEventListener('keydown', (event) => {
            if (event.key !== 'Enter' && event.key !== ' ') return;
            event.preventDefault();
            toggle();
        });
    });

    // One route moves on its own shortly after load, to show what a click does.
    const next = grid.querySelector('[data-iso-next]');
    if (next) setTimeout(() => set(next, true), matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 700);
});

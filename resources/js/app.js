import './docs-search.js';
import './search-demo.js';
import './dots.js';
import './landing.js';

// Install chips: copy a command and confirm.
document.querySelectorAll('[data-install]').forEach((chip) => {
    const status = chip.querySelector('[data-copy-status]');

    chip.querySelectorAll('[data-copy]').forEach((button) => {
        const row = button.closest('[data-copy-row]');
        let resetTimer;

        button.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(button.dataset.copy);
            } catch {
                return;
            }

            row.dataset.copied = '';
            status.textContent = 'Install command copied to clipboard';
            clearTimeout(resetTimer);
            resetTimer = setTimeout(() => {
                delete row.dataset.copied;
                status.textContent = '';
            }, 2000);
        });
    });
});

// Code and walkthrough tabs. Arrows, Home, and End move focus and selection.
document.querySelectorAll('[role="tablist"][data-tabs]').forEach((list) => {
    const tabs = [...list.querySelectorAll('[role="tab"]')];

    // `.tabs` slides its highlight to these numbers.
    const place = () => {
        const tab = tabs.find((t) => t.getAttribute('aria-selected') === 'true');
        list.style.setProperty('--tab-left', `${tab.offsetLeft}px`);
        list.style.setProperty('--tab-width', `${tab.offsetWidth}px`);
        list.scrollLeft = tab.offsetLeft - (list.clientWidth - tab.offsetWidth) / 2;
    };

    const select = (tab) => {
        tabs.forEach((t) => {
            const selected = t === tab;
            t.setAttribute('aria-selected', String(selected));
            t.tabIndex = selected ? 0 : -1;
            document.getElementById(t.getAttribute('aria-controls')).hidden = !selected;
        });
        place();
    };
    new ResizeObserver(place).observe(list);

    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => select(tab));
        tab.addEventListener('keydown', (event) => {
            const destinations = {
                ArrowRight: tabs[(index + 1) % tabs.length],
                ArrowLeft: tabs[(index - 1 + tabs.length) % tabs.length],
                Home: tabs[0],
                End: tabs.at(-1),
            };
            const next = destinations[event.key];
            if (!next) return;
            event.preventDefault();
            select(next);
            next.focus();
        });
    });
});

// Examples: copy a code pane.
document.querySelectorAll('[data-copy-code]').forEach((button) => {
    button.addEventListener('click', async () => {
        const code = button.closest('[data-code-block]').querySelector('code').textContent;

        try {
            await navigator.clipboard.writeText(code);
        } catch {
            return;
        }

        button.textContent = 'Copied';
        clearTimeout(button.copyTimer);
        button.copyTimer = setTimeout(() => (button.textContent = 'Copy'), 2000);
    });
});

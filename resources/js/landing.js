// The top bar wears the ground of the section under it: night or day.
const bar = document.querySelector('[data-bar]');

if (bar) {
    const grounds = [...document.querySelectorAll('[data-ground]')];
    const theme = document.querySelector('meta[name="theme-color"]');
    const dress = () => {
        const under = grounds.findLast((ground) => ground.getBoundingClientRect().top <= 32) ?? grounds[0];
        const day = under.dataset.ground === 'day';
        bar.classList.toggle('day', day);
        bar.classList.toggle('night', !day);
        bar.toggleAttribute('data-stuck', scrollY > 3);
        theme.content = day ? '#F7F1E8' : '#0B080A';
    };

    addEventListener('scroll', dress, { passive: true });
    addEventListener('resize', dress);
    dress();
}

// Routes: a switch moves a route between the two apps. dots.js draws its requests.
document.querySelectorAll('[data-routes]').forEach((section) => {
    const switches = [...section.querySelectorAll('[role="switch"]')];
    const lists = section.querySelectorAll('[data-route-list]');
    const onRust = (button) => button.getAttribute('aria-checked') === 'true';

    const show = () => {
        switches.forEach((button) => (button.querySelector('[data-route-runtime]').textContent = onRust(button) ? 'Rust' : 'PHP'));
        lists.forEach((list) => {
            list.textContent = switches
                .filter((button) => onRust(button) === (list.dataset.routeList === 'rust'))
                .map((button) => button.dataset.dotsRoute)
                .join(' ');
        });
        document.dispatchEvent(new Event('dots:change'));
    };

    switches.forEach((button) => button.addEventListener('click', () => {
        button.setAttribute('aria-checked', String(!onRust(button)));
        show();
    }));
    show();
});

// The chat: the switch picks who gives the last answer, which then streams in word by word.
const chat = document.querySelector('[data-chat]');

if (chat) {
    const [last, name, answer] = ['last', 'name', 'answer'].map((part) => chat.querySelector(`[data-chat-${part}]`));
    const buttons = chat.querySelectorAll('[data-chat-from]');
    const words = answer.textContent.split(/(?<= )/);

    buttons.forEach((button) => button.addEventListener('click', () => {
        buttons.forEach((other) => other.setAttribute('aria-pressed', String(other === button)));
        last.dataset.chatLast = button.dataset.chatFrom;
        name.textContent = `Laravel ${button.textContent}`;
        answer.replaceChildren(...words.map((word, i) => {
            const span = document.createElement('span');
            span.textContent = word;
            span.style.animationDelay = `${200 + 55 * i}ms`;
            return span;
        }));
    }));
}

// The 2,000 chats light up when they scroll into view.
if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const arrive = new IntersectionObserver((entries) => entries.forEach(({ target, isIntersecting }) => {
        if (!isIntersecting) return;
        delete target.dataset.waiting;
        arrive.unobserve(target);
    }), { threshold: 0.6 });

    document.querySelectorAll('[data-chats]').forEach((picture) => {
        picture.dataset.waiting = '';
        arrive.observe(picture);
    });
}

// The small-screen menu. It also closes with a tap outside, a followed link or a swipe to the right.
const menu = document.getElementById('menu');

if (menu) {
    let start = null;
    const settle = () => {
        start = null;
        delete menu.dataset.dragging;
        menu.style.removeProperty('--drag');
    };

    document.querySelector('[data-menu-open]').addEventListener('click', () => {
        menu.querySelectorAll('details').forEach((level) => (level.open = false));
        menu.showModal();
    });
    menu.addEventListener('click', (event) => (event.target === menu || event.target.closest('a')) && menu.close());

    // Vertical moves scroll the list (`touch-action`), and the browser then cancels the pointer.
    menu.addEventListener('pointerdown', (event) => event.pointerType === 'touch' && (start = event.clientX));
    menu.addEventListener('pointermove', (event) => {
        if (start === null) return;
        menu.dataset.dragging = '';
        menu.style.setProperty('--drag', `${Math.max(0, event.clientX - start)}px`);
    });
    menu.addEventListener('pointerup', (event) => {
        const far = start !== null && event.clientX - start > 70;
        settle();
        if (far) menu.close();
    });
    menu.addEventListener('pointercancel', settle);
}

// The player. A film loads when its button is pressed and stops when the player closes.
const player = document.getElementById('player');

if (player) {
    const part = (name) => player.querySelector(`[data-player-${name}]`);
    const [screen, play, seek, now, length, mute, full] = ['screen', 'play', 'seek', 'now', 'length', 'mute', 'full'].map(part);
    const video = player.querySelector('video');
    const clock = (seconds) => `${Math.floor(seconds / 60)}:${String(Math.floor(seconds % 60)).padStart(2, '0')}`;
    const toggle = () => (video.paused ? video.play() : video.pause());

    const show = () => {
        const total = video.duration || 0;
        seek.max = total || 1;
        seek.value = video.currentTime;
        seek.style.setProperty('--played', `${total ? (100 * video.currentTime) / total : 0}%`);
        seek.setAttribute('aria-valuetext', `${clock(video.currentTime)} of ${clock(total)}`);
        now.textContent = clock(video.currentTime);
        length.textContent = clock(total);
    };
    // `timeupdate` only fires four times a second, which makes the bar jump.
    const follow = () => {
        show();
        if (!video.paused) requestAnimationFrame(follow);
    };
    const state = () => {
        player.toggleAttribute('data-playing', !video.paused);
        play.setAttribute('aria-label', video.paused ? 'Play' : 'Pause');
        follow();
    };
    const waiting = (on) => () => player.toggleAttribute('data-waiting', on);

    document.querySelectorAll('[data-film]').forEach((button) => button.addEventListener('click', () => {
        const { film, filmTitle } = button.dataset;
        if (!video.src.endsWith(`${film}.mp4`)) {
            video.poster = `${film}.webp`;
            video.src = `${film}.mp4`;
        }
        document.getElementById('player-title').textContent = filmTitle;
        video.setAttribute('aria-label', `${filmTitle}, a film with music`);
        video.currentTime = 0;
        player.showModal();
        video.play().catch(state);
    }));

    ['play', 'pause', 'ended'].forEach((event) => video.addEventListener(event, state));
    ['loadedmetadata', 'seeked'].forEach((event) => video.addEventListener(event, show));
    video.addEventListener('waiting', waiting(true));
    ['playing', 'pause', 'error'].forEach((event) => video.addEventListener(event, waiting(false)));
    video.addEventListener('click', toggle);
    play.addEventListener('click', toggle);
    seek.addEventListener('input', () => {
        video.currentTime = seek.value;
        show();
    });
    mute.addEventListener('click', () => {
        video.muted = !video.muted;
        mute.setAttribute('aria-pressed', String(video.muted));
    });
    full.addEventListener('click', () => {
        if (document.fullscreenElement) document.exitFullscreen();
        else if (screen.requestFullscreen) screen.requestFullscreen();
        else video.webkitEnterFullscreen(); // iPhones only let the video itself fill the screen
    });
    document.addEventListener('fullscreenchange', () => full.setAttribute('aria-label', document.fullscreenElement ? 'Leave full screen' : 'Full screen'));
    player.addEventListener('keydown', (event) => {
        if (event.key !== ' ' || event.target.closest('button')) return;
        event.preventDefault();
        toggle();
    });
    player.addEventListener('close', () => video.pause());
    player.addEventListener('click', (event) => event.target === player && player.close());
}

{{-- One player for every film. landing.js fills it in when a film button is pressed. --}}
<dialog id="player" class="player night" aria-labelledby="player-title">
    <div class="mb-3 flex items-center justify-between gap-6">
        <h2 id="player-title" class="min-w-0 leading-6 font-medium text-balance sm:text-lg tracking-[-0.02em]"></h2>
        <form method="dialog">
            <button class="player-button bg-surface" aria-label="Close the film">
                <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true"><path d="m5 5 10 10M15 5 5 15" /></svg>
            </button>
        </form>
    </div>

    <div class="player-screen" data-player-screen>
        <div class="relative min-h-0 flex-1">
            <video preload="none" playsinline width="1920" height="1080" class="block aspect-video size-full cursor-pointer object-contain"></video>
            <span class="player-wait" aria-hidden="true"></span>
        </div>

        <div class="flex items-center gap-1 p-2 sm:gap-2 sm:px-3">
            <button type="button" class="player-button" data-player-play aria-label="Play" autofocus>
                <svg data-icon="play" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M5.5 3.4v13.2c0 .7.8 1.1 1.4.8l10-6.6a1 1 0 0 0 0-1.6l-10-6.6c-.6-.4-1.4 0-1.4.8z" /></svg>
                <svg data-icon="pause" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><rect x="4.5" y="3.5" width="4" height="13" rx="1" /><rect x="11.5" y="3.5" width="4" height="13" rx="1" /></svg>
            </button>
            <input type="range" min="0" max="1" step="0.01" value="0" class="player-seek" data-player-seek aria-label="Position in the film">
            <p class="px-2 text-sm whitespace-nowrap text-grey-600 tabular-nums" aria-hidden="true"><span data-player-now class="text-ink">0:00</span> / <span data-player-length>0:00</span></p>
            <button type="button" class="player-button" data-player-mute aria-pressed="false" aria-label="Mute">
                <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 7.8v4.4h2.7L10 15.8V4.2L5.7 7.8z" fill="currentColor" />
                    <path data-icon="sound" d="M12.9 7.4a3.7 3.7 0 0 1 0 5.2M15.2 5.1a7 7 0 0 1 0 9.8" />
                    <path data-icon="muted" d="m13.2 8 4 4m0-4-4 4" />
                </svg>
            </button>
            <button type="button" class="player-button" data-player-full aria-label="Full screen">
                <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7.5 3.5h-4v4M12.5 3.5h4v4M7.5 16.5h-4v-4M12.5 16.5h4v-4" /></svg>
            </button>
        </div>
    </div>
</dialog>
